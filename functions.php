<?php
/**
 * v5imraan functions and definitions.
 *
 * @link https://developer.wordpress.org/themes/basics/theme-functions/
 * @package v5imraan
 */

if ( ! defined( '_S_VERSION' ) ) {
	// Bump the version number of the theme on each release.
	define( '_S_VERSION', '1.0.0' );
}

if ( ! function_exists( 'v5imraan_asset_version' ) ) :
	/**
	 * Cache-busting version for a theme asset, based on filemtime.
	 *
	 * @param string $file Path relative to the theme directory.
	 * @return string Version string.
	 */
	function v5imraan_asset_version( $file ) {
		$path = get_stylesheet_directory() . '/' . ltrim( $file, '/' );
		return file_exists( $path ) ? (string) filemtime( $path ) : _S_VERSION;
	}
endif;

if ( ! function_exists( 'v5imraan_asset_file' ) ) :
	/**
	 * Minified copy of a theme asset when one exists, else the source.
	 *
	 * css/blog.css -> css/blog.min.css, js/main.js -> js/main.min.js.
	 * The .min files are built by scripts/minify.js; rerun it after
	 * editing a source file. Pair with v5imraan_asset_version() on the
	 * returned path so the version follows the file actually served.
	 *
	 * @param string $file Path relative to the theme directory.
	 * @return string Path relative to the theme directory.
	 */
	function v5imraan_asset_file( $file ) {
		$file = ltrim( $file, '/' );
		$min  = preg_replace( '/\.(css|js)$/', '.min.$1', $file );
		if ( apply_filters( 'v5imraan_use_minified_assets', true ) && $min !== $file && file_exists( get_stylesheet_directory() . '/' . $min ) ) {
			return $min;
		}
		return $file;
	}
endif;

/**
 * Sets up theme defaults and registers support for various WordPress features.
 *
 * Note that this function is hooked into the after_setup_theme hook, which
 * runs before the init hook. The init hook is too late for some features, such
 * as indicating support for post thumbnails.
 */
function v5imraan_setup() {
	// Make theme available for translation.
	load_theme_textdomain( 'v5imraan', get_stylesheet_directory() . '/languages' );

	// Add default posts and comments RSS feed links to head.
	add_theme_support( 'automatic-feed-links' );

	// Let WordPress manage the document title.
	add_theme_support( 'title-tag' );

	// Enable support for Post Thumbnails on posts and pages.
	add_theme_support( 'post-thumbnails' );

	// Blog card + single post hero image sizes.
	add_image_size( 'v5-blog-card', 660, 440, true );
	add_image_size( 'v5-blog-wide', 1200, 600, true );

	// This theme uses wp_nav_menu() in one location.
	register_nav_menus(
		array(
			'menu-1' => esc_html__( 'Primary', 'v5imraan' ),
		)
	);

	// Switch default core markup for search form, comment form, and comments to HTML5.
	add_theme_support(
		'html5',
		array(
			'search-form',
			'comment-form',
			'comment-list',
			'gallery',
			'caption',
			'style',
			'script',
		)
	);

	// Set up the WordPress core custom background feature.
	add_theme_support(
		'custom-background',
		apply_filters(
			'v5imraan_custom_background_args',
			array(
				'default-color' => 'ffffff',
				'default-image' => '',
			)
		)
	);

	// Add theme support for selective refresh for widgets.
	add_theme_support( 'customize-selective-refresh-widgets' );

	// Add support for core custom logo.
	add_theme_support(
		'custom-logo',
		array(
			'height'      => 250,
			'width'       => 250,
			'flex-width'  => true,
			'flex-height' => true,
		)
	);
}
add_action( 'after_setup_theme', 'v5imraan_setup' );

/**
 * Set the content width in pixels, based on the theme's design and stylesheet.
 *
 * @global int $content_width
 */
function v5imraan_content_width() {
	$GLOBALS['content_width'] = apply_filters( 'v5imraan_content_width', 640 );
}
add_action( 'after_setup_theme', 'v5imraan_content_width', 0 );

