<?php
/**
 * Plugin Name: Dantas Contatos
 * Description: Recebe os envios do formulário de contato da Dantas Energia e organiza os leads com tags no painel.
 * Version: 1.1.0
 * Author: Dantas Energia
 * Text Domain: dantas-contatos
 * Requires at least: 6.0
 * Requires PHP: 7.4
 */

if (!defined('ABSPATH')) {
    exit;
}

define('DANTAS_CONTATOS_VERSION', '1.1.0');
define('DANTAS_CONTATOS_FILE', __FILE__);
define('DANTAS_CONTATOS_POST_TYPE', 'dantas_contato');
define('DANTAS_CONTATOS_TAXONOMY', 'dantas_contato_tag');

/**
 * Tags criadas na ativação. O admin pode incluir outras depois.
 *
 * @return string[]
 */
function dantas_contatos_default_tags()
{
    return array(
        'Novo',
        'Em atendimento',
        'Respondido',
        'Orçamento',
        'Fechado',
    );
}

/**
 * @return array<string, string>
 */
function dantas_contatos_caps()
{
    return array(
        'edit_post'              => 'manage_options',
        'read_post'              => 'manage_options',
        'delete_post'            => 'manage_options',
        'edit_posts'             => 'manage_options',
        'edit_others_posts'      => 'manage_options',
        'delete_posts'           => 'manage_options',
        'publish_posts'          => 'manage_options',
        'read_private_posts'     => 'manage_options',
        'delete_private_posts'   => 'manage_options',
        'delete_published_posts' => 'manage_options',
        'delete_others_posts'    => 'manage_options',
        'edit_private_posts'     => 'manage_options',
        'edit_published_posts'   => 'manage_options',
        'create_posts'           => 'do_not_allow',
    );
}

function dantas_contatos_register_post_type()
{
    register_post_type(DANTAS_CONTATOS_POST_TYPE, array(
        'labels'              => array(
            'name'               => __('Contatos', 'dantas-contatos'),
            'singular_name'      => __('Contato', 'dantas-contatos'),
            'menu_name'          => __('Contatos', 'dantas-contatos'),
            'all_items'          => __('Todos os contatos', 'dantas-contatos'),
            'edit_item'          => __('Contato', 'dantas-contatos'),
            'search_items'       => __('Buscar contatos', 'dantas-contatos'),
            'not_found'          => __('Nenhum contato encontrado.', 'dantas-contatos'),
            'not_found_in_trash' => __('Nenhum contato na lixeira.', 'dantas-contatos'),
        ),
        'public'              => false,
        'show_ui'             => true,
        'show_in_menu'        => true,
        'show_in_admin_bar'   => false,
        'show_in_rest'        => false,
        'publicly_queryable'  => false,
        'exclude_from_search' => true,
        'has_archive'         => false,
        'rewrite'             => false,
        'query_var'           => false,
        'menu_position'       => 26,
        'menu_icon'           => 'dashicons-email-alt',
        'capability_type'     => 'post',
        'capabilities'        => dantas_contatos_caps(),
        'map_meta_cap'        => false,
        'supports'            => array(),
    ));

    register_taxonomy(DANTAS_CONTATOS_TAXONOMY, DANTAS_CONTATOS_POST_TYPE, array(
        'labels'            => array(
            'name'          => __('Tags', 'dantas-contatos'),
            'singular_name' => __('Tag', 'dantas-contatos'),
            'menu_name'     => __('Tags', 'dantas-contatos'),
            'search_items'  => __('Buscar tags', 'dantas-contatos'),
            'all_items'     => __('Tags', 'dantas-contatos'),
            'edit_item'     => __('Editar tag', 'dantas-contatos'),
            'update_item'   => __('Atualizar tag', 'dantas-contatos'),
            'add_new_item'  => __('Adicionar tag', 'dantas-contatos'),
            'new_item_name' => __('Nome da nova tag', 'dantas-contatos'),
            'not_found'     => __('Nenhuma tag encontrada.', 'dantas-contatos'),
        ),
        'public'            => false,
        'show_ui'           => true,
        'show_admin_column' => false,
        'show_in_rest'      => false,
        'hierarchical'      => false,
        'rewrite'           => false,
        'query_var'         => false,
        'meta_box_cb'       => false,
        'capabilities'      => array(
            'manage_terms' => 'manage_options',
            'edit_terms'   => 'manage_options',
            'delete_terms' => 'manage_options',
            'assign_terms' => 'manage_options',
        ),
    ));
}
add_action('init', 'dantas_contatos_register_post_type');

