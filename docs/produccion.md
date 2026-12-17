# Urgencias de Baterías · Paquete de producción

Traspaso del diseño aprobado al desarrollo en Code. Tema de bloques propio + plugin propio, sin constructores ni temas de terceros (nada de Blocksy ni Spectra: los comentarios de la maqueta que los nombran quedan sin efecto).

- **Diseño aprobado:** `Diseno/Urgencias de Baterías la q va· Mockup de rediseño.html` (15 páginas, navegación por hash).
- **SEO:** `Copy/Estudio-SEO-Urgencias-de-Baterias.pdf`.
- **Migración:** `PLAN-MIGRACION-URGENCIAS-DE-BATERIAS.pdf` + cambios de la sección 9 de este documento.
- **Fotos:** `Marca/*.webp` · **Logo:** `Marca/LogoUurgenciasDeBaterias.png` (500×500, provisorio, ver sección 8).
- **Fecha:** 17/12/2026.

---

## 1. Decisiones cerradas

| Tema | Decisión |
|---|---|
| Plataforma | Tema de bloques propio `urgencias` + plugin propio `urgencias-core` |
| Nombre de marca | **Urgencias de Baterías**, igual en la web, en Google y en los directorios |
| Instagram | `https://www.instagram.com/urgenciasde.baterias/` |
| Facebook | `https://www.facebook.com/profile.php?id=61555695550427` (falta en la maqueta: se agrega al footer) |
| Reseñas | `https://www.google.com/maps?cid=8244598756776345452` |
| Teléfono / WhatsApp | +54 9 341 311-3112 · `tel:+5493413113112` · `https://wa.me/5493413113112` |
| Email | garribatrosario@gmail.com |
| Horario | Todos los días, de 8 a 23 h, feriados incluidos |
| Páginas | Las 15 de la maqueta, sin página madre (URLs cortas) |
| Localidades | Se mantienen las 8, diferenciadas (sección 4.3) |
| Scripts | Los de Leo tal como están (sección 6.2) |
| Cookies | Banner propio en el plugin con Consent Mode v2. Sin Complianz (sección 6.3) |

### Dato a confirmar con Leo antes de publicar

- ~~Garantía de Sermat~~ → **confirmado: 12 meses**, como en la maqueta (17/12/2026).
- ~~Dirección~~ → **confirmado: Colombia 835, Rosario**, la misma de la ficha de Google (17/12/2026).
- **Enlaces oficiales de Moura, Sermat y Pioneiro** (opcional, marcado en la maqueta).

---

## 2. Sistema visual → `theme.json`

Fondo negro por identidad del sitio actual. Turquesa y rojo salen del logo; el rojo queda reservado al CTA principal.

### 2.1 Paleta (`settings.color.palette`)

| slug | Nombre | Hex | Uso |
|---|---|---|---|
| `base` | Negro | `#050607` | Fondo general |
| `surface` | Superficie | `#111517` | Tarjetas y bandas alternas |
| `contrast` | Tinta | `#F1F5F5` | Texto y titulares |
| `muted` | Apagado | `#9CA9AD` | Texto secundario (AA sobre negro, ≈ 8:1) |
| `line` | Borde | `#232A2D` | Bordes y divisores |
| `brand` | Turquesa | `#18A7BC` | Íconos y acentos (no para texto chico) |
| `brand-light` | Turquesa claro | `#5FD3E3` | Enlaces y texto destacado sobre negro |
| `brand-soft` | Turquesa profundo | `#0E2A30` | Fondo de íconos y chips |
| `night` | Noche | `#0A1C21` | Bandas destacadas |
| `cta` | Rojo | `#E0262B` | **Solo** CTA principal (blanco encima: 4,6:1) |
| `cta-hover` | Rojo oscuro | `#BF1C21` | Hover del CTA |

Desactivar `defaultPalette`, `defaultGradients`, `custom` (colores sueltos) y `customDuotone` para que el editor no salga de la paleta.

### 2.2 Tipografías (autoalojadas en `assets/fonts/`, woff2)

