<?php
/**
 * Single Post Helpers
 *
 *    ____          _   _____
 *   |  _ \ ___  __| | | ____|__ _  __ _
 *   | |_) / _ \/ _` | |  _| / _` |/ _` |
 *   |  _ <  __/ (_| | | |__| (_| | (_| |
 *   |_| \_\___|\__,_| |_____\__, |\__, |
 *                            |___/ |___/
 *
 * Blog post presentation helpers:
 *   - Injects anchor IDs into content headings (h2–h6)
 *   - Builds a nested Table of Contents from those headings
 *   - Estimated read time
 *   - Author attribution (ACF `author_image` on the user)
 *
 * @package Red_Egg
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

// ============================================
//  Heading Parsing + ID Injection
//
//  ID scheme: {post-slug}-h{level}-{iteration}
//    e.g. my-post-h2-1, my-post-h3-1, my-post-h2-2
//
//  Headings that live inside a custom Red Egg block
//  (class contains "red-egg-block") are skipped, so the
//  accordion / callout titles never appear in the TOC and
//  never receive generated IDs.
//
//  IDs are deterministic (slug + level + per-level order),
//  so the TOC links and the rendered content always match
//  even though they are parsed in two separate passes.
// ============================================

/**
 * Parse rendered post HTML: add IDs to top-level headings and
 * build a flat list of heading nodes for the TOC.
 *
 * @param string $content Rendered post content HTML.
 * @param int    $post_id Post ID (used for the slug prefix).
 * @return array { 'content' => string, 'toc' => array }
 */
function red_egg_process_post_headings( $content, $post_id ) {

    if ( '' === trim( (string) $content ) || ! class_exists( 'DOMDocument' ) ) {
        return [ 'content' => $content, 'toc' => [] ];
    }

    $slug = sanitize_title( get_post_field( 'post_name', $post_id ) );
    if ( '' === $slug ) {
        $slug = 'post-' . $post_id;
    }

    libxml_use_internal_errors( true );

    $dom = new DOMDocument();

    // Force UTF-8 and suppress the auto <html>/<body> wrappers + doctype.
    $dom->loadHTML(
        '<?xml encoding="utf-8" ?>' . $content,
        LIBXML_HTML_NOIMPLIED | LIBXML_HTML_NODEFDTD
    );

    $xpath = new DOMXPath( $dom );

    // h2–h6 that are NOT nested inside a custom Red Egg block.
    $query = '//*[self::h2 or self::h3 or self::h4 or self::h5 or self::h6]'
        . '[not(ancestor::*[contains(@class, "red-egg-block")])]';

    $headings = $xpath->query( $query );

    $toc      = [];
    $counters = [];

    foreach ( $headings as $heading ) {

        $text = trim( $heading->textContent );
        if ( '' === $text ) {
            continue;
        }

        $level = (int) substr( $heading->nodeName, 1 ); // "h2" -> 2

        // Per-level iteration counter.
        $counters[ $level ] = isset( $counters[ $level ] ) ? $counters[ $level ] + 1 : 1;
        $iteration          = $counters[ $level ];

        // Respect an author-supplied ID, otherwise generate one.
        $existing_id = $heading->getAttribute( 'id' );
        if ( '' === $existing_id ) {
            $id = $slug . '-h' . $level . '-' . $iteration;
            $heading->setAttribute( 'id', $id );
        } else {
            $id = $existing_id;
        }

        $toc[] = [
            'id'    => $id,
            'level' => $level,
            'text'  => $text,
        ];
    }

    // Serialize inner markup only (no wrapping element).
    $html = '';
    foreach ( $dom->childNodes as $node ) {
        $html .= $dom->saveHTML( $node );
    }

    // Strip the XML prolog we injected above.
    $html = preg_replace( '/^<\?xml.*?\?>\s*/', '', $html );

    libxml_clear_errors();

    return [ 'content' => $html, 'toc' => $toc ];
}

/**
 * the_content filter — inject anchor IDs on single blog posts.
 * Priority 20 runs after do_blocks (9) / wpautop (10) / shortcodes (11),
 * so block wrappers exist and the exclusion above works.
 */
function red_egg_inject_heading_ids( $content ) {

    $is_article_page = is_page_template( 'template-article.php' );

    if ( ( is_singular( 'post' ) || $is_article_page ) && in_the_loop() && is_main_query() ) {
        $processed = red_egg_process_post_headings( $content, get_the_ID() );
        return $processed['content'];
    }

    return $content;
}
add_filter( 'the_content', 'red_egg_inject_heading_ids', 20 );

