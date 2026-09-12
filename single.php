<?php
/**
 * Post individual.
 */

get_header();
?>

<main id="conteudo" class="page-main">
    <div class="container post-wrap">
        <?php while (have_posts()) : the_post(); ?>
            <article <?php post_class('post-article'); ?>>
                <p class="post-back">
                    <a href="<?php echo esc_url(dantas_blog_url()); ?>"><?php esc_html_e('← Voltar ao blog', 'dantasenergia'); ?></a>
                </p>
                <header class="post-head">
                    <time class="blog-meta" datetime="<?php echo esc_attr(get_the_date('c')); ?>"><?php echo esc_html(get_the_date()); ?></time>
                    <h1><?php the_title(); ?></h1>
                    <?php if (has_category()) : ?>
                        <p class="post-cats"><?php the_category(', '); ?></p>
                    <?php endif; ?>
                </header>
                <?php if (has_post_thumbnail()) : ?>
                    <figure class="post-hero-img">
                        <?php the_post_thumbnail('large'); ?>
                    </figure>
                <?php endif; ?>
                <div class="prose">
                    <?php
                    the_content();
                    wp_link_pages(array(
                        'before' => '<nav class="post-pages">' . esc_html__('Páginas:', 'dantasenergia') . ' ',
                        'after'  => '</nav>',
                    ));
                    ?>
                </div>
            </article>
            <?php
            if (comments_open() || get_comments_number()) {
                comments_template();
            }
            ?>
        <?php endwhile; ?>
    </div>
</main>

<?php
get_footer();
