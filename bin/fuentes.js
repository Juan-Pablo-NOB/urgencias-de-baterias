/**
 * Recorta las fuentes variables del tema a lo que el sitio usa:
 * - Archivo (títulos): peso 500–800 y ancho 100–125 % (venía 100–900 y 62–125 %).
 * - Figtree (texto): peso 400–700 (venía 300–900).
 * - Caracteres: latín básico + Latin-1 (tildes, ñ, ¿¡, «») + comillas, rayas,
 *   puntos suspensivos, flecha y euro. Si Leo escribe otro símbolo, se ve con
 *   la fuente de respaldo solo en ese carácter.
 *
 * Los archivos cambian de nombre al recortarse (la caché es de un año).
 *
 * Uso: node bin/fuentes.js   (necesita subset-font: npm i subset-font, fuera
 *       del repo o con NODE_PATH). Los originales quedan en el historial de Git.
 */
const fs = require( 'fs' );
const path = require( 'path' );
const subsetFont = require( 'subset-font' );

const dir = path.join( __dirname, '..', 'wp-content', 'themes', 'urgencias', 'assets', 'fonts' );

const rango = ( desde, hasta ) => Array.from( { length: hasta - desde + 1 }, ( _, i ) => String.fromCodePoint( desde + i ) ).join( '' );
const texto = rango( 0x20, 0x7e ) + rango( 0xa0, 0xff ) + '–—‘’‚“”„•…→€';

const fuentes = {
	'archivo-latin-500-800.woff2': { wght: { min: 500, max: 800 }, wdth: { min: 100, max: 125 } },
	'figtree-latin-400-700.woff2': { wght: { min: 400, max: 700 } },
};

( async () => {
	for ( const [ archivo, ejes ] of Object.entries( fuentes ) ) {
		const ruta = path.join( dir, archivo );
		const antes = fs.statSync( ruta ).size;
		const nueva = await subsetFont( fs.readFileSync( ruta ), texto, { targetFormat: 'woff2', variationAxes: ejes } );
		fs.writeFileSync( ruta, nueva );
		console.log( `${ archivo }\t${ Math.round( antes / 1024 ) } KB → ${ Math.round( nueva.length / 1024 ) } KB` );
	}
} )();
