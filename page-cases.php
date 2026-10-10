<?php
/**
 * Página com todos os cases.
 *
 * Template Name: Cases
 */

get_header();

$cases    = dantas_cases();
$form_url = home_url('/#formulario');
?>

<main id="conteudo" class="page-main cases-page">
    <div class="container">
        <a class="cases-page-back" href="<?php echo esc_url(home_url('/#cases')); ?>">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M15 6l-6 6 6 6"/></svg>
            <?php esc_html_e('Voltar para a home', 'dantasenergia'); ?>
        </a>
        <header class="cases-page-head">
            <div>
                <p class="eyebrow"><?php esc_html_e('Projetos', 'dantasenergia'); ?></p>
                <h1><?php esc_html_e('Todos os cases', 'dantasenergia'); ?></h1>
            </div>
            <p class="section-lead"><?php esc_html_e('Conheça instalações feitas para diferentes perfis de consumo — da casa ao campo.', 'dantasenergia'); ?></p>
        </header>

        <?php if ($cases) : ?>
            <div class="cases-archive-grid">
                <?php foreach ($cases as $i => $case) : ?>
                    <?php
                    get_template_part(
                        'template-parts/case',
                        'card',
                        array(
                            'case'      => $case,
                            'dialog_id' => 'case-dialog-' . ($i + 1),
                        )
                    );
                    ?>
                <?php endforeach; ?>
            </div>

            <?php foreach ($cases as $i => $case) : ?>
                <?php
                get_template_part(
                    'template-parts/case',
                    'dialog',
                    array(
                        'case'      => $case,
                        'index'     => $i,
                        'dialog_id' => 'case-dialog-' . ($i + 1),
                        'form_url'  => $form_url,
                    )
                );
                ?>
            <?php endforeach; ?>
        <?php else : ?>
            <p class="cases-page-empty"><?php esc_html_e('Ainda não há cases publicados.', 'dantasenergia'); ?></p>
        <?php endif; ?>
    </div>
</main>

<?php
get_footer();
