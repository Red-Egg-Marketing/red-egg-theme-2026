<?php
/**
* Title: Red Egg Medium Image (Deprecated)
* Description: Red Egg Medium Image
* Category: formatting
* Icon: admin-comments
* Keywords: Medium Image
* Mode: preview
*/

 ?>
<div class="medium-image-section section-padding-reduced">
  <figure class="img-container">
    <div class="blocks-image-wrapper">
     <img class="medium-image" 
      alt="<?= the_field('blocks_medium_image_alt_attribute') ?>"
      src="<?= the_field('blocks_medium_image_image') ?>"
     />
     <?php if (get_field('blocks_medium_image_caption')) { ?>
          <figcaption class="text-center image-caption"><?= the_field('blocks_medium_image_caption') ?></figcaption> 
     <?php } ?>
   </div>
  </figure>
</div>