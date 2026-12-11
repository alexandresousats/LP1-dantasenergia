<?php
/**
 * Dantas Energia — tema clássico de landing page.
 */

if (!defined('ABSPATH')) {
    exit;
}

define('DANTAS_VERSION', '1.53.0');
define('DANTAS_CLIENT_LOGOS_MAX', 16);
define('DANTAS_CASES_MAX', 8);
define('DANTAS_CASE_EXTRA_PHOTOS', 4);
define('DANTAS_TESTIMONIALS_MAX', 6);

require_once get_template_directory() . '/inc/customizer.php';
require_once get_template_directory() . '/inc/contact-form.php';
require_once get_template_directory() . '/inc/blog-setup.php';

function dantas_setup()
{
    load_theme_textdomain('dantasenergia', get_template_directory() . '/languages');

    add_theme_support('title-tag');
    add_theme_support('post-thumbnails');
    add_theme_support('custom-logo', array(
        'height'      => 80,
        'width'       => 280,
        'flex-height' => true,
        'flex-width'  => true,
    ));
    add_theme_support('html5', array(
        'search-form',
        'comment-form',
        'comment-list',
        'gallery',
        'caption',
        'style',
        'script',
    ));

    register_nav_menus(array(
        'primary' => __('Menu principal', 'dantasenergia'),
    ));
}
add_action('after_setup_theme', 'dantas_setup');

function dantas_content_width()
{
    $GLOBALS['content_width'] = 1280;
}
add_action('after_setup_theme', 'dantas_content_width', 0);

function dantas_assets()
{
    wp_enqueue_style(
        'dantas-fonts',
        'https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:ital,wght@0,400;0,500;0,600;0,700;0,800;1,400&display=swap',
        array(),
        null
    );

    wp_enqueue_style(
        'dantas-main',
        get_template_directory_uri() . '/assets/css/main.css',
        array('dantas-fonts'),
        DANTAS_VERSION
    );

    wp_enqueue_script(
        'dantas-main',
        get_template_directory_uri() . '/assets/js/main.js',
        array(),
        DANTAS_VERSION,
        true
    );

    if (is_singular() && comments_open() && get_option('thread_comments')) {
        wp_enqueue_script('comment-reply');
    }
}
add_action('wp_enqueue_scripts', 'dantas_assets');

function dantas_resource_hints($urls, $relation_type)
{
    if ('preconnect' === $relation_type) {
        $urls[] = array(
            'href' => 'https://fonts.googleapis.com',
        );
        $urls[] = array(
            'href'        => 'https://fonts.gstatic.com',
            'crossorigin' => 'anonymous',
        );
    }

    return $urls;
}
add_filter('wp_resource_hints', 'dantas_resource_hints', 10, 2);

/**
 * Valor do Customizer com fallback.
 *
 * @param string $key     Theme mod key.
 * @param string $default Default value.
 * @return string
 */
function dantas_mod($key, $default = '')
{
    $value = get_theme_mod($key, $default);

    return is_string($value) ? $value : $default;
}

/**
 * Sanitiza links editáveis do Customizer (âncoras #secao, caminhos relativos ou URLs completas).
 *
 * @param mixed $value Raw URL or anchor.
 * @return string
 */
function dantas_sanitize_link($value)
{
    $value = trim((string) $value);
    if ('' === $value) {
        return '';
    }

    if ('#' === $value[0]) {
        $clean = preg_replace('/[^A-Za-z0-9\-_:#]/', '', $value);
        return is_string($clean) ? $clean : '';
    }

    return esc_url_raw($value);
}

/**
 * Verifica se um destino de botão deve abrir em nova aba (link externo).
 *
 * @param string $url URL or anchor.
 * @return bool
 */
function dantas_is_external_url($url)
{
    $url = trim((string) $url);
    if ('' === $url || '#' === $url[0] || '/' === $url[0]) {
        return false;
    }

    if (!preg_match('~^https?://~i', $url)) {
        return false;
    }

    $target_host = wp_parse_url($url, PHP_URL_HOST);
    $site_host   = wp_parse_url(home_url('/'), PHP_URL_HOST);

    if (!is_string($target_host) || '' === $target_host) {
        return false;
    }

    return strtolower($target_host) !== strtolower((string) $site_host);
}

/**
 * Retorna até duas iniciais para avatares tipográficos.
 *
 * @param string $name Nome completo.
 * @return string
 */
function dantas_name_initials($name)
{
    $words = preg_split('/\s+/u', trim((string) $name), -1, PREG_SPLIT_NO_EMPTY);
    if (!$words) {
        return '';
    }

    $first = $words[0];
    $last  = count($words) > 1 ? $words[count($words) - 1] : '';
    $slice = function ($word) {
        return function_exists('mb_substr') ? mb_substr($word, 0, 1, 'UTF-8') : substr($word, 0, 1);
    };

    $initials = $slice($first) . ($last ? $slice($last) : '');

    return function_exists('mb_strtoupper') ? mb_strtoupper($initials, 'UTF-8') : strtoupper($initials);
}

/**
 * URL do vídeo promocional (anexo do Personalizar ou arquivo do tema).
 *
 * @return string
 */
function dantas_promo_video_url()
{
    $attachment_id = (int) get_theme_mod('dantas_video', 0);
    if ($attachment_id > 0) {
        $url = wp_get_attachment_url($attachment_id);
        if (is_string($url) && '' !== $url) {
            return $url;
        }
    }

    $file = get_template_directory() . '/assets/video/promo.mp4';
    if (is_readable($file)) {
        return get_template_directory_uri() . '/assets/video/promo.mp4';
    }

    return '';
}

/**
 * Fonte do vídeo de fundo do hero (link ou anexo).
 *
 * @return array{type: string, src: string}|null
 */
function dantas_hero_video_source()
{
    $link = dantas_mod('dantas_hero_video_url', '');
    if ('' !== $link) {
        return dantas_parse_video_link($link);
    }

    $attachment_id = (int) get_theme_mod('dantas_hero_video', 0);
    if ($attachment_id > 0) {
        $url = wp_get_attachment_url($attachment_id);
        if (is_string($url) && '' !== $url) {
            return array(
                'type' => 'file',
                'src'  => $url,
            );
        }
    }

    return null;
}

/**
 * Imagem de fundo do hero (Personalizar ou foto padrão do tema).
 *
 * @return string
 */
function dantas_hero_image_url()
{
    $custom = dantas_mod('dantas_hero_bg', '');
    if ('' !== $custom) {
        return $custom;
    }

    $file = get_template_directory() . '/assets/img/hero.jpg';
    if (is_readable($file)) {
        return get_template_directory_uri() . '/assets/img/hero.jpg';
    }

    return '';
}

/**
 * Fonte do vídeo promocional: link, anexo ou arquivo do tema.
 *
 * @return array{type: string, src: string}|null
 */
function dantas_promo_video_source()
{
    $link = dantas_mod('dantas_video_url', '');
    if ('' !== $link) {
        return dantas_parse_video_link($link, false);
    }

    $file_url = dantas_promo_video_url();
    if ('' === $file_url) {
        return null;
    }

    return array(
        'type'     => 'file',
        'provider' => 'file',
        'src'      => $file_url,
    );
}

