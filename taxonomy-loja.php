<?php
get_header();
$taxonomy = get_queried_object();
get_component('hellobar');
get_component('loader');
?>


<?php if (isset($_GET['teste'])) { ?>
	<style>
		@media(max-width: 991px) {
			.box-cupons {
				display: grid;
				grid-template-columns: 1fr 1fr;
				gap: 15px;

				* {
					white-space: normal;
					/* permite quebra natural */
					word-wrap: break-word;
					/* quebra palavras longas */
					overflow-wrap: break-word;
					/* compatibilidade moderna */
				}
			}
		}
	</style>
<?php } ?>

<main id="taxonomia-loja">

	<div class="container">

		<div class="grid">

			<aside>

				<div class="aside-content">

					<?php get_component('breadcrumb'); ?>

					<?php
					$logo_loja = get_field('logo_loja', $taxonomy);
					if ($logo_loja) {
					?>
						<img src="<?= $logo_loja ?>" alt="Cupom de desconto <?= $taxonomy->name ?>" title="Cupom de desconto <?= $taxonomy->name ?>" class="logo">
					<?php } ?>

					<?php if ($taxonomy->description) { ?>
						<p class="descricao visible-desktop">
							<?= $taxonomy->description ?>
						</p>
					<?php } ?>

					<?php
					$related_stores = get_field('related_stores', $taxonomy);
					if ($related_stores) {
					?>

						<div class="lojas-relacionadas visible-desktop">
							<div class="title">Veja cupons para outras lojas:</div>
							<div class="lojas-grid">
								<?php foreach ($related_stores as $store) { ?>
									<a href="<?= get_term_link($store); ?>">
										<img src="<?php the_field('logo_loja', $store); ?>" alt="Cupom de desconto <?= $store->name; ?>" loading="lazy">
									</a>
								<?php } ?>
							</div>
						</div>

					<?php } ?>

					<div class="bloco-como-usar visible-desktop">
						<h2>Como usar os cupons <?= $taxonomy->name ?>?</h2>

						<ul>
							<li><span>1</span>Veja ao lado a lista de ofertas e cupons disponíveis.</li>
							<li><span>2</span>Escolha o que mais poderá te ajudar e clique em “Ver oferta” ou “Ver Código”</li>
							<li><span>3</span>Se for desconto, basta clicar. se for código você precisa copiar o código.</li>
							<li><span>4</span>Escolha os produtos, adicione ao carrinho e cole o código para ver o desconto</li>
							<li><span>5</span>Pronto! Finalize a compra e aguarde seu produto.</li>
						</ul>
					</div>

				</div>

			</aside>

			<div class="content">

				<div class="titulo-box">
					<h1>Cupom de desconto <?= $taxonomy->name ?></h1>
					<a href="https://api.whatsapp.com/send?text=Cupons de desconto <?php echo $taxonomy->name; ?> - <?php echo get_term_link($taxonomy); ?>" class="share" target="_blank" aria-label="Compartilhar está página de cupons no WhatsApp">
						<span aria-hidden="true">
							<?php get_svg('icos/share'); ?>
						</span>
					</a>
				</div>

				<p class="date">
					Lista atualizada <b>hoje</b>
					<time datetime="<?php echo date('Y-m-d'); ?>">
						(<?php echo date('d/m/Y'); ?>)
					</time>
				</p>

				<!-- <div class="cupon-count"><?= $taxonomy->count == 1 ? $taxonomy->count . ' Cupom' : $taxonomy->count . ' Cupons' ?></div> -->

				<div class="filtros-topo">

					<?php
					$coupon_count = get_coupon_count();
					?>

					<div class="filtros">
						<span>Filtrar por:</span>
						<div class="buttons">
							<button js-filter-coupons="codigo">Códigos (<?= $coupon_count['codigo'] ?? '0'; ?>)</button>
							<button js-filter-coupons="link">Ofertas (<?= $coupon_count['link'] ?? '0'; ?>)</button>
						</div>
					</div>

					<?php
					$link_home_awin = get_field('link_home_awin', $taxonomy);
					$link_home_social_soul = get_field('link_home_social_soul', $taxonomy);
					$url_site = get_field('url_site', $taxonomy);

					$link_afiliado = $link_home_awin;
					if (empty($link_home_awin)) {
						$link_afiliado = $link_home_social_soul;
					}

					if (empty($link_afiliado) && !empty($url_site)) {
						$link_afiliado = $url_site . '?utm_source=cupomcerto.com.br';
					}
					?>

					<a href="<?php echo $link_afiliado; ?>" class="buscar-novos" target="_blank" js-buscar-novo>
						<span>Atualizar Cupons</span>
						<div class="ico">
							<svg viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
								<path d="M5,12A7,7,0,0,1,16.89,7H14a1,1,0,0,0,0,2h5.08A1,1,0,0,0,20,8V3a1,1,0,0,0-2,0V5.32A9,9,0,0,0,3,12a1,1,0,0,0,2,0Z"></path>
								<path d="M20,11a1,1,0,0,0-1,1A7,7,0,0,1,7.11,17H10a1,1,0,0,0,0-2H4.92A1,1,0,0,0,4,16v5a1,1,0,0,0,2,0V18.68A9,9,0,0,0,21,12,1,1,0,0,0,20,11Z"></path>
							</svg>
						</div>
					</a>
				</div>


				<div class="box-cupons">

					<?php
					$indice = 0;
					$cupons = get_coupon_list();
					foreach ($cupons as $id) {
						$indice++;
						get_component('coupon-card', [
							'post_id' => $id,
						]);

						if ($indice === 10) { ?>

							<?php
							$related_stores = get_field('related_stores', $taxonomy);
							if ($related_stores) {
							?>

								<div class="lojas-relacionadas lojas-relacionadas--mobile visible-mobile">
									<div class="title">Veja cupons para outras lojas <br> com produtos parecidos:</div>
									<div class="lojas-grid">
										<?php foreach ($related_stores as $store) { ?>
											<a href="<?= get_term_link($store); ?>">
												<img src="<?php the_field('logo_loja', $store); ?>" alt="Cupom de desconto <?= $store->name; ?>" loading="lazy">
											</a>
										<?php } ?>
									</div>
								</div>

							<?php } ?>

						<?php

						}
					}


					if (empty($cupons)) {

						$link_home_awin = get_field('link_home_awin', $taxonomy);
						$link_home_social_soul = get_field('link_home_social_soul', $taxonomy);
						$url_site = get_field('url_site', $taxonomy);

						$link_afiliado = $link_home_awin;
						if (empty($link_home_awin)) {
							$link_afiliado = $link_home_social_soul;
						}

						if (empty($link_afiliado) && !empty($url_site)) {
							$link_afiliado = $url_site . '?utm_source=cupomcerto.com.br';
						}

						if (!empty($link_afiliado)) {

						?>

							<a href="<?php echo $link_afiliado; ?>" target="_blank" class="cupom-item-grande">
								<div class="logo label">
									<img src="<?= $logo_loja ?>" alt="Cupons de desconto <?= $taxonomy->name ?>" title="Cupons de desconto <?= $taxonomy->name ?>">
								</div>
								<div class="info">
									<div class="info-texto">
										<div>
											<h3><?php echo $taxonomy->name ?>: Compre na loja atráves do nosso Link Seguro</h3>
										</div>
									</div>
									<div class="info-btn">
										<div class="btn" title="Ver Oferta">
											Ir para Loja
										</div>
									</div>
								</div>
							</a>

					<?php
						}
					}
					?>

				</div>


				<div class="bloco-como-usar visible-mobile">
					<h2>Como usar os cupons <?= $taxonomy->name ?>?</h2>

					<ul>
						<li><span>1</span>Veja ao lado a lista de ofertas e cupons disponíveis.</li>
						<li><span>2</span>Escolha o que mais poderá te ajudar e clique em “Ver oferta” ou “Ver Código”</li>
						<li><span>3</span>Se for desconto, basta clicar. se for código você precisa copiar o código.</li>
						<li><span>4</span>Escolha os produtos, adicione ao carrinho e cole o código para ver o desconto</li>
						<li><span>5</span>Pronto! Finalize a compra e aguarde seu produto.</li>
					</ul>
				</div>


				<?php
				$texto_sobre_loja = get_field('texto_sobre', $taxonomy);
				if ($texto_sobre_loja) {
				?>
					<div class="content-categoria" style="margin-top: 50px;">
						<div class="titulo">Mais sobre <?= $taxonomy->name ?></div>
						<div class="editor editor-tax-loja">
							<?= $texto_sobre_loja ?>
						</div>
					</div>
				<?php } ?>


				<?php if (isset($_GET['teste'])) { ?>
					<a href="<?= site_url('/'); ?>loja-confiavel/<?= $taxonomy->slug; ?>/" class="btn loja-confiavel-box" style="white-space: inherit;">
						A Loja <?= $taxonomy->name; ?> é confiável? Veja nossa análise
					</a>
				<?php } ?>

			</div>

		</div>

	</div>

