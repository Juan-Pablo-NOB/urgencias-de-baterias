<?php
/**
 * Title: Marcas y garantías
 * Slug: urgencias/marcas
 * Categories: urgencias, featured
 * Description: Moura, Pioneiro y Sermat, cada una con su garantía escrita.
 *
 * @package Urgencias
 */

defined( 'ABSPATH' ) || exit;

$urgencias_marcas = array(
	array(
		'clase'    => 'is-featured',
		'img'      => 'bateria-moura-rosario.webp',
		'alt'      => 'Batería Moura para auto',
		'titulo'   => 'Baterías Moura: 18 meses de garantía',
		'etiqueta' => '<strong class="tag-premium">La opción premium.</strong> ',
		'texto'    => 'Una marca con más de 50 años de trayectoria, elegida por fabricantes de autos de primera línea. Rendimiento parejo y larga vida útil, ideal si querés olvidarte de la batería por mucho tiempo.',
		'meses'    => '18',
		'enlace'   => array( '/baterias-moura-rosario/', 'Conocé las baterías Moura' ),
	),
	array(
		'clase'    => '',
		'img'      => 'bateria-pioneiro.webp',
		'alt'      => 'Batería Pioneiro para auto',
		'titulo'   => 'Baterías Pioneiro: 12 meses de garantía',
		'etiqueta' => '<strong class="tag-eco">La opción más económica.</strong> ',
		'texto'    => 'De origen brasileño, con muy buena relación entre precio y calidad. Caja sellada, libre de mantenimiento, y modelos para autos con sistema start-stop (EFB).',
		'meses'    => '12',
	),
	array(
		'clase'    => '',
		'img'      => 'bateria-sermat.webp',
		'alt'      => 'Batería Sermat para auto',
		'titulo'   => 'Baterías Sermat: 12 meses de garantía',
		'etiqueta' => '',
		'texto'    => 'Producción nacional con más de 54 años en el mercado. Son termoselladas, no necesitan mantenimiento y están pensadas para durar.',
		'meses'    => '12',
	),
);
?>
<!-- wp:group {"tagName":"section","align":"full","style":{"spacing":{"padding":{"top":"var:preset|spacing|80","bottom":"var:preset|spacing|80"}}},"layout":{"type":"constrained"}} -->
<section class="wp-block-group alignfull" style="padding-top:var(--wp--preset--spacing--80);padding-bottom:var(--wp--preset--spacing--80)">
	<!-- wp:group {"align":"wide","layout":{"type":"default"}} -->
	<div class="wp-block-group alignwide">
		<!-- wp:group {"className":"section-head reveal","layout":{"type":"default"}} -->
		<div class="wp-block-group section-head reveal">
			<!-- wp:paragraph {"className":"eyebrow"} -->
			<p class="eyebrow">Marcas</p>
			<!-- /wp:paragraph -->

			<!-- wp:heading -->
			<h2 class="wp-block-heading">Representantes Moura y otras marcas líderes</h2>
			<!-- /wp:heading -->

			<!-- wp:paragraph {"className":"lead"} -->
			<p class="lead">Trabajamos con Moura, la opción premium, y con otras marcas líderes, para que elijas según tu vehículo y tu presupuesto. Todas tienen garantía escrita.</p>
			<!-- /wp:paragraph -->
		</div>
		<!-- /wp:group -->

		<!-- wp:group {"layout":{"type":"grid","minimumColumnWidth":"16rem","columnCount":3},"style":{"spacing":{"blockGap":"var:preset|spacing|60"}}} -->
		<div class="wp-block-group">
			<?php foreach ( $urgencias_marcas as $urgencias_i => $urgencias_marca ) : ?>
				<?php $urgencias_clases = trim( 'card brandcard reveal reveal-d' . $urgencias_i . ' ' . $urgencias_marca['clase'] ); ?>
			<!-- wp:group {"tagName":"article","className":"<?php echo esc_attr( $urgencias_clases ); ?>","layout":{"type":"default"}} -->
			<article class="wp-block-group <?php echo esc_attr( $urgencias_clases ); ?>">
				<!-- wp:image {"aspectRatio":"16/10","scale":"cover","sizeSlug":"full","linkDestination":"none"} -->
				<figure class="wp-block-image size-full"><img src="<?php echo esc_url( urgencias_img( $urgencias_marca['img'] ) ); ?>" alt="<?php echo esc_attr( $urgencias_marca['alt'] ); ?>" width="1388" height="868" loading="lazy" style="aspect-ratio:16/10;object-fit:cover"/></figure>
				<!-- /wp:image -->

				<!-- wp:heading {"level":3} -->
				<h3 class="wp-block-heading"><?php echo esc_html( $urgencias_marca['titulo'] ); ?></h3>
				<!-- /wp:heading -->

				<!-- wp:paragraph {"className":"muted"} -->
				<p class="muted"><?php echo wp_kses_post( $urgencias_marca['etiqueta'] ); ?><?php echo esc_html( $urgencias_marca['texto'] ); ?><?php echo empty( $urgencias_marca['enlace'] ) ? '' : ' <a href="' . esc_url( $urgencias_marca['enlace'][0] ) . '">' . esc_html( $urgencias_marca['enlace'][1] ) . '</a>'; ?></p>
				<!-- /wp:paragraph -->

				<!-- wp:paragraph {"className":"warranty"} -->
				<p class="warranty"><strong><?php echo esc_html( $urgencias_marca['meses'] ); ?></strong> meses de garantía</p>
				<!-- /wp:paragraph -->
			</article>
			<!-- /wp:group -->
			<?php endforeach; ?>
		</div>
		<!-- /wp:group -->
	</div>
	<!-- /wp:group -->
</section>
<!-- /wp:group -->
