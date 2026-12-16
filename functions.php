<?php
/** Mascotienda Pasto child theme. */

function mascotienda_redesign_requested() {
    return 'local' === wp_get_environment_type()
        || ( defined( 'MASCOTIENDA_REDESIGN_ENABLED' ) && true === MASCOTIENDA_REDESIGN_ENABLED );
}

function mascotienda_redesign_enabled() {
    return mascotienda_redesign_requested() && ! is_admin() && ! is_preview()
        && ! ( class_exists( '\Elementor\Plugin' ) && isset( \Elementor\Plugin::$instance->preview ) && \Elementor\Plugin::$instance->preview->is_preview_mode() );
}

function mascotienda_is_catalog() {
    return function_exists( 'is_product_taxonomy' ) && ( is_shop() || is_product_taxonomy() || ( is_search() && 'product' === get_query_var( 'post_type' ) ) );
}

add_action( 'wp_enqueue_scripts', static function () {
    $directory = get_stylesheet_directory();
    $url = get_stylesheet_directory_uri();
    wp_enqueue_style( 'mascotienda-child-css', get_stylesheet_uri(), array( 'astra-theme-css' ), filemtime( $directory . '/style.css' ) );

    if ( mascotienda_redesign_enabled() ) {
        wp_enqueue_style( 'mascotienda-redesign', $url . '/redesign.css', array( 'mascotienda-child-css' ), filemtime( $directory . '/redesign.css' ) );
        wp_enqueue_style( 'mascotienda-store', $url . '/store.css', array( 'mascotienda-redesign' ), filemtime( $directory . '/store.css' ) );
        wp_enqueue_script( 'mascotienda-redesign', $url . '/redesign.js', array(), filemtime( $directory . '/redesign.js' ), true );
        if ( shortcode_exists( 'fibosearch' ) ) {
            wp_enqueue_style( 'mascotienda-search', $url . '/search.css', array( 'mascotienda-redesign' ), filemtime( $directory . '/search.css' ) );
            wp_enqueue_script( 'mascotienda-search', $url . '/search.js', array( 'mascotienda-redesign' ), filemtime( $directory . '/search.js' ), true );
        }
        if ( wp_script_is( 'wc-cart-fragments', 'registered' ) ) {
            wp_enqueue_script( 'wc-cart-fragments' );
        }
    }
}, 20 );

if ( 'local' === wp_get_environment_type() ) {
    // Load navigation and search before the first interaction in LocalWP.
    add_action( 'litespeed_init', static function () {
        do_action( 'litespeed_conf_force', 'guest_optm', false );
        do_action( 'litespeed_conf_force', 'optm-js_defer', 1 );
    } );
}

