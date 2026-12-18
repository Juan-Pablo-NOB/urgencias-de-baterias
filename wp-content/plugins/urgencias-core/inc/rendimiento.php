<?php
/**
 * Caché de páginas y medios livianos.
 *
 * La caché la hace el propio servidor LiteSpeed de Hostinger, activada desde
 * .htaccess (config/htaccess-cache.conf): sin plugin de caché. Este archivo
 * la vacía cada vez que cambia algo, para que lo publicado se vea al instante.
 *
 * @package UrgenciasCore
 */

defined( 'ABSPATH' ) || exit;

/**
 * Pide a LiteSpeed que vacíe la caché de todo el sitio.
 *
 * Se manda como cabecera de la respuesta del guardado: LiteSpeed la lee y no
 * llega al navegador.
 */
function urgencias_core_vaciar_cache() {
	if ( ! headers_sent() ) {
		header( 'X-LiteSpeed-Purge: *' );
	}
}

/**
 * Cualquier cambio de contenido o diseño vacía la caché: páginas, plantillas,
 * partes, patrones y estilos globales son entradas, así que save_post las cubre.
 *
 * @param int $post_id ID de la entrada.
 */
function urgencias_core_vaciar_al_guardar( $post_id ) {
	if ( wp_is_post_revision( $post_id ) || wp_is_post_autosave( $post_id ) ) {
		return;
	}
	urgencias_core_vaciar_cache();
}
add_action( 'save_post', 'urgencias_core_vaciar_al_guardar' );
add_action( 'deleted_post', 'urgencias_core_vaciar_cache' );
add_action( 'switch_theme', 'urgencias_core_vaciar_cache' );
add_action( 'customize_save_after', 'urgencias_core_vaciar_cache' );
add_action( 'wp_update_nav_menu', 'urgencias_core_vaciar_cache' );
add_action( 'upgrader_process_complete', 'urgencias_core_vaciar_cache' );
add_action( 'activated_plugin', 'urgencias_core_vaciar_cache' );
add_action( 'deactivated_plugin', 'urgencias_core_vaciar_cache' );
add_action( 'update_option_blogname', 'urgencias_core_vaciar_cache' );
add_action( 'update_option_blogdescription', 'urgencias_core_vaciar_cache' );

/**
 * Con la sesión iniciada no se usa la caché: LiteSpeed busca la página
 * guardada antes de leer las reglas del .htaccess, pero separa la caché por
 * la cookie _lscache_vary. Al iniciar sesión se pone; al cerrarla se borra.
 *
 * @param string $cookie Cookie de sesión (no se usa).
 * @param int    $expira Vencimiento de la sesión.
 */
function urgencias_core_cache_sesion( $cookie, $expira ) {
	setcookie(
		'_lscache_vary',
		'sesion',
		array(
			'expires'  => $expira,
			'path'     => '/',
			'secure'   => is_ssl(),
			'httponly' => true,
			'samesite' => 'Lax',
		)
	);
}
add_action( 'set_logged_in_cookie', 'urgencias_core_cache_sesion', 10, 2 );

/**
 * Al cerrar sesión, la cookie se va y vuelve la caché.
 */
function urgencias_core_cache_sin_sesion() {
	setcookie( '_lscache_vary', '', time() - YEAR_IN_SECONDS, '/' );
}
add_action( 'clear_auth_cookie', 'urgencias_core_cache_sin_sesion' );

/**
 * Las fotos JPG o PNG que se suban a Medios generan sus tamaños en WebP:
 * pesan bastante menos y mantienen el rendimiento del sitio.
 *
 * @param array $formatos Formato de salida por tipo MIME.
 * @return array
 */
function urgencias_core_medios_webp( $formatos ) {
	$formatos['image/jpeg'] = 'image/webp';
	$formatos['image/png']  = 'image/webp';
	return $formatos;
}
add_filter( 'image_editor_output_format', 'urgencias_core_medios_webp' );
