<?php
/**
 * Redirecciones 301 de rutas viejas de SitioSimple (sección 6.5 de producción).
 *
 * @package UrgenciasCore
 */

defined( 'ABSPATH' ) || exit;

/**
 * Rutas viejas → nuevas. Se amplía si Search Console muestra otras.
 *
 * @return string[]
 */
function urgencias_core_redirecciones() {
	return (array) apply_filters(
		'urgencias_core_redirecciones',
		array(
			'/auth/facebook/redirect' => '/',
			'/auth/google/redirect'   => '/',
		)
	);
}

/**
 * Aplica la redirección antes de mostrar el 404.
 */
function urgencias_core_redirigir() {
	if ( ! is_404() ) {
		return;
	}

	$ruta = isset( $_SERVER['REQUEST_URI'] ) ? wp_parse_url( esc_url_raw( wp_unslash( $_SERVER['REQUEST_URI'] ) ), PHP_URL_PATH ) : '';
	$ruta = untrailingslashit( (string) $ruta );

	$mapa = urgencias_core_redirecciones();
	if ( $ruta && isset( $mapa[ $ruta ] ) ) {
		wp_safe_redirect( home_url( $mapa[ $ruta ] ), 301 );
		exit;
	}
}
add_action( 'template_redirect', 'urgencias_core_redirigir' );
