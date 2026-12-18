<?php
/**
 * Insight image: the featured image, or the branded fallback panel.
 *
 * Args: size (string) image size; sizes (string) the img sizes attribute.
 *
 * @package MainSail
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$ms_size  = isset( $args['size'] ) ? $args['size'] : 'large';
$ms_sizes = isset( $args['sizes'] ) ? $args['sizes'] : '(min-width: 1024px) 33vw, 100vw';

if ( has_post_thumbnail() ) :
	the_post_thumbnail(
		$ms_size,
		array(
			'class'   => 'insight-media-img',
			'alt'     => '',
			'sizes'   => $ms_sizes,
			'loading' => isset( $args['eager'] ) && $args['eager'] ? 'eager' : 'lazy',
		)
	);
else :
	?>
	<span class="insight-media-fallback" aria-hidden="true">
		<span class="grain-overlay"></span>
		<img src="<?php echo esc_url( MAINSAIL_URI . '/brand_assets/main_sail_logo.png' ); ?>" alt="">
	</span>
	<?php
endif;
