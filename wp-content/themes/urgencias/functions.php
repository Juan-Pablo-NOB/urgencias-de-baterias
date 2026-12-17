<?php
/**
 * Funciones del tema Urgencias.
 *
 * El tema solo se ocupa de la presentación. La funcionalidad del sitio
 * (schema, scripts, cookies, formularios) vive en el plugin urgencias-core.
 *
 * @package Urgencias
 */

defined( 'ABSPATH' ) || exit;

define( 'URGENCIAS_VERSION', wp_get_theme()->get( 'Version' ) );

/**
 * Soportes del tema.
 */
function urgencias_setup() {
	add_theme_support( 'editor-styles' );
	add_editor_style( 'assets/css/theme.css' );

	// Los patrones del directorio de WordPress no siguen este sistema visual.
	remove_theme_support( 'core-block-patterns' );
}
add_action( 'after_setup_theme', 'urgencias_setup' );

/**
 * Hoja de estilos del front.
 */
function urgencias_enqueue_assets() {
	wp_enqueue_style(
		'urgencias',
		get_theme_file_uri( 'assets/css/theme.css' ),
		array(),
		URGENCIAS_VERSION
	);
}
add_action( 'wp_enqueue_scripts', 'urgencias_enqueue_assets' );

/**
 * Precarga las fuentes que se usan arriba del pliegue.
 */
function urgencias_preload_fonts() {
	$fonts = array( 'archivo-variable-latin.woff2', 'figtree-variable-latin.woff2' );

	foreach ( $fonts as $font ) {
		printf(
			'<link rel="preload" href="%s" as="font" type="font/woff2" crossorigin>' . "\n",
			esc_url( get_theme_file_uri( 'assets/fonts/' . $font ) )
		);
	}
}
add_action( 'wp_head', 'urgencias_preload_fonts', 1 );
