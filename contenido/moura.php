<?php
/**
 * Página Moura · /baterias-moura-rosario/
 * Palabra clave: baterías Moura Rosario (691 impresiones en 12 meses según
 * Search Console, D-031). Datos de la marca tomados de moura.com.ar.
 *
 * @package Urgencias
 */

defined( 'ABSPATH' ) || exit;

/**
 * Contenido de la página.
 *
 * @return string Marcado de bloques.
 */
function urgencias_contenido_moura() {
	$msg = 'Hola, quiero una batería Moura. Mi auto es ... y estoy en ...';

	$c = urgencias_b_hero(
		'Baterías Moura',
		'Baterías Moura en Rosario, a domicilio',
		'Llevamos baterías Moura a domicilio en Rosario y alrededores: la que corresponde a tu auto, colocada donde estés y con 18 meses de garantía escrita.',
		urgencias_b_imagen( 'bateria-moura-rosario.webp', 'Batería Moura nueva para auto, lista para colocar a domicilio en Rosario', '16/10', 'media is-lcp' ),
		array( 'botones' => urgencias_b_botones( 'Pedí tu Moura por WhatsApp', $msg, true, array( 'className' => 'reveal' ) ) )
	);

	// Por qué Moura.
	$c .= urgencias_b_seccion(
		urgencias_b_columnas(
			array(
				urgencias_b_columna(
					urgencias_b_p( 'La opción premium', 'eyebrow' )
					. urgencias_b_h( 'Por qué elegir una batería Moura' )
					. urgencias_b_p( 'Moura fabrica baterías desde 1957. Nació en Brasil, tiene distribución en toda la Argentina y las principales automotrices la usan como equipo original en sus autos nuevos.', 'lead' )
					. urgencias_b_p( 'Es la batería que recomendamos si querés olvidarte del tema por mucho tiempo: rendimiento parejo, buena respuesta en el arranque y la garantía más larga de las marcas que trabajamos.' ),
					array( 'className' => 'reveal' )
				),
				urgencias_b_columna(
					urgencias_b_lista(
						array(
							'<strong>18 meses de garantía</strong>, por escrito.',
							'Equipo original en automotrices de primera línea.',
							'Modelos para autos comunes y para autos con start-stop.',
							'Fabricación certificada con normas ISO de calidad y ambiente.',
						),
						'check'
					),
					array( 'className' => 'reveal reveal-d1' )
				),
			),
			array( 'verticalAlignment' => 'center' )
		)
	);

	// Líneas.
	$lineas = urgencias_b_tarjeta( 'battery', 'Moura Estándar', 'Para la mayoría de los autos: compactos, sedanes, hatchbacks, camionetas y SUV. Tiene tapa antifugas y está pensada para durar y recargarse rápido.' )
		. urgencias_b_tarjeta( 'bolt', 'Moura EFB', 'Para autos con sistema start-stop o alternador inteligente, que apagan el motor en los semáforos. Soporta muchos más ciclos de arranque que una batería común.' )
		. urgencias_b_tarjeta( 'shield', 'Moura AGM', 'Para autos con start-stop de alta exigencia y vehículos de alta performance. Tecnología sellada con muy baja descarga cuando el auto está parado.' );
	$c     .= urgencias_b_seccion(
		urgencias_b_cabecera(
			'Qué batería Moura lleva tu auto',
			'Líneas Moura',
			'Moura tiene tres líneas para autos. La que corresponde depende del vehículo: si tiene start-stop, necesita una EFB o una AGM, porque una batería común se gasta muy rápido en esos autos.'
		)
		. urgencias_b_grilla( $lineas, '16rem' )
		. urgencias_b_p( 'No hace falta que sepas cuál es: pasanos marca, modelo, año y motor del auto, o una foto de la batería que tiene puesta, y te decimos qué Moura le corresponde y cuánto cuesta.', 'lead reveal' ),
		'',
		array( 'backgroundColor' => 'surface' )
	);

	// El servicio.
	$c .= urgencias_b_seccion(
		urgencias_b_columnas(
			array(
				urgencias_b_columna( urgencias_b_imagen( 'baterias-a-domicilio-rosario.webp', 'Batería Moura con las pinzas de carga conectadas en el motor de un auto', '4/5', 'foto-440' ), array( 'className' => 'reveal' ) ),
				urgencias_b_columna(
					urgencias_b_p( 'A domicilio', 'eyebrow' )
					. urgencias_b_h( 'Tu Moura colocada donde estés' )
					. urgencias_b_p( 'No tenés que ir a buscarla ni mover el auto. Hacemos el <a href="/cambio-de-bateria-a-domicilio/">cambio de batería a domicilio</a> en tu casa, en el trabajo o en la calle, y si el auto no arranca, el <a href="/auxilio-de-bateria-rosario/">auxilio de batería</a> también.' )
					. urgencias_b_lista(
						array(
							'Batería Moura nueva, la indicada para tu modelo.',
							'Colocación incluida y prueba de arranque antes de irnos.',
							'Garantía escrita de 18 meses.',
							'Retiro de la batería vieja para su reciclaje.',
							'Pagás con crédito, débito, efectivo o transferencia.',
						),
						'check'
					),
					array(
						'className'         => 'reveal reveal-d1',
						'verticalAlignment' => 'center',
					)
				),
			),
			array( 'verticalAlignment' => 'center' )
		)
	);

	// Cobertura.
	$c .= urgencias_b_seccion(
		urgencias_b_cabecera(
			'Baterías Moura en Rosario y alrededores',
			'Cobertura',
			'Llevamos baterías Moura a toda la ciudad de Rosario y a ' . urgencias_b_enlaces_localidades() . '. Atendemos todos los días de 8 a 23 h, fines de semana y feriados incluidos.'
		),
		'',
		array( 'backgroundColor' => 'surface' )
	);

	$c .= urgencias_b_seccion(
		urgencias_b_cabecera( 'Preguntas frecuentes sobre las baterías Moura' )
		. urgencias_b_faq(
			array(
				array( '¿Cuánta garantía tiene una batería Moura?', '18 meses. Te la entregamos por escrito el día de la colocación, así sabés qué cubre y hasta cuándo.' ),
				array( '¿Cuánto cuesta una batería Moura?', 'Depende del modelo que lleve tu auto. Escribinos por WhatsApp con marca, modelo y año, y te pasamos el precio antes de salir.' ),
				array( 'Mi auto tiene start-stop, ¿qué Moura necesita?', 'Una Moura EFB o una Moura AGM, según lo que indique el fabricante del auto. Una batería común no está hecha para tantos arranques y se gasta en poco tiempo.' ),
				array( '¿Conviene Moura u otra marca?', 'Si buscás la mayor duración, Moura. Si buscás algo más económico, también trabajamos con Sermat y Pioneiro, con 12 meses de garantía. Te recomendamos según el uso que le das al auto.' ),
			)
		)
	);

	$c .= urgencias_b_cta(
		'¿Querés una batería Moura hoy?',
		'Escribinos por WhatsApp con el modelo de tu auto y tu ubicación, o llamanos. Te respondemos enseguida. Mirá las <a href="' . esc_url( urgencias_contacto( 'resenas' ) ) . '" rel="noopener">reseñas de nuestros clientes en Google</a>.',
		'Pedí tu Moura por WhatsApp',
		$msg
	);

	return $c;
}
