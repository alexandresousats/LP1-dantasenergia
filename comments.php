<?php
/**
 * Comentários do post.
 */

if (!defined('ABSPATH')) {
    exit;
}

if (post_password_required()) {
    return;
}
?>

<section id="comments" class="comments-area">
    <?php if (have_comments()) : ?>
        <h2 class="comments-title">
            <?php
            $count = get_comments_number();
            printf(
                esc_html(_n('%s comentário', '%s comentários', $count, 'dantasenergia')),
                esc_html(number_format_i18n($count))
            );
            ?>
        </h2>
        <ol class="comment-list">
            <?php
            wp_list_comments(array(
                'style'      => 'ol',
                'short_ping' => true,
                'avatar_size'=> 48,
            ));
            ?>
        </ol>
        <?php the_comments_pagination(); ?>
    <?php endif; ?>

    <?php if (!comments_open() && get_comments_number()) : ?>
        <p class="blog-empty"><?php esc_html_e('Comentários encerrados.', 'dantasenergia'); ?></p>
    <?php endif; ?>

    <?php
    comment_form(array(
        'title_reply'          => __('Deixe um comentário', 'dantasenergia'),
        'label_submit'         => __('Enviar comentário', 'dantasenergia'),
        'comment_notes_before' => '',
        'class_submit'         => 'btn btn-primary',
    ));
    ?>
</section>
