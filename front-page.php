<?php
/**
 * Landing page (home).
 */

get_header();

$hero_eyebrow  = dantas_mod('dantas_hero_eyebrow', 'Energia limpa · Economia real');
$hero_title    = dantas_mod('dantas_hero_title', 'Energia solar para sua casa ou empresa');
$hero_title_2  = dantas_mod('dantas_hero_title_2', 'Economia de até 95% na conta de luz');
$hero_titles   = array_values(array_filter(array($hero_title, $hero_title_2), function ($line) {
    return '' !== trim((string) $line);
}));
if (!$hero_titles) {
    $hero_titles = array('Energia solar para sua casa ou empresa');
}
$hero_title_sr = implode('. ', $hero_titles);
$hero_subtitle = dantas_mod('dantas_hero_subtitle', 'Reduza até 95% da conta de luz com um sistema sob medida, instalação certificada e suporte de quem entende do assunto.');
$hero_cta      = dantas_mod('dantas_hero_cta', 'Solicitar orçamento grátis');
$hero_bg       = dantas_hero_image_url();
$hero_video    = dantas_hero_video_source();
$phone         = dantas_mod('dantas_phone', '(11) 99999-9999');
$email         = dantas_mod('dantas_email', 'contato@dantasenergia.com.br');
$stats         = dantas_stats();
$testimonial_defaults = dantas_testimonials_defaults();
$testimonials_eyebrow = dantas_mod('dantas_testimonials_eyebrow', $testimonial_defaults['eyebrow']);
$testimonials_title   = dantas_mod('dantas_testimonials_title', $testimonial_defaults['title']);
$testimonials         = dantas_testimonials();
$testimonials_google_rating = dantas_mod('dantas_testimonials_google_rating', $testimonial_defaults['google_rating']);
$testimonials_google_count  = dantas_mod('dantas_testimonials_google_count', $testimonial_defaults['google_count']);
$testimonials_google_url    = dantas_mod('dantas_testimonials_google_url', $testimonial_defaults['google_url']);
$contato_status = isset($_GET['contato']) ? sanitize_key(wp_unslash($_GET['contato'])) : '';
?>

