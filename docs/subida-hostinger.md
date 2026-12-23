# Subida a Hostinger · paso a paso (Fase 2)

Guía para dejar el sitio funcionando en Hostinger con la **URL temporal**, revisarlo y recién después pasar al dominio real ([migracion.md](migracion.md), Fase 3).
El sitio viejo de DonWeb sigue online todo este tiempo: nada de esto lo toca.

## Qué hace falta
- Acceso a la cuenta de Hostinger del titular, con rol Admin.
- **SSH habilitado** en el plan (hPanel › Avanzado › Acceso SSH). Los planes compartidos Premium y Business lo traen, y WP-CLI ya viene instalado. Si el plan no tiene SSH, frenar acá y avisar: el contenido se carga de otra forma.
- Los tres paquetes, que se arman con `bin/empaquetar` desde el último commit:
  - `dist/urgencias.zip` → tema
  - `dist/urgencias-core.zip` → plugin
  - `dist/urgencias-contenido.zip` → páginas y patrones (se cargan con WP-CLI)

Las contraseñas (WordPress, SSH, base de datos) las elige y guarda el titular o Juan Pablo en su gestor: **nunca van al repo ni al chat**.

## Lo que aprendimos en la primera subida (17/12/2026)
- Hostinger crea WordPress solo: usuario `admin` con contraseña al azar, tema «Ipsum» y cuatro plugins propios. Se entra con el botón **Panel de administración** de hPanel (sin contraseña), se crea un usuario propio y después `wp user delete 1 --reassign=<ID nuevo> --yes`.
- El plan tiene `proc_open` deshabilitado: **`wp config` y `wp plugin delete` no funcionan**. El modo revisión se agrega editando `wp-config.php` (sed o Administrador de archivos) y los plugins se borran eliminando su carpeta después de desactivarlos.
- Hostinger pone **el dominio temporal como título del sitio**: hay que cambiarlo (`wp option update blogname "Urgencias de Baterías"`), si no aparece en la pestaña y en Google.
- En el dominio temporal Hostinger bloquea a Googlebot por `robots.txt`: la Prueba de resultados enriquecidos falla por URL. Se prueba pegando el código fuente (pestaña CÓDIGO).
- Los plugins `hostinger-preview-domain` y `hostinger-auto-updates` son must-use: no se tocan.
- Acceso SSH por llave (`~/.ssh/hostinger_urgencias`, alias `hostinger-urgencias` en `~/.ssh/config`). La llave privada nunca va al repo.

## 1 · Crear el WordPress
1. hPanel › Sitios web › **Agregar sitio web** › WordPress.
2. Elegir **dominio temporal** (no conectar todavía urgenciasdebaterias.com).
3. Idioma **Español (Argentina)**. Usuario administrador con un nombre que no sea «admin».
4. Si el asistente ofrece instalar plugins o un tema, saltear: no hace falta ninguno.

## 2 · Limpiar lo que trae Hostinger
En el escritorio de WordPress:
- **Plugins:** desactivar y borrar los que instaló Hostinger (Hostinger Tools, AI Assistant, etc.). LiteSpeed Cache se puede dejar **desactivado** hasta el lanzamiento: la caché se configura al final.
- **Entradas y Páginas:** mandar a la papelera la «Entrada de ejemplo», la «Página de ejemplo» y el borrador de «Política de privacidad» que crea WordPress (el nuestro se carga en el paso 5).
- **Temas:** dejar uno de los «Twenty» como respaldo y borrar el resto.

## 3 · Ajustes
- **Ajustes › Generales:** título «Urgencias de Baterías», descripción corta vacía, zona horaria **Buenos Aires**, formato de fecha `j \d\e F \d\e Y`.
- **Ajustes › Enlaces permanentes:** **Nombre de la entrada** (`/%postname%/`). Guardar.
- **Ajustes › Lectura:** tildar **Pedir a los motores de búsqueda que no indexen este sitio** mientras se revisa (se destilda al lanzar).

## 4 · Modo revisión (sin medición)
Para que las visitas de prueba no ensucien las estadísticas de Leo, el plugin solo imprime GA4 y GTM en `production` (D-017). Por SSH, dentro de la carpeta del sitio:

