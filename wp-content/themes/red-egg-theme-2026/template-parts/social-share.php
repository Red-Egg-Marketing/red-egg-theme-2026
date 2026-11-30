<?php
/**
 * Social share links.
 *
 * Plain share URLs built server-side -- no AddToAny script. The a2a kit
 * only wires up its links on the initial page load, so after a Swup
 * swap the buttons had no hrefs and did nothing. These links work on
 * any load. External/mailto hrefs are never intercepted by Swup.
 */
	global $post;
	$fill  = '#424042';
	$url   = rawurlencode( get_permalink( $post->ID ) );
	$title = rawurlencode( wp_strip_all_tags( html_entity_decode( get_the_title( $post->ID ), ENT_QUOTES, 'UTF-8' ) ) );

	$share = [
		'facebook' => 'https://www.facebook.com/sharer/sharer.php?u=' . $url,
		'linkedin' => 'https://www.linkedin.com/sharing/share-offsite/?url=' . $url,
		'twitter'  => 'https://twitter.com/intent/tweet?url=' . $url . '&text=' . $title,
		'email'    => 'mailto:?subject=' . $title . '&body=' . $url,
	];
?>
<h3 class="footer-header">Share this post</h3>
<div class="col-1 share-content flex center">
	<!-- social sharing code -->
	<div class="grid-default flex center share-icons">
		<a class="share-facebook" href="<?php echo esc_url( $share['facebook'] ); ?>" target="_blank" rel="noopener noreferrer" aria-label="<?php echo esc_attr__( 'Share on Facebook', 'red-egg' ); ?>">
			<span>   							 		
				<svg xmlns="http://www.w3.org/2000/svg" width="42" height="42" viewBox="0 0 50 50">
  					<path id="facebook-square-brands" d="M44.643,32H5.357A5.357,5.357,0,0,0,0,37.357V76.643A5.357,5.357,0,0,0,5.357,82H20.675V65H13.644V57h7.031V50.9c0-6.936,4.129-10.768,10.454-10.768a42.6,42.6,0,0,1,6.2.54v6.808h-3.49c-3.439,0-4.511,2.134-4.511,4.323V57H37l-1.228,8H29.325V82H44.643A5.357,5.357,0,0,0,50,76.643V37.357A5.357,5.357,0,0,0,44.643,32Z" transform="translate(0 -32)" fill="<?= $fill; ?>"/>
				</svg>
			</span>
		</a>
		<a class="share-linkedin" href="<?php echo esc_url( $share['linkedin'] ); ?>" target="_blank" rel="noopener noreferrer" aria-label="<?php echo esc_attr__( 'Share on LinkedIn', 'red-egg' ); ?>">
			<span>
				<svg xmlns="http://www.w3.org/2000/svg" width="42" height="42" viewBox="0 0 50 50">
  					<path id="linkedin-brands" d="M46.429,32H3.56A3.587,3.587,0,0,0,0,35.6V78.4A3.587,3.587,0,0,0,3.56,82H46.429A3.6,3.6,0,0,0,50,78.4V35.6A3.6,3.6,0,0,0,46.429,32ZM15.112,74.857H7.7V51h7.422V74.857ZM11.406,47.737a4.3,4.3,0,1,1,4.3-4.3A4.3,4.3,0,0,1,11.406,47.737ZM42.891,74.857H35.48V63.25c0-2.768-.056-6.328-3.85-6.328-3.862,0-4.453,3.013-4.453,6.127V74.857H19.766V51h7.109v3.259h.1A7.806,7.806,0,0,1,34,50.4c7.5,0,8.9,4.944,8.9,11.373Z" transform="translate(0 -32)" fill="<?= $fill; ?>"/>
				</svg>
			</span>
		</a>
		<a class="share-twitter" href="<?php echo esc_url( $share['twitter'] ); ?>" target="_blank" rel="noopener noreferrer" aria-label="<?php echo esc_attr__( 'Share on X', 'red-egg' ); ?>">
			<span>
				<svg xmlns="http://www.w3.org/2000/svg" width="42" height="42" viewBox="0 0 50 50">
  					<path id="twitter-square-brands" d="M44.643,32H5.357A5.359,5.359,0,0,0,0,37.357V76.643A5.359,5.359,0,0,0,5.357,82H44.643A5.359,5.359,0,0,0,50,76.643V37.357A5.359,5.359,0,0,0,44.643,32ZM39.185,49.723c.022.313.022.636.022.949,0,9.676-7.366,20.826-20.826,20.826A20.73,20.73,0,0,1,7.143,68.217a15.421,15.421,0,0,0,1.763.089,14.676,14.676,0,0,0,9.085-3.125A7.329,7.329,0,0,1,11.15,60.1a7.889,7.889,0,0,0,3.3-.134,7.32,7.32,0,0,1-5.859-7.187v-.089a7.315,7.315,0,0,0,3.3.926,7.3,7.3,0,0,1-3.259-6.094,7.228,7.228,0,0,1,.993-3.694,20.784,20.784,0,0,0,15.089,7.656A7.335,7.335,0,0,1,37.21,44.8a14.343,14.343,0,0,0,4.643-1.763,7.3,7.3,0,0,1-3.214,4.029,14.567,14.567,0,0,0,4.219-1.138A15.407,15.407,0,0,1,39.185,49.723Z" transform="translate(0 -32)" fill="<?= $fill; ?>"/>
				</svg>
			</span>
		</a>
		<a class="share-email" href="<?php echo esc_url( $share['email'] ); ?>" aria-label="<?php echo esc_attr__( 'Share by email', 'red-egg' ); ?>">
			<span>
				<svg xmlns="http://www.w3.org/2000/svg" width="42" height="42" viewBox="0 0 50 50">
  					<path id="envelope-square-solid" d="M44.643,32H5.357A5.357,5.357,0,0,0,0,37.357V76.643A5.357,5.357,0,0,0,5.357,82H44.643A5.357,5.357,0,0,0,50,76.643V37.357A5.357,5.357,0,0,0,44.643,32ZM19.879,57.681C9.758,50.336,9.861,50.317,7.143,48.2V45.393a2.679,2.679,0,0,1,2.679-2.679H40.179a2.679,2.679,0,0,1,2.679,2.679V48.2c-2.72,2.117-2.615,2.134-12.736,9.48-1.172.854-3.5,2.915-5.121,2.89C23.381,60.6,21.053,58.537,19.879,57.681Zm22.978-4.947V68.607a2.679,2.679,0,0,1-2.679,2.679H9.821a2.679,2.679,0,0,1-2.679-2.679V52.734c1.558,1.2,3.72,2.817,10.636,7.836,1.581,1.154,4.238,3.588,7.22,3.573,3,.015,5.7-2.46,7.223-3.574C39.138,55.55,41.3,53.938,42.857,52.734Z" transform="translate(0 -32)" fill="<?= $fill; ?>"/>
				</svg>
			</span>
		</a>
	</div><!-- .share-icons -->
</div><!-- .col-1 -->