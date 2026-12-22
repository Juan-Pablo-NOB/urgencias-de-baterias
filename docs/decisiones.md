# Registro de decisiones

Cada entrada: contexto, decisión y motivo. La más reciente arriba.

---

## D-023 · La maqueta manda: el sitio es su espejo (17/12/2026)
**Contexto:** el sitio se veía distinto de la maqueta aprobada, sobre todo en el celular: tamaños de letra fluidos de WordPress, los 24 px fijos que WordPress pone entre bloques, márgenes de párrafo anulados, cortes de columnas a 782 px y secciones de las localidades armadas con otro orden.
**Decisión:** el sitio copia la maqueta medida en el navegador (no el texto de sus reglas: en la maqueta varias reglas generales van después de las del celular y las pisan). Una capa propia, `assets/css/maqueta.css`, se carga última y usa los tamaños literales de la maqueta (es la excepción a «solo valores de theme.json»). Los cortes de pantalla son los de la maqueta: 960, 900, 860, 820, 700, 620 y 600 px. Las localidades, Servicios, Auxilio y Contacto tienen la misma estructura, el mismo orden y el mismo texto que la maqueta; se quitaron preguntas frecuentes que no estaban en ella.
**Excepciones (pedidos explícitos de Juan Pablo, solo en escritorio):** la regla de alineación (D-022), las fotos de imagen + texto al 40 % y 5:4 (D-021), el espacio «Columnas» entre foto y texto y el H1 de la Home en dos renglones.
**Cómo se verifica:** la maqueta se copia al tema (`_maqueta.html`, fuera de Git) y un script compara, sección por sección, alturas, márgenes, tamaños y textos en 375, 768 y 1440 px.
**Motivo:** pedido de Juan Pablo: la maqueta tiene que quedar idéntica, espejo.

## D-022 · Regla de alineación: lo del costado arranca a la altura del título (17/12/2026)
**Decisión:** en escritorio, en cualquier fila de columnas, lo que está al lado de un H1/H2 (foto, párrafo, recuadro) empieza a la misma altura que el título. El rótulo (eyebrow) o la píldora que va arriba del título sale de la columna (posición absoluta) y queda justo encima. Reemplaza la regla de D-021, que solo cubría las secciones con foto. En el celular todo sigue en una sola columna.
**Motivo:** pedido de Juan Pablo para todas las secciones de todas las páginas.

## D-021 · Imagen + texto: foto al 40 %, 5:4 y alineada con el H2 (17/12/2026)
**Decisión:** en todas las secciones de imagen y texto (fuera de los héroes) la foto ocupa el 40 % del ancho, con proporción 5:4, y su borde superior coincide con el del H2. Para lograrlo, en escritorio el rótulo (eyebrow) sale de la columna y queda justo encima del H2. Se aplica por CSS a cualquier columna con imagen, así que vale también para las secciones nuevas.
**Motivo:** pedido de Juan Pablo: las fotos quedaban enormes y arrancaban más arriba que el título.

## D-020 · Favicon con el logo completo (17/12/2026)
**Decisión:** el favicon es el logo achicado (32, 180 y 192 px, generados con System.Drawing de Windows), no una versión simplificada. Si se carga un Ícono del sitio en Ajustes, WordPress usa ese.
**Motivo:** pedido de Juan Pablo: aunque no se lea el texto, los colores y la forma del escudo identifican mejor la marca.

## D-019 · Descripción para Google = bajada de la maqueta (17/12/2026)
**Decisión:** el texto es el de la maqueta, sin reescribir desde el estudio SEO. La meta descripción de cada página es su primer párrafo «lead» (recortado a 160 caracteres sin partir palabras); el título es «Página – Urgencias de Baterías».
**Motivo:** pedido de Juan Pablo: la maqueta aprobada es la única fuente de texto. Si Leo edita la bajada, la descripción se actualiza sola.

