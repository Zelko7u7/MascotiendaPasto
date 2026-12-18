<?php
$banners      = ! empty( $args['banners'] ) && is_array( $args['banners'] ) ? $args['banners'] : array();
$banner_count = count( $banners );
?>
<div id="mp-inicio" class="mp-shop mp-shell mp-main" aria-labelledby="mp-home-title">
  <?php if ( $banner_count > 0 ) : ?>
  <section id="mp-promos" aria-label="Promociones de Mascotienda Pasto">
    <div class="mp-heros">
      <?php foreach ( $banners as $index => $banner ) : ?>
        <a class="mp-banner-link<?php echo 0 === $index ? ' mp-banner-current' : ''; ?>" href="<?php echo esc_url( $banner['url'] ); ?>"><img class="mp-banner" data-no-lazy="1" src="<?php echo esc_url( $banner['src'] ); ?>" alt="<?php echo esc_attr( $banner['alt'] ); ?>" width="<?php echo esc_attr( (string) $banner['width'] ); ?>" height="<?php echo esc_attr( (string) $banner['height'] ); ?>"></a>
      <?php endforeach; ?>
    </div>
    <?php if ( $banner_count > 1 ) : ?>
    <div class="mp-slide-controls" aria-label="Elegir banner">
      <button type="button" data-step="-1" aria-label="Banner anterior">‹</button><span data-position aria-live="polite">1 / <?php echo esc_html( (string) $banner_count ); ?></span><button type="button" data-step="1" aria-label="Banner siguiente">›</button>
    </div>
    <?php endif; ?>
  </section>
  <?php endif; ?>
  <h1 id="mp-home-title">Mascotienda Pasto <span>Alimentos, antipulgas y accesorios para perros y gatos</span></h1>
  <section id="mp-servicios" class="mp-benefits" aria-label="Servicios de Mascotienda">
    <p class="mp-benefits-kicker">Beneficios de comprar en Mascotienda Pasto</p>
    <ul class="mp-benefit-list">
      <li>
        <details name="mp-benefits">
          <summary><span class="mp-benefit-icon" aria-hidden="true"><?php mascotienda_icon( 'map-pin' ); ?></span><strong><span class="mp-benefit-full">Envío gratis en Pasto</span><span class="mp-benefit-short" aria-hidden="true">Envío gratis</span></strong><span class="mp-chevron" aria-hidden="true"></span></summary>
          <div class="mp-benefit-body"><p>Pide antes de las <b>4:30&nbsp;p.&nbsp;m.</b> y recibe el mismo día en Pasto.</p></div>
        </details>
      </li>
      <li>
        <details name="mp-benefits">
          <summary><span class="mp-benefit-icon" aria-hidden="true"><?php mascotienda_icon( 'truck' ); ?></span><strong><span class="mp-benefit-full">Envíos a toda Colombia</span><span class="mp-benefit-short" aria-hidden="true">Envíos país</span></strong><span class="mp-chevron" aria-hidden="true"></span></summary>
          <div class="mp-benefit-body"><p>Enviamos a toda Colombia. La tarifa se calcula al indicar tu municipio de entrega.</p></div>
        </details>
      </li>
      <li>
        <details name="mp-benefits">
          <summary><span class="mp-benefit-icon" aria-hidden="true"><?php mascotienda_icon( 'messages-square' ); ?></span><strong><span class="mp-benefit-full">Asesoría personalizada</span><span class="mp-benefit-short" aria-hidden="true">Asesoría</span></strong><span class="mp-chevron" aria-hidden="true"></span></summary>
          <div class="mp-benefit-body">
            <p>Te orientamos para elegir el alimento de tu mascota.</p>
            <a href="https://wa.me/573225229573" target="_blank" rel="noopener" aria-label="Escríbenos por WhatsApp para recibir asesoría">Escríbenos <span aria-hidden="true">↗</span></a>
          </div>
        </details>
      </li>
      <li>
        <details name="mp-benefits">
          <summary><span class="mp-benefit-icon" aria-hidden="true"><?php mascotienda_icon( 'shield-check' ); ?></span><strong><span class="mp-benefit-full">Pago seguro</span><span class="mp-benefit-short" aria-hidden="true">Pago seguro</span></strong><span class="mp-chevron" aria-hidden="true"></span></summary>
          <div class="mp-benefit-body"><p>Paga en línea o contra entrega.</p></div>
        </details>
      </li>
      <li>
        <details name="mp-benefits">
          <summary><span class="mp-benefit-icon" aria-hidden="true"><?php mascotienda_icon( 'hand-heart' ); ?></span><strong><span class="mp-benefit-full">Confianza y experiencia</span><span class="mp-benefit-short" aria-hidden="true">Confianza</span></strong><span class="mp-chevron" aria-hidden="true"></span></summary>
          <div class="mp-benefit-body"><p>Tres años atendiendo a clientes en Colombia.</p></div>
        </details>
      </li>
    </ul>
  </section>
  <section class="mp-products" aria-labelledby="mp-products-title">
    <div class="mp-section-heading">
      <h2 id="mp-products-title">Nutrición y cuidado para tu mascota <span>Desparasitantes y más con entrega rápida</span></h2>
      <a href="<?php echo esc_url( home_url( '/shop/' ) ); ?>">Ver tienda <span aria-hidden="true">→</span></a>
    </div>
    <?php mascotienda_featured_products(); ?>
  </section>
  <?php
  mascotienda_home_product_section( 'mp-home-offers', 'Las mejores ofertas', '/ofertas/', 'on_sale="true" orderby="rand"' );
  mascotienda_home_product_section( 'mp-home-new', 'Recién llegados a la tienda', '/llegados/', 'orderby="date" order="DESC"' );
  ?>
  <section id="mp-marcas" class="mp-brands" aria-labelledby="mp-brands-title">
    <div class="mp-section-heading"><h2 id="mp-brands-title">Marcas para tu mascota</h2><div class="mp-brand-actions"><button type="button" data-pause>Pausar</button><a href="<?php echo esc_url( home_url( '/marcas/' ) ); ?>">Ver marcas <span aria-hidden="true">→</span></a></div></div>
    <div class="mp-brand-window">
      <div class="mp-brand-track">
        <a href="<?php echo esc_url( home_url( '/marca/royal-canin/' ) ); ?>"><img src="<?php echo esc_url( mascotienda_media( '2026/09/Royal_Canin_logo-300x300.webp' ) ); ?>" alt="" width="300" height="300" loading="lazy"><span class="mp-brand-name">Royal Canin</span></a>
        <a href="<?php echo esc_url( home_url( '/marca/hills/' ) ); ?>"><img src="<?php echo esc_url( mascotienda_media( '2026/09/Hills_logo-300x300.webp' ) ); ?>" alt="" width="300" height="300" loading="lazy"><span class="mp-brand-name">Hill’s</span></a>
        <a href="<?php echo esc_url( home_url( '/marca/pro-plan/' ) ); ?>"><img src="<?php echo esc_url( mascotienda_media( '2026/09/Pro_plan_logo-300x300.webp' ) ); ?>" alt="" width="300" height="300" loading="lazy"><span class="mp-brand-name">Pro Plan</span></a>
        <a href="<?php echo esc_url( home_url( '/marca/agility-gold/' ) ); ?>"><img src="<?php echo esc_url( mascotienda_media( '2026/09/Agility_gold_logo-300x300.webp' ) ); ?>" alt="" width="300" height="300" loading="lazy"><span class="mp-brand-name">Agility Gold</span></a>
        <a href="<?php echo esc_url( home_url( '/marca/chunky/' ) ); ?>"><img src="<?php echo esc_url( mascotienda_media( '2026/09/Chunky_logo-300x300.webp' ) ); ?>" alt="" width="300" height="300" loading="lazy"><span class="mp-brand-name">Chunky</span></a>
        <a href="<?php echo esc_url( home_url( '/product-category/select/' ) ); ?>"><img src="<?php echo esc_url( mascotienda_media( '2026/09/Select_Logo-300x300.webp' ) ); ?>" alt="" width="300" height="300" loading="lazy"><span class="mp-brand-name">Select</span></a>
        <a href="<?php echo esc_url( home_url( '/marca/virbac-hpm/' ) ); ?>"><img src="<?php echo esc_url( mascotienda_media( '2026/09/Virbac_Hpm_logo-300x300.webp' ) ); ?>" alt="" width="300" height="300" loading="lazy"><span class="mp-brand-name">Virbac HPM</span></a>
        <a href="<?php echo esc_url( home_url( '/marca/ringo/' ) ); ?>"><img src="<?php echo esc_url( mascotienda_media( '2026/09/Ringo_logo-300x300.webp' ) ); ?>" alt="" width="300" height="300" loading="lazy"><span class="mp-brand-name">Ringo</span></a>
      </div>
    </div>
  </section>
  <?php
  mascotienda_home_product_section( 'mp-home-bestsellers', 'Los más vendidos en Pasto', '/mas_vendidos/', 'best_selling="true"' );
  mascotienda_home_product_section( 'mp-home-cats', 'Gatos en Pasto', '/product-category/gatos/', 'category="gatos" orderby="rand"' );
  mascotienda_home_product_section( 'mp-home-dogs', 'Alimentos para perros en Pasto', '/product-category/perros/', 'category="perros" orderby="rand"' );
  ?>
  <section class="mp-products" aria-labelledby="mp-home-parasites">
    <div class="mp-section-heading">
      <h2 id="mp-home-parasites">Antipulgas y desparasitantes en Pasto</h2>
      <a href="<?php echo esc_url( home_url( '/product-category/perros/antipulgas-y-desparasitantes-perros/' ) ); ?>">Ver todo <span aria-hidden="true">→</span></a>
    </div>
    <?php mascotienda_products( 'category="antipulgas-y-desparasitantes-perros" orderby="rand"' ); ?>
    <?php mascotienda_products( 'category="antipulgas-y-desparasitantes-gatos" orderby="rand"' ); ?>
  </section>
  <section class="mp-home-support" aria-labelledby="mp-delivery-title">
    <div class="mp-delivery">
      <div>
        <h2 id="mp-delivery-title">Servicio a domicilio gratis en Pasto</h2>
        <p>Somos una tienda virtual en San Juan de Pasto y hacemos despachos a toda Colombia.</p>
        <a class="mp-support-action" href="<?php echo esc_url( home_url( '/shop/' ) ); ?>">Ver tienda <span aria-hidden="true">↗</span></a>
      </div>
      <img src="<?php echo esc_url( mascotienda_media( '2021/03/girl-with-dog-1-300x246.png' ) ); ?>" alt="" width="180" height="148" loading="lazy">
    </div>
    <div class="mp-home-advice">
      <h3>Te asesoramos</h3>
      <p>Contamos con profesionales en nutrición animal que te brindarán la mejor asesoría sobre la alimentación que debe tener tu mascota; además, te sacarán de cualquier duda sobre los productos que aquí encuentres. No dudes en preguntar.</p>
      <a class="mp-support-action" href="https://wa.me/573225229573" target="_blank" rel="noopener">Escríbenos por WhatsApp <span aria-hidden="true">↗</span></a>
      <?php get_template_part( 'template-parts/redesign', 'social' ); ?>
    </div>
  </section>
</div>