/**
 * Interpreta YouTube, Vimeo ou arquivo direto.
 *
 * @param string $url        Video URL.
 * @param bool   $background Se true, configura embed como vídeo de fundo mudo.
 * @return array{type: string, provider: string, src: string}|null
 */
function dantas_parse_video_link($url, $background = true)
{
    $url = trim($url);
    if ('' === $url) {
        return null;
    }

    if (preg_match('~(?:youtu\.be/|youtube(?:-nocookie)?\.com/(?:watch\?(?:.*&)?v=|embed/|shorts/))([A-Za-z0-9_-]{6,})~', $url, $match)) {
        $id       = $match[1];
        $autoplay = $background ? '1' : '0';
        $mute     = $background ? '1' : '0';

        return array(
            'type'     => 'embed',
            'provider' => 'youtube',
            'src'      => 'https://www.youtube.com/embed/' . rawurlencode($id) . '?autoplay=' . $autoplay . '&mute=' . $mute . '&loop=1&playlist=' . rawurlencode($id) . '&controls=0&disablekb=1&fs=0&rel=0&modestbranding=1&iv_load_policy=3&playsinline=1&enablejsapi=1',
        );
    }

    if (preg_match('~vimeo\.com/(?:video/)?(\d+)~', $url, $match)) {
        $id    = $match[1];
        $query = $background
            ? 'autoplay=1&muted=1&loop=1&background=1&controls=0&title=0&byline=0&portrait=0'
            : 'autoplay=0&muted=0&loop=1&controls=0&title=0&byline=0&portrait=0&dnt=1&api=1';

        return array(
            'type'     => 'embed',
            'provider' => 'vimeo',
            'src'      => 'https://player.vimeo.com/video/' . rawurlencode($id) . '?' . $query,
        );
    }

    return array(
        'type'     => 'file',
        'provider' => 'file',
        'src'      => $url,
    );
}

/**
 * Link do WhatsApp (wa.me) com mensagem padrão.
 *
 * @param string $message Optional prefilled message.
 * @return string
 */
function dantas_whatsapp_link($message = '')
{
    $raw = dantas_mod('dantas_whatsapp', '11999999999');
    $num = preg_replace('/\D+/', '', $raw);

    if ('' === $num) {
        $num = '11999999999';
    }

    if (0 !== strpos($num, '55')) {
        $num = '55' . $num;
    }

    if ('' === $message) {
        $message = 'Olá! Gostaria de um orçamento de energia solar com a Dantas Energia.';
    }

    return 'https://wa.me/' . $num . '?text=' . rawurlencode($message);
}

/**
 * URL da listagem do blog (página de posts).
 *
 * @return string
 */
function dantas_blog_url()
{
    $page_id = (int) get_option('page_for_posts');

    if ($page_id > 0) {
        return get_permalink($page_id);
    }

    return home_url('/blog/');
}

/**
 * URL da página com todos os cases.
 *
 * @return string
 */
function dantas_cases_url()
{
    $page = get_page_by_path('cases');

    if ($page instanceof WP_Post) {
        return get_permalink($page);
    }

    return home_url('/cases/');
}

/**
 * Valores padrão da seção de depoimentos.
 *
 * @return array{eyebrow: string, title: string, google_rating: string, google_count: string, google_url: string, items: array<int, array{text: string, name: string, meta: string, rating: int}>}
 */
function dantas_testimonials_defaults()
{
    return array(
        'eyebrow'        => __('Quem já gerou', 'dantasenergia'),
        'title'          => __('Depoimentos', 'dantasenergia'),
        'google_rating'  => '4.8',
        'google_count'   => '50',
        'google_url'     => '',
        'items'          => array(
            1 => array(
                'text'   => __('Em oito meses a conta da casa caiu de R$ 780 para menos de R$ 90. O projeto bateu com o que foi apresentado no orçamento.', 'dantasenergia'),
                'name'   => 'Marina Alves',
                'meta'   => __('Residencial · Campinas', 'dantasenergia'),
                'rating' => 5,
            ),
            2 => array(
                'text'   => __('Instalamos no galpão sem parar a operação. A equipe foi pontual e a homologação saiu no prazo combinado.', 'dantasenergia'),
                'name'   => 'Ricardo Dantas',
                'meta'   => __('Comercial · Interior de SP', 'dantasenergia'),
                'rating' => 5,
            ),
            3 => array(
                'text'   => __('O que pesou foi a clareza: simulação de geração, garantia e manutenção. Não senti que estavam empurrando kit maior do que eu precisava.', 'dantasenergia'),
                'name'   => 'Helena Costa',
                'meta'   => __('Rural · Minas Gerais', 'dantasenergia'),
                'rating' => 5,
            ),
            4 => array(
                'text'   => __('O monitoramento mostrou a geração no primeiro mês. Qualquer alerta a equipe resolveu no mesmo dia.', 'dantasenergia'),
                'name'   => 'Paulo Mendes',
                'meta'   => __('Indústria · Belém', 'dantasenergia'),
                'rating' => 5,
            ),
            5 => array(
                'text'   => __('A homologação saiu no prazo e a conta da fazenda caiu como a simulação previa.', 'dantasenergia'),
                'name'   => 'Luciana Ferreira',
                'meta'   => __('Agro · Paragominas', 'dantasenergia'),
                'rating' => 5,
            ),
            6 => array(
                'text'   => __('Do estudo ao pós-obra, o acompanhamento foi o que faltava nas outras propostas que recebemos.', 'dantasenergia'),
                'name'   => 'Carlos Nogueira',
                'meta'   => __('Comercial · Castanhal', 'dantasenergia'),
                'rating' => 5,
            ),
        ),
    );
}

/**
 * Seção de avaliações montada a partir de um shortcode (ex.: plugin de avaliações do Google).
 *
 * Retorna string vazia quando não há shortcode ou quando ele não é reconhecido
 * (plugin desativado), para não exibir o texto cru do shortcode no site.
 *
 * @return array{eyebrow: string, title: string, html: string}
 */
function dantas_reviews()
{
    $defaults  = dantas_testimonials_defaults();
    $shortcode = trim((string) get_theme_mod('dantas_reviews_shortcode', ''));
    $html      = '';

    if ('' !== $shortcode) {
        $rendered = trim(do_shortcode($shortcode));
        if ('' !== $rendered && $rendered !== $shortcode) {
            $html = $rendered;
        }
    }

    return array(
        'eyebrow' => dantas_mod('dantas_testimonials_eyebrow', $defaults['eyebrow']),
        'title'   => dantas_mod('dantas_testimonials_title', $defaults['title']),
        'html'    => $html,
    );
}

/**
 * Depoimentos visíveis na landing (Personalizar ou padrões do tema).
 *
 * @return array<int, array{text: string, name: string, company: string, avatar: string, initials: string, rating: int}>
 */
