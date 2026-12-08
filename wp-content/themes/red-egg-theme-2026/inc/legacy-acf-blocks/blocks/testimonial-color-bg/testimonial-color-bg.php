<?php
/**
* Title: Red Egg Color Testimonial (Deprecated)
* Description: Red Egg Color Testimonial Quote
* Category: formatting
* Icon: admin-comments
* Keywords: Testimonial
* Mode: preview
*/

 ?>
<figure class="testimonial-service">
    <blockquote>
        <p><?= the_field('blocks_testimonial_color_bg_body') ?></p>
    </blockquote>
    <?php if( get_field('blocks_testimonial_color_bg_name_affiliation') ) { ?>
        <figcaption>
            <cite>&mdash; <?= the_field('blocks_testimonial_color_bg_name_affiliation') ?></cite>
        </figcaption>
    <?php } ?>
</figure>