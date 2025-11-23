<?php
if (!defined('ABSPATH')) exit;

$titulo_produto = get_field('titulo_produto');
$imagem_produto = get_field('imagem_produto');

$links = [
	'amazon' => [
		'url'   => get_field('link_amazon_produto'),
		'label' => 'Ver na Amazon',
		'class' => 'btn min amazon',
		'color' => '#FF9900'
	],
	'mercado_livre' => [
		'url'   => get_field('link_mercado_livre'),
		'label' => 'Ver no Mercado Livre',
		'class' => 'btn min mercado-livre',
		'color' => '#FFE600'
	],
	'olympicus' => [
		'url'   => get_field('link_olympikus'),
		'label' => 'Ver na Olympikus',
		'class' => 'btn min olympikus',
		'color' => '#0A3D91'
	],
	'centauro' => [
		'url'   => get_field('link_centauro'),
		'label' => 'Ver na Centauro',
		'class' => 'btn min centauro',
		'color' => '#E30000'
	],
];
?>

<?php if (is_admin()) : ?>

	<div class="label-bloco-admin">
		<?php echo esc_html($titulo_produto); ?>
	</div>

<?php else : ?>

	<div class="bloco-produto-artigo">

		<?php if (!empty($imagem_produto['sizes']['medium'])) : ?>
			<div class="bloco-produto-artigo-img">
				<img
					src="<?php echo esc_url($imagem_produto['sizes']['medium']); ?>"
					alt="<?php echo esc_attr($titulo_produto); ?>"
					title="<?php echo esc_attr($titulo_produto); ?>"
					loading="lazy"
					decoding="async">
			</div>
		<?php endif; ?>

		<div class="bloco-produto-artigo-info">
			<div class="bloco-produto-artigo-info--nome">
				<?php echo esc_html($titulo_produto); ?>
			</div>

			<div class="bloco-produto-artigo-info--btns">
				<?php foreach ($links as $link) : ?>
					<?php if (!empty($link['url'])) : ?>
						<a
							href="<?php echo esc_url($link['url']); ?>"
							target="_blank"
							rel="nofollow noopener noreferrer"
							class="<?php echo esc_attr($link['class']); ?>"
							style="background-color: <?php echo esc_attr($link['color']); ?>;">
							<?php echo esc_html($link['label']); ?>
						</a>
					<?php endif; ?>
				<?php endforeach; ?>
			</div>
		</div>

	</div>

<?php endif; ?>