/**
 * Return the flat TOC array for a post (memoized per request).
 * Renders blocks/shortcodes so the heading set matches the frontend.
 *
 * @param int|null $post_id Defaults to the current post.
 * @return array
 */
function red_egg_get_toc( $post_id = null ) {

    static $cache = [];

    if ( null === $post_id ) {
        $post_id = get_the_ID();
    }

    if ( isset( $cache[ $post_id ] ) ) {
        return $cache[ $post_id ];
    }

    $raw       = get_post_field( 'post_content', $post_id );
    $rendered  = do_shortcode( do_blocks( $raw ) );
    $processed = red_egg_process_post_headings( $rendered, $post_id );

    $cache[ $post_id ] = $processed['toc'];
    return $cache[ $post_id ];
}


// ============================================
//  Table of Contents Renderer
// ============================================

/**
 * Build a nested tree from the flat heading list (recursive descent).
 * H2 is the top level; deeper headings nest as children.
 *
 * @param array $items Flat TOC array from red_egg_get_toc().
 * @return array Nested nodes: [ 'id', 'level', 'text', 'children' => [] ]
 */
function red_egg_build_toc_tree( $items ) {

    if ( empty( $items ) ) {
        return [];
    }

    $pos  = 0;
    $base = min( array_column( $items, 'level' ) ) - 1;

    return red_egg_toc_consume( $items, $pos, $base );
}

/**
 * Consume consecutive items deeper than $parent_level into a node list.
 *
 * @param array $items        Flat TOC array.
 * @param int   $pos          Cursor (by reference).
 * @param int   $parent_level Level of the current parent.
 * @return array
 */
function red_egg_toc_consume( $items, &$pos, $parent_level ) {

    $nodes = [];
    $count = count( $items );

    while ( $pos < $count ) {
        $level = (int) $items[ $pos ]['level'];

        if ( $level <= $parent_level ) {
            break;
        }

        $item = $items[ $pos ];
        $pos++;

        $node = [
            'id'       => $item['id'],
            'level'    => $level,
            'text'     => $item['text'],
            'children' => red_egg_toc_consume( $items, $pos, $level ),
        ];

        $nodes[] = $node;
    }

    return $nodes;
}

/**
 * The red caret SVG used to expand/collapse TOC sections.
 *
 * @return string
 */
function red_egg_toc_caret_svg() {
    return '<svg class="post-toc__caret-icon" width="15" height="9" viewBox="0 0 15 9" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true" focusable="false"><path d="M6.61753 8.62341C7.10562 9.12553 7.89828 9.12553 8.38637 8.62341L14.6339 2.19627C15.122 1.69415 15.122 0.87871 14.6339 0.37659C14.1458 -0.12553 13.3532 -0.12553 12.8651 0.37659L7.5 5.89589L2.13491 0.380607C1.64682 -0.121513 0.854158 -0.121513 0.366068 0.380607C-0.122023 0.882727 -0.122023 1.69817 0.366068 2.20029L6.61363 8.62743L6.61753 8.62341Z" fill="#DC2035"/></svg>';
}

/**
 * Render the nested TOC tree as <ul>/<li> markup.
 * Items with children get a caret button; sub-levels start collapsed
 * (see _single.scss + js/toc.js).
 *
 * @param array $nodes Nested tree from red_egg_build_toc_tree().
 * @param bool  $top   True for the outermost (always-visible) list.
 * @return string
 */
function red_egg_render_toc_nodes( $nodes, $top = true ) {

    if ( empty( $nodes ) ) {
        return '';
    }

    $list_class = $top ? 'post-toc__list' : 'post-toc__sublist';
    $html       = '<ul class="' . $list_class . '">';

    foreach ( $nodes as $node ) {
        $has_children = ! empty( $node['children'] );

        $li_class = 'post-toc__item post-toc__item--h' . $node['level'];
        if ( $has_children ) {
            $li_class .= ' has-children';
        }

        $html .= '<li class="' . esc_attr( $li_class ) . '">';
        $html .= '<div class="post-toc__row">';

        if ( $has_children ) {
            $html .= '<button class="post-toc__caret" type="button" aria-expanded="false" aria-label="' . esc_attr__( 'Toggle section', 'red-egg' ) . '">'
                . red_egg_toc_caret_svg()
                . '</button>';
        } else {
            $html .= '<span class="post-toc__caret post-toc__caret--empty" aria-hidden="true"></span>';
        }

        $html .= '<a class="post-toc__link" href="#' . esc_attr( $node['id'] ) . '">' . esc_html( $node['text'] ) . '</a>';
        $html .= '</div><!-- .post-toc__row -->';

        if ( $has_children ) {
            $html .= red_egg_render_toc_nodes( $node['children'], false );
        }

        $html .= '</li>';
    }

    $html .= '</ul>';

    return $html;
}

