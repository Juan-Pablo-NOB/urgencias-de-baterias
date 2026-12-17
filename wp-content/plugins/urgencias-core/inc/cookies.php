<?php
/**
 * Banner de cookies propio con Consent Mode v2 (sin plugins de terceros).
 *
 * Aceptar y Rechazar tienen el mismo peso visual. La elección se guarda
 * 6 meses en la cookie «urgencias_cookies» (si / no). Cualquier enlace con
 * [data-urgencias-cookies] vuelve a abrir el banner.
 *
 * @package UrgenciasCore
 */

defined( 'ABSPATH' ) || exit;

/**
 * Encola el JS y el CSS del banner y de los eventos de contacto.
 */
function urgencias_core_assets() {
	wp_enqueue_style( 'urgencias-core', plugins_url( 'assets/urgencias-core.css', URGENCIAS_CORE_DIR . 'urgencias-core.php' ), array(), (string) filemtime( URGENCIAS_CORE_DIR . 'assets/urgencias-core.css' ) );
	wp_style_add_data( 'urgencias-core', 'path', URGENCIAS_CORE_DIR . 'assets/urgencias-core.css' ); // En línea, si el tema lo permite.
	wp_enqueue_script(
		'urgencias-core',
		plugins_url( 'assets/urgencias-core.js', URGENCIAS_CORE_DIR . 'urgencias-core.php' ),
		array(),
		(string) filemtime( URGENCIAS_CORE_DIR . 'assets/urgencias-core.js' ),
		array(
			'strategy'  => 'defer',
			'in_footer' => true,
		)
	);
}
add_action( 'wp_enqueue_scripts', 'urgencias_core_assets' );

/**
 * HTML del banner (oculto hasta que el JS decide mostrarlo).
 */
function urgencias_core_banner_cookies() {
	?>
	<div class="urgencias-cookies" role="dialog" aria-modal="false" aria-labelledby="urgencias-cookies-titulo" aria-describedby="urgencias-cookies-texto" tabindex="-1" hidden>
		<p class="urgencias-cookies__titulo" id="urgencias-cookies-titulo"><?php esc_html_e( 'Usamos cookies', 'urgencias-core' ); ?></p>
		<p id="urgencias-cookies-texto">
			<?php esc_html_e( 'Las usamos para medir las visitas y el resultado de nuestros anuncios. Podés aceptarlas o rechazarlas: el sitio funciona igual.', 'urgencias-core' ); ?>
			<a href="<?php echo esc_url( home_url( '/politica-de-cookies/' ) ); ?>"><?php esc_html_e( 'Política de cookies', 'urgencias-core' ); ?></a>
		</p>
		<div class="urgencias-cookies__botones">
			<button type="button" data-cookies="si"><?php esc_html_e( 'Aceptar', 'urgencias-core' ); ?></button>
			<button type="button" data-cookies="no"><?php esc_html_e( 'Rechazar', 'urgencias-core' ); ?></button>
		</div>
	</div>
	<?php
}
add_action( 'wp_footer', 'urgencias_core_banner_cookies', 5 );
