<?php get_header(); ?>

<main id="categorias-cupom">

	<div class="container">
		<h1 class="titulo">Categorias</h1>

		<ul class="lista">
			<?php
			$categorias = get_terms('categoria-cupom', ['hide_empty' => 0]);
			foreach ($categorias as $cat) {
			?>
				<li><a href="<?= get_term_link($cat->term_id) ?>"><?= $cat->name ?></a></li>
			<?php } ?>
		</ul>

	</div>

</main>

<?php get_footer(); ?>