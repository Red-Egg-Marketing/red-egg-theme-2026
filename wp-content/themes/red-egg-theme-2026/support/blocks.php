<?php
/**
 * Custom Gutenberg Blocks
 * 
 * Registers all Red Egg theme blocks.
 * Required from functions.php
 * 
 *    ____          _   _____              
 *   |  _ \ ___  __| | | ____|__ _  __ _   
 *   | |_) / _ \/ _` | |  _| / _` |/ _` |  
 *   |  _ <  __/ (_| | | |__| (_| | (_| |  
 *   |_| \_\___|\__,_| |_____\__, |\__, |  
 *                            |___/ |___/   
 */

// ============================================
//  Block Editor Assets
// ============================================

function red_egg_enqueue_block_editor_assets() {
    $editor_js = get_template_directory() . '/support/assets/js/editor.blocks.js';
    $editor_css = get_template_directory() . '/blocks.editor.css';

    wp_enqueue_script(
        'red-egg-editor-blocks',
        get_template_directory_uri() . '/support/assets/js/editor.blocks.js',
        [
            'wp-i18n',
            'wp-element',
            'wp-blocks',
            'wp-components',
            'wp-editor',
            'wp-block-editor',
            'wp-dom-ready',
            'wp-api-request',
            'wp-hooks',
            'wp-compose',
            'wp-server-side-render',
            'lodash',
        ],
        file_exists( $editor_js ) ? filemtime( $editor_js ) : false,
        true
    );

    // Build the list of available image sizes (registered + core) so
    // the editor's ImageSizePicker can offer them. Derived from WP so
    // it stays in sync with inc/media.php.
    $re_size_names   = get_intermediate_image_sizes();
    $re_size_labels  = apply_filters( 'image_size_names_choose', [] );
    $re_image_sizes  = [];
    foreach ( $re_size_names as $re_size ) {
        $re_w = 0;
        $re_h = 0;
        if ( isset( $GLOBALS['_wp_additional_image_sizes'][ $re_size ] ) ) {
            $re_w = (int) $GLOBALS['_wp_additional_image_sizes'][ $re_size ]['width'];
            $re_h = (int) $GLOBALS['_wp_additional_image_sizes'][ $re_size ]['height'];
        } else {
            $re_w = (int) get_option( "{$re_size}_size_w" );
            $re_h = (int) get_option( "{$re_size}_size_h" );
        }
        $re_image_sizes[] = [
            'name'   => $re_size,
            'label'  => isset( $re_size_labels[ $re_size ] ) ? $re_size_labels[ $re_size ] : $re_size,
            'width'  => $re_w,
            'height' => $re_h,
        ];
    }

    wp_localize_script(
        'red-egg-editor-blocks',
        'redEggEditor',
        [
            'iconsUrl'    => get_template_directory_uri() . '/support/assets/icons.json?ver='
                . filemtime( get_template_directory() . '/support/assets/icons.json' ),
            'themeUri'    => get_template_directory_uri(),
            'imageSizes'  => $re_image_sizes,
        ]
    );

    wp_enqueue_style(
        'red-egg-editor-blocks-css',
        get_template_directory_uri() . '/blocks.editor.css',
        [],
        file_exists( $editor_css ) ? filemtime( $editor_css ) : false
    );
}
add_action( 'enqueue_block_editor_assets', 'red_egg_enqueue_block_editor_assets' );


// ============================================
//  Frontend Assets for Dynamic Blocks
// ============================================

function red_egg_enqueue_block_frontend_assets() {
    // Only load frontend scripts if the blocks are present on the page
    if ( ! is_admin() ) {
        $main_js = get_template_directory() . '/support/assets/js/main.js';

        wp_enqueue_script(
            'red-egg-frontend-blocks',
            get_template_directory_uri() . '/support/assets/js/main.js',
            [
                'wp-element',
                'wp-api-request',
            ],
            file_exists( $main_js ) ? filemtime( $main_js ) : false,
            true
        );
    }
}
add_action( 'wp_enqueue_scripts', 'red_egg_enqueue_block_frontend_assets' );


// ============================================
//  Block Registration
// ============================================

