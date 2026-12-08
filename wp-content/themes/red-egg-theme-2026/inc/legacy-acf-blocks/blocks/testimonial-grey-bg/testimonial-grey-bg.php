<?php
/**
* Title: Red Egg Color Testimonial (Deprecated)
* Description: Red Egg Grey Testimonial Quote
* Category: formatting
* Icon: admin-comments
* Keywords: Testimonial
* Mode: preview
*/

 ?>
<figure class="break-out-row testimonial testimonial-service heading-overlay-grey section-padding-reduced">
    <div class="container-fluid">
        <div class="container">
            <blockquote>
                <p><?= the_field('blocks_testimonial_grey_bg_body') ?></p>
            </blockquote>
            <?php if( get_field('blocks_testimonial_grey_bg_name_affiliation') ) { ?>
                <figcaption>
                    <cite>&mdash; <?= the_field('blocks_testimonial_grey_bg_name_affiliation') ?></cite>
                </figcaption>
            <?php } ?>
        </div>
    </div>
</figure>