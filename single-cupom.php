<?php
get_header();
$loja = wp_get_post_terms($post->ID, 'loja');
$categoria = wp_get_post_terms($post->ID, 'categoria-cupom');

$readings = intval(get_field('coupon_readings')) + 1;
update_field('coupon_readings', $readings);
?>

<main id="cupom">

	<div class="container">

		<div class="row">
			<div class="col-lg-3">

				<aside class="sidebar-cupom">

					<div class="logo">
						<?php
						$logo_loja = get_field('logo_loja', $loja[0]);
						if ($logo_loja) {
						?>
							<img src="<?= $logo_loja ?>" alt="<?= $loja[0]->name ?>" title="<?= $loja[0]->name ?>">
						<?php } else {
							echo $loja[0]->name;
						}
						?>
					</div>

					<!-- <p class="descricao">

					</p> -->


					<div class="bloco-como-usar visible-desktop">
						<h2>Como usar os cupons <?= $loja[0]->name ?><h2>

								<ul>
									<li><span>1</span>Veja ao lado a lista de ofertas e cupons disponíveis.</li>
									<li><span>2</span>Escolha o que mais poderá te ajudar e clique em “Ver oferta” ou “Ver Código”</li>
									<li><span>3</span>Se for desconto, basta clicar. se for código você precisa copiar o código.</li>
									<li><span>4</span>Escolha os produtos, adicione ao carrinho e cole o código para ver o desconto</li>
									<li><span>5</span>Pronto! Finalize a compra e aguarde seu produto.</li>
								</ul>
					</div>


				</aside>

			</div>

			<div class="col-lg-9">

				<div class="content">
					<h1><?php the_title(); ?></h1>
					<?php
					$paragrafo_topo = get_field('paragrafo_topo', $post->ID);
					if ($paragrafo_topo) {
					?>
						<p class="resumo"><?= $paragrafo_topo ?></p>
					<?php } ?>

					<?php
					$imagem_produto = get_field('imagem_produto', $post->ID);
					$cupom = $post->ID;
					if ($imagem_produto) {
					?>
						<div class="box-img-produto">

							<?php get_component('btn-cupom', ['post_id' => $post->ID]); ?>

							<div class="imagem-produto">
								<img src="<?= $imagem_produto ?>" alt="<?php the_title(); ?>">
							</div>

						</div>
					<?php } else {
						get_component('btn-cupom', ['post_id' => $post->ID]);
					} ?>

				</div>

			</div>

		</div>

		<?php
		$args =  [
			'post_type' => 'cupom',
			'numberposts' => 20,
			'fields' => 'ids',
			'post__not_in' => [$post->ID],
			'tax_query' => [
				[
					'taxonomy' => 'loja',
					'field' => 'tag_ID',
					'terms' => $loja[0]->term_id,
				],
			],
		];
		$mais_cupons = get_posts($args);
		if ($mais_cupons) {
		?>

			<div class="mais-cupons">

				<div class="row">
					<div class="col-lg-3">

					</div>
					<div class="col-lg-9">
						<h2 class="titulo">Veja mais cupons para <?= $loja[0]->name ?>:</h2>
						<?php
						foreach ($mais_cupons as $id) {
							get_component('coupon-card', [
								'post_id' => $id,
								'force_logo' => true,
							]);
						}
						?>
					</div>
				</div>

			</div>

		<?php } ?>




		<div class="bloco-como-usar visible-mobile">
			<h2>Como usar os cupons <?= $loja[0]->name ?>?</h2>

			<ul>
				<li><span>1</span>Veja ao lado a lista de ofertas e cupons disponíveis.</li>
				<li><span>2</span>Escolha o que mais poderá te ajudar e clique em “Ver oferta” ou “Ver Código”</li>
				<li><span>3</span>Se for desconto, basta clicar. se for código você precisa copiar o código.</li>
				<li><span>4</span>Escolha os produtos, adicione ao carrinho e cole o código para ver o desconto</li>
				<li><span>5</span>Pronto! Finalize a compra e aguarde seu produto.</li>
			</ul>
		</div>




		<?php
		$texto_conteudo = get_field('texto_conteudo', $post->ID);
		if ($texto_conteudo) {
		?>
			<div class="content content-categoria">
				<h2 class="titulo">Mais sobre <?= $loja[0]->name ?></h2>
				<div class="editor">
					<?= $texto_conteudo ?>
					<?php get_component('faq'); ?>
				</div>
			</div>
		<?php } ?>


	</div>

</main>

<?php get_footer(); ?>

<?php
$cupom_tipo_cupom = get_field('tipo_cupom', $post->ID);

if ($cupom_tipo_cupom == 'codigo') {

	$cupom_slug = get_post_field('post_name', $post->ID);
?>

	<script>
		document.addEventListener("DOMContentLoaded", function() {

			if (window.location.hash === "#modal-<?= $cupom_slug ?>") {

				Fancybox.show([{
					src: "#modal-<?= $cupom_slug ?>",
					type: "inline"
				}]);
			}

		});
	</script>

	<div id="modal-<?= $cupom_slug ?>" class="modal-codigo">

		<div class="topo">
			<!-- <div class="off">
			<strong>15%</strong>
			<span>off</span>
		</div> -->
			<h3><?php the_title(); ?></h3>
		</div>

		<div class="copiar-cupom">
			<span><?php the_field('codigo_cupom', $post->ID); ?></span>
			<a href="<?php the_field('link_afiliado', $post->ID); ?>" js-cupom-copiar="<?php the_field('codigo_cupom', $post->ID); ?>" target="_blank"><?php get_svg('icos/copy.svg'); ?> Copiar e ir a loja</a>
		</div>

	</div>

<?php } ?>