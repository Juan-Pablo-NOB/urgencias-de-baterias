<?php
/**
 * Title: Pie
 * Slug: urgencias/footer
 * Categories: footer
 * Block Types: core/template-part/footer
 * Inserter: no
 * Description: Marca, servicios, localidades, contacto y legales.
 *
 * @package Urgencias
 */

defined( 'ABSPATH' ) || exit;

$urgencias_localidades = array(
	'alvear'                  => 'Alvear',
	'capitan-bermudez'        => 'Capitán Bermúdez',
	'funes'                   => 'Funes',
	'granadero-baigorria'     => 'Granadero Baigorria',
	'ibarlucea'               => 'Ibarlucea',
	'pueblo-esther'           => 'Pueblo Esther',
	'roldan'                  => 'Roldán',
	'villa-gobernador-galvez' => 'Villa Gobernador Gálvez',
);
?>
<!-- wp:group {"align":"full","className":"site-footer__wrap","style":{"spacing":{"padding":{"top":"72px","bottom":"var:preset|spacing|60"}}},"textColor":"muted","fontSize":"small","layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull site-footer__wrap has-muted-color has-text-color has-small-font-size" style="padding-top:72px;padding-bottom:var(--wp--preset--spacing--60)">
	<!-- wp:columns {"align":"wide","style":{"spacing":{"blockGap":{"left":"36px","top":"36px"}}}} -->
	<div class="wp-block-columns alignwide">
		<!-- wp:column {"width":"30%"} -->
		<div class="wp-block-column" style="flex-basis:30%">
			<!-- wp:image {"width":"72px","height":"72px","sizeSlug":"full","linkDestination":"none"} -->
			<figure class="wp-block-image size-full is-resized"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/logo.png' ) ); ?>" alt="<?php esc_attr_e( 'Urgencias de Baterías', 'urgencias' ); ?>" style="width:72px;height:72px" loading="lazy"/></figure>
			<!-- /wp:image -->

			<!-- wp:paragraph -->
			<p><strong class="has-contrast-color"><?php esc_html_e( 'Urgencias de Baterías', 'urgencias' ); ?></strong><br><?php esc_html_e( 'Baterías a domicilio en Rosario y alrededores.', 'urgencias' ); ?></p>
			<!-- /wp:paragraph -->
		</div>
		<!-- /wp:column -->

		<!-- wp:column -->
		<div class="wp-block-column">
			<!-- wp:heading {"level":2,"style":{"typography":{"fontSize":"1rem"}},"textColor":"white"} -->
			<h2 class="wp-block-heading has-white-color has-text-color" style="font-size:1rem"><?php esc_html_e( 'Servicios', 'urgencias' ); ?></h2>
			<!-- /wp:heading -->

			<!-- wp:list -->
			<ul class="wp-block-list">
				<!-- wp:list-item --><li><a href="/cambio-de-bateria-a-domicilio/"><?php esc_html_e( 'Cambio de batería', 'urgencias' ); ?></a></li><!-- /wp:list-item -->
				<!-- wp:list-item --><li><a href="/auxilio-de-bateria-rosario/"><?php esc_html_e( 'Auxilio de batería', 'urgencias' ); ?></a></li><!-- /wp:list-item -->
				<!-- wp:list-item --><li><a href="/contacto/"><?php esc_html_e( 'Contacto', 'urgencias' ); ?></a></li><!-- /wp:list-item -->
			</ul>
			<!-- /wp:list -->
		</div>
		<!-- /wp:column -->

		<!-- wp:column -->
		<div class="wp-block-column">
			<!-- wp:heading {"level":2,"style":{"typography":{"fontSize":"1rem"}},"textColor":"white"} -->
			<h2 class="wp-block-heading has-white-color has-text-color" style="font-size:1rem"><?php esc_html_e( 'Localidades', 'urgencias' ); ?></h2>
			<!-- /wp:heading -->

			<!-- wp:list -->
			<ul class="wp-block-list">
				<?php foreach ( $urgencias_localidades as $urgencias_slug => $urgencias_nombre ) : ?>
				<!-- wp:list-item --><li><a href="<?php echo esc_url( '/baterias-a-domicilio-' . $urgencias_slug . '/' ); ?>"><?php echo esc_html( $urgencias_nombre ); ?></a></li><!-- /wp:list-item -->
				<?php endforeach; ?>
			</ul>
			<!-- /wp:list -->
		</div>
		<!-- /wp:column -->

		<!-- wp:column {"width":"30%"} -->
		<div class="wp-block-column" style="flex-basis:30%">
			<!-- wp:heading {"level":2,"style":{"typography":{"fontSize":"1rem"}},"textColor":"white"} -->
			<h2 class="wp-block-heading has-white-color has-text-color" style="font-size:1rem"><?php esc_html_e( 'Contacto', 'urgencias' ); ?></h2>
			<!-- /wp:heading -->

			<!-- wp:list -->
			<ul class="wp-block-list">
				<!-- wp:list-item {"className":"has-icon-whatsapp"} --><li class="has-icon-whatsapp"><a href="<?php echo esc_url( urgencias_whatsapp_url() ); ?>" target="_blank" rel="noopener"><?php echo esc_html( urgencias_contacto( 'telefono_visible' ) ); ?></a></li><!-- /wp:list-item -->
				<!-- wp:list-item {"className":"has-icon-mail"} --><li class="has-icon-mail"><a href="<?php echo esc_url( 'mailto:' . urgencias_contacto( 'email' ) ); ?>"><?php echo esc_html( urgencias_contacto( 'email' ) ); ?></a></li><!-- /wp:list-item -->
				<!-- wp:list-item {"className":"has-icon-pin"} --><li class="has-icon-pin"><a href="<?php echo esc_url( urgencias_contacto( 'resenas' ) ); ?>" rel="noopener"><?php echo esc_html( urgencias_contacto( 'direccion' ) ); ?></a></li><!-- /wp:list-item -->
				<!-- wp:list-item {"className":"has-icon-clock"} --><li class="has-icon-clock"><?php echo esc_html( urgencias_contacto( 'horario' ) ); ?></li><!-- /wp:list-item -->
				<!-- wp:list-item {"className":"has-icon-instagram"} --><li class="has-icon-instagram"><a href="<?php echo esc_url( urgencias_contacto( 'instagram' ) ); ?>" rel="noopener">@urgenciasde.baterias</a></li><!-- /wp:list-item -->
			</ul>
			<!-- /wp:list -->
		</div>
		<!-- /wp:column -->
	</div>
	<!-- /wp:columns -->

	<!-- wp:group {"align":"wide","className":"site-footer__bottom","style":{"spacing":{"margin":{"top":"48px"},"padding":{"top":"22px"}}},"layout":{"type":"flex","flexWrap":"wrap","justifyContent":"space-between"}} -->
	<div class="wp-block-group alignwide site-footer__bottom" style="margin-top:48px;padding-top:22px">
		<!-- wp:paragraph -->
		<p>© <?php echo esc_html( gmdate( 'Y' ) ); ?> <?php esc_html_e( 'Urgencias de Baterías', 'urgencias' ); ?></p>
		<!-- /wp:paragraph -->

		<!-- wp:list {"className":"footer-legal"} -->
		<ul class="wp-block-list footer-legal">
			<!-- wp:list-item --><li><a href="/politica-de-privacidad/"><?php esc_html_e( 'Política de privacidad', 'urgencias' ); ?></a></li><!-- /wp:list-item -->
			<!-- wp:list-item --><li><a href="/politica-de-cookies/"><?php esc_html_e( 'Política de cookies', 'urgencias' ); ?></a></li><!-- /wp:list-item -->
			<!-- wp:list-item --><li><a href="/terminos-y-condiciones/"><?php esc_html_e( 'Términos y condiciones', 'urgencias' ); ?></a></li><!-- /wp:list-item -->
			<!-- wp:list-item --><li><a href="/politica-de-cookies/" data-urgencias-cookies><?php esc_html_e( 'Preferencias de cookies', 'urgencias' ); ?></a></li><!-- /wp:list-item -->
		</ul>
		<!-- /wp:list -->

		<!-- wp:paragraph -->
		<p><?php esc_html_e( 'Sitio desarrollado por', 'urgencias' ); ?> <a href="https://tuprofesiononline.com" rel="noopener">Tu Profesión Online</a></p>
		<!-- /wp:paragraph -->
	</div>
	<!-- /wp:group -->
</div>
<!-- /wp:group -->
