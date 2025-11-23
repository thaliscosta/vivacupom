<?php
$loja = $args['store'] ?? null;
$logo_largura = get_field('logo_largura', $loja);
?>

<a href="<?= get_term_link($loja) ?>" class="loja-item">
	<div class="ico">
		<img src="<?php the_field('logo_loja', $loja); ?>" alt="Cupons de desconto <?= $loja->name ?>" <?= isset($logo_largura) ? "style='max-width: " . $logo_largura . "px;'" : ''; ?> title="Cupons de desconto <?= $loja->name ?>">
	</div>
	<div class="info">
		<h3><?= $loja->name ?></h3>
		<div class="cupon-count"><?= $loja->count == 1 ? $loja->count . ' Cupom' : $loja->count . ' Cupons' ?></div>
	</div>
</a>