/**
 * Output the complete Table of Contents box.
 * Collapsible on mobile (toggled via js/toc.js), always open on desktop.
 */
function red_egg_the_toc() {

    $items = red_egg_get_toc();

    if ( empty( $items ) ) {
        return;
    }

    $list = red_egg_render_toc_nodes( red_egg_build_toc_tree( $items ) );

    echo '<div class="post-toc-wrap">';
    echo '<div class="post-toc">';
        echo '<button class="post-toc__toggle" type="button" aria-expanded="false" aria-controls="post-toc-nav">';
            echo '<span class="post-toc__label">' . esc_html__( 'Table of Contents', 'red-egg' ) . '</span>';
            echo '<span class="post-toc__toggle-icon" aria-hidden="true"></span>';
        echo '</button>';
        echo '<nav id="post-toc-nav" class="post-toc__nav" aria-label="' . esc_attr__( 'Table of Contents', 'red-egg' ) . '">';
            echo $list; // phpcs:ignore WordPress.Security.EscapingOutput.OutputNotEscaped -- built from esc_* helpers above.
        echo '</nav>';
    echo '</div><!-- .post-toc -->';
    echo '</div><!-- .post-toc-wrap -->';
}


// ============================================
//  Estimated Read Time
// ============================================

/**
 * Estimated read time in whole minutes (200 wpm, min 1).
 *
 * @param int|null $post_id Defaults to the current post.
 * @return int
 */
function red_egg_read_time( $post_id = null ) {

    if ( null === $post_id ) {
        $post_id = get_the_ID();
    }

    $content = get_post_field( 'post_content', $post_id );
    $text    = wp_strip_all_tags( strip_shortcodes( do_blocks( $content ) ) );
    $words   = str_word_count( $text );

    return max( 1, (int) ceil( $words / 200 ) );
}

/**
 * Echo the read time with label, e.g. "Read time: 4 min".
 */
function red_egg_the_read_time() {
    $minutes = red_egg_read_time();
    printf(
        '<p class="entry-read-time">%s <span>%s</span></p>',
        esc_html__( 'Read time:', 'red-egg' ),
        esc_html( sprintf( _n( '%d min', '%d min', $minutes, 'red-egg' ), $minutes ) )
    );
}


// ============================================
//  Author Attribution
//
//  Image comes from an ACF image field named
//  `author_image` on the user. Optional
//  `author_title` field is shown if present.
//  Falls back to the Gravatar if no ACF image.
// ============================================

/**
 * Output the author bio block for the current post.
 */
function red_egg_the_author_bio() {

    $author_id = (int) get_the_author_meta( 'ID' );
    if ( ! $author_id ) {
        return;
    }

    $name = get_the_author_meta( 'display_name', $author_id );
    $bio  = get_the_author_meta( 'description', $author_id );
    $url  = get_author_posts_url( $author_id );

    $title = '';
    if ( function_exists( 'get_field' ) ) {
        $title = (string) get_field( 'author_title', 'user_' . $author_id );
    }

    // ACF author_image with Gravatar fallback (inc/template-functions.php)
    $image_html = red_egg_get_author_image( $author_id, 'medium', 120 );

    echo '<div class="author-bio">';

        echo '<div class="author-bio__avatar">' . $image_html . '</div>'; // phpcs:ignore WordPress.Security.EscapingOutput.OutputNotEscaped

        echo '<div class="author-bio__body">';
            echo '<p class="author-bio__name"><a href="' . esc_url( $url ) . '">' . esc_html( $name ) . '</a></p>';

            if ( '' !== $title ) {
                echo '<p class="author-bio__title">' . esc_html( $title ) . '</p>';
            }

            if ( '' !== trim( (string) $bio ) ) {
                echo '<p class="author-bio__text">' . esc_html( $bio ) . '</p>';
            }
        echo '</div><!-- .author-bio__body -->';

    echo '</div><!-- .author-bio -->';
}


