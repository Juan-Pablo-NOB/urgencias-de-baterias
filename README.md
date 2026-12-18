# Urgencias de Baterías · Rediseño y migración a WordPress

Rediseño completo de [urgenciasdebaterias.com](https://urgenciasdebaterias.com/), un servicio de venta, colocación y auxilio de baterías a domicilio en Rosario (Santa Fe, Argentina), y migración desde un constructor cerrado (DonWeb SitioSimple) a WordPress en Hostinger con **tema de bloques y plugin desarrollados desde cero**.

> Estado: **publicado en https://urgenciasdebaterias.com** (18/12/2026, Hostinger + DNS en Cloudflare) · pendiente: transferencia del dominio desde DonWeb antes del 03/03/2027.

---

## El problema

El sitio original era una sola página armada con un constructor:

- Una única URL competía por todas las búsquedas a la vez y el H1 era solo el nombre de la marca: Google no sabía qué servicio se ofrecía ni dónde.
- No figuraban el horario ni las zonas de cobertura, datos críticos para un servicio de urgencias.
- Tenía formularios de login y registro que el negocio no usaba.
- El nombre de la marca no coincidía entre la web y el Perfil de Empresa de Google.
- La plataforma no permitía exportar el contenido ni controlar el código.

## La solución

- **Arquitectura SEO local:** 15 páginas (Inicio, Servicios, Auxilio, 8 localidades, Contacto y legales), cada una con su palabra clave principal, a partir de un estudio de palabras clave y de cinco competidores.
- **Conversión primero:** el objetivo es el contacto inmediato. WhatsApp es el CTA principal y es el único elemento en rojo; en móvil, barra fija con WhatsApp y Llamar.
- **Formulario que no envía emails:** arma el mensaje (auto, ubicación, síntoma) y abre WhatsApp con todo listo. No guarda datos personales en el servidor.
- **Páginas de localidad sin contenido duplicado:** cada una tiene su enfoque propio; el contenido común vive en patrones sincronizados con anulaciones por página.
- **Datos estructurados:** `AutomotiveBusiness` con área de servicio y horario, `FAQPage` generado desde los bloques Detalles y `BreadcrumbList`.
- **Privacidad:** banner de cookies propio con Google Consent Mode v2, sin plugins de terceros.

## Stack

| Capa | Tecnología |
|---|---|
| CMS | WordPress (Full Site Editing) |
| Tema | Tema de bloques propio: `theme.json`, plantillas, partes y patrones |
| Funcionalidad | Plugin propio `urgencias-core` (PHP + JS vanilla) |
| Calidad | PHPCS + WordPress Coding Standards, WCAG 2.1 AA |
| Entorno local | LocalWP |
| Hosting | Hostinger + Cloudflare (DNS, SSL y caché) |
| Medición | Google Tag Manager + GA4 con Consent Mode v2 |

Sin constructores visuales, sin temas comerciales, sin jQuery en el front y con fuentes autoalojadas.

## Estructura del repositorio

```
.
├── README.md                  ← este archivo
├── CLAUDE.md                  ← brief y reglas de código del proyecto
├── docs/
│   ├── produccion.md          ← sistema visual → theme.json, patrones, plantillas y plugin
│   ├── decisiones.md          ← registro de decisiones técnicas y de producto
│   ├── migracion.md           ← plan de migración DonWeb → Hostinger, paso a paso
│   ├── subida-hostinger.md    ← cómo instalar tema, plugin y contenido en Hostinger
│   └── bitacora.md            ← avance del proyecto, por fecha
├── Diseno/                    ← maqueta HTML aprobada (navegable)
├── Marca/                     ← logo y fotos del cliente
├── contenido/                 ← texto de las 14 páginas como código (bloques del núcleo)
├── bin/                       ← PHP, Composer y WP-CLI de LocalWP, carga de páginas y empaquetado
└── wp-content/
    ├── themes/urgencias/      ← tema de bloques
    └── plugins/urgencias-core/← plugin: medición, cookies, schema, redirecciones, formulario
```

## Proceso

1. **Análisis** del sitio actual y estudio SEO de palabras clave y competencia.
2. **Diseño** de la maqueta en HTML/CSS con el sistema visual (paleta del logo, Archivo + Figtree) y aprobación del cliente.
3. **Paquete de producción** ([docs/produccion.md](docs/produccion.md)): traducción del diseño a `theme.json`, patrones de bloques y responsabilidades entre tema y plugin.
4. **Desarrollo** en local con un commit por paso (ver el historial de Git).
5. **Migración** con URL temporal, cambio de DNS a Cloudflare, SSL y transferencia del dominio ([docs/migracion.md](docs/migracion.md)). Los paquetes salen de Git con `bin/empaquetar` ([docs/subida-hostinger.md](docs/subida-hostinger.md)).
6. **Mantenimiento**: caché de páginas, límite de login y medios en WebP dentro del plugin propio, sin plugins de terceros (D-032). Manual para editar el sitio: [docs/manual-de-uso.md](docs/manual-de-uso.md).

## Cómo correrlo en local

1. Crear en LocalWP el sitio `urgencias-de-baterias.local`.
2. Enlazar el tema y el plugin del repositorio a la instalación (PowerShell, una vez):
   ```powershell
   $wp = "$env:USERPROFILE\Local Sites\<carpeta-del-sitio>\app\public\wp-content"
   cmd /c mklink /J "$wp\themes\urgencias" "<repo>\wp-content\themes\urgencias"
   cmd /c mklink /J "$wp\plugins\urgencias-core" "<repo>\wp-content\plugins\urgencias-core"
   ```
3. En el `wp-config.php` local, agregar `define( 'WP_DEVELOPMENT_MODE', 'theme' );` para que WordPress no cachee los patrones mientras se desarrolla.
4. Activar el tema **Urgencias** y el plugin **Urgencias Core**.
5. Cargar las páginas y los patrones sincronizados (crea solo lo que falta):
   ```bash
   bin/wp eval-file bin/seed-paginas.php             # crea
   bin/wp eval-file bin/seed-paginas.php actualizar  # pisa con lo del repo
   ```
   `bin/wp` usa el WP-CLI de LocalWP; el puerto de MySQL del sitio se cambia con `LOCAL_MYSQL_PORT`.

### Calidad de código

Los scripts de `bin/` usan el PHP y el Composer que trae LocalWP, así que no hace falta instalar PHP aparte (Git Bash):

```bash
bin/composer install      # instala PHPCS + WordPress Coding Standards
bin/php vendor/bin/phpcs  # revisa tema, plugin y contenido
bin/php vendor/bin/phpcbf # corrige lo automático
```

---

Desarrollado por **Juan Pablo Righi** · [Tu Profesión Online](https://tuprofesiononline.com)
