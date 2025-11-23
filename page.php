<?php get_header(); ?>

<main id="page">
	<div class="container">
		<div class="row">
			<div class="col-lg-10 offset-lg-1">
				<h1><?php the_title(); ?></h1>
				<article class="editor">
					<?php the_content(); ?>
				</article>
			</div>
		</div>
	</div>
</main>

<?php get_footer(); ?>