if ( mascotienda_redesign_requested() ) {
    add_filter( 'litespeed_media_lazy_img_excludes', static function ( $images ) {
        $images[] = 'mascotienda_pasto_logo-600x193.webp';
        return $images;
    } );

    add_filter( 'dgwt/wcas/labels', static function ( $labels ) {
        $labels['search_placeholder'] = 'Buscar productos';
        return $labels;
    } );

    add_filter( 'body_class', static function ( $classes ) {
        if ( mascotienda_redesign_enabled() ) {
            $classes[] = 'mp-redesign';
            if ( is_front_page() ) {
                $classes[] = 'mp-redesign-home';
            } elseif ( is_page( array( 3, 9, 312 ) ) ) {
                $classes[] = 'mp-redesign-legal';
            } elseif ( mascotienda_is_catalog() ) {
                $classes[] = 'mp-redesign-catalog';
            }
        }
        return $classes;
    } );

    // Replace the frontend output of the approved documents while retaining the editable originals.
    add_filter( 'elementor/frontend/the_content', static function ( $content ) {
        if ( ! mascotienda_redesign_enabled() ) {
            return $content;
        }

        $document = \Elementor\Plugin::$instance->documents->get_current();
        $id = $document ? (int) $document->get_main_id() : 0;
        $args = array();
        if ( 2366 === $id && function_exists( 'WC' ) ) {
            $part = 'header';
        } elseif ( 310 === $id && is_front_page() && function_exists( 'WC' ) ) {
            $part = 'inicio';
            $args = mascotienda_home_banners( $content );
        } elseif ( 313 === $id ) {
            $part = 'contacto';
            $args = mascotienda_contact_map( $content );
        } else {
            return mascotienda_primary_heading( $content, $id );
        }

        ob_start();
        get_template_part( 'template-parts/redesign', $part, $args );
        return ob_get_clean();
    } );

    add_action( 'template_redirect', static function () {
        if ( ! mascotienda_redesign_enabled() ) {
            return;
        }
        if ( function_exists( 'is_product_category' ) && is_product_category( 'ofertas' ) ) {
            wp_safe_redirect( home_url( '/ofertas/' ), 301 );
            exit;
        }
        remove_action( 'astra_footer', 'astra_footer_markup' );
        remove_action( 'astra_footer', 'hfe_render_footer' );
        remove_action( 'astra_footer_before', 'hfe_render_before_footer' );
        if ( class_exists( 'Astra_Builder_Footer' ) ) {
            remove_action( 'astra_footer', array( Astra_Builder_Footer::get_instance(), 'footer_markup' ) );
        }
        add_action( 'astra_footer', static function () {
            get_template_part( 'template-parts/redesign', 'footer' );
        } );
    }, 20 );

    add_filter( 'term_link', static function ( $url, $term, $taxonomy ) {
        if ( 'product_cat' === $taxonomy && is_object( $term ) && 'ofertas' === $term->slug && mascotienda_redesign_enabled() ) {
            return home_url( '/ofertas/' );
        }
        return $url;
    }, 10, 3 );

    add_filter( 'woocommerce_add_to_cart_fragments', static function ( $fragments ) {
        $fragments['.mp-cart-count'] = mascotienda_cart_count();
        return $fragments;
    } );

    add_action( 'woocommerce_after_shop_loop', static function () {
        if ( ! mascotienda_redesign_enabled() || ! mascotienda_is_catalog() || wc_get_loop_prop( 'is_shortcode' ) ) {
            return;
        }

        $page = max( 1, (int) wc_get_loop_prop( 'current_page' ) );
        if ( $page >= (int) wc_get_loop_prop( 'total_pages' ) ) {
            return;
        }

        $first = ( $page - 1 ) * (int) wc_get_loop_prop( 'per_page' ) + 1;
        ?>
        <div class="mp-load-more" data-first="<?php echo esc_attr( $first ); ?>" hidden>
            <p class="mp-load-more-status" role="status"></p>
        </div>
        <?php
    }, 11 );

    add_action( 'woocommerce_before_shop_loop_item_title', static function () {
        global $product;
        if ( mascotienda_redesign_enabled() && $product instanceof WC_Product && ! $product->is_in_stock() ) {
            echo '<span class="mp-product-stock">Agotado</span>';
        }
    }, 9 );

    add_filter( 'woocommerce_product_add_to_cart_text', static function ( $label, $product ) {
        return mascotienda_redesign_enabled() && ! $product->is_in_stock() ? 'Ver producto' : $label;
    }, 10, 2 );

    $sale_label = static function ( $translation, $text ) {
        return 'Sale!' === $text && mascotienda_redesign_enabled() ? 'Oferta' : $translation;
    };
    add_filter( 'gettext_astra', $sale_label, 10, 2 );
    add_filter( 'gettext_woocommerce', $sale_label, 10, 2 );

    add_action( 'woocommerce_before_single_product', static function () {
        if ( mascotienda_redesign_enabled() ) {
            printf( '<a class="mp-catalog-back" href="%s"><span aria-hidden="true">←</span> Volver al catálogo</a>', esc_url( wc_get_page_permalink( 'shop' ) ) );
        }
    }, 12 );

    add_action( 'woocommerce_single_product_summary', static function () {
        if ( ! mascotienda_redesign_enabled() ) {
            return;
        }
        $brands = get_the_term_list( get_the_ID(), 'product_brand', '', ', ' );
        if ( is_string( $brands ) && '' !== $brands ) {
            echo '<div class="mp-product-brand">' . wp_kses_post( $brands ) . '</div>';
        }
    }, 4 );
}

