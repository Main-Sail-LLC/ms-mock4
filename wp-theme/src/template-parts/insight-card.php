<?php
/**
 * Insight card for the listing grid. The title link is stretched over the whole card.
 *
 * Args: featured (bool) render the wide featured variant.
 *
 * @package MainSail
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$ms_featured = ! empty( $args['featured'] );
$ms_tag      = $ms_featured ? 'h2' : 'h3';
?>
<article <?php post_class( $ms_featured ? 'insight-card insight-card--featured' : 'insight-card' ); ?>>
	<div class="insight-card-media">
		<?php
		get_template_part(
			'template-parts/insight-media',
			null,
			array(
				'size'  => 'large',
				'sizes' => $ms_featured ? '(min-width: 1024px) 700px, 100vw' : '(min-width: 1024px) 400px, (min-width: 700px) 50vw, 100vw',
				'eager' => $ms_featured,
			)
		);
		?>
	</div>
	<div class="insight-card-body">
		<p class="insight-meta">
			<time datetime="<?php echo esc_attr( get_the_date( 'c' ) ); ?>"><?php echo esc_html( get_the_date( 'F j, Y' ) ); ?></time>
			<span class="insight-meta-sep" aria-hidden="true"></span>
			<span><?php echo esc_html( mainsail_reading_minutes() ); ?> min read</span>
		</p>
		<<?php echo $ms_tag; // phpcs:ignore WordPress.Security.EscapeOutput ?> class="insight-card-title">
			<a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
		</<?php echo $ms_tag; // phpcs:ignore WordPress.Security.EscapeOutput ?>>
		<?php $ms_excerpt = mainsail_insight_excerpt( null, $ms_featured ? 45 : 28 ); ?>
		<?php if ( $ms_excerpt ) : ?>
			<p class="insight-card-excerpt"><?php echo esc_html( $ms_excerpt ); ?></p>
		<?php endif; ?>
	</div>
</article>
