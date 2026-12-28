# Bitácora del proyecto

La entrada más reciente arriba.

## 28/12/2026 · Dominio en Hostinger
- Transferencia completada el 24/12: registrador Hostinger, vence el 03/03/2028, bloqueo activo y nameservers de Cloudflare sin cambios. El sitio siguió en línea.
- Email de contacto verificado.
- Cloudflare: fuera los registros de correo y FTP de DonWeb. El dominio declara que no envía ni recibe correo (null MX, SPF `-all`, DMARC `reject`), así nadie puede hacerse pasar por Leo. Quedan 6 registros, comprobados en el servidor de Cloudflare.
- Renovación automática: en hPanel todavía figura «Expira», falta activarla.

## 23/12/2026 · Diagrama de arquitectura en el README
- Diagrama en Mermaid: GitHub lo dibuja desde el texto, sin instalar herramientas ni guardar imágenes.
- Corregida la tabla «Stack»: Cloudflare solo resuelve el DNS; el SSL y la caché los da Hostinger (D-030 y D-032).

## 23/12/2026 · Revisión de seguridad
- Código del plugin y del tema leído completo: sin consultas SQL propias, subidas de archivos ni datos guardados; salidas escapadas; PHPCS en 0. Los 116 archivos publicados son idénticos a los de Git.
- WordPress al día y con checksums correctos, un solo administrador, registro cerrado, sin secretos en el historial de Git.
- Ajustes: `wp-config.php` pasó de 644 a 600 y se borró del servidor la copia que había quedado del lanzamiento.
- Pendiente: verificación en dos pasos en las cuentas, y al terminar la transferencia, bloqueo del dominio y registros contra correo falso.

## 22/12/2026 · Vista previa al compartir y preparación para IA
- Hostinger daba 68 en «preparación para la IA». Se agregaron Open Graph, la canónica del Inicio y `llms.txt` (D-035).
- Manual y guía de subida corregidos: la CDN de Hostinger está apagada.
- Título del Inicio con la búsqueda principal (D-036).
- Segundo escaneo de Hostinger: 76. El schema del negocio declara `LocalBusiness` además de `AutomotiveBusiness`, porque el escáner no reconocía el subtipo. WebMCP, MCP Server Card y Content Signals se descartaron: no aportan a un negocio que vende por WhatsApp.
- Dominio: sigue en «pending transfer» en el registro, con los nameservers de Cloudflare.

## 18/12/2026 · PageSpeed tras el lanzamiento
- Celular 100/100/96/100 y compu 95 (TBT 190 ms). El 96 de Recomendaciones venía de los 404 del GA4 G-ZFBBB3CQZB, que ya no existe: se sacó (D-033).
- Después: Recomendaciones 100, compu 99, celular 94 (TBT 280 ms de GTM y Ads). GTM pasó a carga diferida y se ajustaron 3 imágenes (D-034). Lighthouse local en celular: de 78 a 99. PageSpeed final: 100/100/100/100 en celular y en compu.

## 18/12/2026 · Caché, login y manual
- D-032: caché de páginas LiteSpeed con vaciado automático, límite de login, comentarios cerrados y medios en WebP, todo en el plugin propio. Verificado en producción: hit/miss, purga y bloqueo.
- Incidente: un despliegue con un error de sintaxis (comillas perdidas en la terminal) dejó las páginas sin caché con error crítico 1 o 2 minutos. Se corrigió y desde entonces se corre \`php -l\` antes de empaquetar.
- Nuevo \`docs/manual-de-uso.md\`: cómo cambiar textos, imágenes, colores y tipografías desde WordPress.

## 18/12/2026 · Página de Moura y transferencia
- Transferencia del dominio iniciada de DonWeb (dattatec.com SRL) a Hostinger, con los nameservers de Cloudflare sin cambios.
- Nueva página Baterías Moura en Rosario (D-031), con enlaces internos desde Inicio, Servicios, pie y localidades. Meta descripción, BreadcrumbList y FAQPage salen solos.

## 18/12/2026 · Lanzamiento
- Dominio a Cloudflare (nameservers koa/nora) con copia exacta de la zona de DonWeb; registros de correo y FTP en «Solo DNS».
- Dominio conectado en Hostinger, URLs a https, SSL Let`s Encrypt de por vida, http y www con 301.
- Fuera modo revisión y noindex. GA4 y GTM de Leo cargan. Las 15 páginas en 200, 404 y sitemap bien, sin restos del dominio temporal.
- CSP ampliada para Google Ads (googlesyndication, google.com.ar).
- Leo decidió: dominio a nombre de Juan Pablo (D-029); Cloudflare solo DNS por ahora (D-030).