function mascotienda_media( $path ) {
    return trailingslashit( wp_get_upload_dir()['baseurl'] ) . $path;
}

function mascotienda_primary_heading( $content, $page_id ) {
    $page_headings = array(
        2957 => 'ec11928', // Marcas.
        2126 => '244e7b1', // Ofertas.
        2662 => '3f85453', // Recién llegados.
        2646 => 'e068181', // Más vendidos.
    );
    if ( ! isset( $page_headings[ $page_id ] ) || ! is_page( $page_id ) ) {
        return $content;
    }

    // Elementor may serve cached widget markup. Change only the saved title widget's tag.
    $widget_id = preg_quote( $page_headings[ $page_id ], '~' );
    $pattern = '~(<div\b[^>]*\bdata-id="' . $widget_id . '"[^>]*>\s*(?:<div class="elementor-widget-container">\s*)?)<h2(\b[^>]*>.*?)</h2>~s';
    return preg_replace( $pattern, '$1<h1$2</h1>', $content, 1 ) ?? $content;
}

function mascotienda_home_banners( $content ) {
    $fallback = array(
        array(
            'url'    => home_url( '/ofertas/' ),
            'src'    => mascotienda_media( '2026/11/Promocion-Black-Week-para-Mascotas-1024x353.webp' ),
            'alt'    => 'Promoción Mascotienda Pasto',
            'width'  => 1024,
            'height' => 353,
        ),
        array(
            'url'    => home_url( '/ofertas/' ),
            'src'    => mascotienda_media( '2026/09/Ofertas_Mascotienda_Pasto_726-x-300-px-600x248.webp' ),
            'alt'    => 'Súper Ofertas Mascotienda Pasto',
            'width'  => 600,
            'height' => 248,
        ),
    );

    if ( ! is_string( $content ) || '' === $content ) {
        return array( 'banners' => $fallback );
    }

    // Only inspect Elementor content before the first WooCommerce product grid.
    $top_content = $content;
    if ( preg_match( '~<div\b[^>]*\bclass=["\'][^"\']*\bwoocommerce\b~i', $content, $match, PREG_OFFSET_CAPTURE ) ) {
        $top_content = substr( $content, 0, $match[0][1] );
    }

    $banners = array();
    $seen    = array();
    $pattern = '~(?:<a\b[^>]*\bhref=(["\'])([^"\']+)\1[^>]*>\s*(?:<(?:picture|source|figure)\b[^>]*>\s*)*)?<img\b([^>]+)>~is';
    if ( preg_match_all( $pattern, $top_content, $matches, PREG_SET_ORDER ) ) {
        foreach ( $matches as $item ) {
            $attrs = $item[3];
            $src   = '';
            if ( preg_match( '~\bdata-src=(["\'])([^"\']+)\1~i', $attrs, $m ) && 0 !== strpos( $m[2], 'data:' ) ) {
                $src = html_entity_decode( $m[2], ENT_QUOTES, 'UTF-8' );
            } elseif ( preg_match( '~\bsrc=(["\'])([^"\']+)\1~i', $attrs, $m ) && 0 !== strpos( $m[2], 'data:' ) ) {
                $src = html_entity_decode( $m[2], ENT_QUOTES, 'UTF-8' );
            }

            if ( '' === $src || isset( $seen[ $src ] ) || preg_match( '~\.svg(?:$|\?)~i', $src ) ) {
                continue;
            }

            $width  = preg_match( '~\bwidth=(["\'])(\d+)\1~i', $attrs, $m ) ? (int) $m[2] : 0;
            $height = preg_match( '~\bheight=(["\'])(\d+)\1~i', $attrs, $m ) ? (int) $m[2] : 0;
            if ( $width > 0 && $width < 200 ) {
                continue;
            }

            $alt = preg_match( '~\balt=(["\'])([^"\']*)\1~i', $attrs, $m ) ? html_entity_decode( $m[2], ENT_QUOTES, 'UTF-8' ) : '';
            if ( '' === trim( $alt ) ) {
                $alt = 'Promoción Mascotienda Pasto';
            }

            $href = ! empty( $item[2] ) ? html_entity_decode( $item[2], ENT_QUOTES, 'UTF-8' ) : home_url( '/ofertas/' );
            if ( false !== strpos( $href, '/product-category/ofertas' ) ) {
                $href = home_url( '/ofertas/' );
            }

            $seen[ $src ] = true;
            $banners[]    = array(
                'url'    => $href,
                'src'    => $src,
                'alt'    => $alt,
                'width'  => $width ?: 1200,
                'height' => $height ?: 450,
            );

            if ( count( $banners ) >= 2 ) {
                break;
            }
        }
    }

    return array( 'banners' => $banners ? $banners : $fallback );
}

