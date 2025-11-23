<?php

function cc_custom_rewrite_rules()
{
    add_rewrite_rule(
        '^cupom-desconto-([^/]+)/?$',
        'index.php?loja=$matches[1]',
        'top'
    );
}
add_action('init', 'cc_custom_rewrite_rules');

function cc_custom_taxonomy_rewrite_slug($args, $taxonomy)
{
    if ($taxonomy === 'loja') {
        $args['rewrite']['slug'] = 'cupom-desconto';
    }
    return $args;
}
add_filter('register_taxonomy_args', 'cc_custom_taxonomy_rewrite_slug', 10, 2);

function cc_custom_loja_permalink($url, $term, $taxonomy)
{
    if ($taxonomy === 'loja') {
        $url = home_url('/cupom-desconto-' . $term->slug . '/');
    }
    return $url;
}
add_filter('term_link', 'cc_custom_loja_permalink', 10, 3);

function cc_custom_loja_canonical($canonical)
{
    if (is_tax('loja')) {
        $term = get_queried_object();
        if ($term) {
            $canonical = home_url('/cupom-desconto-' . $term->slug . '/');
        }
    }
    return $canonical;
}
add_filter('wpseo_canonical', 'cc_custom_loja_canonical');

function cc_remove_next_prev_link()
{
    if (is_tax('loja')) {
        add_filter('wpseo_next_rel_link', '__return_false');
        add_filter('wpseo_prev_rel_link', '__return_false');
    }
}
add_action('wp', 'cc_remove_next_prev_link');