// ============================================
//  Blob Decoration (PHP mirror of BlobAnimation.View)
//
//  Outputs the same markup the Insights block uses so
//  js/blob-animation.js (GSAP MorphSVG) animates it.
//  Shapes are inline — no assets required.
// ============================================

function red_egg_blob_decoration( $shape = 'shape1', $position = 'center-right', $speed = 12, $extra_class = '' ) {

    // Must match BLOB_SHAPES in support/components/BlobAnimation.js and SHAPES
    // in support/js/blob-animation.js — same point count and 600x484 viewBox,
    // so the MorphSVG loop starts from an identical path (no kinks).
    $shapes = [
        'shape1' => 'M303.4,5.12C292.27,8.85 281.29,15.12 272.08,22.46C262.87,29.8 254.9,39.4 248.15,49.16C241.39,58.93 236.35,70.09 231.57,81.05C226.78,92.01 223.4,103.6 219.43,114.92C215.46,126.24 212.58,138.05 207.75,148.97C202.93,159.88 197.54,170.89 190.46,180.39C183.39,189.9 174.59,198.58 165.31,206C156.02,213.41 145.46,219.65 134.74,224.87C124.03,230.1 112.3,233.29 101.02,237.36C89.74,241.42 77.84,244.19 67.06,249.25C56.28,254.3 45.2,259.99 36.32,267.69C27.43,275.4 19.5,285.22 13.74,295.48C7.97,305.74 3.79,317.64 1.72,329.24C-0.36,340.83 -0.55,353.43 1.27,365.07C3.08,376.7 7.17,388.58 12.6,399.06C18.04,409.54 25.58,419.49 33.86,427.94C42.15,436.4 52.04,443.91 62.33,449.79C72.62,455.68 84.1,460.39 95.59,463.26C107.08,466.14 119.39,467.21 131.26,467.02C143.14,466.83 155.31,465.08 166.83,462.13C178.35,459.17 189.7,454.59 200.4,449.31C211.09,444.02 220.99,437.02 230.99,430.41C240.99,423.8 250.32,416.13 260.41,409.67C270.5,403.21 280.6,396.3 291.52,391.66C302.45,387.01 314.28,382.94 325.97,381.77C337.66,380.61 350.07,382.13 361.65,384.66C373.23,387.19 384.29,392.55 395.44,396.94C406.6,401.33 417.23,407.28 428.57,411C439.92,414.72 451.71,418.04 463.51,419.27C475.32,420.5 487.7,420.33 499.39,418.38C511.07,416.44 522.98,412.77 533.62,407.6C544.25,402.43 554.62,395.47 563.19,387.36C571.76,379.25 579.31,369.27 585.03,358.93C590.75,348.58 595.12,336.88 597.51,325.31C599.9,313.74 600.67,301.22 599.35,289.51C598.04,277.79 594.71,265.64 589.63,255.02C584.56,244.41 577.23,234.15 568.9,225.82C560.58,217.5 550.29,210.18 539.69,205.07C529.09,199.95 516.84,198.14 505.3,195.12C493.76,192.1 479.87,192.89 470.43,186.95C460.99,181.02 453.52,169.94 448.66,159.51C443.8,149.08 443.1,136.21 441.28,124.39C439.46,112.57 440.2,100.22 437.73,88.58C435.26,76.95 432.04,64.94 426.47,54.58C420.9,44.23 413.07,34.29 404.3,26.46C395.53,18.62 384.77,11.98 373.86,7.58C362.95,3.18 350.59,0.48 338.84,0.07C327.1,-0.34 314.53,1.39 303.4,5.12Z',
        'shape2' => 'M294.05,24.94C283.51,29.84 273.29,35.58 262.49,39.76C251.68,43.94 240.56,47.96 229.22,50.01C217.88,52.07 206.05,52.13 194.45,52.1C182.86,52.08 171.25,50.61 159.65,49.88C148.05,49.15 136.43,47.72 124.84,47.73C113.25,47.74 101.36,47.65 90.11,49.96C78.87,52.27 67.42,56.13 57.37,61.59C47.32,67.05 37.65,74.4 29.8,82.71C21.95,91.02 15.11,101.07 10.26,111.43C5.42,121.78 2.09,133.48 0.75,144.83C-0.59,156.18 -0.03,168.31 2.22,179.53C4.46,190.75 8.77,202.05 14.24,212.13C19.71,222.21 27.11,231.62 35.03,239.99C42.95,248.35 52.56,255.25 61.76,262.34C70.95,269.44 81,275.45 90.19,282.55C99.38,289.64 108.88,296.62 116.89,304.93C124.89,313.24 132.06,322.64 138.22,332.42C144.37,342.19 148.93,353.05 153.81,363.59C158.69,374.13 162.52,385.17 167.48,395.68C172.43,406.18 177.15,416.99 183.52,426.61C189.89,436.23 197.18,445.72 205.69,453.4C214.2,461.08 224.25,467.75 234.6,472.7C244.95,477.64 256.45,481.29 267.77,483.08C279.09,484.87 291.18,485.06 302.52,483.44C313.85,481.83 325.4,478.25 335.78,473.38C346.16,468.51 356.23,461.85 364.79,454.23C373.36,446.61 380.94,437.31 387.18,427.65C393.42,417.98 397.48,406.81 402.25,396.22C407.03,385.63 410.43,374.32 415.83,364.1C421.24,353.88 426.99,343.35 434.69,334.91C442.39,326.48 452.18,319.48 462.01,313.47C471.84,307.47 482.95,303.38 493.66,298.89C504.37,294.39 515.61,291.1 526.27,286.5C536.92,281.89 547.97,277.55 557.59,271.26C567.21,264.96 577.11,257.67 583.99,248.73C590.88,239.78 597.08,228.45 598.92,217.58C600.76,206.7 599.29,193.67 595.03,183.49C590.78,173.3 581.85,164.17 573.39,156.48C564.94,148.78 554.26,143.31 544.31,137.32C534.37,131.34 523.45,126.85 513.72,120.57C503.99,114.29 493.95,107.84 485.94,99.64C477.93,91.44 471.92,81.14 465.67,71.38C459.41,61.62 455.06,50.52 448.42,41.07C441.78,31.62 434.88,21.36 425.84,14.69C416.79,8.02 405.22,3.24 394.15,1.07C383.08,-1.11 370.82,0.11 359.41,1.65C348,3.2 336.58,6.44 325.69,10.32C314.8,14.2 304.58,20.03 294.05,24.94Z',
        'shape3' => 'M301.84,57C293.64,64.64 285.2,72.37 275.8,78.32C266.39,84.27 256.01,89.3 245.43,92.71C234.85,96.11 223.46,97.78 212.33,98.75C201.2,99.73 189.85,99.14 178.65,98.54C167.44,97.95 156.29,96.27 145.1,95.2C133.92,94.14 122.72,92.21 111.54,92.16C100.36,92.11 88.76,92.28 78.02,94.87C67.27,97.47 56.11,101.56 47.08,107.73C38.05,113.9 30.24,122.85 23.86,131.89C17.48,140.93 12.59,151.49 8.8,161.96C5.01,172.43 2.55,183.64 1.13,194.71C-0.29,205.78 -0.46,217.23 0.28,228.38C1.03,239.53 2.75,250.82 5.6,261.61C8.46,272.4 12.63,283.04 17.44,293.14C22.24,303.23 27.8,313.22 34.43,322.19C41.05,331.16 48.74,339.71 57.2,346.95C65.65,354.2 75.19,360.72 85.14,365.65C95.1,370.59 106.05,374.37 116.95,376.54C127.84,378.71 139.39,379.33 150.5,378.65C161.6,377.97 172.87,375.63 183.56,372.44C194.24,369.24 204.45,364.2 214.63,359.48C224.81,354.75 234.43,348.77 244.63,344.1C254.83,339.42 265.09,334.33 275.82,331.41C286.56,328.49 297.95,326.64 309.05,326.59C320.14,326.54 331.41,328.9 342.4,331.12C353.38,333.33 364.08,337.01 374.95,339.88C385.81,342.75 396.56,346.33 407.58,348.33C418.59,350.32 429.89,351.95 441.04,351.85C452.18,351.75 463.52,350.13 474.43,347.72C485.34,345.32 496.12,341.63 506.48,337.4C516.85,333.16 527.05,328.13 536.61,322.32C546.16,316.51 555.77,310.19 563.82,302.53C571.86,294.87 579.34,285.94 584.88,276.36C590.42,266.79 594.56,255.87 597.06,245.07C599.55,234.27 600.12,222.72 599.87,211.57C599.62,200.42 597.85,189.13 595.55,178.18C593.24,167.23 589.84,156.41 586.04,145.86C582.24,135.31 577.76,124.92 572.73,114.91C567.69,104.89 562.09,95.05 555.83,85.76C549.56,76.47 542.74,67.39 535.13,59.19C527.53,50.98 519.13,43.28 510.21,36.55C501.29,29.81 491.66,23.64 481.62,18.78C471.58,13.91 460.78,10.27 449.98,7.36C439.18,4.45 427.95,2.37 416.82,1.32C405.7,0.28 394.12,-0.65 383.22,1.09C372.33,2.83 361.16,6.54 351.45,11.78C341.75,17.01 333.24,24.95 324.97,32.48C316.7,40.02 310.04,49.36 301.84,57Z',
    ];

    $d = isset( $shapes[ $shape ] ) ? $shapes[ $shape ] : $shapes['shape1'];

    // Extra modifier class, e.g. 'double-a' / 'double-b' (BlobAnimation "double" position).
    $modifier = $extra_class ? ' blob-decoration--' . esc_attr( $extra_class ) : '';

    $html  = '<div class="blob-decoration blob-decoration--' . esc_attr( $position ) . $modifier . '" data-blob-enabled="true" data-blob-shape="' . esc_attr( $shape ) . '" data-blob-speed="' . esc_attr( $speed ) . '">';
    $html .= '<svg class="blob-decoration__svg" viewBox="0 0 600 484" xmlns="http://www.w3.org/2000/svg" preserveAspectRatio="none" aria-hidden="true" focusable="false">';
    $html .= '<path class="blob-decoration__path" d="' . $d . '" fill="#F2ECE5" />';
    $html .= '</svg>';
    $html .= '</div>';

    return $html;
}


