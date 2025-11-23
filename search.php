<?php get_header(); ?>

<main id="busca">

	<?php get_component('search-form'); ?>

	<section class="s-lojas-busca">
		<div class="container">

			<h2 class="titulo">Lojas Encontradas:</h2>

			<?php
			$search_term = sanitize_text_field($_GET['s']);
			$args = array(
				'taxonomy' => 'loja',
				'hide_empty' => false,
				'search' => $search_term,
			);

			$lojas = get_terms($args);
			if (!empty($lojas)) {
			?>

				<div class="bloco-grid-lojas-padrao">

					<?php
					foreach ($lojas as $loja) {
						get_component('post-loja', [
							'store' => $loja,
						]);
					} ?>

				</div>

			<?php } else { ?>
				<p>Nenhuma loja encontrada</p>
			<?php } ?>

		</div>
	</section>

	<section class="s-cupons-busca">
		<div class="container">

			<?php
			$args = array(
				'post_type' => 'cupom',
				's' => $_GET['s'],
				'posts_per_page' => -1,
				'fields' => 'ids',
				'post_status' => 'publish',
			);
			$cupons_busca = get_posts($args);
			?>

			<h2 class="titulo">Cupons Encontrados:</h2>

			<?php
			if ($cupons_busca) { ?>

				<div class="grid">
					<?php
					foreach ($cupons_busca as $id) {
						get_component('coupon-card-small', [
							'post_id' => $id,
						]);
					}
					?>
				</div>

			<?php } else { ?>
				<p>Nenhum cupom encontrado</p>
			<?php } ?>

		</div>
	</section>


</main>

<?php get_footer(); ?>