function dantas_testimonials()
{
    $defaults = dantas_testimonials_defaults();
    $items    = array();

    for ($i = 1; $i <= DANTAS_TESTIMONIALS_MAX; $i++) {
        $base = isset($defaults['items'][$i]) ? $defaults['items'][$i] : array(
            'text'   => '',
            'name'   => '',
            'meta'   => '',
            'rating' => 5,
        );

        $text = dantas_mod('dantas_testimonial_' . $i . '_text', $base['text']);
        $name = dantas_mod('dantas_testimonial_' . $i . '_name', $base['name']);
        if ('' === $text) {
            continue;
        }

        $items[] = array(
            'text'     => $text,
            'name'     => $name,
            'company'  => dantas_mod('dantas_testimonial_' . $i . '_meta', $base['meta']),
            'avatar'   => dantas_mod('dantas_testimonial_' . $i . '_avatar', ''),
            'initials' => dantas_name_initials($name),
            'rating'   => dantas_sanitize_star_rating(dantas_mod('dantas_testimonial_' . $i . '_rating', (string) $base['rating'])),
        );
    }

    return $items;
}

/**
 * Nota de 1 a 5 para as estrelas do depoimento.
 *
 * @param mixed $value Valor bruto.
 * @return int
 */
function dantas_sanitize_star_rating($value)
{
    $rating = absint($value);
    if ($rating < 1) {
        return 5;
    }

    return min(5, $rating);
}

/**
 * Ícone colorido do Google (G).
 *
 * @param int $size Tamanho em pixels.
 * @return string
 */
function dantas_google_mark($size = 18)
{
    $size = max(12, absint($size));

    return '<svg class="google-g" width="' . esc_attr((string) $size) . '" height="' . esc_attr((string) $size) . '" viewBox="0 0 24 24" aria-hidden="true" focusable="false"><path fill="#4285F4" d="M22.56 12.25c0-.78-.07-1.53-.2-2.25H12v4.26h5.92c-.26 1.37-1.04 2.53-2.21 3.31v2.77h3.57c2.08-1.92 3.28-4.74 3.28-8.09z"/><path fill="#34A853" d="M12 23c2.97 0 5.46-.98 7.28-2.66l-3.57-2.77c-.98.66-2.23 1.06-3.71 1.06-2.86 0-5.29-1.93-6.16-4.53H2.18v2.84C3.99 20.53 7.7 23 12 23z"/><path fill="#FBBC05" d="M5.84 14.09c-.22-.66-.35-1.36-.35-2.09s.13-1.43.35-2.09V7.07H2.18C1.43 8.55 1 10.22 1 12s.43 3.45 1.18 4.93l2.85-2.22.81-.62z"/><path fill="#EA4335" d="M12 5.38c1.62 0 3.06.56 4.21 1.64l3.15-3.15C17.45 2.09 14.97 1 12 1 7.7 1 3.99 3.47 2.18 7.07l3.66 2.84c.87-2.6 3.3-4.53 6.16-4.53z"/></svg>';
}

/**
 * Estrelas do depoimento.
 *
 * @param int    $rating Nota de 1 a 5.
 * @param string $name   Nome do autor, para o rótulo acessível.
 * @return string
 */
function dantas_testimonial_stars_html($rating, $name = '')
{
    $rating = dantas_sanitize_star_rating($rating);
    $label  = $name
        ? sprintf(
            /* translators: 1: rating, 2: author name */
            __('%1$d de 5 estrelas, avaliação de %2$s', 'dantasenergia'),
            $rating,
            $name
        )
        : sprintf(
            /* translators: %d: rating */
            __('%d de 5 estrelas', 'dantasenergia'),
            $rating
        );

    $star = '<svg viewBox="0 0 24 24" aria-hidden="true" focusable="false"><path d="M12 2.6l2.47 5.01 5.53.8-4 3.9.94 5.5L12 15.9 7.06 17.81l.94-5.5-4-3.9 5.53-.8L12 2.6z"/></svg>';

    $html = '<span class="testimonial-stars" role="img" aria-label="' . esc_attr($label) . '">';
    for ($i = 1; $i <= 5; $i++) {
        $html .= '<span class="testimonial-star' . ($i <= $rating ? ' is-on' : '') . '">' . $star . '</span>';
    }
    $html .= '</span>';

    return $html;
}

/**
 * Valores padrão da seção de números.
 *
 * @return array<int, array{value: string, suffix: string, label: string}>
 */
function dantas_stats_defaults()
{
    return array(
        1 => array(
            'value'  => '9',
            'suffix' => 'Anos',
            'label'  => __('Experiência no Mercado', 'dantasenergia'),
        ),
        2 => array(
            'value'  => '4',
            'suffix' => 'milhões',
            'label'  => __('Por ano de Faturamento', 'dantasenergia'),
        ),
        3 => array(
            'value'  => '300',
            'suffix' => '',
            'label'  => __('Projetos Realizados', 'dantasenergia'),
        ),
        4 => array(
            'value'  => '10',
            'suffix' => 'mil',
            'label'  => __('Módulos em Operação', 'dantasenergia'),
        ),
    );
}

/**
 * Números da landing (Personalizar ou valores padrão do tema).
 *
 * @return array<int, array{value: string, count: string, suffix: string, display: string, label: string}>
 */
function dantas_stats()
{
    $defaults = dantas_stats_defaults();
    $stats    = array();

    for ($i = 1; $i <= 4; $i++) {
        $value = dantas_mod('dantas_stat_' . $i . '_value', $defaults[$i]['value']);
        if ('' === $value) {
            $value = $defaults[$i]['value'];
        }

        $suffix = dantas_mod('dantas_stat_' . $i . '_suffix', $defaults[$i]['suffix']);
        $label  = dantas_mod('dantas_stat_' . $i . '_label', $defaults[$i]['label']);
        if ('' === $label) {
            $label = $defaults[$i]['label'];
        }

        $count = $defaults[$i]['value'];
        if (preg_match('/\d+(?:[.,]\d+)?/', $value, $matches)) {
            $count = str_replace(',', '.', $matches[0]);
        }

        $suffix_attr = '' === $suffix ? '' : ' ' . $suffix;

        $stats[] = array(
            'value'   => $value,
            'count'   => $count,
            'suffix'  => $suffix_attr,
            'display' => trim($value . $suffix_attr),
            'label'   => $label,
        );
    }

    return $stats;
}

/**
 * Textos e ícones padrão da seção de serviços.
 *
 * @return array{eyebrow: string, title: string, lead: string, cards: array<int, array{title: string, copy: string, icon: string}>}
 */
