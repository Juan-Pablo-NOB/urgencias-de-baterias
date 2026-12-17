/**
 * JS mínimo del tema (sin dependencias).
 *
 * 1. Header compacto al hacer scroll.
 * 2. Animaciones de entrada (.reveal) y línea de los pasos.
 * 3. Píldora de estado: abierto de 8 a 23 h (hora de Argentina).
 * 4. Contador de «años de experiencia».
 */
( () => {
	'use strict';

	const reduceMotion = window.matchMedia( '(prefers-reduced-motion: reduce)' ).matches;

	// 1 · Header compacto.
	const header = document.querySelector( '.site-header' );
	if ( header ) {
		const onScroll = () => header.classList.toggle( 'is-scrolled', window.scrollY > 20 );
		window.addEventListener( 'scroll', onScroll, { passive: true } );
		onScroll();
	}

	// 2 · Animaciones de entrada.
	const revealables = document.querySelectorAll( '.reveal' );
	if ( reduceMotion || ! ( 'IntersectionObserver' in window ) ) {
		revealables.forEach( ( el ) => el.classList.add( 'is-in' ) );
	} else {
		const io = new IntersectionObserver(
			( entries ) => {
				entries.forEach( ( entry ) => {
					if ( entry.isIntersecting ) {
						entry.target.classList.add( 'is-in' );
						io.unobserve( entry.target );
					}
				} );
			},
			{ threshold: 0.14, rootMargin: '0px 0px -40px 0px' }
		);
		revealables.forEach( ( el ) => io.observe( el ) );

		// Red de seguridad: lo que ya está en pantalla al cargar se muestra
		// aunque el observador no llegue a dispararse (pestaña en segundo
		// plano, navegadores viejos). Así el H1 nunca queda invisible.
		const alto = window.innerHeight;
		revealables.forEach( ( el ) => {
			if ( el.getBoundingClientRect().top < alto ) {
				el.classList.add( 'is-in' );
			}
		} );
		window.setTimeout( () => revealables.forEach( ( el ) => {
			if ( el.getBoundingClientRect().top < window.innerHeight ) {
				el.classList.add( 'is-in' );
			}
		} ), 1500 );
	}

	// 3 · Píldora de estado.
	const hora = Number(
		new Intl.DateTimeFormat( 'es-AR', {
			hour: 'numeric',
			hourCycle: 'h23',
			timeZone: 'America/Argentina/Buenos_Aires',
		} ).format( new Date() )
	);
	if ( hora < 8 || hora >= 23 ) {
		document.querySelectorAll( '.status:not(.is-local)' ).forEach( ( el ) => {
			el.classList.add( 'is-closed' );
			el.textContent = 'Fuera de horario · llamanos igual';
		} );
	}

	// 4 · Contador.
	document.querySelectorAll( '.stat strong' ).forEach( ( el ) => {
		const nodo = el.lastChild;
		const hasta = parseInt( nodo && nodo.textContent, 10 );
		if ( reduceMotion || ! hasta || ! ( 'IntersectionObserver' in window ) ) {
			return;
		}
		const io = new IntersectionObserver(
			( entries ) => {
				if ( ! entries[ 0 ].isIntersecting ) {
					return;
				}
				io.disconnect();
				const inicio = performance.now();
				const paso = ( t ) => {
					const k = Math.min( ( t - inicio ) / 1200, 1 );
					nodo.textContent = String( Math.round( hasta * ( 1 - Math.pow( 1 - k, 3 ) ) ) );
					if ( k < 1 ) {
						requestAnimationFrame( paso );
					}
				};
				requestAnimationFrame( paso );
			},
			{ threshold: 0.6 }
		);
		io.observe( el );
	} );
} )();