// ============================================
//  Related Posts (single.php)
//
//  Up to 2 posts sharing a category with the current
//  post (falls back to most-recent posts). Rendered in
//  PHP with the Insights block markup/classes so the
//  card + grid styling is shared.
// ============================================

/**
 * @param int $post_id
 * @param int $number
 * @return int[] Post IDs.
 */
function red_egg_get_related_post_ids( $post_id, $number = 2 ) {

    $found = [];
    $cats  = wp_get_post_categories( $post_id );

    if ( ! empty( $cats ) ) {
        $related = new WP_Query( [
            'post_type'           => 'post',
            'posts_per_page'      => $number,
            'post__not_in'        => [ $post_id ],
            'category__in'        => $cats,
            'orderby'             => 'date',
            'order'               => 'DESC',
            'ignore_sticky_posts' => true,
            'no_found_rows'       => true,
            'fields'              => 'ids',
        ] );
        $found = $related->posts;
    }

    // Backfill with recent posts if the category didn't yield enough.
    if ( count( $found ) < $number ) {
        $exclude = array_merge( [ $post_id ], $found );
        $fill    = new WP_Query( [
            'post_type'           => 'post',
            'posts_per_page'      => $number - count( $found ),
            'post__not_in'        => $exclude,
            'orderby'             => 'date',
            'order'               => 'DESC',
            'ignore_sticky_posts' => true,
            'no_found_rows'       => true,
            'fields'              => 'ids',
        ] );
        $found = array_merge( $found, $fill->posts );
    }

    return $found;
}

