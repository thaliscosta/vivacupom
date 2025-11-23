<?php
get_header();
$category = wp_get_post_terms($post->ID, 'category');
$thumb = get_the_post_thumbnail_url($post->ID, 'large');
?>

<main id="single-blog">
	<div class="container">

		<?php if (!is_singular('ferramentas')) { ?>

			<?php get_component('breadcrumb'); ?>

			<div class="topo">
				<h1><?php the_title(); ?></h1>

				<div class="meta">
					<div class="meta-item">
						<?php get_svg('icos/calendar'); ?>
						<?php echo get_the_date('M d', $post->ID); ?>
					</div>
					<div class="meta-item">
						<?php get_svg('icos/clock'); ?>
						<?php echo minutosLeitura($post->ID); ?> Minutos
					</div>
				</div>

				<div class="thumb">
					<img src="<?= $thumb ?>" alt="<?php the_title(); ?>" title="<?php the_title(); ?>">
				</div>

			</div>
		<?php } else { ?>

			<div class="row">
				<div class="col-lg-8 offset-lg-2">

					<?php get_component('breadcrumb'); ?>

					<div class="topo">
						<h1><?php the_title(); ?></h1>
					</div>
				</div>
			</div>

		<?php } ?>

		<div class="row">
			<div class="col-lg-8 offset-lg-2">

				<article class="editor">
					<?php the_content(); ?>
				</article>

				<div class="compartilhe">
					<div class="title">Compartilhe</div>

					<div class="icos">

						<a href="#" onclick="window.open('https://www.facebook.com/sharer/sharer.php?u='+encodeURIComponent('<?php the_permalink(); ?>'),'facebook-dialog','width=626,height=436'); return false;">
							<?php get_svg('icos/facebook') ?>
						</a>

						<a href="https://api.whatsapp.com/send?text=<?php the_title(); ?> - <?php the_permalink(); ?>" target="_blank">
							<?php get_svg('icos/whatsapp') ?>
						</a>

						<a href="#" onclick="window.open('https://www.linkedin.com/shareArticle?url=' + encodeURIComponent('<?php the_permalink(); ?>') + '&title=' + encodeURIComponent('<?php the_title(); ?>'),'linkedin-dialog','width=626,height=436'); return false;">
							<?php get_svg('icos/linkedin') ?>
						</a>

						<a href="#" onclick="window.open('https://twitter.com/intent/tweet?text='+encodeURIComponent('<?php the_title(); ?>')+'&url='+encodeURIComponent('<?php the_permalink(); ?>'),'twitter-dialog','width=626,height=436'); return false;">
							<?php get_svg('icos/twitter') ?>
						</a>

					</div>

				</div>

			</div>

		</div>
	</div>

</main>

<?php
$args =  [
	'post_type' => 'post',
	'numberposts' => 4,
	'fields' => 'ids',
	'post__not_in' => [$post->ID],
];
$posts_relacionados = get_posts($args);
if ($posts_relacionados) {
?>

	<section class="s-posts-relacionados">
		<div class="container">
			<h2 class="titulo">Posts Relacionados</h2>
			<div class="grid">
				<?php
				foreach ($posts_relacionados as $item) {
					get_component('post-blog', [
						'post_id' => $item,
					]);
				}
				?>
			</div>
		</div>
	</section>

<?php } ?>


<?php get_footer(); ?>