## 18/12/2026 · Fotos del hero de las localidades
- Hero de las 8 localidades con fotos alternadas y alt propio (D-028). Nueva foto `medicion-de-bateria-a-domicilio.webp` (944×755, 27 KB, con variantes).
- Arreglo: `upgrade-insecure-requests` de la CSP solo con HTTPS; en el sitio local (http) rompía la carga de CSS e imágenes.

## 18/12/2026 · PageSpeed 100, URLs, dominio y seguridad
- PageSpeed oficial: Home 98/100 (celular/compu); Funes y Cambio de batería 100/100. Accesibilidad y prácticas 100 en todo. SEO queda para el lanzamiento (noindex).
- Search Console del sitio viejo recuperado por Juan Pablo con su cuenta: confirma las URLs actuales (D-025).
- Dominio: opción B (D-027) y orden acordado en migracion.md.
- Seguridad (D-026): cabeceras y endurecimiento en `inc/seguridad.php` + `config/htaccess-seguridad.conf`, probado en Hostinger (rutas sensibles en 403, ?author= redirige). securityheaders.com: **A** (seis cabeceras en verde; limitada por `unsafe-inline`, el A+ con nonce queda para el lanzamiento). El editor guarda bien.

## 17/12/2026 · Lighthouse en el sitio temporal
Punto de partida (Home, celular): rendimiento 68, accesibilidad 93, prácticas 100, SEO 66.
- **Bloqueo del hilo:** el culpable era el `backdrop-filter` del header y la barra móvil (con él 460 ms de TBT, sin él 10 ms, medido aislando cada sospechoso). Reemplazado por fondo casi opaco.
- **Pintura principal:** el hero arrancaba invisible hasta que corría el JS de las animaciones. Ahora sube solo con CSS y se ve desde el primer cuadro.
- **Imágenes:** `bin/imagenes.js` (sharp) recomprime los originales (portada 178 → 45 KB, técnico 311 → 88 KB) y genera variantes 400/640/960; `urgencias_srcset_tema()` arma srcset y sizes. Logo del header de 320 px a 104 px.
- **Caché:** `config/htaccess-cache.conf` (un año, immutable) agregado al `.htaccess` de Hostinger.
- Sin el script de emojis de WordPress.
- **Accesibilidad:** cinta de localidades a 3,56:1, enlace del pie subrayado, rótulo de WhatsApp de Contacto en blanco pleno.
- **Datos estructurados:** AutomotiveBusiness en todas, BreadcrumbList y FAQPage en las internas; preguntas del schema = preguntas visibles. Sin reseñas.
- Resultado (Lighthouse 12 desde la compu, antes de vaciar la CDN): accesibilidad y prácticas 100 en todo; compu 87–100; celular 82–97. La CDN de Hostinger todavía servía las fotos viejas y la caché de 7 días.
- SEO 66–69 es solo por el «no indexar» del modo revisión.
- Ojo para medir: el TBT varía mucho entre corridas en la misma compu; repetir antes de sacar conclusiones.
- Con la CDN vaciada, **PageSpeed oficial (Home, celular): 97 · 100 · 100 · 66**. Desde acá se mide con PageSpeed, no desde la compu.
- Últimos ajustes: todo el CSS en línea (`path` + `styles_inline_size_limit`, sin pedidos que bloqueen la pintura) y fuentes recortadas con `bin/fuentes.js` (Archivo 88 → 48 KB, Figtree 20 → 17 KB; nuevos nombres porque la caché es de un año).

