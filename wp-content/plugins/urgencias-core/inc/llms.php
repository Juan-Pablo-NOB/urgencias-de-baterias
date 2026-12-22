<?php
/**
 * /llms.txt: resumen del negocio en texto plano para asistentes de IA (D-035).
 *
 * Se arma al pedirlo, con los datos de contacto del tema y las páginas
 * publicadas: no hay un archivo aparte que se desactualice.
 *
 * @package UrgenciasCore
 */

defined( 'ABSPATH' ) || exit;

/**
 * Texto de llms.txt, en Markdown.
 *
 * @return string
 */
function urgencias_core_llms_texto() {
	$negocio = urgencias_core_schema_negocio();
	$lineas  = array(
		'# ' . $negocio['name'],
		'',
		'> ' . $negocio['description'],
		'',
		'- Zona: ' . implode( ', ', wp_list_pluck( $negocio['areaServed'], 'name' ) ) . ' (Santa Fe, Argentina)',
		'- Horario: ' . urgencias_core_dato( 'horario' ),
		'- Teléfono y WhatsApp: ' . urgencias_core_dato( 'telefono_visible' ),
		'- Email: ' . $negocio['email'],
		'- Dirección: ' . urgencias_core_dato( 'direccion' ),
		'- Marcas: ' . implode( ', ', wp_list_pluck( $negocio['brand'], 'name' ) ),
		'- Medios de pago: ' . $negocio['paymentAccepted'],
		'',
		'## Páginas',
		'',
		'- [Inicio](' . home_url( '/' ) . '): ' . $negocio['description'],
	);

	foreach ( get_pages( array( 'sort_column' => 'ID' ) ) as $pagina ) {
		// Las páginas legales no suman al resumen.
		$descripcion = 'page-legal' === get_page_template_slug( $pagina ) ? '' : urgencias_core_descripcion_pagina( $pagina->ID );
		if ( $descripcion ) {
			$lineas[] = sprintf( '- [%s](%s): %s', $pagina->post_title, get_permalink( $pagina ), $descripcion );
		}
	}

	return html_entity_decode( implode( "\n", $lineas ), ENT_QUOTES, 'UTF-8' ) . "\n";
}

/**
 * Responde /llms.txt antes de que WordPress muestre el 404.
 */
function urgencias_core_llms() {
	$ruta = isset( $_SERVER['REQUEST_URI'] ) ? wp_parse_url( esc_url_raw( wp_unslash( $_SERVER['REQUEST_URI'] ) ), PHP_URL_PATH ) : '';
	if ( ! is_404() || '/llms.txt' !== $ruta ) {
		return;
	}

	status_header( 200 );
	header( 'Content-Type: text/plain; charset=utf-8' );
	header_remove( 'Expires' );
	header( 'Cache-Control: public, max-age=3600' );
	echo urgencias_core_llms_texto(); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Texto plano, no HTML.
	exit;
}
add_action( 'template_redirect', 'urgencias_core_llms', 1 );