## D-018 · Sin Facebook en el sitio (17/12/2026)
**Decisión:** se quita Facebook del footer, de Contacto y del schema (sameAs). Quedan Instagram y las reseñas de Google.
**Motivo:** pedido de Juan Pablo.

## D-017 · Medición solo en producción y consentimiento antes que los scripts (17/12/2026)
**Decisión:** los scripts de GA4 y GTM del cliente se imprimen solo cuando `wp_get_environment_type()` es `production` (en local y staging no cargan). Antes de ellos va el consentimiento por defecto en «denegado»; si la persona ya aceptó, se actualiza a «concedido» en el mismo paso. La verificación de Search Console por meta se conserva.
**Motivo:** las pruebas no ensucian las estadísticas de Leo, y GA4 no deja cookies hasta que la persona elige (Consent Mode v2 avanzado: sigue midiendo sin cookies si rechaza).

## D-016 · Sin botones de contacto en legales ni en la 404 (17/12/2026)
**Decisión:** las páginas legales y la de error 404 no llevan los botones de WhatsApp y Llamar, ni la barra fija del celular. El menú (con su botón de WhatsApp en escritorio) sigue igual.
**Motivo:** pedido del cliente: son páginas de consulta o de error, no de venta.

## D-015 · El contenido de las páginas es código y se carga con un script (17/12/2026)
**Contexto:** la Home vive en el tema (D-014), pero las otras 14 páginas tienen que ser páginas reales de WordPress para que Leo pueda editarlas.
**Decisión:** el texto de cada página está en `contenido/*.php` (con ayudantes que escriben bloques del núcleo) y `bin/seed-paginas.php` lo carga con WP-CLI: crea las páginas y los 3 patrones sincronizados de las localidades, con anulaciones para el nombre de cada una (D-008). Sin `actualizar` nunca pisa una página existente. Las localidades se generaron a partir de la maqueta para copiar el texto exacto.
**Motivo:** el contenido queda versionado y revisable en Git, el sitio se puede reconstruir desde cero en local o en Hostinger con un comando, y después de publicado se edita normalmente desde el editor.

## D-014 · La Home vive en el tema, no en la base de datos (17/12/2026)
**Decisión:** la portada es la plantilla `templates/front-page.html`, compuesta por patrones de sección (`patterns/hero-home.php`, `marcas.php`, `resenas.php`…). Los datos de contacto y las URLs salen de PHP; el texto queda en bloques editables.
**Motivo:** queda versionada en Git (el repo es parte del portfolio), se despliega con el tema sin exportar contenido, y sigue editable desde el Editor del sitio. Si el cliente la edita ahí, WordPress guarda su copia y el archivo queda como respaldo.

## D-013 · Garantía de Sermat y dirección confirmadas (17/12/2026)
**Decisión:** Sermat tiene 12 meses de garantía, como dice la maqueta (el sitio viejo decía 18). La dirección Colombia 835, Rosario se muestra en el footer y va en el schema `address`.
**Motivo:** confirmado por el cliente. La dirección coincide con la ficha de Google, y el nombre, la dirección y el teléfono iguales en todos lados (NAP) suman al SEO local.

## D-012 · Menú del núcleo y datos de contacto centralizados (17/12/2026)
**Decisión:** el header usa el bloque Navegación del núcleo (con su menú móvil y accesibilidad de teclado) en lugar de un menú propio en JS. Teléfono, WhatsApp, email, redes y dirección viven en `inc/contacto.php` y los patrones los leen de ahí.
**Motivo:** menos código propio que mantener y un solo lugar para cambiar un dato de contacto. La dirección del footer se mantiene como en la maqueta (ver D-013).

## D-011 · Favicon simplificado (17/12/2026)
**Contexto:** el escudo del logo tiene texto en arco y detalles que a 16–32 px se vuelven una mancha.
**Decisión:** favicon propio con los elementos reconocibles del logo (círculo rojo con aro blanco, batería y rayo turquesa), en SVG para navegadores modernos y PNG 512 para el ícono del sitio de WordPress.
**Motivo:** la pestaña del navegador y el acceso directo del celular son los lugares donde más se ve el ícono.

