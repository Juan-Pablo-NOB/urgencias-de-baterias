# Urgencias de Baterías · urgenciasdebaterias.com

## Brief
Venta, colocación y auxilio de baterías a domicilio en Rosario y 8 localidades cercanas
(Alvear, Capitán Bermúdez, Funes, Granadero Baigorria, Ibarlucea, Pueblo Esther, Roldán,
Villa Gobernador Gálvez). Todos los días de 8 a 23 h. Marcas: Moura, Sermat, Pioneiro, con
garantía escrita. Pagos: crédito, débito, efectivo, transferencia. Retiro y reciclaje de la
batería usada. Cliente: Leo. Nombre de marca único: **Urgencias de Baterías**.

## Objetivo de conversión
Contacto inmediato: WhatsApp (principal, botón rojo) y llamada (secundario). El rojo
#E0262B es solo para el CTA principal. En móvil, barra fija inferior con ambos.

## Fuentes de verdad
- Diseño aprobado: `Diseno/Urgencias de Baterías la q va· Mockup de rediseño.html`
  (los comentarios que mencionan Blocksy o Spectra quedan sin efecto).
- Paquete de producción: `docs/produccion.md`
- Decisiones: `docs/decisiones.md` · Migración: `docs/migracion.md` · Avance: `docs/bitacora.md`

## Estructura
- `wp-content/themes/urgencias/` → tema de bloques (theme.json, templates, parts, patterns, assets)
- `wp-content/plugins/urgencias-core/` → schema, scripts GA/GTM, banner de cookies con Consent
  Mode v2, bloque form-whatsapp, eventos dataLayer, redirecciones
- Local: LocalWP `urgenciasdebaterias.local` (tema y plugin enlazados con junctions)
- Producción: Hostinger + Cloudflare

## Reglas de código
- Nada de constructores ni temas/plugins de maquetación de terceros.
- HTML semántico, un solo H1 por página, WCAG 2.1 AA (contraste, foco visible, teclado,
  prefers-reduced-motion), mobile-first.
- WordPress Coding Standards (PHPCS + WPCS). Escapar toda salida (esc_html, esc_attr, esc_url,
  wp_kses_post) y sanitizar toda entrada. Prefijo `urgencias_` en funciones, hooks y opciones.
- Solo valores de theme.json en estilos: nada de colores ni tamaños sueltos.
- Sin dependencias innecesarias: JS vanilla, sin jQuery en el front, fuentes autoalojadas.
- Nunca inventar reseñas, cifras ni datos del cliente.

## Documentación y Git (el repo es parte del portfolio)
- Un commit por paso que funciona, con Conventional Commits en español
  (`feat(tema): …`, `feat(plugin): …`, `content: …`, `docs: …`, `chore: …`).
- Cada decisión nueva va a `docs/decisiones.md`; cada sesión de trabajo suma una entrada
  en `docs/bitacora.md`. El README se mantiene al día con el estado del proyecto.
- Nunca commitear secretos, contraseñas, códigos EPP, datos de pago ni datos privados de
  terceros. Los materiales privados del cliente quedan fuera por `.gitignore`.
