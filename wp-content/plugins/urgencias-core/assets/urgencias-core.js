/**
 * Urgencias Core · banner de cookies y eventos de contacto. Sin dependencias.
 *
 * 1. Banner: guarda la elección 6 meses y actualiza Consent Mode.
 * 2. Eventos al dataLayer: click_whatsapp y click_llamar (los usa GTM).
 */
( () => {
	'use strict';

	const COOKIE = 'urgencias_cookies';
	const SEIS_MESES = 60 * 60 * 24 * 182;

	window.dataLayer = window.dataLayer || [];
	const gtag = window.gtag || function () {
		window.dataLayer.push( arguments );
	};

	// 1 · Banner.
	const banner = document.querySelector( '.urgencias-cookies' );
	const eleccion = ( document.cookie.match( new RegExp( COOKIE + '=(si|no)' ) ) || [] )[ 1 ];

	const abrir = () => {
		banner.hidden = false;
		banner.focus();
	};

	const guardar = ( valor ) => {
		document.cookie = COOKIE + '=' + valor + ';max-age=' + SEIS_MESES + ';path=/;SameSite=Lax' + ( 'https:' === location.protocol ? ';Secure' : '' );
		const estado = 'si' === valor ? 'granted' : 'denied';
		gtag( 'consent', 'update', {
			ad_storage: estado,
			ad_user_data: estado,
			ad_personalization: estado,
			analytics_storage: estado,
		} );
		banner.hidden = true;
	};

	if ( banner ) {
		banner.addEventListener( 'click', ( e ) => {
			const boton = e.target.closest( '[data-cookies]' );
			if ( boton ) {
				guardar( boton.dataset.cookies );
			}
		} );
		banner.addEventListener( 'keydown', ( e ) => {
			if ( 'Escape' === e.key ) {
				banner.hidden = true;
			}
		} );
		document.addEventListener( 'click', ( e ) => {
			if ( e.target.closest( '[data-urgencias-cookies]' ) ) {
				e.preventDefault();
				abrir();
			}
		} );
		if ( ! eleccion ) {
			banner.hidden = false;
		}
	}

	// 2 · Eventos de contacto.
	document.addEventListener( 'click', ( e ) => {
		const enlace = e.target.closest( 'a[href]' );
		if ( ! enlace ) {
			return;
		}
		const href = enlace.getAttribute( 'href' );
		let evento = '';
		if ( href.indexOf( 'wa.me/' ) !== -1 || href.indexOf( 'api.whatsapp.com' ) !== -1 ) {
			evento = 'click_whatsapp';
		} else if ( 0 === href.indexOf( 'tel:' ) ) {
			evento = 'click_llamar';
		}
		if ( evento ) {
			window.dataLayer.push( {
				event: evento,
				pagina: location.pathname,
				ubicacion: enlace.closest( 'header' ) ? 'header' : enlace.closest( '.barra-movil, .cta-flotante' ) ? 'barra' : 'contenido',
			} );
		}
	} );
} )();