| slug | Familia | Uso | Nota |
|---|---|---|---|
| `heading` | Archivo (variable, ejes `wdth` 100–125 y `wght` 500–800) | Titulares | `fontStretch: "100% 125%"` en el `fontFace`; titulares a 118 %, chips de garantía a 120 % |
| `body` | Figtree (400, 500, 600, 700) | Cuerpo | Base 17 px, interlineado 1,6 |

### 2.3 Tamaños fluidos (`settings.typography.fontSizes`, `fluid: true`)

| slug | min | max | Uso |
|---|---|---|---|
| `x-small` | 0.8rem | 0.8rem | Eyebrow (mayúsculas, tracking 0.12em) |
| `small` | 0.88rem | 0.92rem | Notas, migas |
| `medium` | 1.0625rem | 1.0625rem | Cuerpo |
| `lead` | 1.05rem | 1.22rem | Bajadas |
| `large` | 1.18rem | 1.18rem | H3 |
| `x-large` | 1.7rem | 2.6rem | H2 |
| `xx-large` | 2.3rem | 4.4rem | H1 |

### 2.4 Espaciado y layout

- `layout.contentSize`: `760px` · `layout.wideSize`: `1160px`.
- `spacing.spacingSizes`: `20` 0.5rem · `30` 0.75rem · `40` 1rem · `50` 1.5rem · `60` clamp(1.5rem,3vw,2.5rem) · `70` clamp(2.5rem,5vw,4.5rem) · `80` clamp(4rem,9vw,7rem) (padding de sección).
- `styles.spacing.padding` lateral (gutter): clamp(18px,4vw,32px) con `useRootPaddingAwareAlignments: true`.
- Radios (custom): `radius` 18px · `radius-sm` 10px · botones 999px.
- Sombra (`settings.shadow.presets`): `card` = `0 1px 2px rgba(0,0,0,.4), 0 14px 34px rgba(0,0,0,.55)`.

### 2.5 Elementos y botones (`styles.elements` / `styles.blocks`)

- `link`: `brand-light`, subrayado con offset 3px; hover `contrast`.
- `h1–h3`: familia `heading`, `line-height` 1.08, `letter-spacing` -0.01em, `text-wrap: balance` (CSS).
- `button` (estilo por defecto = **primario**): fondo `cta`, texto blanco, alto mínimo 54px, padding 0 26px, radio 999px, peso 700; hover `cta-hover` + `translateY(-2px)`.
- Variación de bloque `core/button` → **`ghost`**: borde 2px `contrast`, fondo transparente; hover fondo blanco, texto `#0E1619`.
- Variación **`pulse`** (CSS propio): anillo animado del CTA, con `prefers-reduced-motion: reduce` desactivado.
- Focus visible global: `outline: 3px solid var(--wp--preset--color--brand); outline-offset: 3px`.

---

## 3. Plantillas y partes

| Archivo | Contenido |
|---|---|
| `parts/header.html` | Logo, Navegación (submenú «Localidades» con enlace personalizado `#`), botón WhatsApp. Sticky + desenfoque por CSS |
| `parts/footer.html` | 4 columnas: marca + texto, páginas, localidades, contacto + redes (Instagram, Facebook, reseñas) + legales. Año dinámico (no fijo como hoy: «2025») |
| `parts/barra-movil.html` | Barra fija inferior en móvil: WhatsApp (rojo) + Llamar (ghost). Va en todas las plantillas **menos legales y 404** (D-016) |
| `templates/front-page.html` | Home |
| `templates/page.html` | Páginas internas con hero de página + migas |
| `templates/page-legal.html` | Legales: ancho de contenido, sin CTAs grandes |
| `templates/404.html` | Mensaje breve + enlaces a Inicio, Servicios y Contacto, **sin botones de contacto** (D-016) |
| `templates/index.html` | Respaldo obligatorio |
| `templates/single.html` / `archive.html` | Para el blog futuro (sección 6 del estudio SEO); se dejan mínimos ahora |

Migas: con `core/post-title` + enlace a Inicio en el patrón de hero (son siempre de dos niveles; no hace falta un bloque de migas).

---

## 4. Patrones

### 4.1 Patrones de sección (no sincronizados, en `patterns/`)

