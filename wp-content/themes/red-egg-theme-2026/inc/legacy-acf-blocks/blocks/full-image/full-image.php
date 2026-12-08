<?php
/**
* Title: Full Image (deprecated)
* Description: Red Egg Full Image
* Category: formatting
* Icon: admin-comments
* Keywords: Full Image
* Mode: preview
*/

 ?>
 <figure class="img-container">
   <img class="full-image" 
    alt="<?= the_field('blocks_full_image_alt_attribute') ?>"
    src="<?= the_field('blocks_full_image_image') ?>"
   />
   <?php if (get_field('blocks_full_image_caption')) { ?>
        <figcaption class="text-center image-caption"><?= the_field('blocks_full_image_caption') ?></figcaption> 
   <?php } ?>
 </figure>