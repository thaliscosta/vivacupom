<?php

if (!defined('ABSPATH')) exit;



function delete_all_loja_confiavel_posts()
{
    $args = [
        'post_type'      => 'loja-confiavel',
        'post_status'    => 'any',
        'posts_per_page' => 100,
        'fields'         => 'ids',
    ];

    $posts = get_posts($args);

    foreach ($posts as $post_id) {
        wp_delete_post($post_id, true); // true = força exclusão permanente (sem ir para lixeira)
    }

    if (!empty($posts)) {
        // Continua até esvaziar tudo
        echo '<meta http-equiv="refresh" content="1">';
    } else {
        echo 'Todos os posts "loja-confiavel" foram deletados.';
    }

    exit;
}


add_action('init', function () {
    //delete_all_loja_confiavel_posts();
});



function create_loja_confiavel_posts_from_terms_batch($limit = 50, $offset = 0)
{
    // Pega termos com controle de offset
    $terms = get_terms([
        'taxonomy'   => 'loja',
        'hide_empty' => false,
        'number'     => $limit,
        'offset'     => $offset,
    ]);

    if (is_wp_error($terms) || empty($terms)) {
        return 0;
    }

    $created = 0;

    // Performance: evita contagem de termos e flush de cache
    wp_defer_term_counting(true);
    wp_suspend_cache_addition(true);

    foreach ($terms as $term) {
        // Verifica diretamente via get_posts para menos sobrecarga
        $existing = get_posts([
            'post_type'      => 'loja-confiavel',
            'meta_key'       => 'related_loja_term',
            'meta_value'     => (string) $term->term_id,
            'posts_per_page' => 1,
            'fields'         => 'ids',
            'no_found_rows'  => true,
        ]);

        // Se não existir post vinculado a esse termo
        if (empty($existing)) {
            // Cria post
            wp_insert_post([
                'post_type'   => 'loja-confiavel',
                'post_title'  => 'A loja ' . $term->name . ' é confiável?',
                'post_name'   => $term->slug,
                'post_status' => 'publish',
                'meta_input'  => [
                    'related_loja_term' => (string) $term->term_id,
                ],
            ]);
            $created++;
        }
    }

    // Reativa comportamentos padrão
    wp_defer_term_counting(false);
    wp_suspend_cache_addition(false);

    return $created;
}


// add_action('admin_init', function () {
//     if (isset($_GET['executar_lote_lojas']) && current_user_can('administrator')) {
//         $offset = 0;
//         $limit = 50;

//         do {
//             $created = create_loja_confiavel_posts_from_terms_batch($limit, $offset);
//             echo "Criados $created posts no offset $offset<br>";
//             $offset += $limit;
//         } while ($created > 0);

//         exit("Finalizado.");
//     }
// });



function get_shop_affiliate_link($taxonomy)
{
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

    return $link_afiliado;
}



function wp_start_custom_search_template($template)
{
    global $wp_query;

    if (!$wp_query->is_search) {
        return $template;
    }

    $post_type = get_query_var('post_type');

    $templates = [
        'loja-confiavel' => 'page-loja-confiavel.php',
    ];

    if (array_key_exists($post_type, $templates)) {
        $new_template = locate_template($templates[$post_type]);
        if (!empty($new_template)) {
            return $new_template;
        }
    }

    return $template;
}

add_filter('template_include', 'wp_start_custom_search_template');