<main id="conteudo">

    <section class="hero<?php echo $hero_video ? ' has-video' : ''; ?>" aria-labelledby="hero-title">
        <div class="hero-bg"<?php if ('' !== $hero_bg) : ?> style="background-image: url('<?php echo esc_url($hero_bg); ?>');"<?php endif; ?> aria-hidden="true">
            <?php if ('' !== $hero_bg) : ?>
                <img class="hero-bg-image" src="<?php echo esc_url($hero_bg); ?>" alt="" width="1920" height="1080" decoding="async" fetchpriority="high">
            <?php endif; ?>
            <?php if ($hero_video && 'embed' === $hero_video['type']) : ?>
                <iframe class="hero-bg-video hero-bg-embed" src="<?php echo esc_url($hero_video['src']); ?>" title="" tabindex="-1" allow="autoplay; encrypted-media; fullscreen; playsinline" allowfullscreen></iframe>
            <?php elseif ($hero_video && 'file' === $hero_video['type']) : ?>
                <video class="hero-bg-video" autoplay muted playsinline webkit-playsinline preload="metadata" disablepictureinpicture<?php if ('' !== $hero_bg) : ?> poster="<?php echo esc_url($hero_bg); ?>"<?php endif; ?>>
                    <source src="<?php echo esc_url($hero_video['src']); ?>" type="video/mp4">
                </video>
            <?php endif; ?>
        </div>
        <div class="container hero-grid">
            <div class="hero-copy">
                <?php if ($hero_eyebrow) : ?>
                    <p class="eyebrow"><?php echo esc_html($hero_eyebrow); ?></p>
                <?php endif; ?>
                <h1 id="hero-title">
                    <span class="sr-only"><?php echo esc_html($hero_title_sr); ?></span>
                    <span
                        class="hero-typewriter"
                        aria-hidden="true"
                        data-typewriter
                        data-texts="<?php echo esc_attr(wp_json_encode($hero_titles, JSON_UNESCAPED_UNICODE)); ?>"
                    >
                        <span class="hero-typewriter-sizer">
                            <?php foreach ($hero_titles as $hero_line) : ?>
                                <span><?php echo esc_html($hero_line); ?></span>
                            <?php endforeach; ?>
                        </span>
                        <span class="hero-typewriter-live">
                            <span class="hero-typewriter-text"></span><span class="hero-typewriter-cursor"></span>
                        </span>
                    </span>
                </h1>
                <p class="hero-lead"><?php echo esc_html($hero_subtitle); ?></p>
                <div class="hero-actions">
                    <a class="btn btn-primary" href="#formulario"><?php echo esc_html($hero_cta); ?></a>
                    <a class="btn btn-wa" href="<?php echo esc_url(dantas_whatsapp_link()); ?>" target="_blank" rel="noopener noreferrer">WhatsApp</a>
                </div>
            </div>
        </div>
    </section>

    <section class="stats is-ready" data-stats aria-label="<?php esc_attr_e('Números', 'dantasenergia'); ?>">
        <div class="container">
            <div class="stats-grid">
                <?php foreach ($stats as $stat) : ?>
                    <article class="stat">
                        <div class="stat-row">
                            <span class="stat-plus" aria-hidden="true">
                                <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round">
                                    <path d="M12 5v14M5 12h14"/>
                                </svg>
                            </span>
                            <div class="stat-figure">
                                <p class="stat-value">
                                    <span
                                        class="stat-count"
                                        data-count="<?php echo esc_attr($stat['count']); ?>"
                                        <?php if ('' !== $stat['suffix']) : ?>
                                            data-suffix="<?php echo esc_attr($stat['suffix']); ?>"
                                        <?php endif; ?>
                                    ><?php echo esc_html($stat['display']); ?></span>
                                </p>
                            </div>
                        </div>
                        <p class="stat-label"><?php echo esc_html($stat['label']); ?></p>
                    </article>
                <?php endforeach; ?>
            </div>
        </div>
    </section>
    <noscript>
        <style>
            .stats.is-ready .stats-grid,
            .stats.is-ready .stat,
            .stats.is-ready .stat-plus {
                opacity: 1;
                transform: none;
            }
        </style>
    </noscript>

    <?php
    $video = dantas_promo_video_source();
    $video_title = dantas_mod('dantas_video_title', 'Veja a energia solar em operação');
    $video_cta = dantas_mod('dantas_video_cta', 'Solicitar orçamento grátis');
    $video_poster = dantas_mod('dantas_hero_bg', '');
    ?>
    <section class="video-section is-ready" id="video" data-reveal>
        <div class="container">
            <?php if ($video_title) : ?>
                <header class="section-head video-head" data-reveal-item>
                    <h2><?php echo esc_html($video_title); ?></h2>
                </header>
            <?php endif; ?>
            <div class="video-frame">
                <?php if ($video && 'embed' === $video['type']) : ?>
                    <iframe class="video-embed" src="<?php echo esc_url($video['src']); ?>" title="<?php echo esc_attr($video_title); ?>" allow="autoplay; encrypted-media; fullscreen; picture-in-picture; playsinline" allowfullscreen></iframe>
                <?php elseif ($video && 'file' === $video['type']) : ?>
                    <video class="video-player" autoplay muted loop playsinline webkit-playsinline preload="auto" disablepictureinpicture controlslist="nodownload nofullscreen noremoteplayback"<?php if ('' !== $video_poster) : ?> poster="<?php echo esc_url($video_poster); ?>"<?php endif; ?>>
                        <source src="<?php echo esc_url($video['src']); ?>" type="video/mp4">
                    </video>
                <?php else : ?>
                    <div class="video-fallback" aria-hidden="true"></div>
                <?php endif; ?>
            </div>
            <div class="video-cta-wrap">
                <a class="btn btn-primary video-cta-action" href="#formulario"><?php echo esc_html($video_cta); ?></a>
            </div>
        </div>
    </section>

    <?php
    $about_image = dantas_mod('dantas_about_image', '');
    $group_logos = dantas_group_logos();
    ?>
    <section class="section section-about is-ready" id="quem-somos" data-reveal>
        <div class="container">
            <div class="about-layout">
                <header class="about-head" data-reveal-item>
                    <p class="eyebrow"><?php esc_html_e('Quem somos', 'dantasenergia'); ?></p>
                    <h2><?php esc_html_e('Sobre a Dantas Energia', 'dantasenergia'); ?></h2>
                </header>
                <figure class="about-media" data-reveal-item>
                    <?php if ('' !== $about_image) : ?>
                        <img src="<?php echo esc_url($about_image); ?>" alt="<?php esc_attr_e('Equipe da Dantas Energia em instalação de energia solar', 'dantasenergia'); ?>" width="1200" height="900" loading="lazy">
                    <?php endif; ?>
                    <figcaption class="about-media-badge">
                        <strong>2017</strong>
                        <span><?php esc_html_e('Desde então no mercado', 'dantasenergia'); ?></span>
                    </figcaption>
                </figure>
                <div class="about-copy" data-reveal-item>
                    <div class="about-body">
                        <div class="about-body-text" id="about-text">
                            <p><?php esc_html_e('Atuamos com energia solar fotovoltaica desde 2017, entregando soluções para residências, empresas e propriedades rurais em todo o país. Fazemos parte do Grupo Dantas, um grupo empresarial consolidado — o que significa que, quando você contrata a Dantas Energia, não está apostando em uma empresa que pode desaparecer no meio do caminho. Está contratando uma estrutura que vai estar aqui daqui a 5, 10 ou 25 anos, honrando cada garantia que assina.', 'dantasenergia'); ?></p>
                            <p><?php esc_html_e('Não vendemos apenas placas solares. Vendemos um projeto de engenharia, uma instalação bem-feita e um acompanhamento que continua depois que o sistema liga.', 'dantasenergia'); ?></p>
                        </div>
                        <button class="about-more" type="button" aria-expanded="false" aria-controls="about-text" data-more="<?php echo esc_attr__('Ler mais', 'dantasenergia'); ?>" data-less="<?php echo esc_attr__('Ler menos', 'dantasenergia'); ?>">
                            <?php esc_html_e('Ler mais', 'dantasenergia'); ?>
                        </button>
                    </div>
                    <blockquote class="about-quote">
                        <p><?php esc_html_e('Somos mais que energia solar. Somos confiabilidade.', 'dantasenergia'); ?></p>
                    </blockquote>
                </div>
            </div>
            <?php if ($group_logos) : ?>
            <div class="about-group-strip" data-reveal-item>
                <p class="about-group-label"><?php esc_html_e('Parte do Grupo Dantas', 'dantasenergia'); ?></p>
                <ul class="about-group" aria-label="<?php esc_attr_e('Empresas do Grupo Dantas', 'dantasenergia'); ?>">
                    <?php foreach ($group_logos as $logo) : ?>
                        <li>
                            <img src="<?php echo esc_url($logo['src']); ?>" alt="<?php echo esc_attr($logo['name']); ?>" loading="lazy">
                        </li>
                    <?php endforeach; ?>
                </ul>
            </div>
            <?php endif; ?>
        </div>
    </section>

    <?php $services = dantas_services(); ?>
    <section class="section services-section is-ready" id="servicos" data-reveal>
        <div class="container">
            <header class="section-head" data-reveal-item>
                <?php if ($services['eyebrow']) : ?>
                    <p class="eyebrow"><?php echo esc_html($services['eyebrow']); ?></p>
                <?php endif; ?>
                <h2><?php echo esc_html($services['title']); ?></h2>
                <?php if ($services['lead']) : ?>
                    <p class="section-lead"><?php echo esc_html($services['lead']); ?></p>
                <?php endif; ?>
            </header>
            <div class="service-cards">
                <?php foreach ($services['cards'] as $card) : ?>
                    <article class="service-card" data-reveal-item>
                        <button type="button" class="service-card-btn" aria-expanded="false" aria-controls="<?php echo esc_attr($card['id']); ?>">
                            <span class="service-card-top">
                                <span class="service-card-index"><?php echo esc_html($card['index']); ?></span>
                                <span class="service-card-icon" aria-hidden="true">
                                    <?php if ($card['icon_src']) : ?>
                                        <img src="<?php echo esc_url($card['icon_src']); ?>" alt="" width="26" height="26">
                                    <?php else : ?>
                                        <?php echo $card['icon_svg']; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- SVG do tema. ?>
                                    <?php endif; ?>
                                </span>
                            </span>
                            <span class="service-card-title"><?php echo esc_html($card['title']); ?></span>
                            <span class="service-card-copy" id="<?php echo esc_attr($card['id']); ?>"><?php echo esc_html($card['copy']); ?></span>
                            <span class="service-card-plus" aria-hidden="true"></span>
                        </button>
                    </article>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <?php
    $process = dantas_process();
    $process_steps = $process['steps'];
    $process_total = count($process_steps);
    ?>
    <section class="section process-section is-ready" id="como-funciona" data-reveal>
        <div class="container">
            <header class="section-head" data-reveal-item>
                <?php if ($process['eyebrow']) : ?>
                    <p class="eyebrow"><?php echo esc_html($process['eyebrow']); ?></p>
                <?php endif; ?>
                <h2><?php echo esc_html($process['title']); ?></h2>
                <?php if ($process['lead']) : ?>
                    <p class="section-lead"><?php echo esc_html($process['lead']); ?></p>
                <?php endif; ?>
            </header>
            <div class="process" data-process data-reveal-item>
                <svg class="process-svg" aria-hidden="true" focusable="false">
                    <path class="process-path-track" fill="none"></path>
                    <path class="process-path-progress" fill="none"></path>
                    <g class="process-links"></g>
                    <circle class="process-path-head" r="5"></circle>
                </svg>
                <ol class="process-nodes" aria-label="<?php esc_attr_e('Etapas do processo', 'dantasenergia'); ?>">
                    <?php foreach ($process_steps as $index => $step) : ?>
                        <?php
                        $step_id = 'process-copy-' . ($index + 1);
                        $is_first = 0 === $index;
                        ?>
                        <li class="process-step<?php echo $is_first ? ' is-active' : ''; ?>">
                            <button
                                type="button"
                                class="process-trigger"
                                id="process-tab-<?php echo esc_attr((string) ($index + 1)); ?>"
                                aria-controls="<?php echo esc_attr($step_id); ?>"
                                aria-expanded="<?php echo $is_first ? 'true' : 'false'; ?>"
                                aria-label="<?php echo esc_attr(sprintf(__('Etapa %s: %s', 'dantasenergia'), $step['num'], $step['title'])); ?>"
                                <?php echo $is_first ? 'aria-current="step"' : ''; ?>
                            >
                                <span class="process-node">
                                    <span class="process-num"><?php echo esc_html($step['num']); ?></span>
                                </span>
                                <span class="process-label process-label-full"><?php echo esc_html($step['title']); ?></span>
                                <span class="process-label process-label-short"><?php echo esc_html($step['short']); ?></span>
                            </button>
                            <div class="process-copy" id="<?php echo esc_attr($step_id); ?>" role="region" aria-labelledby="process-tab-<?php echo esc_attr((string) ($index + 1)); ?>">
                                <div class="process-copy-head">
                                    <span class="process-copy-icon">
                                        <?php if ($step['icon_src']) : ?>
                                            <img src="<?php echo esc_url($step['icon_src']); ?>" alt="" width="24" height="24">
                                        <?php else : ?>
                                            <?php echo $step['icon_svg']; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- SVG do tema. ?>
                                        <?php endif; ?>
                                    </span>
                                    <div>
                                        <p class="process-kicker"><?php echo esc_html(sprintf(__('Etapa %s de %s', 'dantasenergia'), $step['num'], str_pad((string) $process_total, 2, '0', STR_PAD_LEFT))); ?></p>
                                        <h3><?php echo esc_html($step['title']); ?></h3>
                                    </div>
                                </div>
                                <p><?php echo esc_html($step['text']); ?></p>
                                <?php if (!empty($step['points'])) : ?>
                                    <ul class="process-points">
                                        <?php foreach ($step['points'] as $point) : ?>
                                            <li><?php echo esc_html($point); ?></li>
                                        <?php endforeach; ?>
                                    </ul>
                                <?php endif; ?>
                            </div>
                        </li>
                    <?php endforeach; ?>
                </ol>
                <?php if ($process['hint']) : ?>
                    <p class="process-hint"><?php echo esc_html($process['hint']); ?></p>
                <?php endif; ?>
            </div>
        </div>
    </section>

    <?php $warranty = dantas_warranty_copy(); ?>
    <section class="section section-warranty is-ready" id="garantia" aria-labelledby="warranty-title" data-reveal>
        <div class="container">
            <header class="section-head warranty-head" data-reveal-item>
                <?php if ($warranty['eyebrow']) : ?>
                    <p class="eyebrow"><?php echo esc_html($warranty['eyebrow']); ?></p>
                <?php endif; ?>
                <h2 id="warranty-title"><?php echo esc_html($warranty['title']); ?></h2>
                <?php if ($warranty['text_1']) : ?>
                    <p class="section-lead"><?php echo esc_html($warranty['text_1']); ?></p>
                <?php endif; ?>
                <?php if ($warranty['text_2']) : ?>
                    <p class="section-lead"><?php echo esc_html($warranty['text_2']); ?></p>
                <?php endif; ?>
            </header>
            <aside class="warranty-board" aria-label="<?php esc_attr_e('Como a garantia e o pós-venda funcionam', 'dantasenergia'); ?>" data-reveal-item>
                <div class="warranty-phase warranty-phase-main">
                    <span class="warranty-shield" aria-hidden="true">
                        <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M12 3l7 3v5.5c0 4.4-2.9 8.4-7 9.5-4.1-1.1-7-5.1-7-9.5V6l7-3z"/>
                            <path d="M8.8 12.2l2.2 2.2 4.2-4.4"/>
                        </svg>
                    </span>
                    <?php if ($warranty['kicker']) : ?>
                        <p class="warranty-kicker"><?php echo esc_html($warranty['kicker']); ?></p>
                    <?php endif; ?>
                    <p class="warranty-figure">
                        <span class="warranty-num"><?php echo esc_html($warranty['months']); ?></span>
                        <?php if ($warranty['unit']) : ?>
                            <span class="warranty-unit"><?php echo esc_html($warranty['unit']); ?></span>
                        <?php endif; ?>
                    </p>
                    <h3><?php echo esc_html($warranty['card_title']); ?></h3>
                    <?php if ($warranty['card_text']) : ?>
                        <p><?php echo esc_html($warranty['card_text']); ?></p>
                    <?php endif; ?>
                </div>
                <div class="warranty-phase warranty-phase-after">
                    <?php if ($warranty['after_kicker']) : ?>
                        <p class="warranty-kicker"><?php echo esc_html($warranty['after_kicker']); ?></p>
                    <?php endif; ?>
                    <h3><?php echo esc_html($warranty['after_title']); ?></h3>
                    <?php if (!empty($warranty['points'])) : ?>
                        <ul class="warranty-points">
                            <?php foreach ($warranty['points'] as $point) : ?>
                                <li><?php echo esc_html($point); ?></li>
                            <?php endforeach; ?>
                        </ul>
                    <?php endif; ?>
                </div>
            </aside>
        </div>
    </section>

    <?php
    $finance = dantas_finance_copy();
    $bank_logos = dantas_bank_logos();
    ?>
    <section class="section section-finance is-ready" id="financiamento" data-reveal>
        <div class="container">
            <header class="section-head finance-head" data-reveal-item>
                <?php if ($finance['eyebrow']) : ?>
                    <p class="eyebrow"><?php echo esc_html($finance['eyebrow']); ?></p>
                <?php endif; ?>
                <h2><?php echo esc_html($finance['title']); ?></h2>
                <?php if ($finance['lead']) : ?>
                    <p class="section-lead"><?php echo esc_html($finance['lead']); ?></p>
                <?php endif; ?>
            </header>
        </div>
        <?php if ($bank_logos) : ?>
        <div class="finance-carousel" data-finance-carousel data-reveal-item>
            <div class="finance-track">
                <?php foreach (array(false, true) as $duplicate) : ?>
                    <ul class="finance-logos"<?php echo $duplicate ? ' aria-hidden="true"' : ' aria-label="' . esc_attr__('Bancos e financeiras parceiras', 'dantasenergia') . '"'; ?>>
                        <?php foreach ($bank_logos as $bank) : ?>
                            <li>
                                <img src="<?php echo esc_url($bank['src']); ?>" alt="<?php echo $duplicate ? '' : esc_attr($bank['name']); ?>" width="180" height="48" loading="lazy">
                            </li>
                        <?php endforeach; ?>
                    </ul>
                <?php endforeach; ?>
            </div>
        </div>
        <?php endif; ?>
        <div class="container">
            <?php if ($finance['cta']) : ?>
                <div class="finance-cta" data-reveal-item>
                    <a class="btn btn-primary" href="#formulario"><?php echo esc_html($finance['cta']); ?></a>
                </div>
            <?php endif; ?>
        </div>
    </section>

    <?php $cases = dantas_cases(); ?>
    <section class="section section-cases is-ready" id="cases" aria-labelledby="cases-title" data-reveal data-cases-carousel>
        <div class="container">
            <header class="cases-head" data-reveal-item>
                <div>
                    <p class="eyebrow"><?php esc_html_e('Projetos em destaque', 'dantasenergia'); ?></p>
                    <h2 id="cases-title"><?php esc_html_e('Energia que vira resultado', 'dantasenergia'); ?></h2>
                </div>
                <div class="cases-head-tools">
                    <p class="section-lead"><?php esc_html_e('Conheça instalações feitas para diferentes perfis de consumo — da casa ao campo.', 'dantasenergia'); ?></p>
                    <div class="cases-nav">
                        <button class="cases-nav-btn cases-nav-prev" type="button" data-cases-prev aria-controls="cases-track" aria-label="<?php esc_attr_e('Projetos anteriores', 'dantasenergia'); ?>">
                            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M15 6l-6 6 6 6"/></svg>
                        </button>
                        <button class="cases-nav-btn cases-nav-next" type="button" data-cases-next aria-controls="cases-track" aria-label="<?php esc_attr_e('Próximos projetos', 'dantasenergia'); ?>">
                            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M9 6l6 6-6 6"/></svg>
                        </button>
                    </div>
                </div>
            </header>
        </div>
        <div class="cases-carousel" data-reveal-item>
            <div class="cases-track" id="cases-track" tabindex="0" aria-label="<?php esc_attr_e('Projetos em destaque', 'dantasenergia'); ?>">
                <?php foreach ($cases as $i => $case) : ?>
                    <?php $case_dialog_id = 'case-dialog-' . ($i + 1); ?>
                    <article class="case-card">
                        <figure class="case-card-media">
                            <img src="<?php echo esc_url($case['src']); ?>" alt="<?php echo esc_attr($case['company'] . ' — ' . $case['service']); ?>" width="800" height="560" loading="lazy">
                            <?php if ($case['service'] || $case['tag']) : ?>
                                <ul class="case-card-tags">
                                    <?php if ($case['service']) : ?>
                                        <li><?php echo esc_html($case['service']); ?></li>
                                    <?php endif; ?>
                                    <?php if ($case['tag']) : ?>
                                        <li><?php echo esc_html($case['tag']); ?></li>
                                    <?php endif; ?>
                                </ul>
                            <?php endif; ?>
                        </figure>
                        <div class="case-card-content">
                            <h3><?php echo esc_html($case['company']); ?></h3>
                            <?php if ($case['location']) : ?>
                                <p class="case-card-location">
                                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 21s7-6.2 7-11a7 7 0 1 0-14 0c0 4.8 7 11 7 11z"/><circle cx="12" cy="10" r="2.5"/></svg>
                                    <span><?php echo esc_html($case['location']); ?></span>
                                </p>
                            <?php endif; ?>
                            <dl class="case-card-stats">
                                <div>
                                    <dt>
                                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true"><circle cx="12" cy="12" r="4"/><path d="M12 2v2M12 20v2M4.9 4.9l1.4 1.4M17.7 17.7l1.4 1.4M2 12h2M20 12h2M4.9 19.1l1.4-1.4M17.7 6.3l1.4-1.4"/></svg>
                                        <?php esc_html_e('Geração', 'dantasenergia'); ?>
                                    </dt>
                                    <dd><?php echo esc_html($case['generation']); ?></dd>
                                </div>
                                <div>
                                    <dt>
                                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M3 17l6-6 4 4 8-8"/><path d="M14 7h7v7"/></svg>
                                        <?php esc_html_e('Economia', 'dantasenergia'); ?>
                                    </dt>
                                    <dd><?php echo esc_html($case['savings']); ?></dd>
                                </div>
                            </dl>
                            <button class="case-card-open" type="button" aria-haspopup="dialog" aria-controls="<?php echo esc_attr($case_dialog_id); ?>" data-case-open="<?php echo esc_attr($case_dialog_id); ?>">
                                <span><?php esc_html_e('Ver projeto completo', 'dantasenergia'); ?></span>
                                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12h14M13 6l6 6-6 6"/></svg>
                            </button>
                        </div>
                    </article>
                <?php endforeach; ?>
            </div>
        </div>

        <?php foreach ($cases as $i => $case) : ?>
            <?php
            $case_number    = str_pad((string) ($i + 1), 2, '0', STR_PAD_LEFT);
            $case_dialog_id = 'case-dialog-' . ($i + 1);
            $case_title_id  = $case_dialog_id . '-title';
            ?>
            <dialog class="case-dialog" id="<?php echo esc_attr($case_dialog_id); ?>" aria-labelledby="<?php echo esc_attr($case_title_id); ?>">
                <div class="case-dialog-shell">
                    <button class="case-dialog-close" type="button" data-case-close aria-label="<?php esc_attr_e('Fechar detalhes do projeto', 'dantasenergia'); ?>">
                        <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true"><path d="M6 6l12 12M18 6 6 18"/></svg>
                    </button>
                    <figure class="case-dialog-media">
                        <img src="<?php echo esc_url($case['src']); ?>" alt="<?php echo esc_attr($case['company'] . ' — ' . $case['service']); ?>" width="800" height="560" loading="lazy">
                        <span class="case-dialog-number" aria-hidden="true"><?php echo esc_html($case_number); ?></span>
                    </figure>
                    <div class="case-dialog-content">
                        <p class="case-card-service"><?php echo esc_html($case['service']); ?></p>
                        <h2 id="<?php echo esc_attr($case_title_id); ?>"><?php echo esc_html($case['company']); ?></h2>
                        <?php if ($case['location']) : ?>
                            <p class="case-card-location">
                                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 21s7-6.2 7-11a7 7 0 1 0-14 0c0 4.8 7 11 7 11z"/><circle cx="12" cy="10" r="2.5"/></svg>
                                <span><?php echo esc_html($case['location']); ?></span>
                            </p>
                        <?php endif; ?>
                        <p class="case-dialog-lead"><?php echo esc_html($case['detail']); ?></p>
                        <dl class="case-dialog-stats">
                            <div>
                                <dt><?php esc_html_e('Geração do sistema', 'dantasenergia'); ?></dt>
                                <dd><?php echo esc_html($case['generation']); ?></dd>
                            </div>
                            <div>
                                <dt><?php esc_html_e('Economia alcançada', 'dantasenergia'); ?></dt>
                                <dd><?php echo esc_html($case['savings']); ?></dd>
                            </div>
                        </dl>
                        <div class="case-dialog-delivery">
                            <h3><?php esc_html_e('O que fez parte do projeto', 'dantasenergia'); ?></h3>
                            <ul>
                                <li><?php esc_html_e('Análise técnica e dimensionamento personalizado', 'dantasenergia'); ?></li>
                                <li><?php esc_html_e('Instalação por equipe especializada', 'dantasenergia'); ?></li>
                                <li><?php esc_html_e('Monitoramento e suporte pós-instalação', 'dantasenergia'); ?></li>
                            </ul>
                        </div>
                        <a class="btn btn-primary case-dialog-cta" href="#formulario"><?php esc_html_e('Quero um projeto assim', 'dantasenergia'); ?></a>
                    </div>
                </div>
            </dialog>
        <?php endforeach; ?>
    </section>

    <?php
    $monitor_copy = dantas_monitor_copy();
    $monitor_slides = dantas_monitor_slides();
    $monitor_count = count($monitor_slides);
    $monitor_metrics = dantas_monitor_metrics();
    ?>
    <section class="section section-monitor is-ready" id="monitoramento" aria-labelledby="monitor-title" data-reveal>
        <div class="container">
            <div class="monitor-layout">
                <div class="monitor-copy" data-reveal-item>
                    <?php if ($monitor_copy['eyebrow'] || $monitor_copy['live']) : ?>
                        <div class="monitor-kicker">
                            <?php if ($monitor_copy['eyebrow']) : ?>
                                <p class="eyebrow"><?php echo esc_html($monitor_copy['eyebrow']); ?></p>
                            <?php endif; ?>
                            <?php if ($monitor_copy['live']) : ?>
                                <span class="monitor-live"><?php echo esc_html($monitor_copy['live']); ?></span>
                            <?php endif; ?>
                        </div>
                    <?php endif; ?>
                    <h2 id="monitor-title"><?php echo esc_html($monitor_copy['title']); ?></h2>
                    <?php if ($monitor_copy['text']) : ?>
                        <p><?php echo esc_html($monitor_copy['text']); ?></p>
                    <?php endif; ?>
                    <?php if ($monitor_copy['cta']) : ?>
                        <a class="btn btn-primary" href="#formulario"><?php echo esc_html($monitor_copy['cta']); ?></a>
                    <?php endif; ?>
                </div>
                <?php if ($monitor_count) : ?>
                    <div class="monitor-stage<?php echo $monitor_count > 1 ? ' is-slider' : ' is-single'; ?>"<?php echo $monitor_count > 1 ? ' data-monitor-slider' : ''; ?> data-reveal-item>
                        <?php if ($monitor_count > 1) : ?>
                            <div class="monitor-tabs" role="tablist" aria-label="<?php esc_attr_e('Dispositivos do painel', 'dantasenergia'); ?>">
                                <?php foreach ($monitor_slides as $i => $slide) : ?>
                                    <button
                                        type="button"
                                        class="monitor-tab<?php echo 0 === $i ? ' is-active' : ''; ?>"
                                        role="tab"
                                        id="monitor-tab-<?php echo esc_attr((string) ($i + 1)); ?>"
                                        aria-controls="monitor-slide-<?php echo esc_attr((string) ($i + 1)); ?>"
                                        aria-selected="<?php echo 0 === $i ? 'true' : 'false'; ?>"
                                        data-monitor-index="<?php echo esc_attr((string) $i); ?>"
                                    >
                                        <span><?php echo esc_html($slide['label']); ?></span>
                                    </button>
                                <?php endforeach; ?>
                            </div>
                        <?php endif; ?>
                        <div class="monitor-viewport">
                            <?php foreach ($monitor_slides as $i => $slide) : ?>
                                <figure
                                    class="monitor-slide<?php echo 0 === $i ? ' is-active' : ''; ?>"
                                    id="monitor-slide-<?php echo esc_attr((string) ($i + 1)); ?>"
                                    role="tabpanel"
                                    aria-labelledby="<?php echo $monitor_count > 1 ? 'monitor-tab-' . esc_attr((string) ($i + 1)) : 'monitor-title'; ?>"
                                    aria-hidden="<?php echo 0 === $i ? 'false' : 'true'; ?>"
                                >
                                    <img src="<?php echo esc_url($slide['src']); ?>" alt="<?php echo esc_attr($slide['alt']); ?>" width="960" height="720" loading="lazy">
                                </figure>
                            <?php endforeach; ?>
                        </div>
                    </div>
                <?php endif; ?>
                <aside class="monitor-panel-list" data-reveal-item>
                    <?php if ($monitor_copy['list_label']) : ?>
                        <p class="monitor-list-label"><?php echo esc_html($monitor_copy['list_label']); ?></p>
                    <?php endif; ?>
                    <ul class="monitor-metrics">
                        <?php foreach ($monitor_metrics as $metric) : ?>
                            <li>
                                <span class="monitor-metric-icon" aria-hidden="true"><?php echo $metric['icon']; ?></span>
                                <span><?php echo esc_html($metric['text']); ?></span>
                            </li>
                        <?php endforeach; ?>
                    </ul>
                </aside>
            </div>
        </div>
    </section>

    <?php $client_logos = dantas_client_logos(); ?>
    <?php if ($client_logos) : ?>
    <section class="section logos-section is-ready" id="empresas" aria-labelledby="logos-title" data-reveal>
        <div class="container">
            <header class="section-head logos-head" data-reveal-item>
                <p class="eyebrow"><?php esc_html_e('Clientes', 'dantasenergia'); ?></p>
                <h2 id="logos-title"><?php esc_html_e('Empresas que investiram em energia solar conosco', 'dantasenergia'); ?></h2>
            </header>
        </div>
        <div class="logos-carousel" data-logos-carousel data-reveal-item>
            <div class="logos-track" style="animation-duration: <?php echo esc_attr((string) max(36, count($client_logos) * 4.5)); ?>s;">
                <?php foreach (array(false, true) as $duplicate) : ?>
                    <ul class="logos-list"<?php echo $duplicate ? ' aria-hidden="true"' : ' aria-label="' . esc_attr__('Empresas que investiram em energia solar', 'dantasenergia') . '"'; ?>>
                        <?php foreach ($client_logos as $logo) : ?>
                            <li>
                                <img src="<?php echo esc_url($logo['src']); ?>" alt="<?php echo $duplicate ? '' : esc_attr($logo['name']); ?>" width="120" height="120" loading="lazy">
                            </li>
                        <?php endforeach; ?>
                    </ul>
                <?php endforeach; ?>
            </div>
        </div>
    </section>
    <?php endif; ?>

    <section class="section testimonials-section is-ready" id="depoimentos" aria-labelledby="testimonials-title" data-reveal data-testimonials-carousel>
        <div class="container">
            <header class="section-head testimonials-head" data-reveal-item>
                <?php if ($testimonials_eyebrow) : ?>
                    <p class="eyebrow"><?php echo esc_html($testimonials_eyebrow); ?></p>
                <?php endif; ?>
                <h2 id="testimonials-title"><?php echo esc_html($testimonials_title); ?></h2>
            </header>
            <?php if ($testimonials) : ?>
            <div class="testimonials-carousel" data-reveal-item>
                <button class="testimonials-nav-btn testimonials-nav-prev" type="button" data-testimonials-prev aria-controls="testimonials-track" aria-label="<?php esc_attr_e('Depoimentos anteriores', 'dantasenergia'); ?>">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M15 6l-6 6 6 6"/></svg>
                </button>
                <div class="testimonials-track" id="testimonials-track" tabindex="0" aria-label="<?php esc_attr_e('Depoimentos de clientes', 'dantasenergia'); ?>">
                    <?php foreach ($testimonials as $index => $testimonial) : ?>
                        <blockquote class="quote testimonial-card">
                            <?php echo dantas_testimonial_stars_html($testimonial['rating'], $testimonial['name']); ?>
                            <p class="testimonial-text"><?php echo esc_html($testimonial['text']); ?></p>
                            <footer>
                                <span class="testimonial-avatar testimonial-avatar-<?php echo esc_attr((string) (($index % 6) + 1)); ?>">
                                    <?php if ('' !== $testimonial['avatar']) : ?>
                                        <img src="<?php echo esc_url($testimonial['avatar']); ?>" alt="" width="48" height="48" loading="lazy">
                                    <?php else : ?>
                                        <span aria-hidden="true"><?php echo esc_html($testimonial['initials']); ?></span>
                                    <?php endif; ?>
                                </span>
                                <span class="testimonial-author">
                                    <cite><?php echo esc_html($testimonial['name']); ?></cite>
                                    <?php if ('' !== $testimonial['company']) : ?>
                                        <span><?php echo esc_html($testimonial['company']); ?></span>
                                    <?php endif; ?>
                                </span>
                                <span class="testimonial-google" title="<?php esc_attr_e('Avaliação no Google', 'dantasenergia'); ?>">
                                    <?php echo dantas_google_mark(16); ?>
                                </span>
                            </footer>
                        </blockquote>
                    <?php endforeach; ?>
                </div>
                <button class="testimonials-nav-btn testimonials-nav-next" type="button" data-testimonials-next aria-controls="testimonials-track" aria-label="<?php esc_attr_e('Próximos depoimentos', 'dantasenergia'); ?>">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M9 6l6 6-6 6"/></svg>
                </button>
            </div>
            <?php if ('' !== $testimonials_google_rating || '' !== $testimonials_google_count) : ?>
                <?php
                $google_badge_label = sprintf(
                    /* translators: 1: average rating, 2: review count */
                    __('%1$s de mais de %2$s avaliações', 'dantasenergia'),
                    $testimonials_google_rating,
                    $testimonials_google_count
                );
                ?>
                <p class="testimonials-google-badge" data-reveal-item>
                    <?php if ('' !== $testimonials_google_url) : ?>
                        <a class="testimonials-google-badge-pill" href="<?php echo esc_url($testimonials_google_url); ?>" target="_blank" rel="noopener noreferrer">
                    <?php else : ?>
                        <span class="testimonials-google-badge-pill">
                    <?php endif; ?>
                    <span class="testimonials-google-badge-mark"><?php echo dantas_google_mark(16); ?></span>
                    <span><?php echo esc_html($google_badge_label); ?></span>
                    <?php if ('' !== $testimonials_google_url) : ?>
                        </a>
                    <?php else : ?>
                        </span>
                    <?php endif; ?>
                </p>
            <?php endif; ?>
            <?php endif; ?>
        </div>
    </section>

    <section class="section is-ready" id="faq" data-reveal>
        <div class="container faq-wrap">
            <header class="section-head" data-reveal-item>
                <p class="eyebrow"><?php esc_html_e('Dúvidas', 'dantasenergia'); ?></p>
                <h2><?php esc_html_e('Perguntas frequentes', 'dantasenergia'); ?></h2>
            </header>
            <div class="faq-list">
                <details class="faq-item" open data-reveal-item>
                    <summary><?php esc_html_e('Quanto vou economizar de verdade?', 'dantasenergia'); ?></summary>
                    <p><?php esc_html_e('Depende do seu consumo, da tarifa local e da área disponível. Em muitos casos residenciais a redução fica entre 70% e 95% da conta. O diagnóstico mostra o número para o seu imóvel.', 'dantasenergia'); ?></p>
                </details>
                <details class="faq-item" data-reveal-item>
                    <summary><?php esc_html_e('Funciona em dia nublado?', 'dantasenergia'); ?></summary>
                    <p><?php esc_html_e('Sim. A geração cai com menos sol, mas não zera. O sistema é dimensionado com a média anual da sua região, incluindo períodos nublados.', 'dantasenergia'); ?></p>
                </details>
                <details class="faq-item" data-reveal-item>
                    <summary><?php esc_html_e('Quanto tempo leva a instalação?', 'dantasenergia'); ?></summary>
                    <p><?php esc_html_e('A montagem em uma residência típica leva de 1 a 3 dias. O prazo total, incluindo projeto e homologação na concessionária, costuma ser de algumas semanas.', 'dantasenergia'); ?></p>
                </details>
                <details class="faq-item" data-reveal-item>
                    <summary><?php esc_html_e('Preciso trocar o telhado?', 'dantasenergia'); ?></summary>
                    <p><?php esc_html_e('Só se a estrutura estiver comprometida. Avaliamos a cobertura na visita técnica. Telhas cerâmicas, metálicas e lajes planas são comuns no nosso dia a dia.', 'dantasenergia'); ?></p>
                </details>
                <details class="faq-item" data-reveal-item>
                    <summary><?php esc_html_e('E se eu me mudar?', 'dantasenergia'); ?></summary>
                    <p><?php esc_html_e('O sistema valoriza o imóvel. Em muitos casos ele pode ser transferido na venda. Fale conosco se estiver avaliando essa hipótese.', 'dantasenergia'); ?></p>
                </details>
                <details class="faq-item" data-reveal-item>
                    <summary><?php esc_html_e('O orçamento tem custo?', 'dantasenergia'); ?></summary>
                    <p><?php esc_html_e('Não. O diagnóstico inicial e o orçamento são gratuitos. Você só avança se fizer sentido para o seu caso.', 'dantasenergia'); ?></p>
                </details>
            </div>
        </div>
    </section>

    <section class="section section-contact is-ready" id="contato" data-reveal>
        <div class="container contact-grid">
            <div class="contact-intro" data-reveal-item>
                <p class="eyebrow eyebrow-on-dark"><?php esc_html_e('Orçamento', 'dantasenergia'); ?></p>
                <h2><?php esc_html_e('Peça uma proposta sem compromisso', 'dantasenergia'); ?></h2>
                <p><?php esc_html_e('Envie seus dados ou chame no WhatsApp. Retornamos com uma estimativa e, se fizer sentido, agendamos a visita técnica.', 'dantasenergia'); ?></p>
                <ul class="contact-meta">
                    <li>
                        <span class="contact-meta-icon" aria-hidden="true">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6A19.79 19.79 0 0 1 2.12 4.18 2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72c.12.9.33 1.78.62 2.63a2 2 0 0 1-.45 2.11L8 9.73a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45c.85.29 1.73.5 2.63.62A2 2 0 0 1 22 16.92Z"/>
                            </svg>
                        </span>
                        <span class="contact-meta-copy">
                            <span class="contact-meta-label"><?php esc_html_e('Telefone', 'dantasenergia'); ?></span>
                            <a href="tel:<?php echo esc_attr(preg_replace('/\D+/', '', $phone)); ?>"><?php echo esc_html($phone); ?></a>
                        </span>
                    </li>
                    <li>
                        <span class="contact-meta-icon" aria-hidden="true">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                                <rect x="3" y="5" width="18" height="14" rx="2"/>
                                <path d="m3 7 9 6 9-6"/>
                            </svg>
                        </span>
                        <span class="contact-meta-copy">
                            <span class="contact-meta-label"><?php esc_html_e('E-mail', 'dantasenergia'); ?></span>
                            <a href="mailto:<?php echo esc_attr($email); ?>"><?php echo esc_html($email); ?></a>
                        </span>
                    </li>
                    <li>
                        <span class="contact-meta-icon" aria-hidden="true">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M20.5 11.5a8.5 8.5 0 0 1-12.54 7.47L3 20.5l1.53-4.96A8.5 8.5 0 1 1 20.5 11.5Z"/>
                                <path d="M8.2 8.25c.3 3.1 2.45 5.25 5.55 5.55"/>
                            </svg>
                        </span>
                        <span class="contact-meta-copy">
                            <span class="contact-meta-label">WhatsApp</span>
                            <a href="<?php echo esc_url(dantas_whatsapp_link()); ?>" target="_blank" rel="noopener noreferrer"><?php esc_html_e('Abrir conversa', 'dantasenergia'); ?></a>
                        </span>
                    </li>
                </ul>
            </div>

            <div class="contact-card" id="formulario" data-reveal-item>
                <header class="contact-form-head">
                    <p class="eyebrow"><?php esc_html_e('Seus dados', 'dantasenergia'); ?></p>
                    <h3><?php esc_html_e('Conte sobre o seu projeto', 'dantasenergia'); ?></h3>
                    <p><?php esc_html_e('Preencha o formulário e nossa equipe entrará em contato.', 'dantasenergia'); ?></p>
                </header>

                <?php if ('ok' === $contato_status) : ?>
                    <p class="form-notice form-notice-ok" role="status"><?php esc_html_e('Mensagem enviada. Em breve falamos com você.', 'dantasenergia'); ?></p>
                <?php elseif ('invalido' === $contato_status) : ?>
                    <p class="form-notice form-notice-err" role="alert"><?php esc_html_e('Preencha nome, e-mail válido e mensagem.', 'dantasenergia'); ?></p>
                <?php elseif ('erro' === $contato_status) : ?>
                    <p class="form-notice form-notice-err" role="alert"><?php esc_html_e('Não foi possível enviar. Tente de novo ou use o WhatsApp.', 'dantasenergia'); ?></p>
                <?php endif; ?>

                <form class="contact-form" action="<?php echo esc_url(admin_url('admin-post.php')); ?>" method="post">
                    <input type="hidden" name="action" value="dantas_contact">
                    <?php wp_nonce_field('dantas_contact', 'dantas_contact_nonce'); ?>
                    <label class="hp" for="dantas_hp">
                        <span><?php esc_html_e('Não preencha este campo', 'dantasenergia'); ?></span>
                        <input type="text" name="dantas_hp" id="dantas_hp" tabindex="-1" autocomplete="off">
                    </label>
                    <label class="contact-field">
                        <span><?php esc_html_e('Nome', 'dantasenergia'); ?></span>
                        <input type="text" name="nome" required maxlength="120" autocomplete="name">
                    </label>
                    <label class="contact-field">
                        <span><?php esc_html_e('E-mail', 'dantasenergia'); ?></span>
                        <input type="email" name="email" required maxlength="120" autocomplete="email">
                    </label>
                    <label class="contact-field contact-field-wide">
                        <span><?php esc_html_e('Telefone', 'dantasenergia'); ?></span>
                        <input type="tel" name="telefone" maxlength="30" autocomplete="tel">
                    </label>
                    <label class="contact-field contact-field-wide">
                        <span><?php esc_html_e('Mensagem', 'dantasenergia'); ?></span>
                        <textarea name="mensagem" rows="5" required maxlength="2000"></textarea>
                    </label>
                    <button class="btn btn-primary btn-block" type="submit"><?php esc_html_e('Enviar mensagem', 'dantasenergia'); ?></button>
                </form>
            </div>
        </div>
    </section>

</main>

<?php
get_footer();