/**
 * Render a single related-post card (matches Insights markup).
 *
 * @param int $id
 * @return string
 */
function red_egg_related_post_card( $id ) {

    $permalink = get_the_permalink( $id );
    $title     = get_the_title( $id );
    $date      = get_the_date( 'n.j.y', $id );
    $excerpt   = wp_trim_words( get_the_excerpt( $id ), 25, '…' );

    $html  = '<div class="resource-card">';
    $html .= '<div class="resource-extra">';
    $html .= '<a class="resource-wrap" href="' . esc_url( $permalink ) . '">';
    $html .= '<div class="cont-wrap">';
    $html .= '<div class="content">';
    $html .= '<span class="resource-date">' . esc_html( $date ) . '</span>';
    $html .= '<h3 class="resource-title">' . esc_html( $title ) . '</h3>';
    $html .= '<p class="resource-excerpt">' . esc_html( $excerpt ) . '</p>';
    $html .= '<div class="wp-block-button is-style-outline-gray">';
    $html .= '<span class="wp-button wp-block-button__link wp-element-button">' . esc_html__( 'Read More', 'red-egg' ) . '</span>';
    $html .= '</div>';
    $html .= '</div><!-- .content -->';
    $html .= '</div><!-- .cont-wrap -->';
    $html .= '</a>';
    $html .= '</div><!-- .resource-extra -->';
    $html .= '</div><!-- .resource-card -->';

    return $html;
}

