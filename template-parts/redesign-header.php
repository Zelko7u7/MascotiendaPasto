<?php
$nav_items = array(
    'perros'    => array( 'label' => 'Perros', 'icon' => 'dog', 'url' => '/product-category/perros/', 'panel' => 'mp-perros' ),
    'gatos'     => array( 'label' => 'Gatos', 'icon' => 'cat', 'url' => '/product-category/gatos/', 'panel' => 'mp-gatos' ),
    'ofertas'   => array( 'label' => 'Ofertas', 'icon' => 'tag', 'url' => '/ofertas/' ),
    'marcas'    => array( 'label' => 'Marcas', 'icon' => 'layout-grid', 'url' => '/marcas/', 'panel' => 'mp-menu-marcas' ),
    'medicados' => array( 'label' => 'Medicados', 'icon' => 'heart-pulse', 'url' => '/product-category/alimentos-medicados-para-perros-y-gatos/', 'panel' => 'mp-menu-medicados' ),
);
?>
<div class="mp-header mp-shop">
  <div class="mp-shell mp-header-top">
    <button class="mp-mobile-menu mp-icon" type="button" aria-expanded="false" aria-controls="mp-nav" aria-label="Menú">☰</button>
    <a class="mp-logo" href="<?php echo esc_url( home_url( '/' ) ); ?>" aria-label="Mascotienda Pasto, inicio"><img src="<?php echo esc_url( mascotienda_media( '2026/03/mascotienda_pasto_logo-600x193.webp' ) ); ?>" alt="Mascotienda Pasto" width="240" height="77"></a>
    <nav id="mp-nav" class="mp-nav" aria-label="Categorías">
      <?php foreach ( $nav_items as $key => $item ) : ?>
        <?php if ( isset( $item['panel'] ) ) : ?>
          <div class="mp-nav-split">
            <a href="<?php echo esc_url( home_url( $item['url'] ) ); ?>"><?php mascotienda_icon( $item['icon'] ); ?><?php echo esc_html( $item['label'] ); ?></a>
            <button type="button" data-menu="<?php echo esc_attr( $key ); ?>" aria-expanded="false" aria-controls="<?php echo esc_attr( $item['panel'] ); ?>" aria-label="<?php echo esc_attr( 'Submenú de ' . $item['label'] ); ?>"><span class="mp-mobile-nav-icon" aria-hidden="true"><?php mascotienda_icon( $item['icon'] ); ?></span><span class="mp-chevron" aria-hidden="true"></span></button>
          </div>
        <?php else : ?>
          <a href="<?php echo esc_url( home_url( $item['url'] ) ); ?>"><?php mascotienda_icon( $item['icon'] ); ?><?php echo esc_html( $item['label'] ); ?></a>
        <?php endif; ?>
      <?php endforeach; ?>
    </nav>
    <div class="mp-header-end">
      <div class="mp-search" role="search" aria-label="Buscar productos"><?php mascotienda_search(); ?></div>
      <div class="mp-utilities">
        <?php
        $mp_account_logged_in = is_user_logged_in();
        $mp_account_label     = 'Cuenta';
        $mp_account_aria      = 'Mi cuenta';
        if ( $mp_account_logged_in ) {
            $mp_user = wp_get_current_user();
            $mp_name = trim( (string) $mp_user->first_name );
            if ( '' === $mp_name ) {
                $mp_name = trim( strtok( (string) $mp_user->display_name, ' ' ) ?: (string) $mp_user->user_login );
            }
            if ( '' !== $mp_name ) {
                $mp_account_label = $mp_name;
                $mp_account_aria  = 'Mi cuenta (' . $mp_name . ')';
            }
        }
        ?>
        <a class="mp-icon<?php echo $mp_account_logged_in ? ' mp-account-active' : ''; ?>" href="<?php echo esc_url( wc_get_page_permalink( 'myaccount' ) ); ?>" aria-label="<?php echo esc_attr( $mp_account_aria ); ?>"<?php echo $mp_account_logged_in ? ' title="' . esc_attr( 'Sesión iniciada como ' . $mp_account_label ) . '"' : ''; ?>><?php mascotienda_icon( 'user-round' ); ?><span class="mp-account-name"><?php echo esc_html( $mp_account_label ); ?></span></a>
        <a class="mp-icon" href="<?php echo esc_url( wc_get_cart_url() ); ?>" aria-label="Carrito"><?php mascotienda_icon( 'shopping-bag' ); ?><span>Carrito</span><?php echo mascotienda_cart_count(); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></a>
      </div>
    </div>
  </div>
  <div class="mp-mega-wrap mp-shell">
    <section id="mp-perros" class="mp-mega" aria-label="Categorías de Perros" hidden>
      <div class="mp-mega-heading"><h2>Perros</h2><a href="<?php echo esc_url( home_url( $nav_items['perros']['url'] ) ); ?>">Ver todo <span aria-hidden="true">→</span></a><button type="button" data-close-menu aria-label="Cerrar categorías de Perros">×</button></div>
      <div class="mp-category-pictures">
        <a href="<?php echo esc_url( home_url( '/product-category/perros/perros-adultos/' ) ); ?>"><img loading="lazy" data-no-lazy="1" src="<?php echo esc_url( mascotienda_media( '2026/04/Perros-adultos-en-Pasto-100x100.png' ) ); ?>" alt="" width="100" height="100">Adultos</a>
        <a href="<?php echo esc_url( home_url( '/product-category/perros/cachorros/' ) ); ?>"><img loading="lazy" data-no-lazy="1" src="<?php echo esc_url( mascotienda_media( '2026/04/Perros-Cachorros-en-Pasto-100x100.png' ) ); ?>" alt="" width="100" height="100">Cachorros</a>
        <a href="<?php echo esc_url( home_url( '/product-category/perros/perros-adultos-mayores/' ) ); ?>"><img class="mp-photo-blend" loading="lazy" data-no-lazy="1" src="<?php echo esc_url( mascotienda_media( '2026/04/Comida-perros-adulto-mayor-en-pasto-100x100.png' ) ); ?>" alt="" width="100" height="100">Abuelos</a>
        <a href="<?php echo esc_url( home_url( '/product-category/perros/cuidado-de-la-piel/' ) ); ?>"><img loading="lazy" data-no-lazy="1" src="<?php echo esc_url( mascotienda_media( '2026/04/Comida-cuidado-de-piel-perros-pasto-100x100.png' ) ); ?>" alt="" width="100" height="100">Piel</a>
        <a href="<?php echo esc_url( home_url( '/product-category/perros/antipulgas-y-desparasitantes-perros/' ) ); ?>" aria-label="Control antipulgas y desparasitantes para perros"><img loading="lazy" data-no-lazy="1" src="<?php echo esc_url( mascotienda_media( '2026/04/antipulgas-y-desparasitantes-en-pasto-100x100.png' ) ); ?>" alt="" width="100" height="100">Control</a>
        <a href="<?php echo esc_url( home_url( '/product-category/perros/whole-bark-natural/' ) ); ?>"><img class="mp-photo-blend" loading="lazy" data-no-lazy="1" src="<?php echo esc_url( get_stylesheet_directory_uri() . '/redesign-images/whole-bark.webp' ); ?>" alt="" width="120" height="120">Whole Bark Natural</a>
        <a href="<?php echo esc_url( home_url( '/product-category/perros/medicados-perro/' ) ); ?>"><img loading="lazy" data-no-lazy="1" src="<?php echo esc_url( get_stylesheet_directory_uri() . '/redesign-images/perros-medicados.webp' ); ?>" alt="" width="96" height="96">Medicados</a>
        <a href="<?php echo esc_url( home_url( '/product-category/perros/raza-pequena/' ) ); ?>"><img loading="lazy" data-no-lazy="1" src="<?php echo esc_url( get_stylesheet_directory_uri() . '/redesign-images/raza-pequena.webp' ); ?>" alt="" width="96" height="96">Raza pequeña</a>
        <a href="<?php echo esc_url( home_url( '/product-category/perros/razas-medianas-y-grandes/' ) ); ?>"><img loading="lazy" data-no-lazy="1" src="<?php echo esc_url( get_stylesheet_directory_uri() . '/redesign-images/razas-medianas-grandes.webp' ); ?>" alt="" width="96" height="96">Razas medianas y grandes</a>
        <a href="<?php echo esc_url( home_url( '/product-category/perros/obesos/' ) ); ?>"><img loading="lazy" data-no-lazy="1" src="<?php echo esc_url( get_stylesheet_directory_uri() . '/redesign-images/perros-control-peso.webp' ); ?>" alt="" width="120" height="120">Control de peso</a>
        <a href="<?php echo esc_url( home_url( '/product-category/perros/snacks/' ) ); ?>"><img loading="lazy" data-no-lazy="1" src="<?php echo esc_url( get_stylesheet_directory_uri() . '/redesign-images/perros-snacks.webp' ); ?>" alt="" width="96" height="96">Snacks</a>
      </div>
    </section>
    <section id="mp-gatos" class="mp-mega" aria-label="Categorías de Gatos" hidden>
      <div class="mp-mega-heading"><h2>Gatos</h2><a href="<?php echo esc_url( home_url( $nav_items['gatos']['url'] ) ); ?>">Ver todo <span aria-hidden="true">→</span></a><button type="button" data-close-menu aria-label="Cerrar categorías de Gatos">×</button></div>
      <div class="mp-category-pictures">
        <a href="<?php echo esc_url( home_url( '/product-category/gatos/gatos-adultos/' ) ); ?>"><img loading="lazy" data-no-lazy="1" src="<?php echo esc_url( mascotienda_media( '2026/04/Gatos-adultos-100x100.png' ) ); ?>" alt="" width="100" height="100">Adultos</a>
        <a href="<?php echo esc_url( home_url( '/product-category/gatos/gaticos/' ) ); ?>"><img loading="lazy" data-no-lazy="1" src="<?php echo esc_url( mascotienda_media( '2026/04/Gatitos-100x100.png' ) ); ?>" alt="" width="100" height="100">Gatitos</a>
        <a href="<?php echo esc_url( home_url( '/product-category/gatos/gatos-castrados-y-esterilizados/' ) ); ?>"><img loading="lazy" data-no-lazy="1" src="<?php echo esc_url( mascotienda_media( '2026/04/Gatos-esterilizados-100x100.png' ) ); ?>" alt="" width="100" height="100">Esterilizados</a>
        <a href="<?php echo esc_url( home_url( '/product-category/gatos/gatos-obesos/' ) ); ?>"><img loading="lazy" data-no-lazy="1" src="<?php echo esc_url( mascotienda_media( '2026/04/Gatos-obesos-100x100.png' ) ); ?>" alt="" width="100" height="100">Obesos</a>
        <a href="<?php echo esc_url( home_url( '/product-category/gatos/antipulgas-y-desparasitantes-gatos/' ) ); ?>" aria-label="Control antipulgas y desparasitantes para gatos"><img loading="lazy" data-no-lazy="1" src="<?php echo esc_url( mascotienda_media( '2026/04/Antipulgas-y-garrapatas-gatos-100x100.png' ) ); ?>" alt="" width="100" height="100">Control</a>
        <a href="<?php echo esc_url( home_url( '/product-category/gatos/medicados-gatos/' ) ); ?>"><img loading="lazy" data-no-lazy="1" src="<?php echo esc_url( get_stylesheet_directory_uri() . '/redesign-images/gatos-medicados.webp' ); ?>" alt="" width="160" height="240">Medicados</a>
        <a href="<?php echo esc_url( home_url( '/product-category/gatos/arena_para_gatos/' ) ); ?>"><img loading="lazy" data-no-lazy="1" src="<?php echo esc_url( get_stylesheet_directory_uri() . '/redesign-images/gatos-arena.webp' ); ?>" alt="" width="240" height="160">Arena</a>
        <a href="<?php echo esc_url( home_url( '/product-category/gatos/alimento-humedo-gatos/' ) ); ?>"><img loading="lazy" data-no-lazy="1" src="<?php echo esc_url( get_stylesheet_directory_uri() . '/redesign-images/gatos-humedo.webp' ); ?>" alt="" width="96" height="96">Alimento húmedo</a>
      </div>
    </section>
    <section id="mp-menu-medicados" class="mp-mega" aria-label="Alimentos medicados para perros y gatos" hidden>
      <div class="mp-mega-heading">
        <h2>Medicados</h2>
        <a href="<?php echo esc_url( home_url( $nav_items['medicados']['url'] ) ); ?>">Ver todo <span aria-hidden="true">→</span></a>
        <button type="button" data-close-menu aria-label="Cerrar Medicados">×</button>
      </div>
      <div class="mp-category-pictures mp-medicated-pictures">
        <a href="<?php echo esc_url( home_url( '/product-category/gatos/medicados-gatos/' ) ); ?>"><img loading="lazy" data-no-lazy="1" src="<?php echo esc_url( get_stylesheet_directory_uri() . '/redesign-images/gatos-medicados.webp' ); ?>" alt="" width="160" height="240">Medicados para gatos</a>
        <a href="<?php echo esc_url( home_url( '/product-category/perros/medicados-perro/' ) ); ?>"><img loading="lazy" data-no-lazy="1" src="<?php echo esc_url( get_stylesheet_directory_uri() . '/redesign-images/perros-medicados.webp' ); ?>" alt="" width="96" height="96">Medicados para perros</a>
      </div>
    </section>
    <section id="mp-menu-marcas" class="mp-mega" aria-label="Marcas de Mascotienda Pasto" hidden>
      <div class="mp-mega-heading"><h2>Marcas</h2><a href="<?php echo esc_url( home_url( $nav_items['marcas']['url'] ) ); ?>">Ver todas <span aria-hidden="true">→</span></a><button type="button" data-close-menu aria-label="Cerrar marcas">×</button></div>
      <div class="mp-brand-menu-grid">
        <a href="<?php echo esc_url( home_url( '/marca/royal-canin/' ) ); ?>"><img loading="lazy" data-no-lazy="1" src="<?php echo esc_url( mascotienda_media( '2026/09/Royal_Canin_logo-300x300.webp' ) ); ?>" alt="" width="300" height="300">Royal Canin</a>
        <a href="<?php echo esc_url( home_url( '/marca/hills/' ) ); ?>"><img loading="lazy" data-no-lazy="1" src="<?php echo esc_url( mascotienda_media( '2026/09/Hills_logo-300x300.webp' ) ); ?>" alt="" width="300" height="300">Hill’s</a>
        <a href="<?php echo esc_url( home_url( '/marca/pro-plan/' ) ); ?>"><img loading="lazy" data-no-lazy="1" src="<?php echo esc_url( mascotienda_media( '2026/09/Pro_plan_logo-300x300.webp' ) ); ?>" alt="" width="300" height="300">Pro Plan</a>
        <a href="<?php echo esc_url( home_url( '/marca/agility-gold/' ) ); ?>"><img loading="lazy" data-no-lazy="1" src="<?php echo esc_url( mascotienda_media( '2026/09/Agility_gold_logo-300x300.webp' ) ); ?>" alt="" width="300" height="300">Agility Gold</a>
        <a href="<?php echo esc_url( home_url( '/product-category/perros/whole-bark-natural/' ) ); ?>"><img loading="lazy" data-no-lazy="1" src="<?php echo esc_url( get_stylesheet_directory_uri() . '/redesign-images/whole-bark.webp' ); ?>" alt="" width="120" height="120">Whole Bark Natural</a>
        <a href="<?php echo esc_url( home_url( '/marca/chunky/' ) ); ?>"><img loading="lazy" data-no-lazy="1" src="<?php echo esc_url( mascotienda_media( '2026/09/Chunky_logo-300x300.webp' ) ); ?>" alt="" width="300" height="300">Chunky</a>
        <a href="<?php echo esc_url( home_url( '/product-category/select/' ) ); ?>"><img loading="lazy" data-no-lazy="1" src="<?php echo esc_url( mascotienda_media( '2026/09/Select_Logo-300x300.webp' ) ); ?>" alt="" width="300" height="300">Select</a>
        <a href="<?php echo esc_url( home_url( '/marca/virbac-hpm/' ) ); ?>"><img loading="lazy" data-no-lazy="1" src="<?php echo esc_url( mascotienda_media( '2026/09/Virbac_Hpm_logo-300x300.webp' ) ); ?>" alt="" width="300" height="300">Virbac HPM</a>
        <a href="<?php echo esc_url( home_url( '/marca/ringo/' ) ); ?>"><img loading="lazy" data-no-lazy="1" src="<?php echo esc_url( mascotienda_media( '2026/09/Ringo_logo-300x300.webp' ) ); ?>" alt="" width="300" height="300">Ringo</a>
        <a href="<?php echo esc_url( home_url( '/product-category/total-max/' ) ); ?>"><img loading="lazy" data-no-lazy="1" src="<?php echo esc_url( mascotienda_media( '2026/09/Max_logo-150x150.webp' ) ); ?>" alt="" width="150" height="150">Total Max</a>
        <a href="<?php echo esc_url( home_url( '/marca/dog-chow/' ) ); ?>"><img loading="lazy" data-no-lazy="1" src="<?php echo esc_url( mascotienda_media( '2026/09/Dog_Chow_logo-150x150.webp' ) ); ?>" alt="" width="150" height="150">Dog Chow</a>
        <a href="<?php echo esc_url( home_url( '/product-category/perros/nutriss/' ) ); ?>"><img loading="lazy" data-no-lazy="1" src="<?php echo esc_url( mascotienda_media( '2026/09/Nutriss_Logo-150x150.webp' ) ); ?>" alt="" width="150" height="150">Nutriss</a>
        <a href="<?php echo esc_url( home_url( '/marca/nutre-can/' ) ); ?>"><img loading="lazy" data-no-lazy="1" src="<?php echo esc_url( mascotienda_media( '2026/09/Nutre_Can_logo-150x150.webp' ) ); ?>" alt="" width="150" height="150">Nutre Can</a>
        <a href="<?php echo esc_url( home_url( '/marca/cat-chow/' ) ); ?>"><img loading="lazy" data-no-lazy="1" src="<?php echo esc_url( mascotienda_media( '2026/09/Cat_chow_logo-150x150.webp' ) ); ?>" alt="" width="150" height="150">Cat Chow</a>
        <a href="<?php echo esc_url( home_url( '/product-category/gatos/mirringo/' ) ); ?>"><img loading="lazy" data-no-lazy="1" src="<?php echo esc_url( mascotienda_media( '2026/09/Mirringo_logo-150x150.webp' ) ); ?>" alt="" width="150" height="150">Mirringo</a>
      </div>
    </section>
  </div>
</div>
