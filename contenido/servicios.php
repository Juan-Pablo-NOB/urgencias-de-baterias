<?php
/**
 * Página Servicios · /cambio-de-bateria-a-domicilio/
 * Palabra clave: cambio de batería a domicilio. Texto de la maqueta aprobada.
 *
 * @package Urgencias
 */

defined( 'ABSPATH' ) || exit;

/**
 * Contenido de la página.
 *
 * @return string Marcado de bloques.
 */
function urgencias_contenido_servicios() {
	$msg = 'Hola, quiero cambiar la batería. Mi auto es ... y estoy en ...';

	$c = urgencias_b_hero(
		'Cambio de batería',
		'Cambio de batería a domicilio en Rosario y alrededores',
		'Hacemos el cambio de batería a domicilio a donde esté tu auto: en la puerta de tu casa, en el estacionamiento del trabajo o en la calle. Llevamos la batería indicada para tu modelo, la colocamos en el momento y te dejamos la garantía por escrito. Atendemos en Rosario y alrededores.',
		urgencias_b_imagen( 'cambio-de-bateria-a-domicilio-rosario.webp', 'Cambio de batería a domicilio en Rosario y alrededores', '16/9', 'media is-lcp' ),
		array( 'botones' => urgencias_b_botones( 'Pedí tu batería por WhatsApp', $msg, true, array( 'className' => 'reveal' ) ) )
	);

	// Índice de servicios: tarjetas que llevan a cada sección.
	$indice = '';
	foreach ( array(
		array( 'battery', '#s-cambio', 'Cambio y colocación de baterías a domicilio' ),
		array( 'bolt', '#s-auxilio', 'Auxilio de batería y asistencia eléctrica para el arranque' ),
		array( 'search', '#s-asesoramiento', 'Asesoramiento para elegir la batería correcta' ),
		array( 'recycle', '#s-garantia', 'Retiro y reciclaje de la batería usada' ),
	) as $i => $t ) {
		$indice .= urgencias_b_grupo(
			urgencias_b( 'paragraph', array( 'className' => 'ico has-icon-' . $t[0] ), '<p class="ico has-icon-' . $t[0] . '" aria-hidden="true"></p>' )
			. urgencias_b_h( '<a href="' . $t[1] . '">' . $t[2] . '</a>', 3 ),
			array( 'className' => 'card card-link reveal reveal-d' . $i )
		);
	}
	$c .= urgencias_b_seccion(
		urgencias_b_h( 'Nuestros servicios de baterías en Rosario y alrededores', 2, 'reveal' ) . urgencias_b_grilla( $indice, '12.5rem' ),
		'',
		array(
			'style' => array(
				'spacing' => array(
					'padding' => array(
						'top'    => '0',
						'bottom' => 'calc(var(--wp--preset--spacing--80) * 0.6)',
					),
				),
			),
		)
	);

	// Cambio y colocación, con resumen lateral.
	$texto  = urgencias_b_h( 'Cambio y colocación de baterías a domicilio', 2, 'reveal' );
	$texto .= urgencias_b_p( 'Es el servicio que más nos piden. Con el cambio de batería a domicilio te ahorrás el remolque y la espera en un taller: nos escribís, te confirmamos qué batería lleva tu vehículo y cuánto cuesta, y vamos a donde estés. No tenés que mover el auto ni esperar turno.', 'reveal' );
	$texto .= urgencias_b_h( 'Qué incluye el servicio', 3, 'reveal' );
	$texto .= urgencias_b_lista(
		array(
			'Batería nueva Moura u otra marca líder, según tu auto y tu presupuesto.',
			'Colocación incluida, en el lugar.',
			'Prueba de arranque y control del alternador antes de irnos.',
			'Retiro de la batería vieja para su reciclaje.',
			'Garantía escrita: 18 meses en Moura y 12 meses en Sermat y Pioneiro.',
		),
		'check reveal'
	);
	$texto .= urgencias_b_h( 'Dónde hacemos la colocación', 3, 'reveal' );
	$texto .= urgencias_b_p( 'En tu casa, en una cochera, en el trabajo o en la vía pública, siempre que el lugar sea seguro para trabajar. Si el auto quedó en una ruta o en un camino cercano a la ciudad, consultanos: ya resolvimos urgencias en Pueblo Esther y otras localidades.', 'reveal' );
	$texto .= urgencias_b_h( 'Cuánto tarda el trabajo', 3, 'reveal' );
	$texto .= urgencias_b_p( 'El cambio lo hacemos en el momento. El tiempo de llegada depende de dónde estés y del tránsito, pero salimos apenas confirmamos el pedido.', 'reveal' );

	$resumen  = urgencias_b_h( 'Resumen del servicio', 3 );
	$resumen .= urgencias_b_lista(
		array(
			'<span>Marcas</span> <strong>Moura y otras marcas líderes</strong>',
			'<span>Garantía</span> <strong>12 a 18 meses, escrita</strong>',
			'<span>Batería usada</span> <strong>La reciclamos</strong>',
			'<span>Pagos</span> <strong>Crédito · débito · efectivo · transferencia</strong>',
			'<span>Horario</span> <strong>Todos los días, 8 a 23 h</strong>',
		),
		'kv'
	);
	$resumen .= urgencias_b(
		'buttons',
		array(),
		"<div class=\"wp-block-buttons\">\n" . urgencias_b(
			'button',
			array( 'className' => 'has-icon-whatsapp' ),
			'<div class="wp-block-button has-icon-whatsapp"><a class="wp-block-button__link wp-element-button" href="' . esc_url( urgencias_whatsapp_url( $msg ) ) . '" target="_blank" rel="noopener">Pedí tu batería</a></div>'
		) . '</div>'
	);

	$c .= urgencias_b_seccion(
		urgencias_b_columnas(
			array(
				urgencias_b_columna( $texto ),
				urgencias_b_columna( urgencias_b_grupo( $resumen, array( 'className' => 'asidebox is-sticky reveal' ) ), array( 'width' => '340px' ) ),
			),
			array( 'style' => array( 'spacing' => array( 'blockGap' => array( 'left' => 'clamp(28px, 5vw, 64px)' ) ) ) )
		),
		'',
		array( 'anchor' => 's-cambio' )
	);

	// Auxilio (banda oscura).
	$c .= urgencias_b_seccion(
		urgencias_b_columnas(
			array(
				urgencias_b_columna(
					urgencias_b_p( 'Auxilio', 'eyebrow' )
					. urgencias_b_h( 'Auxilio de batería: asistencia para el arranque' )
					. urgencias_b_p( 'Si el auto no arranca, no siempre la batería está terminada. Puede haberse descargado por dejar una luz prendida, por el frío o porque el vehículo estuvo varios días sin usarse. Vamos, la medimos y te decimos qué conviene: si está sana, te asistimos para arrancar; si está agotada, la reemplazamos ahí mismo.', 'lead' )
					. urgencias_b_p( 'Las señales de una batería agotada, qué hacemos al llegar y cuándo conviene cambiarla están explicadas en <a href="/auxilio-de-bateria-rosario/">auxilio de batería en Rosario y alrededores</a>.' ),
					array(
						'className'         => 'reveal',
						'verticalAlignment' => 'center',
					)
				),
				urgencias_b_columna( urgencias_b_imagen( 'auxilio-de-bateria-rosario.webp', 'Auxilio de batería para un auto que no arranca', '3/2' ), array( 'className' => 'reveal reveal-d1' ) ),
			),
			array( 'verticalAlignment' => 'center' )
		),
		'is-style-night',
		array( 'anchor' => 's-auxilio' )
	);

	// Asesoramiento.
	$c .= urgencias_b_seccion(
		urgencias_b_columnas(
			array(
				urgencias_b_columna( urgencias_b_imagen( 'asesoramiento-que-bateria-lleva-mi-auto.webp', 'Asesoramiento para elegir la batería según el modelo del auto', '4/5' ), array( 'className' => 'reveal' ) ),
				urgencias_b_columna(
					urgencias_b_p( 'Asesoramiento', 'eyebrow' )
					. urgencias_b_h( 'Asesoramiento: qué batería lleva tu auto' )
					. urgencias_b_p( 'Cada vehículo necesita una batería con un amperaje, una medida y una posición de bornes determinados. Una equivocada puede no entrar en el soporte, no alcanzar para arrancar o dañar la parte eléctrica.' )
					. urgencias_b_p( 'Para asesorarte solo necesitamos marca, modelo, año y motor del auto, o una foto de la batería que tiene puesta. Con eso te decimos cuál le corresponde y qué opciones hay en cada marca.' ),
					array(
						'className'         => 'reveal reveal-d1',
						'verticalAlignment' => 'center',
					)
				),
			),
			array( 'verticalAlignment' => 'center' )
		),
		'',
		array( 'anchor' => 's-asesoramiento' )
	);

	// Vehículos y marcas.
	$marcas = '';
	foreach ( array(
		array( 'Baterías Moura en Rosario y alrededores: la opción premium', 'Más de 50 años de trayectoria y presencia como equipo original en marcas de primera línea. La que más dura. 18 meses de garantía.', '18' ),
		array( 'Baterías Pioneiro: la opción más económica', 'Muy buena relación precio-calidad, caja sellada y modelos EFB para start-stop. Cuesta menos que una Moura. 12 meses de garantía.', '12' ),
		array( 'Baterías Sermat', 'Fabricación nacional, termoselladas y sin mantenimiento. 12 meses de garantía.', '12' ),
	) as $i => $m ) {
		$marcas .= urgencias_b_grupo(
			urgencias_b_h( $m[0], 3 ) . urgencias_b_p( $m[1], 'muted' ) . urgencias_b_p( '<strong>' . $m[2] . '</strong> meses', 'warranty' ),
			array( 'className' => 'card brandcard reveal reveal-d' . $i )
		);
	}
	$c .= urgencias_b_seccion(
		urgencias_b_cabecera(
			'Baterías para autos, camionetas y vehículos start-stop',
			'Vehículos y marcas',
			'Llevamos baterías para autos, pickups, SUV, utilitarios, camionetas y embarcaciones. Los vehículos con sistema start-stop, que apagan el motor en los semáforos, necesitan una batería especial EFB o AGM: una común se desgasta muy rápido en esos autos.'
		) . urgencias_b_grilla( $marcas, '16rem' ),
		'',
		array(
			'style' => array(
				'spacing' => array(
					'padding' => array(
						'top'    => '0',
						'bottom' => 'var:preset|spacing|80',
					),
				),
			),
		)
	);

	// Garantía y pagos.
	$c .= urgencias_b_seccion(
		urgencias_b_grilla(
			urgencias_b_tarjeta( 'shield', 'Garantía escrita y reciclaje de la batería usada', 'Cada batería sale con su garantía por escrito, así sabés exactamente qué cubre y hasta cuándo. Además nos llevamos la vieja: el plomo que contiene no puede ir a la basura, y la entregamos para su reciclaje.', 2 )
			. urgencias_b_tarjeta( 'card', 'Formas de pago', 'Podés pagar con tarjeta de crédito, tarjeta de débito, efectivo o transferencia bancaria.', 2 ),
			'20rem'
		),
		'',
		array(
			'anchor' => 's-garantia',
			'style'  => array(
				'spacing' => array(
					'padding' => array(
						'top'    => '0',
						'bottom' => 'var:preset|spacing|80',
					),
				),
			),
		)
	);

	// Preguntas frecuentes (acá quedan las generales: D-008).
	$c .= urgencias_b_seccion(
		urgencias_b_cabecera( 'Preguntas frecuentes sobre el cambio de batería a domicilio', 'Dudas frecuentes' )
		. urgencias_b_faq(
			array(
				array( '¿Cuánto tardan en llegar?', 'Salimos apenas confirmamos el pedido. El tiempo depende de la distancia y del tránsito; varios clientes cuentan en sus reseñas que llegamos en media hora.' ),
				array( '¿Cuánto cuesta cambiar la batería del auto?', 'Depende del modelo de tu vehículo y de la marca que elijas. Te pasamos el precio por WhatsApp antes de salir, para que decidas con tiempo.' ),
				array( '¿Atienden de noche y los fines de semana?', 'Atendemos todos los días, fines de semana y feriados incluidos, de 8 a 23 h. Si es fuera de horario, llamanos igual: tomamos urgencias.' ),
				array( '¿Llegan fuera de Rosario?', 'Sí. Vamos a ' . urgencias_b_enlaces_localidades() . '. Si estás en otra localidad, escribinos con tu ubicación y te confirmamos.' ),
				array( '¿Qué marca de batería me conviene?', 'Si buscás la mayor duración, Moura, con 18 meses de garantía. Si buscás la opción más económica sin resignar calidad, Sermat o Pioneiro, con 12 meses. Te recomendamos según el uso que le das al auto: no es lo mismo un vehículo que hace pocos kilómetros en la ciudad que uno que viaja todos los días.' ),
				array( '¿Cómo pago?', 'Con tarjeta de crédito, débito, efectivo o transferencia, en el momento de la colocación.' ),
				array( '¿Qué pasa con mi batería vieja?', 'Nos la llevamos para que tenga una disposición responsable. No tenés que hacer nada.' ),
				array( '¿Cómo sé si falla la batería o el alternador?', 'Si el auto arranca con ayuda pero vuelve a quedarse al rato, o la batería nueva se descarga en pocos días, el problema puede estar en el sistema de carga. Al llegar lo revisamos y te decimos qué encontramos.' ),
			)
		),
		'',
		array(
			'style' => array(
				'spacing' => array(
					'padding' => array(
						'top'    => '0',
						'bottom' => 'var:preset|spacing|80',
					),
				),
			),
		)
	);

	$c .= urgencias_b_cta(
		'¿Necesitás un cambio de batería ahora?',
		'Escribinos por WhatsApp con el modelo de tu auto y tu ubicación, o llamanos. Te respondemos enseguida. Conocé las <a href="' . esc_url( urgencias_contacto( 'resenas' ) ) . '" rel="noopener">reseñas de nuestros clientes en Google</a>.',
		'Escribinos por WhatsApp',
		$msg
	);

	return $c;
}