function dantas_contatos_seed_tags()
{
    foreach (dantas_contatos_default_tags() as $name) {
        if (!term_exists($name, DANTAS_CONTATOS_TAXONOMY)) {
            wp_insert_term($name, DANTAS_CONTATOS_TAXONOMY);
        }
    }
}

function dantas_contatos_activate()
{
    dantas_contatos_register_post_type();
    dantas_contatos_seed_tags();
    update_option('dantas_contatos_version', DANTAS_CONTATOS_VERSION, false);
    flush_rewrite_rules();
}
register_activation_hook(DANTAS_CONTATOS_FILE, 'dantas_contatos_activate');

function dantas_contatos_deactivate()
{
    flush_rewrite_rules();
}
register_deactivation_hook(DANTAS_CONTATOS_FILE, 'dantas_contatos_deactivate');

/**
 * Marca a versão instalada quando os arquivos são substituídos no WordPress.
 * A 1.1.0 passa a gravar cidade e valor de energia como post meta; contatos antigos ficam sem esses campos.
 */
function dantas_contatos_maybe_upgrade()
{
    $installed = get_option('dantas_contatos_version', '0');
    if (version_compare((string) $installed, DANTAS_CONTATOS_VERSION, '>=')) {
        return;
    }

    update_option('dantas_contatos_version', DANTAS_CONTATOS_VERSION, false);
}
add_action('plugins_loaded', 'dantas_contatos_maybe_upgrade');

/**
 * Grava o envio antes do tema enviar o e-mail e encerrar a requisição.
 */
function dantas_contatos_capture()
{
    if (!isset($_POST['dantas_contact_nonce']) || !wp_verify_nonce(sanitize_text_field(wp_unslash($_POST['dantas_contact_nonce'])), 'dantas_contact')) {
        return;
    }

    if (!empty($_POST['dantas_hp'])) {
        return;
    }

    $nome          = isset($_POST['nome']) ? sanitize_text_field(wp_unslash($_POST['nome'])) : '';
    $email         = isset($_POST['email']) ? sanitize_email(wp_unslash($_POST['email'])) : '';
    $telefone      = isset($_POST['telefone']) ? sanitize_text_field(wp_unslash($_POST['telefone'])) : '';
    $cidade        = isset($_POST['cidade']) ? sanitize_text_field(wp_unslash($_POST['cidade'])) : '';
    $valor_energia = isset($_POST['valor_energia']) ? sanitize_text_field(wp_unslash($_POST['valor_energia'])) : '';
    $mensagem      = isset($_POST['mensagem']) ? sanitize_textarea_field(wp_unslash($_POST['mensagem'])) : '';

    if ('' === $nome || '' === $email || !is_email($email) || '' === $cidade || '' === $valor_energia || '' === $mensagem) {
        return;
    }

    $post_id = wp_insert_post(array(
        'post_type'    => DANTAS_CONTATOS_POST_TYPE,
        'post_status'  => 'publish',
        'post_title'   => $nome,
        'post_content' => $mensagem,
    ), true);

    if (is_wp_error($post_id) || !$post_id) {
        return;
    }

    update_post_meta($post_id, '_dantas_email', $email);
    update_post_meta($post_id, '_dantas_telefone', $telefone);
    update_post_meta($post_id, '_dantas_cidade', $cidade);
    update_post_meta($post_id, '_dantas_valor_energia', $valor_energia);

    $term = get_term_by('name', 'Novo', DANTAS_CONTATOS_TAXONOMY);
    if (!$term || is_wp_error($term)) {
        dantas_contatos_seed_tags();
        $term = get_term_by('name', 'Novo', DANTAS_CONTATOS_TAXONOMY);
    }

    if ($term && !is_wp_error($term)) {
        wp_set_object_terms($post_id, array((int) $term->term_id), DANTAS_CONTATOS_TAXONOMY);
    }
}
add_action('admin_post_nopriv_dantas_contact', 'dantas_contatos_capture', 5);
add_action('admin_post_dantas_contact', 'dantas_contatos_capture', 5);