## 17/12/2026 · Primera revisión en Hostinger
- Banner de cookies: Aceptar a la izquierda y Rechazar a la derecha.
- Placa del tema (`screenshot.png`, 1200 × 900) con el logo, para que se reconozca en Apariencia › Temas.
- Quiénes somos (Home, compu): foto más chica (36 %) y apaisada 16:10, para que se lean el logo y el nombre de la camioneta. En el celular no cambia.
  La primera subida no se vio: la regla general de fotos 5:4 tenía más especificidad (dos `:not()`); se corrigió sumando los mismos `:not()` a la regla nueva.
- Header: al bajar se achicaba a 64 px con el logo de 52 y quedaba pegado a los bordes. Ahora el logo tiene siempre 12 px arriba y abajo.
- Menú del celular: la burbuja de la página activa tiene aire a los costados (12 px).

## 17/12/2026 · Sitio en Hostinger con URL temporal
- Plan Business con SSH y WP-CLI 2.12 (PHP 8.3). Acceso por llave SSH propia de este proyecto.
- Sitio temporal creado por Juan Pablo en hPanel. Limpieza: usuario `admin` borrado (contenido reasignado a su usuario), plugins y temas de Hostinger fuera, entrada y página de ejemplo borradas.
- Ajustes: Buenos Aires, fecha en castellano, enlaces `/%postname%/`, sin indexar y modo revisión (`WP_ENVIRONMENT_TYPE` staging: no carga GA4 ni GTM).
- Tema, plugin y contenido subidos con `bin/empaquetar` + scp + seed. Las 15 páginas dan 200, la 404 anda, ninguna URL del sitio local.
- El plan bloquea `proc_open`: `wp config` y `wp plugin delete` fallan; se resolvió editando `wp-config.php` y borrando carpetas. Anotado en [subida-hostinger.md](subida-hostinger.md).

## 17/12/2026 · Preparación de la subida a Hostinger
- Juan Pablo revisó el editor: ninguna página con bloques no válidos. Fase 1 cerrada.
- `bin/empaquetar`: arma tema, plugin y contenido en `dist/` con `git archive` (solo lo commiteado; se niega si hay cambios sin commitear).
- Las imágenes del contenido pasan a rutas relativas a la raíz: el mismo contenido sirve en local, en la URL temporal y en el dominio real.
- Bug local corregido: la estructura de enlaces permanentes estaba guardada como `/C:/Program Files/Git/%postname%/` (Git Bash convierte los argumentos que empiezan con `/` en rutas de Windows). Las páginas andaban, las entradas no. Para pasarle rutas a WP-CLI desde Git Bash, mejor `bin/wp eval` con el valor dentro del PHP.
- Guía [subida-hostinger.md](subida-hostinger.md). Probado: el seed corre desde el zip extraído en otra carpeta.

## 17/12/2026 · Menú del celular, CTA final y footer
- Logo del header: ya no se deforma al cambiar el ancho. La fila flexible le sacaba ancho y mantenía el alto; ahora no se encoge (`flex: none`) y es siempre cuadrado. Medido de 320 a 1440 px.
- Menú del celular compacto: los 13 renglones (hasta Contacto) entran en 375 × 667 sin que los tape la barra fija. Las reglas del tema perdían contra las de WordPress (el relleno salía en 0 y en 8/16 px); ahora van con `.site-header` delante.
- CTA final de las páginas internas centrado: la regla general de títulos de `maqueta.css` le sacaba el `margin-inline: auto` al H2 de 16 caracteres.
- Footer: se quitó el enlace «Preferencias de cookies» (no era una página: reabría el banner). El banner sigue apareciendo hasta que la persona elige.
- Contacto: aire (preset 60) entre el título y las tarjetas.

