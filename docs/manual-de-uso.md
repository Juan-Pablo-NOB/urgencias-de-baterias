# Manual de uso · cómo cambiar cosas del sitio desde WordPress

Para Juan Pablo. Entrás en **https://urgenciasdebaterias.com/wp-admin** con tu usuario.
Si te equivocás la contraseña 5 veces seguidas, el acceso se bloquea 15 minutos (es una protección, no una falla).

---

## 0 · Antes de empezar: dónde vive cada cosa

| Qué querés cambiar | Dónde se cambia |
|---|---|
| Textos, títulos, fotos y preguntas de **Servicios, Auxilio, Moura, Contacto, las 8 localidades y las páginas legales** | **Páginas** (menú izquierdo) |
| Textos y fotos de la **página de Inicio** | **Apariencia › Editor › Plantillas › Página de inicio** |
| **Encabezado** (logo, menú) y **pie de página** | **Apariencia › Editor › Patrones › Partes de plantilla** |
| **Colores** y **tipografías** de todo el sitio | **Apariencia › Editor › Estilos** |
| **Teléfono, WhatsApp, email, dirección, horario, Instagram** | Están en el código (`wp-content/themes/urgencias/inc/contacto.php`): **pedímelo** y lo cambio en un solo lugar para todo el sitio |

### La regla de oro

El sitio está guardado en el código (en GitHub) **y** en WordPress. Lo que cambies desde WordPress queda guardado en la base de datos y tiene prioridad sobre el código.

- **Avisame cada vez que cambies algo desde WordPress**, así lo paso al código. Si no, en la próxima actualización del contenido podría pisar tu cambio.
- **No cambies la URL** (el "slug") de ninguna página: Google ya las conoce y perderías posicionamiento.

---

## 1 · Cambiar un texto o un título en una página

1. **Páginas** › pasá el mouse sobre la página › **Editar**.
2. Hacé clic sobre el texto y escribí como en Word.
3. Arriba a la derecha, **Guardar**.
4. Para verlo, abrí la página en una **ventana de incógnito** (con la sesión iniciada ves el sitio "en vivo", sin caché; los visitantes ven la versión nueva en cuanto guardás).

**Cuidados**
- **Un solo título H1 por página** (es el título grande de arriba). Los de cada sección son H2, y los de las tarjetas, H3. Para cambiar el nivel: clic en el título › en la barra que aparece, el botón **H2/H3**.
- **El primer párrafo debajo del H1** (la bajada) es también **la descripción que muestra Google**. Si lo cambiás, que quede entre 120 y 160 caracteres y que nombre el servicio y "Rosario".
- **No inventes datos** (cifras, reseñas, años de experiencia) que Leo no haya confirmado.

### Preguntas frecuentes

Cada pregunta es un bloque **Detalles**: el título del bloque es la pregunta y el contenido, la respuesta.
- **Editar:** clic en la pregunta o en la respuesta, y escribís.
- **Agregar:** seleccioná una pregunta › menú de tres puntos **⋮** › **Duplicar**, y cambiale el texto.
- Google las lee solas (datos estructurados): no hay que hacer nada más.

### Botones de WhatsApp
Clic en el botón › ícono de enlace. La dirección tiene la forma `https://wa.me/549...?text=...`, y el texto después de `text=` es el mensaje que llega precargado. Si querés cambiar ese mensaje, pedímelo: tiene que ir codificado.

---

## 2 · Cambiar una imagen

1. Clic en la imagen › en la barra, **Reemplazar** › **Abrir la biblioteca de medios** › pestaña **Subir archivos**.
2. Elegí la foto. **Recomendado:** JPG o WebP, de 1600 px de ancho como máximo y menos de 300 KB. Las fotos que subas se convierten solas a WebP para que pesen menos.
3. Completá el **Texto alternativo**: describí lo que se ve e incluí el lugar cuando corresponda (ej.: "Cambio de batería a domicilio en Funes"). Sirve para la accesibilidad y para Google.
4. **Guardar**.

**Ojo con la primera imagen de cada página** (la del costado del título): es la que más pesa para la velocidad. Usá una foto horizontal y liviana, y no le cambies las opciones de carga.

---

## 3 · Cambiar textos o fotos de la página de Inicio