function dantas_services_defaults()
{
    return array(
        'eyebrow' => __('O que fazemos', 'dantasenergia'),
        'title'   => __('Soluções de energia solar sob medida', 'dantasenergia'),
        'lead'    => __('Do diagnóstico ao monitoramento, cuidamos de cada etapa para o sistema render o máximo no seu telhado ou no seu negócio.', 'dantasenergia'),
        'cards'   => array(
            1 => array(
                'title' => __('Empresas (Comércio e B2B)', 'dantasenergia'),
                'copy'  => __('Soluções corporativas focadas em transformar a economia de energia em lucro, sem comprometer o caixa da empresa.', 'dantasenergia'),
                'icon'  => '<svg width="26" height="26" viewBox="0 0 24 24" fill="none"><path d="M4 20V8l4-2 4 3V8l4-2 4 2v12H4z" stroke="currentColor" stroke-width="1.7" stroke-linejoin="round"/><path d="M9 20v-5h6v5M8 11h.01M12 11h.01M16 11h.01M8 14.5h.01M16 14.5h.01" stroke="currentColor" stroke-width="1.7" stroke-linecap="round"/></svg>',
            ),
            2 => array(
                'title' => __('Indústria', 'dantasenergia'),
                'copy'  => __('Projetos fotovoltaicos de grande porte voltados para o setor industrial.', 'dantasenergia'),
                'icon'  => '<svg width="26" height="26" viewBox="0 0 24 24" fill="none"><path d="M3 20h18M5 20V11l4 2.5V10l4 3V8h6v12" stroke="currentColor" stroke-width="1.7" stroke-linejoin="round"/><path d="M16.5 11.5h2M16.5 14.5h2M16.5 17.5h2" stroke="currentColor" stroke-width="1.7" stroke-linecap="round"/></svg>',
            ),
            3 => array(
                'title' => __('Agro (Zonas Rurais)', 'dantasenergia'),
                'copy'  => __('Fornecimento de fontes limpas e renováveis para fazendas e propriedades rurais, gerando rentabilidade e preservando o meio ambiente.', 'dantasenergia'),
                'icon'  => '<svg width="26" height="26" viewBox="0 0 24 24" fill="none"><circle cx="8" cy="7.5" r="2.4" stroke="currentColor" stroke-width="1.7"/><path d="M8 3.5v1M8 10.5v1M4.4 7.5h1M10.6 7.5h1M5.3 4.8l.7.7M10 10l.7.7M5.3 10.2l.7-.7M10 5.5l.7-.7" stroke="currentColor" stroke-width="1.7" stroke-linecap="round"/><path d="M12 20c0-5 2.4-9 8-9 0 6.2-3.6 9-8 9z" stroke="currentColor" stroke-width="1.7" stroke-linejoin="round"/><path d="M12 20V12" stroke="currentColor" stroke-width="1.7" stroke-linecap="round"/></svg>',
            ),
            4 => array(
                'title' => __('Residências', 'dantasenergia'),
                'copy'  => __('Sistemas voltados para a redução da conta de luz, sustentabilidade e valorização do imóvel.', 'dantasenergia'),
                'icon'  => '<svg width="26" height="26" viewBox="0 0 24 24" fill="none"><path d="M4 20V10.5L12 4l8 6.5V20H4z" stroke="currentColor" stroke-width="1.7" stroke-linejoin="round"/><path d="M9.5 20v-6h5v6" stroke="currentColor" stroke-width="1.7" stroke-linejoin="round"/><path d="M8 11.5l8-4" stroke="currentColor" stroke-width="1.7" stroke-linecap="round"/></svg>',
            ),
            5 => array(
                'title' => __('Público e Investidores', 'dantasenergia'),
                'copy'  => __('Atendimento a demandas do setor público, investidores focados em geração de energia, e clientes do mercado livre.', 'dantasenergia'),
                'icon'  => '<svg width="26" height="26" viewBox="0 0 24 24" fill="none"><path d="M5 20V9h14v11M4 20h16" stroke="currentColor" stroke-width="1.7" stroke-linejoin="round"/><path d="M8 9V5.8L12 3.5 16 5.8V9M9.5 20v-6h5v6" stroke="currentColor" stroke-width="1.7" stroke-linejoin="round"/><path d="M8 13h.01M12 13h.01M16 13h.01M8 16h.01M16 16h.01" stroke="currentColor" stroke-width="1.7" stroke-linecap="round"/></svg>',
            ),
            6 => array(
                'title' => __('Fazendas Fotovoltaicas', 'dantasenergia'),
                'copy'  => __('Implementação de usinas para geração de energia compartilhada, permitindo a rentabilização através de locação de créditos.', 'dantasenergia'),
                'icon'  => '<svg width="26" height="26" viewBox="0 0 24 24" fill="none"><path d="M12 3.5v2M8.8 5.2l.9.9M15.2 5.2l-.9.9" stroke="currentColor" stroke-width="1.7" stroke-linecap="round"/><circle cx="12" cy="8.2" r="2" stroke="currentColor" stroke-width="1.7"/><path d="M4 14.5l4-2.5h8l4 2.5V20H4v-5.5z" stroke="currentColor" stroke-width="1.7" stroke-linejoin="round"/><path d="M12 12v6M8 20v-6.2M16 20v-6.2" stroke="currentColor" stroke-width="1.7" stroke-linecap="round"/></svg>',
            ),
        ),
    );
}

/**
 * Conteúdo editável da seção de serviços.
 *
 * @return array{eyebrow: string, title: string, lead: string, cards: array<int, array{index: string, id: string, title: string, copy: string, icon_src: string, icon_svg: string}>}
 */
function dantas_services()
{
    $defaults = dantas_services_defaults();
    $copy     = array();

    foreach (array('eyebrow', 'title', 'lead') as $key) {
        $value = dantas_mod('dantas_services_' . $key, $defaults[$key]);
        $copy[$key] = ('' === $value && 'title' === $key) ? $defaults[$key] : $value;
    }

    $cards = array();
    for ($i = 1; $i <= 6; $i++) {
        $title = dantas_mod('dantas_service_' . $i . '_title', $defaults['cards'][$i]['title']);
        if ('' === $title) {
            $title = $defaults['cards'][$i]['title'];
        }

        $text = dantas_mod('dantas_service_' . $i . '_copy', $defaults['cards'][$i]['copy']);
        if ('' === $text) {
            $text = $defaults['cards'][$i]['copy'];
        }

        $cards[] = array(
            'index'    => sprintf('%02d', $i),
            'id'       => 'service-desc-' . $i,
            'title'    => $title,
            'copy'     => $text,
            'icon_src' => dantas_mod('dantas_service_' . $i . '_icon', ''),
            'icon_svg' => $defaults['cards'][$i]['icon'],
        );
    }

    $copy['cards'] = $cards;

    return $copy;
}

/**
 * Textos e ícones padrão da seção Como funciona.
 *
 * @return array{eyebrow: string, title: string, lead: string, hint: string, steps: array<int, array{title: string, short: string, text: string, points: array<int, string>, icon: string}>}
 */