## 17/12/2026 · Espejo de la maqueta (D-023)
- Capa `maqueta.css`: tamaños de letra, botones (54 px; 50 en el celular), márgenes de párrafo y de títulos, aire de secciones y cortes de pantalla iguales a la maqueta.
- Hallazgo: la regla de WordPress que anula el margen de los párrafos (`:root :where(.is-layout-flow) > *`, especificidad 0,1,0) le ganaba a `main p` (0,0,2). Se resolvió con una regla de la misma fuerza en theme.css, que va después; las reglas de componente siguen pisándola.
- Localidades rearmadas en el orden de la maqueta: Señales + Cómo trabajamos, Zonas, Por qué elegirnos + Garantía con reseña, 5 preguntas. Nuevos patrones sincronizados «Señales» y «Por qué elegirnos»; se quitó la tercera pregunta inventada de cada localidad.
- Reseñas con la inicial en un círculo, nombre y «Reseña en Google», como la maqueta.
- Servicios, Auxilio y Contacto: fondos alternados y aire de sección como la maqueta, foto del hero con su proporción en el celular, nota de horario en Auxilio, tarjetas de contacto con ícono en caja, formulario con los tamaños de la maqueta, redes en fila.
- Medición final (alto de cada sección, sitio frente a maqueta): en 375 y 768 px, todas las páginas a menos de 5 px; en 1440 px, iguales salvo las secciones con las excepciones de D-023. Restan la nota «Opcional: enlaces oficiales…» de la maqueta (es una anotación de diseño) y un desborde de la foto de Contacto en la maqueta, que no se copia.

## 17/12/2026 · Alineación general, hero de la Home y celular
- Regla de alineación en todo el sitio (D-022). Medido en Home, Servicios, Auxilio, Contacto y Funes a 1440 px: diferencia de 0 a 1 px entre el título y lo de al lado.
- En los héroes de página, las migas quedan arriba y el rótulo o la píldora del H1 tiene su lugar debajo (18 px de separación).
- H1 de la Home en dos renglones: clamp(2rem, 3.2vw, 2.8rem) (antes la segunda línea medía 796 px en una columna de 638). Menos aire entre el header y la píldora.
- Hero de la Home en el celular: píldora, título, texto y botones entran en la primera pantalla arriba de la barra fija, desde 360 × 640. La línea de marcas pasa debajo de los botones.
- Animaciones de entrada con red de seguridad: lo que está en pantalla al cargar se muestra aunque el observador no se dispare.

## 17/12/2026 · Más aire en imagen + texto y caché de estilos
- Los cambios de CSS no se veían en el navegador de Juan Pablo: el tema cargaba los estilos siempre con `?ver=0.1.0`. Ahora la versión de cada CSS y JS (tema y plugin) es la fecha de modificación del archivo, así el navegador y Cloudflare toman siempre la última.
- Nuevo espaciado `75` «Columnas» en theme.json: clamp(3rem, 7vw, 6.5rem). Se usa entre la foto y el texto en todas las secciones imagen + texto (antes 24 px) y en el hero con foto.
- El texto al lado de una foto tiene el mismo ancho máximo que el H2 (34rem).

## 17/12/2026 · Tercera revisión visual y auditoría de accesibilidad
- Imágenes de las secciones imagen + texto más chicas y alineadas con el H2 (D-021).
- Mismo espacio (preset 50) entre cada H2 y su párrafo o lista en todo el sitio; antes `.section-head > *` les sacaba el margen.
- Menú: línea roja bajo la página activa. Los enlaces del menú son personalizados y WordPress no los marcaba: un filtro del tema compara la ruta y suma `current-menu-item` y `aria-current="page"`.
- Auditoría con un script propio en las 16 URLs (contraste WCAG AA con el fondo real, letra mínima, un H1, orden de títulos, alt, enlaces y botones con nombre, campos con label, ids repetidos). Se corrigió: «Rosario y alrededores» (11,8 px → 12,8 px), «Se resuelve» en rojo (4,33:1 → rojo claro de la paleta) y el título de la ficha de llegada de las localidades (H3 → H2 con tamaño de H3). Resultado final: sin errores.

## 17/12/2026 · Segunda revisión visual
- Header: el nombre del sitio también lleva al inicio. Favicon con el logo (D-020).
- Home: columnas «Pasa / Complica / Se resuelve» con el mismo margen a cada lado de la línea; burbujas de localidades más chicas y separadas del párrafo; reseñas sin el margen derecho de más.
- Hero de páginas con foto: las migas van arriba y la imagen (más angosta, 38 %) arranca a la altura del H1 y termina con los botones.
- Contacto: más aire entre título, tarjetas y formulario; Instagram y Reseñas en Google uno debajo del otro.
- Menú del celular más compacto (entra completo); footer con los enlaces legales en columna.
- Con sesión iniciada, en el celular el header ya no deja ver contenido por encima (la barra de admin ahí no es fija).

