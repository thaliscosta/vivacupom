<?php
//Template Name: Lojas
get_header();
?>

<main id="lojas">


	<section class="s-top">
		<div class="container">

			<h1 class="titulo">Lojas em destaque</h1>

			<div class="bloco-grid-lojas-padrao">

				<?php
				$lojas = get_field('lojas_destaque_home', 'option');

				if (empty($lojas)) {
					$lojas = get_terms('loja', ['hide_empty' => false]);
				}

				$lojas_destaque_ids = array_map(function ($loja) {
					return $loja->term_id;
				}, $lojas);

				$todas_lojas = get_terms('loja', [
					'hide_empty' => false,
					'exclude' => $lojas_destaque_ids,
				]);

				foreach ($lojas as $loja) {
					get_component('post-loja', [
						'store' => $loja,
					]);
				}
				?>

			</div>

			<div class="box-ver-todas-lojas">
				<button class="btn btn2 min">Ver Todas</button>
			</div>

			<div class="bloco-grid-lojas-padrao bloco-grid-lojas-padrao--oculto">

				<?php
				foreach ($todas_lojas as $loja) {
					get_component('post-loja', [
						'store' => $loja,
					]);
				}
				?>

			</div>

		</div>
	</section>

	<section class="s-glossario">
		<div class="container">

			<h2 class="titulo">Todas as Lojas</h2>

			<?php
			$taxonomy = 'loja';
			$lojas = get_terms(array(
				'taxonomy' => $taxonomy,
				'orderby' => 'name',
				'order' => 'ASC',
				'hide_empty' => false,
			));
			$prev_letter = '';
			?>

			<div class="topo-glossario">
				<a href="#letra-A" js-data-scroll>A</a>
				<a href="#letra-B" js-data-scroll>B</a>
				<a href="#letra-C" js-data-scroll>C</a>
				<a href="#letra-D" js-data-scroll>D</a>
				<a href="#letra-E" js-data-scroll>E</a>
				<a href="#letra-F" js-data-scroll>F</a>
				<a href="#letra-G" js-data-scroll>G</a>
				<a href="#letra-H" js-data-scroll>H</a>
				<a href="#letra-I" js-data-scroll>I</a>
				<a href="#letra-J" js-data-scroll>J</a>
				<a href="#letra-K" js-data-scroll>K</a>
				<a href="#letra-L" js-data-scroll>L</a>
				<a href="#letra-M" js-data-scroll>M</a>
				<a href="#letra-N" js-data-scroll>N</a>
				<a href="#letra-O" js-data-scroll>O</a>
				<a href="#letra-P" js-data-scroll>P</a>
				<a href="#letra-Q" js-data-scroll>Q</a>
				<a href="#letra-R" js-data-scroll>R</a>
				<a href="#letra-S" js-data-scroll>S</a>
				<a href="#letra-T" js-data-scroll>T</a>
				<a href="#letra-U" js-data-scroll>U</a>
				<a href="#letra-V" js-data-scroll>V</a>
				<a href="#letra-W" js-data-scroll>W</a>
				<a href="#letra-X" js-data-scroll>X</a>
				<a href="#letra-Y" js-data-scroll>Y</a>
				<a href="#letra-Z" js-data-scroll>Z</a>
			</div>

			<div class="bloco">
				<?php
				$prev_letter = '';

				if (!empty($lojas)) {

					echo '<div>';
					foreach ($lojas as $term) {
						$term_name = $term->name;
						$first_letter = strtoupper(substr($term_name, 0, 1));

						if ($first_letter !== $prev_letter) {
							if ($prev_letter !== '') {
								echo '</div>';
								echo '</div>';
							}
							echo '<div class="item-letra" id="letra-' . $first_letter . '">';
							echo '<h3>' . $first_letter . '</h3>';
							echo '<div class="links">';
							$prev_letter = $first_letter;
						}

						echo '<a href="' . get_term_link($term->term_id) . '">' . $term_name . '</a>';
					}
					echo '</div>';
					echo '</div>';
				}
				?>
			</div>

		</div>

	</section>

</main>

<?php get_footer(); ?>