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
?>
<dialog class="case-dialog" id="<?php echo esc_attr($case_dialog_id); ?>" aria-labelledby="<?php echo esc_attr($case_title_id); ?>">
    <div class="case-dialog-shell">
        <button class="case-dialog-close" type="button" data-case-close aria-label="<?php esc_attr_e('Fechar detalhes do projeto', 'dantasenergia'); ?>">
            <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true"><path d="M6 6l12 12M18 6 6 18"/></svg>
        </button>
        <figure class="case-dialog-media">
            <img src="<?php echo esc_url($case['src']); ?>" alt="<?php echo esc_attr($case['company'] . ' — ' . $case['service']); ?>" width="800" height="560" loading="lazy">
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