1. **Apariencia › Editor › Plantillas › Página de inicio**.
2. Clic sobre el texto o la imagen y editás igual que en una página (puntos 1 y 2).
3. **Guardar** (arriba a la derecha).

**Si algo se rompe:** en **Plantillas**, en la Página de inicio, menú **⋮** › **Restablecer**. Vuelve a la versión original del código (y borra los cambios que hiciste ahí).

El **encabezado** y el **pie** se editan igual, desde **Apariencia › Editor › Patrones › Partes de plantilla**.

---

## 4 · Cambiar colores

1. **Apariencia › Editor › Estilos** (ícono de medio círculo) › **Colores** › **Paleta**.
2. Clic en el color que querés cambiar y elegí el nuevo. Se cambia en **todo el sitio a la vez**.
3. **Guardar**.

| Color | Para qué se usa |
|---|---|
| Negro, Superficie, Noche | Fondos |
| Tinta, Apagado | Textos |
| Turquesa, Turquesa claro, Turquesa profundo | Marca: detalles, íconos, enlaces |
| **Rojo CTA** y Rojo CTA oscuro | **Solo el botón principal de WhatsApp** (y su hover) |
| Borde | Líneas y bordes de tarjetas |

**Cuidados**
- **El rojo es solo para el botón de WhatsApp**: si aparece en otros lugares, el botón deja de destacarse.
- **Contraste:** el texto tiene que leerse bien sobre el fondo. Verificalo en https://webaim.org/resources/contrastchecker/ (tiene que decir **Pass** en *WCAG AA*).
- **Para volver atrás:** en **Estilos**, menú **⋮** › **Restablecer** (vuelve a los colores originales).

---

## 5 · Cambiar tipografías y tamaños

1. **Apariencia › Editor › Estilos › Tipografía**.
2. **Títulos** usa *Archivo* y **Texto**, *Figtree*. Clic en cada uno para cambiar la fuente, el tamaño o el peso.
3. **Para sumar otra fuente:** **Gestionar fuentes** › **Instalar fuentes**. WordPress la descarga al propio sitio, así que no carga nada de Google en cada visita. Usá **una sola fuente para títulos y una para texto**: cada fuente extra hace más lento el sitio.
4. Los **tamaños** (H1, H2, Bajada, Cuerpo…) son fluidos: se ajustan solos entre celular y compu. Si cambiás uno, revisalo en el celular.

---

## 6 · Ver los cambios y la caché

- El sitio guarda cada página ya armada para que cargue más rápido (caché). **Cada vez que guardás algo, esa caché se vacía sola**: no hay que hacer nada.
- **Si cambiaste una imagen y se sigue viendo la vieja:** es la copia guardada en tu navegador. Miralo en una ventana de incógnito o recargá con **Ctrl + F5**. La CDN de Hostinger está apagada: no hay nada que vaciar ahí.
- **Al compartir el enlace por WhatsApp** sale una foto con el título y la descripción de la página. WhatsApp guarda esa vista previa un tiempo, así que un cambio puede tardar en verse. La foto está en el código: si querés otra, pedímela.
- Revisá siempre en una **ventana de incógnito** y en el **celular**.

---

## 7 · Si algo sale mal

- **Volver una página atrás:** al editar una página, panel derecho › **Revisiones**. Elegí la versión anterior › **Restaurar**.
- **Volver el Inicio, el encabezado o el pie al original:** **Restablecer** (ver punto 3).
- **Volver los colores o las fuentes al original:** **Estilos › ⋮ › Restablecer** (ver punto 4).
- **Copias de seguridad de todo el sitio:** hPanel › Sitios web › **Copias de seguridad**.
- **Y si no:** avisame. Todo el sitio está en GitHub y se puede rearmar.

## 8 · Lo que no hay que tocar

- **Plugins:** el sitio funciona con un solo plugin propio (*Urgencias Core*: seguridad, caché, cookies, medición y SEO). **No instales plugins de caché, seguridad, SEO ni constructores**: duplican lo que ya está hecho y pueden romper la velocidad o las cookies.
- **Ajustes › Enlaces permanentes** y las **URL de las páginas**.
- **Apariencia › Temas:** el tema activo tiene que ser *Urgencias de Baterías*.