function dantas_process_defaults()
{
    return array(
        'eyebrow' => __('O processo', 'dantasenergia'),
        'title'   => __('Como funciona', 'dantasenergia'),
        'lead'    => __('Cinco etapas ligadas, do estudo do seu local até a usina gerando e sendo acompanhada.', 'dantasenergia'),
        'hint'    => __('Selecione uma etapa para seguir o fluxo do projeto.', 'dantasenergia'),
        'steps'   => array(
            1 => array(
                'title'  => __('Estudo de Viabilidade', 'dantasenergia'),
                'short'  => __('Viabilidade', 'dantasenergia'),
                'text'   => __('Antes de desenhar qualquer projeto, avaliamos as condições reais do local: análise de sombreamento, adequação da medição, disponibilidade de área, distância até o ponto de conexão, análise estrutural do telhado e definição do tipo de fixação ideal. É aqui que garantimos que o sistema vai gerar o que promete.', 'dantasenergia'),
                'points' => array(
                    __('Análise de sombreamento', 'dantasenergia'),
                    __('Adequação da medição', 'dantasenergia'),
                    __('Disponibilidade de área', 'dantasenergia'),
                    __('Ponto de conexão', 'dantasenergia'),
                    __('Análise estrutural', 'dantasenergia'),
                    __('Tipo de fixação', 'dantasenergia'),
                ),
                'icon'   => '<svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="11" cy="11" r="7"/><path d="M20 20l-3.5-3.5"/><path d="M8 11h6M11 8v6"/></svg>',
            ),
            2 => array(
                'title'  => __('Projeto e Homologação', 'dantasenergia'),
                'short'  => __('Projeto', 'dantasenergia'),
                'text'   => __('Definimos o arranjo com melhor performance para o seu caso, dimensionamos cabos, proteções e eletrodutos, elaboramos o detalhamento técnico completo das instalações e cuidamos de toda a documentação enviada à distribuidora de energia — incluindo consultoria técnica sobre inversão de fluxo e eventuais obras necessárias.', 'dantasenergia'),
                'points' => array(
                    __('Arranjo de performance', 'dantasenergia'),
                    __('Cabos e proteções', 'dantasenergia'),
                    __('Detalhamento técnico', 'dantasenergia'),
                    __('Documentação à distribuidora', 'dantasenergia'),
                    __('Inversão de fluxo', 'dantasenergia'),
                ),
                'icon'   => '<svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M14 3v4a1 1 0 0 0 1 1h4"/><path d="M5 5a2 2 0 0 1 2-2h8l5 5v12a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V5z"/><path d="M8 13h8M8 17h5"/></svg>',
            ),
            3 => array(
                'title'  => __('Fornecimento de Equipamentos', 'dantasenergia'),
                'short'  => __('Equipamentos', 'dantasenergia'),
                'text'   => __('Trabalhamos apenas com equipamentos que passam pelos critérios mais rígidos do mercado: fabricantes classificados como Tier 1 pela Bloomberg, aprovados no ranking Top Performer da PVEL, reconhecidos pela RETC e bem posicionados na pirâmide de bancabilidade da PV ModuleTech. Não é sobre comprar o painel mais barato — é sobre comprar o painel que vai continuar gerando energia daqui a 20 anos.', 'dantasenergia'),
                'points' => array(
                    __('Bloomberg Tier 1', 'dantasenergia'),
                    __('Top Performer PVEL', 'dantasenergia'),
                    __('Reconhecimento RETC', 'dantasenergia'),
                    __('Bancabilidade PV ModuleTech', 'dantasenergia'),
                ),
                'icon'   => '<svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="3" y="5" width="18" height="14" rx="1.5"/><path d="M3 12h18M9 5v14M15 5v14"/></svg>',
            ),
            4 => array(
                'title'  => __('Instalação e Comissionamento', 'dantasenergia'),
                'short'  => __('Instalação', 'dantasenergia'),
                'text'   => __('A obra é gerenciada por uma equipe de engenharia e executada por técnicos certificados, com foco total na qualidade do acabamento. Todas as vedações são feitas em dupla ou tripla camada — porque infiltração é um dos problemas mais comuns (e mais evitáveis) em instalações mal-feitas.', 'dantasenergia'),
                'points' => array(
                    __('Engenharia na obra', 'dantasenergia'),
                    __('Técnicos certificados', 'dantasenergia'),
                    __('Vedação em camadas', 'dantasenergia'),
                    __('Qualidade de acabamento', 'dantasenergia'),
                ),
                'icon'   => '<svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M14.7 6.3a5 5 0 0 1 3 8.2L12 20.2 6.3 14.5a5 5 0 0 1 8.4-8.2z"/><path d="M11.5 8.5l4 4"/></svg>',
            ),
            5 => array(
                'title'  => __('Gestão e Monitoramento', 'dantasenergia'),
                'short'  => __('Monitoramento', 'dantasenergia'),
                'text'   => __('Depois que a usina liga, o trabalho continua: manutenção preventiva e corretiva, revisão de faturas junto à concessionária, relatórios mensais de geração, monitoramento contínuo de performance e gestão completa dos processos de garantia. Você recebe relatórios claros, com geração, economia e retorno financeiro acumulado — sem precisar entender de engenharia elétrica para saber se o seu sistema está entregando o que deveria.', 'dantasenergia'),
                'points' => array(
                    __('Manutenção preventiva', 'dantasenergia'),
                    __('Revisão de faturas', 'dantasenergia'),
                    __('Relatórios mensais', 'dantasenergia'),
                    __('Monitoramento de performance', 'dantasenergia'),
                    __('Gestão de garantias', 'dantasenergia'),
                ),
                'icon'   => '<svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="3" y="4" width="18" height="12" rx="2"/><path d="M8 20h8M12 16v4"/><path d="M7 12l3.2-3.2 2.3 2.3L17 7"/></svg>',
            ),
        ),
    );
}

/**
 * Quebra o campo de tags da etapa em uma lista.
 *
 * @param string               $raw      Texto com uma tag por linha.
 * @param array<int, string>   $defaults Lista padrão.
 * @return array<int, string>
 */
function dantas_process_parse_points($raw, $defaults)
{
    $raw = trim((string) $raw);
    if ('' === $raw) {
        return $defaults;
    }

    $points = array();
    foreach (preg_split('/\r\n|\r|\n/', $raw) as $line) {
        $line = trim($line);
        if ('' !== $line) {
            $points[] = $line;
        }
    }

    return $points ? $points : $defaults;
}

/**
 * Conteúdo editável da seção Como funciona.
 *
 * @return array{eyebrow: string, title: string, lead: string, hint: string, steps: array<int, array{num: string, title: string, short: string, text: string, points: array<int, string>, icon_src: string, icon_svg: string}>}
 */
function dantas_process()
{
    $defaults = dantas_process_defaults();
    $copy     = array();

    foreach (array('eyebrow', 'title', 'lead', 'hint') as $key) {
        $value = dantas_mod('dantas_process_' . $key, $defaults[$key]);
        $copy[$key] = ('' === $value && 'title' === $key) ? $defaults[$key] : $value;
    }

    $steps = array();
    for ($i = 1; $i <= 5; $i++) {
        $title = dantas_mod('dantas_process_step_' . $i . '_title', $defaults['steps'][$i]['title']);
        if ('' === $title) {
            $title = $defaults['steps'][$i]['title'];
        }

        $short = dantas_mod('dantas_process_step_' . $i . '_short', $defaults['steps'][$i]['short']);
        if ('' === $short) {
            $short = $defaults['steps'][$i]['short'];
        }

        $text = dantas_mod('dantas_process_step_' . $i . '_text', $defaults['steps'][$i]['text']);
        if ('' === $text) {
            $text = $defaults['steps'][$i]['text'];
        }

        $points_raw = dantas_mod('dantas_process_step_' . $i . '_points', implode("\n", $defaults['steps'][$i]['points']));

        $steps[] = array(
            'num'      => sprintf('%02d', $i),
            'title'    => $title,
            'short'    => $short,
            'text'     => $text,
            'points'   => dantas_process_parse_points($points_raw, $defaults['steps'][$i]['points']),
            'icon_src' => dantas_mod('dantas_process_step_' . $i . '_icon', ''),
            'icon_svg' => $defaults['steps'][$i]['icon'],
        );
    }

    $copy['steps'] = $steps;

    return $copy;
}

