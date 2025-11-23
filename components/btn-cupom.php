<?php
$cupom = isset($args['post_id']) ? $args['post_id'] : get_the_ID();
$cupom_tipo_cupom = get_field('tipo_cupom', $cupom);
$cupom_link_cupom = get_field('link_afiliado', $cupom);
$cupom_codigo = get_field('codigo_cupom', $cupom);
$cupom_slug = get_post_field('post_name', $cupom);

if ($cupom_tipo_cupom == 'codigo') { ?>

	<a href="<?= $cupom_link_cupom ?>" rel="nofollow noopener" class="btn btn-coupon btn-coupon-code" permalink="<?= get_the_permalink($cupom); ?>" slug="<?= $cupom_slug ?>" js-cupom-codigo="<?= $cupom_codigo ?>" title="Ver Código">
		Ver Código
	</a>

<?php } else if ($cupom_tipo_cupom == 'link') { ?>

	<a href="<?= $cupom_link_cupom ?>" rel="nofollow noopener" target="_blank" class="btn btn-coupon" title="Ver Oferta">
		<?php if ($cupom == 214) {  ?>
			Ver Cupons
		<?php } else { ?>
			Ver Oferta
		<?php } ?>
	</a>

<?php
} ?>