/**
 * Register widget area.
 *
 * @link https://developer.wordpress.org/themes/functionality/sidebars/#registering-a-sidebar
 */
function v5imraan_widgets_init() {
	register_sidebar(
		array(
			'name'          => esc_html__( 'Sidebar', 'v5imraan' ),
			'id'            => 'sidebar-1',
			'description'   => esc_html__( 'Add widgets here.', 'v5imraan' ),
			'before_widget' => '<section id="%1$s" class="widget %2$s">',
			'after_widget'  => '</section>',
			'before_title'  => '<h2 class="widget-title">',
			'after_title'   => '</h2>',
		)
	);
}
add_action( 'widgets_init', 'v5imraan_widgets_init' );

/**
 * Enqueue scripts and styles.
 *
 * blog.css is loaded everywhere because post cards also render on
 * the homepage blog strip and the 404 page.
 */
function v5imraan_scripts() {
	$style = v5imraan_asset_file( 'style.css' );
	wp_enqueue_style( 'main-style', get_stylesheet_directory_uri() . '/' . $style, array(), v5imraan_asset_version( $style ) );
	wp_style_add_data( 'main-style', 'rtl', 'replace' );
	if ( 'style.css' !== $style ) {
		wp_style_add_data( 'main-style', 'suffix', '.min' );
	}

	$blog = v5imraan_asset_file( 'css/blog.css' );
	wp_enqueue_style( 'v5-blog', get_stylesheet_directory_uri() . '/' . $blog, array( 'main-style' ), v5imraan_asset_version( $blog ) );

	$nav  = v5imraan_asset_file( 'js/navigation.js' );
	$main = v5imraan_asset_file( 'js/main.js' );
	wp_enqueue_script( 'v5imraan-navigation', get_stylesheet_directory_uri() . '/' . $nav, array(), v5imraan_asset_version( $nav ), true );
	wp_enqueue_script( 'main-js', get_stylesheet_directory_uri() . '/' . $main, array(), v5imraan_asset_version( $main ), true );

	if ( is_singular() && comments_open() && get_option( 'thread_comments' ) ) {
		wp_enqueue_script( 'comment-reply' );
	}
}
add_action( 'wp_enqueue_scripts', 'v5imraan_scripts' );
/**
 * AdSense loader, enqueued through the proper API (with the async
 * attribute and data-ad-client injected via a script_loader_tag
 * filter) instead of a raw <script> echo in wp_head.
 */
function v5imraan_adsense_script_tag( $tag, $handle ) {
	if ( 'v5-adsense' !== $handle ) {
		return $tag;
	}
	return str_replace( '<script', '<script data-ad-client="ca-pub-1106747567696734" async', $tag );
}

/**
 * Ads flag.
 *   0 = ads only on single posts published before IMRAAN_ADS_CUTOFF.
 *   1 = ads on every single post.
 * Pages, archives, search and the homepage never get ads either way.
 * Override with the 'imraan_ads_all_posts' filter.
 */
if ( ! defined( 'IMRAAN_ADS_ALL_POSTS' ) ) {
	define( 'IMRAAN_ADS_ALL_POSTS', 0 );
}
if ( ! defined( 'IMRAAN_ADS_CUTOFF' ) ) {
	define( 'IMRAAN_ADS_CUTOFF', '2014-01-01 00:00:00' );
}

/**
 * Whether the current request may load AdSense.
 *
 * @return bool
 */
function v5imraan_ads_allowed() {
	if ( ! is_singular( 'post' ) ) {
		return false;
	}
	$post_id = get_queried_object_id();
	if ( (bool) apply_filters( 'imraan_ads_all_posts', (bool) IMRAAN_ADS_ALL_POSTS ) ) {
		$allowed = true;
	} else {
		$allowed = get_post_field( 'post_date', $post_id ) < IMRAAN_ADS_CUTOFF;
	}
	return (bool) apply_filters( 'imraan_ads_allowed', $allowed, $post_id );
}