Administrador de archivos (o sed por SSH) › `wp-config.php`, antes de «That's all, stop editing!», agregar `define( 'WP_ENVIRONMENT_TYPE', 'staging' );`. (`wp config set` no anda en este plan.)

## 5 · Tema, plugin y contenido
1. **Apariencia › Temas › Añadir nuevo › Subir tema:** `urgencias.zip`. Activar.
2. **Plugins › Añadir nuevo › Subir plugin:** `urgencias-core.zip`. Activar.
3. Subir `urgencias-contenido.zip` a la carpeta personal (Administrador de archivos, fuera de `public_html`) y, por SSH:

```bash
cd ~ && unzip -o urgencias-contenido.zip -d urgencias-contenido
cd ~/domains/<dominio-temporal>/public_html
wp eval-file ~/urgencias-contenido/bin/seed-paginas.php
```

Tiene que terminar con `Success: Contenido cargado.` y listar 5 patrones sincronizados y 14 páginas. La Home no es una página: la arma la plantilla `front-page` del tema.

Las imágenes vienen dentro del tema y el contenido las llama con rutas relativas (`/wp-content/themes/urgencias/…`), así que sirven igual con la URL temporal y con el dominio real, sin search-replace.

## 5 bis · Caché y seguridad en .htaccess
Agregar el contenido de `config/htaccess-seguridad.conf` y de `config/htaccess-cache.conf` al principio de `public_html/.htaccess` (antes de `# BEGIN WordPress`). `htaccess-cache.conf` también activa la caché de páginas de LiteSpeed (D-032); el plugin la vacía sola al guardar. Al subir código hay que vaciarla a mano: con un PHP temporal que mande `X-LiteSpeed-Purge: *`, con un **nombre distinto cada vez** (si se repite, responde desde la caché y no vacía nada), y borrarlo después. La CDN de Hostinger está apagada desde que se conectó el dominio (visto el 22/12/2026). Si se activa, después de cambiar imágenes hay que vaciarla en hPanel › Rendimiento › **CDN › Vaciar caché**.

Las imágenes del tema se preparan en local con `node bin/imagenes.js` (recomprime y genera variantes para el srcset) y se commitean.

## 6 · Revisión en la URL temporal
- [ ] Las 15 páginas abren (Home, Servicios, Auxilio, Contacto, 8 localidades, 3 legales) y una URL inventada da la página 404.
- [ ] Menú de escritorio y del celular (entran todos los renglones), barra fija de WhatsApp y Llamar, botón flotante.
- [ ] Formulario de Contacto: abre WhatsApp con el mensaje armado al número de Leo.
- [ ] Banner de cookies: aparece, Aceptar y Rechazar lo cierran y no vuelve a salir.
- [ ] Celular real (Android y iPhone) y PageSpeed Insights de la Home y de una localidad.
- [ ] Schema: Rich Results Test de la Home y de una página con preguntas frecuentes.
- [ ] Editor de bloques: ninguna página con aviso de bloque no válido.

## 7 · Antes de pasar al dominio real
Se hace al cambiar los DNS (Fase 3 de [migracion.md](migracion.md)):
- Sacar el modo revisión: `wp config delete WP_ENVIRONMENT_TYPE` (o borrar la línea de `wp-config.php`). Desde ahí cargan GA4 y GTM: comprobar con Tag Assistant.
- Destildar «Pedir a los motores de búsqueda que no indexen este sitio».
- Conectar el dominio real en hPanel, SSL y HTTPS forzado.

## Actualizar el sitio más adelante
1. Commit de los cambios y `bin/empaquetar`.
2. Subir el zip del tema o del plugin: WordPress ofrece **Reemplazar el actual por el subido**.
3. Si cambió el contenido de `contenido/`: subir el zip de contenido y correr el seed con `actualizar` (`wp eval-file ~/urgencias-contenido/bin/seed-paginas.php actualizar`). **Ojo:** `actualizar` pisa las páginas; si Leo editó alguna desde el escritorio, esos cambios se pierden. Sin `actualizar` solo crea lo que falta.

## Permisos

`wp-config.php` va con permisos 600 (`chmod 600 wp-config.php`): tiene la clave de la base de datos y solo lo lee la propia cuenta. No dejar copias en el servidor.