/**
 * Impede que salvar as tags apague o nome ou a mensagem enviados pelo visitante.
 *
 * @param array<string, mixed> $data
 * @param array<string, mixed> $postarr
 * @return array<string, mixed>
 */
function dantas_contatos_preserve_submission($data, $postarr)
{
    if (DANTAS_CONTATOS_POST_TYPE !== $data['post_type'] || empty($postarr['ID'])) {
        return $data;
    }

    $existing = get_post((int) $postarr['ID']);
    if (!$existing || DANTAS_CONTATOS_POST_TYPE !== $existing->post_type) {
        return $data;
    }

    $data['post_title']   = $existing->post_title;
    $data['post_content'] = $existing->post_content;
    $data['post_name']    = $existing->post_name;
    $data['post_status']  = 'publish';

    return $data;
}
add_filter('wp_insert_post_data', 'dantas_contatos_preserve_submission', 10, 2);

function dantas_contatos_admin_columns($columns)
{
    return array(
        'cb'               => isset($columns['cb']) ? $columns['cb'] : '<input type="checkbox" />',
        'date'             => __('Data', 'dantas-contatos'),
        'title'            => __('Nome', 'dantas-contatos'),
        'dantas_email'     => __('E-mail', 'dantas-contatos'),
        'dantas_telefone'  => __('Telefone', 'dantas-contatos'),
        'dantas_cidade'    => __('Cidade', 'dantas-contatos'),
        'dantas_valor'     => __('Valor de Energia hoje', 'dantas-contatos'),
        'dantas_mensagem'  => __('Mensagem', 'dantas-contatos'),
        'dantas_tags'      => __('Tags', 'dantas-contatos'),
    );
}
add_filter('manage_' . DANTAS_CONTATOS_POST_TYPE . '_posts_columns', 'dantas_contatos_admin_columns');

function dantas_contatos_admin_column($column, $post_id)
{
    if ('dantas_email' === $column) {
        $email = (string) get_post_meta($post_id, '_dantas_email', true);
        if ('' === $email) {
            echo '&mdash;';
            return;
        }
        echo '<a href="' . esc_url('mailto:' . $email) . '">' . esc_html($email) . '</a>';
        return;
    }

    if ('dantas_telefone' === $column) {
        $telefone = (string) get_post_meta($post_id, '_dantas_telefone', true);
        echo dantas_contatos_phone_link($telefone); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
        return;
    }

    if ('dantas_cidade' === $column) {
        echo dantas_contatos_plain($post_id, '_dantas_cidade'); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
        return;
    }

    if ('dantas_valor' === $column) {
        echo dantas_contatos_plain($post_id, '_dantas_valor_energia'); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
        return;
    }

    if ('dantas_mensagem' === $column) {
        $post = get_post($post_id);
        $text = $post ? wp_strip_all_tags($post->post_content) : '';
        echo '' === $text ? '&mdash;' : esc_html(wp_trim_words($text, 16, '…'));
        return;
    }

    if ('dantas_tags' === $column) {
        echo dantas_contatos_tag_pills($post_id); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
    }
}
add_action('manage_' . DANTAS_CONTATOS_POST_TYPE . '_posts_custom_column', 'dantas_contatos_admin_column', 10, 2);

/**
 * @param int    $post_id
 * @param string $meta_key
 */