</main>

<?php get_footer(); ?>

<?php
$clique_magico = get_field('clique_magico', $taxonomy);
$link_magico   = get_shop_affiliate_link($taxonomy);

if ($clique_magico && !empty($link_magico)) : ?>
	<script>
		(function() {
			if (window.__magicAffiliateInitialized) return;
			window.__magicAffiliateInitialized = true;

			var AFF_URL = '<?php echo esc_url($link_magico); ?>';
			var fired = false;
			var lastAllowedClickTs = 0;

			function shouldSkipClick(ev) {
				var t = ev.target;
				if (!t || !t.closest) return false;
				return !!(t.closest('a') || t.closest('button') || t.closest('header'));
			}

			function cleanup() {
				document.removeEventListener('click', onDocClick, {
					capture: true
				});
				document.removeEventListener('mouseout', onPointerOut, {
					capture: true
				});
				document.removeEventListener('visibilitychange', onVisibilityChange);
			}

			function openNewTabOnce() {
				if (fired || !AFF_URL) return;
				fired = true;

				// Abre SOMENTE nova aba. Se bloquear, não faz fallback.
				var w = window.open(AFF_URL, '_blank', 'noopener');
				if (w) {
					try {
						w.opener = null;
					} catch (e) {}
				}

				cleanup();
			}

			// Clique global (ignora <a>, <button>, dentro de <header>)
			function onDocClick(ev) {
				if (shouldSkipClick(ev)) {
					lastAllowedClickTs = Date.now();
					return;
				}
				openNewTabOnce();
			}

			// Exit intent: mouse saindo pelo topo
			function onPointerOut(ev) {
				if (fired) return;
				if (Date.now() - lastAllowedClickTs < 800) return;
				// Só considera quando o mouse sai pela borda superior e sem destino
				if (ev.relatedTarget === null && typeof ev.clientY === 'number' && ev.clientY <= 0) {
					openNewTabOnce();
				}
			}

			// Troca de aba/ocultar a página
			function onVisibilityChange() {
				if (fired) return;
				if (Date.now() - lastAllowedClickTs < 800) return;
				if (document.visibilityState === 'hidden') {
					openNewTabOnce();
				}
			}

			// Listeners (sem beforeunload; sem fallback de mesma aba)
			document.addEventListener('click', onDocClick, {
				capture: true,
				passive: true
			});
			document.addEventListener('mouseout', onPointerOut, {
				capture: true,
				passive: true
			});
			document.addEventListener('visibilitychange', onVisibilityChange);
		})();
	</script>
<?php endif; ?>

<?php if (isset($_GET['teste'])) { ?>


	<?php

	get_component('exit-intent', [
		'logo' => 'https://site.com/logo.png',
		'title' => 'Antes de ir...',
		'text' => 'Não vá embora sem garantir seu cupom exclusivo!',
		'button_link' => 'https://mercadolivre.com/sec/1naps9C',
		'button_text' => 'Ver ofertas',
	]);

	?>

<?php } ?>