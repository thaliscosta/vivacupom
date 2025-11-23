<?php
global $wp;
$current_url = rtrim(home_url(add_query_arg(array(), $wp->request)), '/');
$hellobars = get_field('hellobar', 'option');

if (!$hellobars) {
    return;
}

foreach ($hellobars as $hellobar) {

    $hellobar_url = rtrim($hellobar['url'], '/');

    if ($current_url !== $hellobar_url) {
        continue;
    }

?>

    <div id="hellobar" style="background-color: <?php echo $hellobar['cor_fundo']; ?>; color: <?php echo $hellobar['cor_texto']; ?>">
        <div class="container">
            <div class="content">
                <div class="hellobar-text">
                    <?php echo $hellobar['texto']; ?>
                </div>
                <a href="<?php echo $hellobar['link_botao']; ?>" id="click_hellobar_<?php echo $current_url; ?>" class="btn min" target="_blank" rel="nofollow">
                    <?php echo $hellobar['texto_botao']; ?>
                </a>
                <button aria-label="Fechar barra de ofertas">
                    <span aria-hidden="true">
                        <?php get_svg('icos/i-close'); ?>
                    </span>
                </button>
            </div>
        </div>
    </div>

<?php
}

?>

<script>
    document.getElementById('click_hellobar_<?php echo $current_url; ?>').addEventListener('click', () => {
        gtag('event', 'click_hellobar_<?php echo $current_url; ?>', {
            'event_category': 'click',
            'event_label': 'click_link_hellobar_<?php echo $current_url; ?>'
        });
    });
</script>