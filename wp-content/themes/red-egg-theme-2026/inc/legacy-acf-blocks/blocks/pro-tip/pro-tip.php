<?php
/**
* Title: Pro Tip Block (Deprecated)
* Description: Pro Tip Block
* Category: formatting
* Icon: admin-comments
* Keywords: testimonial color background
* Mode: preview
*/
?>
<div class="pro-tip-block-section block-with-margin">
	<div class="pro-tip-block col-inner">
		<i class="<?php the_field('blocks_pro_tip_block_icon')?> pro-tip-block-icon"></i>
		<h4 class="pro-tip-block-heading"><?php the_field('blocks_pro_tip_block_heading') ?></h4>
		<div class="lead cta-block-content"><?php the_field('blocks_pro_tip_block_content') ?></div>
		<?php
			if (get_field('blocks_pro_tip_block_cta_link')) {
				?>
					<a href="<?php the_field('blocks_pro_tip_block_cta_link') ?>"><?php the_field('blocks_pro_tip_block_cta_text') ?></a>
				<?php
			}
		?>
		</div>
</div>