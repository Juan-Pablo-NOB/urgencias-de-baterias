<?php
/**
 * Patrones sincronizados de las localidades (D-008).
 *
 * Se editan en un solo lugar (Apariencia › Editor › Patrones) y cada página
 * cambia solo lo marcado con «anulaciones»: los bloques con metadata.name y
 * el enlace core/pattern-overrides.
 *
 * @package Urgencias
 */

defined( 'ABSPATH' ) || exit;

/**
 * Atributos de un bloque que cada página puede anular.
 *
 * @param string $nombre Nombre visible de la anulación.
 * @return array
 */
function urgencias_b_anulable( $nombre ) {
	return array(
		'metadata' => array(
			'name'     => $nombre,
			'bindings' => array( '__default' => array( 'source' => 'core/pattern-overrides' ) ),
		),
	);
}

/**
 * Los patrones: slug => [ título, contenido ].
 *
 * @return array
 */
function urgencias_sincronizados() {
	// Cómo trabajamos: 3 pasos en vertical; título y paso 3 llevan la localidad.
	$pasos = '';
	foreach ( array(
		array( 'Nos mandás tu ubicación', 'Por WhatsApp, junto con la marca, el modelo y el año del auto. Si no sabés qué batería lleva, mandanos una foto de la que tiene puesta.', array() ),
		array( 'Te confirmamos batería y precio', 'Antes de salir te pasamos las opciones en Moura y otras marcas líderes, cada una con su garantía.', array() ),
		array( 'Llegamos y la colocamos', 'Viajamos hasta donde estés, colocamos la batería nueva, probamos el arranque y nos llevamos la usada para reciclarla.', urgencias_b_anulable( 'Paso 3' ) ),
	) as $p ) {
		$pasos .= urgencias_b_columna(
			urgencias_b_h( $p[0], 3 ) . urgencias_b_p( $p[1], 'muted', $p[2] ),
			array( 'className' => 'step' )
		);
	}
	$como = urgencias_b_grupo(
		urgencias_b_h( 'Cómo trabajamos', 2, '', urgencias_b_anulable( 'Título' ) )
		. urgencias_b_columnas( array( $pasos ), array( 'className' => 'steps is-vertical reveal' ) ),
		array( 'className' => 'como-trabajamos' )
	);

	// Señales de que la batería está por fallar: la frase final lleva la localidad.
	$senales = urgencias_b_grupo(
		urgencias_b_h( 'Señales de que tu batería está por fallar' )
		. urgencias_b_lista(
			array(
				'El motor gira más lento al arrancar, sobre todo a la mañana o con frío.',
				'Las luces del tablero titilan o encienden débiles.',
				'Se prende el testigo de batería.',
				'Tiene más de tres o cuatro años de uso.',
			),
			'check is-warn'
		)
		. urgencias_b_p( 'Si notás alguna, coordinamos el <a href="/cambio-de-bateria-a-domicilio/">cambio de batería</a> antes de que te deje a pie. Si ya no arranca, hacemos el <a href="/auxilio-de-bateria-rosario/">auxilio de batería</a> en el lugar.', 'muted', urgencias_b_anulable( 'Texto' ) ),
		array( 'className' => 'senales' )
	);

	// Por qué elegirnos: título y textos llevan la localidad.
	$por_que = urgencias_b_grupo(
		urgencias_b_h( 'Por qué elegirnos', 2, '', urgencias_b_anulable( 'Título' ) )
		. urgencias_b_grupo(
			urgencias_b_grupo(
				urgencias_b_h( 'Trato directo', 3 )
				. urgencias_b_p( 'El técnico que te responde es el que viaja hasta tu casa y coloca la batería.', 'muted', urgencias_b_anulable( 'Trato directo' ) ),
				array( 'className' => 'card' )
			)
			. urgencias_b_grupo(
				urgencias_b_h( 'Precio confirmado antes de salir', 3 )
				. urgencias_b_p( 'Te pasamos el valor de tu batería por WhatsApp. Cuando llegamos no hay sorpresas.', 'muted', urgencias_b_anulable( 'Precio' ) ),
				array( 'className' => 'card' )
			),
			array( 'className' => 'por-que__grilla' )
		),
		array( 'className' => 'por-que' )
	);

	// Garantía y medios de pago (igual en todas las localidades).
	$garantia = urgencias_b_grupo(
		urgencias_b_h( 'Baterías con garantía escrita y todos los medios de pago' )
		. urgencias_b_lista(
			array(
				'Moura, la premium: 18 meses de garantía.',
				'Sermat: 12 meses de garantía.',
				'Pioneiro, la económica: 12 meses de garantía, con modelos EFB para autos start-stop.',
				'Tarjeta de crédito, débito, efectivo o transferencia.',
				'Retiro y reciclaje de la batería vieja.',
			),
			'check'
		),
		array( 'className' => 'garantia' )
	);

	// CTA de cierre.
	$cta  = urgencias_b_h( '¿Necesitás baterías a domicilio?', 2, 'reveal', array_merge( array( 'textAlign' => 'center' ), urgencias_b_anulable( 'Título' ) ) );
	$cta .= urgencias_b(
		'paragraph',
		array(
			'align'     => 'center',
			'className' => 'lead reveal',
		),
		'<p class="has-text-align-center lead reveal">Escribinos con tu ubicación y te confirmamos el horario de llegada. También hacemos <a href="/auxilio-de-bateria-rosario/">auxilio de batería</a> si el auto quedó sin arrancar, y atendemos toda la zona: mirá nuestros <a href="/cambio-de-bateria-a-domicilio/">servicios</a> o volvé al <a href="/">inicio</a>.</p>'
	);
	$cta .= urgencias_b_botones(
		'Escribinos por WhatsApp',
		'',
		true,
		array(
			'className' => 'reveal',
			'layout'    => array(
				'type'           => 'flex',
				'justifyContent' => 'center',
			),
		)
	);

	return array(
		'como-trabajamos' => array( 'Localidades · Cómo trabajamos', $como ),
		'senales'         => array( 'Localidades · Señales de batería', $senales ),
		'por-que'         => array( 'Localidades · Por qué elegirnos', $por_que ),
		'garantia'        => array( 'Localidades · Garantía y medios de pago', $garantia ),
		'cta-localidad'   => array( 'Localidades · CTA de cierre', urgencias_b_seccion( $cta, 'is-style-night cta-final' ) ),
	);
}
