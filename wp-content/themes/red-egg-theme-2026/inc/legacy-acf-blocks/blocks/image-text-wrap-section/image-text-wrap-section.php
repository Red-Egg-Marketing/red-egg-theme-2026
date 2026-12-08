<?php
/**
* Title: Red Egg Image Text Wrap Section (deprecated)
* Description: Red Egg Image Text Wrap Section
* Category: formatting
* Icon: admin-comments
* Keywords: Image Section Wrap
* Mode: preview
*/

 ?>
 <figure class="img-container float-<?= the_field('blocks_image_text_wrap_image_side') ?>">
   <img class="img-fluid" 
    alt="<?= the_field('blocks_image_text_wrap_image_alt_attribute') ?>"
    src="<?= the_field('blocks_image_text_wrap_image') ?>"
   />
   <?php if (get_field('blocks_image_text_wrap_image_caption')) { ?>
        <figcaption class="text-center image-caption"><?= the_field('blocks_image_text_wrap_image_caption') ?></figcaption> 
   <?php } ?>
   <?php if (get_field('blocks_image_text_wrap_body')) { ?>
      <div classs="image-description">
        <?= the_field('blocks_image_text_wrap_body') ?>
      </div>
   <?php } ?>
 </figure>