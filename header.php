<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
    <meta charset="<?php bloginfo('charset'); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>

<a class="skip-link" href="#conteudo"><?php esc_html_e('Pular para o conteúdo', 'dantasenergia'); ?></a>

<header class="site-header is-ready" id="topo">
    <div class="container header-inner">
        <?php
        $logo_dark = dantas_mod('dantas_logo_on_light', '');
        ?>
        <?php if (has_custom_logo() || $logo_dark) : ?>
            <div class="brand">
                <?php if (has_custom_logo()) : ?>
                    <span class="brand-logo brand-logo-light"><?php the_custom_logo(); ?></span>
                <?php endif; ?>
                <?php if ($logo_dark) : ?>
                    <a class="custom-logo-link brand-logo brand-logo-dark" href="<?php echo esc_url(home_url('/')); ?>">
                        <img class="custom-logo" src="<?php echo esc_url($logo_dark); ?>" alt="<?php echo esc_attr(get_bloginfo('name')); ?>">
                    </a>
                <?php elseif (has_custom_logo()) : ?>
                    <span class="brand-logo brand-logo-dark"><?php the_custom_logo(); ?></span>
                <?php endif; ?>
            </div>
        <?php else : ?>
            <a class="brand" href="<?php echo esc_url(home_url('/')); ?>">
                <span class="brand-text">
                    Dantas <strong>Energia</strong>
                </span>
            </a>
        <?php endif; ?>

        <nav class="site-nav" id="site-nav" aria-label="<?php esc_attr_e('Principal', 'dantasenergia'); ?>">
            <?php
            wp_nav_menu(array(
                'theme_location' => 'primary',
                'container'      => false,
                'menu_class'     => 'nav-list',
                'fallback_cb'    => 'dantas_fallback_menu',
                'depth'          => 1,
            ));
            ?>
            <a class="btn btn-whatsapp header-wa header-wa-mobile" href="<?php echo esc_url(dantas_whatsapp_link()); ?>" target="_blank" rel="noopener noreferrer">
                <svg class="btn-whatsapp-icon" width="17" height="17" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                    <path d="M12.04 2C6.58 2 2.13 6.45 2.13 11.91c0 1.75.46 3.45 1.32 4.95L2.05 22l5.25-1.38c1.45.79 3.08 1.21 4.74 1.21 5.46 0 9.91-4.45 9.91-9.91S17.5 2 12.04 2Zm5.76 14.01c-.24.68-1.41 1.3-1.95 1.38-.5.07-1.13.1-1.83-.12-.42-.13-.96-.31-1.65-.61-2.9-1.25-4.79-4.18-4.94-4.37-.14-.2-1.18-1.57-1.18-3 0-1.42.75-2.12 1.01-2.41.27-.29.58-.36.77-.36.19 0 .39 0 .56.01.18.01.42-.07.66.5.24.58.82 2 .89 2.15.07.14.12.31.02.5-.1.2-.14.31-.29.48-.14.17-.3.38-.43.51-.14.14-.29.3-.13.59.17.29.75 1.23 1.61 2 1.11.99 2.04 1.3 2.33 1.44.29.14.46.12.63-.07.17-.2.73-.85.92-1.14.19-.29.39-.24.66-.14.27.1 1.71.81 2 .95.29.15.49.22.56.34.07.12.07.7-.17 1.38Z"/>
                </svg>
                <span>WhatsApp</span>
            </a>
        </nav>

        <div class="header-actions">
            <a class="btn btn-whatsapp header-wa-desktop" href="<?php echo esc_url(dantas_whatsapp_link()); ?>" target="_blank" rel="noopener noreferrer">
                <svg class="btn-whatsapp-icon" width="17" height="17" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                    <path d="M12.04 2C6.58 2 2.13 6.45 2.13 11.91c0 1.75.46 3.45 1.32 4.95L2.05 22l5.25-1.38c1.45.79 3.08 1.21 4.74 1.21 5.46 0 9.91-4.45 9.91-9.91S17.5 2 12.04 2Zm5.76 14.01c-.24.68-1.41 1.3-1.95 1.38-.5.07-1.13.1-1.83-.12-.42-.13-.96-.31-1.65-.61-2.9-1.25-4.79-4.18-4.94-4.37-.14-.2-1.18-1.57-1.18-3 0-1.42.75-2.12 1.01-2.41.27-.29.58-.36.77-.36.19 0 .39 0 .56.01.18.01.42-.07.66.5.24.58.82 2 .89 2.15.07.14.12.31.02.5-.1.2-.14.31-.29.48-.14.17-.3.38-.43.51-.14.14-.29.3-.13.59.17.29.75 1.23 1.61 2 1.11.99 2.04 1.3 2.33 1.44.29.14.46.12.63-.07.17-.2.73-.85.92-1.14.19-.29.39-.24.66-.14.27.1 1.71.81 2 .95.29.15.49.22.56.34.07.12.07.7-.17 1.38Z"/>
                </svg>
                <span>WhatsApp</span>
            </a>
            <button class="nav-toggle" type="button" aria-expanded="false" aria-controls="site-nav">
                <span class="nav-toggle-bar"></span>
                <span class="sr-only"><?php esc_html_e('Abrir menu', 'dantasenergia'); ?></span>
            </button>
        </div>
    </div>
</header>
<noscript>
    <style>
        .site-header.is-ready .brand,
        .site-header.is-ready .nav-list > li,
        .site-header.is-ready .header-actions,
        [data-reveal].is-ready [data-reveal-item] {
            opacity: 1;
            transform: none;
        }
    </style>
</noscript>