## D-010 · Banner de cookies propio con Consent Mode v2 (17/12/2026)
**Contexto:** el sitio usa GTM y GA4, y la maqueta tiene política de cookies.
**Decisión:** banner propio en el plugin (Aceptar y Rechazar con el mismo peso), consentimiento `denied` por defecto y `update` al aceptar.
**Motivo:** en Argentina (Ley 25.326) no hay una exigencia de banner como el RGPD, pero así la política es coherente y GA4 sigue midiendo con señales sin cookies. Un plugin como Complianz agrega peso y opciones que este sitio no necesita.

## D-009 · Scripts de seguimiento tal como los entregó el cliente (17/12/2026)
**Contexto:** el sitio actual carga dos GA4 (`G-ZFBBB3CQZB`, `G-9F0FPDSXQN`) y GTM (`GTM-MWG8GP4R`). El cliente entregó solo el primero y GTM, y no sabe cuáles están activos.
**Decisión:** insertar los del cliente sin cambios, desde el plugin, con los IDs en un único archivo.
**Motivo:** mantiene la medición igual que hoy. `G-9F0FPDSXQN` parece propio de la plataforma anterior. Si GTM también dispara GA4 hay doble conteo, pero ya ocurre en el sitio actual; se revisa con Tag Assistant cuando haya acceso a GTM.

## D-008 · Contenido común de las localidades en patrones sincronizados (17/12/2026)
**Contexto:** las 8 páginas de localidad repetían ~9 bloques casi idénticos; Google penaliza las páginas casi iguales.
**Decisión:** 3 patrones sincronizados cortos (Confianza y garantía, Cómo trabajamos, CTA localidad) con anulaciones para el nombre de la localidad. Las FAQ genéricas pasan a Servicios y «Señales de falla» queda solo en Auxilio.
**Motivo:** el texto propio de cada página pasa a ser mayoría y el contenido común se edita en un solo lugar.

## D-007 · Se mantienen las 8 páginas de localidad (17/12/2026)
**Motivo:** ningún competidor trabaja localidades (estudio SEO, sección 2). Cada página tiene un enfoque propio.

## D-006 · Nombre único «Urgencias de Baterías» e Instagram @urgenciasde.baterias (17/12/2026)
**Contexto:** la ficha de Google figura como «GarriBat» y la web enlazaba otra cuenta de Instagram.
**Motivo:** la coherencia de nombre, teléfono y enlaces (NAP) pesa en el SEO local. El cambio de la ficha de Google lo hace el cliente.

## D-005 · Tema de bloques y plugin propios (17/12/2026)
**Contexto:** la maqueta tenía notas para Blocksy.
**Decisión:** tema de bloques desde cero + plugin `urgencias-core`.
**Motivo:** control total del código, sin dependencias comerciales, mejor rendimiento y funcionalidad que sobrevive a un cambio de tema.

## D-004 · Formulario de contacto que abre WhatsApp (nov. 2026)
**Motivo:** el cliente atiende por WhatsApp; el mensaje llega completo y no se guardan datos personales en el servidor.

## D-003 · WhatsApp como CTA principal y rojo reservado (nov. 2026)
**Motivo:** en un servicio de urgencias la conversión es el contacto inmediato; un solo color de alto contraste guía la vista al CTA.

## D-002 · Fondo negro y paleta del logo (nov. 2026)
**Motivo:** el negro es la identidad del sitio actual y el cliente quiere conservarla; turquesa y rojo salen del logo.

## D-001 · Migración de DonWeb SitioSimple a WordPress en Hostinger (nov. 2026)
**Motivo:** el constructor no exporta contenido, no permite separar páginas con SEO propio ni controlar el código. Plazo duro: vencimiento del plan el 28/02/2027.

