<?php
/**
 * Insights — the site's blog section.
 *
 * - Listing at /insights (+ /insights/page/N/), owned by the theme via a rewrite rule, so no WP
 *   Page or Settings → Reading change is needed. Recommended post permalink structure:
 *   /insights/%postname%/ (Settings → Permalinks → Custom Structure).
 * - Gated: the listing and every nav/footer "Insights" link exist only once at least one post
 *   is published. Until then /insights is a 404 and the links are not rendered.
 * - Organizational voice: byline is always "Main Sail"; author archives and the public user list
 *   are switched off; comments and pingbacks are off.
 *
 * @package MainSail
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'MAINSAIL_INSIGHTS_SLUG', 'insights' );
define( 'MAINSAIL_INSIGHTS_FIRST_PAGE', 10 ); // Featured card + 9-card grid.
define( 'MAINSAIL_INSIGHTS_PER_PAGE', 9 );    // Later pages: 3×3 grid.
define( 'MAINSAIL_INSIGHTS_REWRITE_VER', '1' );

/* ---------------------------------------------------------------------------
 * Helpers
 * ------------------------------------------------------------------------ */

/**
 * Number of published posts (cached per request).
 *
 * @return int
 */
function mainsail_insights_count() {
	static $count = null;
	if ( null === $count ) {
		$counts = wp_count_posts( 'post' );
		$count  = isset( $counts->publish ) ? (int) $counts->publish : 0;
	}
	return $count;
}

/**
 * Does the Insights section exist yet (at least one published post)?
 *
 * @return bool
 */
function mainsail_has_insights() {
	return mainsail_insights_count() > 0;
}

/**
 * Is this the Insights listing request?
 *
 * @return bool
 */
function mainsail_is_insights_index() {
	return (bool) get_query_var( 'ms_insights' );
}

/**
 * Listing URL (optionally a given page).
 *
 * @param int $page Page number.
 * @return string
 */
function mainsail_insights_url( $page = 1 ) {
	$url = home_url( '/' . MAINSAIL_INSIGHTS_SLUG . '/' );
	return $page > 1 ? $url . 'page/' . (int) $page . '/' : $url;
}

/**
 * Total listing pages: page 1 holds MAINSAIL_INSIGHTS_FIRST_PAGE posts, later pages hold PER_PAGE.
 *
 * @return int
 */
function mainsail_insights_total_pages() {
	$n = mainsail_insights_count();
	if ( $n <= MAINSAIL_INSIGHTS_FIRST_PAGE ) {
		return 1;
	}
	return 1 + (int) ceil( ( $n - MAINSAIL_INSIGHTS_FIRST_PAGE ) / MAINSAIL_INSIGHTS_PER_PAGE );
}

/**
 * Minutes to read a post (≈230 wpm, min 1).
 *
 * @param WP_Post|int|null $post Post.
 * @return int
 */
function mainsail_reading_minutes( $post = null ) {
	$post  = get_post( $post );
	$words = $post ? str_word_count( wp_strip_all_tags( strip_shortcodes( $post->post_content ) ) ) : 0;
	return max( 1, (int) ceil( $words / 230 ) );
}

/**
 * Card excerpt: the hand-written excerpt if there is one, else trimmed body text.
 *
 * @param WP_Post|int|null $post  Post.
 * @param int              $words Word limit for the automatic excerpt.
 * @return string Plain text.
 */
function mainsail_insight_excerpt( $post = null, $words = 30 ) {
	$post = get_post( $post );
	if ( ! $post ) {
		return '';
	}
	if ( has_excerpt( $post ) ) {
		return wp_strip_all_tags( $post->post_excerpt );
	}
	$text = wp_strip_all_tags( strip_shortcodes( excerpt_remove_blocks( $post->post_content ) ) );
	return wp_trim_words( $text, $words, '…' );
}

/* ---------------------------------------------------------------------------
 * Routing
 * ------------------------------------------------------------------------ */

/**
 * /insights, /insights/page/N/ and /insights/feed/.
 */
