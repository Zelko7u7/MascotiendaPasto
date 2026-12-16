# Publicación y reversión

[Volver a la guía](../README.md) · [Estado y cambios](ESTADO-Y-CAMBIOS.md) · [Inventario de imágenes](INVENTARIO-DE-IMAGENES.md)

## Estrategia recomendada

**La tienda pública es la fuente de pedidos, clientes, productos, inventario y configuración. El tema hijo local es la fuente del diseño.** La ruta más segura es hacer una copia reciente de producción para probar el tema y luego llevar a producción únicamente el código validado, las imágenes que falten y los ajustes puntuales aprobados.

La copia de LocalWP fue útil para diseñar y validar la interfaz. Mantener la base de datos de producción evita sobrescribir pedidos, stock, clientes, promociones, impuestos, métodos de pago o cambios hechos después de la importación local. Esto aplica tanto si WooCommerce guarda pedidos en tablas dedicadas como si usa el almacenamiento clásico.

## 1. Preparar la copia de prueba

- Guarda una copia reciente de **archivos y base de datos** de la tienda pública, en una ubicación privada. Conserva también una copia del tema en uso y anota su nombre, la configuración de encabezado y pie y los cambios que vayas a desplegar. WordPress documenta los respaldos de archivos y datos como partes de una misma recuperación. [Guía de respaldos de WordPress](https://developer.wordpress.org/advanced-administration/security/backup/)
- Crea una copia privada con el staging del alojamiento si está disponible. Una alternativa para continuar sin pagar otra herramienta es importar el respaldo reciente a **un segundo sitio en LocalWP**, conservando el sitio de refactorización como referencia. Si hay una copia en un servidor accesible por web, usa un acceso restringido y comprueba que no se indexe.
- Antes de generar pedidos en la copia, usa modo de prueba o sandbox, aísla correos salientes y desactiva las conexiones de prueba con webhooks, despachos o integraciones que puedan actuar sobre producción. Usa datos de prueba y, si vas a verificar correos, dirígelos a un buzón controlado. [Pedidos de prueba en WooCommerce](https://woocommerce.com/document/managing-orders/testing-orders/)
- Compara las versiones de PHP, WordPress, Astra, Elementor, Elementor Header & Footer Builder, WooCommerce, FiboSearch, LiteSpeed y Rank Math entre la copia y el sitio público. Referencia de archivos locales al redactar la guía: WordPress 7.2, Astra 4.14.3, Elementor 4.4.1, HFE 2.9.8, WooCommerce 11.3.1, FiboSearch 1.34.3, LiteSpeed 7.9.3 y Rank Math 1.0.282. Son referencias del entorno local, no requisitos de actualizar la tienda pública a esas versiones. PHP 8.2 se usó para verificar sintaxis en LocalWP. Verifica compatibilidad con `str_contains` y `WP_HTML_Tag_Processor`.
- Verifica también la integración de WhatsApp flotante, el complemento de campos del checkout, los métodos de pago y los plugins de analítica. En local existen, entre otros, `creame-whatsapp-me`, `woo-checkout-field-editor-pro` y `wompi-portal-de-pagos`. La presencia de carpetas no confirma que un complemento esté activo. El directorio de WPForms Lite local carecía del archivo principal `wpforms.php` al revisar, por lo que la vista usa los canales directos que ya tiene la plantilla.

## 2. Verificar la correspondencia con producción

**Los números siguientes son de LocalWP.** Una copia fiel suele conservarlos. Una migración o una edición nueva de Elementor puede cambiar tanto el ID de la página como el del widget. Confírmalos en la copia reciente de producción antes de usar el código.

| Página o plantilla | ID local | Qué comprobar |
| --- | --- | --- |
| Encabezado HFE | 2366 | ID de la plantilla activa y sus condiciones de visualización. Si cambia, ajustar la selección en `elementor/frontend/the_content`. |
| Inicio `/` | 310 | Página asignada como portada y condición `is_front_page()`. El CSS de Inicio también referencia `article#post-310`. |
| Contáctanos `/contact-us/` | 313 | ID de la página, widget del mapa `e214776` y formulario `300` solo si existe y está configurado. Conservar la dirección visible y la consulta del mapa aprobadas. |
| Marcas `/marcas/` | 2957 | Widget del H1 `ec11928`, cuadrícula `3c70469` y selectores del documento `elementor-2957`. |
| Ofertas `/ofertas/` | 2126 | Widget del H1 `244e7b1` y selectores de la página y el título en CSS. Distinguir esta URL del archivo `/product-category/ofertas/`. |
| Recién llegados `/llegados/` | 2662 | Widget del H1 `3f85453` y cuadrícula HFE `aa0fac4` en la versión local. |
| Más vendidos `/mas_vendidos/` | 2646 | Widget del H1 `e068181` y listado WooCommerce. |
| Privacidad `/privacy-policy/` | 3 | Página asignada como política de privacidad y clase de diseño legal. |
| Devoluciones `/devolucion_reembolso/` | 9 | Clase de diseño legal y selectores de encabezados en `elementor-9`. |
| Términos `/terminos/` | 312 | Clase de diseño legal. Selectores específicos `7137ac2`, `1ac3ca7`, `4ee5aa0`, `ac858ad` y `6d964d3`. Comprobar que la ilustración y las cláusulas permanecen visibles. |

En WordPress puedes ver el número en la URL de edición de la página o plantilla. En el navegador, inspecciona `article#post-…`, `data-elementor-id` y el `data-id` del widget, buscando su título o elemento visible. Si usas WP-CLI, abre la terminal del sitio y ejecuta las consultas de lectura siguientes. Sustituye el ID del último comando si difiere.

```text
wp eval "echo wp_get_environment_type();"
wp option get page_on_front
wp option get wp_page_for_privacy_policy
wp post list --post_type=page,elementor-hf --fields=ID,post_type,post_title,post_name,post_status
wp post get 2366 --field=post_title
wp plugin list
wp theme list
```

Confirma por HTTP los enlaces de Tienda, fichas, categorías, marcas, Ofertas, Recién llegados, Más vendidos, Cuenta, Carrito, Checkout y páginas legales. La [Tienda pública](https://mascotiendapasto.com/shop/) sí mostró enlaces numerados durante la revisión. [Recién llegados](https://mascotiendapasto.com/llegados/) y la [página 2 de Tienda](https://mascotiendapasto.com/shop/page/2/) no pudieron abrirse directamente mediante la consulta pública usada para esta guía. Verifícalas desde un navegador antes de compararlas con el nuevo diseño. La revisión no confirma canónicas, IDs ni permisos privados de producción. [Referencia de comandos de WP-CLI](https://developer.wordpress.org/cli/commands/post/)

## 3. Preparar un paquete pequeño y reversible

1. Revisa el **tema activo en producción**. Si es otro tema hijo, compara su `functions.php`, estilos y plantillas y porta las funciones de la tienda junto con el diseño. Si el mismo `astra-child` ya contiene personalizaciones, combina los cambios y conserva las que usa producción. Activar otro tema puede cambiar menús, widgets, personalizador y el encabezado activo.
2. Prepara los archivos del rediseño que figuran en el [mapa del código](ESTADO-Y-CAMBIOS.md#mapa-del-código) y sus nueve imágenes en `redesign-images`. Copia las imágenes de `uploads` solo si faltan o fueron aprobadas para ser sustituidas. Conserva las rutas de año y mes. Consulta el [inventario](INVENTARIO-DE-IMAGENES.md).
3. Deja documentación, respaldos, archivos temporales, registros y credenciales en un almacenamiento privado. El paquete de publicación del tema solo necesita PHP, CSS, JS y las imágenes del tema. Conserva en el servidor los plugins, las reglas del alojamiento, `wp-config.php` y los ajustes que ya sirven a la tienda.
4. Traslada como fase separada cualquier cambio que se decida hacer en Elementor o en una opción de WordPress. Anota el documento y la opción exactos, conserva su estado anterior y aplica el cambio a ese elemento en la copia y luego en la tienda. Las plantillas originales son útiles para volver al diseño anterior.

### Activación propuesta para staging y producción

**El código actual solo se activa en `local`. Subirlo tal como está a producción no basta.** Hay dos lugares en [functions.php](../functions.php) que usan ese entorno, la función `mascotienda_redesign_enabled()` y la condición que registra los hooks. Para la futura fase de publicación, prepara en la copia una opción explícita de activación del rediseño. Esta opción todavía no está implementada en el tema.

Una forma de hacerlo es añadir el siguiente helper a `functions.php`. Úsalo en ambos lugares. Conserva en `mascotienda_redesign_enabled()` los controles que excluyen administración y vistas previas. Mantén el bloque que fuerza cambios de LiteSpeed bajo una condición propia de LocalWP hasta probar una configuración equivalente en staging.

```php
function mascotienda_redesign_requested() {
    return 'local' === wp_get_environment_type()
        || ( defined( 'MASCOTIENDA_REDESIGN_ENABLED' ) && true === MASCOTIENDA_REDESIGN_ENABLED );
}
```

Con ese código ya integrado y probado, una instalación de staging o producción podrá usar `define( 'MASCOTIENDA_REDESIGN_ENABLED', true );` en su configuración privada. Empieza con el valor `false` durante la preparación. Usa su tipo de entorno real para WordPress. Configurar producción como `local` activaría otros comportamientos ajenos al diseño. [Tipos de entorno de WordPress](https://developer.wordpress.org/reference/functions/wp_get_environment_type/)

## 4. Pruebas antes de activar en público

- **Inicio y navegación.** Reemplaza o valida los banners y el descuento anunciado. Comprueba cada enlace principal, «Ver todo», las 15 marcas, imágenes de categorías, huellas, logotipo, pie y WhatsApp. Prueba mouse, teclado y toque en 320 px, 390 px, tablet y escritorio.
- **Búsqueda y catálogo.** Busca «royal canin esterilizado» y una consulta sin resultados. El total puede diferir de la prueba local. Comprueba miniaturas, precio, lupa, X, teclado y navegación al listado. Revisa «Ver más» en Tienda, categorías y marcas, orden por precio, última tanda, red lenta, clic repetido y respaldo si no se puede cargar. Verifica el retorno desde una ficha. Abre una URL paginada directamente y vuelve con el botón Atrás.
- **Productos y compra.** Prueba uno simple, uno variable, uno agotado y uno en oferta. Valida cantidades, cupón, totales, contador del carrito y envío gratis en Pasto frente a un envío a otro municipio. En staging, verifica contra entrega y la pasarela habilitada con credenciales de prueba, además del correo de confirmación y los cambios de estado. Revisa moneda, impuestos, etiquetas del checkout y la posición del WhatsApp flotante.
- **Cuenta y soporte.** Valida acceso, registro, recuperación y ojos de contraseña con cuentas de prueba. Comprueba el mapa, dirección, WhatsApp, correo, redes, FAQ y formulario de contacto si está en uso.
- **SEO y análisis.** Compara contra la tienda pública el título SEO, descripción, H1, URL canónica, códigos de respuesta, enlaces internos, datos estructurados de producto y sitemap. Comprueba que Rank Math, la etiqueta de analítica y el píxel siguen operando donde corresponda, evitando eventos reales desde la copia. Mantén las URLs de productos y archivos. Con «Ver más», las páginas numeradas deben seguir siendo accesibles con enlaces `href` y tener su canónica propia. Carga una de ellas sin JavaScript. [Google Search Central sobre paginación](https://developers.google.com/search/docs/specialty/ecommerce/pagination-and-incremental-page-loading)
- **Caché y compatibilidad.** Prueba la vista de visitante y de usuario conectado, con la caché real de producción y con sesión limpia. Los estilos, la búsqueda y el contador del carrito se deben probar después de minificar. Verifica que la compra y la cuenta respetan las exclusiones de caché que ya usa la tienda. Mantén fuera del buscador público la copia de prueba.

## 5. Activación y seguimiento

1. Acuerda con el dueño los banners, las correcciones del checkout y la ventana de publicación. Guarda el respaldo reciente y registra qué archivos del tema y qué opciones se van a tocar. Es preferible publicar primero el diseño validado y reservar las actualizaciones de plugins y las migraciones de datos para tareas separadas.
2. Lleva los archivos validados y las imágenes aprobadas al servidor, con la opción de diseño desactivada si ya se implementó. Comprueba que puedes volver al paquete anterior y que la tienda sigue mostrando el diseño público previo.
3. Activa el cambio en el entorno real, purga la caché afectada del sitio y del CDN si lo usa, y verifica el encabezado, Inicio, ficha, tienda, carrito, cuenta y checkout. Repite con una sesión incógnita y otra móvil. Para la comprobación en público, basta llegar a la finalización de compra y comprobar la interfaz con un carrito temporal. Las pruebas de transacciones se hacen en la copia.
4. Revisa errores de PHP y JavaScript, enlaces 404, solicitudes de imágenes y la actividad habitual de pedidos. En Search Console compara páginas de destino, indexación y cobertura después de publicar. Los datos tardan en reflejar el cambio y la posición en Google puede variar.

## Cómo volver atrás

| Problema | Reversión preferida |
| --- | --- |
| Solo el buscador nuevo se ve mal | Revierte el bloque que carga `search.css` y `search.js`, o restaura la revisión previa de esos recursos y su carga. Deja operativo FiboSearch y purga la caché asociada. |
| Falla «Ver más» | Restablece la revisión anterior de su bloque en `redesign.js` y el gancho correspondiente si quieres retirarlo por completo. La paginación nativa ya está en el HTML y debe seguir navegando. |
| Un banner, enlace, imagen o párrafo está incorrecto | Restaura la versión anterior del archivo concreto del tema y limpia la caché de las páginas afectadas. Para cambios en Elementor, recupera la revisión del documento específico. |
| El diseño nuevo provoca una incidencia amplia | Pon en `false` la opción de activación, si ya fue implementada. Si el código nuevo genera un error antes de leerla, restaura por el gestor de archivos o SFTP el paquete anterior del tema o recupera el tema previamente activo. Luego limpia la caché y verifica la compra. |

Una reversión de diseño debe conservar los pedidos surgidos durante la publicación. Si hubiera que recuperar datos por una incidencia mayor, primero identifica y respalda los pedidos y cambios que entraron desde la copia que se quiere restaurar. Trata esa recuperación como una operación aparte.