## D-024 · Rendimiento: sin desenfoque, CSS en línea y fuentes recortadas (17/12/2026)
**Decisión:** se quita el `backdrop-filter` del header y de la barra móvil (fondo casi opaco), todo el CSS va en línea en el `<head>`, las fotos se sirven con srcset y las fuentes se recortan a los pesos, anchos y caracteres que usa el sitio.
**Por qué:** el objetivo es 100 en PageSpeed. El desenfoque sumaba ~450 ms de bloqueo en celular; los 6 CSS externos bloqueaban la pintura; las fotos y la fuente de títulos eran lo más pesado de la carga.
**Costo:** el header pierde el efecto vidrio (sobre fondo oscuro casi no se nota); cada HTML pesa ~15 KB más comprimido porque el CSS no se cachea aparte; si Leo escribe un símbolo raro fuera del set, ese carácter sale con la fuente de respaldo.

## D-025 · Las URLs de las localidades quedan como «baterias-a-domicilio-X» (18/12/2026)
**Decisión:** no se cambian los slugs (`/baterias-a-domicilio-funes/`, etc.).
**Por qué:** Search Console del sitio viejo (12 meses) muestra que las búsquedas que traen gente son «baterias a domicilio rosario», «bateria a domicilio rosario», «cambio de bateria a domicilio» y «auxilio de baterias 24 hs». Nadie busca «urgencia de batería»: esa palabra ya está en el dominio como marca. El slug coincide con el título y el H1 de cada página.
**Nota:** varias búsquedas piden «24 horas». Leo atiende de 8 a 23 h, así que no se promete 24 h; si algún día atiende de noche, es la oportunidad. Los volúmenes son muy bajos (el sitio viejo era una sola página): señal, no estadística.
**Actualización 18/12/2026 (propiedad de dominio, 12 meses, incluye http y www):** «baterias rosario» 16 clics / 680 impresiones; «baterias a domicilio rosario» 9 / 932; «baterías a domicilio 24 horas rosario» 10 / 293; «baterias moura rosario» 5 / 691; «bateria para auto» 5 / 96. Confirma los slugs. Oportunidades: «24 horas» (no se promete, Leo atiende de 8 a 23 h) y «Moura Rosario» (posible página o sección propia de Moura más adelante).

## D-026 · Seguridad: cabeceras HTTP y WordPress endurecido (18/12/2026)
**Decisión:** el plugin envía en el front CSP, HSTS (un año, sin preload), X-Content-Type-Options, X-Frame-Options, Referrer-Policy, Permissions-Policy y COOP; quita la versión de WordPress, XML-RPC, el pingback, el listado de usuarios (`?author=` y REST para quien no edita) y el editor de archivos. `config/htaccess-seguridad.conf` cubre lo que no pasa por WordPress (sin listado de carpetas, xmlrpc.php y archivos sensibles bloqueados).
**Por qué:** pedido de Juan Pablo: el sitio tiene que ser seguro «como corresponde», sin plugins de seguridad de terceros.
**Costo / ojo:** la CSP permite scripts solo de Google (GA4, GTM, Ads) y Meta. **Si Leo suma en GTM una herramienta de otro dominio, hay que agregarlo en `urgencias_core_csp()`**, si no el navegador la bloquea. GTM y GA4 solo cargan en producción: la CSP con medición se comprueba el día del lanzamiento con Tag Assistant.

## D-027 · Dominio a nombre de Leo, hosting en el plan de Juan Pablo (18/12/2026)
**Decisión:** opción B. El dominio se transfiere a una cuenta de Hostinger de Leo (él paga el dominio); el sitio queda en el plan Business de Juan Pablo, que le cobra hosting y mantenimiento.
**Por qué:** el dominio es la identidad del negocio y tiene que ser del titular; no hace falta que Leo pague otro plan. Si algún día se independiza, se muda solo el hosting.
**Riesgo:** el plan se comparte con otro sitio (ver migracion.md).

