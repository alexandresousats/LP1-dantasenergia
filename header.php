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
                WhatsApp
            </a>
        </nav>

        <div class="header-actions">
            <a class="btn btn-whatsapp header-wa-desktop" href="<?php echo esc_url(dantas_whatsapp_link()); ?>" target="_blank" rel="noopener noreferrer">
                WhatsApp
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
