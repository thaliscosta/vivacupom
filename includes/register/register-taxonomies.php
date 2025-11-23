<?php

add_action('init', function () {
    register_taxonomy('categoria-cupom', array(
        0 => 'cupom',
    ), array(
        'labels' => array(
            'name' => 'Categorias',
            'singular_name' => 'Categoria',
            'menu_name' => 'Categorias',
            'all_items' => 'Todos as Categorias',
            'edit_item' => 'Editar Categoria',
            'view_item' => 'Ver Categoria',
            'update_item' => 'Atualizar Categoria',
            'add_new_item' => 'Adicionar nova Categoria',
            'new_item_name' => 'Novo nome de Categoria',
            'search_items' => 'Pesquisar Categoria',
            'popular_items' => 'Categorias populares',
            'separate_items_with_commas' => 'Separe categoria-cupom com vírgulas',
            'add_or_remove_items' => 'Adicionar ou remover categoria-cupom',
            'choose_from_most_used' => 'Escolha entre categoria-cupom mais comuns',
            'not_found' => 'Não foi possível encontrar categoria-cupom',
            'no_terms' => 'Não há categoria-cupom',
            'items_list_navigation' => 'Navegação na lista de categoria-cupom',
            'items_list' => 'Lista de categoria-cupom',
            'back_to_items' => '← Ir para categoria-cupom',
            'item_link' => 'Link de Categoria',
            'item_link_description' => 'Um link para um categoria',
        ),
        'public' => true,
        'show_in_menu' => true,
        'show_in_rest' => false,
        'meta_box_cb' => false,
    ));

    register_taxonomy('loja', array(
        0 => 'cupom',
    ), array(
        'labels' => array(
            'name' => 'Loja',
            'singular_name' => 'Lojas',
            'menu_name' => 'Lojas',
            'all_items' => 'Todas as Lojas',
            'edit_item' => 'Editar Loja',
            'view_item' => 'Ver Loja',
            'update_item' => 'Atualizar Loja',
            'add_new_item' => 'Adicionar nova Loja',
            'new_item_name' => 'Novo nome de Loja',
            'search_items' => 'Pesquisar Loja',
            'not_found' => 'Não foi possível encontrar loja',
            'no_terms' => 'Não há lojas',
            'items_list_navigation' => 'Navegação na lista de Loja',
            'items_list' => 'Lista de Loja',
            'back_to_items' => '← Ir para loja',
            'item_link' => 'Link de Lojas',
            'item_link_description' => 'Um link para um lojas',
        ),
        'public' => true,
        'show_in_menu' => true,
        'show_in_rest' => false,
        'meta_box_cb' => false,
    ));
});
