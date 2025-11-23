<?php

$loja = get_field('loja');

?>

<?php if(is_admin()){ ?>

	<div class="label-bloco-admin">
		<?php echo 'Loja - ' . $loja->name; ?>
	</div>

<?php } else { ?>

	<a href="<?php echo get_term_link($loja); ?>" class="bloco-editor-loja">
		<div>
			<img src="<?php the_field('logo_loja', $loja); ?>" loading="lazy">
		</div>
		<h3>Clique aqui e veja todos os cupons de desconto e ofertas para <?php echo $loja->name; ?></h3>
	</a>

<?php } ?>

