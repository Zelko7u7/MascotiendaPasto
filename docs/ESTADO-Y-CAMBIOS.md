# Estado y cambios del rediseño

[Volver a la guía](../README.md) · [Publicación y reversión](PUBLICACION-Y-REVERSA.md) · [Inventario de imágenes](INVENTARIO-DE-IMAGENES.md)

## Qué se comprobó

La implementación descrita aquí se revisó en el tema hijo de LocalWP el 15 de diciembre de 2026. Las verificaciones de navegador de las sesiones anteriores corresponden a ese sitio local. La comparación con la tienda pública fue de lectura, sobre las páginas públicas accesibles en esa revisión.

| Área | LocalWP | Tienda pública revisada |
| --- | --- | --- |
| Encabezado e Inicio | Menú centrado con imágenes en los desplegables, buscador adaptado y H1 «Mascotienda Pasto». | La muestra pública conserva el menú anterior, el buscador con el texto «Buscar productos en la Mascotienda» y el H1 anterior con «en Pasto». [Inicio público](https://mascotiendapasto.com/) |
| Catálogo | Tarjetas del rediseño y carga por tandas sobre la paginación de WooCommerce. | La muestra pública de Tienda muestra 12 productos por página y un total de 319. La prueba local anterior tenía 318. Son cantidades de dos consultas distintas y pueden cambiar. Sirven para confirmar que el catálogo publicado debe seguir siendo la fuente de datos. [Tienda pública](https://mascotiendapasto.com/shop/) |
| Contáctanos | Plantilla con contacto, redes, foto, dirección, mapa y preguntas frecuentes. Los botones directos están disponibles y el formulario es opcional. | La muestra pública devolvió el shortcode `[wpforms id="300"]` como texto. Comprobar el formulario y sus notificaciones si se decide activarlo en la nueva versión. [Contáctanos público](https://mascotiendapasto.com/contact-us/) |

La revisión pública no permitió certificar pedidos, pasarelas, versiones de plugins ni la configuración administrativa. Referencia para el despliegue: repite las comprobaciones de la guía en una copia actual antes de publicar.

## Mapa del código

| Archivo | Responsabilidad |
| --- | --- |
| [functions.php](../functions.php) | Activa el rediseño en local, carga los recursos, selecciona las plantillas, añade clases al cuerpo y conecta cambios con WooCommerce y Elementor. Contiene el helper de medios, los shortcodes de Inicio, el contador del carrito, los H1 puntuales, el mapa y la salida de «Ver más». |
| [redesign.css](../redesign.css) | Paleta, tipografía, estructura responsive, encabezado, pies, huellas, banners, barra de beneficios, carrusel y estilos originales del campo de búsqueda. |
| [store.css](../store.css) | Superficies y tarjetas, catálogo, fichas, Recién llegados, legales, Contáctanos, «Ver más» y botones de contraseña. |
| [redesign.js](../redesign.js) | Interacción y accesibilidad de menús, compatibilidad de la X del buscador, «Ver más», carruseles y beneficios. |
| [search.css](../search.css) y [search.js](../search.js) | Mejora de FiboSearch y centrado del menú con el buscador activo. Los dos recursos se cargan desde un bloque en `wp_enqueue_scripts`. Revertir ese bloque en una copia de prueba devuelve el buscador al diseño base del tema hijo. |
| [redesign-header.php](../template-parts/redesign-header.php) | Enlaces principales, destinos, imágenes de categorías y marcas, buscador, Cuenta y Carrito. |
| [redesign-inicio.php](../template-parts/redesign-inicio.php) | Banners, H1, beneficios, secciones de productos, marcas, asesoría y redes. |
| [redesign-footer.php](../template-parts/redesign-footer.php), [redesign-social.php](../template-parts/redesign-social.php) | Pie compartido, enlaces, contacto y componente de iconos sociales reutilizado en Inicio y Contáctanos. |
| [redesign-contacto.php](../template-parts/redesign-contacto.php) | Página completa de contacto, mapa y preguntas frecuentes. |
| [style.css](../style.css) | Identificación del tema hijo y relación con el tema padre Astra. |

## Diseño aprobado e implementado

### Identidad, distribución y navegación

- Naranja de marca `#FF7518`, azul marino `#000080`, tipografía Work Sans y textos blancos sobre el naranja del encabezado. Verde para WhatsApp. Las pruebas anteriores en terracota y borgoña quedaron como iteraciones descartadas.
- Fondo general blanco `#FFFFFF` en todas las páginas del rediseño. El fondo crema claro detrás de las fotos de producto se restauró en las tarjetas de todos los listados, también en Recién llegados. Los títulos de producto son azul marino en negrita. Los precios son negros, con un tamaño intermedio respecto a las pruebas, de 16 px en móvil a 19 px en escritorio para las tarjetas. Las fichas usan un precio mayor y diferencian el precio tachado del vigente.
- Encabezado a todo el ancho y contenido con márgenes. Logo transparente sobre naranja en la izquierda, navegación centrada y buscador, Cuenta y Carrito a la derecha. En móvil el buscador ocupa su fila y el menú abre con el botón de navegación. En anchos intermedios Cuenta y Carrito usan iconos con nombres accesibles. Hay seis huellas de fondo en el encabezado y seis en el pie, con posiciones adaptadas a móvil.
- Perros, Gatos, Ofertas, Marcas y Medicados tienen un enlace directo. Para las cuatro opciones con submenú, pasar el mouse abre el panel en escritorio y pulsar el nombre navega. En móvil, la flecha despliega opciones y el nombre lleva a la página. Los enlaces «Ver todo» siguen dentro de los paneles. Los desplegables y los estados de interacción tienen una transición suave y respetan la preferencia de movimiento reducido.
- Perros incluye Adultos, Cachorros, Abuelos, Piel, Control antipulgas, Whole Bark Natural, Medicados, Raza pequeña, Razas medianas y grandes, Control de peso y Snacks. Gatos incluye Adultos, Gatitos, Esterilizados, Obesos, Control antipulgas, Medicados, Arena y Alimento húmedo. El menú Medicados distingue gatos y perros con sus fotos.
- Las miniaturas usan fondos neutros. Las categorías genéricas usan imágenes de mascotas u objetos sin marcas, salvo Whole Bark Natural, que es un vínculo de marca. El gato medicado y la arena se integraron desde los archivos del proyecto. La miniatura de Abuelos tiene una clase para disimular el fondo original. El desplegable de Marcas muestra 15 opciones con imagen y texto. El carrusel de Inicio muestra ocho marcas, usa tarjetas más grandes y puede pausarse.
- Pie de página compacto en azul, con logo, enlaces de tienda, información legal y contacto. El botón flotante de WhatsApp depende del complemento instalado, mientras que el enlace de WhatsApp del pie y el botón de asesoría forman parte del tema hijo.
- En [Marcas](https://mascotienda-pasto.local/marcas/), el área de contenido completa la altura disponible para que el pie quede al borde inferior en pantallas altas. En móvil, el pie sigue al directorio. El ajuste está en `store.css` y usa el ID local `2957` del directorio.

### Inicio y contenidos de ayuda

- Los dos banners son los recursos de referencia de la tienda. En escritorio se ven juntos y en móvil se alternan con controles y gesto de desplazamiento. Se eliminó la línea visible de vigencia. La pieza de Black Week sigue siendo una referencia con fechas de noviembre y requiere aprobación o reemplazo antes de publicar.
- Hay un único H1 visible, con «Mascotienda Pasto» y la línea de alimentos, antipulgas y accesorios para perros y gatos. El H2 de producto habla de nutrición y cuidado y el subtítulo incluye desparasitantes. Se eliminaron los accesos de Perros y Gatos repetidos debajo de los beneficios, conservando esos accesos en el encabezado.
- Secciones en orden actual: promociones, H1 y beneficios, nutrición y cuidado, ofertas, recién llegados, carrusel de marcas, más vendidos, gatos, alimentos para perros, antipulgas y desparasitantes de perros y gatos, y bloque final de domicilios y asesoría. Los listados usan WooCommerce, con límites de cuatro tarjetas por bloque y dos filas de cuatro en antipulgas y desparasitantes. Los productos concretos pueden variar por inventario, ordenación o selección aleatoria.
- Barra azul de beneficios con iconos naranjas y cinco temas: envío gratis en Pasto, envíos nacionales, asesoría, pago seguro y confianza. En escritorio responde al mouse. En móvil se puede tocar y queda ordenada en dos columnas con la última opción a todo lo ancho.
- El bloque final une domicilios, tienda, asesoría con WhatsApp verde y los iconos de Instagram y Facebook. El párrafo de «Te asesoramos» contiene el texto exacto aprobado en el chat, guardado en la plantilla de Inicio.

### Catálogo, fichas, búsqueda y cuenta

- Las tarjetas de WooCommerce comparten imágenes cuadradas, zoom suave en escritorio, tipografía, espaciados, etiquetas de oferta y agotado y estados de botones. Los productos agotados enlazan a «Ver producto». Las variantes usan el selector, precio, disponibilidad y compra nativos de WooCommerce.
- La ficha de producto tiene galería, resumen, nombre y precio, enlace «Volver al catálogo», marca cuando existe y pestañas WooCommerce. Se validó la elección de una variante de Simparica y su cambio de precio. El checkout y el carrito conservan la estructura funcional nativa con estilos parciales.
- Recién llegados usa un widget HFE de Elementor distinto al listado de WooCommerce. Se incorporaron sus clases al mismo sistema de tarjetas, con cuatro columnas en escritorio y dos en móvil. La comprobación local conservó sus 32 productos en el mismo orden. Las 17 páginas publicadas del clon local se revisaron en esa sesión y ese era el único listado con ese componente antiguo. Ofertas y Más vendidos ya usaban el formato de WooCommerce.
- «Ver más productos» mejora los archivos paginados de Tienda, categorías, marcas y búsquedas de productos cuando hay página siguiente. Usa el enlace real existente, solicita la siguiente página y añade sus tarjetas, evita repetir productos, mantiene los filtros y el orden de la URL siguiente y actualiza el contador. Las imágenes procedentes de LiteSpeed dejan de depender de que el cargador detecte nodos añadidos. Sin JavaScript aparece la paginación numerada original. Ante un error, se recupera la navegación ordinaria. No hay consultas SQL propias ni cambios de enlaces canónicos. Ofertas, Recién llegados y Más vendidos se mantienen como listados separados sin este control.
- FiboSearch sigue haciendo las búsquedas. La lupa queda a la izquierda y la X a la derecha con una zona propia de 44 px. En escritorio el desplegable se ensancha y alinea a la derecha del campo. En móvil ocupa el ancho útil y muestra el precio debajo del nombre, conservando la vista móvil del complemento. El enlace de resultados refleja el total real. La prueba local con «royal canin esterilizado» devolvió cinco sugerencias y ocho coincidencias. Se probaron la X, flechas, Enter y Esc. Si FiboSearch falta, el encabezado muestra el formulario nativo de búsqueda de productos.
- En Mi Cuenta, acceso y registro usan un ojo azul dentro del campo, a la derecha. El ojo tachado identifica el control cuando la contraseña está visible. El cambio es visual y deja a WooCommerce alternar el tipo del campo y la etiqueta accesible. Los estilos también alcanzan campos equivalentes dentro de las páginas de cuenta.

### Contáctanos y páginas legales

- Contáctanos muestra primero asesoría, WhatsApp, correo, iconos de Instagram y Facebook y la foto original. El segundo bloque agrupa domicilios, pago contra entrega, la dirección visible **Calle 18E # 2B-189, barrio El Tejar, Pasto**, y el mapa original. En móvil, los botones aparecen antes de la foto.
- La consulta guardada del mapa es `Cl 18 #190, Pasto, Nariño`. El código conserva esa consulta, aunque la dirección visible sea distinta, por instrucción del usuario. La toma del iframe de Elementor `e214776` cuando está disponible y dispone del mismo destino como respaldo.
- Las preguntas frecuentes tratan seguimiento de pedidos, plazo de domicilios en Pasto, cálculo de envío nacional y pago en línea. Si WPForms está disponible, se ofrece el formulario 300 en un bloque propio. WhatsApp y correo son los canales directos de contacto. El formulario y el envío de sus notificaciones quedaron fuera de las pruebas confirmadas.
- Términos y condiciones, Privacidad y Devoluciones y reembolsos comparten ancho, márgenes, tipografía, contenedor blanco y tratamiento de títulos. El HTML principal se comparó antes y después en la prueba local y quedó idéntico. Se conservaron el texto legal, sus enlaces, orden e ilustración. El CSS neutraliza estilos importados de Word sin editar las cláusulas.
- El título visible principal de Marcas, Ofertas, Recién llegados y Más vendidos pasó de H2 a H1 mediante su widget de Elementor, conservando el texto y las medidas. En Ofertas hay una regla específica para replicar el tamaño del H2 anterior en los tres anchos. Los H2 de productos y secciones quedaron intactos.

## Verificación realizada y pendiente

| Verificado localmente | Pendiente antes de publicar |
| --- | --- |
| Menú centrado y enlaces directos en escritorio, tablet y móvil. Flechas y apertura de los paneles. | Repetir en la copia del sitio público con sus plugins, caché, menú y usuarios reales. |
| Cuadrículas de Recién llegados y Tienda hasta 320 px, precios y nombres, variante seleccionada y estados de tarjetas. | Revisar diferencias del catálogo actual, productos retirados y promociones con el dueño. |
| Dos cargas sucesivas de «Ver más» hasta 36 productos distintos. Última tanda, alternativa ante fallo, orden por precio y alta al carrito local desde una tarjeta añadida. | Probar en la copia de producción el retorno desde fichas, filtros si están activos y páginas paginadas con caché. Mantener las canónicas. |
| FiboSearch en 1440, 390 y 320 px y activación por teclado. Botón de contraseña con ratón y teclado en acceso y registro. | Revisar el índice de búsqueda de producción y hacer un recorrido con Safari móvil si está disponible. |
| Mapa con la URL original, FAQ desplegable, enlaces de contacto y HTML legal preservado. | Verificar carga del mapa, enlaces y formulario 300 si se activa. |
| Se llegó al checkout con un producto de prueba, sin realizar un pedido. | Completar una compra de prueba en preproducción con envío en Pasto y a otro municipio, formas de pago y correo de confirmación. |

### Pendientes de acabado

1. Confirmar banners, descuentos vigentes y el horario límite de entrega antes de publicarlos. Usar piezas y textos aprobados por la tienda.
2. Pulir carrito y checkout. En la auditoría local aparecieron «Checkout» y «Shipment», un asterisco duplicado en «Ciudad» y el WhatsApp flotante sobre un campo en móvil. El pie subía mucho con el carrito vacío. El control de contraseña y la distribución del buscador ya se corrigieron después de esa auditoría.
3. Revisar el directorio de Marcas. El directorio y el desplegable son listados distintos y «Arena» todavía aparece dentro del directorio.
4. Acortar la introducción visible antes de los productos de Medicados y conservar el texto útil debajo de la cuadrícula o en un desplegable. Mantener las URLs de las páginas informativas de alimentación de perros y gatos.
5. En Inicio, revisar el destino de «Ver todo» de antipulgas. Actualmente abre la categoría de perros, aunque la sección enseña productos para perros y gatos. Confirmar si se presentarán dos accesos o una categoría común existente.
6. **Soporte para 3 o más banners en Inicio (mejora futura opcional):** actualmente `mascotienda_home_banners()` en `functions.php` toma hasta 2 banners de Elementor en proporción `8:3` (`1200 × 450 px`). Si el cliente solicita publicar 3 o más banners, quitar el tope de 2 en `mascotienda_home_banners()`, habilitar un carrusel de 2 banners visibles a la vez con flechas `‹ ›` en escritorio (ocultas si hay 2) y conservar el carrusel de 1 en 1 en móvil.

### Ajustes recientes (15 de diciembre de 2026)

- **Menú móvil siempre visible con iconos** (`template-parts/redesign-header.php`, `redesign.css`): en pantallas `≤ 880 px` se ocultó el botón hamburguesa, las cinco opciones principales quedan visibles debajo del buscador y las flechas de despliegue fueron reemplazadas por los iconos de cada categoría.
- **Banners de Inicio dinámicos desde Elementor y flechas laterales en móvil** (`functions.php`, `template-parts/redesign-inicio.php`, `redesign.css`, `redesign.js`): `mascotienda_home_banners()` lee automáticamente hasta 2 banners desde el contenido de Elementor de Inicio (con respaldo), la cuadrícula quedó estandarizada a dos columnas iguales en proporción `8:3` (`1200 × 450 px`) y los controles de móvil pasaron a los lados del banner con indicador inferior centrado.
- **Ofertas reales y redirección de la categoría antigua** (`functions.php`, `template-parts/redesign-inicio.php`): el bloque de ofertas en Inicio ahora consulta `on_sale="true"` y enlaza a `/ofertas/`. Se añadió redirección `301` desde `/product-category/ofertas/` hacia `/ofertas/` y reescritura de `term_link` en el frontend.
- **Alineación del botón «Añadir al carrito» con stock = 1** (`store.css`): se ocultó `.quantity` cuando contiene `input[type="hidden"]` y se restableció `margin-left: 0` en `.single_add_to_cart_button` para alinearlo con «Comprar ahora».
- **Correcciones de ortografía en Inicio** (`template-parts/redesign-inicio.php`): ajustes de tildes y redacción en «Te asesoramos» y «a toda Colombia».

### Publicación en producción (17 de diciembre de 2026)

- **Respaldo previo:** se generó copia de seguridad manual completa (archivos + base de datos) desde Hostinger hPanel antes de aplicar cambios.
- **Verificación de IDs:** confirmados al 100 % en producción (`2366` encabezado UAE/HFE, `310` Inicio, `313` Contáctanos, `2957` Marcas, `2126` Ofertas, `2646` Más vendidos, `3` Privacidad, `9` Devoluciones y `312` Términos).
- **Despliegue limpio:** se instaló y activó `astra-child` sobre **Astra 4.14.4** mediante paquete limpio (solo archivos de producción, sin base de datos local, `.git` ni documentación).
- **Activación controlada:** se activó en `public_html/wp-config.php` con `define( 'MASCOTIENDA_REDESIGN_ENABLED', true );` y se purgaron las cachés de **LiteSpeed Cache** (*Purgar todo*, *CSS crítico* y *CSS único*).
- **Verificación en vivo:** comprobados en `https://mascotiendapasto.com/` el encabezado, lectura automática de banners desde Elementor, barra de beneficios, tarjetas de producto y flujo de `/checkout/` con cálculo de envíos y pasarela **Wompi** operativos. Queda a cargo del cliente subir los banners definitivos en `1200 × 450 px` (`8:3`).

Para continuar con la publicación, seguir [Publicación y reversión](PUBLICACION-Y-REVERSA.md).
