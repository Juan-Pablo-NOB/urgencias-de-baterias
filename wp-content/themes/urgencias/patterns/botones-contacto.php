<?php
/**
 * Title: Botones de contacto
 * Slug: urgencias/botones-contacto
 * Categories: urgencias, call-to-action
 * Description: WhatsApp (principal) y Llamar (contorno).
 *
 * @package Urgencias
 */

defined( 'ABSPATH' ) || exit;
?>
<!-- wp:buttons -->
<div class="wp-block-buttons">
	<!-- wp:button {"className":"is-style-pulse has-icon-whatsapp"} -->
	<div class="wp-block-button is-style-pulse has-icon-whatsapp"><a class="wp-block-button__link wp-element-button" href="<?php echo esc_url( urgencias_whatsapp_url() ); ?>" target="_blank" rel="noopener">Escribinos por WhatsApp</a></div>
	<!-- /wp:button -->

	<!-- wp:button {"className":"is-style-ghost has-icon-phone"} -->
	<div class="wp-block-button is-style-ghost has-icon-phone"><a class="wp-block-button__link wp-element-button" href="<?php echo esc_url( urgencias_tel_url() ); ?>">Llamar al 341 311-3112</a></div>
	<!-- /wp:button -->
</div>
<!-- /wp:buttons -->
