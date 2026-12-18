<?php
/**
 * Ayudantes para escribir marcado de bloques del núcleo desde PHP.
 *
 * El contenido de las páginas vive en el repositorio (contenido/*.php) y
 * bin/seed-paginas.php lo carga en WordPress. Así queda versionado y, una vez
 * creado, se edita normalmente desde el editor de bloques.
 *
 * Los textos son fijos y de confianza (no vienen de usuarios): se escapan
 * URLs y atributos; el HTML de los textos se pasa tal cual.
 *
 * @package Urgencias
 */

defined( 'ABSPATH' ) || exit;

/**
 * Bloque genérico.
 *
 * @param string $nombre Nombre del bloque sin «core/» (ej. «paragraph»).
 * @param array  $attrs  Atributos del comentario.
 * @param string $html   HTML interno. Vacío = bloque autocerrado.
 * @return string
 */
function urgencias_b( $nombre, $attrs = array(), $html = null ) {
	$json = $attrs ? ' ' . wp_json_encode( $attrs, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES ) : '';

	if ( null === $html ) {
		return "<!-- wp:{$nombre}{$json} /-->\n";
	}

	return "<!-- wp:{$nombre}{$json} -->\n{$html}\n<!-- /wp:{$nombre} -->\n";
}

/**
 * Atributos y clases comunes: className y alineación.
 *
 * @param array  $attrs Atributos.
 * @param string $base  Clase base del bloque.
 * @return string Lista de clases.
 */
function urgencias_b_clases( $attrs, $base = '' ) {
	$clases = array( $base );

	if ( ! empty( $attrs['align'] ) ) {
		$clases[] = 'align' . $attrs['align'];
	}
	if ( ! empty( $attrs['className'] ) ) {
		$clases[] = $attrs['className'];
	}
	if ( ! empty( $attrs['backgroundColor'] ) ) {
		$clases[] = 'has-' . $attrs['backgroundColor'] . '-background-color has-background';
	}

	return trim( implode( ' ', array_filter( $clases ) ) );
}

/**
 * Párrafo.
 *
 * @param string $html  Texto con HTML en línea.
 * @param string $clase Clase opcional.
 * @param array  $extra Atributos extra (ej. metadata para anulaciones).
 * @return string
 */
function urgencias_b_p( $html, $clase = '', $extra = array() ) {
	$attrs = array_merge( $clase ? array( 'className' => $clase ) : array(), $extra );
	$tag   = $clase ? '<p class="' . esc_attr( $clase ) . '">' : '<p>';

	return urgencias_b( 'paragraph', $attrs, $tag . $html . '</p>' );
}

/**
 * Encabezado.
 *
 * @param string $html  Texto.
 * @param int    $nivel Nivel (1 a 6).
 * @param string $clase Clase opcional.
 * @param array  $extra Atributos extra.
 * @return string
 */
function urgencias_b_h( $html, $nivel = 2, $clase = '', $extra = array() ) {
	$attrs = array();
	if ( 2 !== $nivel ) {
		$attrs['level'] = $nivel;
	}
	if ( $clase ) {
		$attrs['className'] = $clase;
	}
	$attrs  = array_merge( $attrs, $extra );
	$clases = trim( 'wp-block-heading ' . ( isset( $extra['textAlign'] ) ? 'has-text-align-' . $extra['textAlign'] . ' ' : '' ) . $clase );

	return urgencias_b( 'heading', $attrs, "<h{$nivel} class=\"" . esc_attr( $clases ) . "\">{$html}</h{$nivel}>" );
}

/**
 * Lista sin orden.
 *
 * @param string[] $items Elementos (HTML en línea).
 * @param string   $clase Clase opcional.
 * @return string
 */
function urgencias_b_lista( $items, $clase = '' ) {
	$html = '';
	foreach ( $items as $item ) {
		$html .= urgencias_b( 'list-item', array(), '<li>' . $item . '</li>' );
	}
	$attrs = $clase ? array( 'className' => $clase ) : array();

	return urgencias_b( 'list', $attrs, '<ul class="' . esc_attr( trim( 'wp-block-list ' . $clase ) ) . '">' . "\n" . $html . '</ul>' );
}

/**
 * Grupo.
 *
 * @param string $inner Bloques internos.
 * @param array  $attrs Atributos del grupo (tagName, className, align, layout, backgroundColor, style).
 * @return string
 */
