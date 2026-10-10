<?php
/**
 * Garante página inicial + página de posts, para o blog listar em /blog/.
 */

if (!defined('ABSPATH')) {
    exit;
}

/**
 * Encontra ou cria uma página pelo slug.
 *
 * @param string $slug  Slug.
 * @param string $title Título se precisar criar.
 * @return int
 */
function dantas_find_or_create_page($slug, $title)
{
    $existing = get_page_by_path($slug);
    if ($existing instanceof WP_Post) {
        return (int) $existing->ID;
    }

    $created = wp_insert_post(
        array(
            'post_title'   => $title,
            'post_name'    => $slug,
            'post_status'  => 'publish',
            'post_type'    => 'page',
            'post_content' => '',
        ),
        true
    );

    if (is_wp_error($created)) {
        return 0;
    }

    return (int) $created;
}

function dantas_ensure_blog_pages()
{
    if (wp_installing()) {
        return;
    }

    $front_id = (int) get_option('page_on_front');
    $posts_id = (int) get_option('page_for_posts');
    $mode     = get_option('show_on_front');

    if ('page' === $mode && $front_id > 0 && $posts_id > 0 && $front_id !== $posts_id) {
        return;
    }

    if ($front_id <= 0) {
        $front_id = dantas_find_or_create_page('inicio', 'Início');
    }

    if ($posts_id <= 0) {
        $posts_id = dantas_find_or_create_page('blog', 'Blog');
    }

    if ($front_id <= 0 || $posts_id <= 0 || $front_id === $posts_id) {
        return;
    }

    $changed = false;

    if ('page' !== $mode) {
        update_option('show_on_front', 'page');
        $changed = true;
    }

    if ((int) get_option('page_on_front') !== $front_id) {
        update_option('page_on_front', $front_id);
        $changed = true;
    }

    if ((int) get_option('page_for_posts') !== $posts_id) {
        update_option('page_for_posts', $posts_id);
        $changed = true;
    }

    if ($changed) {
        flush_rewrite_rules(false);
    }
}
add_action('init', 'dantas_ensure_blog_pages', 40);

/**
 * Garante a página /cases/ com o template de listagem.
 */
function dantas_ensure_cases_page()
{
    if (wp_installing()) {
        return;
    }

    $existing = get_page_by_path('cases');

    if ($existing instanceof WP_Post) {
        if ('page-cases.php' !== get_page_template_slug($existing)) {
            update_post_meta($existing->ID, '_wp_page_template', 'page-cases.php');
        }
        return;
    }

    $page_id = dantas_find_or_create_page('cases', __('Cases', 'dantasenergia'));

    if ($page_id > 0) {
        update_post_meta($page_id, '_wp_page_template', 'page-cases.php');
    }
}
add_action('init', 'dantas_ensure_cases_page', 41);