function mainsail_insights_rewrites() {
	$s = MAINSAIL_INSIGHTS_SLUG;
	add_rewrite_rule( '^' . $s . '/?$', 'index.php?ms_insights=1', 'top' );
	add_rewrite_rule( '^' . $s . '/page/([0-9]{1,})/?$', 'index.php?ms_insights=1&paged=$matches[1]', 'top' );
	add_rewrite_rule( '^' . $s . '/feed/?$', 'index.php?feed=rss2', 'top' );
}
add_action( 'init', 'mainsail_insights_rewrites' );

/**
 * Re-uploading the theme zip ("Replace") does not fire after_switch_theme, so flush the rules
 * once per rewrite version — new routes work without a manual Permalinks → Save.
 */
function mainsail_insights_maybe_flush() {
	if ( get_option( 'mainsail_rewrite_ver' ) !== MAINSAIL_INSIGHTS_REWRITE_VER ) {
		flush_rewrite_rules( false );
		update_option( 'mainsail_rewrite_ver', MAINSAIL_INSIGHTS_REWRITE_VER );
	}
}
add_action( 'init', 'mainsail_insights_maybe_flush', 99 );
add_action( 'after_switch_theme', 'flush_rewrite_rules' );

/**
 * @param array $vars Public query vars.
 * @return array
 */
function mainsail_insights_query_vars( $vars ) {
	$vars[] = 'ms_insights';
	return $vars;
}
add_filter( 'query_vars', 'mainsail_insights_query_vars' );

/**
 * Listing query: newest published posts; page 1 = 10, later pages = 9 (offset-based).
 *
 * @param WP_Query $q Query.
 */
function mainsail_insights_pre_get_posts( $q ) {
	if ( is_admin() || ! $q->is_main_query() || ! $q->get( 'ms_insights' ) ) {
		return;
	}
	$paged = max( 1, (int) $q->get( 'paged' ) );
	$q->set( 'post_type', 'post' );
	$q->set( 'post_status', 'publish' );
	$q->set( 'ignore_sticky_posts', true );
	$q->set( 'orderby', 'date' );
	$q->set( 'order', 'DESC' );
	if ( 1 === $paged ) {
		$q->set( 'posts_per_page', MAINSAIL_INSIGHTS_FIRST_PAGE );
	} else {
		$q->set( 'posts_per_page', MAINSAIL_INSIGHTS_PER_PAGE );
		$q->set( 'offset', MAINSAIL_INSIGHTS_FIRST_PAGE + ( $paged - 2 ) * MAINSAIL_INSIGHTS_PER_PAGE );
	}
}
add_action( 'pre_get_posts', 'mainsail_insights_pre_get_posts' );

/**
 * Don't let canonical redirection rewrite /insights/page/N/ (WP sees a "home" query here).
 *
 * @param string|false $redirect Redirect target.
 * @return string|false
 */
function mainsail_insights_no_canonical( $redirect ) {
	return mainsail_is_insights_index() ? false : $redirect;
}
add_filter( 'redirect_canonical', 'mainsail_insights_no_canonical' );

/**
 * Gate the listing + retire archive types we don't use (author/category/tag/date → /insights).
 */
function mainsail_insights_template_redirect() {
	global $wp_query;

	if ( mainsail_is_insights_index() ) {
		$paged = max( 1, (int) get_query_var( 'paged' ) );
		if ( ! mainsail_has_insights() || $paged > mainsail_insights_total_pages() ) {
			$wp_query->set_404();
			status_header( 404 );
			nocache_headers();
		}
		return;
	}

	if ( is_author() || is_category() || is_tag() || is_date() ) {
		if ( is_feed() ) {
			return;
		}
		$target = mainsail_has_insights() ? mainsail_insights_url() : home_url( '/' );
		wp_safe_redirect( $target, 301 );
		exit;
	}
}
add_action( 'template_redirect', 'mainsail_insights_template_redirect', 2 );

/**
 * Listing template (runs after the marketing router at 99, and beats front-page.php, which the
 * hierarchy would otherwise pick because WP treats this object-less request as the posts "home").
 *
 * @param string $template Resolved template.
 * @return string
 */
