<?php
/**
 * Customizer — conteúdo e identidade visual da landing page.
 */

if (!defined('ABSPATH')) {
    exit;
}

function dantas_customize_register($wp_customize)
{
    $wp_customize->add_panel('dantas_landing', array(
        'title'       => __('Landing Dantas Energia', 'dantasenergia'),
        'description' => __('Edite os textos, imagens, números e dados de contato da landing page.', 'dantasenergia'),
        'priority'    => 30,
    ));

    /* Contato */
    $wp_customize->add_section('dantas_contato', array(
        'title' => __('Contato', 'dantasenergia'),
        'panel' => 'dantas_landing',
    ));

    $wp_customize->add_setting('dantas_phone', array(
        'default'           => '(11) 99999-9999',
        'sanitize_callback' => 'sanitize_text_field',
    ));
    $wp_customize->add_control('dantas_phone', array(
        'label'       => __('Telefone (exibição)', 'dantasenergia'),
        'section'     => 'dantas_contato',
        'type'        => 'text',
        'description' => __('Aparece no rodapé e na seção de contato.', 'dantasenergia'),
    ));

    $wp_customize->add_setting('dantas_whatsapp', array(
        'default'           => '11999999999',
        'sanitize_callback' => 'sanitize_text_field',
    ));
    $wp_customize->add_control('dantas_whatsapp', array(
        'label'       => __('WhatsApp (somente números)', 'dantasenergia'),
        'section'     => 'dantas_contato',
        'type'        => 'text',
        'description' => __('DDD + número, com ou sem 55. Ex.: 11999999999', 'dantasenergia'),
    ));

    $wp_customize->add_setting('dantas_email', array(
        'default'           => 'contato@dantasenergia.com.br',
        'sanitize_callback' => 'sanitize_email',
    ));
    $wp_customize->add_control('dantas_email', array(
        'label'   => __('E-mail', 'dantasenergia'),
        'section' => 'dantas_contato',
        'type'    => 'email',
    ));

    /* Rodapé */
    $wp_customize->add_section('dantas_footer', array(
        'title'       => __('Rodapé', 'dantasenergia'),
        'description' => __('Personalize o logo e os textos do rodapé. Telefone e e-mail são editados na seção Contato.', 'dantasenergia'),
        'panel'       => 'dantas_landing',
    ));

    $wp_customize->add_setting('dantas_footer_logo', array(
        'default'           => '',
        'sanitize_callback' => 'esc_url_raw',
    ));
    $wp_customize->add_control(new WP_Customize_Image_Control(
        $wp_customize,
        'dantas_footer_logo',
        array(
            'label'       => __('Logo do rodapé', 'dantasenergia'),
            'description' => __('Prefira a versão clara, em PNG ou SVG com fundo transparente. Se vazio, usa o logo da Identidade do site.', 'dantasenergia'),
            'section'     => 'dantas_footer',
        )
    ));

    $wp_customize->add_setting('dantas_footer_description', array(
        'default'           => 'Energia solar residencial e comercial. Projeto, instalação e acompanhamento para você economizar na conta de luz.',
        'sanitize_callback' => 'sanitize_textarea_field',
    ));
    $wp_customize->add_control('dantas_footer_description', array(
        'label'   => __('Descrição da empresa', 'dantasenergia'),
        'section' => 'dantas_footer',
        'type'    => 'textarea',
    ));

    $footer_text_controls = array(
        'dantas_footer_nav_title' => array(
            'label'   => __('Título da navegação', 'dantasenergia'),
            'default' => __('Navegação', 'dantasenergia'),
        ),
        'dantas_footer_contact_title' => array(
            'label'   => __('Título dos contatos', 'dantasenergia'),
            'default' => __('Fale com a gente', 'dantasenergia'),
        ),
        'dantas_footer_whatsapp_label' => array(
            'label'   => __('Texto do botão do WhatsApp', 'dantasenergia'),
            'default' => __('Conversar no WhatsApp', 'dantasenergia'),
        ),
        'dantas_footer_copyright' => array(
            'label'   => __('Texto após o nome no copyright', 'dantasenergia'),
            'default' => __('Todos os direitos reservados.', 'dantasenergia'),
        ),
    );

    foreach ($footer_text_controls as $setting_id => $control) {
        $wp_customize->add_setting($setting_id, array(
            'default'           => $control['default'],
            'sanitize_callback' => 'sanitize_text_field',
        ));
        $wp_customize->add_control($setting_id, array(
            'label'   => $control['label'],
            'section' => 'dantas_footer',
            'type'    => 'text',
        ));
    }

    /* Hero */
    $wp_customize->add_section('dantas_hero', array(
        'title' => __('Hero', 'dantasenergia'),
        'panel' => 'dantas_landing',
    ));

    $wp_customize->add_setting('dantas_hero_eyebrow', array(
        'default'           => 'Energia limpa · Economia real',
        'sanitize_callback' => 'sanitize_text_field',
    ));
    $wp_customize->add_control('dantas_hero_eyebrow', array(
        'label'   => __('Linha acima do título', 'dantasenergia'),
        'section' => 'dantas_hero',
        'type'    => 'text',
    ));

    $wp_customize->add_setting('dantas_hero_title', array(
        'default'           => 'Energia solar para sua casa ou empresa',
        'sanitize_callback' => 'sanitize_text_field',
    ));
    $wp_customize->add_control('dantas_hero_title', array(
        'label'       => __('Título 1', 'dantasenergia'),
        'description' => __('Texto principal com animação de escrita.', 'dantasenergia'),
        'section'     => 'dantas_hero',
        'type'        => 'text',
    ));

    $wp_customize->add_setting('dantas_hero_title_2', array(
        'default'           => 'Economia de até 95% na conta de luz',
        'sanitize_callback' => 'sanitize_text_field',
    ));
    $wp_customize->add_control('dantas_hero_title_2', array(
        'label'       => __('Título 2', 'dantasenergia'),
        'description' => __('Se preenchido, a animação alterna entre os dois títulos. Deixe vazio para usar só o título 1.', 'dantasenergia'),
        'section'     => 'dantas_hero',
        'type'        => 'text',
    ));

    $wp_customize->add_setting('dantas_hero_subtitle', array(
        'default'           => 'Reduza até 95% da conta de luz com um sistema sob medida, instalação certificada e suporte de quem entende do assunto.',
        'sanitize_callback' => 'sanitize_textarea_field',
    ));
    $wp_customize->add_control('dantas_hero_subtitle', array(
        'label'   => __('Subtítulo', 'dantasenergia'),
        'section' => 'dantas_hero',
        'type'    => 'textarea',
    ));

    $wp_customize->add_setting('dantas_hero_cta', array(
        'default'           => 'Solicitar orçamento grátis',
        'sanitize_callback' => 'sanitize_text_field',
    ));
    $wp_customize->add_control('dantas_hero_cta', array(
        'label'   => __('Texto do botão principal', 'dantasenergia'),
        'section' => 'dantas_hero',
        'type'    => 'text',
    ));

    $wp_customize->add_setting('dantas_hero_bg', array(
        'default'           => '',
        'sanitize_callback' => 'esc_url_raw',
    ));
    $wp_customize->add_control(new WP_Customize_Image_Control(
        $wp_customize,
        'dantas_hero_bg',
        array(
            'label'       => __('Imagem de fundo', 'dantasenergia'),
            'description' => __('Se vazio, o tema usa a foto padrão. No celular a foto aparece no lugar do vídeo. Prefira uma imagem larga (16:9).', 'dantasenergia'),
            'section'     => 'dantas_hero',
        )
    ));

    $wp_customize->add_setting('dantas_hero_video_url', array(
        'default'           => '',
        'sanitize_callback' => 'esc_url_raw',
    ));
    $wp_customize->add_control('dantas_hero_video_url', array(
        'label'       => __('Link do vídeo de fundo', 'dantasenergia'),
        'description' => __('Cole o link do YouTube, Vimeo ou um arquivo MP4. Se preenchido, vale mais que o upload.', 'dantasenergia'),
        'section'     => 'dantas_hero',
        'type'        => 'url',
    ));

    $wp_customize->add_setting('dantas_hero_video', array(
        'default'           => 0,
        'sanitize_callback' => 'absint',
    ));
    $wp_customize->add_control(new WP_Customize_Media_Control(
        $wp_customize,
        'dantas_hero_video',
        array(
            'label'       => __('Vídeo de fundo (MP4)', 'dantasenergia'),
            'description' => __('Reproduz em loop, mudo, atrás do texto. Prefira um arquivo curto e leve. Sem vídeo, o hero usa só a imagem.', 'dantasenergia'),
            'section'     => 'dantas_hero',
            'mime_type'   => 'video',
        )
    ));

    $wp_customize->add_section('dantas_stats', array(
        'title'       => __('Números', 'dantasenergia'),
        'description' => __('Os quatro cards abaixo do hero. Número, unidade e legenda de cada um.', 'dantasenergia'),
        'panel'       => 'dantas_landing',
    ));

    $stat_defaults = dantas_stats_defaults();

    foreach ($stat_defaults as $i => $stat) {
        $wp_customize->add_setting('dantas_stat_' . $i . '_value', array(
            'default'           => $stat['value'],
            'sanitize_callback' => 'sanitize_text_field',
        ));
        $wp_customize->add_control('dantas_stat_' . $i . '_value', array(
            'label'       => sprintf(/* translators: %d: stat number */ __('Número %d — valor', 'dantasenergia'), $i),
            'description' => __('Só o número, para a animação. Ex.: 9', 'dantasenergia'),
            'section'     => 'dantas_stats',
            'type'        => 'text',
        ));

        $wp_customize->add_setting('dantas_stat_' . $i . '_suffix', array(
            'default'           => $stat['suffix'],
            'sanitize_callback' => 'sanitize_text_field',
        ));
        $wp_customize->add_control('dantas_stat_' . $i . '_suffix', array(
            'label'       => sprintf(/* translators: %d: stat number */ __('Número %d — unidade', 'dantasenergia'), $i),
            'description' => __('Texto ao lado do número. Ex.: Anos. Deixe vazio se não houver.', 'dantasenergia'),
            'section'     => 'dantas_stats',
            'type'        => 'text',
        ));

        $wp_customize->add_setting('dantas_stat_' . $i . '_label', array(
            'default'           => $stat['label'],
            'sanitize_callback' => 'sanitize_text_field',
        ));
        $wp_customize->add_control('dantas_stat_' . $i . '_label', array(
            'label'   => sprintf(/* translators: %d: stat number */ __('Número %d — legenda', 'dantasenergia'), $i),
            'section' => 'dantas_stats',
            'type'    => 'text',
        ));
    }

    $wp_customize->add_setting('dantas_logo_on_light', array(
        'default'           => '',
        'sanitize_callback' => 'esc_url_raw',
    ));
    $wp_customize->add_control(new WP_Customize_Image_Control(
        $wp_customize,
        'dantas_logo_on_light',
        array(
            'label'       => __('Logo no header branco', 'dantasenergia'),
            'description' => __('Versão escura (marinho). Aparece ao rolar a home e nas páginas internas. O logo de Identidade do site vale para o header transparente.', 'dantasenergia'),
            'section'     => 'title_tagline',
            'priority'    => 9,
        )
    ));

    $wp_customize->add_section('dantas_video', array(
        'title' => __('Vídeo', 'dantasenergia'),
        'panel' => 'dantas_landing',
    ));

    $wp_customize->add_setting('dantas_video_url', array(
        'default'           => '',
        'sanitize_callback' => 'esc_url_raw',
    ));
    $wp_customize->add_control('dantas_video_url', array(
        'label'       => __('Link do vídeo', 'dantasenergia'),
        'description' => __('Cole o link do YouTube, Vimeo ou um arquivo MP4. Se preenchido, vale mais que o upload.', 'dantasenergia'),
        'section'     => 'dantas_video',
        'type'        => 'url',
        'priority'    => 9,
    ));

    $wp_customize->add_setting('dantas_video', array(
        'default'           => 0,
        'sanitize_callback' => 'absint',
    ));
    $wp_customize->add_control(new WP_Customize_Media_Control(
        $wp_customize,
        'dantas_video',
        array(
            'label'     => __('Arquivo de vídeo (MP4)', 'dantasenergia'),
            'section'   => 'dantas_video',
            'mime_type' => 'video',
        )
    ));

    $wp_customize->add_setting('dantas_video_title', array(
        'default'           => 'Veja a energia solar em operação',
        'sanitize_callback' => 'sanitize_text_field',
    ));
    $wp_customize->add_control('dantas_video_title', array(
        'label'   => __('Título da seção', 'dantasenergia'),
        'section' => 'dantas_video',
        'type'    => 'text',
    ));

    $wp_customize->add_setting('dantas_video_cta', array(
        'default'           => 'Solicitar orçamento grátis',
        'sanitize_callback' => 'sanitize_text_field',
    ));
    $wp_customize->add_control('dantas_video_cta', array(
        'label'       => __('Texto do botão (aparece após 5s)', 'dantasenergia'),
        'section'     => 'dantas_video',
        'type'        => 'text',
    ));

    $wp_customize->add_section('dantas_about', array(
        'title' => __('Quem somos', 'dantasenergia'),
        'panel' => 'dantas_landing',
    ));

    $wp_customize->add_setting('dantas_about_image', array(
        'default'           => '',
        'sanitize_callback' => 'esc_url_raw',
    ));
    $wp_customize->add_control(new WP_Customize_Image_Control(
        $wp_customize,
        'dantas_about_image',
        array(
            'label'       => __('Imagem de apoio', 'dantasenergia'),
            'description' => __('Se vazio, a área usa um fundo sólido. Prefira uma imagem 4:3.', 'dantasenergia'),
            'section'     => 'dantas_about',
        )
    ));

    $group_defaults = array(
        1 => 'Dantas Energia',
        2 => 'Grupo Dantas',
        3 => 'Dantas Engenharia',
    );

    for ($i = 1; $i <= 3; $i++) {
        $wp_customize->add_setting('dantas_group_logo_' . $i, array(
            'default'           => '',
            'sanitize_callback' => 'esc_url_raw',
        ));
        $wp_customize->add_control(new WP_Customize_Image_Control(
            $wp_customize,
            'dantas_group_logo_' . $i,
            array(
                'label'       => sprintf(/* translators: %d: logo number */ __('Logo do grupo %d', 'dantasenergia'), $i),
                'description' => __('Se vazio, o logo não aparece.', 'dantasenergia'),
                'section'     => 'dantas_about',
            )
        ));

        $wp_customize->add_setting('dantas_group_logo_' . $i . '_name', array(
            'default'           => $group_defaults[$i],
            'sanitize_callback' => 'sanitize_text_field',
        ));
        $wp_customize->add_control('dantas_group_logo_' . $i . '_name', array(
            'label'   => sprintf(/* translators: %d: logo number */ __('Nome do logo %d', 'dantasenergia'), $i),
            'section' => 'dantas_about',
            'type'    => 'text',
        ));
    }

    $wp_customize->add_section('dantas_services', array(
        'title'       => __('Serviços', 'dantasenergia'),
        'description' => __('Título da seção e os seis cards. O texto extra de cada card aparece no hover (web) ou no toque (celular).', 'dantasenergia'),
        'panel'       => 'dantas_landing',
    ));

    $service_defaults = dantas_services_defaults();

    $wp_customize->add_setting('dantas_services_eyebrow', array(
        'default'           => $service_defaults['eyebrow'],
        'sanitize_callback' => 'sanitize_text_field',
    ));
    $wp_customize->add_control('dantas_services_eyebrow', array(
        'label'   => __('Selo acima do título', 'dantasenergia'),
        'section' => 'dantas_services',
        'type'    => 'text',
    ));

    $wp_customize->add_setting('dantas_services_title', array(
        'default'           => $service_defaults['title'],
        'sanitize_callback' => 'sanitize_text_field',
    ));
    $wp_customize->add_control('dantas_services_title', array(
        'label'   => __('Título da seção', 'dantasenergia'),
        'section' => 'dantas_services',
        'type'    => 'text',
    ));

    $wp_customize->add_setting('dantas_services_lead', array(
        'default'           => $service_defaults['lead'],
        'sanitize_callback' => 'sanitize_textarea_field',
    ));
    $wp_customize->add_control('dantas_services_lead', array(
        'label'   => __('Texto de apoio', 'dantasenergia'),
        'section' => 'dantas_services',
        'type'    => 'textarea',
    ));

    for ($i = 1; $i <= 6; $i++) {
        $wp_customize->add_setting('dantas_service_' . $i . '_title', array(
            'default'           => $service_defaults['cards'][$i]['title'],
            'sanitize_callback' => 'sanitize_text_field',
        ));
        $wp_customize->add_control('dantas_service_' . $i . '_title', array(
            'label'   => sprintf(/* translators: %d: card number */ __('Card %d — título', 'dantasenergia'), $i),
            'section' => 'dantas_services',
            'type'    => 'text',
        ));

        $wp_customize->add_setting('dantas_service_' . $i . '_copy', array(
            'default'           => $service_defaults['cards'][$i]['copy'],
            'sanitize_callback' => 'sanitize_textarea_field',
        ));
        $wp_customize->add_control('dantas_service_' . $i . '_copy', array(
            'label'       => sprintf(/* translators: %d: card number */ __('Card %d — texto', 'dantasenergia'), $i),
            'description' => __('Aparece quando o card abre.', 'dantasenergia'),
            'section'     => 'dantas_services',
            'type'        => 'textarea',
        ));

        $wp_customize->add_setting('dantas_service_' . $i . '_icon', array(
            'default'           => '',
            'sanitize_callback' => 'esc_url_raw',
        ));
        $wp_customize->add_control(new WP_Customize_Image_Control(
            $wp_customize,
            'dantas_service_' . $i . '_icon',
            array(
                'label'       => sprintf(/* translators: %d: card number */ __('Card %d — ícone', 'dantasenergia'), $i),
                'description' => __('Se vazio, o tema usa o ícone padrão. Prefira PNG ou SVG simples, fundo transparente.', 'dantasenergia'),
                'section'     => 'dantas_services',
            )
        ));
    }

    $wp_customize->add_section('dantas_process', array(
        'title'       => __('Como funciona', 'dantasenergia'),
        'description' => __('Título da seção e as cinco etapas. Nas tags, use uma por linha.', 'dantasenergia'),
        'panel'       => 'dantas_landing',
    ));

    $process_defaults = dantas_process_defaults();

    $wp_customize->add_setting('dantas_process_eyebrow', array(
        'default'           => $process_defaults['eyebrow'],
        'sanitize_callback' => 'sanitize_text_field',
    ));
    $wp_customize->add_control('dantas_process_eyebrow', array(
        'label'   => __('Selo acima do título', 'dantasenergia'),
        'section' => 'dantas_process',
        'type'    => 'text',
    ));

    $wp_customize->add_setting('dantas_process_title', array(
        'default'           => $process_defaults['title'],
        'sanitize_callback' => 'sanitize_text_field',
    ));
    $wp_customize->add_control('dantas_process_title', array(
        'label'   => __('Título da seção', 'dantasenergia'),
        'section' => 'dantas_process',
        'type'    => 'text',
    ));

    $wp_customize->add_setting('dantas_process_lead', array(
        'default'           => $process_defaults['lead'],
        'sanitize_callback' => 'sanitize_textarea_field',
    ));
    $wp_customize->add_control('dantas_process_lead', array(
        'label'   => __('Texto de apoio', 'dantasenergia'),
        'section' => 'dantas_process',
        'type'    => 'textarea',
    ));

    $wp_customize->add_setting('dantas_process_hint', array(
        'default'           => $process_defaults['hint'],
        'sanitize_callback' => 'sanitize_text_field',
    ));
    $wp_customize->add_control('dantas_process_hint', array(
        'label'   => __('Texto abaixo das etapas', 'dantasenergia'),
        'section' => 'dantas_process',
        'type'    => 'text',
    ));

    for ($i = 1; $i <= 5; $i++) {
        $wp_customize->add_setting('dantas_process_step_' . $i . '_title', array(
            'default'           => $process_defaults['steps'][$i]['title'],
            'sanitize_callback' => 'sanitize_text_field',
        ));
        $wp_customize->add_control('dantas_process_step_' . $i . '_title', array(
            'label'   => sprintf(/* translators: %d: step number */ __('Etapa %d — título', 'dantasenergia'), $i),
            'section' => 'dantas_process',
            'type'    => 'text',
        ));

        $wp_customize->add_setting('dantas_process_step_' . $i . '_short', array(
            'default'           => $process_defaults['steps'][$i]['short'],
            'sanitize_callback' => 'sanitize_text_field',
        ));
        $wp_customize->add_control('dantas_process_step_' . $i . '_short', array(
            'label'       => sprintf(/* translators: %d: step number */ __('Etapa %d — nome curto', 'dantasenergia'), $i),
            'description' => __('Aparece na linha do tempo no computador.', 'dantasenergia'),
            'section'     => 'dantas_process',
            'type'        => 'text',
        ));

        $wp_customize->add_setting('dantas_process_step_' . $i . '_text', array(
            'default'           => $process_defaults['steps'][$i]['text'],
            'sanitize_callback' => 'sanitize_textarea_field',
        ));
        $wp_customize->add_control('dantas_process_step_' . $i . '_text', array(
            'label'   => sprintf(/* translators: %d: step number */ __('Etapa %d — texto', 'dantasenergia'), $i),
            'section' => 'dantas_process',
            'type'    => 'textarea',
        ));

        $wp_customize->add_setting('dantas_process_step_' . $i . '_points', array(
            'default'           => implode("\n", $process_defaults['steps'][$i]['points']),
            'sanitize_callback' => 'sanitize_textarea_field',
        ));
        $wp_customize->add_control('dantas_process_step_' . $i . '_points', array(
            'label'       => sprintf(/* translators: %d: step number */ __('Etapa %d — tags', 'dantasenergia'), $i),
            'description' => __('Uma tag por linha.', 'dantasenergia'),
            'section'     => 'dantas_process',
            'type'        => 'textarea',
        ));

        $wp_customize->add_setting('dantas_process_step_' . $i . '_icon', array(
            'default'           => '',
            'sanitize_callback' => 'esc_url_raw',
        ));
        $wp_customize->add_control(new WP_Customize_Image_Control(
            $wp_customize,
            'dantas_process_step_' . $i . '_icon',
            array(
                'label'       => sprintf(/* translators: %d: step number */ __('Etapa %d — ícone', 'dantasenergia'), $i),
                'description' => __('Se vazio, o tema usa o ícone padrão. Prefira PNG ou SVG simples, fundo transparente.', 'dantasenergia'),
                'section'     => 'dantas_process',
            )
        ));
    }

    $wp_customize->add_section('dantas_warranty', array(
        'title'       => __('Garantia e pós-venda', 'dantasenergia'),
        'description' => __('Textos da seção e do card. Nos itens do pós-venda, use um por linha.', 'dantasenergia'),
        'panel'       => 'dantas_landing',
    ));

    $warranty_defaults = dantas_warranty_defaults();

    $wp_customize->add_setting('dantas_warranty_eyebrow', array(
        'default'           => $warranty_defaults['eyebrow'],
        'sanitize_callback' => 'sanitize_text_field',
    ));
    $wp_customize->add_control('dantas_warranty_eyebrow', array(
        'label'   => __('Selo acima do título', 'dantasenergia'),
        'section' => 'dantas_warranty',
        'type'    => 'text',
    ));

    $wp_customize->add_setting('dantas_warranty_title', array(
        'default'           => $warranty_defaults['title'],
        'sanitize_callback' => 'sanitize_text_field',
    ));
    $wp_customize->add_control('dantas_warranty_title', array(
        'label'   => __('Título da seção', 'dantasenergia'),
        'section' => 'dantas_warranty',
        'type'    => 'text',
    ));

    $wp_customize->add_setting('dantas_warranty_text_1', array(
        'default'           => $warranty_defaults['text_1'],
        'sanitize_callback' => 'sanitize_textarea_field',
    ));
    $wp_customize->add_control('dantas_warranty_text_1', array(
        'label'   => __('Parágrafo 1', 'dantasenergia'),
        'section' => 'dantas_warranty',
        'type'    => 'textarea',
    ));

    $wp_customize->add_setting('dantas_warranty_text_2', array(
        'default'           => $warranty_defaults['text_2'],
        'sanitize_callback' => 'sanitize_textarea_field',
    ));
    $wp_customize->add_control('dantas_warranty_text_2', array(
        'label'   => __('Parágrafo 2', 'dantasenergia'),
        'section' => 'dantas_warranty',
        'type'    => 'textarea',
    ));

    $wp_customize->add_setting('dantas_warranty_kicker', array(
        'default'           => $warranty_defaults['kicker'],
        'sanitize_callback' => 'sanitize_text_field',
    ));
    $wp_customize->add_control('dantas_warranty_kicker', array(
        'label'   => __('Card — selo da garantia', 'dantasenergia'),
        'section' => 'dantas_warranty',
        'type'    => 'text',
    ));

    $wp_customize->add_setting('dantas_warranty_months', array(
        'default'           => $warranty_defaults['months'],
        'sanitize_callback' => 'sanitize_text_field',
    ));
    $wp_customize->add_control('dantas_warranty_months', array(
        'label'       => __('Card — número', 'dantasenergia'),
        'description' => __('Ex.: 12', 'dantasenergia'),
        'section'     => 'dantas_warranty',
        'type'        => 'text',
    ));

    $wp_customize->add_setting('dantas_warranty_unit', array(
        'default'           => $warranty_defaults['unit'],
        'sanitize_callback' => 'sanitize_text_field',
    ));
    $wp_customize->add_control('dantas_warranty_unit', array(
        'label'   => __('Card — unidade', 'dantasenergia'),
        'section' => 'dantas_warranty',
        'type'    => 'text',
    ));

    $wp_customize->add_setting('dantas_warranty_card_title', array(
        'default'           => $warranty_defaults['card_title'],
        'sanitize_callback' => 'sanitize_text_field',
    ));
    $wp_customize->add_control('dantas_warranty_card_title', array(
        'label'   => __('Card — título da garantia', 'dantasenergia'),
        'section' => 'dantas_warranty',
        'type'    => 'text',
    ));

    $wp_customize->add_setting('dantas_warranty_card_text', array(
        'default'           => $warranty_defaults['card_text'],
        'sanitize_callback' => 'sanitize_textarea_field',
    ));
    $wp_customize->add_control('dantas_warranty_card_text', array(
        'label'   => __('Card — texto da garantia', 'dantasenergia'),
        'section' => 'dantas_warranty',
        'type'    => 'textarea',
    ));

    $wp_customize->add_setting('dantas_warranty_after_kicker', array(
        'default'           => $warranty_defaults['after_kicker'],
        'sanitize_callback' => 'sanitize_text_field',
    ));
    $wp_customize->add_control('dantas_warranty_after_kicker', array(
        'label'   => __('Card — selo do pós-venda', 'dantasenergia'),
        'section' => 'dantas_warranty',
        'type'    => 'text',
    ));

    $wp_customize->add_setting('dantas_warranty_after_title', array(
        'default'           => $warranty_defaults['after_title'],
        'sanitize_callback' => 'sanitize_text_field',
    ));
    $wp_customize->add_control('dantas_warranty_after_title', array(
        'label'   => __('Card — título do pós-venda', 'dantasenergia'),
        'section' => 'dantas_warranty',
        'type'    => 'text',
    ));

    $wp_customize->add_setting('dantas_warranty_points', array(
        'default'           => implode("\n", $warranty_defaults['points']),
        'sanitize_callback' => 'sanitize_textarea_field',
    ));
    $wp_customize->add_control('dantas_warranty_points', array(
        'label'       => __('Card — itens do pós-venda', 'dantasenergia'),
        'description' => __('Um item por linha.', 'dantasenergia'),
        'section'     => 'dantas_warranty',
        'type'        => 'textarea',
    ));

    $wp_customize->add_section('dantas_finance', array(
        'title'       => __('Financiamento', 'dantasenergia'),
        'description' => __('Textos da seção e logos dos bancos parceiros.', 'dantasenergia'),
        'panel'       => 'dantas_landing',
    ));

    $finance_defaults = dantas_finance_defaults();

    $wp_customize->add_setting('dantas_finance_eyebrow', array(
        'default'           => $finance_defaults['eyebrow'],
        'sanitize_callback' => 'sanitize_text_field',
    ));
    $wp_customize->add_control('dantas_finance_eyebrow', array(
        'label'   => __('Selo acima do título', 'dantasenergia'),
        'section' => 'dantas_finance',
        'type'    => 'text',
    ));

    $wp_customize->add_setting('dantas_finance_title', array(
        'default'           => $finance_defaults['title'],
        'sanitize_callback' => 'sanitize_text_field',
    ));
    $wp_customize->add_control('dantas_finance_title', array(
        'label'   => __('Título da seção', 'dantasenergia'),
        'section' => 'dantas_finance',
        'type'    => 'text',
    ));

    $wp_customize->add_setting('dantas_finance_lead', array(
        'default'           => $finance_defaults['lead'],
        'sanitize_callback' => 'sanitize_textarea_field',
    ));
    $wp_customize->add_control('dantas_finance_lead', array(
        'label'   => __('Texto de apoio', 'dantasenergia'),
        'section' => 'dantas_finance',
        'type'    => 'textarea',
    ));

    $wp_customize->add_setting('dantas_finance_cta', array(
        'default'           => $finance_defaults['cta'],
        'sanitize_callback' => 'sanitize_text_field',
    ));
    $wp_customize->add_control('dantas_finance_cta', array(
        'label'   => __('Texto do botão', 'dantasenergia'),
        'section' => 'dantas_finance',
        'type'    => 'text',
    ));

    $bank_defaults = array(
        1  => 'Banco do Brasil',
        2  => 'Santander',
        3  => 'Bradesco',
        4  => 'Itaú',
        5  => 'Caixa',
        6  => 'BV',
        7  => 'Sicredi',
        8  => 'Sicoob',
        9  => 'Solfácil',
    );

    for ($i = 1; $i <= 9; $i++) {
        $wp_customize->add_setting('dantas_bank_logo_' . $i, array(
            'default'           => '',
            'sanitize_callback' => 'esc_url_raw',
        ));
        $wp_customize->add_control(new WP_Customize_Image_Control(
            $wp_customize,
            'dantas_bank_logo_' . $i,
            array(
                'label'       => sprintf(/* translators: %d: logo number */ __('Logo do banco %d', 'dantasenergia'), $i),
                'description' => __('Se vazio, o logo não aparece.', 'dantasenergia'),
                'section'     => 'dantas_finance',
            )
        ));

        $wp_customize->add_setting('dantas_bank_logo_' . $i . '_name', array(
            'default'           => $bank_defaults[$i],
            'sanitize_callback' => 'sanitize_text_field',
        ));
        $wp_customize->add_control('dantas_bank_logo_' . $i . '_name', array(
            'label'   => sprintf(/* translators: %d: logo number */ __('Nome do banco %d', 'dantasenergia'), $i),
            'section' => 'dantas_finance',
            'type'    => 'text',
        ));
    }

    $wp_customize->add_section('dantas_cases', array(
        'title'       => __('Cases', 'dantasenergia'),
        'description' => __('Até 8 projetos no carrossel. Os cases 4 a 8 só aparecem com foto enviada. Cada case pode ter até 4 fotos extras e 2 vídeos, que aparecem na janela do projeto.', 'dantasenergia'),
        'panel'       => 'dantas_landing',
    ));

    $case_defaults = array(
        1 => array(
            'company'    => 'Família Alves',
            'service'    => 'Residências',
            'tag'        => 'Painel solar',
            'location'   => 'Belém - PA',
            'generation' => '1.150 kWh/mês',
            'savings'    => '92% na conta',
            'detail'      => __('Projeto dimensionado para o perfil de consumo do cliente, reunindo estudo técnico, instalação segura e monitoramento contínuo para transformar geração de energia em economia todos os meses.', 'dantasenergia'),
        ),
        2 => array(
            'company'    => 'Distribuidora Campinas',
            'service'    => 'Empresas (Comércio e B2B)',
            'tag'        => 'Painel solar',
            'location'   => 'Castanhal - PA',
            'generation' => '5.800 kWh/mês',
            'savings'    => 'R$ 4.200/mês',
            'detail'      => __('Projeto dimensionado para o perfil de consumo do cliente, reunindo estudo técnico, instalação segura e monitoramento contínuo para transformar geração de energia em economia todos os meses.', 'dantasenergia'),
        ),
        3 => array(
            'company'    => 'Fazenda Santa Luzia',
            'service'    => 'Agro (Zonas Rurais)',
            'tag'        => 'Painel solar',
            'location'   => 'Paragominas - PA',
            'generation' => '9.200 kWh/mês',
            'savings'    => '88% na conta',
            'detail'      => __('Projeto dimensionado para o perfil de consumo do cliente, reunindo estudo técnico, instalação segura e monitoramento contínuo para transformar geração de energia em economia todos os meses.', 'dantasenergia'),
        ),
    );

    for ($i = 1; $i <= DANTAS_CASES_MAX; $i++) {
        $base = isset($case_defaults[$i]) ? $case_defaults[$i] : array(
            'company'    => '',
            'service'    => 'Residências',
            'tag'        => 'Painel solar',
            'location'   => '',
            'generation' => '',
            'savings'    => '',
            'detail'      => '',
        );

        $wp_customize->add_setting('dantas_case_' . $i . '_image', array(
            'default'           => '',
            'sanitize_callback' => 'esc_url_raw',
        ));
        $wp_customize->add_control(new WP_Customize_Image_Control(
            $wp_customize,
            'dantas_case_' . $i . '_image',
            array(
                'label'       => sprintf(/* translators: %d: case number */ __('Foto principal do case %d', 'dantasenergia'), $i),
                'description' => $i <= 3
                    ? __('Capa do card. Se vazio, o tema usa a ilustração padrão. Prefira uma foto horizontal.', 'dantasenergia')
                    : __('Obrigatória para este case aparecer. Esta é a capa do card.', 'dantasenergia'),
                'section'     => 'dantas_cases',
            )
        ));

        for ($photo = 2; $photo <= DANTAS_CASE_EXTRA_PHOTOS + 1; $photo++) {
            $wp_customize->add_setting('dantas_case_' . $i . '_image_' . $photo, array(
                'default'           => '',
                'sanitize_callback' => 'esc_url_raw',
            ));
            $wp_customize->add_control(new WP_Customize_Image_Control(
                $wp_customize,
                'dantas_case_' . $i . '_image_' . $photo,
                array(
                    'label'       => sprintf(
                        /* translators: 1: photo number, 2: case number */
                        __('Foto %1$d do case %2$d', 'dantasenergia'),
                        $photo,
                        $i
                    ),
                    'description' => __('Opcional. Aparece na janela do projeto, junto com a foto principal.', 'dantasenergia'),
                    'section'     => 'dantas_cases',
                )
            ));
        }

        for ($video = 1; $video <= DANTAS_CASE_VIDEOS; $video++) {
            $wp_customize->add_setting('dantas_case_' . $i . '_video_' . $video, array(
                'default'           => 0,
                'sanitize_callback' => 'absint',
            ));
            $wp_customize->add_control(new WP_Customize_Media_Control(
                $wp_customize,
                'dantas_case_' . $i . '_video_' . $video,
                array(
                    'label'       => sprintf(
                        /* translators: 1: video number, 2: case number */
                        __('Vídeo %1$d do case %2$d', 'dantasenergia'),
                        $video,
                        $i
                    ),
                    'description' => __('Opcional. Escolha um MP4 na biblioteca de mídia. O vídeo entra na janela do projeto, depois das fotos.', 'dantasenergia'),
                    'section'     => 'dantas_cases',
                    'mime_type'   => 'video',
                )
            ));
        }

        $wp_customize->add_setting('dantas_case_' . $i . '_company', array(
            'default'           => $base['company'],
            'sanitize_callback' => 'sanitize_text_field',
        ));
        $wp_customize->add_control('dantas_case_' . $i . '_company', array(
            'label'   => sprintf(/* translators: %d: case number */ __('Empresa do case %d', 'dantasenergia'), $i),
            'section' => 'dantas_cases',
            'type'    => 'text',
        ));

        $wp_customize->add_setting('dantas_case_' . $i . '_service', array(
            'default'           => $base['service'],
            'sanitize_callback' => 'sanitize_text_field',
        ));
        $wp_customize->add_control('dantas_case_' . $i . '_service', array(
            'label'       => sprintf(/* translators: %d: case number */ __('Categoria do case %d', 'dantasenergia'), $i),
            'description' => __('Primeira etiqueta sobre a foto, ex.: Residências.', 'dantasenergia'),
            'section'     => 'dantas_cases',
            'type'        => 'text',
        ));

        $wp_customize->add_setting('dantas_case_' . $i . '_tag', array(
            'default'           => $base['tag'],
            'sanitize_callback' => 'sanitize_text_field',
        ));
        $wp_customize->add_control('dantas_case_' . $i . '_tag', array(
            'label'       => sprintf(/* translators: %d: case number */ __('Tag do case %d', 'dantasenergia'), $i),
            'description' => __('Segunda etiqueta sobre a foto. Deixe vazio para ocultar.', 'dantasenergia'),
            'section'     => 'dantas_cases',
            'type'        => 'text',
        ));

        $wp_customize->add_setting('dantas_case_' . $i . '_location', array(
            'default'           => $base['location'],
            'sanitize_callback' => 'sanitize_text_field',
        ));
        $wp_customize->add_control('dantas_case_' . $i . '_location', array(
            'label'       => sprintf(/* translators: %d: case number */ __('Local do case %d', 'dantasenergia'), $i),
            'description' => __('Ex.: Castanhal - PA. Deixe vazio para ocultar.', 'dantasenergia'),
            'section'     => 'dantas_cases',
            'type'        => 'text',
        ));

        $wp_customize->add_setting('dantas_case_' . $i . '_generation', array(
            'default'           => $base['generation'],
            'sanitize_callback' => 'sanitize_text_field',
        ));
        $wp_customize->add_control('dantas_case_' . $i . '_generation', array(
            'label'   => sprintf(/* translators: %d: case number */ __('Geração do case %d', 'dantasenergia'), $i),
            'section' => 'dantas_cases',
            'type'    => 'text',
        ));

        $wp_customize->add_setting('dantas_case_' . $i . '_savings', array(
            'default'           => $base['savings'],
            'sanitize_callback' => 'sanitize_text_field',
        ));
        $wp_customize->add_control('dantas_case_' . $i . '_savings', array(
            'label'   => sprintf(/* translators: %d: case number */ __('Economia do case %d', 'dantasenergia'), $i),
            'section' => 'dantas_cases',
            'type'    => 'text',
        ));

        $wp_customize->add_setting('dantas_case_' . $i . '_detail', array(
            'default'           => $base['detail'],
            'sanitize_callback' => 'sanitize_textarea_field',
        ));
        $wp_customize->add_control('dantas_case_' . $i . '_detail', array(
            'label'       => sprintf(/* translators: %d: case number */ __('Detalhes do case %d', 'dantasenergia'), $i),
            'description' => __('Este texto aparece na janela com o projeto completo.', 'dantasenergia'),
            'section'     => 'dantas_cases',
            'type'        => 'textarea',
        ));
    }

    $wp_customize->add_section('dantas_monitor', array(
        'title'       => __('Monitoramento', 'dantasenergia'),
        'description' => __('Textos, botão, itens do painel e as duas imagens PNG do slide.', 'dantasenergia'),
        'panel'       => 'dantas_landing',
    ));

    $monitor_defaults = dantas_monitor_defaults();

    $wp_customize->add_setting('dantas_monitor_eyebrow', array(
        'default'           => $monitor_defaults['eyebrow'],
        'sanitize_callback' => 'sanitize_text_field',
    ));
    $wp_customize->add_control('dantas_monitor_eyebrow', array(
        'label'   => __('Linha acima do título', 'dantasenergia'),
        'section' => 'dantas_monitor',
        'type'    => 'text',
    ));

    $wp_customize->add_setting('dantas_monitor_live', array(
        'default'           => $monitor_defaults['live'],
        'sanitize_callback' => 'sanitize_text_field',
    ));
    $wp_customize->add_control('dantas_monitor_live', array(
        'label'       => __('Selo ao vivo', 'dantasenergia'),
        'description' => __('Deixe vazio para ocultar o selo.', 'dantasenergia'),
        'section'     => 'dantas_monitor',
        'type'        => 'text',
    ));

    $wp_customize->add_setting('dantas_monitor_title', array(
        'default'           => $monitor_defaults['title'],
        'sanitize_callback' => 'sanitize_text_field',
    ));
    $wp_customize->add_control('dantas_monitor_title', array(
        'label'   => __('Título', 'dantasenergia'),
        'section' => 'dantas_monitor',
        'type'    => 'text',
    ));

    $wp_customize->add_setting('dantas_monitor_text', array(
        'default'           => $monitor_defaults['text'],
        'sanitize_callback' => 'sanitize_textarea_field',
    ));
    $wp_customize->add_control('dantas_monitor_text', array(
        'label'   => __('Texto de apoio', 'dantasenergia'),
        'section' => 'dantas_monitor',
        'type'    => 'textarea',
    ));

    $wp_customize->add_setting('dantas_monitor_cta', array(
        'default'           => $monitor_defaults['cta'],
        'sanitize_callback' => 'sanitize_text_field',
    ));
    $wp_customize->add_control('dantas_monitor_cta', array(
        'label'   => __('Texto do botão', 'dantasenergia'),
        'section' => 'dantas_monitor',
        'type'    => 'text',
    ));

    $wp_customize->add_setting('dantas_monitor_list_label', array(
        'default'           => $monitor_defaults['list_label'],
        'sanitize_callback' => 'sanitize_text_field',
    ));
    $wp_customize->add_control('dantas_monitor_list_label', array(
        'label'   => __('Título da lista do painel', 'dantasenergia'),
        'section' => 'dantas_monitor',
        'type'    => 'text',
    ));

    for ($i = 1; $i <= 6; $i++) {
        $wp_customize->add_setting('dantas_monitor_item_' . $i, array(
            'default'           => $monitor_defaults['items'][$i],
            'sanitize_callback' => 'sanitize_text_field',
        ));
        $wp_customize->add_control('dantas_monitor_item_' . $i, array(
            'label'   => sprintf(/* translators: %d: item number */ __('Item do painel %d', 'dantasenergia'), $i),
            'section' => 'dantas_monitor',
            'type'    => 'text',
        ));
    }

    $wp_customize->add_setting('dantas_monitor_image', array(
        'default'           => '',
        'sanitize_callback' => 'esc_url_raw',
    ));
    $wp_customize->add_control(new WP_Customize_Image_Control(
        $wp_customize,
        'dantas_monitor_image',
        array(
            'label'       => __('Imagem 1 — computador', 'dantasenergia'),
            'description' => __('PNG com fundo transparente. Primeiro slide do painel.', 'dantasenergia'),
            'section'     => 'dantas_monitor',
        )
    ));

    $wp_customize->add_setting('dantas_monitor_label_1', array(
        'default'           => $monitor_defaults['slide_labels'][1],
        'sanitize_callback' => 'sanitize_text_field',
    ));
    $wp_customize->add_control('dantas_monitor_label_1', array(
        'label'   => __('Nome do slide 1', 'dantasenergia'),
        'section' => 'dantas_monitor',
        'type'    => 'text',
    ));

    $wp_customize->add_setting('dantas_monitor_image_2', array(
        'default'           => '',
        'sanitize_callback' => 'esc_url_raw',
    ));
    $wp_customize->add_control(new WP_Customize_Image_Control(
        $wp_customize,
        'dantas_monitor_image_2',
        array(
            'label'       => __('Imagem 2 — celular', 'dantasenergia'),
            'description' => __('PNG com fundo transparente. Segundo slide do painel.', 'dantasenergia'),
            'section'     => 'dantas_monitor',
        )
    ));

    $wp_customize->add_setting('dantas_monitor_label_2', array(
        'default'           => $monitor_defaults['slide_labels'][2],
        'sanitize_callback' => 'sanitize_text_field',
    ));
    $wp_customize->add_control('dantas_monitor_label_2', array(
        'label'   => __('Nome do slide 2', 'dantasenergia'),
        'section' => 'dantas_monitor',
        'type'    => 'text',
    ));

    $wp_customize->add_section('dantas_testimonials', array(
        'title'       => __('Depoimentos', 'dantasenergia'),
        'description' => __('Carrossel de avaliações com avatar, empresa, estrelas e selo do Google. Depoimentos sem texto não são exibidos.', 'dantasenergia'),
        'panel'       => 'dantas_landing',
    ));

    $testimonial_defaults = dantas_testimonials_defaults();

    $wp_customize->add_setting('dantas_testimonials_eyebrow', array(
        'default'           => $testimonial_defaults['eyebrow'],
        'sanitize_callback' => 'sanitize_text_field',
    ));
    $wp_customize->add_control('dantas_testimonials_eyebrow', array(
        'label'   => __('Selo acima do título', 'dantasenergia'),
        'section' => 'dantas_testimonials',
        'type'    => 'text',
    ));

    $wp_customize->add_setting('dantas_testimonials_title', array(
        'default'           => $testimonial_defaults['title'],
        'sanitize_callback' => 'sanitize_text_field',
    ));
    $wp_customize->add_control('dantas_testimonials_title', array(
        'label'   => __('Título da seção', 'dantasenergia'),
        'section' => 'dantas_testimonials',
        'type'    => 'text',
    ));

    $wp_customize->add_setting('dantas_testimonials_google_rating', array(
        'default'           => $testimonial_defaults['google_rating'],
        'sanitize_callback' => 'sanitize_text_field',
    ));
    $wp_customize->add_control('dantas_testimonials_google_rating', array(
        'label'       => __('Nota média no Google', 'dantasenergia'),
        'description' => __('Ex.: 4.8', 'dantasenergia'),
        'section'     => 'dantas_testimonials',
        'type'        => 'text',
    ));

    $wp_customize->add_setting('dantas_testimonials_google_count', array(
        'default'           => $testimonial_defaults['google_count'],
        'sanitize_callback' => 'sanitize_text_field',
    ));
    $wp_customize->add_control('dantas_testimonials_google_count', array(
        'label'       => __('Quantidade de avaliações', 'dantasenergia'),
        'description' => __('Usada no selo abaixo do carrossel, ex.: 50.', 'dantasenergia'),
        'section'     => 'dantas_testimonials',
        'type'        => 'text',
    ));

    $wp_customize->add_setting('dantas_testimonials_google_url', array(
        'default'           => $testimonial_defaults['google_url'],
        'sanitize_callback' => 'esc_url_raw',
    ));
    $wp_customize->add_control('dantas_testimonials_google_url', array(
        'label'       => __('Link das avaliações no Google', 'dantasenergia'),
        'description' => __('Opcional. Se preenchido, o selo vira um link.', 'dantasenergia'),
        'section'     => 'dantas_testimonials',
        'type'        => 'url',
    ));

    for ($i = 1; $i <= DANTAS_TESTIMONIALS_MAX; $i++) {
        $base = isset($testimonial_defaults['items'][$i]) ? $testimonial_defaults['items'][$i] : array(
            'text'   => '',
            'name'   => '',
            'meta'   => '',
            'rating' => 5,
        );

        $wp_customize->add_setting('dantas_testimonial_' . $i . '_text', array(
            'default'           => $base['text'],
            'sanitize_callback' => 'sanitize_textarea_field',
        ));
        $wp_customize->add_control('dantas_testimonial_' . $i . '_text', array(
            'label'   => sprintf(/* translators: %d: testimonial number */ __('Depoimento %d — texto', 'dantasenergia'), $i),
            'section' => 'dantas_testimonials',
            'type'    => 'textarea',
        ));

        $wp_customize->add_setting('dantas_testimonial_' . $i . '_name', array(
            'default'           => $base['name'],
            'sanitize_callback' => 'sanitize_text_field',
        ));
        $wp_customize->add_control('dantas_testimonial_' . $i . '_name', array(
            'label'   => sprintf(/* translators: %d: testimonial number */ __('Depoimento %d — nome', 'dantasenergia'), $i),
            'section' => 'dantas_testimonials',
            'type'    => 'text',
        ));

        $wp_customize->add_setting('dantas_testimonial_' . $i . '_meta', array(
            'default'           => $base['meta'],
            'sanitize_callback' => 'sanitize_text_field',
        ));
        $wp_customize->add_control('dantas_testimonial_' . $i . '_meta', array(
            'label'       => sprintf(/* translators: %d: testimonial number */ __('Depoimento %d — empresa', 'dantasenergia'), $i),
            'description' => __('Ex.: Residencial · Campinas. Aparece abaixo do nome.', 'dantasenergia'),
            'section'     => 'dantas_testimonials',
            'type'        => 'text',
        ));

        $wp_customize->add_setting('dantas_testimonial_' . $i . '_rating', array(
            'default'           => (string) $base['rating'],
            'sanitize_callback' => function ($value) {
                return (string) dantas_sanitize_star_rating($value);
            },
        ));
        $wp_customize->add_control('dantas_testimonial_' . $i . '_rating', array(
            'label'       => sprintf(/* translators: %d: testimonial number */ __('Depoimento %d — estrelas', 'dantasenergia'), $i),
            'description' => __('De 1 a 5.', 'dantasenergia'),
            'section'     => 'dantas_testimonials',
            'type'        => 'select',
            'choices'     => array(
                '5' => '5',
                '4' => '4',
                '3' => '3',
                '2' => '2',
                '1' => '1',
            ),
        ));

        $wp_customize->add_setting('dantas_testimonial_' . $i . '_avatar', array(
            'default'           => '',
            'sanitize_callback' => 'esc_url_raw',
        ));
        $wp_customize->add_control(new WP_Customize_Image_Control(
            $wp_customize,
            'dantas_testimonial_' . $i . '_avatar',
            array(
                'label'       => sprintf(/* translators: %d: testimonial number */ __('Depoimento %d — foto', 'dantasenergia'), $i),
                'description' => __('Quadrada, recorte circular. Se vazio, o tema usa as iniciais.', 'dantasenergia'),
                'section'     => 'dantas_testimonials',
            )
        ));
    }

    $wp_customize->add_section('dantas_clients', array(
        'title'       => __('Empresas clientes', 'dantasenergia'),
        'description' => __('Até 16 logos no carrossel. Logos vazios não são exibidos.', 'dantasenergia'),
        'panel'       => 'dantas_landing',
    ));

    $client_defaults = array(
        1 => 'Distribuidora Campinas',
        2 => 'Fazenda Santa Luzia',
        3 => 'Metalúrgica Vale Norte',
        4 => 'Agro Horizonte',
        5 => 'Construtora Aurora',
        6 => 'Mercado União',
        7 => 'Indústria Atlas',
        8 => 'Logística Leste',
    );

    for ($i = 1; $i <= DANTAS_CLIENT_LOGOS_MAX; $i++) {
        $wp_customize->add_setting('dantas_client_logo_' . $i, array(
            'default'           => '',
            'sanitize_callback' => 'esc_url_raw',
        ));
        $wp_customize->add_control(new WP_Customize_Image_Control(
            $wp_customize,
            'dantas_client_logo_' . $i,
            array(
                'label'       => sprintf(/* translators: %d: logo number */ __('Logo da empresa %d', 'dantasenergia'), $i),
                'description' => __('PNG ou SVG com fundo transparente. Prefira um recorte quadrado; o logo aparece em círculo.', 'dantasenergia'),
                'section'     => 'dantas_clients',
            )
        ));

        $wp_customize->add_setting('dantas_client_logo_' . $i . '_name', array(
            'default'           => isset($client_defaults[$i]) ? $client_defaults[$i] : '',
            'sanitize_callback' => 'sanitize_text_field',
        ));
        $wp_customize->add_control('dantas_client_logo_' . $i . '_name', array(
            'label'   => sprintf(/* translators: %d: logo number */ __('Nome da empresa %d', 'dantasenergia'), $i),
            'section' => 'dantas_clients',
            'type'    => 'text',
        ));
    }
}
add_action('customize_register', 'dantas_customize_register');
