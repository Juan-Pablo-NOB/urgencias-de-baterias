<?php
/**
 * Title: CTA final
 * Slug: urgencias/cta-final
 * Categories: urgencias, call-to-action
 * Description: Cierre de página con WhatsApp y llamada.
 *
 * @package Urgencias
 */

defined( 'ABSPATH' ) || exit;
?>
<!-- wp:group {"tagName":"section","align":"full","className":"is-style-night cta-final","style":{"spacing":{"padding":{"top":"var:preset|spacing|80","bottom":"var:preset|spacing|80"}}},"layout":{"type":"constrained"}} -->
<section class="wp-block-group alignfull is-style-night cta-final" style="padding-top:var(--wp--preset--spacing--80);padding-bottom:var(--wp--preset--spacing--80)">
	<!-- wp:heading {"textAlign":"center","className":"reveal"} -->
	<h2 class="wp-block-heading has-text-align-center reveal">¿Necesitás una batería ahora?</h2>
	<!-- /wp:heading -->

	<!-- wp:paragraph {"align":"center","className":"lead reveal reveal-d1"} -->
	<p class="has-text-align-center lead reveal reveal-d1">Mandanos un WhatsApp con el modelo de tu auto y tu ubicación. Te respondemos enseguida y salimos para allá.</p>
	<!-- /wp:paragraph -->

	<!-- wp:buttons {"className":"reveal reveal-d2","layout":{"type":"flex","justifyContent":"center"},"style":{"spacing":{"margin":{"top":"30px"}}}} -->
	<div class="wp-block-buttons reveal reveal-d2" style="margin-top:30px">
		<!-- wp:button {"className":"is-style-pulse has-icon-whatsapp"} -->
		<div class="wp-block-button is-style-pulse has-icon-whatsapp"><a class="wp-block-button__link wp-element-button" href="<?php echo esc_url( urgencias_whatsapp_url() ); ?>" target="_blank" rel="noopener">Escribinos por WhatsApp</a></div>
		<!-- /wp:button -->

		<!-- wp:button {"className":"is-style-ghost has-icon-phone"} -->
		<div class="wp-block-button is-style-ghost has-icon-phone"><a class="wp-block-button__link wp-element-button" href="<?php echo esc_url( urgencias_tel_url() ); ?>">Llamar al 341 311-3112</a></div>
		<!-- /wp:button -->
	</div>
	<!-- /wp:buttons -->
</section>
<!-- /wp:group -->
