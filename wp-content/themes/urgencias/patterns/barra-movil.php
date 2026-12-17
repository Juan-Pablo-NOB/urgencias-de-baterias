<?php
/**
 * Title: CTAs fijos (barra móvil y WhatsApp flotante)
 * Slug: urgencias/barra-movil
 * Inserter: no
 * Description: En móvil, barra inferior con WhatsApp y Llamar. En escritorio, botón flotante de WhatsApp.
 *
 * @package Urgencias
 */

defined( 'ABSPATH' ) || exit;
?>
<!-- wp:html -->
<a class="cta-flotante" href="<?php echo esc_url( urgencias_whatsapp_url() ); ?>" target="_blank" rel="noopener" aria-label="<?php esc_attr_e( 'Escribinos por WhatsApp', 'urgencias' ); ?>"></a>
<!-- /wp:html -->

<!-- wp:buttons {"className":"barra-movil"} -->
<div class="wp-block-buttons barra-movil">
	<!-- wp:button {"className":"has-icon-whatsapp"} -->
	<div class="wp-block-button has-icon-whatsapp"><a class="wp-block-button__link wp-element-button" href="<?php echo esc_url( urgencias_whatsapp_url() ); ?>" target="_blank" rel="noopener"><?php esc_html_e( 'WhatsApp', 'urgencias' ); ?></a></div>
	<!-- /wp:button -->

	<!-- wp:button {"className":"is-style-ghost has-icon-phone"} -->
	<div class="wp-block-button is-style-ghost has-icon-phone"><a class="wp-block-button__link wp-element-button" href="<?php echo esc_url( urgencias_tel_url() ); ?>"><?php esc_html_e( 'Llamar', 'urgencias' ); ?></a></div>
	<!-- /wp:button -->
</div>
<!-- /wp:buttons -->
