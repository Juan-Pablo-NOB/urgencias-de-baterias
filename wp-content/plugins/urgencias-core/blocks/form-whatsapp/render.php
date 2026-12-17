<?php
/**
 * Formulario que arma un mensaje y abre WhatsApp (bloque dinámico).
 *
 * No envía nada al servidor ni guarda datos: el JS (view.js) junta los
 * campos, arma el texto y abre wa.me. Sin JS, el botón abre WhatsApp con el
 * mensaje general.
 *
 * @package UrgenciasCore
 *
 * @var array    $attributes Atributos del bloque.
 * @var WP_Block $block      Instancia del bloque.
 */

defined( 'ABSPATH' ) || exit;

$urgencias_core_tel = urgencias_core_telefono();
$urgencias_core_id  = wp_unique_id( 'urgencias-wa-' );
$urgencias_core_url = 'https://wa.me/' . rawurlencode( $urgencias_core_tel );

$urgencias_core_sintomas = array(
	__( 'Hace un clic', 'urgencias-core' ),
	__( 'Gira lento', 'urgencias-core' ),
	__( 'No hace nada', 'urgencias-core' ),
	__( 'Quiero cambiarla antes de que falle', 'urgencias-core' ),
);
?>
<form <?php echo get_block_wrapper_attributes( array( 'class' => 'form-wa' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- WordPress ya escapa estos atributos. ?> action="<?php echo esc_url( $urgencias_core_url ); ?>" method="get" target="_blank" data-wa="<?php echo esc_attr( $urgencias_core_tel ); ?>">
	<div class="form-wa__row">
		<p>
			<label for="<?php echo esc_attr( $urgencias_core_id ); ?>-auto"><?php esc_html_e( 'Marca y modelo del auto', 'urgencias-core' ); ?></label>
			<input id="<?php echo esc_attr( $urgencias_core_id ); ?>-auto" name="auto" placeholder="<?php esc_attr_e( 'Ej.: Fiat Cronos 1.3', 'urgencias-core' ); ?>" autocomplete="off" required>
		</p>
		<p>
			<label for="<?php echo esc_attr( $urgencias_core_id ); ?>-anio"><?php esc_html_e( 'Año', 'urgencias-core' ); ?></label>
			<input id="<?php echo esc_attr( $urgencias_core_id ); ?>-anio" name="anio" inputmode="numeric" maxlength="4" placeholder="<?php esc_attr_e( 'Ej.: 2019', 'urgencias-core' ); ?>" autocomplete="off">
		</p>
	</div>
	<p>
		<label for="<?php echo esc_attr( $urgencias_core_id ); ?>-lugar"><?php esc_html_e( '¿Dónde estás?', 'urgencias-core' ); ?></label>
		<input id="<?php echo esc_attr( $urgencias_core_id ); ?>-lugar" name="lugar" placeholder="<?php esc_attr_e( 'Barrio o localidad (después compartís la ubicación)', 'urgencias-core' ); ?>" required>
	</p>
	<p>
		<label for="<?php echo esc_attr( $urgencias_core_id ); ?>-sintoma"><?php esc_html_e( '¿Qué pasa cuando intentás arrancar?', 'urgencias-core' ); ?></label>
		<select id="<?php echo esc_attr( $urgencias_core_id ); ?>-sintoma" name="sintoma">
			<?php foreach ( $urgencias_core_sintomas as $urgencias_core_sintoma ) : ?>
				<option><?php echo esc_html( $urgencias_core_sintoma ); ?></option>
			<?php endforeach; ?>
		</select>
	</p>
	<div class="wp-block-buttons">
		<div class="wp-block-button has-icon-whatsapp">
			<button class="wp-block-button__link wp-element-button" type="submit"><?php esc_html_e( 'Enviar por WhatsApp', 'urgencias-core' ); ?></button>
		</div>
	</div>
</form>
