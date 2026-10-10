<?php
/**
 * Diálogo de detalhes de um case.
 *
 * @var array $args {
 *     @type array  $case      Dados do case.
 *     @type int    $index     Índice do case, começando em 0.
 *     @type string $dialog_id ID do diálogo.
 *     @type string $form_url  Destino do botão de orçamento.
 * }
 */

if (!isset($args['case'], $args['dialog_id']) || !is_array($args['case'])) {
    return;
}

$case           = $args['case'];
$case_number    = str_pad((string) ((int) $args['index'] + 1), 2, '0', STR_PAD_LEFT);
$case_dialog_id = $args['dialog_id'];
$case_title_id  = $case_dialog_id . '-title';
$form_url       = isset($args['form_url']) && '' !== $args['form_url'] ? $args['form_url'] : '#formulario';
$case_media = isset($case['media']) && is_array($case['media']) ? $case['media'] : array();
if (!$case_media) {
    $fallback_photos = isset($case['photos']) && is_array($case['photos']) ? $case['photos'] : array();
    if (!$fallback_photos && !empty($case['src'])) {
        $fallback_photos = array($case['src']);
    }
    foreach ($fallback_photos as $fallback_src) {
        if ('' !== $fallback_src) {
            $case_media[] = array(
                'type' => 'image',
                'src'  => $fallback_src,
            );
        }
    }
}
$case_media       = array_values($case_media);
$case_media_count = count($case_media);
$case_has_video   = false;
foreach ($case_media as $case_item) {
    if (isset($case_item['type']) && 'video' === $case_item['type']) {
        $case_has_video = true;
        break;
    }
}
$case_cover = $case_media ? $case_media[0]['src'] : '';
$case_alt   = $case['company'] . ' — ' . $case['service'];
?>
<dialog class="case-dialog" id="<?php echo esc_attr($case_dialog_id); ?>" aria-labelledby="<?php echo esc_attr($case_title_id); ?>">
    <div class="case-dialog-shell">
        <button class="case-dialog-close" type="button" data-case-close aria-label="<?php esc_attr_e('Fechar detalhes do projeto', 'dantasenergia'); ?>">
            <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true"><path d="M6 6l12 12M18 6 6 18"/></svg>
        </button>
        <figure class="case-dialog-media"<?php echo $case_media_count > 1 ? ' data-case-gallery' : ''; ?>>
            <img class="case-dialog-blur" data-case-gallery-blur src="<?php echo esc_url($case_cover); ?>" alt="" aria-hidden="true" width="800" height="560">
            <img class="case-dialog-photo" data-case-gallery-image src="<?php echo esc_url($case_cover); ?>" alt="<?php echo esc_attr($case_alt); ?>" width="800" height="560">
            <?php if ($case_has_video) : ?>
                <video class="case-dialog-video" data-case-gallery-video controls playsinline preload="none" hidden></video>
            <?php endif; ?>
            <?php if ($case_media_count > 1) : ?>
                <button class="case-dialog-gallery-nav case-dialog-gallery-prev" type="button" data-case-gallery-prev aria-label="<?php esc_attr_e('Anterior', 'dantasenergia'); ?>">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M15 6l-6 6 6 6"/></svg>
                </button>
                <button class="case-dialog-gallery-nav case-dialog-gallery-next" type="button" data-case-gallery-next aria-label="<?php esc_attr_e('Próximo', 'dantasenergia'); ?>">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M9 6l6 6-6 6"/></svg>
                </button>
                <div class="case-dialog-thumbs" role="tablist" aria-label="<?php esc_attr_e('Fotos e vídeos do projeto', 'dantasenergia'); ?>">
                    <?php
                    $photo_number = 0;
                    $video_number = 0;
                    foreach ($case_media as $media_index => $media_item) :
                        $is_video = isset($media_item['type']) && 'video' === $media_item['type'];
                        if ($is_video) {
                            $video_number++;
                            $thumb_label = sprintf(/* translators: %d: video number */ __('Vídeo %d', 'dantasenergia'), $video_number);
                        } else {
                            $photo_number++;
                            $thumb_label = sprintf(/* translators: %d: photo number */ __('Foto %d', 'dantasenergia'), $photo_number);
                        }
                        ?>
                        <button
                            type="button"
                            role="tab"
                            class="case-dialog-thumb<?php echo $is_video ? ' is-video' : ''; ?><?php echo 0 === $media_index ? ' is-active' : ''; ?>"
                            data-case-gallery-thumb
                            data-type="<?php echo esc_attr($is_video ? 'video' : 'image'); ?>"
                            data-src="<?php echo esc_url($media_item['src']); ?>"
                            aria-label="<?php echo esc_attr($thumb_label); ?>"
                            aria-selected="<?php echo 0 === $media_index ? 'true' : 'false'; ?>"
                        >
                            <?php if ($is_video) : ?>
                                <span class="case-dialog-thumb-play" aria-hidden="true">
                                    <svg width="18" height="18" viewBox="0 0 24 24" fill="currentColor"><path d="M8 5.5v13l11-6.5-11-6.5z"/></svg>
                                </span>
                            <?php else : ?>
                                <img src="<?php echo esc_url($media_item['src']); ?>" alt="" width="96" height="72" loading="lazy">
                            <?php endif; ?>
                        </button>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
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
                    <dt><?php esc_html_e('Potência do Sistema', 'dantasenergia'); ?></dt>
                    <dd><?php echo esc_html($case['generation']); ?></dd>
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
            <a class="btn btn-primary case-dialog-cta" href="<?php echo esc_url($form_url); ?>"><?php esc_html_e('Quero um projeto assim', 'dantasenergia'); ?></a>
        </div>
    </div>
</dialog>