| Archivo | Sección de la maqueta | Bloques del núcleo | Extra |
|---|---|---|---|
| `hero-home.php` | Hero de la Home | Portada o Grupo, Encabezado H1, Párrafo, Botones | Línea animada: CSS |
| `hero-pagina.php` | Hero de páginas internas | Grupo, Párrafo (migas), H1, Párrafo, Botones | — |
| `pasos.php` | «Cambio de batería a domicilio en tres pasos» | Columnas, Encabezado, Párrafo | Línea de progreso: CSS + clase `is-in` |
| `servicios-resumen.php` | Tarjetas de servicios | Cuadrícula (Grupo grid), Grupo, Imagen, Encabezado, Párrafo | — |
| `marcas.php` | Moura · Sermat · Pioneiro | Grupo grid, Imagen 16:10, Encabezado, Párrafo | — |
| `por-que-elegirnos.php` | Diferenciales | Grupo grid, Encabezado, Párrafo | Íconos SVG (sección 7) |
| `cobertura.php` | Localidades: chips + cinta | Grupo, Botones o Enlaces | Cinta en movimiento: CSS |
| `resenas.php` | «Lo que dicen nuestros clientes» | Grupo grid, Cita | Estrellas: SVG |
| `faq.php` | Preguntas frecuentes | **Detalles** (uno por pregunta) | Schema FAQPage lo arma el plugin |
| `versus.php` | Batería descargada / agotada (Auxilio) | Columnas, Encabezado, Párrafo | Medidores animados: CSS |
| `contacto-tarjetas.php` | Tarjetas WhatsApp / Teléfono / Email | Grupo grid, Grupo con enlace | — |
| `contacto-info.php` | Horario · Localidades · Pagos | Columnas | — |
| `cta-final.php` | «¿Necesitás una batería ahora?» | Grupo (fondo `night`), Encabezado, Párrafo, Botones | — |

### 4.2 Patrones sincronizados (se crean como `wp_block` y se insertan en las páginas)

Los bloques repetidos se reemplazan por **patrones sincronizados cortos con overrides** (WP 6.6+: «Habilitar anulaciones» en Encabezado, Párrafo y Botones), así se edita el texto común una sola vez y se cambia solo el nombre de la localidad.

| Patrón | Reemplaza | Contenido (corto) | Override por página |
|---|---|---|---|
| **Confianza y garantía** | «Señales de que tu batería está por fallar» + «Por qué elegirnos en X» + «Baterías con garantía escrita y todos los medios de pago» | Tres líneas: Moura 18 meses · Sermat 12 meses · Pioneiro 12 meses (EFB) · los 4 medios de pago · retiro y reciclaje. Enlace «Ver el detalle en Servicios» | Título («Garantía escrita en Funes») |
| **Cómo trabajamos** | «Cómo trabajamos en X» (3 pasos idénticos) | Los 3 pasos | Paso 3 («Viajamos hasta Funes…») |
| **CTA localidad** | «¿Necesitás baterías a domicilio en X?» | Texto + botones WhatsApp/Llamar | Título |

### 4.3 Qué queda único en cada localidad

Para que las 8 páginas no se parezcan entre sí, cada una conserva:

1. Hero con su intro propia y «Cuánto tardamos en llegar a X».
2. Su ángulo («Lo típico en X»): cochera en Funes, viajeros en Roldán, flotas en VGG, costa y lancha en Pueblo Esther, salida del trabajo en Alvear, prevención en Baigorria, vehículos grandes en Bermúdez, quintas y barrios privados en Ibarlucea.
3. La caja de zona con su consejo (guardia, ruta, ubicación exacta, parques industriales, etc.).
4. Una reseña distinta (ya están repartidas en la maqueta).
5. **FAQ solo local:** se sacan de las localidades las preguntas genéricas («¿Qué batería me conviene?», «¿Cómo pago?», «¿Atienden fines de semana?»), que ya están en Servicios. Cada página queda con 2–3 preguntas propias de su ángulo. Hay que escribir 1 pregunta nueva por localidad para compensar.
6. «Señales de que tu batería está por fallar» se elimina de las localidades; queda una sola vez en **Auxilio**, que es su lugar natural.

