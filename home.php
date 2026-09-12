<?php
/**
 * Listagem do blog (página de posts).
 */

get_header();
?>

<main id="conteudo" class="page-main">
    <div class="container">
        <header class="blog-head">
            <p class="eyebrow"><?php esc_html_e('Conteúdo', 'dantasenergia'); ?></p>
            <h1><?php esc_html_e('Blog', 'dantasenergia'); ?></h1>
            <p class="section-lead"><?php esc_html_e('Dicas, projetos e novidades sobre energia solar.', 'dantasenergia'); ?></p>
        </header>

        <?php if (have_posts()) : ?>
            <div class="blog-grid">
                <?php while (have_posts()) : the_post(); ?>
                    <article <?php post_class('blog-card'); ?>>
                        <?php if (has_post_thumbnail()) : ?>
                            <a class="blog-card-media" href="<?php the_permalink(); ?>">
                                <?php the_post_thumbnail('large'); ?>
                            </a>
                        <?php endif; ?>
                        <div class="blog-card-body">
                            <time class="blog-meta" datetime="<?php echo esc_attr(get_the_date('c')); ?>"><?php echo esc_html(get_the_date()); ?></time>
                            <h2 class="blog-card-title"><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h2>
                            <p><?php echo esc_html(wp_trim_words(get_the_excerpt(), 28)); ?></p>
                            <a class="blog-more" href="<?php the_permalink(); ?>"><?php esc_html_e('Ler artigo', 'dantasenergia'); ?></a>
                        </div>
                    </article>
                <?php endwhile; ?>
            </div>
            <div class="blog-pagination">
                <?php
                the_posts_pagination(array(
                    'mid_size'  => 1,
                    'prev_text' => __('Anterior', 'dantasenergia'),
                    'next_text' => __('Próxima', 'dantasenergia'),
                ));
                ?>
            </div>
        <?php else : ?>
            <p class="blog-empty"><?php esc_html_e('Ainda não há posts publicados. No painel: Posts → Adicionar novo → Publicar (não deixar em rascunho).', 'dantasenergia'); ?></p>
        <?php endif; ?>
    </div>
</main>

<?php
get_footer();
