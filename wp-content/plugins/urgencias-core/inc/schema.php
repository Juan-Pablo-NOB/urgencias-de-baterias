<?php
/**
 * Datos estructurados (JSON-LD): negocio, preguntas frecuentes y migas.
 *
 * - AutomotiveBusiness en todas las páginas, con los mismos datos que el
 *   footer y la ficha de Google (D-013).
 * - FAQPage armado desde los bloques Detalles de la página: la FAQ se carga
 *   una sola vez, en el editor.
 * - BreadcrumbList de dos niveles en las páginas internas.
 *
 * @package UrgenciasCore
 */

defined( 'ABSPATH' ) || exit;

/**
 * Dato de contacto del tema, con respaldo.
 *
 * @param string $clave   Clave de urgencias_contacto().
 * @param string $defecto Valor si el tema no lo define.
 * @return string
 */
function urgencias_core_dato( $clave, $defecto = '' ) {
	return function_exists( 'urgencias_contacto' ) ? (string) urgencias_contacto( $clave ) : $defecto;
}

/**
 * Esquema del negocio.
 *
 * @return array
 */
function urgencias_core_schema_negocio() {
	$localidades = array( 'Rosario', 'Alvear', 'Capitán Bermúdez', 'Funes', 'Granadero Baigorria', 'Ibarlucea', 'Pueblo Esther', 'Roldán', 'Villa Gobernador Gálvez' );

	return array(
		// Los dos tipos: hay lectores que no saben que AutomotiveBusiness es un LocalBusiness.
		'@type'                     => array( 'LocalBusiness', 'AutomotiveBusiness' ),
		'@id'                       => home_url( '/#negocio' ),
		'name'                      => 'Urgencias de Baterías',
		'description'               => 'Venta, colocación y auxilio de baterías a domicilio en Rosario y alrededores, con garantía escrita.',
		'url'                       => home_url( '/' ),
		'telephone'                 => '+' . urgencias_core_telefono(),
		'email'                     => urgencias_core_dato( 'email' ),
		'logo'                      => get_theme_file_uri( 'assets/images/logo.png' ),
		'image'                     => get_theme_file_uri( 'assets/images/tecnico-urgencias-de-baterias-rosario.webp' ),
		'address'                   => array(
			'@type'           => 'PostalAddress',
			'streetAddress'   => 'Colombia 835',
			'addressLocality' => 'Rosario',
			'postalCode'      => 'S2000',
			'addressRegion'   => 'Santa Fe',
			'addressCountry'  => 'AR',
		),
		'areaServed'                => array_map(
			static function ( $nombre ) {
				return array(
					'@type' => 'City',
					'name'  => $nombre,
				);
			},
			$localidades
		),
		'openingHoursSpecification' => array(
			'@type'     => 'OpeningHoursSpecification',
			'dayOfWeek' => array( 'Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday', 'Sunday' ),
			'opens'     => '08:00',
			'closes'    => '23:00',
		),
		'paymentAccepted'           => 'Tarjeta de crédito, Tarjeta de débito, Efectivo, Transferencia bancaria',
		'brand'                     => array(
			array(
				'@type' => 'Brand',
				'name'  => 'Moura',
			),
			array(
				'@type' => 'Brand',
				'name'  => 'Sermat',
			),
			array(
				'@type' => 'Brand',
				'name'  => 'Pioneiro',
			),
		),
		'sameAs'                    => array_values(
			array_filter(
				array(
					urgencias_core_dato( 'instagram' ),
					urgencias_core_dato( 'resenas' ),
				)
			)
		),
	);
}

/**
 * Preguntas frecuentes a partir de los bloques Detalles del contenido.
 *
 * @param array $bloques Bloques ya parseados.
 * @return array Lista de Question.
 */
function urgencias_core_schema_preguntas( $bloques ) {
	$preguntas = array();

	foreach ( $bloques as $bloque ) {
		if ( 'core/details' === $bloque['blockName'] && preg_match( '#<summary>(.*?)</summary>#s', $bloque['innerHTML'], $m ) ) {
			$respuesta = '';
			foreach ( $bloque['innerBlocks'] as $interno ) {
				$respuesta .= ' ' . render_block( $interno );
			}
			$preguntas[] = array(
				'@type'          => 'Question',
				'name'           => wp_strip_all_tags( $m[1] ),
				'acceptedAnswer' => array(
					'@type' => 'Answer',
					'text'  => trim( wp_strip_all_tags( $respuesta ) ),
				),
			);
		}
		if ( ! empty( $bloque['innerBlocks'] ) ) {
			$preguntas = array_merge( $preguntas, urgencias_core_schema_preguntas( $bloque['innerBlocks'] ) );
		}
	}

	return $preguntas;
}

/**
 * Imprime el JSON-LD en el <head>.
 */
function urgencias_core_schema() {
	$grafo = array( urgencias_core_schema_negocio() );

	if ( is_page() && ! is_front_page() ) {
		$id = get_queried_object_id();

		$grafo[] = array(
			'@type'           => 'BreadcrumbList',
			'itemListElement' => array(
				array(
					'@type'    => 'ListItem',
					'position' => 1,
					'name'     => 'Inicio',
					'item'     => home_url( '/' ),
				),
				array(
					'@type'    => 'ListItem',
					'position' => 2,
					'name'     => get_the_title( $id ),
					'item'     => get_permalink( $id ),
				),
			),
		);

		$preguntas = urgencias_core_schema_preguntas( parse_blocks( get_post_field( 'post_content', $id ) ) );
		if ( $preguntas ) {
			$grafo[] = array(
				'@type'      => 'FAQPage',
				'mainEntity' => $preguntas,
			);
		}
	}

	$json = array(
		'@context' => 'https://schema.org',
		'@graph'   => $grafo,
	);

	printf(
		"<script type=\"application/ld+json\">%s</script>\n",
		wp_json_encode( $json, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_HEX_TAG )
	);
}
add_action( 'wp_head', 'urgencias_core_schema', 20 );