function red_egg_register_blocks() {

    // ---- 1. Hero Background ----
    register_block_type( 'red-egg-block/hero-background', [
        'editor_script' => 'red-egg-editor-blocks',
    ] );

    // ---- 1a. Hero Content (child: text/CTAs) ----
    register_block_type( 'red-egg-block/hero-content', [
        'editor_script' => 'red-egg-editor-blocks',
    ] );

    // ---- 1b. Hero Media (child: image/video) ----
    register_block_type( 'red-egg-block/hero-media', [
        'editor_script' => 'red-egg-editor-blocks',
    ] );

    // ---- 2. Columns Group ----
    register_block_type( 'red-egg-block/columns-group', [
        'editor_script' => 'red-egg-editor-blocks',
    ] );

    // ---- 3. Text Cards Grid ----
    register_block_type( 'red-egg-block/text-cards-grid', [
        'editor_script' => 'red-egg-editor-blocks',
    ] );

    // ---- 3b. Header Intro (reusable section header) ----
    register_block_type( 'red-egg-block/header-intro', [
        'editor_script' => 'red-egg-editor-blocks',
    ] );

    // ---- 3b-i. Header Intro Left (child: label + heading) ----
    register_block_type( 'red-egg-block/header-intro-left', [
        'editor_script' => 'red-egg-editor-blocks',
    ] );

    // ---- 3b-ii. Header Intro Right (child: description + buttons) ----
    register_block_type( 'red-egg-block/header-intro-right', [
        'editor_script' => 'red-egg-editor-blocks',
    ] );

    // ---- 3c. Flip Card (child of Text Cards Grid) ----
    register_block_type( 'red-egg-block/flip-card', [
        'editor_script' => 'red-egg-editor-blocks',
    ] );

    // ---- 3d. Reveal Card (parent) + front/back faces ----
    register_block_type( 'red-egg-block/reveal-card', [
        'editor_script' => 'red-egg-editor-blocks',
    ] );

    register_block_type( 'red-egg-block/reveal-card-front', [
        'editor_script' => 'red-egg-editor-blocks',
    ] );

    register_block_type( 'red-egg-block/reveal-card-back', [
        'editor_script' => 'red-egg-editor-blocks',
    ] );

    // ---- 4. Numbered List Items ----
    register_block_type( 'red-egg-block/numbered-list', [
        'editor_script' => 'red-egg-editor-blocks',
    ] );

    // Numbered List Item (child of numbered-list)
    register_block_type( 'red-egg-block/numbered-list-item', [
        'editor_script' => 'red-egg-editor-blocks',
    ] );

    // Numbered List Items Wrapper (child of numbered-list)
    register_block_type( 'red-egg-block/numbered-list-items', [
        'editor_script' => 'red-egg-editor-blocks',
    ] );

    // ---- 5. Case Studies Slider ----
    register_block_type( 'red-egg-block/case-studies-slider', [
        'editor_script' => 'red-egg-editor-blocks',
    ] );

    // ---- 5a. Case Studies Slider Body (child: slider + CTA row) ----
    register_block_type( 'red-egg-block/case-studies-slider-body', [
        'editor_script' => 'red-egg-editor-blocks',
    ] );

    // ---- 6. Testimonials ----
    // Static block; reviews hydrated client-side from /red-egg/v2/reviews
    register_block_type( 'red-egg-block/testimonials', [
        'editor_script' => 'red-egg-editor-blocks',
    ] );

    // ---- 7. Insights ----
    register_block_type( 'red-egg-block/insights', [
        'editor_script' => 'red-egg-editor-blocks',
    ] );

    // ---- 8. Contact Section ----
    register_block_type( 'red-egg-block/contact-section', [
        'editor_script' => 'red-egg-editor-blocks',
    ] );

    // ---- 8a. Contact Content (child: info, icons, CTAs) ----
    register_block_type( 'red-egg-block/contact-content', [
        'editor_script' => 'red-egg-editor-blocks',
    ] );

    // ---- 8b. Contact Form (child: Gravity Form container) ----
    register_block_type( 'red-egg-block/contact-form', [
        'editor_script' => 'red-egg-editor-blocks',
    ] );
    // ---- Inner Page Blocks ----

    // Hero (inner pages)
    register_block_type( 'red-egg-block/hero', [
        'editor_script' => 'red-egg-editor-blocks',
    ] );

    // Image & Text Columns (child of Columns Group)
    register_block_type( 'red-egg-block/image-text', [
        'editor_script' => 'red-egg-editor-blocks',
    ] );

    // Values Section (navy bg, marquee, value cards)
    register_block_type( 'red-egg-block/values-section', [
        'editor_script' => 'red-egg-editor-blocks',
    ] );

    // Shortcode Section (header-intro + shortcode embed)
    register_block_type( 'red-egg-block/shortcode-section', [
        'editor_script' => 'red-egg-editor-blocks',
    ] );

    // Community Section (eggshell bg, header-intro + image slider)
    register_block_type( 'red-egg-block/community-section', [
        'editor_script' => 'red-egg-editor-blocks',
    ] );

    // Image Slider (child of community-section)
    register_block_type( 'red-egg-block/image-slider', [
        'editor_script' => 'red-egg-editor-blocks',
    ] );

    // Awards Section (eggshell bg, header-intro + award badges slider)
    register_block_type( 'red-egg-block/awards-section', [
        'editor_script' => 'red-egg-editor-blocks',
    ] );

    // Vibe CTA (scrolling marquee + CTA buttons)
    register_block_type( 'red-egg-block/vibe-cta', [
        'editor_script' => 'red-egg-editor-blocks',
    ] );

    // Media Content (standalone two-column section)
    register_block_type( 'red-egg-block/media-content', [
        'editor_script' => 'red-egg-editor-blocks',
    ] );

    // Media Content – Media (child: image/video + blob)
    register_block_type( 'red-egg-block/media-content-media', [
        'editor_script' => 'red-egg-editor-blocks',
    ] );

    // Media Content – Text (child: header-intro + content)
    register_block_type( 'red-egg-block/media-content-text', [
        'editor_script' => 'red-egg-editor-blocks',
    ] );

    // Squiggle Divider (standalone decorative divider)
    register_block_type( 'red-egg-block/squiggle-divider', [
        'editor_script' => 'red-egg-editor-blocks',
    ] );

    // Egg Cluster (decorative hover-to-red eggs)
    register_block_type( 'red-egg-block/egg-cluster', [
        'editor_script' => 'red-egg-editor-blocks',
    ] );

    // Text Columns (parent: two-column text section)
    register_block_type( 'red-egg-block/text-columns', [
        'editor_script' => 'red-egg-editor-blocks',
    ] );

    // Text Columns – Column (child: text column)
    register_block_type( 'red-egg-block/text-columns-col', [
        'editor_script' => 'red-egg-editor-blocks',
    ] );

    // Service List (parent: heading + service rows)
    register_block_type( 'red-egg-block/service-list', [
        'editor_script' => 'red-egg-editor-blocks',
    ] );

    // Service List Item (child of service-list)
    register_block_type( 'red-egg-block/service-list-item', [
        'editor_script' => 'red-egg-editor-blocks',
    ] );

    // Filter Case Studies (dynamic grid with taxonomy filters)
    register_block_type( 'red-egg-block/filter-case-studies', [
        'editor_script' => 'red-egg-editor-blocks',
    ] );

    // Filter Posts (hero + dynamic grid with taxonomy filters)
    register_block_type( 'red-egg-block/filter-posts', [
        'editor_script' => 'red-egg-editor-blocks',
    ] );

    // Hero – Case Study (full-width hero with overlay + accent bar)
    register_block_type( 'red-egg-block/hero-case-study', [
        'editor_script' => 'red-egg-editor-blocks',
    ] );

    // Case Study Stats (key metrics grid)
    register_block_type( 'red-egg-block/case-study-stats', [
        'editor_script' => 'red-egg-editor-blocks',
    ] );

    // Stat Card (child of case-study-stats)
    register_block_type( 'red-egg-block/stat-card', [
        'editor_script' => 'red-egg-editor-blocks',
    ] );

    // Case Study Body (label + free content sections + blob)
    register_block_type( 'red-egg-block/case-study-body', [
        'editor_script' => 'red-egg-editor-blocks',
    ] );

    // Feature Cards (dark section: label + heading + icon card grid)
    register_block_type( 'red-egg-block/feature-cards', [
        'editor_script' => 'red-egg-editor-blocks',
    ] );

    // Header (Single Column) – reusable one-col section header
    register_block_type( 'red-egg-block/header-single', [
        'editor_script' => 'red-egg-editor-blocks',
    ] );

    // Section Nav (sticky on-page anchor nav)
    register_block_type( 'red-egg-block/section-nav', [
        'editor_script' => 'red-egg-editor-blocks',
    ] );

    // Feature Card (child of feature-cards)
    register_block_type( 'red-egg-block/feature-card', [
        'editor_script' => 'red-egg-editor-blocks',
    ] );

    // Case Study Gallery (label + heading + core/gallery)
    register_block_type( 'red-egg-block/case-study-gallery', [
        'editor_script' => 'red-egg-editor-blocks',
    ] );

    // Color Palette (label + heading + color swatch grid)
    register_block_type( 'red-egg-block/color-palette', [
        'editor_script' => 'red-egg-editor-blocks',
    ] );

    // Color Swatch (child of color-palette)
    register_block_type( 'red-egg-block/color-swatch', [
        'editor_script' => 'red-egg-editor-blocks',
    ] );

    // Device Showcase (dark bg section with device mockups)
    register_block_type( 'red-egg-block/device-showcase', [
        'editor_script' => 'red-egg-editor-blocks',
    ] );

    // Device Frame (child: desktop or mobile device with screenshot)
    register_block_type( 'red-egg-block/device-frame', [
        'editor_script' => 'red-egg-editor-blocks',
    ] );

    // Process Steps (parent: header-intro + numbered steps)
    register_block_type( 'red-egg-block/process-steps', [
        'editor_script' => 'red-egg-editor-blocks',
    ] );

    // Process Step (child of process-steps)
    register_block_type( 'red-egg-block/process-step', [
        'editor_script' => 'red-egg-editor-blocks',
    ] );

    // Icon Cards (parent: eyebrow + heading + static icon card grid)
    register_block_type( 'red-egg-block/icon-cards', [
        'editor_script' => 'red-egg-editor-blocks',
    ] );

    // Icon Cards Items Wrapper (child of icon-cards)
    register_block_type( 'red-egg-block/icon-cards-items', [
        'editor_script' => 'red-egg-editor-blocks',
    ] );

    // Icon Card (child of icon-cards-items)
    register_block_type( 'red-egg-block/icon-card', [
        'editor_script' => 'red-egg-editor-blocks',
    ] );

    // ---- Blog: Callout (post content) ----
    register_block_type( 'red-egg-block/callout', [
        'editor_script' => 'red-egg-editor-blocks',
    ] );

    // ---- Blog: FAQ Accordion (parent) ----
    register_block_type( 'red-egg-block/faq-accordion', [
        'editor_script' => 'red-egg-editor-blocks',
    ] );

    // ---- Blog: Accordion Item (child of faq-accordion) ----
    register_block_type( 'red-egg-block/accordion-item', [
        'editor_script' => 'red-egg-editor-blocks',
    ] );

    // ---- Team Members (dynamic: curated GS Team grid) ----
    // Attributes are mirrored here so WP passes them to the
    // render callback (unknown attrs are stripped otherwise).
    register_block_type( 'red-egg-block/team-members', [
        'editor_script'   => 'red-egg-editor-blocks',
        'attributes'      => [
            'memberIds'   => [ 'type' => 'array',  'default' => [] ],
            'shortcodeId' => [ 'type' => 'number', 'default' => 1 ],
            'cardAlign'   => [ 'type' => 'string', 'default' => 'left' ],
            'blockId'     => [ 'type' => 'string' ],
            'className'   => [ 'type' => 'string' ],
            'anchor'      => [ 'type' => 'string' ],
            'padding'     => [ 'type' => 'object', 'default' => [] ],
            'margin'      => [ 'type' => 'object', 'default' => [] ],
        ],
        'render_callback' => 'red_egg_render_team_members',
    ] );
}
add_action( 'init', 'red_egg_register_blocks' );


