<?php
/**
 * Página Auxilio · /auxilio-de-bateria-rosario/
 * Palabra clave: auxilio de batería en Rosario. Texto de la maqueta aprobada.
 *
 * @package Urgencias
 */

defined( 'ABSPATH' ) || exit;

/**
 * Contenido de la página.
 *
 * @return string Marcado de bloques.
 */
function urgencias_contenido_auxilio() {
	$msg  = 'Hola, necesito auxilio de batería. Mi auto es ... y estoy en ...';
	$foto = urgencias_b_grupo(
		urgencias_b_imagen( 'urgencias-de-baterias-portada.webp', 'Auxilio de batería en Rosario y alrededores: medición de la batería en el lugar', '4/5', 'hero__img is-lcp' )
		. urgencias_b( 'paragraph', array( 'className' => 'charge is-low' ), '<p class="charge is-low" aria-hidden="true"><span><strong>Batería descargada</strong><span>la medimos y la resolvemos</span></span></p>' ),
		array( 'className' => 'hero__media' )
	);

	$c = urgencias_b_hero(
		'Auxilio de batería',
		'Auxilio de batería en Rosario y alrededores',
		'Si el auto no arranca y estás en la calle, en tu casa o en el estacionamiento del trabajo, hacemos el auxilio de batería en Rosario y alrededores: vamos a donde estés, revisamos la batería en el lugar y resolvemos en el momento.',
		$foto,
		array(
			'clase'   => 'is-style-night',
			'antes'   => urgencias_b_p( 'Auxilio todos los días de 8 a 23 h', 'status reveal' ),
			'botones' => urgencias_b_botones( 'Pedí auxilio por WhatsApp', $msg, true, array( 'className' => 'reveal' ) ),
			'nota'    => 'Atendemos todos los días de 8 a 23 h, feriados incluidos. ¿Fuera de horario? Llamanos igual.',
		)
	);

	// Diagnóstico.
	$c .= urgencias_b_seccion(
		urgencias_b_columnas(
			array(
				urgencias_b_columna(
					urgencias_b_p( 'Diagnóstico rápido', 'eyebrow' )
					. urgencias_b_h( 'El auto no arranca: ¿es la batería?' )
					. urgencias_b_p( 'La batería es la causa más común, pero no la única. Estas señales la delatan casi siempre:', 'lead' ),
					array( 'className' => 'reveal' )
				),
				urgencias_b_columna(
					urgencias_b_lista(
						array(
							'Girás la llave y solo se escucha un clic, o nada.',
							'El motor gira lento, como si le costara.',
							'Las luces del tablero encienden débiles o titilan.',
							'Se prende el testigo de batería.',
							'El auto estuvo varios días parado o quedó una luz encendida.',
						),
						'check is-warn'
					)
					. urgencias_b_p( 'Si el motor gira con fuerza pero no arranca, el problema probablemente sea otro, como el combustible o el encendido. Contanos qué pasa y te orientamos antes de salir.', 'muted' ),
					array( 'className' => 'reveal reveal-d1' )
				),
			),
			array( 'verticalAlignment' => 'center' )
		)
	);

	// Paso a paso.
	$pasos = '';
	foreach ( array(
		array( 'Nos escribís con tu ubicación', 'Por WhatsApp o por teléfono. Compartí la ubicación desde WhatsApp y decinos marca, modelo y año del auto.' ),
		array( 'Salimos para allá', 'Salimos apenas confirmamos el pedido. En las reseñas, varios clientes cuentan que llegamos en media hora.' ),
		array( 'Revisamos la batería en el lugar', 'Medimos su carga y su estado. Así sabemos si alcanza con una asistencia para el arranque o si hay que cambiarla.' ),
		array( 'Lo resolvemos ahí mismo', 'Si la batería está sana, te ayudamos a arrancar y te explicamos qué la descargó. Si está agotada, la reemplazamos en el momento por una Moura u otra marca líder, con garantía escrita, y nos llevamos la vieja.' ),
	) as $p ) {
		$pasos .= urgencias_b_columna( urgencias_b_h( $p[0], 3 ) . urgencias_b_p( $p[1], 'muted' ), array( 'className' => 'step' ) );
	}
	$c .= urgencias_b_seccion(
		urgencias_b_cabecera( 'Cómo funciona nuestro auxilio de batería en Rosario y alrededores', 'Paso a paso' )
		. urgencias_b_columnas( array( $pasos ), array( 'className' => 'steps reveal' ) ),
		'',
		array( 'backgroundColor' => 'surface' )
	);

	// Descargada o agotada.
	$versus = '';
	foreach ( array(
		array( 'bolt', 'Descargada', 'is-low', 'Se quedó sin energía, pero puede recuperarse: pasa cuando queda una luz prendida o el auto no se usa por un tiempo.' ),
		array( 'battery', 'Agotada', 'is-dead', 'Llegó al final de su vida útil y no retiene la carga: aunque arranque con ayuda, vuelve a fallar a los pocos días.' ),
	) as $v ) {
		$versus .= urgencias_b_columna(
			urgencias_b( 'paragraph', array( 'className' => 'ico has-icon-' . $v[0] ), '<p class="ico has-icon-' . $v[0] . '" aria-hidden="true"></p>' )
			. urgencias_b_h( $v[1], 3 )
			. urgencias_b( 'paragraph', array( 'className' => 'meter ' . $v[2] ), '<p class="meter ' . $v[2] . '" aria-hidden="true"></p>' )
			. urgencias_b_p( $v[3], 'muted' )
		);
	}
	$c .= urgencias_b_seccion(
		urgencias_b_cabecera( 'Batería descargada o batería agotada: no es lo mismo', 'No es lo mismo' )
		. urgencias_b_columnas( array( $versus ), array( 'className' => 'versus reveal' ) )
		. urgencias_b_p( 'Por eso no te cambiamos la batería si no hace falta. Primero la medimos y después te decimos qué conviene. Consultanos el costo del auxilio por WhatsApp.', 'lead reveal' ),
		'',
		array()
	);

	// Mientras esperás.
	$c .= urgencias_b_seccion(
		urgencias_b_columnas(
			array(
				urgencias_b_columna(
					urgencias_b_h( 'Qué hacer mientras esperás el auxilio' )
					. urgencias_b_lista(
						array(
							'Si estás en la calle o en una ruta, encendé las balizas y quedate en un lugar seguro, fuera del auto si hay tránsito.',
							'No insistas con la llave una y otra vez: cada intento descarga más la batería y puede forzar el motor de arranque.',
							'Apagá luces, radio y aire acondicionado, y desenchufá lo que esté conectado al auto.',
							'Tené a mano los datos del vehículo: marca, modelo, año y, si podés, una foto de la batería.',
						),
						'check'
					),
					array( 'className' => 'reveal' )
				),
				urgencias_b_columna(
					urgencias_b_grupo(
						urgencias_b_tarjeta( 'warn', '¿Y si lo arranco con cables?', 'Puede servir para salir del paso, pero tiene riesgos: conectar los cables en el orden equivocado puede dañar la parte electrónica de los autos modernos, y si la batería está agotada vas a volver a quedarte a los pocos kilómetros. Con el auxilio medimos primero y te decimos si alcanza con arrancar o si hay que reemplazarla.' )
						. urgencias_b_tarjeta( 'clock', '¿Cuándo conviene cambiarla?', 'Si la batería tiene más de tres o cuatro años, si ya te dejó a pie más de una vez o si el arranque viene costando hace semanas, el reemplazo es la opción más segura. Hacemos el <a href="/cambio-de-bateria-a-domicilio/">cambio de batería a domicilio</a> en el mismo momento, sin que tengas que mover el auto.' ),
						array( 'className' => 'pila' )
					)
				),
			),
			array( 'className' => 'is-grid2' )
		),
		'',
		array( 'backgroundColor' => 'surface' )
	);

	// Cobertura y reseñas.
	$c .= urgencias_b_seccion(
		urgencias_b_cabecera(
			'Auxilio en Rosario y alrededores',
			'Cobertura',
			'Atendemos toda la ciudad y localidades cercanas: ' . urgencias_b_enlaces_localidades() . '. Si estás en otra, consultanos. Una vez fuimos a buscar a un cliente que estaba pescando en Pueblo Esther: en una hora tenía el auto funcionando.'
		)
		. urgencias_b_grilla(
			urgencias_b_resena( 'Nos quedamos sin batería a las 4:30 de la mañana. Leo a la media hora estaba en casa. Amable, arregló todo.', 'Elina V.' )
			. urgencias_b_resena( 'Me resolvieron el problema de urgencia en menos de media hora.', 'A. Gómez' ),
			'18rem'
		),
		'',
		array()
	);

	$c .= urgencias_b_seccion(
		urgencias_b_cabecera( 'Preguntas frecuentes sobre el auxilio de batería' )
		. urgencias_b_faq(
			array(
				array( '¿Atienden de noche?', 'Atendemos todos los días de 8 a 23 h, fines de semana y feriados incluidos. Fuera de ese horario también tomamos urgencias: llamanos igual.' ),
				array( '¿Cuánto cuesta el auxilio?', 'Depende de cada caso: si alcanza con asistir el arranque o si hay que cambiar la batería. Escribinos por WhatsApp con el modelo de tu auto y te pasamos el costo antes de salir.' ),
				array( '¿Para qué vehículos sirve?', 'Atendemos autos, pickups, SUV, utilitarios, camionetas y embarcaciones. Para autos con sistema start-stop llevamos baterías EFB.' ),
			)
		),
		'',
		array( 'backgroundColor' => 'surface' )
	);

	$c .= urgencias_b_cta(
		'¿Te quedaste sin batería ahora?',
		'Escribinos por WhatsApp con tu ubicación y el modelo de tu auto, o llamanos. Te respondemos enseguida. Mirá <a href="' . esc_url( urgencias_contacto( 'resenas' ) ) . '" rel="noopener">más reseñas de clientes en Google</a>.',
		'Pedí auxilio por WhatsApp',
		$msg
	);

	return $c;
}
