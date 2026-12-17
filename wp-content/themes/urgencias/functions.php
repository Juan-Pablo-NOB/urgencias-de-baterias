<?php
/**
 * Funciones del tema Urgencias.
 *
 * El tema solo se ocupa de la presentación. La funcionalidad del sitio
 * (schema, scripts, cookies, formularios) vive en el plugin urgencias-core.
 *
 * @package Urgencias
 */

defined( 'ABSPATH' ) || exit;

define( 'URGENCIAS_VERSION', wp_get_theme()->get( 'Version' ) );

require_once get_theme_file_path( 'inc/contacto.php' );

/**
 * Soportes del tema.
 */
function urgencias_setup() {
	add_theme_support( 'editor-styles' );
	add_editor_style( array( 'assets/css/theme.css', 'assets/css/secciones.css', 'assets/css/paginas.css' ) );

	// Los patrones del directorio de WordPress no siguen este sistema visual.
	remove_theme_support( 'core-block-patterns' );
}
add_action( 'after_setup_theme', 'urgencias_setup' );

/**
 * Versión de un archivo del tema según su fecha de modificación: cada
 * cambio obliga al navegador (y a Cloudflare) a bajar el archivo nuevo.
 *
 * @param string $archivo Ruta relativa al tema.
 * @return string
 */
function urgencias_version( $archivo ) {
	$ruta = get_theme_file_path( $archivo );
	return file_exists( $ruta ) ? (string) filemtime( $ruta ) : URGENCIAS_VERSION;
}

/**
 * Hoja de estilos y JS del front.
 */
function urgencias_enqueue_assets() {
	wp_enqueue_style(
		'urgencias',
		get_theme_file_uri( 'assets/css/theme.css' ),
		array(),
		urgencias_version( 'assets/css/theme.css' )
	);

	wp_enqueue_style(
		'urgencias-secciones',
		get_theme_file_uri( 'assets/css/secciones.css' ),
		array( 'urgencias' ),
		urgencias_version( 'assets/css/secciones.css' )
	);

	wp_enqueue_style(
		'urgencias-paginas',
		get_theme_file_uri( 'assets/css/paginas.css' ),
		array( 'urgencias-secciones' ),
		urgencias_version( 'assets/css/paginas.css' )
	);

	wp_enqueue_style(
		'urgencias-maqueta',
		get_theme_file_uri( 'assets/css/maqueta.css' ),
		array( 'urgencias-paginas' ),
		urgencias_version( 'assets/css/maqueta.css' )
	);

	// Con «path», WordPress los imprime en línea dentro del <head> (ver
	// urgencias_limite_css_en_linea): sin pedidos que bloqueen la pintura.
	foreach ( array(
		'urgencias'           => 'theme.css',
		'urgencias-secciones' => 'secciones.css',
		'urgencias-paginas'   => 'paginas.css',
		'urgencias-maqueta'   => 'maqueta.css',
	) as $urgencias_handle => $urgencias_css ) {
		wp_style_add_data( $urgencias_handle, 'path', get_theme_file_path( 'assets/css/' . $urgencias_css ) );
	}

	wp_enqueue_script(
		'urgencias',
		get_theme_file_uri( 'assets/js/theme.js' ),
		array(),
		urgencias_version( 'assets/js/theme.js' ),
		array(
			'strategy'  => 'defer',
			'in_footer' => true,
		)
	);
}
add_action( 'wp_enqueue_scripts', 'urgencias_enqueue_assets' );

/**
 * Todo el CSS del sitio (~75 KB, ~15 KB comprimido) va en línea: PageSpeed
 * marcaba los 6 archivos como bloqueo de renderización. El límite por
 * defecto de WordPress (20 KB) solo alcanzaba para los de los bloques.
 *
 * @return int Bytes.
 */
function urgencias_limite_css_en_linea() {
	return 120000;
}
add_filter( 'styles_inline_size_limit', 'urgencias_limite_css_en_linea' );

/**
 * Precarga las fuentes que se usan arriba del pliegue.
 */
function urgencias_preload_fonts() {
	$fonts = array( 'archivo-latin-500-800.woff2', 'figtree-latin-400-700.woff2' );

	foreach ( $fonts as $font ) {
		printf(
			'<link rel="preload" href="%s" as="font" type="font/woff2" crossorigin>' . "\n",
			esc_url( get_theme_file_uri( 'assets/fonts/' . $font ) )
		);
	}
}
add_action( 'wp_head', 'urgencias_preload_fonts', 1 );