// ============================================
//  Contact Section Render Callback
//  
//  Processes the form shortcode via PHP so
//  do_shortcode() can run server-side.
// ============================================

function red_egg_render_contact_section( $attributes ) {
    $section_label = esc_html( $attributes['sectionLabel'] );
    $heading       = esc_html( $attributes['heading'] );
    $email         = esc_html( $attributes['email'] );
    $phone         = esc_html( $attributes['phone'] );
    $address_1     = esc_html( $attributes['addressLine1'] );
    $address_2     = esc_html( $attributes['addressLine2'] );
    $shortcode     = $attributes['formShortcode'];
    $padding       = $attributes['padding'];
    $margin        = $attributes['margin'];

    // Build CSS classes
    $classes = 'contact-section wp-block-red-egg-block-contact-section';

    // Build unique ID for inline styles
    $block_id = 'contact-section-' . wp_unique_id();

    // Build inline padding/margin styles
    $inline_style = '';
    $p_unit = ! empty( $padding['unit'] ) ? $padding['unit'] : 'rem';
    if ( ! empty( $padding['paddingtop'] ) ) {
        $inline_style .= 'padding-top:' . esc_attr( $padding['paddingtop'] ) . $p_unit . ';';
    }
    if ( ! empty( $padding['paddingright'] ) ) {
        $inline_style .= 'padding-right:' . esc_attr( $padding['paddingright'] ) . $p_unit . ';';
    }
    if ( ! empty( $padding['paddingbottom'] ) ) {
        $inline_style .= 'padding-bottom:' . esc_attr( $padding['paddingbottom'] ) . $p_unit . ';';
    }
    if ( ! empty( $padding['paddingleft'] ) ) {
        $inline_style .= 'padding-left:' . esc_attr( $padding['paddingleft'] ) . $p_unit . ';';
    }

    $m_unit = ! empty( $margin['unit'] ) ? $margin['unit'] : 'rem';
    if ( ! empty( $margin['margintop'] ) ) {
        $inline_style .= 'margin-top:' . esc_attr( $margin['margintop'] ) . $m_unit . ';';
    }
    if ( ! empty( $margin['marginright'] ) ) {
        $inline_style .= 'margin-right:' . esc_attr( $margin['marginright'] ) . $m_unit . ';';
    }
    if ( ! empty( $margin['marginbottom'] ) ) {
        $inline_style .= 'margin-bottom:' . esc_attr( $margin['marginbottom'] ) . $m_unit . ';';
    }
    if ( ! empty( $margin['marginleft'] ) ) {
        $inline_style .= 'margin-left:' . esc_attr( $margin['marginleft'] ) . $m_unit . ';';
    }

    // Phone href: strip dots
    $phone_href = preg_replace( '/[^0-9]/', '', $phone );

    // Form output
    $form_html = '';
    if ( ! empty( $shortcode ) ) {
        $form_html = '<div class="contact-section__form-shortcode">' . do_shortcode( $shortcode ) . '</div>';
    } else {
        $form_html = '
            <div class="contact-section__form">
                <div class="contact-section__form-row">
                    <input type="text" placeholder="' . esc_attr__( 'First Name', 'red-egg' ) . '" class="contact-section__input" />
                    <input type="text" placeholder="' . esc_attr__( 'Last Name', 'red-egg' ) . '" class="contact-section__input" />
                </div>
                <div class="contact-section__form-row">
                    <input type="tel" placeholder="' . esc_attr__( 'Phone', 'red-egg' ) . '" class="contact-section__input" />
                    <input type="email" placeholder="' . esc_attr__( 'Email', 'red-egg' ) . '" class="contact-section__input" />
                </div>
                <div class="contact-section__form-row">
                    <textarea placeholder="' . esc_attr__( 'Message', 'red-egg' ) . '" class="contact-section__textarea" rows="5"></textarea>
                </div>
                <div class="contact-section__form-submit">
                    <button type="submit" class="btn-gray">
                        <span>' . esc_html__( 'SUBMIT', 'red-egg' ) . '</span>
                        <span class="btn-arrow"></span>
                    </button>
                </div>
            </div>';
    }

    $block_content = '';
    $style_attr = ! empty( $inline_style ) ? ' style="' . esc_attr( $inline_style ) . '"' : '';
    $block_content .= '<section id="' . esc_attr( $block_id ) . '" class="' . esc_attr( $classes ) . '"' . $style_attr . '>';
    $block_content .= '<div class="contact-section__bg"></div>';
    $block_content .= '<div class="block-wrapper">';

    // Left column
    $block_content .= '<div class="contact-section__left">';
    $block_content .= '<p class="contact-section__label">' . $section_label . '</p>';
    $block_content .= '<h2 class="contact-section__heading">' . $heading . '</h2>';
    $block_content .= '<div class="contact-section__info">';
    $block_content .= '<a href="mailto:' . esc_attr( $email ) . '" class="contact-section__info-item">';
    $block_content .= '<span class="contact-section__icon contact-section__icon--email"></span>';
    $block_content .= '<span class="contact-section__info-text">' . $email . '</span>';
    $block_content .= '</a>';
    $block_content .= '<a href="tel:' . esc_attr( $phone_href ) . '" class="contact-section__info-item">';
    $block_content .= '<span class="contact-section__icon contact-section__icon--phone"></span>';
    $block_content .= '<span class="contact-section__info-text">' . $phone . '</span>';
    $block_content .= '</a>';
    $block_content .= '<div class="contact-section__info-item">';
    $block_content .= '<span class="contact-section__icon contact-section__icon--location"></span>';
    $block_content .= '<span class="contact-section__info-text">' . $address_1 . '<br />' . $address_2 . '</span>';
    $block_content .= '</div>';
    $block_content .= '</div>';
    $block_content .= '</div>';

    // Right column
    $block_content .= '<div class="contact-section__right">';
    $block_content .= $form_html;
    $block_content .= '</div>';

    $block_content .= '</div><!-- .block-wrapper -->';
    $block_content .= '</section>';

    return $block_content;
}


