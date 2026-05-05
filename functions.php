<?php
/**
 * The Potters House Reading — functions.php
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ! function_exists( 'tphr_setup' ) ) {
function tphr_setup() {
		load_theme_textdomain( 'the-potters-house-reading', get_template_directory() . '/languages' );

	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'editor-styles' );
	add_theme_support( 'wp-block-styles' );
	add_theme_support( 'align-wide' );
	add_theme_support( 'responsive-embeds' );
	add_theme_support(
		'html5',
		[ 'search-form', 'comment-form', 'comment-list', 'gallery', 'caption', 'style', 'script' ]
	);

		add_editor_style( [
			'./style.css',
		] );

		remove_theme_support( 'core-block-patterns' );
	}
}
add_action( 'after_setup_theme', 'tphr_setup' );

/**
 * Register custom pattern category.
 */
function tphr_register_pattern_categories() {
	register_block_pattern_category(
		'tphr-sections',
		[ 'label' => __( 'PHCR Sections', 'the-potters-house-reading' ) ]
	);
}
add_action( 'init', 'tphr_register_pattern_categories' );

/**
 * Enqueue theme stylesheet.
 */
function tphr_enqueue_assets() {
	wp_enqueue_style(
		'tphr-style',
		get_stylesheet_uri(),
		[],
		wp_get_theme()->get( 'Version' )
	);
}
add_action( 'wp_enqueue_scripts', 'tphr_enqueue_assets' );

/**
 * Load custom block styles only when the block is used.
 */
function tphr_enqueue_block_styles() {
	$files = glob( get_template_directory() . '/assets/styles/*.css' ) ?: [];
	foreach ( $files as $file ) {
		$filename   = basename( $file, '.css' );
		$block_name = str_replace( 'core-', 'core/', $filename );
		$version    = filemtime( $file );
		wp_enqueue_block_style(
			$block_name,
			[
				'handle' => "tphr-block-{$filename}",
				'src'    => get_theme_file_uri( "assets/styles/{$filename}.css" ),
				'path'   => get_theme_file_path( "assets/styles/{$filename}.css" ),
				'ver'    => $version,
			]
		);
	}
}
add_action( 'init', 'tphr_enqueue_block_styles' );

/**
 * Scroll-reveal IntersectionObserver — output in footer.
 */
function tphr_scroll_observer() {
	?>
	<script>
	(function () {
	  if (typeof IntersectionObserver === 'undefined') return;

	  var els = document.querySelectorAll('.animate-on-scroll, .fade-up, .slide-in-left');
	  if (els.length) {
	    var io = new IntersectionObserver(function (entries) {
	      entries.forEach(function (e) {
	        if (e.isIntersecting) { e.target.classList.add('is-visible'); io.unobserve(e.target); }
	      });
	    }, { threshold: 0.12, rootMargin: '0px 0px -40px 0px' });
	    els.forEach(function (el) { io.observe(el); });
	  }

	  /* Introducing Jesus section — progress bar + letter animation */
	  var ijSections = document.querySelectorAll('.introducing-jesus-section');
	  if (ijSections.length) {
	    var ijIo = new IntersectionObserver(function (entries) {
	      entries.forEach(function (e) {
	        if (e.isIntersecting) { e.target.classList.add('is-visible'); ijIo.unobserve(e.target); }
	      });
	    }, { threshold: 0.08, rootMargin: '0px 0px -60px 0px' });
	    ijSections.forEach(function (el) { ijIo.observe(el); });
	  }
	})();
	</script>
	<?php
}
add_action( 'wp_footer', 'tphr_scroll_observer' );
