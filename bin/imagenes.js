/**
 * Genera las variantes chicas de las fotos del tema para el srcset
 * (assets/images/NOMBRE-400.webp, -640, -960), recomprime los originales y
 * arma el logo del header en 104 px (52 px al doble de densidad).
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

// Sin caché: en Windows sharp deja el archivo abierto y no se puede pisar.
sharp.cache( false );

const dir = path.join( __dirname, '..', 'wp-content', 'themes', 'urgencias', 'assets', 'images' );
const anchos = [ 400, 640, 960 ];

( async () => {
	const fotos = fs.readdirSync( dir ).filter( ( f ) => /\.webp$/.test( f ) && ! /-\d+\.webp$/.test( f ) );

	for ( const foto of fotos ) {
		const origen = path.join( dir, foto );

		// Original recomprimido: venían con calidad casi sin pérdida (hasta 311 KB).
		const buffer = await sharp( fs.readFileSync( origen ) ).webp( { quality: 76 } ).toBuffer();
		if ( buffer.length < fs.statSync( origen ).size ) {
			fs.writeFileSync( origen, buffer );
		}
		console.log( `${ foto }\t${ Math.round( fs.statSync( origen ).size / 1024 ) } KB` );

		const { width } = await sharp( origen ).metadata();

		for ( const ancho of anchos.filter( ( a ) => a < width ) ) {
			const destino = path.join( dir, foto.replace( /\.webp$/, `-${ ancho }.webp` ) );
			await sharp( origen ).resize( ancho ).webp( { quality: 74 } ).toFile( destino );
			console.log( `${ path.basename( destino ) }\t${ Math.round( fs.statSync( destino ).size / 1024 ) } KB` );
		}
	}

	const logo = path.join( dir, 'logo-104.webp' );
	await sharp( path.join( dir, 'logo.png' ) ).resize( 104 ).webp( { quality: 80 } ).toFile( logo );
	console.log( `logo-104.webp\t${ Math.round( fs.statSync( logo ).size / 1024 ) } KB` );

	// Logo del header en celular: 44 px, al doble de densidad (D-034).
	const logo88 = path.join( dir, 'logo-88.webp' );
	await sharp( path.join( dir, 'logo.png' ) ).resize( 88 ).webp( { quality: 82, effort: 6 } ).toFile( logo88 );
} )();
