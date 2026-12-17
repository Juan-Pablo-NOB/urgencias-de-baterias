<?php
/**
 * Datos de contacto del negocio, en un solo lugar.
 *
 * Los patrones los leen de acá, así un cambio de número o de red social
 * se hace una vez. Se pueden sobrescribir con el filtro urgencias_contacto.
 *
 * @package Urgencias
 */

defined( 'ABSPATH' ) || exit;

/**
 * Devuelve un dato de contacto.
 *
 * @param string $clave Clave del dato (telefono, telefono_visible, email, whatsapp_msg, instagram, facebook, resenas, direccion, horario).
 * @return string
 */
function urgencias_contacto( $clave ) {
	$datos = apply_filters(
		'urgencias_contacto',
		array(
			'telefono'         => '5493413113112',
			'telefono_visible' => '+54 9 341 311-3112',
			'email'            => 'garribatrosario@gmail.com',
			'whatsapp_msg'     => 'Hola, necesito una batería. Mi auto es ... y estoy en ...',
			'instagram'        => 'https://www.instagram.com/urgenciasde.baterias/',
			'facebook'         => 'https://www.facebook.com/profile.php?id=61555695550427',
			'resenas'          => 'https://www.google.com/maps?cid=8244598756776345452',
			'direccion'        => 'Colombia 835, Rosario',
			'horario'          => 'Todos los días de 8 a 23 h, feriados incluidos',
		)
	);

	return isset( $datos[ $clave ] ) ? (string) $datos[ $clave ] : '';
}

/**
 * Enlace de WhatsApp con el mensaje precargado.
 *
 * @param string $mensaje Mensaje opcional; si falta, usa el general.
 * @return string URL sin escapar (escapar al imprimir).
 */
function urgencias_whatsapp_url( $mensaje = '' ) {
	$mensaje = '' !== $mensaje ? $mensaje : urgencias_contacto( 'whatsapp_msg' );

	return 'https://wa.me/' . urgencias_contacto( 'telefono' ) . '?text=' . rawurlencode( $mensaje );
}

/**
 * Enlace tel: del teléfono.
 *
 * @return string
 */
function urgencias_tel_url() {
	return 'tel:+' . urgencias_contacto( 'telefono' );
}
