<?php
/**
 * Blob stacking order
 *
 * Blob decorations (BlobAnimation) drift up to 200px via GSAP and bleed
 * outside their section by design. To stop them painting over the
 * section ABOVE (and over the content of the section below), every
 * top-level block that holds a blob, and the blocks on either side
 * of it, get a stacking class:
 *
 *      ┌──────────────────────────┐
 *      │  previous   .blob-neighbor   z 2  ← covers upward bleed
 *      ├──────────────────────────┤
 *      │  ╭─blob─╮   .blob-section    z 1  ← own stacking context:
 *      │  ╰──────╯                         blob above its bg,
 *      ├──────────────────────────┤        below its content
 *      │  next       .blob-neighbor   z 2  ← covers downward bleed
 *      └──────────────────────────┘
 *
 * An opaque neighbour hides the bleed at its colour edge; a transparent
 * neighbour lets the blob show through behind its content.
 * When two blob sections touch, the earlier one wins (neighbor), so a
 * blob never covers what comes before it.
 *
 * Styles: support/scss/_blob-animation.scss
 *
 * @package red-egg
 */

/**
 * Block names that must keep their own stacking (sticky nav etc.).
 *
 * @return array
 */
function red_egg_blob_stacking_skip() {
    return apply_filters( 'red_egg_blob_stacking_skip', [
        'red-egg-block/section-nav',
    ] );
}

/**
 * Does this block (or anything inside it) render a blob decoration?
 *
 * @param array $block Parsed block.
 * @return bool
 */
function red_egg_block_has_blob( $block ) {
    $serialized = serialize_block( $block );
    return false !== strpos( $serialized, '"blobEnabled":true' )
        || false !== strpos( $serialized, 'blob-decoration' );
}

/**
 * Mark top-level blocks around blob sections before do_blocks() runs.
 * The marker is a block attribute the render_block filter below reads,
 * so static and dynamic blocks are handled the same way.
 *
 * @param string $content Post content.
 * @return string
 */
function red_egg_blob_stacking_mark( $content ) {
    if ( false === strpos( $content, 'blob' ) || ! has_blocks( $content ) ) {
        return $content;
    }

    $blocks = parse_blocks( $content );

    // Indexes of real top-level blocks (skip whitespace between them)
    $real = [];
    foreach ( $blocks as $i => $block ) {
        if ( ! empty( $block['blockName'] ) ) {
            $real[] = $i;
        }
    }

    // Skipped blocks (sticky nav) keep their own stacking and are
    // stepped over, so the block beyond them is protected instead
    $skip = red_egg_blob_stacking_skip();
    $real = array_values( array_filter( $real, function ( $i ) use ( $blocks, $skip ) {
        return ! in_array( $blocks[ $i ]['blockName'], $skip, true );
    } ) );

    $roles = [];
    foreach ( $real as $pos => $i ) {
        if ( ! red_egg_block_has_blob( $blocks[ $i ] ) ) {
            continue;
        }
        if ( ! isset( $roles[ $i ] ) ) {
            $roles[ $i ] = 'blob-section';
        }
        // Previous block always sits above (even if it is a blob section)
        if ( isset( $real[ $pos - 1 ] ) ) {
            $roles[ $real[ $pos - 1 ] ] = 'blob-neighbor';
        }
        // Next block sits above too, unless it has its own blob
        if ( isset( $real[ $pos + 1 ] ) && ! isset( $roles[ $real[ $pos + 1 ] ] ) ) {
            $next = $real[ $pos + 1 ];
            if ( ! red_egg_block_has_blob( $blocks[ $next ] ) ) {
                $roles[ $next ] = 'blob-neighbor';
            }
        }
    }

    if ( empty( $roles ) ) {
        return $content;
    }

    foreach ( $roles as $i => $role ) {
        $blocks[ $i ]['attrs']['redEggStack'] = $role;
    }

    return serialize_blocks( $blocks );
}
add_filter( 'the_content', 'red_egg_blob_stacking_mark', 8 ); // before do_blocks (9)

/**
 * Add the stacking class to the block's outer element.
 *
 * @param string $block_content Rendered block HTML.
 * @param array  $block         Parsed block.
 * @return string
 */
function red_egg_blob_stacking_class( $block_content, $block ) {
    if ( empty( $block['attrs']['redEggStack'] ) || '' === trim( $block_content ) ) {
        return $block_content;
    }

    $role = $block['attrs']['redEggStack'];
    if ( ! in_array( $role, [ 'blob-section', 'blob-neighbor' ], true ) ) {
        return $block_content;
    }

    // Padding/Margin .View output a <style> before the wrapper: skip it
    $tags = new WP_HTML_Tag_Processor( $block_content );
    while ( $tags->next_tag() ) {
        if ( in_array( $tags->get_tag(), [ 'STYLE', 'SCRIPT', 'LINK' ], true ) ) {
            continue;
        }
        $tags->add_class( $role );
        return $tags->get_updated_html();
    }

    return $block_content;
}
add_filter( 'render_block', 'red_egg_blob_stacking_class', 10, 2 );