function v5imraan_enqueue_adsense() {
	if ( ! v5imraan_ads_allowed() ) {
		return; // See IMRAAN_ADS_ALL_POSTS above.
	}
	if ( apply_filters( 'v5imraan_consent_gate_third_party', true ) ) {
		return; // Loaded by the consent-gated loader in inc/consent.php.
	}
	wp_enqueue_script( 'v5-adsense', 'https://pagead2.googlesyndication.com/pagead/js/adsbygoogle.js', array(), null, false );
	add_filter( 'script_loader_tag', 'v5imraan_adsense_script_tag', 10, 2 );
}
add_action( 'wp_enqueue_scripts', 'v5imraan_enqueue_adsense' );

/**
 * Custom template tags for this theme.
 */
require get_stylesheet_directory() . '/inc/template-tags.php';

/**
 * Functions which enhance the theme by hooking into WordPress.
 */
require get_stylesheet_directory() . '/inc/template-functions.php';

/**
 * Blog helpers: reading time, breadcrumbs, TOC anchors, related posts.
 */
require get_stylesheet_directory() . '/inc/blog.php';

/**
 * Classic editor enhancements: Code and Code block formats in the
 * editor's "Formats" dropdown.
 */
require get_stylesheet_directory() . '/inc/editor.php';

/**
 * SEO / AIO / GEO layer: JSON-LD schema + social meta tags.
 */
require get_stylesheet_directory() . '/inc/seo.php';

/**
 * llms.txt generator (AI/AEO discovery file), served at /llms.txt.
 */
require get_stylesheet_directory() . '/inc/llms.php';

/**
 * Writing Timeline page data, cache and assets.
 */
require get_stylesheet_directory() . '/inc/timeline.php';

/**
 * Script loading and third-party delays.
 */
require get_stylesheet_directory() . '/inc/performance.php';

/**
 * Consent-gated loader for Ahrefs, Clarity and AdSense (WP Consent API).
 */
require get_stylesheet_directory() . '/inc/consent.php';

/**
 * GA4 custom events and Core Web Vitals.
 */
require get_stylesheet_directory() . '/inc/analytics.php';

/**
 * Load Jetpack compatibility file.
 */
if ( defined( 'JETPACK__VERSION' ) ) {
	require get_stylesheet_directory() . '/inc/jetpack.php';
}

// Disable the block editor for all post types and widgets on this site.
add_filter( 'use_block_editor_for_post', '__return_false' );
add_filter( 'use_block_editor_for_post_type', '__return_false' );
add_filter( 'use_widgets_block_editor', '__return_false' );

/**
 * Send security headers: clickjacking protection, HSTS, MIME-sniffing
 * protection, referrer and permissions policy — and hide the PHP version.
 *
 * Every value is filterable via 'v5imraan_security_headers', so an edge
 * layer (Cloudflare, .htaccess, ...) can later take over any single
 * header by removing it from the array without touching this code. If
 * HSTS is ever enabled at Cloudflare as well, keep the max-age there
 * identical to avoid conflicting directives.
 */
function v5imraan_security_headers() {
	$headers = apply_filters(
		'v5imraan_security_headers',
		array(
			'X-Frame-Options'           => 'SAMEORIGIN',
			'Strict-Transport-Security' => 'max-age=15552000; includeSubDomains',
			'X-Content-Type-Options'    => 'nosniff',
			'Referrer-Policy'           => 'strict-origin-when-cross-origin',
			'Permissions-Policy'        => 'camera=(), microphone=(), geolocation=()',
		)
	);

	foreach ( $headers as $name => $value ) {
		header( $name . ': ' . $value );
	}

	// Stop disclosing the PHP version (x-powered-by).
	header_remove( 'X-Powered-By' );
}
add_action( 'send_headers', 'v5imraan_security_headers' );

