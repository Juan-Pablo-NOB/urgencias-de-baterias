<?php
/**
 * Las 8 páginas de localidad · /baterias-a-domicilio-{localidad}/
 *
 * Cada página conserva su texto propio (hero, ángulo, zonas, reseña y
 * preguntas locales) y usa 3 patrones sincronizados para lo común (D-008):
 * «Cómo trabajamos», «Garantía y medios de pago» y «CTA de localidad».
 *
 * Los textos salen de la maqueta aprobada, igual que el orden de las
 * secciones. Las dos primeras preguntas son propias; las otras tres se
 * repiten con el nombre de la localidad.
 *
 * @package Urgencias
 */

defined( 'ABSPATH' ) || exit;

/**
 * Datos propios de cada localidad.
 *
 * @return array
 */
function urgencias_localidades_datos() {
	return array(
		'alvear'                  => array(
			'nombre'            => 'Alvear',
			'lead'              => 'Si el auto no arranca en Alvear, escribinos. Hacemos baterías a domicilio en Alvear: vamos a donde esté el vehículo, en tu casa o en el estacionamiento del trabajo, y colocamos la batería nueva en el momento.',
			'hero_foto'         => 'auxilio-de-bateria-rosario.webp',
			'hero_alt'          => 'Auxilio de batería en Alvear: técnico conectando las pinzas a la batería del auto',
			'llegada_titulo'    => 'Cuánto tardamos en llegar a Alvear',
			'llegada_texto'     => 'Salimos apenas nos confirmás el pedido. El tiempo de llegada a Alvear depende del tránsito. Consultanos el costo del traslado por WhatsApp.',
			'angulo_antetitulo' => 'Lo típico en Alvear',
			'angulo_titulo'     => 'Cuando el auto no arranca a la salida del trabajo',
			'angulo_texto'      => 'Terminás el turno, vas al estacionamiento y el auto no responde. No hace falta llamar a una grúa: nos mandás la ubicación, te confirmamos la batería y vamos hasta ahí.',
			'angulo_foto'       => 'cambio-de-bateria-a-domicilio-rosario.webp',
			'angulo_alt'        => 'Cambio de batería en Alvear en el estacionamiento del trabajo',
			'zonas'             => array(
				array( 'pin', 'Zonas de Alvear que atendemos', 'Llegamos a todo Alvear, también a empresas y parques industriales de la zona. Escribinos con tu ubicación y te confirmamos el horario de llegada.' ),
				array( 'tools', 'Empresas y parques industriales', 'Si el auto quedó dentro de una empresa, avisá en la entrada que vamos a ir, así el ingreso es rápido. Si tu empresa tiene varios vehículos, también te asesoramos para el recambio de baterías.' ),
			),
			'resena'            => array( 'Excelente atención, el mejor precio.', 'Nora A.' ),
			'faq'               => array(
				array( '¿Pueden ir al estacionamiento de mi trabajo?', 'Sí. Vamos a donde esté el auto, siempre que podamos ingresar. Avisá en la entrada y mandanos la ubicación por WhatsApp.' ),
				array( '¿Cuánto cuesta el traslado hasta Alvear?', 'Consultanos por WhatsApp con tu ubicación: te pasamos el costo antes de salir, sin sorpresas.' ),
			),
		),
		'capitan-bermudez'        => array(
			'nombre'            => 'Capitán Bermúdez',
			'lead'              => 'Si el auto o la camioneta no arranca en Capitán Bermúdez, escribinos. Hacemos baterías a domicilio en Capitán Bermúdez: vamos a donde esté el vehículo y colocamos la batería nueva en el momento, con garantía escrita.',
			'hero_foto'         => 'cambio-de-bateria-a-domicilio-rosario.webp',
			'hero_alt'          => 'Cambio de batería a domicilio en Capitán Bermúdez: colocación de la batería nueva en el auto',
			'llegada_titulo'    => 'Cuánto tardamos en llegar a Capitán Bermúdez',
			'llegada_texto'     => 'Salimos apenas nos confirmás el pedido. El tiempo de llegada a Capitán Bermúdez depende del tránsito. Consultanos el costo del traslado por WhatsApp.',
			'angulo_antetitulo' => 'Pickups, SUV y camionetas',
			'angulo_titulo'     => 'Vehículos grandes, baterías de más capacidad',
			'angulo_texto'      => 'Una pickup, una SUV o una camioneta necesitan una batería de más capacidad que un auto chico. Mandanos marca, modelo, año y motor, o una foto de la batería que tiene puesta, y te decimos cuál le corresponde antes de salir.',
			'angulo_foto'       => 'baterias-a-domicilio-rosario.webp',
			'angulo_alt'        => 'Batería para pickup o camioneta en Capitán Bermúdez',
			'zonas'             => array(
				array( 'pin', 'Zonas de Capitán Bermúdez que atendemos', 'Llegamos a todo Capitán Bermúdez. Escribinos con tu dirección y te confirmamos el horario de llegada.' ),
				array( 'warn', 'Si quedaste en la ruta', 'Si el vehículo se quedó en un acceso o en una ruta cercana, mandanos la ubicación exacta desde WhatsApp. Vamos también a rutas y autopistas cercanas.' ),
			),
			'resena'            => array( 'Ese chico Leo es crack, terrible buena onda (…) lo mejor y que más destacó es la buena predisposición y humildad.', 'Cerrajería El Ángel' ),
			'faq'               => array(
				array( '¿Qué batería lleva mi pickup o mi camioneta?', 'Depende de la marca, el modelo, el año y el motor. Con esos datos, o con una foto de la batería actual, te decimos cuál corresponde y qué opciones hay en Moura y otras marcas líderes.' ),
				array( '¿Cuánto cuesta el traslado hasta Capitán Bermúdez?', 'Consultanos por WhatsApp con tu ubicación: te pasamos el costo antes de salir, sin sorpresas.' ),
			),
		),
		'funes'                   => array(
			'nombre'            => 'Funes',
			'lead'              => 'Si vivís o trabajás en Funes y el auto no arranca, no hace falta que lo remolques a Rosario. Llevamos baterías a domicilio en Funes: vamos hasta tu casa, tu barrio cerrado o tu lugar de trabajo, y colocamos la batería nueva en el momento.',
			'hero_foto'         => 'medicion-de-bateria-a-domicilio.webp',
			'hero_alt'          => 'Medición de batería a domicilio en Funes con el auto estacionado',
			'llegada_titulo'    => 'Cuánto tardamos en llegar a Funes',
			'llegada_texto'     => 'Salimos apenas nos confirmás el pedido. El tiempo de llegada a Funes depende del tránsito. Consultanos el costo del traslado por WhatsApp.',
			'angulo_antetitulo' => 'Lo típico en Funes',
			'angulo_titulo'     => 'Autos que pasan días en la cochera',
			'angulo_texto'      => 'En Funes muchos autos se usan poco durante la semana o quedan guardados varios días. Ese es justo el escenario en el que una batería se descarga: un día la llave no responde. Si te pasa, escribinos. Revisamos si alcanza con una asistencia para el arranque o si conviene el cambio.',
			'angulo_foto'       => 'auxilio-de-bateria-rosario.webp',
			'angulo_alt'        => 'Auxilio de batería en Funes para un auto que estuvo días parado',
			'zonas'             => array(
				array( 'pin', 'Zonas de Funes que atendemos', 'Llegamos a todo Funes. Escribinos con tu dirección y te confirmamos el horario de llegada.' ),
				array( 'building', 'Barrios cerrados: avisá en la guardia', 'Si estás en un barrio cerrado, avisá en la guardia que vamos a ir, así no perdemos tiempo en el ingreso. Decinos el nombre del barrio cuando nos escribas.' ),
			),
			'resena'            => array( 'Muy buena la atención. Llamé y a los 15 minutos tuve una respuesta enseguida. Muy atento el chico.', 'Laurea G.' ),
			'faq'               => array(
				array( 'Mi auto estuvo parado todo el fin de semana y no arranca, ¿hay que cambiar la batería?', 'No necesariamente. Puede estar descargada y recuperarse con una asistencia para el arranque. La medimos en el lugar y te decimos si alcanza o si conviene el cambio.' ),
				array( '¿Cuánto cuesta el traslado hasta Funes?', 'Consultanos por WhatsApp con tu ubicación: te pasamos el costo antes de salir, sin sorpresas.' ),
			),
		),
		'granadero-baigorria'     => array(
			'nombre'            => 'Granadero Baigorria',
			'lead'              => 'Si el auto no arranca en Granadero Baigorria, escribinos. Llevamos baterías a domicilio en Granadero Baigorria: vamos a donde estés con la batería que corresponde a tu modelo y la cambiamos en el momento.',
			'hero_foto'         => 'cambio-de-bateria-a-domicilio-rosario.webp',
			'hero_alt'          => 'Cambio de batería a domicilio en Granadero Baigorria: colocación de la batería nueva en el auto',
			'llegada_titulo'    => 'Cuánto tardamos en llegar a Granadero Baigorria',
			'llegada_texto'     => 'Salimos apenas nos confirmás el pedido. El tiempo de llegada a Granadero Baigorria depende del tránsito. Consultanos el costo del traslado por WhatsApp.',
			'angulo_antetitulo' => 'Mantenimiento preventivo',
			'angulo_titulo'     => 'Una batería que avisa antes de fallar',
			'angulo_texto'      => 'Casi siempre la batería da señales antes de dejarte a pie: un arranque más lento, luces que titilan o el testigo encendido. Si lo notás en Granadero Baigorria, mandanos un mensaje. Te decimos si conviene cambiarla ya o si todavía aguanta, y coordinamos el día que te quede cómodo.',
			'angulo_foto'       => 'urgencias-de-baterias-portada.webp',
			'angulo_alt'        => 'Medición de batería en Granadero Baigorria antes de que falle',
			'zonas'             => array(
				array( 'pin', 'Zonas de Granadero Baigorria que atendemos', 'Llegamos a todo Granadero Baigorria. Escribinos con tu dirección y te confirmamos el horario de llegada.' ),
				array( 'chat', 'Qué datos mandarnos', 'Marca, modelo, año y motor del auto, tu ubicación exacta y, si podés, una foto de la batería actual. Con eso llegamos con la batería correcta y no perdés tiempo.' ),
			),
			'resena'            => array( 'Me parecieron muy confiables, me resolvieron el problema de urgencia en menos de media hora. Buenos precios. Muy buen asesoramiento. Dio gusto conocerlos.', 'A. Gómez' ),
			'faq'               => array(
				array( 'Mi batería tiene cuatro años y todavía arranca, ¿la cambio?', 'Si no da señales, podés esperar, pero ya está cerca del final de su vida útil. Te conviene medirla antes del invierno, que es cuando más fallan las baterías.' ),
				array( '¿Cuánto cuesta el traslado hasta Granadero Baigorria?', 'Consultanos por WhatsApp con tu ubicación: te pasamos el costo antes de salir, sin sorpresas.' ),
			),
		),
		'ibarlucea'               => array(
			'nombre'            => 'Ibarlucea',
			'lead'              => 'Si el auto no arranca en Ibarlucea, escribinos. Llevamos baterías a domicilio en Ibarlucea: vamos a donde estés, en tu casa, en una quinta o en un barrio privado, y colocamos la batería nueva en el momento.',
			'hero_foto'         => 'medicion-de-bateria-a-domicilio.webp',
			'hero_alt'          => 'Medición de batería a domicilio en Ibarlucea con el auto estacionado',
			'llegada_titulo'    => 'Cuánto tardamos en llegar a Ibarlucea',
			'llegada_texto'     => 'Salimos apenas nos confirmás el pedido. El tiempo de llegada a Ibarlucea depende del tránsito. Consultanos el costo del traslado por WhatsApp.',
			'angulo_antetitulo' => 'Lo típico en Ibarlucea',
			'angulo_titulo'     => 'Quintas, barrios privados y caminos sin numeración',
			'angulo_texto'      => 'Si estás en una quinta, en un barrio privado o sobre un camino sin numeración, compartinos la ubicación desde WhatsApp y llegamos sin vueltas. Te confirmamos la batería antes de salir, así no perdés tiempo.',
			'angulo_foto'       => 'auxilio-de-bateria-rosario.webp',
			'angulo_alt'        => 'Auxilio de batería en Ibarlucea',
			'zonas'             => array(
				array( 'pin', 'Zonas de Ibarlucea que atendemos', 'Llegamos a todo Ibarlucea. Escribinos con tu ubicación y te confirmamos el horario de llegada.' ),
				array( 'building', 'Barrios privados: avisá en la guardia', 'Si estás en un barrio privado, avisá en la guardia que vamos a ir, así no perdemos tiempo en el ingreso. Decinos el nombre del barrio cuando nos escribas.' ),
			),
			'resena'            => array( 'Nos quedamos sin batería a las 4:30 de la mañana. Leo a la media hora estaba en casa. Amable. Arregló todo. Un placer en estos tiempos encontrar gente como él. Lo súper recomiendo.', 'Elina V.' ),
			'faq'               => array(
				array( 'Estoy en una quinta sin dirección exacta, ¿cómo los guío?', 'Compartí la ubicación desde WhatsApp: con eso llegamos. Si hace falta, te llamamos antes de entrar al camino.' ),
				array( '¿Cuánto cuesta el traslado hasta Ibarlucea?', 'Consultanos por WhatsApp con tu ubicación: te pasamos el costo antes de salir, sin sorpresas.' ),
			),
		),
		'pueblo-esther'           => array(
			'nombre'            => 'Pueblo Esther',
			'lead'              => 'Si el auto no arranca en Pueblo Esther, escribinos. Llevamos baterías a domicilio en Pueblo Esther: vamos a donde estés, en tu casa, en la costa o en el camino, y colocamos la batería nueva en el momento.',
			'hero_foto'         => 'auxilio-de-bateria-rosario.webp',
			'hero_alt'          => 'Auxilio de batería en Pueblo Esther: técnico conectando las pinzas a la batería del auto',
			'llegada_titulo'    => 'Cuánto tardamos en llegar a Pueblo Esther',
			'llegada_texto'     => 'Salimos apenas nos confirmás el pedido. El tiempo de llegada a Pueblo Esther depende del tránsito. Consultanos el costo del traslado por WhatsApp.',
			'angulo_antetitulo' => 'Lo típico en Pueblo Esther',
			'angulo_titulo'     => 'En la costa, con el auto o con la lancha',
			'angulo_texto'      => 'Un día de río puede terminar con el auto que no arranca. Ya nos pasó: fuimos a buscar a un cliente que estaba pescando en Pueblo Esther y en una hora tenía el problema resuelto. También llevamos baterías para embarcaciones.',
			'angulo_foto'       => 'urgencias-de-baterias-portada.webp',
			'angulo_alt'        => 'Medición de batería en Pueblo Esther',
			'zonas'             => array(
				array( 'pin', 'Zonas de Pueblo Esther que atendemos', 'Llegamos a todo Pueblo Esther, también a la zona de la costa. Escribinos con tu ubicación y te confirmamos el horario de llegada.' ),
				array( 'chat', 'Compartí la ubicación exacta', 'Si estás en la costa o sobre un camino sin numeración, mandanos la ubicación desde WhatsApp. Así llegamos sin vueltas.' ),
			),
			'resena'            => array( 'Excelente servicio, muy buena atención y predisposición. Estaba pescando en Pueblo Esther y en 1 hora me resolvieron el problema. Súper recomendado.', 'Tomás F.' ),
			'faq'               => array(
				array( '¿Llevan baterías para lanchas y embarcaciones?', 'Sí. Además de autos, pickups, SUV, utilitarios y camionetas, llevamos baterías para embarcaciones. Contanos qué tenés y te decimos cuál corresponde.' ),
				array( '¿Cuánto cuesta el traslado hasta Pueblo Esther?', 'Consultanos por WhatsApp con tu ubicación: te pasamos el costo antes de salir, sin sorpresas.' ),
			),
		),
		'roldan'                  => array(
			'nombre'            => 'Roldán',
			'lead'              => 'Si el auto no arranca en Roldán, escribinos. Hacemos baterías a domicilio en Roldán: viajamos desde Rosario con la batería indicada para tu modelo y la colocamos a donde esté el auto, sin que tengas que buscar un taller.',
			'hero_foto'         => 'medicion-de-bateria-a-domicilio.webp',
			'hero_alt'          => 'Medición de batería a domicilio en Roldán con el auto estacionado',
			'llegada_titulo'    => 'Cuánto tardamos en llegar a Roldán',
			'llegada_texto'     => 'Salimos apenas nos confirmás el pedido. El tiempo de llegada a Roldán depende del tránsito. Consultanos el costo del traslado por WhatsApp.',
			'angulo_antetitulo' => 'Lo típico en Roldán',
			'angulo_titulo'     => 'Para quienes viajan todos los días a Rosario',
			'angulo_texto'      => 'Muchos vecinos de Roldán hacen el trayecto a Rosario a diario, y una batería que falla a la mañana complica todo el día. Si notás que el arranque viene costando, no esperes a quedarte: te asesoramos por WhatsApp y coordinamos el cambio en tu casa, antes o después del trabajo.',
			'angulo_foto'       => 'baterias-a-domicilio-rosario.webp',
			'angulo_alt'        => 'Batería a domicilio en Roldán antes de salir para Rosario',
			'zonas'             => array(
				array( 'pin', 'Zonas de Roldán que atendemos', 'Llegamos a todo Roldán. Escribinos con tu dirección y te confirmamos el horario de llegada.' ),
				array( 'warn', 'Si quedaste en la ruta o en la autopista', 'Si el auto se quedó en un acceso o en una ruta cercana, mandanos la ubicación exacta desde WhatsApp. Vamos también a rutas y autopistas cercanas.' ),
			),
			'resena'            => array( 'Excelente servicio, Leonardo un fenómeno. Muy recomendable.', 'Pablo S.' ),
			'faq'               => array(
				array( '¿Pueden hacer el cambio temprano, antes de que salga para Rosario?', 'Sí. Atendemos desde las 8 de la mañana, todos los días. Escribinos la noche anterior o temprano y coordinamos el horario por WhatsApp.' ),
				array( '¿Cuánto cuesta el traslado hasta Roldán?', 'Consultanos por WhatsApp con tu ubicación: te pasamos el costo antes de salir, sin sorpresas.' ),
			),
		),
		'villa-gobernador-galvez' => array(
			'nombre'            => 'Villa Gobernador Gálvez',
			'lead'              => 'Llevamos baterías a domicilio en Villa Gobernador Gálvez: si el auto, la camioneta o el utilitario no arranca, vamos a donde esté y colocamos la batería nueva en el momento, con garantía escrita.',
			'hero_foto'         => 'auxilio-de-bateria-rosario.webp',
			'hero_alt'          => 'Auxilio de batería en Villa Gobernador Gálvez: técnico conectando las pinzas a la batería del auto',
			'llegada_titulo'    => 'Cuánto tardamos en llegar a Villa Gobernador Gálvez',
			'llegada_texto'     => 'Salimos apenas nos confirmás el pedido. El tiempo de llegada a Villa Gobernador Gálvez depende del tránsito. Consultanos el costo del traslado por WhatsApp.',
			'angulo_antetitulo' => 'Lo típico en VGG',
			'angulo_titulo'     => 'También para quienes trabajan con el vehículo',
			'angulo_texto'      => 'Si usás el auto o la camioneta para trabajar, cada hora parado es plata que se pierde. Por eso coordinamos rápido: nos mandás la ubicación y los datos del vehículo, te confirmamos la batería y salimos. Atendemos autos, pickups, SUV, utilitarios y camionetas.',
			'angulo_foto'       => 'cambio-de-bateria-a-domicilio-rosario.webp',
			'angulo_alt'        => 'Cambio de batería en Villa Gobernador Gálvez para vehículos de trabajo',
			'zonas'             => array(
				array( 'pin', 'Zonas de Villa Gobernador Gálvez que atendemos', 'Llegamos a toda Villa Gobernador Gálvez. Escribinos con tu dirección y te confirmamos el horario de llegada.' ),
				array( 'building', 'Empresas y flotas', 'Si tenés una empresa en Villa Gobernador Gálvez con varios vehículos, podemos asesorarte para el recambio de baterías de toda la flota.' ),
			),
			'resena'            => array( 'Excelente atención y servicio, muy amable, súper recomendable del servicio rápido y seguro. Gracias.', 'Mariano F.' ),
			'faq'               => array(
				array( '¿Llevan baterías para camionetas y utilitarios?', 'Sí. Llevamos baterías para autos, pickups, SUV, utilitarios, camionetas y embarcaciones, en Moura y otras marcas líderes.' ),
				array( '¿Cuánto cuesta el traslado hasta Villa Gobernador Gálvez?', 'Consultanos por WhatsApp con tu ubicación: te pasamos el costo antes de salir, sin sorpresas.' ),
			),
		),
	);
}

