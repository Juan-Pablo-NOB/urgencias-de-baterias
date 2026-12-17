/**
 * Registro del bloque en el editor, sin paso de compilación: la vista
 * previa la arma el servidor con render.php.
 */
( ( blocks, element, serverSideRender, blockEditor ) => {
	'use strict';

	const el = element.createElement;

	blocks.registerBlockType( 'urgencias/form-whatsapp', {
		edit: () =>
			el(
				'div',
				blockEditor.useBlockProps(),
				el( serverSideRender, { block: 'urgencias/form-whatsapp' } )
			),
		save: () => null,
	} );
} )( window.wp.blocks, window.wp.element, window.wp.serverSideRender, window.wp.blockEditor );
