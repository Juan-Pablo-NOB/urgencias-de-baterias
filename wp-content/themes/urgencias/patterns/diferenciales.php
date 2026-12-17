<?php
/**
 * Title: Por qué elegirnos
 * Slug: urgencias/diferenciales
 * Categories: urgencias, featured
 * Description: Cuatro diferenciales en tarjetas con ícono.
 *
 * @package Urgencias
 */

defined( 'ABSPATH' ) || exit;

$urgencias_diferenciales = array(
	array( 'user', 'Trato directo, de principio a fin', 'Quien te atiende es el mismo técnico que te asesora, lleva la batería y la coloca.' ),
	array( 'shield', 'Garantía escrita en cada batería', 'Te la entregamos por escrito: 18 meses en Moura y 12 meses en Sermat y Pioneiro.' ),
	array( 'recycle', 'Reciclamos tu batería vieja', 'Las baterías contienen plomo y otros materiales que contaminan si terminan en la basura. Nos llevamos la usada para darle una disposición responsable.' ),
	array( 'card', 'Pagás como te quede cómodo', 'Aceptamos tarjeta de crédito, tarjeta de débito, efectivo y transferencia bancaria.' ),
);
?>
<!-- wp:group {"tagName":"section","align":"full","backgroundColor":"surface","style":{"spacing":{"padding":{"top":"var:preset|spacing|80","bottom":"var:preset|spacing|80"}}},"layout":{"type":"constrained"}} -->
<section class="wp-block-group alignfull has-surface-background-color has-background" style="padding-top:var(--wp--preset--spacing--80);padding-bottom:var(--wp--preset--spacing--80)">
	<!-- wp:group {"align":"wide","layout":{"type":"default"}} -->
	<div class="wp-block-group alignwide">
		<!-- wp:group {"className":"section-head reveal","layout":{"type":"default"}} -->
		<div class="wp-block-group section-head reveal">
			<!-- wp:paragraph {"className":"eyebrow"} -->
			<p class="eyebrow">Diferenciales</p>
			<!-- /wp:paragraph -->

			<!-- wp:heading -->
			<h2 class="wp-block-heading">Por qué elegir Urgencias de Baterías</h2>
			<!-- /wp:heading -->
		</div>
		<!-- /wp:group -->

		<!-- wp:group {"layout":{"type":"grid","minimumColumnWidth":"12.5rem","columnCount":4},"style":{"spacing":{"blockGap":"var:preset|spacing|60"}}} -->
		<div class="wp-block-group">
			<?php foreach ( $urgencias_diferenciales as $urgencias_i => $urgencias_item ) : ?>
			<!-- wp:group {"className":"card reveal reveal-d<?php echo (int) $urgencias_i; ?>","layout":{"type":"default"}} -->
			<div class="wp-block-group card reveal reveal-d<?php echo (int) $urgencias_i; ?>">
				<!-- wp:paragraph {"className":"ico has-icon-<?php echo esc_attr( $urgencias_item[0] ); ?>"} -->
				<p class="ico has-icon-<?php echo esc_attr( $urgencias_item[0] ); ?>" aria-hidden="true"></p>
				<!-- /wp:paragraph -->

				<!-- wp:heading {"level":3} -->
				<h3 class="wp-block-heading"><?php echo esc_html( $urgencias_item[1] ); ?></h3>
				<!-- /wp:heading -->

				<!-- wp:paragraph {"className":"muted"} -->
				<p class="muted"><?php echo esc_html( $urgencias_item[2] ); ?></p>
				<!-- /wp:paragraph -->
			</div>
			<!-- /wp:group -->
			<?php endforeach; ?>
		</div>
		<!-- /wp:group -->
	</div>
	<!-- /wp:group -->
</section>
<!-- /wp:group -->
