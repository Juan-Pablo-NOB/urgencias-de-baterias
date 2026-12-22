<?php
/**
 * Plugin Name:       Urgencias Core
 * Description:       Funciones del sitio de Urgencias de Baterías que no dependen del tema: medición con Consent Mode v2, banner de cookies, datos estructurados, redirecciones y formulario que abre WhatsApp.
 * Version:           0.1.0
 * Requires at least: 6.6
 * Requires PHP:      8.1
 * Author:            Juan Pablo Righi · Tu Profesión Online
 * License:           GPL-2.0-or-later
 * Text Domain:       urgencias-core
 *
 * @package UrgenciasCore
 */

defined( 'ABSPATH' ) || exit;

define( 'URGENCIAS_CORE_VERSION', '0.1.0' );
define( 'URGENCIAS_CORE_DIR', plugin_dir_path( __FILE__ ) );

require_once URGENCIAS_CORE_DIR . 'inc/medicion.php';
require_once URGENCIAS_CORE_DIR . 'inc/cookies.php';
require_once URGENCIAS_CORE_DIR . 'inc/schema.php';
require_once URGENCIAS_CORE_DIR . 'inc/redirecciones.php';
require_once URGENCIAS_CORE_DIR . 'inc/seo.php';
require_once URGENCIAS_CORE_DIR . 'inc/llms.php';
require_once URGENCIAS_CORE_DIR . 'inc/seguridad.php';
require_once URGENCIAS_CORE_DIR . 'inc/rendimiento.php';

/**
 * Número de WhatsApp en formato internacional, sin signos.
 * Toma el del tema si existe; si no, el filtro permite definirlo.
 *
 * @return string
 */
function urgencias_core_telefono() {
	$telefono = function_exists( 'urgencias_contacto' ) ? urgencias_contacto( 'telefono' ) : '';

	/**
	 * Filtra el número de WhatsApp que usa el plugin.
	 *
	 * @param string $telefono Número sin «+» ni espacios (ej. 5493413113112).
	 */
	return (string) apply_filters( 'urgencias_core_telefono', $telefono );
}

/**
 * Registra los bloques del plugin (cada carpeta de blocks/ con su block.json).
 */
function urgencias_core_registrar_bloques() {
	register_block_type( URGENCIAS_CORE_DIR . 'blocks/form-whatsapp' );
}
add_action( 'init', 'urgencias_core_registrar_bloques' );