/**
 * Favicon: el logo completo, achicado. Aunque no se lea el texto, se
 * reconocen sus colores y su forma. Si se carga un Ícono del sitio desde
 * Ajustes → General, manda ese.
 */
function urgencias_favicon() {
	if ( has_site_icon() ) {
		return;
	}
	printf( '<link rel="icon" href="%s" sizes="32x32" type="image/png">' . "\n", esc_url( get_theme_file_uri( 'assets/images/favicon-32.png' ) ) );
	printf( '<link rel="icon" href="%s" sizes="192x192" type="image/png">' . "\n", esc_url( get_theme_file_uri( 'assets/images/icon-192.png' ) ) );
	printf( '<link rel="apple-touch-icon" href="%s">' . "\n", esc_url( get_theme_file_uri( 'assets/images/apple-touch-icon.png' ) ) );
}
add_action( 'wp_head', 'urgencias_favicon', 2 );

/**
 * Variaciones de estilo de bloques.
 */
function urgencias_block_styles() {
	register_block_style(
		'core/button',
		array(
			'name'  => 'ghost',
			'label' => __( 'Contorno', 'urgencias' ),
		)
	);
	register_block_style(
		'core/button',
		array(
			'name'  => 'pulse',
			'label' => __( 'CTA con pulso', 'urgencias' ),
		)
	);
	register_block_style(
		'core/group',
		array(
			'name'  => 'night',
			'label' => __( 'Banda destacada', 'urgencias' ),
		)
	);
}
add_action( 'init', 'urgencias_block_styles' );

/**
 * Categoría propia para los patrones del tema.
 */
function urgencias_pattern_categories() {
	register_block_pattern_category(
		'urgencias',
		array( 'label' => __( 'Urgencias de Baterías', 'urgencias' ) )
	);
}
add_action( 'init', 'urgencias_pattern_categories' );

/**
 * URL de una imagen del tema (assets/images).
 *
 * @param string $archivo Nombre del archivo.
 * @return string URL sin escapar (escapar al imprimir).
 */
function urgencias_img( $archivo ) {
	return get_theme_file_uri( 'assets/images/' . $archivo );
}

/**
 * Marca el documento con la clase «js» antes de pintar, así las animaciones
 * de entrada solo ocultan contenido cuando el JS puede volver a mostrarlo.
 */
function urgencias_js_class() {
	wp_print_inline_script_tag( "document.documentElement.classList.add('js');" );
}
add_action( 'wp_head', 'urgencias_js_class', 0 );

/**
 * Sin el script de emojis de WordPress: los navegadores actuales ya los
 * muestran y así se ahorra un pedido más antes de la pintura principal.
 */
function urgencias_sin_emojis() {
	remove_action( 'wp_head', 'print_emoji_detection_script', 7 );
	remove_action( 'wp_print_styles', 'print_emoji_styles' );
	remove_action( 'admin_print_scripts', 'print_emoji_detection_script' );
	remove_action( 'admin_print_styles', 'print_emoji_styles' );
	remove_filter( 'the_content_feed', 'wp_staticize_emoji' );
	remove_filter( 'comment_text_rss', 'wp_staticize_emoji' );
	remove_filter( 'wp_mail', 'wp_staticize_emoji_for_email' );
	add_filter( 'emoji_svg_url', '__return_false' );
}
add_action( 'init', 'urgencias_sin_emojis' );

/**
 * La foto del hero es el LCP: se carga con prioridad alta y sin lazy.
 *
 * @param string $html  HTML del bloque.
 * @param array  $block Datos del bloque.
 * @return string
 */
function urgencias_hero_image_priority( $html, $block ) {
	$clase = isset( $block['attrs']['className'] ) ? $block['attrs']['className'] : '';

	if ( false === strpos( $clase, 'is-lcp' ) ) {
		return $html;
	}

	$procesador = new WP_HTML_Tag_Processor( $html );
	if ( $procesador->next_tag( 'img' ) ) {
		$procesador->remove_attribute( 'loading' );
		$procesador->set_attribute( 'fetchpriority', 'high' );
		$procesador->set_attribute( 'decoding', 'async' );
	}

	return $procesador->get_updated_html();
}
add_filter( 'render_block_core/image', 'urgencias_hero_image_priority', 10, 2 );

