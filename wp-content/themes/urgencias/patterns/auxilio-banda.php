<?php
/**
 * Title: Banda de auxilio
 * Slug: urgencias/auxilio-banda
 * Categories: urgencias, call-to-action
 * Description: Banda oscura con el resumen del auxilio de batería y su foto.
 *
 * @package Urgencias
 */

defined( 'ABSPATH' ) || exit;
?>
<!-- wp:group {"tagName":"section","align":"full","className":"is-style-night","style":{"spacing":{"padding":{"top":"var:preset|spacing|80","bottom":"var:preset|spacing|80"}}},"layout":{"type":"constrained"}} -->
<section class="wp-block-group alignfull is-style-night" style="padding-top:var(--wp--preset--spacing--80);padding-bottom:var(--wp--preset--spacing--80)">
	<!-- wp:columns {"verticalAlignment":"center","align":"wide","style":{"spacing":{"blockGap":{"left":"clamp(28px, 5vw, 72px)"}}}} -->
	<div class="wp-block-columns alignwide are-vertically-aligned-center">
		<!-- wp:column {"verticalAlignment":"center","className":"reveal"} -->
		<div class="wp-block-column is-vertically-aligned-center reveal">
			<!-- wp:paragraph {"className":"eyebrow"} -->
			<p class="eyebrow">Asistencia para el arranque</p>
			<!-- /wp:paragraph -->

			<!-- wp:heading -->
			<h2 class="wp-block-heading">Auxilio de batería en Rosario y alrededores cuando el auto no arranca</h2>
			<!-- /wp:heading -->

			<!-- wp:paragraph {"className":"lead"} -->
			<p class="lead">No siempre hace falta una batería nueva. A veces quedó descargada por una luz encendida o porque el vehículo estuvo parado varios días. Con nuestra asistencia eléctrica para el arranque lo revisamos en el lugar: si la batería está en condiciones, te ayudamos a arrancar; si está agotada, la reemplazamos ahí mismo. Consultanos el costo por WhatsApp.</p>
			<!-- /wp:paragraph -->

			<!-- wp:paragraph -->
			<p>Te contamos cómo funciona en la página de <a href="/auxilio-de-bateria-rosario/">auxilio de batería en Rosario y alrededores</a>, y todo lo que incluye cada trabajo en nuestros <a href="/cambio-de-bateria-a-domicilio/">servicios de cambio de batería a domicilio</a>.</p>
			<!-- /wp:paragraph -->

			<!-- wp:buttons {"style":{"spacing":{"margin":{"top":"26px"}}}} -->
			<div class="wp-block-buttons" style="margin-top:26px">
				<!-- wp:button {"className":"has-icon-whatsapp"} -->
				<div class="wp-block-button has-icon-whatsapp"><a class="wp-block-button__link wp-element-button" href="<?php echo esc_url( urgencias_whatsapp_url( 'Hola, necesito auxilio de batería. Mi auto es ... y estoy en ...' ) ); ?>" target="_blank" rel="noopener">Pedí auxilio por WhatsApp</a></div>
				<!-- /wp:button -->

				<!-- wp:button {"className":"is-style-ghost"} -->
				<div class="wp-block-button is-style-ghost"><a class="wp-block-button__link wp-element-button" href="/auxilio-de-bateria-rosario/">Cómo funciona →</a></div>
				<!-- /wp:button -->
			</div>
			<!-- /wp:buttons -->
		</div>
		<!-- /wp:column -->

		<!-- wp:column {"verticalAlignment":"center","className":"reveal reveal-d1"} -->
		<div class="wp-block-column is-vertically-aligned-center reveal reveal-d1">
			<!-- wp:image {"aspectRatio":"4/5","scale":"cover","sizeSlug":"full","linkDestination":"none","className":"media"} -->
			<figure class="wp-block-image size-full media"><img src="<?php echo esc_url( urgencias_img( 'auxilio-de-bateria-rosario.webp' ) ); ?>" alt="Auxilio de batería en Rosario y alrededores con pinzas de arranque" width="912" height="513" loading="lazy" style="aspect-ratio:4/5;object-fit:cover;object-position:52% 50%"/></figure>
			<!-- /wp:image -->
		</div>
		<!-- /wp:column -->
	</div>
	<!-- /wp:columns -->
</section>
<!-- /wp:group -->
