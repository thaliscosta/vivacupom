<?php

add_action('acf/init', function () {

    acf_add_options_page(array(
        'page_title' => 'Geral',
        'menu_slug' => 'geral',
        'position' => 5,
        'redirect' => false,
    ));

    acf_add_options_page(array(
        'page_title' => 'Idioma do Website',
        'menu_slug' => 'website-language',
        'parent_slug' => 'geral',
        'position' => '',
        'redirect' => false,
    ));

    acf_add_options_page(array(
        'page_title' => 'Aparência',
        'menu_slug' => 'aparencia',
        'parent_slug' => 'geral',
        'position' => '',
        'redirect' => false,
    ));
});
