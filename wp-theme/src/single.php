<?php
/**
 * Single Insight (blog post).
 *
 * Reading column, "Main Sail" byline, optional featured image, branded prose, closing contact
 * band. Also serves draft Previews (?p=…&preview=true).
 *
 * @package MainSail
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();

while ( have_posts() ) :
	the_post();
	$ms_index = mainsail_has_insights() ? mainsail_insights_url() : '';
	?>
	<article id="main" <?php post_class( 'insight-single' ); ?>>
		<header class="insight-single-header">
			<div class="insight-column">
				<?php if ( $ms_index ) : ?>
					<a class="insight-kicker" href="<?php echo esc_url( $ms_index ); ?>">Insights</a>
				<?php else : ?>
					<span class="insight-kicker insight-kicker--static">Insights</span>
				<?php endif; ?>
				<h1 class="insight-title"><?php the_title(); ?></h1>
				<?php if ( has_excerpt() ) : ?>
					<p class="insight-dek"><?php echo esc_html( wp_strip_all_tags( get_the_excerpt() ) ); ?></p>
				<?php endif; ?>
				<p class="insight-meta insight-meta--byline">
					<span>By Main Sail</span>
					<span class="insight-meta-sep" aria-hidden="true"></span>
					<time datetime="<?php echo esc_attr( get_the_date( 'c' ) ); ?>"><?php echo esc_html( get_the_date( 'F j, Y' ) ); ?></time>
					<span class="insight-meta-sep" aria-hidden="true"></span>
					<span><?php echo esc_html( mainsail_reading_minutes() ); ?> min read</span>
				</p>
			</div>
		</header>

		<?php if ( has_post_thumbnail() ) : ?>
			<figure class="insight-lead">
				<?php
				the_post_thumbnail(
					'full',
					array(
						'class'   => 'insight-lead-img',
						'sizes'   => '(min-width: 1120px) 1080px, 100vw',
						'loading' => 'eager',
					)
				);
				$ms_caption = get_the_post_thumbnail_caption();
				if ( $ms_caption ) :
					?>
					<figcaption><?php echo esc_html( $ms_caption ); ?></figcaption>
				<?php endif; ?>
			</figure>
		<?php endif; ?>

		<div class="insight-column">
			<div class="insight-prose ops-page-content">
				<?php the_content(); ?>
			</div>
			<?php if ( $ms_index ) : ?>
				<p class="insight-back"><a href="<?php echo esc_url( $ms_index ); ?>"><span aria-hidden="true">←</span> All Insights</a></p>
			<?php endif; ?>
		</div>
	</article>
	<?php
endwhile;
?>

<section class="cta-band">
	<div class="cta-band-bg">
		<div class="grain-overlay" style="opacity:0.15;"></div>
	</div>
	<div class="container">
		<div class="cta-band-content reveal">
			<h2>Talk to our team</h2>
			<p>Tell us about your program. We'll connect you with the people who do this work every day.</p>
			<a href="<?php echo esc_url( home_url( '/contact' ) ); ?>" class="btn btn-white btn-lg">Contact Main Sail</a>
		</div>
	</div>
</section>
<?php
get_footer();
