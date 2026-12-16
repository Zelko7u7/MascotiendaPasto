# Mascotienda Pasto · Guía de continuidad

**Estado documentado el 15 de diciembre de 2026.** El rediseño está implementado en LocalWP. La tienda pública sigue atendiendo con su configuración y sus datos actuales. La publicación del rediseño queda pendiente.

| Documento | Para qué sirve |
| --- | --- |
| [Estado y cambios](docs/ESTADO-Y-CAMBIOS.md) | Inventario de lo implementado, ubicación de cada cambio, diferencias con producción y pendientes. |
| [Publicación y reversión](docs/PUBLICACION-Y-REVERSA.md) | Cómo probar sobre una copia de producción, trasladar los cambios y revertir una fase sin restaurar la base de datos. |
| [Inventario de imágenes](docs/INVENTARIO-DE-IMAGENES.md) | Archivos que necesita el diseño, ubicación y comprobaciones antes de publicar. |

## Dónde seguir trabajando

La carpeta de trabajo es el tema hijo activo en LocalWP. Abre esta carpeta en VS Code y empieza por este archivo.

```text
wp-content/themes/astra-child
```

- Abre [Inicio local](https://mascotienda-pasto.local/) desde LocalWP con el sitio iniciado. La URL pública de referencia es [Mascotienda Pasto](https://mascotiendapasto.com/).
- Trabaja en el tema hijo. Las maquetas antiguas de `wp-content/work/` y los archivos preparados para la primera importación sirven como referencia histórica.
- El encabezado, Inicio y Contáctanos tienen plantillas PHP del rediseño. Elementor conserva sus documentos originales. Una edición del original en Elementor puede verse en el editor y quedar cubierta por la plantilla PHP al abrir la página normal. Consulta la tabla de archivos antes de cambiar textos, imágenes o disposición.
- Para guardar un punto de retorno, copia el tema hijo fuera de la carpeta pública o usa Git para registrar solo ese tema. Conserva además las imágenes de `uploads` indicadas en el inventario si vas a mover el trabajo a otra instalación. Guarda las copias de la base de datos, los respaldos originales y las credenciales fuera de Git y del chat.
- El estado actual usa blanco puro para el fondo general, naranja `#FF7518`, azul marino `#000080` y el fondo crema claro `#F7F5F1` detrás de las fotos en las tarjetas. Son las decisiones que conviene conservar al continuar con ajustes puntuales.

## Retomar el trabajo en otro chat

Con VS Code abierto en la carpeta indicada, comparte este archivo y el apartado relevante de la guía. Puedes usar este mensaje de partida.

> Estoy continuando el rediseño de Mascotienda Pasto en un WordPress local con WooCommerce, Elementor y Astra Child. Lee README.md y el documento relevante de docs/ antes de editar. El diseño actual del tema hijo es la referencia aprobada. Trabaja en local, revisa el resultado en escritorio y móvil e indica qué cambiaste y cómo comprobarlo. Para preparar producción, parte de una copia actual de la tienda y traslada el código y los recursos del diseño. Conserva los pedidos, el inventario, los enlaces y el contenido legal de producción.

Para sesiones con poco contexto, pide un cambio concreto por turno y comparte la ruta de la página que quieres revisar. Al cerrar una sesión, agrega a [Estado y cambios](docs/ESTADO-Y-CAMBIOS.md) una nota breve con el cambio, los archivos tocados y lo que alcanzaste a verificar.
