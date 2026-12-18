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
