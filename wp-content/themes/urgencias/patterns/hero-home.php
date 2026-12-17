<?php
/**
 * Title: Hero de la Home
 * Slug: urgencias/hero-home
 * Categories: urgencias, banner
 * Description: H1 con la palabra clave principal, estado de atención, CTAs y foto con tarjetas flotantes.
 *
 * @package Urgencias
 */

defined( 'ABSPATH' ) || exit;
?>
<!-- wp:group {"tagName":"section","align":"full","className":"hero hero-line","layout":{"type":"constrained"}} -->
<section class="wp-block-group alignfull hero hero-line">
	<!-- wp:columns {"verticalAlignment":"center","align":"wide","style":{"spacing":{"blockGap":{"left":"clamp(32px, 5vw, 72px)"}}}} -->
	<div class="wp-block-columns alignwide are-vertically-aligned-center">
		<!-- wp:column {"verticalAlignment":"center","width":"55%"} -->
		<div class="wp-block-column is-vertically-aligned-center" style="flex-basis:55%">
			<!-- wp:paragraph {"className":"status reveal","metadata":{"name":"Estado de atención"}} -->
			<p class="status reveal">Servicio a domicilio · todos los días de 8 a 23 h</p>
			<!-- /wp:paragraph -->

			<!-- wp:heading {"level":1,"className":"reveal reveal-d1"} -->
			<h1 class="wp-block-heading reveal reveal-d1">Baterías a domicilio <span class="accent">en Rosario y alrededores</span></h1>
			<!-- /wp:heading -->

			<!-- wp:paragraph {"className":"lead reveal reveal-d2"} -->
			<p class="lead reveal reveal-d2">¿El auto no arranca? En Urgencias de Baterías te llevamos la batería nueva y la colocamos a donde estés: en tu casa, en el trabajo o en la calle. Hacemos baterías a domicilio en Rosario y alrededores, con garantía escrita y todos los medios de pago.</p>
			<!-- /wp:paragraph -->

			<!-- wp:paragraph {"className":"brandline has-icon-bolt reveal reveal-d2"} -->
			<p class="brandline has-icon-bolt reveal reveal-d2">Representantes <strong>MOURA</strong> y otras marcas líderes</p>
			<!-- /wp:paragraph -->

			<!-- wp:buttons {"className":"reveal reveal-d3"} -->
			<div class="wp-block-buttons reveal reveal-d3">
				<!-- wp:button {"className":"is-style-pulse has-icon-whatsapp"} -->
				<div class="wp-block-button is-style-pulse has-icon-whatsapp"><a class="wp-block-button__link wp-element-button" href="<?php echo esc_url( urgencias_whatsapp_url() ); ?>" target="_blank" rel="noopener">Escribinos por WhatsApp</a></div>
				<!-- /wp:button -->

				<!-- wp:button {"className":"is-style-ghost has-icon-phone"} -->
				<div class="wp-block-button is-style-ghost has-icon-phone"><a class="wp-block-button__link wp-element-button" href="<?php echo esc_url( urgencias_tel_url() ); ?>">Llamar al 341 311-3112</a></div>
				<!-- /wp:button -->
			</div>
			<!-- /wp:buttons -->

			<!-- wp:paragraph {"className":"hero__note"} -->
			<p class="hero__note">Atendemos todos los días de 8 a 23 h, feriados incluidos.</p>
			<!-- /wp:paragraph -->

			<!-- wp:list {"className":"trust reveal reveal-d3"} -->
			<ul class="wp-block-list trust reveal reveal-d3">
				<!-- wp:list-item {"className":"has-icon-calendar is-hot"} --><li class="has-icon-calendar is-hot">Fines de semana y feriados</li><!-- /wp:list-item -->
				<!-- wp:list-item {"className":"has-icon-clock"} --><li class="has-icon-clock">De 8 a 23 h</li><!-- /wp:list-item -->
				<!-- wp:list-item {"className":"has-icon-pin"} --><li class="has-icon-pin">A domicilio</li><!-- /wp:list-item -->
				<!-- wp:list-item {"className":"has-icon-shield"} --><li class="has-icon-shield">Garantía escrita</li><!-- /wp:list-item -->
			</ul>
			<!-- /wp:list -->
		</div>
		<!-- /wp:column -->

		<!-- wp:column {"verticalAlignment":"center","className":"hero__media reveal reveal-d1"} -->
		<div class="wp-block-column is-vertically-aligned-center hero__media reveal reveal-d1">
			<!-- wp:image {"aspectRatio":"4/5","scale":"cover","sizeSlug":"full","linkDestination":"none","className":"hero__img is-lcp"} -->
			<figure class="wp-block-image size-full hero__img is-lcp"><img src="<?php echo esc_url( urgencias_img( 'baterias-a-domicilio-rosario.webp' ) ); ?>" alt="Baterías a domicilio en Rosario y alrededores: pinzas de arranque sobre una batería Moura" width="579" height="868" style="aspect-ratio:4/5;object-fit:cover"/></figure>
			<!-- /wp:image -->

			<!-- wp:paragraph {"className":"charge"} -->
			<p class="charge" aria-hidden="true"><span><strong>Batería nueva</strong><span>colocada a donde estés</span></span></p>
			<!-- /wp:paragraph -->

			<!-- wp:paragraph {"className":"badge-float"} -->
			<p class="badge-float"><strong>18 meses</strong><span>de garantía escrita en baterías Moura</span></p>
			<!-- /wp:paragraph -->
		</div>
		<!-- /wp:column -->
	</div>
	<!-- /wp:columns -->
</section>
<!-- /wp:group -->
