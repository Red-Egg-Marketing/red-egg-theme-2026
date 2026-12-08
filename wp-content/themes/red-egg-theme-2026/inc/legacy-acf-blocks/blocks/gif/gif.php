<?php
/**
* Title: Red Egg Gif Image (Deprecated)
* Description: Red Egg Gif Image
* Category: formatting
* Icon: admin-comments
* Keywords: gif, image
* Mode: preview
*/

 ?>
 <figure class="img-container gif-image-section">
    <img 
        class="img-fluid"
        alt="<?= the_field('blocks_gif_image_alt_attribute') ?>"
        src="<?= the_field('blocks_gif_image_image') ?>"
    />
    <?php if(get_field('blocks_gif_image_caption')) { ?>
        <figcaption class="image-caption"><?= the_field('blocks_gif_image_caption') ?></figcaption>
    <?php } ?>
</figure>