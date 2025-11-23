<?php

add_action('template_redirect', 'redirect_search_to_store_taxonomy');
function redirect_search_to_store_taxonomy()
{
    // Verifica se é uma busca
    if (is_search() && !is_admin()) {

        $search_query = get_query_var('s');

        if ($search_query) {
            // Tenta encontrar um termo da taxonomia 'loja' com esse nome
            $term = get_term_by('name', $search_query, 'loja');

            if ($term && !is_wp_error($term)) {
                // Redireciona para a URL da taxonomia

                if (isset($_GET['post_type'])) {
                    wp_redirect(site_url('loja-confiavel/' . $term->slug));
                } else {
                    wp_redirect(get_term_link($term));
                }

                exit;
            }
        }
    }
}
