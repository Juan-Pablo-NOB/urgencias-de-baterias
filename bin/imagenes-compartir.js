/**
 * Genera las imágenes de vista previa para WhatsApp y redes (Open Graph):
 * JPG de 1200 × 630, el formato que leen todas las aplicaciones.
 *
 * Uso: node bin/imagenes-compartir.js   (necesita sharp, igual que imagenes.js)
 * Si cambia una foto, conviene cambiarle el nombre: las apps guardan la vieja.
 */
const path = require( 'path' );
const sharp = require( 'sharp' );

const dir = path.join( __dirname, '..', 'wp-content', 'themes', 'urgencias', 'assets', 'images' );
const fotos = {
	'compartir-urgencias-de-baterias.jpg': [ 'tecnico-urgencias-de-baterias-rosario.webp', 'north' ],
	'compartir-baterias-moura.jpg': [ 'bateria-moura-rosario.webp', 'centre' ],
};

( async () => {
	for ( const [ destino, [ origen, position ] ] of Object.entries( fotos ) ) {
		const info = await sharp( path.join( dir, origen ) )
			.resize( 1200, 630, { fit: 'cover', position } )
			.jpeg( { quality: 80, mozjpeg: true } )
			.toFile( path.join( dir, destino ) );
		console.log( `${ destino }\t${ Math.round( info.size / 1024 ) } KB` );
	}
} )();
