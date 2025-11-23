<?php
get_header();
$taxonomy = get_queried_object();
?>

<main id="pagina-cupons">
	<div class="container">

		<h1 class="titulo">Cupons para <?= $taxonomy->name ?></h1>

		<div class="grid">
			<?php
			$args =  [
				'post_type' => 'cupom',
				'numberposts' => -1,
				'fields' => 'ids',
				'tax_query' => [
					[
						'taxonomy' => 'categoria-cupom',
						'field' => 'tag_ID',
						'terms' => $taxonomy,
					],
				],
			];
			$cupons = get_posts($args);
			foreach ($cupons as $id) {
				get_component('coupon-card-small', [
					'post_id' => $id,
				]);
			}
			?>
		</div>

	</div>
</main>

<?php get_footer(); ?>