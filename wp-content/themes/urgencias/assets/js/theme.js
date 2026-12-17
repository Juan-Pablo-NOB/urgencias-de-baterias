/**
 * JS mínimo del tema (sin dependencias).
 * Header compacto al hacer scroll.
 */
( () => {
	'use strict';

	const header = document.querySelector( '.site-header' );
	if ( ! header ) {
		return;
	}

	const onScroll = () => header.classList.toggle( 'is-scrolled', window.scrollY > 20 );
	window.addEventListener( 'scroll', onScroll, { passive: true } );
	onScroll();
} )();
