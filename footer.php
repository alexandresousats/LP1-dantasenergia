    <?php
    $footer_logo        = dantas_mod('dantas_footer_logo', '');
    $footer_description = dantas_mod(
        'dantas_footer_description',
        __('Energia solar residencial e comercial. Projeto, instalação e acompanhamento para você economizar na conta de luz.', 'dantasenergia')
    );
    $footer_nav_title     = dantas_mod('dantas_footer_nav_title', __('Navegação', 'dantasenergia'));
    $footer_contact_title = dantas_mod('dantas_footer_contact_title', __('Fale com a gente', 'dantasenergia'));
    $footer_whatsapp      = dantas_mod('dantas_footer_whatsapp_label', __('Conversar no WhatsApp', 'dantasenergia'));
    $footer_copyright     = dantas_mod(
        'dantas_footer_copyright',
        __('Todos os direitos reservados.', 'dantasenergia')
    );

    if ('' === $footer_logo) {
        $custom_logo_id = (int) get_theme_mod('custom_logo', 0);
        if ($custom_logo_id > 0) {
            $custom_logo_url = wp_get_attachment_image_url($custom_logo_id, 'full');
            $footer_logo     = is_string($custom_logo_url) ? $custom_logo_url : '';
        }
    }
    ?>
    <footer class="site-footer is-ready" data-reveal>
        <div class="container footer-main" data-reveal-item>
            <div class="footer-brand">
                <a class="footer-brand-link" href="<?php echo esc_url(home_url('/')); ?>" aria-label="<?php echo esc_attr(get_bloginfo('name')); ?>">
                    <?php if ('' !== $footer_logo) : ?>
                        <img class="footer-brand-logo" src="<?php echo esc_url($footer_logo); ?>" alt="<?php echo esc_attr(get_bloginfo('name')); ?>">
                    <?php else : ?>
                        <span class="footer-brand-text">Dantas <strong>Energia</strong></span>
                    <?php endif; ?>
                </a>
                <?php if ('' !== $footer_description) : ?>
                    <p class="footer-description"><?php echo esc_html($footer_description); ?></p>
                <?php endif; ?>
            </div>
            <div class="footer-column">
                <p class="footer-title"><?php echo esc_html($footer_nav_title); ?></p>
                <ul class="footer-links">
                    <li><a href="<?php echo esc_url(home_url('/#servicos')); ?>"><?php esc_html_e('Serviços', 'dantasenergia'); ?></a></li>
                    <li><a href="<?php echo esc_url(home_url('/#como-funciona')); ?>"><?php esc_html_e('Como funciona', 'dantasenergia'); ?></a></li>
                    <li><a href="<?php echo esc_url(home_url('/#financiamento')); ?>"><?php esc_html_e('Financiamento', 'dantasenergia'); ?></a></li>
                    <li><a href="<?php echo esc_url(home_url('/#garantia')); ?>"><?php esc_html_e('Garantia', 'dantasenergia'); ?></a></li>
                    <li><a href="<?php echo esc_url(home_url('/#monitoramento')); ?>"><?php esc_html_e('Monitoramento', 'dantasenergia'); ?></a></li>
                    <li><a href="<?php echo esc_url(home_url('/#quem-somos')); ?>"><?php esc_html_e('Quem somos', 'dantasenergia'); ?></a></li>
                    <li><a href="<?php echo esc_url(dantas_blog_url()); ?>"><?php esc_html_e('Blog', 'dantasenergia'); ?></a></li>
                    <li><a href="<?php echo esc_url(home_url('/#contato')); ?>"><?php esc_html_e('Contato', 'dantasenergia'); ?></a></li>
                </ul>
            </div>
            <div class="footer-column footer-contact">
                <p class="footer-title"><?php echo esc_html($footer_contact_title); ?></p>
                <ul class="footer-contact-list">
                    <li>
                        <span class="footer-contact-icon" aria-hidden="true">
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="none"><path d="M6.6 3h3l1.5 4.1-2 1.5a15.8 15.8 0 0 0 6.3 6.3l1.5-2L21 14.4v3c0 2-1.6 3.6-3.6 3.6A14.4 14.4 0 0 1 3 6.6C3 4.6 4.6 3 6.6 3z" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"/></svg>
                        </span>
                        <a href="tel:<?php echo esc_attr(preg_replace('/\D+/', '', dantas_mod('dantas_phone', '11999999999'))); ?>"><?php echo esc_html(dantas_mod('dantas_phone', '(11) 99999-9999')); ?></a>
                    </li>
                    <li>
                        <span class="footer-contact-icon" aria-hidden="true">
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="none"><rect x="3" y="5" width="18" height="14" rx="2" stroke="currentColor" stroke-width="1.7"/><path d="m4 7 8 6 8-6" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"/></svg>
                        </span>
                        <a href="mailto:<?php echo esc_attr(dantas_mod('dantas_email', 'contato@dantasenergia.com.br')); ?>"><?php echo esc_html(dantas_mod('dantas_email', 'contato@dantasenergia.com.br')); ?></a>
                    </li>
                </ul>
                <a class="footer-whatsapp" href="<?php echo esc_url(dantas_whatsapp_link()); ?>" target="_blank" rel="noopener noreferrer">
                    <?php echo esc_html($footer_whatsapp); ?>
                    <svg width="17" height="17" viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M5 12h14M14 7l5 5-5 5" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/></svg>
                </a>
            </div>
        </div>
        <div class="container footer-bottom" data-reveal-item>
            <p>&copy; <?php echo esc_html(gmdate('Y')); ?> <?php bloginfo('name'); ?>. <?php echo esc_html($footer_copyright); ?></p>
            <a href="#topo"><?php esc_html_e('Voltar ao topo', 'dantasenergia'); ?> <span aria-hidden="true">↑</span></a>
        </div>
    </footer>

    <a class="mobile-cta" href="<?php echo esc_url(dantas_whatsapp_link()); ?>" target="_blank" rel="noopener noreferrer">
        <?php esc_html_e('Falar no WhatsApp', 'dantasenergia'); ?>
    </a>

    <a class="back-to-top" href="#topo">
        <span class="sr-only"><?php esc_html_e('Voltar ao topo', 'dantasenergia'); ?></span>
        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M12 19V5M7 10l5-5 5 5" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/></svg>
    </a>

    <?php wp_footer(); ?>
</body>
</html>