function dantas_contatos_plain($post_id, $meta_key)
{
    $value = trim((string) get_post_meta($post_id, $meta_key, true));
    if ('' === $value) {
        return '&mdash;';
    }

    return esc_html($value);
}

/**
 * @param string $telefone
 */
function dantas_contatos_phone_link($telefone)
{
    $telefone = trim($telefone);
    if ('' === $telefone) {
        return '&mdash;';
    }

    $digits = preg_replace('/\D+/', '', $telefone);
    $digits = ltrim((string) $digits, '0');
    if ('' === $digits) {
        return esc_html($telefone);
    }

    if (strlen($digits) <= 11) {
        $digits = '55' . $digits;
    }

    $url = 'https://wa.me/' . $digits;

    return '<a href="' . esc_url($url) . '" target="_blank" rel="noopener noreferrer">' . esc_html($telefone) . '</a>';
}

/**
 * @param int $post_id
 */
function dantas_contatos_tag_pills($post_id)
{
    $terms = get_the_terms($post_id, DANTAS_CONTATOS_TAXONOMY);
    if (!$terms || is_wp_error($terms)) {
        return '&mdash;';
    }

    $html = '<span class="dantas-tags">';
    foreach ($terms as $term) {
        $url = add_query_arg(
            array(
                'post_type'                  => DANTAS_CONTATOS_POST_TYPE,
                DANTAS_CONTATOS_TAXONOMY     => $term->slug,
            ),
            admin_url('edit.php')
        );
        $html .= '<a class="dantas-tag dantas-tag--' . esc_attr($term->slug) . '" href="' . esc_url($url) . '">' . esc_html($term->name) . '</a>';
    }
    $html .= '</span>';

    return $html;
}

function dantas_contatos_tag_filter($post_type)
{
    if (DANTAS_CONTATOS_POST_TYPE !== $post_type) {
        return;
    }

    $selected = isset($_GET[DANTAS_CONTATOS_TAXONOMY]) ? sanitize_title(wp_unslash($_GET[DANTAS_CONTATOS_TAXONOMY])) : '';
    wp_dropdown_categories(array(
        'taxonomy'          => DANTAS_CONTATOS_TAXONOMY,
        'name'              => DANTAS_CONTATOS_TAXONOMY,
        'orderby'           => 'name',
        'show_option_all'   => __('Todas as tags', 'dantas-contatos'),
        'hide_empty'        => false,
        'hierarchical'      => false,
        'selected'          => $selected,
        'value_field'       => 'slug',
        'show_count'        => true,
    ));
}
add_action('restrict_manage_posts', 'dantas_contatos_tag_filter');

/**
 * @param WP_Query $query
 */
function dantas_contatos_admin_query($query)
{
    if (!is_admin() || !$query->is_main_query() || DANTAS_CONTATOS_POST_TYPE !== $query->get('post_type')) {
        return;
    }

    $slug = isset($_GET[DANTAS_CONTATOS_TAXONOMY]) ? sanitize_title(wp_unslash($_GET[DANTAS_CONTATOS_TAXONOMY])) : '';
    if ('' !== $slug && '0' !== $slug) {
        $query->set('tax_query', array(
            array(
                'taxonomy' => DANTAS_CONTATOS_TAXONOMY,
                'field'    => 'slug',
                'terms'    => $slug,
            ),
        ));
    }

    $search = $query->get('s');
    if (is_string($search) && '' !== $search) {
        $query->set('dantas_contato_search', $search);
        $query->set('s', '');
    }
}
add_action('pre_get_posts', 'dantas_contatos_admin_query');

/**
 * @param array<string, string> $clauses
 * @param WP_Query              $query
 * @return array<string, string>
 */
