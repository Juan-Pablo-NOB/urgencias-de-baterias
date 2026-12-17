/**
 * Genera las variantes chicas de las fotos del tema para el srcset
 * (assets/images/NOMBRE-400.webp, -640, -960) y el logo del header en 128 px.
 *
 * Uso: node bin/imagenes.js   (necesita sharp: npm i sharp, fuera del repo
 *       o con NODE_PATH apuntando a una carpeta que lo tenga).
 *
 * Solo crea anchos menores al original. El tema los encuentra solos: el
 * filtro urgencias_srcset_tema() arma el srcset con los archivos que existan.
 */
const fs = require( 'fs' );
const path = require( 'path' );
const sharp = require( 'sharp' );

const dir = path.join( __dirname, '..', 'wp-content', 'themes', 'urgencias', 'assets', 'images' );
const anchos = [ 400, 640, 960 ];

( async () => {
	const fotos = fs.readdirSync( dir ).filter( ( f ) => /\.webp$/.test( f ) && ! /-\d+\.webp$/.test( f ) );

	for ( const foto of fotos ) {
		const origen = path.join( dir, foto );
		const { width } = await sharp( origen ).metadata();

		for ( const ancho of anchos.filter( ( a ) => a < width ) ) {
			const destino = path.join( dir, foto.replace( /\.webp$/, `-${ ancho }.webp` ) );
			await sharp( origen ).resize( ancho ).webp( { quality: 74 } ).toFile( destino );
			console.log( `${ path.basename( destino ) }\t${ Math.round( fs.statSync( destino ).size / 1024 ) } KB` );
		}
	}

	const logo = path.join( dir, 'logo-128.webp' );
	await sharp( path.join( dir, 'logo.png' ) ).resize( 128 ).webp( { quality: 90 } ).toFile( logo );
	console.log( `logo-128.webp\t${ Math.round( fs.statSync( logo ).size / 1024 ) } KB` );
} )();