Resultado: cada localidad baja de ~9 bloques repetidos a 3 patrones sincronizados cortos, y el texto propio pasa a ser la mayoría.

---

## 5. Páginas y SEO on-page

| Página | URL | H1 | Plantilla |
|---|---|---|---|
| Inicio | `/` | Baterías a domicilio en Rosario y alrededores | front-page |
| Servicios | `/cambio-de-bateria-a-domicilio/` | Cambio de batería a domicilio en Rosario y alrededores | page |
| Auxilio | `/auxilio-de-bateria-rosario/` | Auxilio de batería en Rosario y alrededores | page |
| Alvear | `/baterias-a-domicilio-alvear/` | Baterías a domicilio en Alvear | page |
| Capitán Bermúdez | `/baterias-a-domicilio-capitan-bermudez/` | … en Capitán Bermúdez | page |
| Funes | `/baterias-a-domicilio-funes/` | … en Funes | page |
| Granadero Baigorria | `/baterias-a-domicilio-granadero-baigorria/` | … en Granadero Baigorria | page |
| Ibarlucea | `/baterias-a-domicilio-ibarlucea/` | … en Ibarlucea | page |
| Pueblo Esther | `/baterias-a-domicilio-pueblo-esther/` | … en Pueblo Esther | page |
| Roldán | `/baterias-a-domicilio-roldan/` | … en Roldán | page |
| Villa Gobernador Gálvez | `/baterias-a-domicilio-villa-gobernador-galvez/` | … en Villa Gobernador Gálvez | page |
| Contacto | `/contacto/` | Batería urgente en Rosario y alrededores: escribinos y vamos | page |
| Privacidad | `/politica-de-privacidad/` | — | page-legal |
| Cookies | `/politica-de-cookies/` | — | page-legal |
| Términos | `/terminos-y-condiciones/` | — | page-legal |

- Title y meta description de cada página según el estudio SEO (sección 4). Se cargan con el plugin (campo propio en la barra lateral del editor), sin plugin SEO de terceros, o con Yoast/Rank Math si preferís el sitemap ya hecho: **decisión de producción**, no de diseño.
- Alt de Pioneiro: «Batería Pioneiro» (hoy dice «Volta»).
- Imágenes: ya están en WebP; se suben con su `width`/`height` y la del hero con `fetchpriority="high"` y sin `loading="lazy"`.

---

## 6. Plugin `urgencias-core`

### 6.1 Datos estructurados

- **`AutomotiveBusiness`** en todas las páginas: `name` «Urgencias de Baterías», `telephone`, `email`, `url`, `logo`, `image`, `openingHoursSpecification` (lunes a domingo, 08:00–23:00), `paymentAccepted` («Tarjeta de crédito, Tarjeta de débito, Efectivo, Transferencia bancaria»), `areaServed` (Rosario + las 8 localidades como `City`), `sameAs` (Instagram, Facebook, Google Maps). `address` con Colombia 835, Rosario (S2000, Santa Fe, AR), igual que en la ficha de Google y en el footer.
- **`FAQPage`** generado automáticamente a partir de los bloques Detalles de cada página (resumen = pregunta, contenido = respuesta). Así no se carga la FAQ dos veces.
- **`BreadcrumbList`** de dos niveles en las páginas internas.

### 6.2 Scripts de seguimiento

Se insertan **exactamente** los de `Marca/Leo script.txt`, desde el plugin (no en el tema, para que sobrevivan a un cambio de tema):

- `wp_head` (prioridad 1): gtag.js con `G-ZFBBB3CQZB` + GTM `GTM-MWG8GP4R`.
- `wp_body_open`: el `<noscript>` de GTM.
- IDs como constantes en un solo archivo, para cambiarlos en una línea cuando Leo confirme.

Notas:
- `G-9F0FPDSXQN` aparece en el sitio actual pero no en el script de Leo: casi seguro es de SitioSimple y desaparece con la migración. No afecta.
- Si dentro del GTM hay una etiqueta GA4 con `G-ZFBBB3CQZB`, las visitas se cuentan dos veces. **Hoy ya pasa lo mismo en el sitio actual**, así que la migración no cambia los números. Revisarlo con Tag Assistant cuando Leo dé acceso a GTM.
- Eventos al `dataLayer` (los configura quien maneje GTM): `click_whatsapp`, `click_llamar`, `form_whatsapp` (con la localidad de la página como parámetro).