/**
 * Contenido de una página de localidad.
 *
 * @param string $slug Slug de la localidad (ej. «funes»).
 * @param int[]  $refs IDs de los patrones sincronizados por clave.
 * @return string Marcado de bloques.
 */
function urgencias_contenido_localidad( $slug, $refs ) {
	$d      = urgencias_localidades_datos()[ $slug ];
	$nombre = $d['nombre'];
	$msg    = 'Hola, necesito una batería. Mi auto es ... y estoy en ' . $nombre . '.';

	// Hero con la ficha de llegada.
	$ficha  = urgencias_b_imagen( $d['hero_foto'], $d['hero_alt'], '16/10', 'is-lcp' );
	$ficha .= urgencias_b_h( $d['llegada_titulo'], 2, 'ficha-titulo' );
	$ficha .= urgencias_b_p( $d['llegada_texto'], 'muted' );

	$c = urgencias_b_hero(
		$nombre,
		'Baterías a domicilio en ' . $nombre,
		$d['lead'],
		urgencias_b_grupo( $ficha, array( 'className' => 'asidebox' ) ),
		array(
			'antes'   => urgencias_b_p( 'Vamos desde Rosario a ' . $nombre, 'status is-local reveal' ),
			'botones' => urgencias_b_botones( 'Escribinos por WhatsApp', $msg, true, array( 'className' => 'reveal' ) ),
		)
	);

	// Ángulo propio de la localidad.
	$c .= urgencias_b_seccion(
		urgencias_b_columnas(
			array(
				urgencias_b_columna(
					urgencias_b_p( $d['angulo_antetitulo'], 'eyebrow' )
					. urgencias_b_h( $d['angulo_titulo'] )
					. urgencias_b_p( $d['angulo_texto'], 'lead' ),
					array(
						'className'         => 'reveal',
						'verticalAlignment' => 'center',
					)
				),
				urgencias_b_columna( urgencias_b_imagen( $d['angulo_foto'], $d['angulo_alt'], '3/2' ), array( 'className' => 'reveal reveal-d1' ) ),
			),
			array( 'verticalAlignment' => 'center' )
		),
		'is-style-night'
	);

	// Señales (sincronizado) + Cómo trabajamos (sincronizado).
	$c .= urgencias_b_seccion(
		urgencias_b_columnas(
			array(
				urgencias_b_columna(
					urgencias_b(
						'block',
						array(
							'ref'     => $refs['senales'],
							'content' => array(
								'Texto' => array( 'content' => 'Si notás alguna, coordinamos el <a href="/cambio-de-bateria-a-domicilio/">cambio de batería en ' . $nombre . '</a> antes de que te deje a pie. Si ya no arranca, hacemos el <a href="/auxilio-de-bateria-rosario/">auxilio de batería en ' . $nombre . '</a> en el lugar.' ),
							),
						)
					),
					array( 'className' => 'reveal' )
				),
				urgencias_b_columna(
					urgencias_b(
						'block',
						array(
							'ref'     => $refs['como-trabajamos'],
							'content' => array(
								'Título' => array( 'content' => 'Cómo trabajamos en ' . $nombre ),
								'Paso 3' => array( 'content' => 'Viajamos hasta ' . $nombre . ', colocamos la batería nueva, probamos el arranque y nos llevamos la usada para reciclarla.' ),
							),
						)
					),
					array( 'className' => 'reveal reveal-d1' )
				),
			),
			array( 'className' => 'is-split' )
		)
	);

	// Zonas: dos tarjetas con ícono sobre fondo de superficie.
	$zonas = '';
	foreach ( $d['zonas'] as $i => $z ) {
		$zonas .= urgencias_b_grupo(
			urgencias_b( 'paragraph', array( 'className' => 'ico has-icon-' . $z[0] ), '<p class="ico has-icon-' . esc_attr( $z[0] ) . '" aria-hidden="true"></p>' )
			. urgencias_b_h( $z[1], 2, 'zona-titulo' )
			. urgencias_b_p( $z[2] ),
			array( 'className' => 'card reveal' . ( $i ? ' reveal-d1' : '' ) )
		);
	}
	$c .= urgencias_b_seccion(
		urgencias_b_grupo( $zonas, array( 'className' => 'zonas' ) ),
		'',
		array( 'backgroundColor' => 'surface' )
	);

	// Por qué elegirnos (sincronizado) + Garantía (sincronizado) y reseña.
	$resena = urgencias_b_resena(
		$d['resena'][0],
		$d['resena'][1],
		'Lo que dicen nuestros clientes',
		urgencias_b_p( '<a href="' . esc_url( urgencias_contacto( 'resenas' ) ) . '" rel="noopener">Ver todas las reseñas en Google →</a>', 'link-arrow' )
	);
	$c     .= urgencias_b_seccion(
		urgencias_b_columnas(
			array(
				urgencias_b_columna(
					urgencias_b(
						'block',
						array(
							'ref'     => $refs['por-que'],
							'content' => array(
								'Título'        => array( 'content' => 'Por qué elegirnos en ' . $nombre ),
								'Trato directo' => array( 'content' => 'El técnico que te responde es el que viaja hasta ' . $nombre . ' y coloca la batería.' ),
								'Precio'        => array( 'content' => 'Te pasamos el valor de tu batería en ' . $nombre . ' por WhatsApp. Cuando llegamos no hay sorpresas.' ),
							),
						)
					),
					array( 'className' => 'reveal' )
				),
				urgencias_b_columna(
					urgencias_b( 'block', array( 'ref' => $refs['garantia'] ) ) . $resena,
					array( 'className' => 'reveal reveal-d1' )
				),
			),
			array( 'className' => 'is-split' )
		)
	);

	// Preguntas: dos propias y tres comunes con el nombre de la localidad.
	$faq   = $d['faq'];
	$faq[] = array( '¿Atienden fines de semana en ' . $nombre . '?', 'Sí. Vamos a ' . $nombre . ' todos los días, fines de semana y feriados incluidos, de 8 a 23 h.' );
	$faq[] = array( '¿Qué batería me conviene?', 'Depende del auto y de cuánto lo usás. Para máxima duración, <a href="/baterias-moura-rosario/">Moura</a>; si buscás la opción más económica sin resignar calidad, Sermat o Pioneiro. Te recomendamos según tu caso antes de salir.' );
	$faq[] = array( '¿Cómo pago?', 'Con tarjeta de crédito, débito, efectivo o transferencia, en el momento de la colocación.' );

	$c .= urgencias_b_seccion(
		urgencias_b_cabecera( 'Preguntas frecuentes en ' . $nombre )
		. urgencias_b_faq( $faq ),
		'',
		array( 'backgroundColor' => 'surface' )
	);

	// CTA (sincronizado).
	$c .= urgencias_b(
		'block',
		array(
			'ref'     => $refs['cta-localidad'],
			'content' => array(
				'Título' => array( 'content' => '¿Necesitás baterías a domicilio en ' . $nombre . '?' ),
			),
		)
	);

	return $c;
}
