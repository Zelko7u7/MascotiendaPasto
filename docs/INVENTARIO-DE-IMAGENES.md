# Inventario de imágenes

[Volver a la guía](../README.md) · [Estado y cambios](ESTADO-Y-CAMBIOS.md) · [Publicación y reversión](PUBLICACION-Y-REVERSA.md)

Se comprobaron **30 archivos de la biblioteca en `wp-content/uploads/` y nueve WebP dentro del tema hijo**. Todos estaban presentes en LocalWP al documentar el trabajo. La existencia de las mismas variantes y tamaños en producción se debe confirmar sobre la copia reciente.

## Cómo se cargan

- Las llamadas a `mascotienda_media()` construyen la URL a partir de la ubicación de `uploads` de WordPress. Los archivos mantienen su ruta relativa de año y mes. Para cambiar un banner o un logo, actualiza la referencia en la plantilla y conserva los atributos de tamaño y el texto alternativo apropiado.
- Los WebP del menú se cargan desde [redesign-images](../redesign-images/) en el tema hijo. El nombre y las mayúsculas deben coincidir con el archivo, especialmente al pasar de Windows a un servidor Linux.
- Las fotos de productos provienen del catálogo de WooCommerce. Las huellitas se dibujan con un recurso incrustado en [redesign.css](../redesign.css).
- Las fuentes originales de imágenes proporcionadas para el proyecto se conservan fuera del repositorio. Para el sitio, usa las versiones optimizadas que están referenciadas en el tema o en la biblioteca.

## Biblioteca de medios de WordPress

Rutas relativas a `wp-content/uploads/`.

| Uso | Archivos |
| --- | --- |
| Logo transparente del encabezado y del pie | `2026/03/mascotienda_pasto_logo-600x193.webp` y `2026/03/mascotienda_pasto_logo-300x96.webp` |
| Banners de referencia de Inicio | `2026/11/Promocion-Black-Week-para-Mascotas-1024x353.webp` y `2026/09/Ofertas_Mascotienda_Pasto_726-x-300-px-600x248.webp` |
| Fotografía de Contáctanos | `2019/07/founders3-free-img-2.jpg` |
| Fotografía de domicilios en Inicio | `2021/03/girl-with-dog-1-300x246.png` |
| Perros adultos y cachorros | `2026/04/Perros-adultos-en-Pasto-100x100.png` y `2026/04/Perros-Cachorros-en-Pasto-100x100.png` |
| Perros abuelos, piel y control antipulgas | `2026/04/Comida-perros-adulto-mayor-en-pasto-100x100.png`, `2026/04/Comida-cuidado-de-piel-perros-pasto-100x100.png` y `2026/04/antipulgas-y-desparasitantes-en-pasto-100x100.png` |
| Gatos adultos y gatitos | `2026/04/Gatos-adultos-100x100.png` y `2026/04/Gatitos-100x100.png` |
| Gatos esterilizados, obesos y control antipulgas | `2026/04/Gatos-esterilizados-100x100.png`, `2026/04/Gatos-obesos-100x100.png` y `2026/04/Antipulgas-y-garrapatas-gatos-100x100.png` |
| Marcas compartidas por el carrusel y el menú | `2026/09/Royal_Canin_logo-300x300.webp`, `2026/09/Hills_logo-300x300.webp`, `2026/09/Pro_plan_logo-300x300.webp` y `2026/09/Agility_gold_logo-300x300.webp` |
| Más marcas del carrusel y del menú | `2026/09/Chunky_logo-300x300.webp`, `2026/09/Select_Logo-300x300.webp`, `2026/09/Virbac_Hpm_logo-300x300.webp` y `2026/09/Ringo_logo-300x300.webp` |
| Otras marcas del menú | `2026/09/Max_logo-150x150.webp`, `2026/09/Dog_Chow_logo-150x150.webp`, `2026/09/Nutriss_Logo-150x150.webp`, `2026/09/Nutre_Can_logo-150x150.webp`, `2026/09/Cat_chow_logo-150x150.webp` y `2026/09/Mirringo_logo-150x150.webp` |

## Archivos incluidos con el tema

Rutas relativas a `wp-content/themes/astra-child/redesign-images/`.

| Archivo | Uso |
| --- | --- |
| `gatos-medicados.webp` | Gatos y Medicados |
| `gatos-arena.webp` | Gatos, arena |
| `gatos-humedo.webp` | Gatos, alimento húmedo |
| `perros-medicados.webp` | Perros y Medicados |
| `perros-control-peso.webp` | Perros, control de peso |
| `perros-snacks.webp` | Perros, snacks |
| `raza-pequena.webp` | Perros, raza pequeña |
| `razas-medianas-grandes.webp` | Perros, razas medianas y grandes |
| `whole-bark.webp` | Marca Whole Bark Natural en Perros y Marcas |

## Antes de publicar

1. Comprueba las imágenes en la copia de producción con caché y como visitante. Revisa tanto tamaños reducidos de logotipos como miniaturas, porque una imagen original en la biblioteca no garantiza que tenga la misma variante de tamaño.
2. Reutiliza las imágenes que ya existan y copia únicamente las faltantes. Si prefieres subirlas desde Biblioteca de medios y WordPress les da otra ruta, cambia las referencias del tema para apuntar al recurso definitivo. Conserva los adjuntos y el catálogo actual de producción.
3. Confirma las dos promociones con el dueño. Black Week es una referencia fechada y la pieza de Súper Ofertas lleva un porcentaje impreso. Sustituye las piezas según las promociones vigentes y verifica que el clic lleva a los productos correspondientes.
4. Abre los cuatro submenús con imágenes, revisa el primer y segundo banner en móvil y desplázate hasta el pie. Las fotos de fichas y catalogación dependen de los productos ya existentes en la instalación de destino.
