<?php
// Ajustes de rendimiento de la parte pública

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

// ---- jquery-migrate ----
function crushers_remove_jquery_migrate( $scripts ) {
	if ( is_admin() ) {
		return;
	}

	$jquery = $scripts->registered['jquery'] ?? null;
	if ( ! $jquery ) {
		return;
	}

	$jquery->deps = array_diff( $jquery->deps, array( 'jquery-migrate' ) );
}
add_action( 'wp_default_scripts', 'crushers_remove_jquery_migrate' );

// ---- Scripts al pie ----
function crushers_scripts_to_footer() {
	if ( is_customize_preview() ) {
		return;
	}

	remove_action( 'wp_head', 'wp_print_head_scripts', 9 );
}
add_action( 'template_redirect', 'crushers_scripts_to_footer' );

// ---- Emoji ----
function crushers_disable_emoji() {
	remove_action( 'wp_head', 'print_emoji_detection_script', 7 );
	remove_action( 'wp_enqueue_scripts', 'wp_enqueue_emoji_styles' );
	remove_action( 'wp_print_styles', 'print_emoji_styles' );
	remove_action( 'embed_head', 'print_emoji_detection_script' );
	remove_action( 'enqueue_embed_scripts', 'wp_enqueue_emoji_styles' );
}
add_action( 'init', 'crushers_disable_emoji' );