function urgencias_b_grupo( $inner, $attrs = array() ) {
	$attrs = array_merge( array( 'layout' => array( 'type' => 'default' ) ), $attrs );
	$tag   = isset( $attrs['tagName'] ) ? $attrs['tagName'] : 'div';
	$style = '';

	if ( isset( $attrs['style']['spacing']['padding'] ) ) {
		foreach ( $attrs['style']['spacing']['padding'] as $lado => $valor ) {
			$valor  = preg_replace( '/^var:preset\|spacing\|(\w+)$/', 'var(--wp--preset--spacing--$1)', $valor );
			$style .= "padding-{$lado}:{$valor};";
		}
	}
	$style = $style ? ' style="' . esc_attr( rtrim( $style, ';' ) ) . '"' : '';
	$id    = ! empty( $attrs['anchor'] ) ? ' id="' . esc_attr( $attrs['anchor'] ) . '"' : '';

	return urgencias_b( 'group', $attrs, "<{$tag} class=\"" . esc_attr( urgencias_b_clases( $attrs, 'wp-block-group' ) ) . "\"{$id}{$style}>\n{$inner}</{$tag}>" );
}

/**
 * Sección de página: grupo a todo el ancho con aire vertical y un grupo
 * interno al ancho amplio.
 *
 * @param string $inner Bloques internos.
 * @param string $clase Clase de la sección (ej. «is-style-night»).
 * @param array  $extra Atributos extra para la sección.
 * @return string
 */
function urgencias_b_seccion( $inner, $clase = '', $extra = array() ) {
	$attrs = array_merge(
		array(
			'tagName' => 'section',
			'align'   => 'full',
			'style'   => array(
				'spacing' => array(
					'padding' => array(
						'top'    => 'var:preset|spacing|80',
						'bottom' => 'var:preset|spacing|80',
					),
				),
			),
			'layout'  => array( 'type' => 'constrained' ),
		),
		$clase ? array( 'className' => $clase ) : array(),
		$extra
	);

	return urgencias_b_grupo(
		urgencias_b_grupo( $inner, array( 'align' => 'wide' ) ),
		$attrs
	);
}

/**
 * Encabezado de sección: antetítulo, H2 y bajada opcionales.
 *
 * @param string $titulo    H2.
 * @param string $antetitulo Texto del antetítulo.
 * @param string $bajada    Párrafo «lead».
 * @return string
 */
function urgencias_b_cabecera( $titulo, $antetitulo = '', $bajada = '' ) {
	$inner  = $antetitulo ? urgencias_b_p( $antetitulo, 'eyebrow' ) : '';
	$inner .= urgencias_b_h( $titulo );
	$inner .= $bajada ? urgencias_b_p( $bajada, 'lead' ) : '';

	return urgencias_b_grupo( $inner, array( 'className' => 'section-head reveal' ) );
}

/**
 * Columnas.
 *
 * @param string[] $columnas Columnas ya armadas con urgencias_b_columna().
 * @param array    $attrs    Atributos (className, verticalAlignment, align).
 * @return string
 */
function urgencias_b_columnas( $columnas, $attrs = array() ) {
	$clases = urgencias_b_clases( $attrs, 'wp-block-columns' );
	if ( ! empty( $attrs['verticalAlignment'] ) ) {
		$clases .= ' are-vertically-aligned-' . $attrs['verticalAlignment'];
	}

	$style = isset( $attrs['style']['spacing']['margin']['top'] ) ? ' style="margin-top:' . esc_attr( $attrs['style']['spacing']['margin']['top'] ) . '"' : '';

	return urgencias_b( 'columns', $attrs, '<div class="' . esc_attr( $clases ) . '"' . $style . ">\n" . implode( '', $columnas ) . '</div>' );
}

/**
 * Columna.
 *
 * @param string $inner Bloques internos.
 * @param array  $attrs Atributos (className, width, verticalAlignment).
 * @return string
 */
function urgencias_b_columna( $inner, $attrs = array() ) {
	$clases = urgencias_b_clases( $attrs, 'wp-block-column' );
	if ( ! empty( $attrs['verticalAlignment'] ) ) {
		$clases .= ' is-vertically-aligned-' . $attrs['verticalAlignment'];
	}
	$style = ! empty( $attrs['width'] ) ? ' style="flex-basis:' . esc_attr( $attrs['width'] ) . '"' : '';

	return urgencias_b( 'column', $attrs, '<div class="' . esc_attr( $clases ) . "\"{$style}>\n{$inner}</div>" );
}