function dantas_contatos_search_clauses($clauses, $query)
{
    $search = $query->get('dantas_contato_search');
    if (!is_string($search) || '' === $search) {
        return $clauses;
    }

    global $wpdb;
    $like = '%' . $wpdb->esc_like($search) . '%';
    $clauses['join']  .= " LEFT JOIN {$wpdb->postmeta} AS dantas_contato_meta ON ({$wpdb->posts}.ID = dantas_contato_meta.post_id AND dantas_contato_meta.meta_key IN ('_dantas_email','_dantas_telefone','_dantas_cidade','_dantas_valor_energia')) ";
    $clauses['where'] .= $wpdb->prepare(" AND ({$wpdb->posts}.post_title LIKE %s OR dantas_contato_meta.meta_value LIKE %s) ", $like, $like);
    $clauses['groupby'] = "{$wpdb->posts}.ID";

    return $clauses;
}
add_filter('posts_clauses', 'dantas_contatos_search_clauses', 10, 2);

/**
 * @param string[] $actions
 * @param WP_Post  $post
 * @return string[]
 */
function dantas_contatos_row_actions($actions, $post)
{
    if (DANTAS_CONTATOS_POST_TYPE !== $post->post_type) {
        return $actions;
    }

    unset($actions['inline hide-if-no-js']);

    if (isset($actions['edit'])) {
        $actions['edit'] = sprintf(
            '<a href="%s" aria-label="%s">%s</a>',
            esc_url(get_edit_post_link($post->ID, 'raw')),
            esc_attr(sprintf(__('Ver contato de %s', 'dantas-contatos'), $post->post_title)),
            esc_html__('Ver', 'dantas-contatos')
        );
    }

    return $actions;
}
add_filter('post_row_actions', 'dantas_contatos_row_actions', 10, 2);

function dantas_contatos_admin_assets($hook)
{
    $screen = function_exists('get_current_screen') ? get_current_screen() : null;
    if (!$screen || DANTAS_CONTATOS_POST_TYPE !== $screen->post_type) {
        return;
    }

    wp_enqueue_style(
        'dantas-contatos-admin',
        plugins_url('assets/admin.css', DANTAS_CONTATOS_FILE),
        array(),
        DANTAS_CONTATOS_VERSION
    );
}
add_action('admin_enqueue_scripts', 'dantas_contatos_admin_assets');

function dantas_contatos_meta_boxes()
{
    remove_meta_box('slugdiv', DANTAS_CONTATOS_POST_TYPE, 'normal');

    add_meta_box(
        'dantas-contato-dados',
        __('Dados do contato', 'dantas-contatos'),
        'dantas_contatos_render_details',
        DANTAS_CONTATOS_POST_TYPE,
        'normal',
        'high'
    );

    add_meta_box(
        'dantas-contato-tags',
        __('Tags', 'dantas-contatos'),
        'dantas_contatos_render_tags',
        DANTAS_CONTATOS_POST_TYPE,
        'side',
        'high'
    );
}
add_action('add_meta_boxes', 'dantas_contatos_meta_boxes');

/**
 * @param WP_Post $post
 */
function dantas_contatos_render_details($post)
{
    $email    = (string) get_post_meta($post->ID, '_dantas_email', true);
    $telefone = (string) get_post_meta($post->ID, '_dantas_telefone', true);
    ?>
    <div class="dantas-contato-card">
        <dl class="dantas-contato-facts">
            <div>
                <dt><?php esc_html_e('Nome', 'dantas-contatos'); ?></dt>
                <dd><?php echo esc_html($post->post_title); ?></dd>
            </div>
            <div>
                <dt><?php esc_html_e('E-mail', 'dantas-contatos'); ?></dt>
                <dd>
                    <?php if ('' === $email) : ?>
                        &mdash;
                    <?php else : ?>
                        <a href="<?php echo esc_url('mailto:' . $email); ?>"><?php echo esc_html($email); ?></a>
                    <?php endif; ?>
                </dd>
            </div>
            <div>
                <dt><?php esc_html_e('Telefone', 'dantas-contatos'); ?></dt>
                <dd><?php echo dantas_contatos_phone_link($telefone); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></dd>
            </div>
            <div>
                <dt><?php esc_html_e('Cidade', 'dantas-contatos'); ?></dt>
                <dd><?php echo dantas_contatos_plain($post->ID, '_dantas_cidade'); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></dd>
            </div>
            <div>
                <dt><?php esc_html_e('Valor de Energia hoje', 'dantas-contatos'); ?></dt>
                <dd><?php echo dantas_contatos_plain($post->ID, '_dantas_valor_energia'); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></dd>
            </div>
            <div>
                <dt><?php esc_html_e('Recebido em', 'dantas-contatos'); ?></dt>
                <dd><?php echo esc_html(get_the_date('d/m/Y H:i', $post)); ?></dd>
            </div>
        </dl>
        <h3><?php esc_html_e('Mensagem', 'dantas-contatos'); ?></h3>
        <div class="dantas-contato-message"><?php echo wp_kses_post(wpautop(esc_html($post->post_content))); ?></div>
    </div>
    <?php
}

