<?php
/**
* Title: Red Egg Block Quote (Deprecated)
* Description: Red Egg Block Quote
* Category: formatting
* Icon: admin-comments
* Keywords: Quote
* Mode: preview
*/

 ?>
 <figure class="block-quote-section">
    <blockquote>
       <p><?= the_field('blocks_quotation_link_quote') ?></p>  
    </blockquote>
    <?php if ( get_field('blocks_quotation_link_link_text')) { ?>
        <figcaption>
            <cite>
                <a 
                    target="_blank"
                    href="<?= the_field('blocks_quotation_link_link_url') ?>"
                >
                    <?= the_field('blocks_quotation_link_link_text') ?>
                </a>
            </cite>
        </figcaption>
    <?php } ?>
</figure>