### 6.3 Banner de cookies

- Banner propio, liviano (sin dependencias), con **Aceptar** y **Rechazar** del mismo peso visual y enlace a `/politica-de-cookies/`. La elección se guarda 6 meses.
- **Consent Mode v2**: `gtag('consent','default', {...})` en `denied` antes de cargar gtag y GTM; al aceptar, `update` a `granted`. En modo avanzado GA4 sigue enviando señales sin cookies si el usuario rechaza.
- En Argentina (Ley 25.326) no hay una norma que exija banner de cookies como el RGPD europeo; con esto quedás cubierto igual y con la política de cookies coherente. No hace falta Complianz.
- Accesible: foco al abrir, operable con teclado, no tapa la barra móvil de CTAs.

### 6.4 Formulario que abre WhatsApp

- Bloque dinámico `urgencias/form-whatsapp` (render en PHP + JS de vista), así el cliente no puede romper el HTML desde el editor.
- Campos: marca y modelo, año, ubicación, síntoma (select). Arma el mensaje y abre `wa.me` con el texto codificado. No envía email ni guarda datos (no hay datos personales en el servidor).

### 6.5 Redirecciones 301

El sitio actual tiene una sola URL (`/`) más anclas, que no se redirigen del lado del servidor. Solo hace falta:
- `/auth/facebook/redirect` y `/auth/google/redirect` → `/` (rutas del login de SitioSimple que Google pudo haber indexado).
- Revisar en Search Console (antes de la migración) si aparece alguna otra URL indexada.

### 6.6 Qué queda en el tema y qué en el plugin

| Tema `urgencias` | Plugin `urgencias-core` |
|---|---|
| theme.json, plantillas, partes, patrones, CSS de animaciones, íconos SVG, variaciones de botón, barra móvil | Schema, scripts, banner de cookies, bloque de formulario, eventos de dataLayer, redirecciones, title/meta (si no se usa plugin SEO) |

---

## 7. Íconos

Un solo estilo: trazo 1,8, extremos redondeados, 24×24, `stroke: currentColor`, sin relleno (como en la maqueta). Van en un sprite SVG en `assets/icons.svg` y se insertan desde los patrones. Sin librerías de íconos.

---

## 8. Logo y archivos de marca

El PNG actual (500×500, con margen) sirve para el header una vez recortado al borde del círculo. Lo que falta hacerlo en Canva:

| Archivo | Medidas | Formato | Detalle |
|---|---|---|---|
| Logo principal | 1000×1000 px | PNG con fondo transparente | Recortado al borde del círculo, sin margen |
| Logo vectorial (si tenés Canva Pro) | — | SVG | Mismo diseño; mejora la nitidez y el peso |
| Ícono del sitio (favicon) | 512×512 px | PNG con fondo transparente | **Versión simplificada**: el escudo completo es ilegible a 16–32 px. Proponé solo la pinza sobre la batería, o la pinza dentro del círculo rojo, sin texto |
| Imagen para compartir (Open Graph) | 1200×630 px | JPG | Logo centrado sobre fondo negro `#050607`, con «Baterías a domicilio en Rosario» |

---

## 9. Cambios al plan de migración

- **Paso 11 (Cloudflare):** además de no copiar MX/SPF/DKIM, **revisá los TXT de verificación** de la zona de DonWeb (`google-site-verification` y cualquier otro) y copialos a Cloudflare. El sitio actual verifica Search Console con una meta `google-site-verification`, que se pierde al cambiar de sitio: o se copia esa meta al tema nuevo desde el plugin, o se verifica la propiedad de dominio por TXT (recomendado: sobrevive a cualquier cambio de hosting).
- **Paso 15 (301):** se reduce a las dos rutas de la sección 6.5.
- **Paso 10 (revisión en la URL temporal):** sumar banner de cookies (aceptar y rechazar), Tag Assistant (GTM y GA4 disparando) y Rich Results Test (schema).
- **Fuera del sitio (para Leo):** renombrar el Perfil de Empresa de Google de «GarriBat – …» a **Urgencias de Baterías**, y revisar que Instagram, Facebook y directorios usen el mismo nombre y teléfono.