/**
 * Logos do grupo empresarial (somente os enviados no Personalizar).
 *
 * @return array<int, array{src: string, name: string}>
 */
function dantas_group_logos()
{
    $defaults = array(
        1 => 'Dantas Energia',
        2 => 'Grupo Dantas',
        3 => 'Dantas Engenharia',
    );
    $logos = array();

    for ($i = 1; $i <= 3; $i++) {
        $src = dantas_mod('dantas_group_logo_' . $i, '');
        if ('' === $src) {
            continue;
        }

        $name = dantas_mod('dantas_group_logo_' . $i . '_name', $defaults[$i]);
        if ('' === $name) {
            $name = $defaults[$i];
        }

        $logos[] = array(
            'src'  => $src,
            'name' => $name,
        );
    }

    return $logos;
}

/**
 * Cases da landing.
 *
 * @return array<int, array{src: string, photos: array<int, string>, media: array<int, array{type: string, src: string}>, company: string, service: string, tag: string, location: string, generation: string, savings: string, detail: string}>
 */
function dantas_cases()
{
    $defaults = array(
        1 => array(
            'company'    => 'Família Alves',
            'service'    => __('Residências', 'dantasenergia'),
            'tag'        => __('Painel solar', 'dantasenergia'),
            'location'   => 'Belém - PA',
            'generation' => '1.150 kWh/mês',
            'savings'    => '92% na conta',
            'detail'      => __('Projeto dimensionado para o perfil de consumo do cliente, reunindo estudo técnico, instalação segura e monitoramento contínuo para transformar geração de energia em economia todos os meses.', 'dantasenergia'),
        ),
        2 => array(
            'company'    => 'Distribuidora Campinas',
            'service'    => __('Empresas (Comércio e B2B)', 'dantasenergia'),
            'tag'        => __('Painel solar', 'dantasenergia'),
            'location'   => 'Castanhal - PA',
            'generation' => '5.800 kWh/mês',
            'savings'    => 'R$ 4.200/mês',
            'detail'      => __('Projeto dimensionado para o perfil de consumo do cliente, reunindo estudo técnico, instalação segura e monitoramento contínuo para transformar geração de energia em economia todos os meses.', 'dantasenergia'),
        ),
        3 => array(
            'company'    => 'Fazenda Santa Luzia',
            'service'    => __('Agro (Zonas Rurais)', 'dantasenergia'),
            'tag'        => __('Painel solar', 'dantasenergia'),
            'location'   => 'Paragominas - PA',
            'generation' => '9.200 kWh/mês',
            'savings'    => '88% na conta',
            'detail'      => __('Projeto dimensionado para o perfil de consumo do cliente, reunindo estudo técnico, instalação segura e monitoramento contínuo para transformar geração de energia em economia todos os meses.', 'dantasenergia'),
        ),
    );
    $cases = array();

    for ($i = 1; $i <= DANTAS_CASES_MAX; $i++) {
        $base = isset($defaults[$i]) ? $defaults[$i] : array(
            'company'    => '',
            'service'    => __('Residências', 'dantasenergia'),
            'tag'        => __('Painel solar', 'dantasenergia'),
            'location'   => '',
            'generation' => '',
            'savings'    => '',
            'detail'      => __('Projeto dimensionado para o perfil de consumo do cliente, reunindo estudo técnico, instalação segura e monitoramento contínuo para transformar geração de energia em economia todos os meses.', 'dantasenergia'),
        );

        $src = dantas_mod('dantas_case_' . $i . '_image', '');
        if ('' === $src) {
            if (!isset($defaults[$i])) {
                continue;
            }
            $src = get_template_directory_uri() . '/assets/img/case-' . $i . '.svg';
        }

        $photos = array($src);
        $media  = array(
            array(
                'type' => 'image',
                'src'  => $src,
            ),
        );
        for ($photo = 2; $photo <= DANTAS_CASE_EXTRA_PHOTOS + 1; $photo++) {
            $extra = dantas_mod('dantas_case_' . $i . '_image_' . $photo, '');
            if ('' !== $extra) {
                $photos[] = $extra;
                $media[]  = array(
                    'type' => 'image',
                    'src'  => $extra,
                );
            }
        }

        $company = dantas_mod('dantas_case_' . $i . '_company', $base['company']);
        if ('' === $company) {
            $company = '' !== $base['company'] ? $base['company'] : sprintf(/* translators: %d: case number */ __('Projeto %d', 'dantasenergia'), $i);
        }

        $service = dantas_mod('dantas_case_' . $i . '_service', $base['service']);
        if ('' === $service) {
            $service = $base['service'];
        }

        $generation = dantas_mod('dantas_case_' . $i . '_generation', $base['generation']);
        if ('' === $generation) {
            $generation = $base['generation'];
        }

        $savings = dantas_mod('dantas_case_' . $i . '_savings', $base['savings']);
        if ('' === $savings) {
            $savings = $base['savings'];
        }

        $detail = dantas_mod('dantas_case_' . $i . '_detail', $base['detail']);
        if ('' === $detail) {
            $detail = $base['detail'];
        }

        $raw_order = get_theme_mod('dantas_case_' . $i . '_order', '');
        $order     = '' === $raw_order || !is_numeric($raw_order) ? $i : absint($raw_order);

        $cases[] = array(
            'slot'       => $i,
            'order'      => $order,
            'src'        => $src,
            'photos'     => $photos,
            'media'      => $media,
            'company'    => $company,
            'service'    => $service,
            'tag'        => dantas_mod('dantas_case_' . $i . '_tag', $base['tag']),
            'location'   => dantas_mod('dantas_case_' . $i . '_location', $base['location']),
            'generation' => $generation,
            'savings'    => $savings,
            'detail'     => $detail,
        );
    }

    usort($cases, function ($a, $b) {
        if ($a['order'] === $b['order']) {
            return $a['slot'] <=> $b['slot'];
        }

        return $a['order'] <=> $b['order'];
    });

    return $cases;
}

/**
 * Textos padrão da seção de monitoramento.
 *
 * @return array{eyebrow: string, live: string, title: string, text: string, cta: string, list_label: string, items: array<int, string>, slide_labels: array<int, string>, slide_alts: array<int, string>}
 */
