<?php
/**
 * Insights listing (/insights, /insights/page/N/).
 *
 * Page 1: newest post as the featured card, then up to 9 cards. Later pages: up to 9 cards.
 * Loaded by mainsail_insights_template(); gated in mainsail_insights_template_redirect().
 *
 * @package MainSail
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$ms_paged = max( 1, (int) get_query_var( 'paged' ) );
$ms_total = mainsail_insights_total_pages();

get_header();
?>
<section id="main" class="hero hero-short hero-typography insights-hero">
	<div class="hero-bg">
		<div class="hero-radial-accent"></div>
		<div class="grain-overlay"></div>
	</div>
	<div class="container">
		<div class="hero-content reveal">
			<h1>Insights</h1>
			<p>Perspectives from the Main Sail team on federal programs, engineering, maintenance and logistics, and enterprise technology.</p>
		</div>
	</div>
</section>

<section class="insights-list" aria-label="<?php echo esc_attr( $ms_paged > 1 ? sprintf( 'Insights, page %d', $ms_paged ) : 'Latest insights' ); ?>">
	<div class="container">
		<?php
		$ms_grid_open = false;
		$ms_first     = ( 1 === $ms_paged );
		while ( have_posts() ) :
			the_post();
			if ( $ms_first ) {
				get_template_part( 'template-parts/insight-card', null, array( 'featured' => true ) );
				$ms_first = false;
				continue;
			}
			if ( ! $ms_grid_open ) {
				echo '<div class="insights-grid">';
				$ms_grid_open = true;
			}
			get_template_part( 'template-parts/insight-card' );
		endwhile;
		if ( $ms_grid_open ) {
			echo '</div>';
		}
		?>

		<?php if ( $ms_total > 1 ) : ?>
			<nav class="insights-pagination" aria-label="Insights pages">
				<?php
				// Absolute URLs built from mainsail_insights_url() (paginate_links would derive them
				// from the "home" query and point at /page/N/).
				if ( $ms_paged > 1 ) {
					printf( '<a class="insights-page insights-page--step" href="%s" rel="prev">Newer</a>', esc_url( mainsail_insights_url( $ms_paged - 1 ) ) );
				}
				for ( $ms_p = 1; $ms_p <= $ms_total; $ms_p++ ) {
					if ( $ms_p === $ms_paged ) {
						printf( '<span class="insights-page is-current" aria-current="page">%d</span>', (int) $ms_p );
					} else {
						printf( '<a class="insights-page" href="%s" aria-label="Page %d">%d</a>', esc_url( mainsail_insights_url( $ms_p ) ), (int) $ms_p, (int) $ms_p );
					}
				}
				if ( $ms_paged < $ms_total ) {
					printf( '<a class="insights-page insights-page--step" href="%s" rel="next">Older</a>', esc_url( mainsail_insights_url( $ms_paged + 1 ) ) );
				}
				?>
			</nav>
		<?php endif; ?>
	</div>
</section>
<?php
get_footer();
