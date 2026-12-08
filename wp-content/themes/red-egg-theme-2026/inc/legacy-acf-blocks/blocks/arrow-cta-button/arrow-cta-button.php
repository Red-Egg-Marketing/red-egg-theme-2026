<?php
/**
* Title: Red Egg Arrow CTA Button (Deprecated)
* Description: Red Egg Arrow CTA Button
* Category: formatting
* Icon: admin-comments
* Keywords: arrow, cta, button
* Mode: preview
*/

 ?>
 <div class="wp-block-buttons">
    <div class="wp-block-button is-style-solid-red-arrow">
        <a 
            class="wp-block-button__link wp-element-button"
            href="<?= the_field('blocks_arrow_cta_link') ?>"
        >
            <?= the_field('blocks_arrow_cta_text') ?>
        </a>
    </div>
 </div>