// ============================================
//  Testimonials Render Callback
//
//  Outputs header InnerBlocks content + processes
//  the reviews plugin shortcode via do_shortcode().
// ============================================

// Testimonials now render client-side via /red-egg/v2/reviews (see block frontend.js).


// ============================================
//  Team Members Render Callback
//
//  Wraps the GS Team [gsteam] shortcode so the saved
//  shortcode keeps control of layout, columns, popups
//  and the theme's /gs-team/ template override, while
//  the block decides WHICH members show and in what
//  order via the plugin's gs_team_wp_query_args filter.
//  $content is the saved InnerBlocks (Header Intro).
// ============================================

/**
 * Build the scoped <style> block for a dynamic block's padding /
 * margin attributes. Mirrors PaddingSelector.View / MarginSelector.View
 * from support/components so server-rendered blocks get the same
 * desktop + mobile output as static ones.
 *
 * @param string $block_id  Element ID the rules are scoped to.
 * @param array  $padding   The block's `padding` attribute.
 * @param array  $margin    The block's `margin` attribute.
 * @return string           <style> tag, or '' when nothing is set.
 */
function red_egg_spacing_style( $block_id, $padding = [], $margin = [] ) {
    $sides    = [ 'top', 'right', 'bottom', 'left' ];
    $build    = function ( $values, $prop, $unit ) use ( $sides ) {
        $css = '';
        foreach ( $sides as $side ) {
            $key = $prop . $side;
            if ( isset( $values[ $key ] ) && '' !== $values[ $key ] ) {
                $css .= $prop . '-' . $side . ':' . floatval( $values[ $key ] ) . $unit . ';';
            }
        }
        return $css;
    };
    $unit_for = function ( $values, $fallback = 'rem' ) {
        $allowed = [ 'px', '%', 'em', 'rem' ];
        return ( ! empty( $values['unit'] ) && in_array( $values['unit'], $allowed, true ) ) ? $values['unit'] : $fallback;
    };

    $padding = is_array( $padding ) ? $padding : [];
    $margin  = is_array( $margin ) ? $margin : [];

    // Desktop (all widths)
    $desktop  = $build( $padding, 'padding', $unit_for( $padding ) );
    $desktop .= $build( $margin, 'margin', $unit_for( $margin ) );

    // Mobile (at and below the breakpoint, default 767px)
    $mobile_css = '';
    foreach ( [ [ $padding, 'padding' ], [ $margin, 'margin' ] ] as $pair ) {
        list( $values, $prop ) = $pair;
        if ( empty( $values['mobile'] ) || ! is_array( $values['mobile'] ) ) {
            continue;
        }
        $mobile     = $values['mobile'];
        $breakpoint = ! empty( $mobile['breakpoint'] ) ? absint( $mobile['breakpoint'] ) : 767;
        $rules      = $build( $mobile, $prop, $unit_for( $mobile, $unit_for( $values ) ) );
        if ( $rules ) {
            $mobile_css .= '@media (max-width: ' . $breakpoint . 'px) { #' . $block_id . ' { ' . $rules . ' } }';
        }
    }

    if ( ! $desktop && ! $mobile_css ) {
        return '';
    }

    $style = '<style type="text/css">';
    if ( $desktop ) {
        $style .= '#' . $block_id . ' { ' . $desktop . ' }';
    }
    $style .= $mobile_css;
    $style .= '</style>';

    return $style;
}

