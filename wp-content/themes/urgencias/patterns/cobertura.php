<?php
/**
 * Title: Cobertura (localidades)
 * Slug: urgencias/cobertura
 * Categories: urgencias, text
 * Description: Zonas que se atienden, con enlaces a cada página de localidad y una cinta en movimiento.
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

// La cinta repite la lista dos veces para que el bucle no tenga corte.
$urgencias_cinta = str_repeat(
	'<span>Rosario</span><span>' . implode( '</span><span>', array_map( 'esc_html', $urgencias_localidades ) ) . '</span>',
	2
);
?>
<!-- wp:group {"tagName":"section","align":"full","style":{"spacing":{"padding":{"top":"var:preset|spacing|80","bottom":"var:preset|spacing|80"}}},"layout":{"type":"constrained"}} -->
<section class="wp-block-group alignfull" style="padding-top:var(--wp--preset--spacing--80);padding-bottom:var(--wp--preset--spacing--80)">
	<!-- wp:columns {"align":"wide","style":{"spacing":{"blockGap":{"left":"clamp(28px, 5vw, 72px)"}}}} -->
	<div class="wp-block-columns alignwide">
		<!-- wp:column {"className":"reveal"} -->
		<div class="wp-block-column reveal">
			<!-- wp:paragraph {"className":"eyebrow"} -->
			<p class="eyebrow">Cobertura</p>
			<!-- /wp:paragraph -->

			<!-- wp:heading -->
			<h2 class="wp-block-heading">Baterías a domicilio en Rosario y alrededores</h2>
			<!-- /wp:heading -->
		</div>
		<!-- /wp:column -->

		<!-- wp:column {"className":"reveal reveal-d1"} -->
		<div class="wp-block-column reveal reveal-d1">
			<!-- wp:paragraph {"className":"lead"} -->
			<p class="lead">Llegamos a todos los barrios de la ciudad y a las localidades cercanas: Alvear, Capitán Bermúdez, Funes, Granadero Baigorria, Ibarlucea, Pueblo Esther, Roldán y Villa Gobernador Gálvez. ¿Estás en otra localidad? Consultanos y te decimos si podemos llegar.</p>
			<!-- /wp:paragraph -->

			<!-- wp:list {"className":"chips"} -->
			<ul class="wp-block-list chips">
				<?php foreach ( $urgencias_localidades as $urgencias_slug => $urgencias_nombre ) : ?>
				<!-- wp:list-item --><li><a href="<?php echo esc_url( '/baterias-a-domicilio-' . $urgencias_slug . '/' ); ?>"><?php echo esc_html( $urgencias_nombre ); ?></a></li><!-- /wp:list-item -->
				<?php endforeach; ?>
			</ul>
			<!-- /wp:list -->
		</div>
		<!-- /wp:column -->
	</div>
	<!-- /wp:columns -->

	<!-- wp:group {"align":"full","className":"marquee","layout":{"type":"default"}} -->
	<div class="wp-block-group alignfull marquee" aria-hidden="true">
		<!-- wp:paragraph -->
		<p><?php echo wp_kses( $urgencias_cinta, array( 'span' => array() ) ); ?></p>
		<!-- /wp:paragraph -->
	</div>
	<!-- /wp:group -->
</section>
<!-- /wp:group -->