/**
 * Imagen del tema (assets/images), recortada a una proporción.
 *
 * @param string $archivo Archivo en assets/images.
 * @param string $alt     Texto alternativo.
 * @param string $ratio   Proporción (ej. «16/9»).
 * @param string $clase   Clase («media», «is-lcp»…).
 * @return string
 */
function urgencias_b_imagen( $archivo, $alt, $ratio = '16/10', $clase = 'media' ) {
	$medidas              = array(
		'asesoramiento-que-bateria-lleva-mi-auto.webp' => array( 579, 868 ),
		'auxilio-de-bateria-rosario.webp'              => array( 912, 513 ),
		'baterias-a-domicilio-rosario.webp'            => array( 579, 868 ),
		'bateria-moura-rosario.webp'                   => array( 1388, 868 ),
		'cambio-de-bateria-a-domicilio-rosario.webp'   => array( 1200, 740 ),
		'medicion-de-bateria-a-domicilio.webp'         => array( 944, 755 ),
		'tecnico-urgencias-de-baterias-rosario.webp'   => array( 1387, 868 ),
		'urgencias-de-baterias-portada.webp'           => array( 675, 675 ),
	);
	list( $ancho, $alto ) = isset( $medidas[ $archivo ] ) ? $medidas[ $archivo ] : array( 1200, 800 );

	$attrs = array(
		'aspectRatio'     => $ratio,
		'scale'           => 'cover',
		'sizeSlug'        => 'full',
		'linkDestination' => 'none',
		'className'       => $clase,
	);
	$img   = sprintf(
		'<img src="%s" alt="%s" width="%d" height="%d" style="aspect-ratio:%s;object-fit:cover"/>',
		// Ruta relativa a la raíz: el contenido sirve igual en local, en la URL
		// temporal de Hostinger y en el dominio real, sin search-replace.
		esc_url( wp_make_link_relative( get_theme_file_uri( 'assets/images/' . $archivo ) ) ),
		esc_attr( $alt ),
		$ancho,
		$alto,
		esc_attr( $ratio )
	);

	return urgencias_b( 'image', $attrs, '<figure class="' . esc_attr( 'wp-block-image size-full ' . $clase ) . '">' . $img . '</figure>' );
}

/**
 * Botones de contacto: WhatsApp (principal) y llamada (contorno).
 *
 * @param string $texto_wa Texto del botón de WhatsApp.
 * @param string $mensaje  Mensaje precargado de WhatsApp (vacío = el general).
 * @param bool   $pulso    Si el botón principal lleva el anillo animado.
 * @param array  $extra    Atributos extra del grupo de botones.
 * @return string
 */
function urgencias_b_botones( $texto_wa = 'Escribinos por WhatsApp', $mensaje = '', $pulso = true, $extra = array() ) {
	$clase_wa = ( $pulso ? 'is-style-pulse ' : '' ) . 'has-icon-whatsapp';

	$wa  = urgencias_b(
		'button',
		array( 'className' => $clase_wa ),
		'<div class="wp-block-button ' . $clase_wa . '"><a class="wp-block-button__link wp-element-button" href="' . esc_url( urgencias_whatsapp_url( $mensaje ) ) . '" target="_blank" rel="noopener">' . $texto_wa . '</a></div>'
	);
	$tel = urgencias_b(
		'button',
		array( 'className' => 'is-style-ghost has-icon-phone' ),
		'<div class="wp-block-button is-style-ghost has-icon-phone"><a class="wp-block-button__link wp-element-button" href="' . esc_url( urgencias_tel_url() ) . '">Llamar al 341 311-3112</a></div>'
	);

	$clase = isset( $extra['className'] ) ? ' ' . $extra['className'] : '';

	return urgencias_b( 'buttons', $extra, '<div class="wp-block-buttons' . esc_attr( $clase ) . "\">\n{$wa}{$tel}</div>" );
}

/**
 * Preguntas frecuentes con bloques Detalles (el plugin arma el schema FAQPage).
 *
 * @param array $preguntas Pares [ pregunta, respuesta HTML ].
 * @return string
 */
