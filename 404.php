<?php
/**
 * Página não encontrada.
 */

get_header();
?>

<main id="conteudo" class="page-main">
    <div class="container">
        <header class="blog-head">
            <p class="eyebrow"><?php esc_html_e('Erro 404', 'dantasenergia'); ?></p>
            <h1><?php esc_html_e('Página não encontrada', 'dantasenergia'); ?></h1>
            <p class="section-lead"><?php esc_html_e('Esse endereço não existe. Volte à home ou abra o blog.', 'dantasenergia'); ?></p>
        </header>
        <div class="hero-actions">
            <a class="btn btn-primary" href="<?php echo esc_url(home_url('/')); ?>"><?php esc_html_e('Ir para a home', 'dantasenergia'); ?></a>
            <a class="btn btn-ghost-dark" href="<?php echo esc_url(dantas_blog_url()); ?>"><?php esc_html_e('Ver o blog', 'dantasenergia'); ?></a>
        </div>
    </div>
</main>

<?php
get_footer();
