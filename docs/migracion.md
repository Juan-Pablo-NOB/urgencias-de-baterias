# Plan de migración · DonWeb → Hostinger

Versión de trabajo del plan (el original es `PLAN-MIGRACION-URGENCIAS-DE-BATERIAS.pdf`, privado). Se marca cada paso al completarlo.

**Plazos duros:** SitioSimple vence el **28/02/2027** · el dominio vence en DonWeb el **03/03/2027**.
**No dar de baja nada en DonWeb** hasta que el sitio funcione en Hostinger y el dominio esté transferido.

## Fase 0 · Requisitos previos (diciembre 2026)
- [ ] Respaldar textos, imágenes, datos de contacto y lista de URLs del sitio actual.
- [ ] Cuenta de Hostinger del titular del dominio + acceso compartido con rol Admin.

## Fase 1 · Desarrollo en local (diciembre a enero)
- [x] Sitio en LocalWP (`urgencias-de-baterias.local`).
- [x] Tema de bloques y plugin según [produccion.md](produccion.md), un commit por paso.
- [x] Contenido real, imágenes WebP, revisión de accesibilidad y móvil. Sitio espejo de la maqueta (D-023), revisado por Juan Pablo el 17/12/2026.

## Fase 2 · Subida a Hostinger (mediados de enero)
Paso a paso: [subida-hostinger.md](subida-hostinger.md). Paquetes: `bin/empaquetar`.

- [x] Nuevo sitio WordPress en el plan Business, con dominio temporal (17/12/2026).
- [x] Subir tema y plugin (zip) y el contenido: 5 patrones sincronizados y 14 páginas, todas responden 200.
- [ ] Revisión en la URL temporal: páginas, formulario de WhatsApp, botones, móvil, PageSpeed, **banner de cookies (aceptar y rechazar), Tag Assistant (GTM y GA4) y Rich Results Test (schema)**.

## Orden acordado (18/12/2026, D-027)
Se adelanta todo: no se espera a febrero.
1. ~~Cuenta de Leo~~: reemplazado por D-029, el dominio va a la cuenta de Juan Pablo.
2. Lanzamiento (Fase 3) desde DonWeb: Cloudflare + nameservers + dominio real conectado al plan de Juan Pablo.
3. Con el sitio ya andando en Cloudflare, transferencia (Fase 4): DonWeb da el código EPP → se carga en la cuenta de Juan Pablo → se paga y se le cobra a Leo (~US$ 10–15, incluye un año: el vencimiento pasa a 2028).
Así los nameservers ya son los de Cloudflare cuando cambia el registrador y el sitio no se corta.

## Fase 3 · Lanzamiento, cambio de DNS
- [x] Cloudflare: registro `A @` a 92.113.28.10 y `CNAME www` (18/12/2026). Proxy apagado por ahora (D-030).
- [x] Los registros de correo de DonWeb se copiaron tal cual en «Solo DNS». Leo no usa correo con el dominio: el 28/12/2026 se reemplazaron por «null MX» (`0 .`), SPF `-all` y DMARC `p=reject`, y se borraron `mail`, `mx1`, `ftp`, `autodiscover`, `autoconfig` y la clave DKIM. Si algún día quiere correo propio, hay que cambiar estos registros primero.
- [x] **Revisar los TXT de verificación** de la zona de DonWeb (`google-site-verification` y otros) y copiarlos a Cloudflare. Recomendado: verificar Search Console como propiedad de dominio por TXT; la meta del sitio viejo se pierde con la migración.
- [x] Cambiar en DonWeb los nameservers a los de Cloudflare.
- [x] Verificar la propagación en dnschecker.org.
- [x] Hostinger: dominio real conectado (renombra la carpeta a `~/domains/urgenciasdebaterias.com/`), URLs pasadas a https, SSL Let`s Encrypt de por vida (dominio + www), http y www redirigen con 301. Sin modo revisión y con indexación (18/12/2026).
- [x] Redirecciones 301: solo `/auth/facebook/redirect` y `/auth/google/redirect` → `/` (el sitio viejo tenía una sola URL). Revisar en Search Console si hay otras URLs indexadas.
- [x] Revisión final con el dominio real, con y sin `www`.
- [ ] Seguridad A+ (D-026): CSP con nonce en modo `Report-Only`, comprobar con Tag Assistant que las etiquetas de GTM de Leo no generan avisos y recién ahí pasarla a modo real. Hoy: nota A (securityheaders.com, 18/12/2026), limitada por `unsafe-inline`.

## Fase 4 · Transferencia del dominio (primera quincena de febrero, al menos 2 semanas antes del 03/03)
- [x] DonWeb: desactivar el bloqueo y pedir el código EPP (**no se guarda en el repo**). 18/12/2026.
- [x] Hostinger (cuenta de Juan Pablo, D-029): transferencia iniciada el 18/12/2026 (AR$ 20.699, incluye un año: vence 03/03/2028), manteniendo los nameservers de Cloudflare.
- [x] Transferencia completada el 24/12/2026 (registro oficial: registrador HOSTINGER operations, UAB).
- [x] Email de contacto del dominio verificado (28/12/2026, confirmado por Juan Pablo).
- [x] Nameservers de Cloudflare sin cambios, bloqueo de transferencia activo y vencimiento 03/03/2028 (comprobado el 28/12/2026).
- [ ] Activar la renovación automática en hPanel: el 28/12/2026 la lista de suscripciones muestra «Expira 2028-03-03», no «Renovación automática».

## Fase 5 · Cierre (finales de febrero)
- [ ] No renovar SitioSimple ni el dominio en DonWeb.
- [ ] Copias de seguridad en Hostinger, actualizaciones en WordPress y usuario Editor para el cliente.

## Fuera del sitio (tareas del cliente)
- [ ] (Recomendado) Registrar `urgenciasdebaterias.com.ar` en nic.ar a nombre de Leo, con su clave fiscal, y redirigirlo al `.com` con Cloudflare (301). El `.com` sigue siendo el principal. Al 18/12/2026 el RDAP de NIC Argentina lo da como no registrado.
- [ ] Renombrar el Perfil de Empresa de Google de «GarriBat» a **Urgencias de Baterías**.
- [ ] Mismo nombre y teléfono en Instagram, Facebook y directorios.

## Riesgo compartido
El hosting se comparte con otro sitio: mantener WordPress y plugins actualizados en los dos.