function red_egg_render_team_members( $attributes, $content = '' ) {
    $member_ids   = ! empty( $attributes['memberIds'] ) ? array_filter( array_map( 'absint', (array) $attributes['memberIds'] ) ) : [];
    $shortcode_id = ! empty( $attributes['shortcodeId'] ) ? absint( $attributes['shortcodeId'] ) : 1;
    $block_id     = ! empty( $attributes['blockId'] ) ? sanitize_html_class( $attributes['blockId'] ) : 'team-members-' . wp_unique_id();
    $padding      = isset( $attributes['padding'] ) ? $attributes['padding'] : [];
    $margin       = isset( $attributes['margin'] ) ? $attributes['margin'] : [];
    $anchor       = ! empty( $attributes['anchor'] ) ? sanitize_html_class( $attributes['anchor'] ) : '';
    $classes      = 'team-members-block wp-block-red-egg-block-team-members';

    // Card alignment inside the GS Team flex row (see _style-block.scss).
    $card_align = ! empty( $attributes['cardAlign'] ) ? $attributes['cardAlign'] : 'left';
    if ( ! in_array( $card_align, [ 'left', 'center', 'right' ], true ) ) {
        $card_align = 'left';
    }
    $classes .= ' cards-align-' . $card_align;

    // Additional CSS class(es) from the block sidebar. WP stores
    // them in the className attribute, so they only reach a dynamic
    // block when the attribute is registered above.
    if ( ! empty( $attributes['className'] ) ) {
        $classes .= ' ' . implode( ' ', array_map( 'sanitize_html_class', preg_split( '/\s+/', trim( $attributes['className'] ) ) ) );
    }

    // An HTML anchor replaces the generated ID so the spacing
    // styles and the anchor link both point at the same element.
    if ( $anchor ) {
        $block_id = $anchor;
    }

    if ( ! shortcode_exists( 'gsteam' ) ) {
        if ( current_user_can( 'edit_posts' ) ) {
            return '<p class="team-members-block team-members-block--missing">' . esc_html__( 'Team Members block: the GS Team plugin is not active.', 'red-egg' ) . '</p>';
        }
        return '';
    }

    // Swap the shortcode's member query for the curated list.
    // post__in ordering keeps the editor's order; dropping the
    // featured-priority flag stops the plugin re-sorting it.
    $query_filter = function ( $args ) use ( $member_ids ) {
        if ( empty( $member_ids ) ) {
            return $args;
        }
        $args['post__in']       = array_values( $member_ids );
        $args['orderby']        = 'post__in';
        $args['posts_per_page'] = -1;
        $args['paged']          = 1;
        unset( $args['offset'], $args['order'], $args['gs_team_featured_priority_sort'] );
        return $args;
    };

    add_filter( 'gs_team_wp_query_args', $query_filter, 20 );
    $team_html = do_shortcode( '[gsteam id="' . $shortcode_id . '"]' );
    remove_filter( 'gs_team_wp_query_args', $query_filter, 20 );

    $block_content  = red_egg_spacing_style( $block_id, $padding, $margin );
    $block_content .= '<div id="' . esc_attr( $block_id ) . '" class="' . esc_attr( $classes ) . '">';
    $block_content .= '<div class="block-wrapper">';
    if ( '' !== trim( (string) $content ) ) {
        $block_content .= '<header class="team-members-block__header">' . $content . '</header>';
    }
    $block_content .= $team_html;
    $block_content .= '</div><!-- .block-wrapper -->';
    $block_content .= '</div><!-- .team-members-block -->';

    return $block_content;
}