/**
 * @param WP_Post $post
 */
function dantas_contatos_render_tags($post)
{
    wp_nonce_field('dantas_contatos_tags', 'dantas_contatos_tags_nonce');

    $assigned = wp_get_object_terms($post->ID, DANTAS_CONTATOS_TAXONOMY, array('fields' => 'ids'));
    if (is_wp_error($assigned)) {
        $assigned = array();
    }
    $assigned = array_map('intval', $assigned);

    $terms = get_terms(array(
        'taxonomy'   => DANTAS_CONTATOS_TAXONOMY,
        'hide_empty' => false,
    ));

    echo '<p class="dantas-tags-help">' . esc_html__('Marque as tags deste contato.', 'dantas-contatos') . '</p>';

    if (!$terms || is_wp_error($terms)) {
        echo '<p>' . esc_html__('Nenhuma tag cadastrada.', 'dantas-contatos') . '</p>';
    } else {
        echo '<ul class="dantas-tag-choices">';
        foreach ($terms as $term) {
            echo '<li><label><input type="checkbox" name="dantas_contato_tags[]" value="' . esc_attr((string) $term->term_id) . '" ' . checked(in_array((int) $term->term_id, $assigned, true), true, false) . '> <span class="dantas-tag dantas-tag--' . esc_attr($term->slug) . '">' . esc_html($term->name) . '</span></label></li>';
        }
        echo '</ul>';
    }

    $manage = admin_url('edit-tags.php?taxonomy=' . DANTAS_CONTATOS_TAXONOMY . '&post_type=' . DANTAS_CONTATOS_POST_TYPE);
    echo '<p class="dantas-tags-manage"><a href="' . esc_url($manage) . '">' . esc_html__('Gerenciar tags', 'dantas-contatos') . '</a></p>';
    submit_button(__('Salvar tags', 'dantas-contatos'), 'primary', 'save', false);
}

/**
 * @param int $post_id
 */
function dantas_contatos_save_tags($post_id)
{
    if (defined('DOING_AUTOSAVE') && DOING_AUTOSAVE) {
        return;
    }

    if (!isset($_POST['dantas_contatos_tags_nonce']) || !wp_verify_nonce(sanitize_text_field(wp_unslash($_POST['dantas_contatos_tags_nonce'])), 'dantas_contatos_tags')) {
        return;
    }

    if (!current_user_can('manage_options')) {
        return;
    }

    $ids = isset($_POST['dantas_contato_tags']) ? array_map('intval', (array) wp_unslash($_POST['dantas_contato_tags'])) : array();
    $ids = array_values(array_filter($ids));

    wp_set_object_terms($post_id, $ids, DANTAS_CONTATOS_TAXONOMY);
}
add_action('save_post_' . DANTAS_CONTATOS_POST_TYPE, 'dantas_contatos_save_tags');

function dantas_contatos_admin_menu()
{
    remove_submenu_page(
        'edit.php?post_type=' . DANTAS_CONTATOS_POST_TYPE,
        'post-new.php?post_type=' . DANTAS_CONTATOS_POST_TYPE
    );
}
add_action('admin_menu', 'dantas_contatos_admin_menu', 99);
