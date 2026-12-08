<?php
/**
* Title: Red Egg Bullet List (Deprecated)
* Description: Red Egg Bullet List
* Category: formatting
* Icon: admin-comments
* Keywords: Bullet List
* Mode: preview
*/

 if( have_rows('blocks_bullet_list') ):

        $list_items = [];

        // loop through the rows of data
       while ( have_rows('blocks_bullet_list') ) : the_row();

          $list_item = get_sub_field('blocks_bullet_list_list_item');
          array_push($list_items, $list_item);

       endwhile;

    else :

              // no items

  endif;
?>
<div class="blog-bullet-list-section">
    <ul class="row bullet-list-container-wrap">
	<?php
		if ( ! empty( $list_items ) ) {
			foreach($list_items as $list_item) { ?>
				<li class="list-item-wrap col-md-12">
                    <div class="bullet-icon-wrap">
                        <i class="fal fa-egg bullet-icon red" aria-hidden="true"></i>
                    </div>
                    <div class="text-left bullet-item-wrap">
                        <span class="bullet-item"><?= $list_item ?></span>
                    </div>
                </li>
			<?php }
		}
	?>
    </ul>
</div>