# Mascotienda Pasto — Rediseño Frontend (Astra Child Theme)

Refactorización visual y de experiencia de usuario para el e-commerce real **[Mascotienda Pasto](https://mascotiendapasto.com/)**, implementada como un tema hijo desacoplado sobre **WordPress + WooCommerce + Astra + Elementor**, preparado para desplegarse en producción sin alterar la base de datos, el catálogo ni los pedidos activos.

---

## Objetivo del proyecto

Modernizar la identidad visual, la navegación y la conversión de la tienda —con especial foco en experiencia móvil, accesibilidad y rendimiento— manteniendo el sitio 100 % administrable por el cliente y garantizando un despliegue controlado y reversible.

---

## Aspectos destacados de ingeniería Frontend

### 1. Sistema de diseño y CSS moderno
- **Identidad visual unificada:** paleta definida con variables CSS (`#FF7518` naranja de marca, `#000080` azul marino, `#FFFFFF` superficie general y `#F7F5F1` fondo de tarjetas de producto) y tipografía *Work Sans*.
- **Layout moderno y adaptable (`320 px` a `1500 px+`):** uso de **CSS Container Queries (`@container`)**, Grid, `clamp()`, selector `:has()` y soporte nativo para `prefers-reduced-motion`.
- **Consistencia entre componentes heterogéneos:** unificación visual de tarjetas nativas de WooCommerce y widgets heredados de Elementor/HFE bajo un mismo sistema de rejilla, precios, etiquetas de oferta/agotado y botones.

### 2. Navegación, Inicio y experiencia móvil
- **Encabezado adaptable:** navegación centrada en escritorio con mega-menús ilustrados (Perros, Gatos, Marcas y Medicados) y barra de acceso directo con iconos siempre visible en móvil (`≤ 880 px`), sin depender de menús ocultos.
- **Banners dinámicos editables desde Elementor:** lectura automática desde PHP de los banners configurados por el cliente en Elementor, renderizados en una cuadrícula simétrica `8:3` (`1200 × 450 px`) en escritorio y en carrusel táctil con flechas laterales en móvil.
- **Microinteracciones y accesibilidad:** manejo completo por teclado (`Escape`, foco visible, `aria-expanded`, `aria-live`), barra interactiva de beneficios, carrusel de marcas pausable con `IntersectionObserver` y control visual de contraseña en *Mi Cuenta*.

### 3. JavaScript Vanilla y mejoras de WooCommerce
- **Carga incremental del catálogo (*«Ver más productos»*):** implementada en JavaScript puro (`fetch` + `DOMParser`), sin librerías externas ni consultas SQL propias. Evita duplicados, actualiza el rango de resultados, resuelve imágenes con *lazy-loading* de LiteSpeed y ofrece *fallback* automático a la paginación nativa si falla la red o sin JS.
- **Búsqueda mejorada sobre FiboSearch:** posicionamiento dinámico del panel de sugerencias, formato localizado del total de resultados (`Intl.NumberFormat('es-CO')`), accesibilidad en el botón limpiar (`MutationObserver`) y adaptación móvil.
- **Gestión limpia de ofertas reales:** sección de ofertas conectada a productos con descuento activo (`on_sale="true"`), redirección `301` desde la categoría obsoleta `/product-category/ofertas/` hacia `/ofertas/` y reescritura de enlaces en frontend.
- **Detalles de conversión en ficha de producto:** corrección de alineación del botón *«Añadir al carrito»* en productos con stock único (`1 disponible`), enlace de retorno al catálogo y visualización de marca.

### 4. Arquitectura desacoplada y lista para producción
- **Sin tocar la base de datos de producción:** todo el rediseño vive en el tema hijo (`astra-child`), conservando intactos los documentos originales de Elementor, pedidos, clientes, stock y contenido legal.
- **Reversibilidad y documentación:** guías dedicadas de verificación previa, inventario de medios y reversión rápida sin pérdida de datos.

---

## Estructura del proyecto

```text
astra-child/
├── style.css                     # Declaración del tema hijo de Astra
├── functions.php                 # Hooks de WordPress/WooCommerce/Elementor, helpers y redirecciones
├── redesign.css                  # Sistema de diseño, header, footer, banners, beneficios y carrusel
├── store.css                     # Catálogo, tarjetas, ficha de producto, cuenta, contacto y legales
├── search.css                    # Personalización responsive de FiboSearch
├── redesign.js                   # Menús, accesibilidad, carga incremental «Ver más» y carruseles
├── search.js                     # Posicionamiento, teclado y formato de resultados de FiboSearch
├── template-parts/
│   ├── redesign-header.php       # Encabezado, buscador, utilidades y mega-menús
│   ├── redesign-inicio.php       # Portada dinámica (banners, beneficios, secciones y marcas)
│   ├── redesign-contacto.php     # Página de contacto, mapa dinámico y preguntas frecuentes
│   ├── redesign-footer.php       # Pie de página compartido
│   └── redesign-social.php       # Componente reutilizable de redes sociales
├── redesign-images/              # Miniaturas WebP optimizadas para categorías del menú
└── docs/
    ├── ESTADO-Y-CAMBIOS.md       # Detalle técnico de cambios, verificaciones y mejoras futuras
    ├── PUBLICACION-Y-REVERSA.md  # Estrategia de despliegue seguro en producción y reversión
    └── INVENTARIO-DE-IMAGENES.md # Inventario de activos gráficos del tema y biblioteca de medios
```

---

## Stack técnico

- **CMS / E-commerce:** WordPress, WooCommerce, Astra (Child Theme), Elementor, FiboSearch, LiteSpeed Cache
- **Backend / Plantillas:** PHP 8+ (hooks, filtros, `WP_HTML_Tag_Processor`, escape estricto de salidas)
- **Frontend:** HTML5 semántico, CSS3 moderno (`@container`, Grid, `:has()`, Custom Properties), JavaScript ES6+ Vanilla

---

## Documentación técnica

- [Estado y cambios del rediseño](docs/ESTADO-Y-CAMBIOS.md) — Resumen detallado de componentes implementados, auditoría y mejoras futuras.
- [Guía de publicación y reversión](docs/PUBLICACION-Y-REVERSA.md) — Proceso paso a paso para pasar a producción de forma segura.
- [Inventario de imágenes](docs/INVENTARIO-DE-IMAGENES.md) — Listado de recursos requeridos antes de publicar.
