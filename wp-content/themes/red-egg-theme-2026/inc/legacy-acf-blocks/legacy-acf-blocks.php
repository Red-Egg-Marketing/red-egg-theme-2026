<?php
/**
 * Legacy ACF Blocks (from red-egg-2022)
 *
 * Registered for backwards compatibility only, so older posts that
 * still contain these acf/* blocks keep rendering and stay editable.
 * Each block.json sets "supports": { "inserter": false }, so the blocks
 * never appear in the inserter, slash menu or block manager.
 *
 *    ┌───────────────────────┐
 *    │  acf/content-section  │  old post  ──►  still renders
 *    │  (inserter: false)    │  new post  ──►  not offered
 *    └───────────────────────┘
 *
 * Field groups live in the database (ACF UI), not in the theme.
 *
 * @package red-egg
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

function red_egg_register_legacy_acf_blocks() {

    if ( ! function_exists( 'acf_register_block_type' ) ) {
        return;
    }

    $blocks = [
        'arrow-cta-button',
        'block-quote',
        'block-quote-alt',
        'bullet-list',
        'content-section',
        'flexible-bullet-list',
        'full-image',
        'gif',
        'hashtag-anchor-link-section',
        'image-text-wrap-section',
        'medium-image',
        'primary-heading',
        'pro-tip',
        'small-image',
        'subheading',
        'takeaway-section',
        'testimonial-color-bg',
        'testimonial-grey-bg',
    ];

    foreach ( $blocks as $block ) {
        register_block_type( __DIR__ . '/blocks/' . $block );
    }
}
add_action( 'init', 'red_egg_register_legacy_acf_blocks' );