function mainsail_insights_template( $template ) {
	if ( mainsail_is_insights_index() && ! is_404() ) {
		return MAINSAIL_DIR . '/insights-index.php';
	}
	return $template;
}
add_filter( 'template_include', 'mainsail_insights_template', 100 );

/**
 * Body classes: drop the misleading "home"/"blog" on the listing; mark Insights surfaces.
 *
 * @param array $classes Classes.
 * @return array
 */
function mainsail_insights_body_class( $classes ) {
	if ( mainsail_is_insights_index() ) {
		$classes   = array_diff( $classes, array( 'home', 'blog' ) );
		$classes[] = 'insights-index';
	}
	if ( is_singular( 'post' ) ) {
		$classes[] = 'insights-single';
	}
	return $classes;
}
add_filter( 'body_class', 'mainsail_insights_body_class' );

/* ---------------------------------------------------------------------------
 * Listing <head>: Yoast would describe this request as the site home, so it is silenced here
 * and the theme prints the title, description, canonical and share tags itself.
 * ------------------------------------------------------------------------ */

/**
 * @return string
 */
function mainsail_insights_description() {
	return 'Perspectives from the Main Sail team on federal programs, engineering, maintenance and logistics, and enterprise technology.';
}

/**
 * Silence Yoast on the listing.
 */
function mainsail_insights_head_strategy() {
	if ( mainsail_is_insights_index() && ! is_404() ) {
		add_filter( 'wpseo_frontend_presenter_classes', '__return_empty_array' );
	}
}
add_action( 'template_redirect', 'mainsail_insights_head_strategy', 3 );

/**
 * @param string $title Document title.
 * @return string
 */
function mainsail_insights_document_title( $title ) {
	if ( mainsail_is_insights_index() && ! is_404() ) {
		$paged = max( 1, (int) get_query_var( 'paged' ) );
		return 'Insights' . ( $paged > 1 ? ' – Page ' . $paged : '' ) . ' | Main Sail';
	}
	return $title;
}
add_filter( 'pre_get_document_title', 'mainsail_insights_document_title', 99 );

/**
 * Meta description, canonical and share tags for the listing.
 */
function mainsail_insights_head_meta() {
	if ( ! mainsail_is_insights_index() || is_404() ) {
		return;
	}
	$paged = max( 1, (int) get_query_var( 'paged' ) );
	$url   = mainsail_insights_url( $paged );
	$desc  = mainsail_insights_description();
	$img   = MAINSAIL_URI . '/brand_assets/og-insights.jpg';
	// Yoast (silenced here) also owns <title> output whenever it is active, so print it directly
	// unless core is still rendering it.
	if ( ! has_action( 'wp_head', '_wp_render_title_tag' ) ) {
		printf( "<title>%s</title>\n", esc_html( mainsail_insights_document_title( '' ) ) );
	}
	printf( "<meta name=\"description\" content=\"%s\">\n", esc_attr( $desc ) );
	printf( "<link rel=\"canonical\" href=\"%s\">\n", esc_url( $url ) );
	printf( "<meta property=\"og:type\" content=\"website\">\n" );
	printf( "<meta property=\"og:site_name\" content=\"Main Sail\">\n" );
	printf( "<meta property=\"og:title\" content=\"%s\">\n", esc_attr( 'Insights | Main Sail' ) );
	printf( "<meta property=\"og:description\" content=\"%s\">\n", esc_attr( $desc ) );
	printf( "<meta property=\"og:url\" content=\"%s\">\n", esc_url( $url ) );
	printf( "<meta property=\"og:image\" content=\"%s\">\n", esc_url( $img ) );
	printf( "<meta name=\"twitter:card\" content=\"summary_large_image\">\n" );
}
add_action( 'wp_head', 'mainsail_insights_head_meta', 2 );

/**
 * Posts without a featured image share the branded default card (Yoast OG/Twitter image).
 *
 * @param object $images Yoast image container.
 */
function mainsail_insights_default_og_image( $images ) {
	if ( is_singular( 'post' ) && ! has_post_thumbnail() && is_object( $images ) && method_exists( $images, 'add_image_by_url' ) ) {
		$images->add_image_by_url( MAINSAIL_URI . '/brand_assets/og-insights.jpg' );
	}
}
add_action( 'wpseo_add_opengraph_images', 'mainsail_insights_default_og_image' );

