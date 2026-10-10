<?php
/**
 * Card de um case.
 *
 * @var array $args {
 *     @type array  $case      Dados do case.
 *     @type string $dialog_id ID do diálogo de detalhes.
 * }
 */

if (!isset($args['case'], $args['dialog_id']) || !is_array($args['case'])) {
    return;
}

$case           = $args['case'];
$case_dialog_id = $args['dialog_id'];
?>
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
                    <?php esc_html_e('Potência do Sistema', 'dantasenergia'); ?>
                </dt>
                <dd><?php echo esc_html($case['generation']); ?></dd>
            </div>
        </dl>
        <button class="case-card-open" type="button" aria-haspopup="dialog" aria-controls="<?php echo esc_attr($case_dialog_id); ?>" data-case-open="<?php echo esc_attr($case_dialog_id); ?>">
            <span><?php esc_html_e('Ver projeto completo', 'dantasenergia'); ?></span>
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12h14M13 6l6 6-6 6"/></svg>
        </button>
    </div>
</article>
