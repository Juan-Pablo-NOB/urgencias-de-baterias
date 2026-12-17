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

	if ( is_page() ) {
		$contenido = get_post_field( 'post_content', get_queried_object_id() );
		if ( preg_match( '#<p[^>]*class="[^"]*\blead\b[^"]*"[^>]*>(.*?)</p>#s', $contenido, $m ) ) {
			return urgencias_core_recortar( wp_strip_all_tags( $m[1] ) );
		}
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