function dantas_monitor_defaults()
{
    return array(
        'eyebrow'      => __('Monitoramento', 'dantasenergia'),
        'live'         => __('Ao vivo', 'dantasenergia'),
        'title'        => __('Sua usina não fica invisível depois que liga', 'dantasenergia'),
        'text'         => __('A instalação é só o começo. Toda usina Dantas Energia vem com acompanhamento contínuo de performance — para você saber, com dados reais e não com “achismo”, se o sistema está entregando o que foi contratado.', 'dantasenergia'),
        'cta'          => __('Quero acompanhar a minha usina', 'dantasenergia'),
        'list_label'   => __('O que você acompanha no seu painel', 'dantasenergia'),
        'items'        => array(
            1 => __('Geração de energia, dia a dia e mês a mês', 'dantasenergia'),
            2 => __('Desempenho da usina frente ao que foi contratado (%)', 'dantasenergia'),
            3 => __('Consumo total da unidade', 'dantasenergia'),
            4 => __('Economia gerada no período', 'dantasenergia'),
            5 => __('Valor faturado pela distribuidora', 'dantasenergia'),
            6 => __('Retorno financeiro do investimento, acumulado', 'dantasenergia'),
        ),
        'slide_labels' => array(
            1 => __('Computador', 'dantasenergia'),
            2 => __('Celular', 'dantasenergia'),
        ),
        'slide_alts'   => array(
            1 => __('Painel de monitoramento no computador', 'dantasenergia'),
            2 => __('Painel de monitoramento no celular', 'dantasenergia'),
        ),
    );
}

/**
 * Conteúdo editável da seção de monitoramento.
 *
 * @return array{eyebrow: string, live: string, title: string, text: string, cta: string, list_label: string}
 */
function dantas_monitor_copy()
{
    $defaults = dantas_monitor_defaults();
    $copy = array();

    foreach (array('eyebrow', 'live', 'title', 'text', 'cta', 'list_label') as $key) {
        $value = dantas_mod('dantas_monitor_' . $key, $defaults[$key]);
        $copy[$key] = '' === $value && 'live' !== $key && 'eyebrow' !== $key ? $defaults[$key] : $value;
    }

    return $copy;
}

/**
 * Itens da lista do painel de monitoramento.
 *
 * @return array<int, array{text: string, icon: string}>
 */
function dantas_monitor_metrics()
{
    $defaults = dantas_monitor_defaults();
    $icons = array(
        1 => '<svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="4"/><path d="M12 2v2M12 20v2M4.9 4.9l1.4 1.4M17.7 17.7l1.4 1.4M2 12h2M20 12h2M4.9 19.1l1.4-1.4M17.7 6.3l1.4-1.4"/></svg>',
        2 => '<svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M3 17l6-6 4 4 8-8"/><path d="M14 7h7v7"/></svg>',
        3 => '<svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M13 2L4 14h7l-1 8 9-12h-7l1-8z"/></svg>',
        4 => '<svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M12 3v18M8 7h5.5a3.5 3.5 0 0 1 0 7H8m0 0h6a3.5 3.5 0 0 1 0 7H8"/></svg>',
        5 => '<svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M8 7V5a1 1 0 0 1 1-1h10a1 1 0 0 1 1 1v12a1 1 0 0 1-1 1h-2"/><rect x="3" y="9" width="13" height="12" rx="1.5"/><path d="M7 13h5M7 17h3"/></svg>',
        6 => '<svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M4 19V9M10 19V5M16 19v-7M22 19H2"/></svg>',
    );
    $metrics = array();

    for ($i = 1; $i <= 6; $i++) {
        $text = dantas_mod('dantas_monitor_item_' . $i, $defaults['items'][$i]);
        if ('' === $text) {
            $text = $defaults['items'][$i];
        }

        $metrics[] = array(
            'text' => $text,
            'icon' => $icons[$i],
        );
    }

    return $metrics;
}

/**
 * Slides do painel de monitoramento (PNG do computador e do celular).
 *
 * @return array<int, array{src: string, alt: string, label: string}>
 */
function dantas_monitor_slides()
{
    $defaults = dantas_monitor_defaults();
    $slides = array();

    for ($i = 1; $i <= 2; $i++) {
        $src_key = 1 === $i ? 'dantas_monitor_image' : 'dantas_monitor_image_' . $i;
        $src = dantas_mod($src_key, '');
        if ('' === $src) {
            continue;
        }

        $label = dantas_mod('dantas_monitor_label_' . $i, $defaults['slide_labels'][$i]);
        if ('' === $label) {
            $label = $defaults['slide_labels'][$i];
        }

        $slides[] = array(
            'src'   => $src,
            'alt'   => $defaults['slide_alts'][$i],
            'label' => $label,
        );
    }

    return $slides;
}

/**
 * Textos padrão da seção de garantia e pós-venda.
 *
 * @return array{eyebrow: string, title: string, text_1: string, text_2: string, kicker: string, months: string, unit: string, card_title: string, card_text: string, after_kicker: string, after_title: string, points: array<int, string>}
 */
function dantas_warranty_defaults()
{
    return array(
        'eyebrow'      => __('Garantia e pós-venda', 'dantasenergia'),
        'title'        => __('Garantia que continua sendo garantia depois que a usina liga', 'dantasenergia'),
        'text_1'       => __('Sua instalação inclui 12 meses de garantia dedicados a manutenções e acompanhamento de eficiência — para você ter tranquilidade de que o sistema vai entregar performance impecável desde o primeiro dia.', 'dantasenergia'),
        'text_2'       => __('E porque acreditamos que solar não é “instalou e esqueceu”, seguimos com relatórios mensais e monitoramento ativo muito depois desse período.', 'dantasenergia'),
        'kicker'       => __('Incluso na instalação', 'dantasenergia'),
        'months'       => '12',
        'unit'         => __('meses', 'dantasenergia'),
        'card_title'   => __('Garantia dedicada', 'dantasenergia'),
        'card_text'    => __('Manutenções e acompanhamento de eficiência para o sistema entregar performance impecável desde o primeiro dia.', 'dantasenergia'),
        'after_kicker' => __('E continua', 'dantasenergia'),
        'after_title'  => __('Pós-venda que não some', 'dantasenergia'),
        'points'       => array(
            __('Relatórios mensais de geração', 'dantasenergia'),
            __('Monitoramento ativo de performance', 'dantasenergia'),
        ),
    );
}

/**
 * Conteúdo editável da seção de garantia e pós-venda.
 *
 * @return array{eyebrow: string, title: string, text_1: string, text_2: string, kicker: string, months: string, unit: string, card_title: string, card_text: string, after_kicker: string, after_title: string, points: array<int, string>}
 */
function dantas_warranty_copy()
{
    $defaults = dantas_warranty_defaults();
    $copy     = array();
    $optional = array('eyebrow', 'text_1', 'text_2', 'kicker', 'after_kicker');

    foreach (array('eyebrow', 'title', 'text_1', 'text_2', 'kicker', 'months', 'unit', 'card_title', 'card_text', 'after_kicker', 'after_title') as $key) {
        $value = dantas_mod('dantas_warranty_' . $key, $defaults[$key]);
        $copy[$key] = '' === $value && !in_array($key, $optional, true) ? $defaults[$key] : $value;
    }

    $points_raw     = dantas_mod('dantas_warranty_points', implode("\n", $defaults['points']));
    $copy['points'] = dantas_process_parse_points($points_raw, $defaults['points']);

    return $copy;
}

/**
 * Textos padrão da seção de financiamento.
 *
 * @return array{eyebrow: string, title: string, lead: string, cta: string}
 */