/**
 * Fotos del tema con srcset: si existen las variantes NOMBRE-400/640/960.webp
 * (bin/imagenes.js), el navegador elige la más chica que le alcanza en vez
 * de bajar el original entero.
 *
 * @param string $html HTML del bloque.
 * @return string
 */
function urgencias_srcset_tema( $html ) {
	$procesador = new WP_HTML_Tag_Processor( $html );
	if ( ! $procesador->next_tag( 'img' ) || $procesador->get_attribute( 'srcset' ) ) {
		return $html;
	}

	$src = (string) $procesador->get_attribute( 'src' );
	if ( ! preg_match( '#/themes/urgencias/assets/images/([a-z0-9-]+)\.webp$#', $src, $m ) ) {
		return $html;
	}

	$dir     = get_theme_file_path( 'assets/images/' );
	$medidas = wp_getimagesize( $dir . $m[1] . '.webp' );
	if ( ! $medidas ) {
		return $html;
	}

	$base     = substr( $src, 0, -5 );
	$opciones = array();
	foreach ( array( 400, 640, 960 ) as $ancho ) {
		if ( file_exists( $dir . $m[1] . '-' . $ancho . '.webp' ) ) {
			$opciones[] = $base . '-' . $ancho . '.webp ' . $ancho . 'w';
		}
	}
	if ( ! $opciones ) {
		return $html;
	}
	$opciones[] = $src . ' ' . $medidas[0] . 'w';

	$procesador->set_attribute( 'srcset', implode( ', ', $opciones ) );
	$procesador->set_attribute( 'sizes', '(max-width: 860px) calc(100vw - 36px), 40vw' );

	return $procesador->get_updated_html();
}
add_filter( 'render_block_core/image', 'urgencias_srcset_tema', 20 );

/**
 * Ruta pedida, normalizada con barra final (ej. «/contacto/»).
 *
 * @return string
 */
function urgencias_ruta_actual() {
	$uri = isset( $_SERVER['REQUEST_URI'] ) ? esc_url_raw( wp_unslash( $_SERVER['REQUEST_URI'] ) ) : '/';
	return trailingslashit( (string) wp_parse_url( $uri, PHP_URL_PATH ) );
}

/**
 * Marca la página actual en el menú. Los enlaces del menú son
 * personalizados (URLs cortas), y WordPress solo marca los que apuntan a
 * una página por ID: acá se compara la ruta. Suma «current-menu-item» y
 * aria-current="page" al enlace, y «current-menu-ancestor» a Localidades.
 *
 * @param string $html  HTML del bloque.
 * @param array  $block Bloque parseado.
 * @return string
 */
function urgencias_menu_actual( $html, $block ) {
	$actual = urgencias_ruta_actual();
	$ruta   = static function ( $url ) {
		return trailingslashit( (string) wp_parse_url( (string) $url, PHP_URL_PATH ) );
	};

	if ( 'core/navigation-link' === $block['blockName'] && ! empty( $block['attrs']['url'] ) && $ruta( $block['attrs']['url'] ) === $actual ) {
		$p = new WP_HTML_Tag_Processor( $html );
		if ( $p->next_tag( 'li' ) ) {
			$p->add_class( 'current-menu-item' );
		}
		if ( $p->next_tag( 'a' ) ) {
			$p->set_attribute( 'aria-current', 'page' );
		}
		return $p->get_updated_html();
	}

	if ( 'core/navigation-submenu' === $block['blockName'] ) {
		foreach ( $block['innerBlocks'] as $hijo ) {
			if ( ! empty( $hijo['attrs']['url'] ) && $ruta( $hijo['attrs']['url'] ) === $actual ) {
				$p = new WP_HTML_Tag_Processor( $html );
				if ( $p->next_tag( 'li' ) ) {
					$p->add_class( 'current-menu-ancestor' );
				}
				return $p->get_updated_html();
			}
		}
	}

	return $html;
}
add_filter( 'render_block_core/navigation-link', 'urgencias_menu_actual', 10, 2 );
add_filter( 'render_block_core/navigation-submenu', 'urgencias_menu_actual', 10, 2 );
