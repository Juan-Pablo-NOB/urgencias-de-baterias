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

require_once get_theme_file_path( 'inc/contacto.php' );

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
 * Hoja de estilos y JS del front.
 */
function urgencias_enqueue_assets() {
	wp_enqueue_style(
		'urgencias',
		get_theme_file_uri( 'assets/css/theme.css' ),
		array(),
		URGENCIAS_VERSION
	);

	wp_enqueue_script(
		'urgencias',
		get_theme_file_uri( 'assets/js/theme.js' ),
		array(),
		URGENCIAS_VERSION,
		array(
			'strategy'  => 'defer',
			'in_footer' => true,
		)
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

/**
 * Favicon SVG para navegadores modernos. El PNG 512 se carga como
 * Ícono del sitio desde el editor (Ajustes → General).
 */
function urgencias_favicon_svg() {
	printf(
		'<link rel="icon" href="%s" type="image/svg+xml">' . "\n",
		esc_url( get_theme_file_uri( 'assets/images/favicon.svg' ) )
	);
}
add_action( 'wp_head', 'urgencias_favicon_svg', 2 );

/**
 * Variaciones de estilo de bloques.
 */
function urgencias_block_styles() {
	register_block_style(
		'core/button',
		array(
			'name'  => 'ghost',
			'label' => __( 'Contorno', 'urgencias' ),
		)
	);
	register_block_style(
		'core/button',
		array(
			'name'  => 'pulse',
			'label' => __( 'CTA con pulso', 'urgencias' ),
		)
	);
	register_block_style(
		'core/group',
		array(
			'name'  => 'night',
			'label' => __( 'Banda destacada', 'urgencias' ),
		)
	);
}
add_action( 'init', 'urgencias_block_styles' );

/**
 * Categoría propia para los patrones del tema.
 */
function urgencias_pattern_categories() {
	register_block_pattern_category(
		'urgencias',
		array( 'label' => __( 'Urgencias de Baterías', 'urgencias' ) )
	);
}
add_action( 'init', 'urgencias_pattern_categories' );
