<?php
/**
 * Crea las páginas del sitio y los patrones sincronizados a partir de contenido/.
 *
 * Uso (local):        bin/wp eval-file bin/seed-paginas.php
 * Pisar lo existente: bin/wp eval-file bin/seed-paginas.php actualizar
 * En Hostinger:       wp eval-file seed-paginas.php (con la carpeta contenido/ al lado)
 *
 * Sin «actualizar» solo crea lo que falta: nunca pisa una página que el
 * cliente ya editó. Los patrones sincronizados se crean primero porque las
 * localidades los referencian por ID.
 *
 * @package Urgencias
 */

defined( 'ABSPATH' ) || exit;

$urgencias_dir = dirname( __DIR__ ) . '/contenido/';
if ( ! is_dir( $urgencias_dir ) ) {
	$urgencias_dir = __DIR__ . '/contenido/';
}

require_once $urgencias_dir . 'bloques.php';
require_once $urgencias_dir . 'sincronizados.php';
require_once $urgencias_dir . 'servicios.php';
require_once $urgencias_dir . 'auxilio.php';
require_once $urgencias_dir . 'contacto.php';
require_once $urgencias_dir . 'localidades.php';
require_once $urgencias_dir . 'moura.php';

$urgencias_actualizar = isset( $args ) && in_array( 'actualizar', (array) $args, true );

// El contenido es nuestro y de confianza: sin el filtro que limpia HTML de usuarios.
kses_remove_filters();

/**
 * Crea o actualiza una entrada por slug.
 *
 * @param string $tipo       Tipo de entrada (page o wp_block).
 * @param string $slug       Slug.
 * @param string $titulo     Título.
 * @param string $contenido  Marcado de bloques.
 * @param bool   $actualizar Si se pisa el contenido existente.
 * @param string $plantilla  Plantilla de página (vacío = la predeterminada).
 * @return int ID de la entrada.
 */
function urgencias_seed_upsert( $tipo, $slug, $titulo, $contenido, $actualizar, $plantilla = '' ) {
	$existe = get_page_by_path( $slug, OBJECT, $tipo );

	if ( $existe && ! $actualizar ) {
		WP_CLI::log( "· {$tipo} «{$titulo}» ya existe (sin cambios)" );
		return $existe->ID;
	}

	$datos = array(
		'post_type'    => $tipo,
		'post_name'    => $slug,
		'post_title'   => $titulo,
		'post_content' => $contenido,
		'post_status'  => 'publish',
	);
	if ( $existe ) {
		$datos['ID'] = $existe->ID;
	}

	$id = wp_insert_post( wp_slash( $datos ), true );
	if ( is_wp_error( $id ) ) {
		WP_CLI::error( $id->get_error_message() );
	}

	if ( $plantilla ) {
		update_post_meta( $id, '_wp_page_template', $plantilla );
	}

	WP_CLI::log( ( $existe ? '↻ ' : '+ ' ) . "{$tipo} «{$titulo}» (#{$id})" );
	return $id;
}

// 1 · Patrones sincronizados.
$urgencias_refs = array();
foreach ( urgencias_sincronizados() as $urgencias_slug => $urgencias_patron ) {
	$urgencias_refs[ $urgencias_slug ] = urgencias_seed_upsert( 'wp_block', 'localidades-' . $urgencias_slug, $urgencias_patron[0], $urgencias_patron[1], $urgencias_actualizar );
}

// 2 · Páginas principales.
$urgencias_paginas = array(
	'cambio-de-bateria-a-domicilio' => array( 'Cambio de batería a domicilio', urgencias_contenido_servicios() ),
	'auxilio-de-bateria-rosario'    => array( 'Auxilio de batería', urgencias_contenido_auxilio() ),
	'contacto'                      => array( 'Contacto', urgencias_contenido_contacto() ),
	'baterias-moura-rosario'        => array( 'Baterías Moura en Rosario', urgencias_contenido_moura() ),
);
foreach ( urgencias_localidades_nombres() as $urgencias_slug => $urgencias_nombre ) {
	$urgencias_paginas[ 'baterias-a-domicilio-' . $urgencias_slug ] = array(
		'Baterías a domicilio en ' . $urgencias_nombre,
		urgencias_contenido_localidad( $urgencias_slug, $urgencias_refs ),
	);
}
foreach ( $urgencias_paginas as $urgencias_slug => $urgencias_pagina ) {
	urgencias_seed_upsert( 'page', $urgencias_slug, $urgencias_pagina[0], $urgencias_pagina[1], $urgencias_actualizar );
}

// 3 · Legales, con su plantilla.
$urgencias_legales = array(
	'politica-de-privacidad' => 'Política de privacidad',
	'politica-de-cookies'    => 'Política de cookies',
	'terminos-y-condiciones' => 'Términos y condiciones',
);
foreach ( $urgencias_legales as $urgencias_slug => $urgencias_titulo ) {
	// phpcs:ignore WordPress.WP.AlternativeFunctions.file_get_contents_file_get_contents -- archivo local del repo.
	$urgencias_html = file_get_contents( $urgencias_dir . 'legales/' . $urgencias_slug . '.html' );
	$urgencias_id   = urgencias_seed_upsert( 'page', $urgencias_slug, $urgencias_titulo, $urgencias_html, $urgencias_actualizar, 'page-legal' );

	if ( 'politica-de-privacidad' === $urgencias_slug ) {
		update_option( 'wp_page_for_privacy_policy', $urgencias_id );
	}
}

WP_CLI::success( 'Contenido cargado.' );
