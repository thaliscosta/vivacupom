<?php

if (!defined('ABSPATH')) exit;

if (!function_exists('get_field')) {
	exit;
}

add_action('init', 'register_acf_blocks');
function register_acf_blocks()
{
	acf_register_block_type([
		'name'            => 'produto_artigo',
		'title'           => __('Produto Artigo', 'cupom_certo'),
		'render_template' => 'acf-blocks/produto-artigo.php',
		'icon'            => 'grid-view',
		'mode'            => 'auto',
		'keywords'        => ['produto-artigo'],
	]);
	acf_register_block_type([
		'name'            => 'loja',
		'title'           => __('Loja', 'cupom_certo'),
		'render_template' => 'acf-blocks/loja.php',
		'icon'            => 'grid-view',
		'mode'            => 'auto',
		'keywords'        => ['loja'],
	]);


	/*Tools*/
	acf_register_block_type([
		'name'            => 'coupon-calculator',
		'title'           => __('Calculadora de Cupons', 'cupom_certo'),
		'render_template' => 'acf-blocks/tools/coupon-calculator.php',
		'icon'            => 'grid-view',
		'mode'            => 'auto',
		'keywords'        => ['Calculadora de cupons'],
	]);
	acf_register_block_type([
		'name'            => 'shopping-list',
		'title'           => __('Lista de Compras', 'cupom_certo'),
		'render_template' => 'acf-blocks/tools/shopping-list.php',
		'icon'            => 'grid-view',
		'mode'            => 'auto',
		'keywords'        => ['Lista de Compras'],
	]);
}