/**
 * Keep thin archives out of search indexes.
 *
 * Empty category/tag/taxonomy archives ("Nothing here yet" pages) get
 * noindex automatically, which also covers categories that become empty
 * in the future. Populated archives — including parent hubs that only
 * list child-category posts — stay indexable, because the main archive
 * query already includes descendant posts.
 *
 * Runs on the wp_robots directives array so the result merges cleanly
 * with Yoast's robots output (Yoast builds on the same API since v14).
 *
 * Paginated archives (page 2+) stay indexed unless the site opts in;
 * add this from a plugin or child theme to noindex them:
 *     add_filter( 'v5imraan_noindex_paged_archives', '__return_true' );
 *
 * @param array $robots Associative array of robots meta directives.
 * @return array
 */
function v5imraan_noindex_thin_archives( $robots ) {
	$query   = isset( $GLOBALS['wp_query'] ) ? $GLOBALS['wp_query'] : null;
	$noindex = false;

	if ( $query instanceof WP_Query
		&& ( is_category() || is_tag() || is_tax() )
		&& ! $query->have_posts() ) {
		$noindex = true;
	}

	if ( apply_filters( 'v5imraan_noindex_paged_archives', false ) && is_paged() ) {
		$noindex = true;
	}

	if ( $noindex ) {
		$robots['noindex'] = true;
		unset( $robots['index'] );
	}

	return $robots;
}
add_filter( 'wp_robots', 'v5imraan_noindex_thin_archives', 20 );

/**
 * Allow SVG uploads.
 *
 * @param array $existing_mimes Allowed mime types.
 * @return array
 */
function v5imraan_custom_upload_mimes( $existing_mimes = array() ) {
	$existing_mimes['svg'] = 'image/svg+xml';
	return $existing_mimes;
}
add_filter( 'upload_mimes', 'v5imraan_custom_upload_mimes' );

/**
 * Enable Application Passwords (admin: Users → Profile → Application Passwords).
 *
 * Core only offers them when wp_is_application_passwords_supported() passes
 * (which requires HTTPS); this filter forces availability on so REST API
 * authentication via application passwords always works.
 */
add_filter( 'wp_is_application_passwords_available', '__return_true' );
/**
 * Whole years since an author's oldest published post (minimum 1).
 * The oldest post date is cached in a transient and cleared whenever a post changes status.
 */
function v5imraan_author_years_writing( $author_id ) {
	$author_id = (int) $author_id;
	$key       = 'v5i_author_first_post_' . $author_id;
	$first     = get_transient( $key );
	if ( false === $first ) {
		$oldest = get_posts(
			array(
				'author'           => $author_id,
				'post_type'        => 'post',
				'post_status'      => 'publish',
				'orderby'          => 'date',
				'order'            => 'ASC',
				'posts_per_page'   => 1,
				'fields'           => 'ids',
				'no_found_rows'    => true,
				'suppress_filters' => true,
			)
		);
		$first = $oldest ? get_post_time( 'U', true, $oldest[0] ) : time();
		set_transient( $key, (int) $first, DAY_IN_SECONDS );
	}
	$from  = new DateTime( '@' . (int) $first );
	$years = (int) $from->diff( new DateTime( 'now' ) )->y;
	return max( 1, $years );
}

add_action(
	'transition_post_status',
	function ( $new_status, $old_status, $post ) {
		if ( 'post' === $post->post_type && ( 'publish' === $new_status || 'publish' === $old_status ) ) {
			delete_transient( 'v5i_author_first_post_' . (int) $post->post_author );
		}
	},
	10,
	3
);

/**
 * Give the Jetpack Pinterest "Pin it" image alt text and a size.
 *
 * The share button prints a bare <img> inside its link, so the link has no
 * accessible name and the image has no alt. Only the markup string changes.
 *
 * @param string $markup Sharing buttons markup.
 * @return string
 */
function v5imraan_pinterest_button_alt( $markup ) {
	if ( false === strpos( (string) $markup, 'pinit_fg_' ) ) {
		return $markup;
	}
	return preg_replace(
		'#<img\s+src="(//assets\.pinterest\.com/images/pidgets/pinit_fg_[^"]+)"\s*/?>#',
		'<img src="$1" alt="Save to Pinterest" width="40" height="20" />',
		$markup
	);
}
add_filter( 'jetpack_sharing_display_markup', 'v5imraan_pinterest_button_alt', 20 );
