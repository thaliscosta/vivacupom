<?php
$loja = $args['store'] ?? null;
$logo_largura = get_field('logo_largura', $loja);
?>

<a href="<?= site_url('loja-confiavel'); ?>/<?= $loja->slug; ?>/" class="loja-item">
    <div class="ico">
        <img src="<?php the_field('logo_loja', $loja); ?>" alt="A Loja <?= $loja->name ?> é confiável?" <?= isset($logo_largura) ? "style='max-width: " . $logo_largura . "px;'" : ''; ?> title="A Loja <?= $loja->name ?> é confiável?">
    </div>
    <div class="info">
        <h3><?= $loja->name ?></h3>
    </div>
</a>