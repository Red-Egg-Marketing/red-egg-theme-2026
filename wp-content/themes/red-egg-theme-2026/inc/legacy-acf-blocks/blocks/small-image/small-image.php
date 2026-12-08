<?php
/**
* Title: Red Egg Small Image (Deprecated)
* Description: Red Egg Small Image
* Category: formatting
* Icon: admin-comments
* Keywords: Small Image
* Mode: preview
*/

 ?>
 <figure class="img-container">
   <img class="small-image" 
    alt="<?= the_field('blocks_small_image_alt_attribute') ?>"
    src="<?= the_field('blocks_small_image_image') ?>"
   />
   <?php if (get_field('blocks_small_image_caption')) { ?>
        <figcaption class="text-center image-caption"><?= the_field('blocks_small_image_caption') ?></figcaption> 
   <?php } ?>
 </figure>