## 17/12/2026 · Ajustes de la revisión visual de Juan Pablo
- Menú: «Localidades» tenía la flecha afuera de la burbuja y sin relleno izquierdo (así arma WordPress los submenús); ahora la flecha va adentro y la burbuja queda centrada, igual que el resto.
- Tarjetas: las grillas reservaban columnas vacías y no llegaban al borde. Ahora tienen tantas columnas como tarjetas (hasta 4), ocupan todo el ancho y bajan a una columna en el celular. Separación entre tarjetas: preset 60.
- Más aire: el espacio de sección pasa a clamp(4.5rem, 10vw, 8.5rem); la lista con tilde ya no queda pegada al título.
- Facebook fuera del sitio (D-018). Meta descripción desde la bajada de cada página (D-019). Nombre del sitio con mayúscula: «Urgencias de Baterías».
- Páginas recargadas con `bin/wp eval-file bin/seed-paginas.php actualizar`.

## 17/12/2026 · Plugin: medición, cookies, datos estructurados y redirecciones
- Scripts de Leo (GA4 `G-ZFBBB3CQZB` + GTM) tal como los entregó, precedidos por Consent Mode v2 en «denegado». Solo en producción (D-017).
- Banner de cookies propio: Aceptar y Rechazar con el mismo peso, elección guardada 6 meses, accesible con teclado, arriba de la barra del celular. Enlace «Preferencias de cookies» en el footer para cambiar la elección.
- Eventos `click_whatsapp` y `click_llamar` al dataLayer, con la página y dónde estaba el botón (header, barra o contenido).
- JSON-LD: AutomotiveBusiness con dirección, horario, zonas, pagos, marcas y redes; BreadcrumbList; FAQPage armado solo a partir de los bloques Detalles de cada página.
- Redirecciones 301 de `/auth/facebook/redirect` y `/auth/google/redirect` al inicio.
- Probado: redirecciones con curl, JSON-LD parseado (Funes: 3 preguntas), scripts ausentes en local y correctos forzando producción, banner en el celular.

**Pendiente:** títulos y descripciones para Google de cada página (estudio SEO, sección 4).

## 17/12/2026 · Páginas internas, localidades y formulario de WhatsApp
- Sin botones de contacto ni barra móvil en legales y 404, a pedido del cliente (D-016).
- 14 páginas cargadas desde el repo con `bin/seed-paginas.php` (D-015): Servicios, Auxilio, Contacto, las 8 localidades y las 3 legales. `bin/wp` usa el WP-CLI que trae LocalWP.
- Localidades: 3 patrones sincronizados (Cómo trabajamos, Garantía, CTA) con anulaciones; cada página cambia solo el título y el paso 3. Se sacaron de las localidades las preguntas genéricas (ahora están en Servicios) y se sumó una pregunta local por página.
- Legales convertidas automáticamente de la maqueta a bloques (títulos, párrafos, listas y la tabla de cookies).
- Plugin `urgencias-core` creado con su primer bloque: **formulario que abre WhatsApp** (bloque dinámico, JS sin dependencias, sin compilación). No guarda datos y manda el evento `form_whatsapp` al dataLayer.
- Estilos nuevos en `paginas.css`: hero de página, migas, listas con tilde, caja lateral, preguntas frecuentes con el bloque Detalles, comparativa descargada/agotada, tarjetas de contacto.
- PHPCS ahora revisa también `contenido/` y el script de carga: sin errores.
- Verificado en 1024 y 375 px: un solo H1 por página, sin desbordes, anulaciones funcionando y formulario armando el mensaje exacto de la maqueta.

**Pendiente:** abrir las páginas en el editor con sesión iniciada para confirmar que no hay avisos de bloque inválido.

