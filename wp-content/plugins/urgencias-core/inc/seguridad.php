<?php
/**
 * Seguridad (D-026): cabeceras HTTP en el front y endurecimiento de WordPress.
 *
 * Las cabeceras de archivos estáticos (nosniff, sin listado de carpetas,
 * xmlrpc.php bloqueado) van en config/htaccess-seguridad.conf.
 *
 * @package UrgenciasCore
 */

defined( 'ABSPATH' ) || exit;

// Sin editor de temas y plugins en el escritorio: si alguien entra con un
// usuario robado, no puede inyectar PHP desde el navegador.
if ( ! defined( 'DISALLOW_FILE_EDIT' ) ) {
	define( 'DISALLOW_FILE_EDIT', true ); // phpcs:ignore WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedConstantFound -- constante de WordPress.
}

/**
 * Content-Security-Policy del front.
 *
 * Solo se permiten scripts propios y de Google (GA4, GTM y Ads) y Meta.
 * Si Leo suma en GTM una herramienta de otro dominio (Hotjar, TikTok…),
 * hay que agregarlo acá o con el filtro, si no el navegador la bloquea.
 * «unsafe-inline» hace falta por los fragmentos de GTM, Consent Mode y
 * el CSS en línea del tema.
 *
 * @return string
 */
function urgencias_core_csp() {
	$google = 'https://*.googletagmanager.com https://*.google-analytics.com https://*.analytics.google.com https://*.doubleclick.net https://*.google.com https://*.google.com.ar https://*.googleadservices.com https://*.googlesyndication.com';
	$meta   = 'https://connect.facebook.net https://*.facebook.com';

	$politica = array(
		'default-src'     => "'self'",
		'script-src'      => "'self' 'unsafe-inline' {$google} {$meta}",
		'connect-src'     => "'self' {$google} {$meta}",
		'img-src'         => "'self' data: https:",
		'style-src'       => "'self' 'unsafe-inline'",
		'font-src'        => "'self'",
		'frame-src'       => "{$google} {$meta}",
		'frame-ancestors' => "'self'",
		'form-action'     => "'self' https://wa.me https://api.whatsapp.com",
		'base-uri'        => "'self'",
		'object-src'      => "'none'",
	);

	/**
	 * Filtra las directivas de la Content-Security-Policy del front.
	 *
	 * @param array $politica Directiva => valor.
	 */
	$politica = (array) apply_filters( 'urgencias_core_csp', $politica );

	$partes = array();
	foreach ( $politica as $directiva => $valor ) {
		$partes[] = trim( $directiva . ' ' . $valor );
	}
	// Solo con HTTPS: en el sitio local (http) haría que el navegador pida
	// todo por https y no cargaría nada.
	if ( is_ssl() ) {
		$partes[] = 'upgrade-insecure-requests';
	}

	return implode( '; ', $partes );
}

/**
 * Cabeceras de seguridad en las páginas del sitio (no en el escritorio,
 * donde el editor de bloques necesita otras reglas y WordPress ya pone las suyas).
 */
function urgencias_core_cabeceras_seguridad() {
	if ( is_admin() || headers_sent() ) {
		return;
	}

	header_remove( 'X-Powered-By' );

	header( 'X-Content-Type-Options: nosniff' );
	header( 'X-Frame-Options: SAMEORIGIN' );
	header( 'Referrer-Policy: strict-origin-when-cross-origin' );
	header( 'Permissions-Policy: camera=(), microphone=(), geolocation=(), payment=(), usb=(), browsing-topics=()' );
	header( 'Cross-Origin-Opener-Policy: same-origin' );
	header( 'Content-Security-Policy: ' . urgencias_core_csp() );

	if ( is_ssl() ) {
		// Un año. Sin «preload»: esa lista es difícil de revertir.
		header( 'Strict-Transport-Security: max-age=31536000; includeSubDomains' );
	}
}
add_action( 'send_headers', 'urgencias_core_cabeceras_seguridad' );

/**
 * No anunciar la versión de WordPress (en el HTML ni en los feeds).
 */
function urgencias_core_sin_version() {
	remove_action( 'wp_head', 'wp_generator' );
	remove_action( 'wp_head', 'rsd_link' );
	remove_action( 'wp_head', 'wlwmanifest_link' );
	add_filter( 'the_generator', '__return_empty_string' );
}
add_action( 'init', 'urgencias_core_sin_version' );

// XML-RPC apagado: el sitio no lo usa y es la puerta favorita de los ataques
// de fuerza bruta. También se saca el aviso de pingback de las cabeceras.
add_filter( 'xmlrpc_enabled', '__return_false' );

/**
 * Saca la cabecera X-Pingback.
 *
 * @param array $cabeceras Cabeceras HTTP.
 * @return array
 */
