<?php
get_header();
$taxonomy = get_queried_object();
?>

<main id="archive-blog">

	<?php
	$args =  [
		'post_type' => 'post',
		'numberposts' => 3,
		'fields' => 'ids',
	];
	$posts_topo = get_posts($args);
	if ($posts_topo) {
	?>

		<section class="s-topo-blog">
			<div class="swiper swiper-blog">
				<div class="swiper-wrapper">

					<?php
					foreach ($posts_topo as $item) {
						$thumb = get_the_post_thumbnail_url($item, 'large');
						if (empty($thumb)) {
							$thumb = get_placeholder_image();
						}
					?>

						<div class="swiper-slide" style="background-image: url('<?php echo $thumb; ?>');">
							<div class="container">
								<a href="<?php echo get_the_permalink($item); ?>" class="info">
									<h2><?php echo get_the_title($item); ?></h2>

									<div class="meta">
										<div class="meta-item">
											<?php get_svg('icos/calendar'); ?>
											<?php echo get_the_date('M d', $item); ?>
										</div>
										<div class="meta-item">
											<?php get_svg('icos/clock'); ?>
											<?php echo minutosLeitura($item); ?> Minutos
										</div>
									</div>

									<span class="btn btn2 min">Saiba mais</span>


								</a>
							</div>
						</div>

					<?php } ?>

				</div>
				<div class="swiper-pagination"></div>
			</div>
		</section>

	<?php } ?>

	<div class="container">

		<div class="content">
			<h1><?= is_category() || is_tag() ? $taxonomy->name : 'Blog'; ?></h1>

			<?php get_component('breadcrumb'); ?>

			<?php if (isset($_GET['s'])) { ?>
				<div class="search-results">Resultados de sua busca por <strong><?= sanitize_text_field($_GET['s']); ?></strong>:</div>
			<?php } ?>

			<div class="grid-blog">
				<?php if (have_posts()) {
					while (have_posts()) {
						the_post();
						get_component('post-blog', [
							'post_id' => get_the_ID(),
						]);
					}
				} ?>
			</div>

			<div class="paginacao">
				<?php
				$args = [
					"current"      => max(1, get_query_var("paged")),
					"prev_next"    => false,
					"add_args"     => false,
					"add_fragment" => "",
				];
				echo paginate_links($args);
				?>
			</div>
		</div>

	</div>

</main>

<?php get_footer(); ?>