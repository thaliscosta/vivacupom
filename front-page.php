<?php
/* Template Name: Home */
get_header();
?>

<main id="home">

	<section class="s-top">

		<div class="container">
			<h1>
				<?php echo get_field('language_home_h1', 'option'); ?>
				<?php get_svg('fire'); ?>
			</h1>
		</div>

		<?php get_component('search-form'); ?>

		<div class="container" style="margin-bottom: 50px;">
			<div class="row">
				<div class="col-lg-10 offset-lg-1">
					<div class="ads-img">
						<a href="https://tidd.ly/48f8k7o" target="_blank" rel="noopener nofollow noreferrer">
							<img src="https://cupomcerto.com.br/wp-content/uploads/2025/11/1763420560.webp" class="visible-desktop" alt="" style="width: 100%; height: auto;">
							<img src="https://cupomcerto.com.br/wp-content/uploads/2025/11/1763420560-1.webp" class="visible-mobile" alt="" style="width: 100%; height: auto;">
						</a>
					</div>
				</div>
			</div>
		</div>

		<?php
		$lojas = get_field('lojas_destaque_home', 'option');
		if (empty($lojas)) {
			$lojas = get_terms('loja', [
				'hide_empty' => false,
				'number' => 12,
				'offset' => 0
			]);
		}
		if ($lojas) {
		?>

			<div class="container">

				<div class="bloco-grid-lojas-padrao">

					<?php
					foreach ($lojas as $loja) {
						get_component('post-loja', [
							'store' => $loja,
						]);
					} ?>

				</div>

			</div>

		<?php } ?>

	</section>

	<div class="container">
		<div class="row">
			<div class="col-lg-9">

				<h2 class="titulo">Cupons mais usados</h2>

				<?php
				$cupons = get_field('cupons_mais_usados', 'option');

				if (empty($cupons)) {
					$args =  [
						'post_type' => 'cupom',
						'numberposts' => 5,
						'fields' => 'ids',
					];
					$cupons = get_posts($args);
				}

				if (!empty($cupons)) {
					foreach ($cupons as $id) {
						get_component('coupon-card', [
							'post_id' => $id,
							'force_logo' => true,
						]);
					}
				}
				?>

				<div class="box-btn">
					<a href="<?= site_url('lojas'); ?>" class="btn btn2">Ver todos os Cupons</a>
				</div>

			</div>

			<div class="col-lg-3">

				<aside class="sidebar">
					<h2 class="titulo">Lojas</h2>

					<div class="lojas">
						<div class="grid">
							<a href="<?= site_url('/') ?>loja/lojas-renner/">
								<h3>Lojas Renner</h3>
							</a>
							<a href="<?= site_url('/') ?>loja/casas-bahia/">
								<h3>Casas Bahia</h3>
							</a>
							<a href="<?= site_url('/') ?>loja/shopee/">
								<h3>Shopee</h3>
							</a>
							<a href="<?= site_url('/') ?>loja/shein/">
								<h3>Shein</h3>
							</a>
							<a href="<?= site_url('/') ?>loja/nike/">
								<h3>Nike</h3>
							</a>
							<a href="<?= site_url('/') ?>loja/adidas/">
								<h3>Adidas</h3>
							</a>
						</div>
						<div class="box-center">
							<a href="<?= site_url('lojas'); ?>" class="ver-todas">Ver Todas</a>
						</div>
					</div>


					<h2 class="titulo">Categorias</h2>

					<div class="categorias">
						<a href="<?= site_url('/') ?>categoria-cupom/eletronicos/">- Eletronicos</a>
						<a href="<?= site_url('/') ?>categoria-cupom/roupas/">- Roupas</a>
						<a href="<?= site_url('/') ?>categoria-cupom/farmacia/">- Farmácia</a>
					</div>

					<div class="box-center">
						<a href="<?= site_url('categorias'); ?>" class="ver-todas">Ver Todas</a>
					</div>

				</aside>

			</div>

		</div>
	</div>

</main>

<?php //get_component('newsletter'); 
?>

<section class="s-como-usar" id="como-usar">
	<div class="container">


		<div class="editor">
			<?php echo get_the_content(20); ?>
		</div>

	</div>
</section>

<?php get_component('faq'); ?>

<?php get_footer(); ?>