function urgencias_b_faq( $preguntas ) {
	$html = '';
	foreach ( $preguntas as $par ) {
		$html .= urgencias_b(
			'details',
			array(),
			'<details class="wp-block-details"><summary>' . $par[0] . "</summary>\n" . urgencias_b_p( $par[1] ) . '</details>'
		);
	}

	return urgencias_b_grupo( $html, array( 'className' => 'faq reveal' ) );
}

/**
 * Reseña real de Google en una tarjeta.
 *
 * @param string $texto   Texto literal de la reseña (sin comillas).
 * @param string $autor   Nombre como figura en Google.
 * @param string $eyebrow Antetítulo dentro de la tarjeta (opcional).
 * @param string $cierre  Bloques al final de la tarjeta (opcional).
 * @return string
 */
function urgencias_b_resena( $texto, $autor, $eyebrow = '', $cierre = '' ) {
	$inner  = $eyebrow ? urgencias_b_p( esc_html( $eyebrow ), 'eyebrow' ) : '';
	$inner .= urgencias_b(
		'quote',
		array(),
		"<blockquote class=\"wp-block-quote\">\n" . urgencias_b_p( '«' . $texto . '»' ) . '</blockquote>'
	);
	$inner .= urgencias_b_resena_pie( $autor ) . $cierre;

	return urgencias_b_grupo( $inner, array( 'className' => 'card review reveal' ) );
}

/**
 * Pie de la reseña: inicial en un círculo, nombre y origen.
 *
 * @param string $autor Nombre como figura en Google.
 * @return string
 */
function urgencias_b_resena_pie( $autor ) {
	$inner  = urgencias_b(
		'paragraph',
		array( 'className' => 'avatar' ),
		'<p class="avatar" aria-hidden="true">' . esc_html( mb_substr( $autor, 0, 1 ) ) . '</p>'
	);
	$inner .= urgencias_b_p( '<strong>' . esc_html( $autor ) . '</strong>Reseña en Google' );

	return urgencias_b_grupo(
		$inner,
		array(
			'tagName'   => 'footer',
			'className' => 'review__pie',
		)
	);
}

/**
 * Tarjeta con ícono, título y texto.
 *
 * @param string $icono  Nombre del ícono (assets/icons).
 * @param string $titulo Título.
 * @param string $texto  Texto (HTML en línea).
 * @param int    $nivel  Nivel del título.
 * @param array  $extra  Opcionales: clase (del grupo), titulo (clase del título),
 *                       texto (clase del párrafo).
 * @return string
 */
function urgencias_b_tarjeta( $icono, $titulo, $texto, $nivel = 3, $extra = array() ) {
	$extra = wp_parse_args(
		$extra,
		array(
			'clase'  => 'card reveal',
			'titulo' => '',
			'texto'  => 'muted',
		)
	);

	$inner  = urgencias_b(
		'paragraph',
		array( 'className' => 'ico has-icon-' . $icono ),
		'<p class="ico has-icon-' . esc_attr( $icono ) . '" aria-hidden="true"></p>'
	);
	$inner .= urgencias_b_h( $titulo, $nivel, $extra['titulo'] );
	$inner .= urgencias_b_p( $texto, $extra['texto'] );

	return urgencias_b_grupo( $inner, array( 'className' => $extra['clase'] ) );
}

/**
 * Cuadrícula de grupos con columnas automáticas.
 *
 * @param string $inner  Bloques internos.
 * @param string $minimo Ancho mínimo de columna.
 * @return string
 */
function urgencias_b_grilla( $inner, $minimo = '16rem' ) {
	// Tantas columnas como tarjetas (hasta 4): así ocupan todo el ancho y en
	// pantallas chicas bajan solas según el mínimo.
	$tarjetas = count( array_filter( wp_list_pluck( parse_blocks( $inner ), 'blockName' ) ) );

	return urgencias_b_grupo(
		$inner,
		array(
			'layout' => array(
				'type'               => 'grid',
				'minimumColumnWidth' => $minimo,
				'columnCount'        => max( 1, min( 4, $tarjetas ) ),
			),
			'style'  => array( 'spacing' => array( 'blockGap' => 'var:preset|spacing|60' ) ),
		)
	);
}

/**
 * CTA final oscuro con título, texto y botones.
 *
 * @param string $titulo   H2.
 * @param string $texto    Bajada.
 * @param string $texto_wa Texto del botón de WhatsApp.
 * @param string $mensaje  Mensaje de WhatsApp.
 * @return string
 */
