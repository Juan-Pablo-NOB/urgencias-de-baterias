<?php
/**
 * Title: Encabezado
 * Slug: urgencias/header
 * Categories: header
 * Block Types: core/template-part/header
 * Inserter: no
 * Description: Logo, menú principal con submenú de localidades y botón de WhatsApp.
 *
 * @package Urgencias
 */

defined( 'ABSPATH' ) || exit;
?>
<!-- wp:group {"layout":{"type":"constrained"}} -->
<div class="wp-block-group">
<!-- wp:group {"align":"wide","className":"site-header__in","layout":{"type":"flex","flexWrap":"nowrap","justifyContent":"space-between"},"style":{"spacing":{"blockGap":"20px"}}} -->
<div class="wp-block-group alignwide site-header__in">
	<!-- wp:group {"className":"brand","layout":{"type":"flex","flexWrap":"nowrap"},"style":{"spacing":{"blockGap":"12px"}}} -->
	<div class="wp-block-group brand">
		<!-- wp:image {"width":"52px","height":"52px","sizeSlug":"full","linkDestination":"custom","className":"brand__logo"} -->
		<figure class="wp-block-image size-full is-resized brand__logo"><a href="<?php echo esc_url( home_url( '/' ) ); ?>"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/logo-104.webp' ) ); ?>" srcset="<?php echo esc_url( get_theme_file_uri( 'assets/images/logo-88.webp' ) ); ?> 88w, <?php echo esc_url( get_theme_file_uri( 'assets/images/logo-104.webp' ) ); ?> 104w" sizes="(max-width: 979px) 44px, 52px" alt="<?php esc_attr_e( 'Urgencias de Baterías, inicio', 'urgencias' ); ?>" style="width:52px;height:52px"/></a></figure>
		<!-- /wp:image -->

		<!-- wp:paragraph {"className":"brand__name"} -->
		<p class="brand__name"><a href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php esc_html_e( 'Urgencias de Baterías', 'urgencias' ); ?><small><?php esc_html_e( 'Rosario y alrededores', 'urgencias' ); ?></small></a></p>
		<!-- /wp:paragraph -->
	</div>
	<!-- /wp:group -->

	<!-- wp:navigation {"overlayMenu":"mobile","openSubmenusOnClick":true,"overlayBackgroundColor":"base","overlayTextColor":"contrast","ariaLabel":"Principal","style":{"spacing":{"blockGap":"4px"}}} -->
		<!-- wp:navigation-link {"label":"Inicio","url":"/","kind":"custom","isTopLevelLink":true} /-->
		<!-- wp:navigation-link {"label":"Cambio de batería","url":"/cambio-de-bateria-a-domicilio/","kind":"custom","isTopLevelLink":true} /-->
		<!-- wp:navigation-link {"label":"Auxilio de batería","url":"/auxilio-de-bateria-rosario/","kind":"custom","isTopLevelLink":true} /-->
		<!-- wp:navigation-submenu {"label":"Localidades","kind":"custom","isTopLevelItem":true} -->
			<!-- wp:navigation-link {"label":"Alvear","url":"/baterias-a-domicilio-alvear/","kind":"custom"} /-->
			<!-- wp:navigation-link {"label":"Capitán Bermúdez","url":"/baterias-a-domicilio-capitan-bermudez/","kind":"custom"} /-->
			<!-- wp:navigation-link {"label":"Funes","url":"/baterias-a-domicilio-funes/","kind":"custom"} /-->
			<!-- wp:navigation-link {"label":"Granadero Baigorria","url":"/baterias-a-domicilio-granadero-baigorria/","kind":"custom"} /-->
			<!-- wp:navigation-link {"label":"Ibarlucea","url":"/baterias-a-domicilio-ibarlucea/","kind":"custom"} /-->
			<!-- wp:navigation-link {"label":"Pueblo Esther","url":"/baterias-a-domicilio-pueblo-esther/","kind":"custom"} /-->
			<!-- wp:navigation-link {"label":"Roldán","url":"/baterias-a-domicilio-roldan/","kind":"custom"} /-->
			<!-- wp:navigation-link {"label":"Villa Gobernador Gálvez","url":"/baterias-a-domicilio-villa-gobernador-galvez/","kind":"custom"} /-->
		<!-- /wp:navigation-submenu -->
		<!-- wp:navigation-link {"label":"Contacto","url":"/contacto/","kind":"custom","isTopLevelLink":true} /-->
	<!-- /wp:navigation -->

	<!-- wp:buttons -->
	<div class="wp-block-buttons">
		<!-- wp:button {"className":"has-icon-whatsapp is-size-sm"} -->
		<div class="wp-block-button has-icon-whatsapp is-size-sm"><a class="wp-block-button__link wp-element-button" href="<?php echo esc_url( urgencias_whatsapp_url() ); ?>" target="_blank" rel="noopener"><?php esc_html_e( 'WhatsApp', 'urgencias' ); ?></a></div>
		<!-- /wp:button -->
	</div>
	<!-- /wp:buttons -->
</div>
<!-- /wp:group -->
</div>
<!-- /wp:group -->