## 17/12/2026 · Home
- La Home es la plantilla `front-page.html` armada con 10 patrones de sección (D-014). Textos literales de la maqueta; reseñas reales de Google en bloques Cita.
- Píldora de estado que pasa a «Fuera de horario · llamanos igual» fuera de 8 a 23 h, calculado con la hora de Argentina y no la del visitante.
- La foto del hero es el LCP: un filtro de `render_block` le saca el `loading="lazy"` y le pone `fetchpriority="high"` (marcada con la clase `is-lcp`).
- Animaciones de entrada con IntersectionObserver. El contenido solo se oculta si el JS marcó `<html class="js">`: sin JS se ve todo.
- Plantillas page, page-legal y 404.
- **Detalles corregidos en la verificación:** el header no entraba entre 980 y 1119 px (el botón de WhatsApp se oculta ahí; queda el flotante), la línea de marcas se partía en columnas en el celular (era flex) y los íconos de los diferenciales no quedaban centrados por especificidad CSS.
- Verificado en 1280, 1024 y 375 px, sin errores en consola y PHPCS limpio.

**Siguiente:** páginas internas (Servicios, Auxilio, Contacto) y las 8 localidades con patrones sincronizados.

## 17/12/2026 · Header, footer y CTAs fijos
- Sitio local en LocalWP (`urgencias-de-baterias.local`, WordPress 7.2, PHP 8.2) con el tema enlazado por junction.
- `WP_DEVELOPMENT_MODE = 'theme'` en el `wp-config.php` local: sin él, WordPress cachea la lista de patrones y los nuevos no aparecen. No va a producción.
- Estilos de elementos y botones en theme.json; variaciones Contorno, CTA con pulso y Banda destacada.
- Header sticky con Navegación del núcleo, submenú de localidades y menú móvil a pantalla completa desde 980 px.
- **Bug resuelto:** el `backdrop-filter` del header crea un nuevo bloque contenedor y encerraba el menú móvil (`position: fixed`) dentro del header. El desenfoque pasó a un `::before`.
- Footer de 4 columnas (2 en tablet), barra móvil WhatsApp + Llamar y WhatsApp flotante en escritorio.
- Verificado en 1280, 768 y 375 px.

**Confirmado por el cliente:** garantía de Sermat 12 meses y dirección Colombia 835, Rosario, que va también en el schema (D-013).

## 17/12/2026 · Inicio del desarrollo
- Repositorio público en GitHub.
- PHPCS con WordPress Coding Standards, usando el PHP y Composer que trae LocalWP (`bin/php`, `bin/composer`): no hace falta instalar PHP en Windows.
- Esqueleto del tema `urgencias`: theme.json v3 con el sistema visual completo, fuentes variables autoalojadas, foco visible y movimiento reducido. Pasa PHPCS sin errores.
- Marca: logo recortado para el header y favicon simplificado (D-011).
- El «logo vectorial» exportado de Canva no es vectorial: es el PNG incrustado dentro de un SVG. No aporta nitidez, así que no se usa.

**Siguiente:** crear el sitio en LocalWP, enlazar el tema y seguir con estilos de elementos y botones.

## 17/12/2026 · Cierre del diseño y preparación de la producción
- Análisis del sitio actual: una sola URL, dos GA4 + GTM, verificación de Search Console por meta, login sin uso.
- Revisión de la maqueta aprobada frente al estudio SEO y al plan de migración. Se detectaron: notas de Blocksy contra el plan de tema propio, Instagram distinto, Facebook ausente, bloques repetidos en las localidades y garantía de Sermat contradictoria (18 frente a 12 meses).
- Decisiones D-005 a D-010 (ver [decisiones.md](decisiones.md)).
- Paquete de producción: [produccion.md](produccion.md).
- Plan de migración actualizado: [migracion.md](migracion.md).
- Repositorio Git inicializado con README, CLAUDE.md y documentación.

**Pendiente del cliente:** scripts activos, enlaces oficiales de las marcas.
**Pendiente propio:** logo recortado, favicon simplificado e imagen Open Graph (Canva).

## Noviembre 2026 · Estudio SEO, plan de migración y maqueta
- Estudio de palabras clave y de cinco competidores.
- Plan de migración DonWeb → Hostinger.
- Maqueta HTML de 15 páginas, aprobada por el cliente.
