<?php
/**
 * Title: Reseñas de Google
 * Slug: urgencias/resenas
 * Categories: urgencias, testimonials
 * Description: Cuatro reseñas reales de Google en bloques Cita y enlace a la ficha.
 *
 * @package Urgencias
 */

defined( 'ABSPATH' ) || exit;

// Texto literal de reseñas públicas de Google. No inventar ni editar.
$urgencias_resenas = array(
	array( 'Elina V.', 'Nos quedamos sin batería a las 4:30 de la mañana. Leo a la media hora estaba en casa. Amable, arregló todo.' ),
	array( 'A. Gómez', 'Me resolvieron el problema de urgencia en menos de media hora. Buenos precios. Muy buen asesoramiento.' ),
	array( 'Tomás F.', 'Estaba pescando en Pueblo Esther y en una hora me resolvieron el problema. Súper recomendado.' ),
	array( 'Laurea G.', 'Llamé y a los 15 minutos tuve una respuesta. Muy atento el chico.' ),
);
?>
<!-- wp:group {"tagName":"section","align":"full","backgroundColor":"surface","style":{"spacing":{"padding":{"top":"var:preset|spacing|80","bottom":"var:preset|spacing|80"}}},"layout":{"type":"constrained"}} -->
<section class="wp-block-group alignfull has-surface-background-color has-background" style="padding-top:var(--wp--preset--spacing--80);padding-bottom:var(--wp--preset--spacing--80)">
	<!-- wp:group {"align":"wide","layout":{"type":"default"}} -->
	<div class="wp-block-group alignwide">
		<!-- wp:group {"className":"section-head reveal","layout":{"type":"default"}} -->
		<div class="wp-block-group section-head reveal">
			<!-- wp:paragraph {"className":"eyebrow"} -->
			<p class="eyebrow">Reseñas en Google</p>
			<!-- /wp:paragraph -->

			<!-- wp:heading -->
			<h2 class="wp-block-heading">Lo que dicen nuestros clientes</h2>
			<!-- /wp:heading -->
		</div>
		<!-- /wp:group -->

		<!-- wp:group {"layout":{"type":"grid","minimumColumnWidth":"12.5rem","columnCount":4},"style":{"spacing":{"blockGap":"var:preset|spacing|60"}}} -->
		<div class="wp-block-group">
			<?php foreach ( $urgencias_resenas as $urgencias_i => $urgencias_resena ) : ?>
			<!-- wp:group {"className":"card review reveal reveal-d<?php echo (int) $urgencias_i; ?>","layout":{"type":"default"}} -->
			<div class="wp-block-group card review reveal reveal-d<?php echo (int) $urgencias_i; ?>">
				<!-- wp:quote -->
				<blockquote class="wp-block-quote">
					<!-- wp:paragraph --><p>«<?php echo esc_html( $urgencias_resena[1] ); ?>»</p><!-- /wp:paragraph -->
				</blockquote>
				<!-- /wp:quote -->

				<!-- wp:group {"tagName":"footer","className":"review__pie","layout":{"type":"default"}} -->
				<footer class="wp-block-group review__pie">
					<!-- wp:paragraph {"className":"avatar"} --><p class="avatar" aria-hidden="true"><?php echo esc_html( mb_substr( $urgencias_resena[0], 0, 1 ) ); ?></p><!-- /wp:paragraph -->

					<!-- wp:paragraph --><p><strong><?php echo esc_html( $urgencias_resena[0] ); ?></strong>Reseña en Google</p><!-- /wp:paragraph -->
				</footer>
				<!-- /wp:group -->
			</div>
			<!-- /wp:group -->
			<?php endforeach; ?>
		</div>
		<!-- /wp:group -->

		<!-- wp:paragraph {"className":"reveal","style":{"spacing":{"margin":{"top":"28px"}}}} -->
		<p class="reveal" style="margin-top:28px"><a href="<?php echo esc_url( urgencias_contacto( 'resenas' ) ); ?>" rel="noopener">Ver todas las reseñas en Google →</a></p>
		<!-- /wp:paragraph -->
	</div>
	<!-- /wp:group -->
</section>
<!-- /wp:group -->