---

## 10. Texto para el `CLAUDE.md` del proyecto

```markdown
# Urgencias de Baterías · urgenciasdebaterias.com

## Brief
Venta, colocación y auxilio de baterías a domicilio en Rosario y 8 localidades cercanas
(Alvear, Capitán Bermúdez, Funes, Granadero Baigorria, Ibarlucea, Pueblo Esther, Roldán,
Villa Gobernador Gálvez). Todos los días de 8 a 23 h. Marcas: Moura, Sermat, Pioneiro, con
garantía escrita. Pagos: crédito, débito, efectivo, transferencia. Retiro y reciclaje de la
batería usada. Cliente: Leo.

## Objetivo de conversión
Contacto inmediato: WhatsApp (principal, botón rojo) y llamada (secundario). El rojo
#E0262B es solo para el CTA principal. En móvil, barra fija inferior con ambos.

## Diseño aprobado
Diseno/Urgencias de Baterías la q va· Mockup de rediseño.html
Paquete de producción: docs/produccion.md

## Estructura
- wp-content/themes/urgencias/   → tema de bloques (theme.json, templates, parts, patterns, assets)
- wp-content/plugins/urgencias-core/ → schema, scripts GA/GTM, banner de cookies con Consent Mode v2,
  bloque form-whatsapp, eventos dataLayer, redirecciones
- Local: LocalWP urgenciasdebaterias.local · Producción: Hostinger + Cloudflare

## Reglas de código
- Nada de constructores ni temas/plugins de maquetación de terceros (ni Blocksy ni Spectra).
- HTML semántico, un solo H1 por página, WCAG 2.1 AA (contraste, foco visible, teclado,
  prefers-reduced-motion), mobile-first.
- WordPress Coding Standards (PHPCS + WPCS). Escapar toda salida (esc_html, esc_attr, esc_url,
  wp_kses_post) y sanitizar toda entrada. Prefijo `urgencias_` en funciones, hooks y opciones.
- Solo valores de theme.json en estilos: nada de colores ni tamaños sueltos.
- Sin dependencias innecesarias: JS vanilla, sin jQuery en el front, fuentes autoalojadas.
- Nunca inventar reseñas, cifras ni datos del cliente.
- Un commit por cada paso que funciona.
```

---

## 11. Orden de construcción (un commit por paso)

1. `chore`: LocalWP + repositorio Git + `.gitignore` + PHPCS/WPCS.
2. `feat(tema)`: esqueleto del tema (`style.css`, `functions.php`, `theme.json` con paleta, fuentes autoalojadas, tamaños, espaciado, layout).
3. `feat(tema)`: estilos de elementos, botones (primario, ghost, pulse) y foco visible.
4. `feat(tema)`: header + navegación con submenú de localidades + menú móvil.
5. `feat(tema)`: footer + barra móvil de CTAs.
6. `feat(tema)`: plantillas (front-page, page, page-legal, 404, index, single, archive).
7. `feat(tema)`: patrones de sección (4.1) + sprite de íconos + CSS de animaciones.
8. `feat(plugin)`: esqueleto `urgencias-core` + scripts GA/GTM + banner de cookies con Consent Mode v2.
9. `feat(plugin)`: bloque `form-whatsapp` + eventos dataLayer.
10. `feat(plugin)`: schema AutomotiveBusiness, FAQPage y BreadcrumbList.
11. `feat(plugin)`: redirecciones 301 + title/meta (o configuración del plugin SEO elegido).
12. `content`: patrones sincronizados (4.2) + Home, Servicios, Auxilio, Contacto.
13. `content`: las 8 localidades con su contenido único (4.3) y FAQ local.
14. `content`: legales (privacidad, cookies, términos) + logo, favicon y Open Graph.
15. `chore`: revisión final (Lighthouse móvil: LCP < 2,5 s, INP < 200 ms; axe; Rich Results Test; Tag Assistant) y zip del tema y del plugin para Hostinger.