function dantas_finance_defaults()
{
    return array(
        'eyebrow' => __('Financiamento', 'dantasenergia'),
        'title'   => __('Seu projeto solar, do jeito que cabe no seu orçamento', 'dantasenergia'),
        'lead'    => __('Trabalhamos com opções de financiamento para viabilizar o seu projeto sem comprometer o seu caixa. Nossa equipe apresenta as melhores condições disponíveis para o seu perfil, para que o investimento comece a se pagar o quanto antes.', 'dantasenergia'),
        'cta'     => __('Quero saber as condições de financiamento', 'dantasenergia'),
    );
}

/**
 * Conteúdo editável da seção de financiamento.
 *
 * @return array{eyebrow: string, title: string, lead: string, cta: string}
 */
function dantas_finance_copy()
{
    $defaults = dantas_finance_defaults();
    $copy     = array();

    foreach (array('eyebrow', 'title', 'lead', 'cta') as $key) {
        $value = dantas_mod('dantas_finance_' . $key, $defaults[$key]);
        $copy[$key] = '' === $value && 'eyebrow' !== $key && 'lead' !== $key ? $defaults[$key] : $value;
    }

    return $copy;
}

/**
 * Logos dos bancos e financeiras parceiras (somente os enviados no Personalizar).
 *
 * @return array<int, array{src: string, name: string}>
 */
function dantas_bank_logos()
{
    $defaults = array(
        1 => 'Banco do Brasil',
        2 => 'Santander',
        3 => 'Bradesco',
        4 => 'Itaú',
        5 => 'Caixa',
        6 => 'BV',
        7 => 'Sicredi',
        8 => 'Sicoob',
        9 => 'Solfácil',
    );
    $logos = array();

    foreach ($defaults as $i => $name_default) {
        $src = dantas_mod('dantas_bank_logo_' . $i, '');
        if ('' === $src) {
            continue;
        }

        $name = dantas_mod('dantas_bank_logo_' . $i . '_name', $name_default);
        if ('' === $name) {
            $name = $name_default;
        }

        $logos[] = array(
            'src'  => $src,
            'name' => $name,
        );
    }

    return $logos;
}

/**
 * Logos de empresas que investiram em energia solar (somente os enviados no Personalizar).
 *
 * @return array<int, array{src: string, name: string}>
 */
function dantas_client_logos()
{
    $defaults = array(
        1 => 'Distribuidora Campinas',
        2 => 'Fazenda Santa Luzia',
        3 => 'Metalúrgica Vale Norte',
        4 => 'Agro Horizonte',
        5 => 'Construtora Aurora',
        6 => 'Mercado União',
        7 => 'Indústria Atlas',
        8 => 'Logística Leste',
    );
    $logos = array();

    for ($i = 1; $i <= DANTAS_CLIENT_LOGOS_MAX; $i++) {
        $src = dantas_mod('dantas_client_logo_' . $i, '');
        if ('' === $src) {
            continue;
        }

        $name_default = isset($defaults[$i])
            ? $defaults[$i]
            : sprintf(/* translators: %d: logo number */ __('Empresa %d', 'dantasenergia'), $i);
        $name = dantas_mod('dantas_client_logo_' . $i . '_name', $name_default);
        if ('' === $name) {
            $name = $name_default;
        }

        $logos[] = array(
            'src'  => $src,
            'name' => $name,
        );
    }

    return $logos;
}

/**
 * Textos padrão da seção Quem somos.
 *
 * @return array{eyebrow: string, title: string, text: string, quote: string, badge_value: string, badge_label: string, group_label: string}
 */
function dantas_about_defaults()
{
    return array(
        'eyebrow'     => __('Quem somos', 'dantasenergia'),
        'title'       => __('Sobre a Dantas Energia', 'dantasenergia'),
        'text'        => implode("\n\n", array(
            __('Atuamos com energia solar fotovoltaica desde 2017, entregando soluções para residências, empresas e propriedades rurais em todo o país. Fazemos parte do Grupo Dantas, um grupo empresarial consolidado — o que significa que, quando você contrata a Dantas Energia, não está apostando em uma empresa que pode desaparecer no meio do caminho. Está contratando uma estrutura que vai estar aqui daqui a 5, 10 ou 25 anos, honrando cada garantia que assina.', 'dantasenergia'),
            __('Não vendemos apenas placas solares. Vendemos um projeto de engenharia, uma instalação bem-feita e um acompanhamento que continua depois que o sistema liga.', 'dantasenergia'),
        )),
        'quote'       => __('Somos mais que energia solar. Somos confiabilidade.', 'dantasenergia'),
        'badge_value' => '2017',
        'badge_label' => __('Desde então no mercado', 'dantasenergia'),
        'group_label' => __('Parte do Grupo Dantas', 'dantasenergia'),
    );
}

/**
 * Conteúdo editável da seção Quem somos.
 *
 * @return array{eyebrow: string, title: string, text: string, paragraphs: array<int, string>, quote: string, badge_value: string, badge_label: string, group_label: string}
 */
function dantas_about_copy()
{
    $defaults = dantas_about_defaults();
    $copy     = array();
    $optional = array('eyebrow', 'quote', 'badge_value', 'badge_label', 'group_label');

    foreach (array('eyebrow', 'title', 'text', 'quote', 'badge_value', 'badge_label', 'group_label') as $key) {
        $value      = dantas_mod('dantas_about_' . $key, $defaults[$key]);
        $copy[$key] = '' === trim($value) && !in_array($key, $optional, true) ? $defaults[$key] : $value;
    }

    $lines = preg_split('/\r\n|\r|\n/', trim((string) $copy['text']));
    $copy['paragraphs'] = array_values(array_filter(array_map('trim', is_array($lines) ? $lines : array()), function ($line) {
        return '' !== $line;
    }));

    return $copy;
}

function dantas_fallback_menu($args = array())
{
    echo '<ul class="nav-list">';
    echo '<li><a href="' . esc_url(home_url('/#servicos')) . '">' . esc_html__('Serviços', 'dantasenergia') . '</a></li>';
    echo '<li><a href="' . esc_url(home_url('/#como-funciona')) . '">' . esc_html__('Como funciona', 'dantasenergia') . '</a></li>';
    echo '<li><a href="' . esc_url(home_url('/#financiamento')) . '">' . esc_html__('Financiamento', 'dantasenergia') . '</a></li>';
    echo '<li><a href="' . esc_url(home_url('/#garantia')) . '">' . esc_html__('Garantia', 'dantasenergia') . '</a></li>';
    echo '<li><a href="' . esc_url(home_url('/#quem-somos')) . '">' . esc_html__('Quem somos', 'dantasenergia') . '</a></li>';
    echo '<li><a href="' . esc_url(home_url('/#cases')) . '">' . esc_html__('Cases', 'dantasenergia') . '</a></li>';
    echo '<li><a href="' . esc_url(home_url('/#monitoramento')) . '">' . esc_html__('Monitoramento', 'dantasenergia') . '</a></li>';
    echo '<li><a href="' . esc_url(home_url('/#contato')) . '">' . esc_html__('Contato', 'dantasenergia') . '</a></li>';
    echo '</ul>';
}