function urgencias_b_cta( $titulo, $texto, $texto_wa = 'Escribinos por WhatsApp', $mensaje = '' ) {
	$inner  = urgencias_b_h( $titulo, 2, 'reveal', array( 'textAlign' => 'center' ) );
	$inner .= urgencias_b(
		'paragraph',
		array(
			'align'     => 'center',
			'className' => 'lead reveal',
		),
		'<p class="has-text-align-center lead reveal">' . $texto . '</p>'
	);
	$inner .= urgencias_b_botones(
		$texto_wa,
		$mensaje,
		true,
		array(
			'className' => 'reveal',
			'layout'    => array(
				'type'           => 'flex',
				'justifyContent' => 'center',
			),
		)
	);

	return urgencias_b_seccion( $inner, 'is-style-night cta-final' );
}

/**
 * Hero de página interna: migas, H1, bajada, botones y una columna lateral.
 *
 * @param string $miga  Texto de la miga (la página actual).
 * @param string $h1    Título de la página.
 * @param string $lead  Bajada.
 * @param string $lado  Bloques de la columna derecha (vacío = una sola columna).
 * @param array  $extra Opcionales: antes (bloques antes del H1), botones, nota, clase.
 * @return string
 */
function urgencias_b_hero( $miga, $h1, $lead, $lado = '', $extra = array() ) {
	$extra = array_merge(
		array(
			'antes'   => '',
			'botones' => urgencias_b_botones( 'Escribinos por WhatsApp', '', true, array( 'className' => 'reveal' ) ),
			'nota'    => '',
			'clase'   => '',
		),
		$extra
	);

	$migas  = urgencias_b_p( '<a href="/">Inicio</a> / ' . $miga, 'crumbs reveal' );
	$foto   = false !== strpos( $lado, '<!-- wp:image' ) && false === strpos( $lado, '<!-- wp:heading' );
	$texto  = $lado ? '' : $migas;
	$texto .= $extra['antes'];
	$texto .= urgencias_b_h( $h1, 1, 'reveal' );
	$texto .= urgencias_b_p( $lead, 'lead reveal' );
	$texto .= $extra['botones'];
	$texto .= $extra['nota'] ? urgencias_b_p( $extra['nota'], 'hero__note reveal' ) : '';

	$columnas = array( 'style' => array( 'spacing' => array( 'blockGap' => array( 'left' => 'clamp(28px, 5vw, 64px)' ) ) ) );
	if ( $foto ) {
		$columnas['className'] = 'is-media';
	} else {
		$columnas['verticalAlignment'] = 'bottom';
	}

	$inner = $lado
		? $migas . urgencias_b_columnas(
			array(
				urgencias_b_columna( $texto, array( 'width' => $foto ? '62%' : '57%' ) ),
				urgencias_b_columna( $lado, array( 'className' => 'reveal reveal-d1' ) ),
			),
			$columnas
		)
		: $texto;

	return urgencias_b_grupo(
		urgencias_b_grupo( $inner, array( 'align' => 'wide' ) ),
		array(
			'tagName'   => 'section',
			'align'     => 'full',
			'className' => trim( 'phero hero-line ' . $extra['clase'] ),
			'layout'    => array( 'type' => 'constrained' ),
		)
	);
}

/**
 * Enlaces a las 8 localidades, separados por comas y «y».
 *
 * @return string HTML en línea.
 */
function urgencias_b_enlaces_localidades() {
	$enlaces = array();
	foreach ( urgencias_localidades_nombres() as $slug => $nombre ) {
		$enlaces[] = '<a href="/baterias-a-domicilio-' . $slug . '/">' . $nombre . '</a>';
	}
	$ultimo = array_pop( $enlaces );

	return implode( ', ', $enlaces ) . ' y ' . $ultimo;
}

/**
 * Nombres de las localidades por slug.
 *
 * @return string[]
 */
function urgencias_localidades_nombres() {
	return array(
		'alvear'                  => 'Alvear',
		'capitan-bermudez'        => 'Capitán Bermúdez',
		'funes'                   => 'Funes',
		'granadero-baigorria'     => 'Granadero Baigorria',
		'ibarlucea'               => 'Ibarlucea',
		'pueblo-esther'           => 'Pueblo Esther',
		'roldan'                  => 'Roldán',
		'villa-gobernador-galvez' => 'Villa Gobernador Gálvez',
	);
}