function mascotienda_contact_map( $content ) {
    $address = 'Cl 18 #190, Pasto, Nariño';
    $src = 'https://maps.google.com/maps?q=' . rawurlencode( $address ) . '&t=m&z=15&output=embed&iwloc=near';
    if ( class_exists( 'WP_HTML_Tag_Processor' ) ) {
        $map = new WP_HTML_Tag_Processor( $content );
        if ( $map->next_tag( array( 'class_name' => 'elementor-element-e214776' ) ) && $map->next_tag( 'IFRAME' ) ) {
            $saved_src = $map->get_attribute( 'data-src' ) ?: $map->get_attribute( 'src' );
            wp_parse_str( (string) wp_parse_url( (string) $saved_src, PHP_URL_QUERY ), $location );
            if ( ! empty( $location['q'] ) && is_string( $location['q'] ) ) {
                $src = $saved_src;
                $address = $location['q'];
            }
        }
    }

    return array(
        'map_src' => $src,
        'map_link' => 'https://www.google.com/maps/search/?api=1&query=' . rawurlencode( $address ),
    );
}

function mascotienda_search() {
    if ( shortcode_exists( 'fibosearch' ) ) {
        echo do_shortcode( '[fibosearch class="mp-fibo" layout="classic" style="solaris" submit_btn="yes" submit_text=""]' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
        return;
    }
    ?>
    <form method="get" action="<?php echo esc_url( home_url( '/' ) ); ?>">
        <label class="screen-reader-text" for="mp-search-input">Buscar productos</label>
        <input id="mp-search-input" type="search" name="s" placeholder="Buscar productos">
        <input type="hidden" name="post_type" value="product">
    </form>
    <?php
}

function mascotienda_cart_count() {
    $count = function_exists( 'WC' ) && WC()->cart ? WC()->cart->get_cart_contents_count() : 0;
    return '<b class="mp-cart-count">' . esc_html( (string) $count ) . '</b>';
}

function mascotienda_featured_products() {
    $slugs = array(
        'agility-gold-grandes-adultos-3-kg',
        'simparica-trio-antiparasitario-interno-y-externo',
        'agility-gold-obesos-7-kg',
        'agility-gold-gatos-esterilizados-3-kg',
    );
    $ids = array();
    foreach ( $slugs as $slug ) {
        $product = get_page_by_path( $slug, OBJECT, 'product' );
        if ( $product && 'publish' === $product->post_status ) {
            $ids[] = (int) $product->ID;
        }
    }
    $selection = $ids ? ' ids="' . implode( ',', $ids ) . '" orderby="post__in"' : ' orderby="date"';
    mascotienda_products( $selection );
}

function mascotienda_products( $selection ) {
    $native_loading = static function ( $attributes ) {
        $attributes['data-no-lazy'] = '1';
        return $attributes;
    };
    add_filter( 'wp_get_attachment_image_attributes', $native_loading );
    echo do_shortcode( '[products columns="4" limit="4" ' . $selection . ']' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
    remove_filter( 'wp_get_attachment_image_attributes', $native_loading );
}

function mascotienda_home_product_section( $id, $title, $path, $selection ) {
    ?>
    <section class="mp-products" aria-labelledby="<?php echo esc_attr( $id ); ?>">
      <div class="mp-section-heading">
        <h2 id="<?php echo esc_attr( $id ); ?>"><?php echo esc_html( $title ); ?></h2>
        <a href="<?php echo esc_url( home_url( $path ) ); ?>">Ver todo <span aria-hidden="true">→</span></a>
      </div>
      <?php mascotienda_products( $selection ); ?>
    </section>
    <?php
}

function mascotienda_icon( $name ) {
    $paths = array(
        'cat' => 'M4 11V5l5 3h6l5-3v6a8 8 0 1 1-16 0Zm5 3h.01M15 14h.01M11 16l1 1 1-1',
        'dog' => 'M7 8 5 5 2 8l2 6 3-2m10-4 2-3 3 3-2 6-3-2M7 8a7 7 0 0 1 10 0v6a5 5 0 0 1-10 0V8Zm3 4h.01m4 0h.01M11 15h2',
        'tag' => 'M20 13 13 20 3 10V4h6l11 9ZM7 7h.01',
        'layout-grid' => 'M4 4h6v6H4zm10 0h6v6h-6zM4 14h6v6H4zm10 0h6v6h-6z',
        'mail' => 'M4 5h16v14H4zM4 6l8 6 8-6',
        'heart-pulse' => 'M3 12c-4-5 4-11 9-5 5-6 13 0 9 5l-9 8-9-8Zm1 0h5l2-4 2 7 2-3h5',
        'user-round' => 'M8 8a4 4 0 1 0 8 0 4 4 0 1 0-8 0ZM5 21v-2a7 5 0 0 1 14 0v2',
        'shopping-bag' => 'M5 7h14l1 14H4L5 7Zm4 2V6a3 3 0 0 1 6 0v3',
        'map-pin' => 'M19 10c0 5-7 11-7 11S5 15 5 10a7 7 0 0 1 14 0Zm-9 0a2 2 0 1 0 4 0 2 2 0 1 0-4 0Z',
        'truck' => 'M3 5h11v12H3zM14 9h4l3 4v4h-7m-8 2a2 2 0 1 0 0-4 2 2 0 0 0 0 4Zm12 0a2 2 0 1 0 0-4 2 2 0 0 0 0 4Z',
        'messages-square' => 'M3 4h15v11H9l-6 4V4Zm17 4h2v12l-4-2h-5',
        'shield-check' => 'M12 3c-3 2-6 3-8 3v6c0 5 8 9 8 9s8-4 8-9V6c-2 0-5-1-8-3Zm-4 9 3 3 5-5',
        'hand-heart' => 'm3 14 4-1 4 3h4a2 2 0 0 1 0 4H8l-5-2v-4Zm14 3 4-4M12 8c-2-4 3-5 4-2 2-3 7-2 4 2l-4 4-4-4Z',
        'message-circle' => 'M21 11a9 9 0 0 1-9 9c-2 0-3-.3-4-.8L3 21l1.8-5A9 9 0 1 1 21 11Z',
    );
    if ( isset( $paths[ $name ] ) ) {
        printf( '<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="%s"/></svg>', esc_attr( $paths[ $name ] ) );
    }
}
