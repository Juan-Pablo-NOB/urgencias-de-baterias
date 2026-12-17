<?php
/**
 * Title: Quiénes somos
 * Slug: urgencias/quienes-somos
 * Categories: urgencias, about
 * Description: Foto del técnico, años de experiencia y trato directo.
 *
 * @package Urgencias
 */

defined( 'ABSPATH' ) || exit;
?>
<!-- wp:group {"tagName":"section","align":"full","style":{"spacing":{"padding":{"top":"var:preset|spacing|80","bottom":"var:preset|spacing|80"}}},"layout":{"type":"constrained"}} -->
<section class="wp-block-group alignfull" style="padding-top:var(--wp--preset--spacing--80);padding-bottom:var(--wp--preset--spacing--80)">
	<!-- wp:columns {"verticalAlignment":"center","align":"wide","className":"is-quienes","style":{"spacing":{"blockGap":{"left":"clamp(28px, 5vw, 72px)"}}}} -->
	<div class="wp-block-columns alignwide are-vertically-aligned-center is-quienes">
		<!-- wp:column {"verticalAlignment":"center","className":"reveal"} -->
		<div class="wp-block-column is-vertically-aligned-center reveal">
			<!-- wp:image {"aspectRatio":"16/10","scale":"cover","sizeSlug":"full","linkDestination":"none","className":"media"} -->
			<figure class="wp-block-image size-full media"><img src="<?php echo esc_url( urgencias_img( 'tecnico-urgencias-de-baterias-rosario.webp' ) ); ?>" alt="Leo, técnico de Urgencias de Baterías, junto a la camioneta de servicio a domicilio en Rosario y alrededores" width="1387" height="868" loading="lazy" style="aspect-ratio:16/10;object-fit:cover"/></figure>
			<!-- /wp:image -->
		</div>
		<!-- /wp:column -->

		<!-- wp:column {"verticalAlignment":"center","className":"reveal reveal-d1"} -->
		<div class="wp-block-column is-vertically-aligned-center reveal reveal-d1">
			<!-- wp:paragraph {"className":"eyebrow"} -->
			<p class="eyebrow">Quiénes somos</p>
			<!-- /wp:paragraph -->

			<!-- wp:heading -->
			<h2 class="wp-block-heading">Detrás de Urgencias de Baterías</h2>
			<!-- /wp:heading -->

			<!-- wp:paragraph {"className":"stat"} -->
			<p class="stat"><strong data-count="10"><span>+</span>10</strong><em>años de experiencia en el rubro</em></p>
			<!-- /wp:paragraph -->

			<!-- wp:paragraph {"className":"lead"} -->
			<p class="lead">Detrás de Urgencias de Baterías están técnicos electrotécnicos especializados, con más de 10 años de experiencia en el rubro. Son los mismos que te atienden por WhatsApp y van a donde está tu auto.</p>
			<!-- /wp:paragraph -->

			<!-- wp:paragraph -->
			<p><strong>Trato directo, de principio a fin.</strong></p>
			<!-- /wp:paragraph -->
		</div>
		<!-- /wp:column -->
	</div>
	<!-- /wp:columns -->
</section>
<!-- /wp:group -->