/**
 * @param string $image Twitter image URL.
 * @return string
 */
function mainsail_insights_default_twitter_image( $image ) {
	if ( is_singular( 'post' ) && ! has_post_thumbnail() ) {
		return MAINSAIL_URI . '/brand_assets/og-insights.jpg';
	}
	return $image;
}
add_filter( 'wpseo_twitter_image', 'mainsail_insights_default_twitter_image' );

/* ---------------------------------------------------------------------------
 * Organizational voice: "Main Sail" byline everywhere, no user enumeration.
 * ------------------------------------------------------------------------ */

/**
 * Hide the public user list from the REST API (editors are logged in and unaffected).
 *
 * @param array $endpoints Endpoints.
 * @return array
 */
function mainsail_hide_rest_users( $endpoints ) {
	if ( ! is_user_logged_in() ) {
		unset( $endpoints['/wp/v2/users'], $endpoints['/wp/v2/users/(?P<id>[\d]+)'] );
	}
	return $endpoints;
}
add_filter( 'rest_endpoints', 'mainsail_hide_rest_users' );

/**
 * Feeds: author is the organization.
 *
 * @param string $name Author display name.
 * @return string
 */
function mainsail_feed_author( $name ) {
	return is_feed() ? 'Main Sail' : $name;
}
add_filter( 'the_author', 'mainsail_feed_author' );

/**
 * oEmbed: author is the organization.
 *
 * @param array $data oEmbed data.
 * @return array
 */
function mainsail_oembed_author( $data ) {
	$data['author_name'] = 'Main Sail';
	$data['author_url']  = home_url( '/' );
	return $data;
}
add_filter( 'oembed_response_data', 'mainsail_oembed_author' );

/**
 * Yoast: no "Written by" Slack/Twitter label and no Person author in the schema graph.
 *
 * @param array $data Enhanced data.
 * @return array
 */
function mainsail_yoast_no_written_by( $data ) {
	unset( $data['Written by'], $data[ __( 'Written by', 'wordpress-seo' ) ] );
	return $data;
}
add_filter( 'wpseo_enhanced_slack_data', 'mainsail_yoast_no_written_by' );
add_filter( 'wpseo_meta_author', '__return_empty_string' );

/**
 * @param array $data Article schema piece.
 * @return array
 */
function mainsail_yoast_article_author( $data ) {
	$data['author'] = array(
		'@type' => 'Organization',
		'name'  => 'Main Sail',
		'url'   => home_url( '/' ),
	);
	return $data;
}
add_filter( 'wpseo_schema_article', 'mainsail_yoast_article_author' );

/**
 * @param array $data WebPage schema piece.
 * @return array
 */
function mainsail_yoast_webpage_author( $data ) {
	unset( $data['author'] );
	return $data;
}
add_filter( 'wpseo_schema_webpage', 'mainsail_yoast_webpage_author' );
add_filter( 'wpseo_schema_needs_author', '__return_false' );

/* ---------------------------------------------------------------------------
 * Comments and pingbacks: off.
 * ------------------------------------------------------------------------ */

/**
 * Remove comment support from posts and pages.
 */
function mainsail_disable_comments_support() {
	remove_post_type_support( 'post', 'comments' );
	remove_post_type_support( 'post', 'trackbacks' );
	remove_post_type_support( 'page', 'comments' );
	remove_post_type_support( 'page', 'trackbacks' );
}
add_action( 'init', 'mainsail_disable_comments_support', 100 );
add_filter( 'comments_open', '__return_false', 20 );
add_filter( 'pings_open', '__return_false', 20 );
add_filter( 'comments_array', '__return_empty_array', 10 );
add_filter( 'feed_links_show_comments_feed', '__return_false' );

/**
 * Pingback header off.
 *
 * @param array $headers Headers.
 * @return array
 */
function mainsail_no_pingback_header( $headers ) {
	unset( $headers['X-Pingback'] );
	return $headers;
}
add_filter( 'wp_headers', 'mainsail_no_pingback_header' );