/**
 * Output the Related Posts section for the current post.
 */
function red_egg_related_posts() {

    $post_id = get_the_ID();
    $ids     = red_egg_get_related_post_ids( $post_id, 2 );

    if ( empty( $ids ) ) {
        return;
    }

    echo '<section class="insights-block related-posts blob-section">';
        
        echo '<div class="block-wrapper">';
            // Mirrors BlobAnimation's "double" position: shape2 center-right, shape1 lower-left.
            echo red_egg_blob_decoration( 'shape2', 'center-right', 14, 'double-a' ); // phpcs:ignore WordPress.Security.EscapingOutput.OutputNotEscaped
            echo red_egg_blob_decoration( 'shape1', 'bottom-left', 18, 'double-b' );  // phpcs:ignore WordPress.Security.EscapingOutput.OutputNotEscaped
            echo '<header class="insights-block__header related-posts__header">';
                echo '<p class="is-style-section-label wp-block-paragraph">' . esc_html__( 'Insights', 'red-egg' ) . '</p>';
                echo '<h2 class="related-posts__heading">' . esc_html__( 'Related Posts', 'red-egg' ) . '</h2>';
            echo '</header>';
            echo '<div class="resources grid">';
                foreach ( $ids as $rid ) {
                    echo red_egg_related_post_card( $rid ); // phpcs:ignore WordPress.Security.EscapingOutput.OutputNotEscaped
                }
            echo '</div><!-- .resources.grid -->';
        echo '</div><!-- .block-wrapper -->';
    echo '</section><!-- .related-posts -->';
    echo '<div class="wp-block-red-egg-block-squiggle-divider squiggle-divider-block blob-neighbor"><div class="block-wrapper"><div class="squiggle-decoration" data-squiggle-animate="true" data-squiggle-init="1" style="clip-path: inset(0px 0% 0px 0px);"><svg class="squiggle-decoration__svg" width="196" height="29" viewBox="0 0 196 29" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M196 29C184.63 29 178.87 22.535 173.785 16.83C169.085 11.555 165.03 7 156.8 7C148.57 7 144.51 11.555 139.815 16.83C134.73 22.535 128.97 29 117.6 29C106.23 29 100.47 22.535 95.385 16.83C90.685 11.555 86.63 7 78.4 7C70.17 7 66.11 11.555 61.415 16.83C56.33 22.535 50.57 29 39.2 29C27.83 29 22.07 22.535 16.985 16.83C12.29 11.555 8.23 7 0 7V0C11.37 0 17.13 6.465 22.215 12.17C26.915 17.445 30.97 22 39.2 22C47.43 22 51.49 17.445 56.185 12.17C61.27 6.465 67.03 0 78.395 0C89.76 0 95.525 6.465 100.61 12.17C105.31 17.445 109.365 22 117.595 22C125.825 22 129.885 17.445 134.58 12.17C139.665 6.465 145.425 0 156.795 0C168.165 0 173.925 6.465 179.01 12.17C183.71 17.445 187.765 22 195.995 22V29H196Z" fill="#DC2035"></path></svg></div></div></div>';
}

function red_egg_posts_topics(int $id, string $tax = 'category', $label = '') {
    $topics = get_the_terms($id, $tax);

    $head_label = $label == '' ? ucfirst($tax) . ' Tagged' : $label;

    if (!empty($topics) && ($topics instanceof WP_Error) == false) {
    ?>
        <h3 class="footer-header"><?= $head_label; ?></h3>
        <ul class="tax-links link-buttons flex center">
        <?php
            foreach($topics as $topic) {
                $t_id = $topic->term_id;
                $t_name = $topic->name;
                $t_link = get_term_link($t_id, $tax);
                ?>
                    <li class="tax-link"><a href="<?= $t_link; ?>"><?= $t_name; ?></a></li>
                <?php
            }
        ?>
        </ul>
    <?php
    }
}

