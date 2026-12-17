/**
 * Arma el mensaje del formulario y abre WhatsApp. Sin dependencias.
 * Empuja el evento «form_whatsapp» al dataLayer para GTM.
 */
( () => {
	'use strict';

	document.querySelectorAll( 'form.form-wa' ).forEach( ( form ) => {
		form.addEventListener( 'submit', ( event ) => {
			event.preventDefault();

			const d = new FormData( form );
			const anio = ( d.get( 'anio' ) || '' ).trim();
			const msg =
				'Hola, necesito una batería. Mi auto es ' +
				d.get( 'auto' ).trim() +
				( anio ? ' ' + anio : '' ) +
				' y estoy en ' +
				d.get( 'lugar' ).trim() +
				'. Cuando intento arrancar: ' +
				d.get( 'sintoma' ).toLowerCase() +
				'.';

			window.dataLayer = window.dataLayer || [];
			window.dataLayer.push( { event: 'form_whatsapp', pagina: window.location.pathname } );

			window.open(
				'https://wa.me/' + form.dataset.wa + '?text=' + encodeURIComponent( msg ),
				'_blank',
				'noopener'
			);
		} );
	} );
} )();
