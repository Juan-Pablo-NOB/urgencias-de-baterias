<?php
/**
 * Descripción para buscadores: la bajada de cada página, tal cual la maqueta.
 *
 * En las páginas se toma el primer párrafo con la clase «lead»; así, si Leo
 * edita la bajada, la descripción cambia con ella. La Home vive en el tema
 * (D-014), por eso su texto va acá, igual al del hero.
 *
 * @package UrgenciasCore
 */

defined( 'ABSPATH' ) || exit;

/**
 * Corta un texto a unos 160 caracteres sin partir palabras.
 *
 * @param string $texto Texto plano.
 * @return string
 */
function urgencias_core_recortar( $texto ) {
	$texto = trim( preg_replace( '/\s+/', ' ', $texto ) );
	if ( mb_strlen( $texto ) <= 160 ) {
		return $texto;
	}
	$corte = mb_substr( $texto, 0, 157 );
	return rtrim( mb_substr( $corte, 0, mb_strrpos( $corte, ' ' ) ), ' ,.:;' ) . '…';
}

/**
 * Descripción de la página actual.
 *
 * @return string
 */
function urgencias_core_descripcion() {
	if ( is_front_page() ) {
		return urgencias_core_recortar( '¿El auto no arranca? En Urgencias de Baterías te llevamos la batería nueva y la colocamos a donde estés: en tu casa, en el trabajo o en la calle. Hacemos baterías a domicilio en Rosario y alrededores, con garantía escrita y todos los medios de pago.' );
	}

	return is_page() ? urgencias_core_descripcion_pagina( get_queried_object_id() ) : '';
}

/**
 * Descripción de una página: su bajada (primer párrafo con la clase «lead»).
 *
 * @param int $id ID de la página.
 * @return string
 */
function urgencias_core_descripcion_pagina( $id ) {
	$contenido = get_post_field( 'post_content', $id );
	if ( preg_match( '#<p[^>]*class="[^"]*\blead\b[^"]*"[^>]*>(.*?)</p>#s', $contenido, $m ) ) {
		return urgencias_core_recortar( wp_strip_all_tags( $m[1] ) );
	}
	return '';
}

/**
 * Imprime la meta descripción.
 */
function urgencias_core_meta_descripcion() {
	$descripcion = urgencias_core_descripcion();
	if ( $descripcion ) {
		printf( '<meta name="description" content="%s">' . "\n", esc_attr( $descripcion ) );
	}
}
add_action( 'wp_head', 'urgencias_core_meta_descripcion', 1 );

/**
 * URL canónica del Inicio. WordPress la pone sola en las páginas, pero no en
 * la portada cuando es una plantilla del tema (D-035).
 */
function urgencias_core_canonica_inicio() {
	if ( is_front_page() && ! is_singular() && ! is_paged() ) {
		printf( '<link rel="canonical" href="%s">' . "\n", esc_url( home_url( '/' ) ) );
	}
}
add_action( 'wp_head', 'urgencias_core_canonica_inicio', 1 );

/**
 * Vista previa al compartir el enlace por WhatsApp y redes (Open Graph).
 *
 * El título y la descripción salen de la página; la imagen es la del técnico,
 * salvo en la página de Moura.
 */
function urgencias_core_open_graph() {
	if ( ! is_front_page() && ! is_page() ) {
		return;
	}

	$imagen = 'compartir-urgencias-de-baterias.jpg';
	$alt    = 'Técnico de Urgencias de Baterías junto a la camioneta de servicio a domicilio en Rosario';
	if ( is_page( 'baterias-moura-rosario' ) ) {
		$imagen = 'compartir-baterias-moura.jpg';
		$alt    = 'Batería Moura para auto';
	}

	$etiquetas = array(
		'og:type'         => 'website',
		'og:locale'       => 'es_AR',
		'og:site_name'    => get_bloginfo( 'name' ),
		'og:title'        => is_front_page() ? 'Baterías a domicilio en Rosario y alrededores' : wp_strip_all_tags( get_the_title( get_queried_object_id() ) ),
		'og:description'  => urgencias_core_descripcion(),
		'og:url'          => is_front_page() ? home_url( '/' ) : get_permalink( get_queried_object_id() ),
		'og:image'        => get_theme_file_uri( 'assets/images/' . $imagen ),
		'og:image:type'   => 'image/jpeg',
		'og:image:width'  => '1200',
		'og:image:height' => '630',
		'og:image:alt'    => $alt,
	);

	foreach ( array_filter( $etiquetas ) as $propiedad => $valor ) {
		printf( '<meta property="%s" content="%s">' . "\n", esc_attr( $propiedad ), esc_attr( html_entity_decode( $valor, ENT_QUOTES, 'UTF-8' ) ) );
	}
	echo '<meta name="twitter:card" content="summary_large_image">' . "\n";
}
add_action( 'wp_head', 'urgencias_core_open_graph', 2 );

/**
 * Título del Inicio en Google y en la pestaña: primero lo que la gente busca
 * y después la marca (D-036). Las demás páginas usan el de WordPress.
 *
 * @param string $titulo Título propuesto (vacío = el de WordPress).
 * @return string
 */
function urgencias_core_titulo_inicio( $titulo ) {
	return is_front_page() ? 'Baterías a domicilio en Rosario | Urgencias de Baterías' : $titulo;
}
add_filter( 'pre_get_document_title', 'urgencias_core_titulo_inicio' );
