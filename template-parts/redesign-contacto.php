<div class="mp-contact-page">
    <section class="mp-contact-panel mp-contact-intro" aria-labelledby="mp-contact-title">
        <div class="mp-contact-copy">
            <h1 id="mp-contact-title">Contáctanos</h1>
            <p>Te ayudamos con tu pedido o a elegir el producto adecuado para tu mascota.</p>
            <div class="mp-contact-channels">
                <a class="mp-contact-whatsapp" href="https://wa.me/573225229573" target="_blank" rel="noopener">
                    <?php mascotienda_icon( 'message-circle' ); ?>
                    <span><strong>WhatsApp</strong><small>+57 322 522 9573</small></span>
                </a>
                <a class="mp-contact-email" href="mailto:ventas@mascotiendapasto.com">
                    <?php mascotienda_icon( 'mail' ); ?>
                    <strong>Enviar un correo</strong>
                </a>
            </div>
            <?php get_template_part( 'template-parts/redesign', 'social' ); ?>
        </div>
        <div class="mp-contact-photo">
            <img src="<?php echo esc_url( mascotienda_media( '2019/07/founders3-free-img-2.jpg' ) ); ?>" width="600" height="789" alt="" decoding="async">
        </div>
    </section>

    <?php if ( shortcode_exists( 'wpforms' ) ) : ?>
        <section class="mp-contact-panel mp-contact-copy" aria-labelledby="mp-contact-form-title">
            <h2 id="mp-contact-form-title">Envíanos un mensaje</h2>
            <?php echo do_shortcode( '[wpforms id="300"]' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
        </section>
    <?php endif; ?>

    <section class="mp-contact-panel mp-contact-location" aria-labelledby="mp-contact-location-title">
        <div class="mp-contact-copy">
            <h2 id="mp-contact-location-title">Bodega y domicilios</h2>
            <p>Somos una tienda 100 % virtual. Hacemos domicilios gratis en Pasto y recibimos pago contra entrega.</p>
            <address>
                <strong>Calle 18E # 2B-189</strong><br>
                Barrio El Tejar, Pasto
            </address>
            <a class="mp-contact-map-link" href="<?php echo esc_url( $args['map_link'] ); ?>" target="_blank" rel="noopener">
                <?php mascotienda_icon( 'map-pin' ); ?>
                Abrir en Google Maps
            </a>
        </div>
        <div class="mp-contact-map">
            <iframe src="<?php echo esc_url( $args['map_src'] ); ?>" title="Mapa de la bodega de Mascotienda Pasto" loading="lazy" data-no-lazy="1"></iframe>
        </div>
    </section>

    <section class="mp-contact-panel mp-contact-copy mp-contact-faq" aria-labelledby="mp-contact-faq-title">
        <h2 id="mp-contact-faq-title">Preguntas frecuentes</h2>
        <div class="mp-contact-questions">
            <details>
                <summary>¿Qué datos envío para consultar mi pedido?<span class="mp-chevron" aria-hidden="true"></span></summary>
                <p>Escríbenos por WhatsApp o correo con tu número de pedido. Si no lo tienes a mano, indícanos el nombre con el que hiciste la compra.</p>
            </details>
            <details>
                <summary>¿Cuándo llega mi domicilio en Pasto?<span class="mp-chevron" aria-hidden="true"></span></summary>
                <p>Si haces tu pedido antes de las <strong>4:30 p. m.</strong>, puedes recibirlo el mismo día en Pasto.</p>
            </details>
            <details>
                <summary>¿Cuánto cuesta el envío fuera de Pasto?<span class="mp-chevron" aria-hidden="true"></span></summary>
                <p>Enviamos a toda Colombia. La tarifa se calcula al indicar tu municipio de entrega durante la compra.</p>
            </details>
            <details>
                <summary>¿Puedo pagar en línea?<span class="mp-chevron" aria-hidden="true"></span></summary>
                <p>Sí. Puedes pagar en línea o elegir pago contra entrega cuando esté disponible para tu pedido.</p>
            </details>
        </div>
    </section>
</div>
