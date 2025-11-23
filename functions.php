<?php

date_default_timezone_set('America/Sao_Paulo');

add_theme_support('post-thumbnails', ['post', 'page', 'produto', 'loja-confiavel']);

if (!defined('ABSPATH')) {
	echo 'Inicie WordPress';
	exit;
}

if (!function_exists('get_field') && !is_admin()) {
	echo 'Ative o ACF PRO';
	exit;
}

add_theme_support('post-thumbnails', ['post']);
add_theme_support('menus');

require_once get_template_directory() . '/includes/register/_index.php';
require_once get_template_directory() . '/acf-blocks/_index.php';
require_once get_template_directory() . '/includes/extensao-chrome/api.php';
include 'includes/api/api-social-soul.php';
include 'includes/api/api-awin.php';

require_once get_template_directory() . '/includes/hooks/_index.php';
require_once get_template_directory() . '/includes/global/_index.php';
require_once get_template_directory() . '/plugins/_index.php';


/**
 * Register custom navigation menus.
 */
function cc_register_menus()
{
	register_nav_menus(array(
		'header_menu'   => __('Header Menu', 'header-menu'),
		'footer_menu_1'   => __('Footer Menu 1', 'footer-menu-1'),
		'footer_menu_2'   => __('Footer Menu 2', 'footer-menu-2'),
		'footer_menu_3'   => __('Footer Menu 3', 'footer-menu-3'),
	));
}
add_action('init', 'cc_register_menus');



add_filter('show_admin_bar', 'cc_disable_admin_bar_on_store_taxonomy');
function cc_disable_admin_bar_on_store_taxonomy($show)
{
	if (is_tax('loja')) {
		return false;
	}
	return $show;
}

function enable_gutenberg_for_posts_only($use_block_editor, $post_type)
{
	if ($post_type === 'cupom' || $post_type === 'produto') {
		return false;
	}
	return true;
}
add_filter('use_block_editor_for_post_type', 'enable_gutenberg_for_posts_only', 10, 2);


function custom_admin_styles()
{
	wp_enqueue_style('custom_admin_style', get_template_directory_uri() . '/assets/css/admin.min.css');
}
add_action('admin_enqueue_scripts', 'custom_admin_styles');




function get_file($filename)
{
	if (file_exists(get_template_directory() . '/' . $filename)) {
		$time = filemtime(get_template_directory() . '/' . $filename);
		$file_url = get_template_directory_uri() . '/' . $filename . '?v=' . $time;
		return $file_url;
	}
}








function limitString($string, $length)
{
	$stringLength = strlen($string);

	if ($stringLength > $length) {

		$string = substr($string, 0, $length) . '...';
	} else if ($stringLength < $length) {

		$string = str_pad($string, $length);
	}

	return $string;
}


//quantidade de minutos para leitura do post
function minutosLeitura($postId)
{
	$content = get_post_field('post_content', $postId);
	$char_count = mb_strlen(strip_tags($content), "UTF-8");
	$min = ceil($char_count / 1200);
	return $min;
}





// Adicionar o filtro ao painel
function adicionar_filtro_taxonomia_loja()
{
	global $typenow;

	if ($typenow == 'cupom') {
		$taxonomy = 'loja';
		$current_taxonomy = isset($_GET[$taxonomy]) ? $_GET[$taxonomy] : '';

		$terms = get_terms(array(
			'taxonomy' => $taxonomy,
			'hide_empty' => false,
		));

		echo "<select name='$taxonomy' id='$taxonomy' class='postform'>";
		echo "<option value=''>Todas as Lojas</option>";

		foreach ($terms as $term) {
			echo '<option value="' . $term->slug . '" ' . selected($current_taxonomy, $term->slug, false) . '>' . $term->name . '</option>';
		}

		echo "</select>";
	}
}

add_action('restrict_manage_posts', 'adicionar_filtro_taxonomia_loja');

// Aplicar o filtro
function aplicar_filtro_taxonomia_loja($query)
{
	if (is_admin() && $query->is_main_query()) {
		global $pagenow;

		$taxonomy = 'loja';

		if ($pagenow == 'edit.php' && isset($_GET[$taxonomy]) && $_GET[$taxonomy] != '') {
			$term_slug = $_GET[$taxonomy];

			$query->set('tax_query', array(
				array(
					'taxonomy' => $taxonomy,
					'field' => 'slug',
					'terms' => $term_slug,
				),
			));
		}
	}
}

add_action('pre_get_posts', 'aplicar_filtro_taxonomia_loja');


// Adicionar coluna personalizada à página de listagem de posts
function adicionar_coluna_taxonomia_loja($columns)
{
	$columns['taxonomia_loja'] = 'Loja';
	return $columns;
}
add_filter('manage_cupom_posts_columns', 'adicionar_coluna_taxonomia_loja');

// Preencher a coluna personalizada com os valores da taxonomia
function preencher_coluna_taxonomia_loja($column, $post_id)
{
	if ($column === 'taxonomia_loja') {
		$terms = get_the_terms($post_id, 'loja');
		if ($terms && !is_wp_error($terms)) {
			$term_names = array();
			foreach ($terms as $term) {
				$term_names[] = $term->name;
			}
			echo implode(', ', $term_names);
		}
	}
}
add_action('manage_cupom_posts_custom_column', 'preencher_coluna_taxonomia_loja', 10, 2);











add_filter('wpseo_breadcrumb_links', 'adicionar_nome_taxonomia_na_breadcrumb');
function adicionar_nome_taxonomia_na_breadcrumb($links)
{
	global $wp_query;

	if (is_tax('loja')) {
		$term = $wp_query->get_queried_object();
		$taxonomy = get_taxonomy($term->taxonomy);

		array_splice($links, 1, 0, array(
			array(
				'url' => site_url('lojas/'),
				'text' => $taxonomy->labels->singular_name,
			),
		));
	}

	return $links;
}


add_filter('wpseo_breadcrumb_separator', 'cupom_certo_change_breadcrumb_separator');
function cupom_certo_change_breadcrumb_separator()
{
	$arrow_icon = '<svg width="20" height="20" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg">
	<g clip-path="url(#clip0_1966_11042)">
	<path d="M7.5 5L12.5 10L7.5 15" stroke-width="1.67118" stroke-linecap="round" stroke-linejoin="round"/>
	</g>
	<defs>
	<clipPath id="clip0_1966_11042">
	<rect width="20" height="20" fill="white"/>
	</clipPath>
	</defs></svg>';

	return $arrow_icon;
}









function cupomcerto_deregister_javascript()
{
	if (!is_front_page()) {
		wp_deregister_script('contact-form-7');
	}
}

function cupomcerto_deregister_styles()
{
	if (!is_front_page()) {
		wp_deregister_style('contact-form-7');
	}
}

add_action('wp_print_scripts', 'cupomcerto_deregister_javascript', 100);
add_action('wp_print_styles', 'cupomcerto_deregister_styles', 100);




add_action('template_redirect', function () {
	if (is_search() && isset($_GET['s'])) {

		// Termo digitado pelo usuário
		$search = strtolower(trim($_GET['s']));

		// Lista de termos que devem redirecionar
		$termos_redirecionar = [
			'olimpi swift',
			'swift',
			'olimpikus swift',
			'olimpikus',
			'olympikus',
			'olympikus swift',
			'olimpi'
		];

		if (in_array($search, $termos_redirecionar)) {

			// Link de destino no Google (pode alterar para qualquer URL)
			$url = 'https://tidd.ly/42OYxTw';

			// Redirecionar
			wp_redirect($url);
			exit;
		}
	}
});