## D-028 · Fotos del hero alternadas en las localidades (18/12/2026)
**Decisión:** el hero de cada localidad deja de usar la foto de Leo y alterna tres fotos de trabajo (auxilio con pinzas, colocación de batería y medición), sin repetir en la misma página la foto de la sección «ángulo». El alt nombra la localidad y describe la foto. La foto de Leo queda en Inicio y Quiénes somos.
**Por qué:** en la foto de Leo se reconoce el Monumento a la Bandera: en Funes o Roldán contradice el lugar y repetida en 8 páginas se ve igual en todas. Leo no tiene fotos propias de cada localidad.
**Pendiente:** si Leo consigue fotos reales trabajando en las localidades, reemplazan a estas (son mejores para el negocio y para Google).
**18/12/2026:** se le ofreció a Leo una foto distinta por localidad (Unsplash, licencia libre). Prefiere dejar sus fotos alternadas: no cambia el posicionamiento. Queda así.

## D-029 · El dominio queda en la cuenta de Juan Pablo (reemplaza a D-027) (18/12/2026)
**Decisión:** Leo pidió que el dominio quede a nombre de Juan Pablo, en su cuenta de Hostinger, y que le avise antes de cada renovación. Leo no crea cuenta.
**Por qué:** son amigos y ya se manejan así; Leo no quiere ocuparse de cuentas.
**Ojo:** la renovación queda a cargo de Juan Pablo: activar la renovación automática en hPanel y avisarle a Leo un mes antes del vencimiento.

## D-030 · Cloudflare solo como DNS por ahora (18/12/2026)
**Decisión:** el dominio usa los nameservers de Cloudflare, pero los registros quedan en «Solo DNS» (nube gris). El caché y la protección los da la CDN de Hostinger (hcdn).
**Por qué:** con dos CDN encadenadas hay que purgar caché en dos lugares, la renovación del SSL de Hostinger se complica y el beneficio para un sitio local chico es mínimo. Si aparece tráfico malicioso, se activa el proxy con SSL «Full (strict)» en un minuto.

## D-031 · Página «Baterías Moura en Rosario» (18/12/2026)
**Decisión:** nueva página `/baterias-moura-rosario/` (H1 «Baterías Moura en Rosario, a domicilio»): por qué Moura, las tres líneas (Estándar, EFB, AGM), el servicio a domicilio, cobertura, FAQ y CTA. Enlazada desde la tarjeta de Moura del Inicio, la de Servicios, el pie («Servicios») y la FAQ de las 8 localidades. No se agrega al menú principal para no tocar el diseño aprobado.
**Por qué:** Search Console (propiedad de dominio, 12 meses) muestra 691 impresiones para «baterias moura rosario» sin una página que responda esa búsqueda.
**Fuentes:** datos de la marca de moura.com.ar (fundación 1957, líneas, 18 meses de garantía, equipo original, ISO). Nada inventado: sin precios ni cifras de rendimiento.

## D-032 · Sin plugins de terceros: caché, login y medios en el plugin propio (18/12/2026)
**Decisión:** no se instalan plugins de caché, seguridad ni SEO. Lo que faltaba se resolvió en `urgencias-core`:
- **Caché de páginas** del servidor LiteSpeed de Hostinger, activada en `config/htaccess-cache.conf` para visitas sin sesión. `inc/rendimiento.php` la vacía en cada guardado (cabecera `X-LiteSpeed-Purge`). Con la sesión iniciada se separa con la cookie `_lscache_vary`. Respuesta del servidor: de ~0,30 s a ~0,18 s.
- **Límite de login:** 5 errores seguidos bloquean la IP 15 minutos.
- **Comentarios y pings cerrados:** el sitio no los muestra y solo entraba spam.
- **Fotos subidas a Medios:** sus tamaños se generan en WebP.
**Por qué:** SEO (meta, schema, sitemap), cabeceras de seguridad y cookies ya estaban hechos. Un plugin de caché o de seguridad duplicaría eso, sumaría peso y opciones que pueden romper la velocidad.
**Descartado:** LiteSpeed Cache, Wordfence, Yoast/Rank Math (duplican lo existente). Las copias de seguridad quedan a cargo de Hostinger y del repo.

