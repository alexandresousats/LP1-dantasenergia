<?php
/**
 * Formulário de contato via wp_mail (admin-post.php).
 */

if (!defined('ABSPATH')) {
    exit;
}

function dantas_handle_contact()
{
    $referer = wp_get_referer();
    if (!$referer) {
        $referer = home_url('/#formulario');
    }

    $redirect = function ($status) use ($referer) {
        $url = remove_query_arg('contato', $referer);
        $url = add_query_arg('contato', $status, $url);
        $url = preg_replace('/#.*$/', '', $url) . '#formulario';

        wp_safe_redirect($url);
        exit;
    };

    if (!isset($_POST['dantas_contact_nonce']) || !wp_verify_nonce(sanitize_text_field(wp_unslash($_POST['dantas_contact_nonce'])), 'dantas_contact')) {
        $redirect('erro');
    }

    // Honeypot: bots preenchem campos escondidos.
    if (!empty($_POST['dantas_hp'])) {
        $redirect('ok');
    }

    $nome          = isset($_POST['nome']) ? sanitize_text_field(wp_unslash($_POST['nome'])) : '';
    $email         = isset($_POST['email']) ? sanitize_email(wp_unslash($_POST['email'])) : '';
    $telefone      = isset($_POST['telefone']) ? sanitize_text_field(wp_unslash($_POST['telefone'])) : '';
    $cidade        = isset($_POST['cidade']) ? sanitize_text_field(wp_unslash($_POST['cidade'])) : '';
    $valor_energia = isset($_POST['valor_energia']) ? sanitize_text_field(wp_unslash($_POST['valor_energia'])) : '';
    $mensagem      = isset($_POST['mensagem']) ? sanitize_textarea_field(wp_unslash($_POST['mensagem'])) : '';

    if ('' === $nome || '' === $email || !is_email($email) || '' === $cidade || '' === $valor_energia || '' === $mensagem) {
        $redirect('invalido');
    }

    $to      = dantas_mod('dantas_email', get_option('admin_email'));
    $subject = sprintf('[%s] Novo contato de %s', wp_specialchars_decode(get_bloginfo('name'), ENT_QUOTES), $nome);

    $body  = '<p><strong>Nome:</strong> ' . esc_html($nome) . '</p>';
    $body .= '<p><strong>E-mail:</strong> ' . esc_html($email) . '</p>';
    $body .= '<p><strong>Telefone:</strong> ' . esc_html($telefone) . '</p>';
    $body .= '<p><strong>Cidade:</strong> ' . esc_html($cidade) . '</p>';
    $body .= '<p><strong>Valor de Energia hoje:</strong> ' . esc_html($valor_energia) . '</p>';
    $body .= '<p><strong>Mensagem:</strong><br>' . nl2br(esc_html($mensagem)) . '</p>';

    $headers = array(
        'Content-Type: text/html; charset=UTF-8',
        'Reply-To: ' . $nome . ' <' . $email . '>',
    );

    $sent = wp_mail($to, $subject, $body, $headers);

    $redirect($sent ? 'ok' : 'erro');
}
add_action('admin_post_nopriv_dantas_contact', 'dantas_handle_contact');
add_action('admin_post_dantas_contact', 'dantas_handle_contact');
