<?php
/**
 * Scripts de medición del cliente (GTM, que lleva GA4 y Ads) con Consent Mode v2 (D-009).
 *
 * Los IDs son los que entregó el cliente; si confirma otros, se cambian acá.
 * Solo se cargan en producción: en local y en staging no ensucian las
 * estadísticas.
 *
 * @package UrgenciasCore
 */

defined( 'ABSPATH' ) || exit;

const URGENCIAS_CORE_GTM = 'GTM-MWG8GP4R';

/**
 * Si corresponde cargar los scripts de medición.
 *
 * @return bool
 */
function urgencias_core_medir() {
	/**
	 * Permite forzar la medición (true) o apagarla (false).
	 *
	 * @param bool $medir Por defecto, solo en producción.
	 */
	return (bool) apply_filters( 'urgencias_core_medir', 'production' === wp_get_environment_type() );
}

/**
 * Consentimiento por defecto «denegado» y, después, los scripts de Leo tal cual.
 * El consentimiento va primero: así GA4 y GTM arrancan sin cookies hasta que
 * la persona acepta en el banner.
 */
function urgencias_core_head_medicion() {
	if ( ! urgencias_core_medir() ) {
		return;
	}

	$consent = <<<'JS'
window.dataLayer = window.dataLayer || [];
function gtag(){dataLayer.push(arguments);}
gtag('consent', 'default', {ad_storage: 'denied', ad_user_data: 'denied', ad_personalization: 'denied', analytics_storage: 'denied', wait_for_update: 500});
if (document.cookie.indexOf('urgencias_cookies=si') !== -1) {
	gtag('consent', 'update', {ad_storage: 'granted', ad_user_data: 'granted', ad_personalization: 'granted', analytics_storage: 'granted'});
}
JS;
	wp_print_inline_script_tag( $consent );

	// Google Tag Manager, como lo entregó el cliente. Adentro van GA4
	// (G-9F0FPDSXQN) y Google Ads. El gtag.js directo de G-ZFBBB3CQZB se sacó
	// en D-033: esa propiedad ya no existe y respondía 404.
	wp_print_inline_script_tag(
		"(function(w,d,s,l,i){w[l]=w[l]||[];w[l].push({'gtm.start':\nnew Date().getTime(),event:'gtm.js'});var f=d.getElementsByTagName(s)[0],\nj=d.createElement(s),dl=l!='dataLayer'?'&l='+l:'';j.async=true;j.src=\n'https://www.googletagmanager.com/gtm.js?id='+i+dl;f.parentNode.insertBefore(j,f);\n})(window,document,'script','dataLayer','" . esc_js( URGENCIAS_CORE_GTM ) . "');"
	);
}
add_action( 'wp_head', 'urgencias_core_head_medicion', 1 );

/**
 * GTM sin JavaScript, justo después de abrir <body>.
 */
function urgencias_core_body_medicion() {
	if ( ! urgencias_core_medir() ) {
		return;
	}

	printf(
		'<noscript><iframe src="%s" height="0" width="0" style="display:none;visibility:hidden"></iframe></noscript>' . "\n",
		esc_url( 'https://www.googletagmanager.com/ns.html?id=' . URGENCIAS_CORE_GTM )
	);
}
add_action( 'wp_body_open', 'urgencias_core_body_medicion' );

/**
 * Verificación de Search Console que hoy está en el sitio (se conserva para
 * no perder la propiedad al migrar).
 */
function urgencias_core_verificacion_google() {
	echo '<meta name="google-site-verification" content="9OjDGP-gnfVsatvfLEfTZjWdrynzlI03qJ9faKZddsc">' . "\n";
}
add_action( 'wp_head', 'urgencias_core_verificacion_google', 2 );
