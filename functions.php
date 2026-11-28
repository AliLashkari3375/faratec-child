<?php
/**
 * FARATEC Child — functions
 *
 * Copyright (c) 2026 Ali Lashkari. All Rights Reserved. See LICENSE.
 * Developer: Ali Lashkari — alilashkari020@gmail.com — https://alilashkari.ir/
 *
 * Filters you can use (in a small plugin or at the bottom of this file):
 *   add_filter( 'faratec_preloader_enabled', '__return_false' );        // turn the preloader off
 *   add_filter( 'faratec_preloader_once_per_session', '__return_false' ); // show on every page load
 *   add_filter( 'faratec_preloader_min_ms', fn() => 2200 );             // minimum time the logo animation is shown
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'FARATEC_CHILD_VER', '1.0.0' );

/** Parent + child stylesheet */
add_action( 'wp_enqueue_scripts', function () {
	wp_enqueue_style( 'hello-elementor', get_template_directory_uri() . '/style.css', array(), wp_get_theme( 'hello-elementor' )->get( 'Version' ) );
	wp_enqueue_style( 'faratec-child', get_stylesheet_uri(), array( 'hello-elementor' ), FARATEC_CHILD_VER );
} );

/** Should the preloader run on this request? (never in admin, feeds, REST/AJAX, Elementor editor/preview, Customizer) */
function faratec_preloader_enabled() {
	if ( is_admin() || is_feed() || is_customize_preview() || wp_doing_ajax() || ( defined( 'REST_REQUEST' ) && REST_REQUEST ) ) {
		return false;
	}
	if ( isset( $_GET['elementor-preview'] ) || isset( $_GET['preview'] ) || isset( $_GET['elementor_library'] ) ) { // phpcs:ignore WordPress.Security.NonceVerification
		return false;
	}
	if ( class_exists( '\Elementor\Plugin' ) && isset( \Elementor\Plugin::$instance->preview ) && \Elementor\Plugin::$instance->preview->is_preview_mode() ) {
		return false;
	}
	return (bool) apply_filters( 'faratec_preloader_enabled', true );
}

/**
 * Early inline script: marks <html> so the overlay shows only when JavaScript works,
 * skips repeat visits in the same session, and removes the overlay after 8 s no matter what (safety net).
 */
add_action( 'wp_head', function () {
	if ( ! faratec_preloader_enabled() ) {
		return;
	}
	$once = (bool) apply_filters( 'faratec_preloader_once_per_session', true );
	$min  = max( 800, (int) apply_filters( 'faratec_preloader_min_ms', 1800 ) );
	?>
	<script>
	window.FC_PRE = { once: <?php echo $once ? 'true' : 'false'; ?>, min: <?php echo (int) $min; ?> };
	(function () {
		var r = document.documentElement;
		try { if (FC_PRE.once && sessionStorage.getItem('fc_preloaded')) { return; } } catch (e) {}
		r.classList.add('fc-pre');
		setTimeout(function () { r.classList.remove('fc-pre'); }, 8000);
	})();
	</script>
	<?php
}, 1 );

add_action( 'wp_enqueue_scripts', function () {
	if ( ! faratec_preloader_enabled() ) {
		return;
	}
	$dir = get_stylesheet_directory_uri() . '/assets/';
	wp_enqueue_style( 'faratec-preloader', $dir . 'css/preloader.css', array(), FARATEC_CHILD_VER );
	wp_enqueue_script( 'faratec-gsap', $dir . 'js/vendor/gsap.min.js', array(), '3.12.5', array( 'in_footer' => true ) );
	wp_enqueue_script( 'faratec-preloader', $dir . 'js/preloader.js', array( 'faratec-gsap' ), FARATEC_CHILD_VER, array( 'in_footer' => true ) );
}, 5 );

/** Overlay markup, printed right after <body> */
add_action( 'wp_body_open', function () {
	if ( faratec_preloader_enabled() ) {
		get_template_part( 'template-parts/preloader' );
	}
} );
