<?php
/**
 * Página Contacto · /contacto/
 * Palabra clave: batería urgente en Rosario. Texto de la maqueta aprobada.
 *
 * @package Urgencias
 */

defined( 'ABSPATH' ) || exit;

/**
 * Contenido de la página.
 *
 * @return string Marcado de bloques.
 */
function urgencias_contenido_contacto() {
	// Como en la maqueta: sin aire arriba y el aire de escritorio abajo
	// (también en el celular).
	$sin_arriba = array(
		'style' => array(
			'spacing' => array(
				'padding' => array(
					'top'    => '0',
					'bottom' => 'clamp(64px, 9vw, 112px)',
				),
			),
		),
	);

	$c = urgencias_b_hero(
		'Contacto',
		'Batería urgente en Rosario y alrededores: escribinos y vamos',
		'¿Necesitás una batería urgente en Rosario y alrededores? Escribinos por WhatsApp o llamanos. Te respondemos enseguida, te confirmamos qué batería lleva tu auto y salimos a donde estés.',
		'',
		array( 'botones' => '' )
	);

	// Canales, en orden de prioridad.
	$canales  = array(
		array( 'is-main', 'whatsapp', urgencias_whatsapp_url(), 'WhatsApp', 'Escribinos por WhatsApp', urgencias_contacto( 'telefono_visible' ), ' target="_blank" rel="noopener"' ),
		array( '', 'phone', urgencias_tel_url(), 'Teléfono', 'Llamar ahora', urgencias_contacto( 'telefono_visible' ) . ' · atención directa', '' ),
		array( '', 'mail', 'mailto:' . urgencias_contacto( 'email' ), 'Correo electrónico', urgencias_contacto( 'email' ), 'Respondemos por correo también', '' ),
	);
	$tarjetas = '';
	foreach ( $canales as $i => $t ) {
		$clase     = trim( 'ccard reveal reveal-d' . $i . ' ' . $t[0] );
		$tarjetas .= urgencias_b(
			'paragraph',
			array( 'className' => $clase ),
			'<p class="' . esc_attr( $clase ) . '"><a class="has-icon-' . $t[1] . '" href="' . esc_url( $t[2], array( 'https', 'tel', 'mailto' ) ) . '"' . $t[6] . '><small>' . $t[3] . '</small><strong>' . esc_html( $t[4] ) . '</strong><em>' . esc_html( $t[5] ) . '</em></a></p>'
		);
	}

	$form  = urgencias_b_h( 'Armá tu mensaje en 20 segundos', 3 );
	$form .= urgencias_b_p( 'Completá lo que sepas y se abre WhatsApp con todo listo para enviar.', 'muted' );
	$form .= urgencias_b( 'urgencias/form-whatsapp' );

	$lado  = urgencias_b_imagen( 'asesoramiento-que-bateria-lleva-mi-auto.webp', 'Atención por WhatsApp y teléfono de Urgencias de Baterías', '16/10', 'contacto__foto' );
	$lado .= urgencias_b_h( 'Qué mandarnos para llegar más rápido', 3 );
	$lado .= urgencias_b_lista(
		array(
			'Marca, modelo, año y motor del auto.',
			'Tu ubicación (podés compartirla desde WhatsApp).',
			'Qué pasa cuando intentás arrancar: si hace un clic, si gira lento o si no hace nada.',
			'Si podés, una foto de la batería que tiene puesta.',
		),
		'check'
	);

	$c .= urgencias_b_seccion(
		urgencias_b_h( 'Pedí tu batería urgente en Rosario y alrededores por WhatsApp o teléfono', 2, 'indice-titulo reveal' )
		. urgencias_b_grilla( $tarjetas, '15rem' )
		. urgencias_b_columnas(
			array(
				urgencias_b_columna( urgencias_b_grupo( $form, array( 'className' => 'card reveal' ) ) ),
				urgencias_b_columna(
					$lado,
					array(
						'className' => 'reveal reveal-d1',
						'width'     => '340px',
					)
				),
			),
			array(
				'className' => 'is-aside',
				'style'     => array(
					'spacing' => array(
						'margin'   => array( 'top' => 'clamp(40px, 6vw, 72px)' ),
						'blockGap' => array( 'left' => 'clamp(28px, 5vw, 64px)' ),
					),
				),
			)
		),
		'',
		$sin_arriba
	);

	// Horario, zonas y pagos: sin tarjeta, como en la maqueta.
	$plano = array(
		'clase'  => 'reveal',
		'titulo' => 'zona-titulo',
		'texto'  => '',
	);
	$c    .= urgencias_b_seccion(
		urgencias_b_grilla(
			urgencias_b_tarjeta( 'clock', 'Horario de atención', 'Todos los días, de lunes a domingo, de 8 a 23 h. También feriados. Fuera de horario, llamanos igual: tomamos urgencias.', 2, $plano )
			. urgencias_b_tarjeta( 'pin', 'Localidades donde llevamos baterías a domicilio', 'Rosario y todos sus barrios, ' . urgencias_b_enlaces_localidades() . '. Si estás en otra localidad, consultanos.', 2, $plano )
			. urgencias_b_tarjeta( 'card', 'Formas de pago', 'Tarjeta de crédito, tarjeta de débito, efectivo y transferencia bancaria.', 2, $plano ),
			'16rem'
		),
		'',
		array( 'backgroundColor' => 'surface' )
	);

	$c .= urgencias_b_seccion(
		urgencias_b_cabecera( 'Antes de escribirnos: dudas rápidas' )
		. urgencias_b_faq(
			array(
				array( '¿Tengo que llevar el auto a algún lado?', 'No. Vamos nosotros a donde esté el vehículo y hacemos el cambio ahí.' ),
				array( '¿Y si no sé qué batería necesito?', 'No hace falta saberlo. Con el modelo del auto o una foto de la batería actual te decimos cuál corresponde.' ),
				array( '¿Hacen auxilio de batería sin cambiarla?', 'Sí. Si la batería está sana pero descargada, te asistimos para el arranque. Si está agotada, te ofrecemos el reemplazo en el momento. Todo el detalle está en nuestros <a href="/cambio-de-bateria-a-domicilio/">servicios</a>.' ),
			)
		),
		'',
		array()
	);

	// Redes y reseñas.
	$c .= urgencias_b_seccion(
		urgencias_b_columnas(
			array(
				urgencias_b_columna(
					urgencias_b_h( 'Seguinos y mirá las opiniones de nuestros clientes' )
					. urgencias_b_p( 'Urgencias de Baterías atiende con atención directa, garantía escrita y reciclaje de la batería usada. Cuando tengas una urgencia, escribinos.', 'lead' ),
					array( 'className' => 'reveal' )
				),
				urgencias_b_columna(
					urgencias_b_lista(
						array(
							'<a href="' . esc_url( urgencias_contacto( 'instagram' ) ) . '" rel="noopener">Instagram · @urgenciasde.baterias</a>',
							'<a href="' . esc_url( urgencias_contacto( 'resenas' ) ) . '" rel="noopener">Reseñas en Google</a>',
						),
						'chips is-plain'
					),
					array( 'className' => 'reveal reveal-d1' )
				),
			),
			array( 'verticalAlignment' => 'center' )
		),
		'is-style-night'
	);

	return $c;
}