## D-033 · Se saca el GA4 G-ZFBBB3CQZB (18/12/2026)
**Decisión:** el plugin deja de cargar gtag.js con `G-ZFBBB3CQZB`. La medición queda solo en GTM (`GTM-MWG8GP4R`), que ya incluye el GA4 activo `G-9F0FPDSXQN` y Google Ads (`AW-11357880590`). El Consent Mode v2 sigue igual: el `gtag()` del consentimiento escribe en el dataLayer que lee GTM.
**Por qué:** PageSpeed marcó errores de consola. `googletagmanager.com/gtag/js?id=G-ZFBBB3CQZB` responde 404, o sea que esa propiedad ya no existe y no medía nada. Además, es un script menos.

## D-034 · GTM con carga diferida (18/12/2026)
**Decisión:** GTM entra con la primera interacción (scroll, toque, tecla) o a los 6 s de cargada la página, lo que pase antes. El Consent Mode sigue cargando primero, en línea. Los eventos que se empujan antes quedan en el dataLayer y GTM los procesa al llegar.
**Por qué:** GTM y Google Ads eran lo único que bajaba el rendimiento (Total Blocking Time de 190 a 280 ms en PageSpeed). Lighthouse local en celular: de 78 a 99, con un TBT de 480 ms a 50–60 ms.
**Costo aceptado:** una visita que se va antes de 6 s sin tocar nada puede no registrarse en Analytics. Las conversiones no se pierden: WhatsApp abre en otra pestaña y la llamada abre el marcador, así que la página sigue viva cuando GTM procesa el evento.
**Verificado en producción:** al abrir la página no carga nada de Google; con scroll o a los 6 s entran GTM-MWG8GP4R, G-9F0FPDSXQN y AW-11357880590.
**Además:** las fotos de Inicio y Auxilio se recomprimieron (-7 KB cada una) y el logo del encabezado usa srcset 88/104 px.

## D-035 · Open Graph, canónica del Inicio y llms.txt (22/12/2026)
**Decisión:** se agregan en `urgencias-core`:
- **Open Graph** en todas las páginas: título, bajada y foto JPG de 1200 × 630 (`bin/imagenes-compartir.js`). La foto es la del técnico; en Moura, la batería.
- **URL canónica del Inicio:** WordPress no la pone cuando la portada es una plantilla del tema (D-014).
- **`/llms.txt`** generado al pedirlo, con los datos de contacto y las páginas publicadas (`inc/llms.php`).
**Por qué:** el negocio vive de WhatsApp y los enlaces se compartían sin vista previa. La canónica evita duplicados con `utm_`. `llms.txt` es barato, aunque su efecto no está demostrado.
**Descartado:** las correcciones automáticas del panel de Hostinger (cambian el sitio por fuera del repo) y activar su CDN: el sitio da 100 en PageSpeed sin ella. Esto corrige lo que decía D-030: hoy la caché la da LiteSpeed (D-032), no la CDN.

## D-036 · Título del Inicio con la búsqueda principal (22/12/2026)
**Decisión:** el título del Inicio pasa de «Urgencias de Baterías» a «Baterías a domicilio en Rosario | Urgencias de Baterías» (`inc/seo.php`). El H1 y el diseño no cambian.
**Por qué:** en Search Console, «baterias a domicilio rosario» tuvo 932 impresiones y 9 clics en 12 meses, y el título no nombraba ni el servicio ni la ciudad.
**A revisar:** clics y posición de esa búsqueda alrededor del 8/1/2027.