function urgencias_core_sin_pingback( $cabeceras ) {
	unset( $cabeceras['X-Pingback'] );
	return $cabeceras;
}
add_filter( 'wp_headers', 'urgencias_core_sin_pingback' );

/**
 * Evita que se puedan listar los usuarios (para adivinar el nombre de
 * acceso): /?author=1 lleva al inicio a quien no inició sesión.
 */
function urgencias_core_sin_autores() {
	// phpcs:ignore WordPress.Security.NonceVerification.Recommended -- solo se lee para redirigir.
	if ( ! is_admin() && isset( $_GET['author'] ) && ! is_user_logged_in() ) {
		wp_safe_redirect( home_url( '/' ), 301 );
		exit;
	}
}
add_action( 'template_redirect', 'urgencias_core_sin_autores', 1 );

/**
 * Tampoco por la API REST: /wp-json/wp/v2/users solo para quien puede
 * editar contenido (el editor de bloques la usa para el panel de autor).
 *
 * @param array $rutas Rutas registradas.
 * @return array
 */
function urgencias_core_rest_sin_usuarios( $rutas ) {
	if ( current_user_can( 'edit_posts' ) ) {
		return $rutas;
	}
	foreach ( array_keys( $rutas ) as $ruta ) {
		if ( 0 === strpos( $ruta, '/wp/v2/users' ) ) {
			unset( $rutas[ $ruta ] );
		}
	}
	return $rutas;
}
add_filter( 'rest_endpoints', 'urgencias_core_rest_sin_usuarios' );

/**
 * Mismo mensaje si falla el usuario o la contraseña: no revela cuál existe.
 *
 * @return string
 */
function urgencias_core_error_login() {
	if ( (int) get_transient( urgencias_core_login_clave() ) >= URGENCIAS_CORE_LOGIN_MAX ) {
		return esc_html__( 'Demasiados intentos fallidos. Probá de nuevo en 15 minutos.', 'urgencias-core' );
	}
	return esc_html__( 'Usuario o contraseña incorrectos.', 'urgencias-core' );
}
add_filter( 'login_errors', 'urgencias_core_error_login' );

/**
 * Los nombres de autor tampoco aparecen en la URL de los feeds ni en las
 * clases del body de las páginas de autor: el sitio no tiene blog.
 */
add_filter( 'author_rewrite_rules', '__return_empty_array' );

/**
 * Límite de intentos de acceso: 5 errores seguidos desde la misma IP
 * bloquean el login 15 minutos. Frena los ataques de fuerza bruta contra
 * wp-login.php, el más común en WordPress.
 */
const URGENCIAS_CORE_LOGIN_MAX     = 5;
const URGENCIAS_CORE_LOGIN_BLOQUEO = 15 * MINUTE_IN_SECONDS;

/**
 * Clave del contador de errores para la IP actual.
 *
 * @return string
 */
function urgencias_core_login_clave() {
	$ip = isset( $_SERVER['REMOTE_ADDR'] ) ? sanitize_text_field( wp_unslash( $_SERVER['REMOTE_ADDR'] ) ) : '';
	return 'urgencias_login_' . md5( $ip );
}

/**
 * Rechaza el acceso mientras la IP está bloqueada, aunque la contraseña
 * sea correcta.
 *
 * @param WP_User|WP_Error|null $usuario Resultado de la autenticación.
 * @return WP_User|WP_Error|null
 */
function urgencias_core_login_bloqueado( $usuario ) {
	if ( (int) get_transient( urgencias_core_login_clave() ) >= URGENCIAS_CORE_LOGIN_MAX ) {
		return new WP_Error(
			'urgencias_bloqueado',
			esc_html__( 'Demasiados intentos fallidos. Probá de nuevo en 15 minutos.', 'urgencias-core' )
		);
	}
	return $usuario;
}
add_filter( 'authenticate', 'urgencias_core_login_bloqueado', 99 );

/**
 * Suma un error al contador de la IP.
 */
function urgencias_core_login_fallido() {
	$clave = urgencias_core_login_clave();
	set_transient( $clave, (int) get_transient( $clave ) + 1, URGENCIAS_CORE_LOGIN_BLOQUEO );
}
add_action( 'wp_login_failed', 'urgencias_core_login_fallido' );

/**
 * Un acceso correcto pone el contador en cero.
 */
function urgencias_core_login_correcto() {
	delete_transient( urgencias_core_login_clave() );
}
add_action( 'wp_login', 'urgencias_core_login_correcto' );

/**
 * Sin comentarios: el sitio no los muestra, pero WordPress los aceptaba por
 * wp-comments-post.php y solo llegaba spam.
 */
add_filter( 'comments_open', '__return_false', 20 );
add_filter( 'pings_open', '__return_false', 20 );
add_filter( 'comments_array', '__return_empty_array', 20 );
