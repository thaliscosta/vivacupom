<?php
//Template Name: Cupons
get_header();
?>

<main id="pagina-cupons">
	<div class="container">

		<?php get_component('search-form'); ?>

		<h1 class="titulo">Todos os Cupons de Desconto</h1>

		<div class="grid">
			<?php
			$paged = (get_query_var('paged')) ? get_query_var('paged') : 1;
			$args = [
				'post_type' => 'cupom',
				'posts_per_page' => 20,
				'paged' => $paged,
			];
			$query = new WP_Query($args);

			if ($query->have_posts()) :
				while ($query->have_posts()) : $query->the_post();

					get_component('coupon-card-small', [
						'post_id' => $post->ID,
					]);

				endwhile;

			else :
				echo '<p>Nenhum cupom encontrado.</p>';
			endif;

			// Restore original Post Data
			wp_reset_postdata();
			?>
		</div>

		<?php

		$big = 999999999;
		$pagination_args = [
			'base' => str_replace($big, '%#%', esc_url(get_pagenum_link($big))),
			'format' => '?paged=%#%',
			'current' => max(1, get_query_var('paged')),
			'total' => $query->max_num_pages,
			"prev_next"    => false,
			"add_args"     => false,
			"add_fragment" => "",
		];

		echo '<div class="paginacao">';
		echo paginate_links($pagination_args);
		echo '</div>';

		?>

	</div>
</main>

<?php get_footer(); ?>