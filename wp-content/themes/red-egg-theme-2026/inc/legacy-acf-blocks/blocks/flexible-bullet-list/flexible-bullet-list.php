<?php
/**
* Title: Flexible Bullet List (Deprecated)
* Description: Blog flexible bullet list
* Category: formatting
* Icon: admin-comments
* Keywords: testimonial color background
* Mode: preview
*/


$list_items = [];

if( have_rows('blocks_bullet_list') ):

        // loop through the rows of main bullets
        while ( have_rows('blocks_bullet_list') ) : the_row();

          $list_item = get_sub_field('blocks_bullet_list_list_item');
          $inner_bullets = [];

            if( have_rows('blocks_bullet_list_inner_bullet') ):

            // loop through the rows of inner bullets
            while ( have_rows('blocks_bullet_list_inner_bullet') ) : the_row();

              if ( get_sub_field('blocks_bullet_list_inner_bullet_list_item') ):

                $inner_bullet = get_sub_field('blocks_bullet_list_inner_bullet_list_item');
                array_push($inner_bullets, $inner_bullet);


              else :

                // no items

              endif;

            endwhile;
            endif;

            array_push($list_items, [$list_item, $inner_bullets]);

        endwhile;

    else :
        // no items

endif;
?>
<div class="blog-flexible-bullet-list-section">
	<ol class="row bullet-list-container-wrap">
	<?php 
	foreach ($list_items as $key=>$list_item ) {
		?>
		<li class="flexible-bullets-wrap col-md-12">
		
			<?php
			if( get_field('blocks_main_bullets_type') === 'numbered') {
				?>
				<div class="text-left main-bullet-item-wrap numbered">
						 <span class="main-bullet-item"><?= $list_item[0] ?></span>
				</div>
				<?php
			} else {
				?>
					<div class="text-left main-bullet-item-wrap plain">
							 <span class="main-bullet-item"><?= $list_item[0] ?></span>
					</div>
				<?php
			}
			if (array_key_exists(1, $list_item) && sizeof($list_item[1]) > 0) {
				?>
				<ol>
				<?php
					foreach ($list_item[1] as $new_key=>$inner_bullet) {
				 				?>
				 						<?php
				 							foreach($list_item[1] as $new_key=>$inner_bullet) {
				 								?>
				 									<li class="text-left inner-bullet-item-wrap">
				 										<span class="inner-bullet-item">
				 											<?= $inner_bullet ?>
				 										</span>
				 									</li>
				 								<?php
				 							}
				 						?>
				 				<?php
				 	} // end foreach
					?>
				</ol>
				<?php
			} // end if
		} // end for each
			?>
			</li>
	</ol>
</div>
