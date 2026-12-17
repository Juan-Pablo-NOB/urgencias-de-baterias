# Bitácora del proyecto

La entrada más reciente arriba.

## 17/12/2026 · Header, footer y CTAs fijos
- Sitio local en LocalWP (`urgencias-de-baterias.local`, WordPress 7.2, PHP 8.2) con el tema enlazado por junction.
- `WP_DEVELOPMENT_MODE = 'theme'` en el `wp-config.php` local: sin él, WordPress cachea la lista de patrones y los nuevos no aparecen. No va a producción.
- Estilos de elementos y botones en theme.json; variaciones Contorno, CTA con pulso y Banda destacada.
- Header sticky con Navegación del núcleo, submenú de localidades y menú móvil a pantalla completa desde 980 px.
- **Bug resuelto:** el `backdrop-filter` del header crea un nuevo bloque contenedor y encerraba el menú móvil (`position: fixed`) dentro del header. El desenfoque pasó a un `::before`.
- Footer de 4 columnas (2 en tablet), barra móvil WhatsApp + Llamar y WhatsApp flotante en escritorio.
- Verificado en 1280, 768 y 375 px.

**A confirmar:** el footer de la maqueta muestra la dirección «Colombia 835, Rosario». Si es la misma que la ficha de Google, va también en el schema (D-012).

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

**Pendiente del cliente:** garantía de Sermat, scripts activos, enlaces oficiales de las marcas.
**Pendiente propio:** logo recortado, favicon simplificado e imagen Open Graph (Canva).

## Noviembre 2026 · Estudio SEO, plan de migración y maqueta
- Estudio de palabras clave y de cinco competidores.
- Plan de migración DonWeb → Hostinger.
- Maqueta HTML de 15 páginas, aprobada por el cliente.
