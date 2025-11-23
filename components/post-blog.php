<?php
$id = $args['post_id'];
$thumb = get_the_post_thumbnail_url($id, 'large');
if (empty($thumb)) {
	$thumb = get_placeholder_image();
}
?>

<a href="<?= get_the_permalink($id); ?>" class="post-blog">
	<img src="<?php echo $thumb; ?>" alt="<?= get_the_title($id); ?>" title="<?= get_the_title($id); ?>" loading="lazy">

	<div class="info">
		<h3><?= get_the_title($id); ?></h3>
		<div class="meta">
			<div class="meta-item">
				<?php get_svg('icos/calendar'); ?>
				<?php echo get_the_date('M d', $id); ?>
			</div>
			<div class="meta-item">
				<?php get_svg('icos/clock'); ?>
				<?php echo minutosLeitura($id); ?> Minutos
			</div>
		</div>
	</div>
</a>