<?php
if (!is_page('lojas')) {
	get_component('glossario-footer');
}
?>

<?php
$group_whats_activate = get_field('group_whats_activate', 'option');
$group_whats_link = get_field('group_whats_link', 'option');
if ($group_whats_activate == true) {
?>

	<a href="<?php echo $group_whats_link; ?>" class="btn-whats-group" target="_blank" rel="nofollow">
		<?php get_svg('whatsapp.svg'); ?>
		Grupo de Ofertas <br> no WhatsApp
	</a>

<?php } ?>

<footer>

	<?php
	$text_footer = get_field('text_footer', 'option');
	$email_footer = get_field('email_footer', 'option');
	$title_menu_footer_1 = get_field('title_menu_footer_1', 'option');
	$title_menu_footer_2 = get_field('title_menu_footer_2', 'option');
	$title_menu_footer_3 = get_field('title_menu_footer_3', 'option');
	$copyright_footer = get_field('copyright_footer', 'option');
	?>

	<div class="container">
		<div class="grid">

			<div class="item">
				<a href="<?= site_url('/') ?>" title="Ir para home" class="logo">
					cupom<span>certo</span>
				</a>

				<?php if ($text_footer) { ?>
					<p><?= $text_footer; ?></p>
				<?php } ?>


				<?php if ($email_footer) { ?>
					<a href="mailto:<?= $email_footer; ?>" class="email"><?= $email_footer; ?></a>
				<?php } ?>

				<div class="social">
					<a href="https://twitter.com/CertoCupom" target="_blank" title="Twitter">
						<?php get_svg('icos/twitter.svg'); ?>
					</a>
				</div>

			</div>

			<div class="item">

				<?php if ($title_menu_footer_1) { ?>
					<h3><?= $title_menu_footer_1; ?></h3>
				<?php } ?>

				<?php
				wp_nav_menu(array(
					'theme_location' => 'footer_menu_1',
				));
				?>
			</div>

			<div class="item">

				<?php if ($title_menu_footer_2) { ?>
					<h3><?= $title_menu_footer_2; ?></h3>
				<?php } ?>

				<?php
				wp_nav_menu(array(
					'theme_location' => 'footer_menu_2',
				));
				?>
			</div>

			<div class="item">
				<?php if ($title_menu_footer_3) { ?>
					<h3><?= $title_menu_footer_3; ?></h3>
				<?php } ?>
				<?php
				wp_nav_menu(array(
					'theme_location' => 'footer_menu_3',
				));
				?>
			</div>

		</div>
	</div>

</footer>

<div class="copy">
	<span>&copy 2023 - <?= date('Y'); ?>
		<?php if ($copyright_footer) { ?>
			<?= $copyright_footer; ?>
		<?php } ?>
	</span>
</div>

<div id="instalar-app">
	<strong>App Cupom Certo</strong>
	<p>
		Instale o nosso app na sua tela inicial <br>
		para uma melhor experiência
	</p>
	<ul>
		<li>As melhores promoções na palma da sua mão</li>
		<li>Cupons de desconto imperdíveis</li>
		<li>Promoções todos os dias</li>
	</ul>
	<div>
		Clique no ícone ao lado da barra de URL
	</div>
</div>

<script src="<?= get_file('assets/js/plugins/jquery.min.js'); ?>"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery-maskmoney/3.0.2/jquery.maskMoney.min.js"></script>
<script src="<?= get_file('assets/js/plugins/jquery-mask.js'); ?>"></script>
<script src="<?= get_file('assets/js/plugins/fancybox.js'); ?>"></script>
<script src="<?= get_file('assets/js/plugins/swiper.js'); ?>"></script>
<script src="<?= get_file('assets/js/main.js'); ?>"></script>

<?php wp_footer(); ?>

</body>

</html>