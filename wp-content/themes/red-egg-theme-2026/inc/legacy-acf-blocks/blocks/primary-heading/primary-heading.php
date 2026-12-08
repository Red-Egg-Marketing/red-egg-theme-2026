<?php
/**
* Title: Red Egg Primary Heading (Deprecated)
* Description: Blog primary heading block
* Category: formatting
* Icon: admin-comments
* Keywords: Heading Primary
* Mode: preview
*/
?>
<?php if (get_field('blocks_primary_header')) { ?>
	<h2><?php the_field('blocks_primary_header') ?></h2>
<?php } ?>
<?php if (get_field('blocks_primary_header_subheading')) { ?>
	<h4><?php the_field('blocks_primary_header_subheading') ?></h4>
<?php } ?>