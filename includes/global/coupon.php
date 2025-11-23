<?php

function get_coupon_info($id)
{
    $store_terms = wp_get_post_terms($id, 'loja');
    $store_logo = !empty($store_terms) ? get_field('logo_loja', $store_terms[0]) : false;
    $store_name = (!empty($store_terms) && isset($store_terms[0]->name)) ? $store_terms[0]->name : '';
    $store_slug = (!empty($store_terms) && isset($store_terms[0]->slug)) ? $store_terms[0]->slug : '';

    // Verificar se o cupom está expirado
    $data_expiracao = get_field('data_expiracao', $id);
    $expired = false;
    if (!empty($data_expiracao)) {
        $data_expiracao_timestamp = strtotime($data_expiracao); // Converte a data do ACF para timestamp
        $hoje_timestamp = strtotime(date('Y-m-d')); // Data atual no formato correto
        if ($data_expiracao_timestamp < $hoje_timestamp) {
            $expired = true;
        }
    }

    // Geração de "coupons_used_today"
    $today = date('Y-m-d');
    $transient_key = 'coupon_used_today_' . $id . '_' . $today;
    $coupons_used_today = get_transient($transient_key);

    if ($coupons_used_today === false) {
        $coupons_used_today = rand(65, 800);
        set_transient($transient_key, $coupons_used_today, DAY_IN_SECONDS);
    }


    //temporario
    $link_afiliado = get_field('link_afiliado', $id);
    if ($store_slug == 'dafiti') {
        $link_afiliado = 'https://tidd.ly/3W5GBAc';
    }

    return [
        'id' => $id,
        'name' => get_the_title($id),
        'store_name' => $store_name,
        'store_logo' => $store_logo,
        'url' => get_the_permalink($id),
        'category' => wp_get_post_terms($id, 'categoria-cupom'),
        'top_paragraph' => get_field('paragrafo_topo', $id),
        'type' => get_field('tipo_cupom', $id),
        'offer_text' =>  get_field('texto_oferta', $id),
        'code' => get_field('codigo_cupom', $id),
        'has_single' => get_field('has_single', $id),
        'affiliate_link' => $link_afiliado,
        'slug' => get_post_field('post_name', $id),
        'expiration_date' => $data_expiracao,
        'expired' => $expired,
        'custom_button_text' => get_field('texto_personalizado_botao', $id),
        'coupons_used_today' => $coupons_used_today,
    ];
}


function get_coupon_list()
{
    $current_taxonomy = get_queried_object();

    if (!is_tax('loja') || !isset($current_taxonomy->term_id)) {
        return [];
    }

    $featured_coupon = get_field('cupom_destaque', $current_taxonomy);

    $base_args = [
        'post_type' => 'cupom',
        'fields' => 'ids',
        'tax_query' => [
            [
                'taxonomy' => 'loja',
                'field' => 'term_id',
                'terms' => $current_taxonomy->term_id,
            ],
        ],
    ];

    if ($featured_coupon) {
        $base_args['post__not_in'] = [$featured_coupon];
    }

    $non_promoted_coupons = get_posts(array_merge($base_args, [
        'posts_per_page' => 120,
        'meta_query' => [
            [
                'key' => 'promotion_id',
                'compare' => 'NOT EXISTS',
            ],
        ],
    ]));

    $promoted_coupons = get_posts(array_merge($base_args, [
        'posts_per_page' => 120,
        'meta_query' => [
            [
                'key' => 'promotion_id',
                'compare' => 'EXISTS',
            ],
        ],
    ]));

    $coupons = array_merge($non_promoted_coupons, $promoted_coupons);

    if ($featured_coupon) {
        array_unshift($coupons, $featured_coupon);
    }

    return $coupons;
}

function get_coupon_count()
{

    if (!is_tax('loja')) {
        return;
    }

    $coupons = get_coupon_list();

    $counts = [
        'codigo' => 0,
        'link' => 0,
    ];

    foreach ($coupons as $id) {
        $type = get_field('tipo_cupom', $id);

        if ($type === 'codigo') {
            $counts['codigo']++;
        } elseif ($type === 'link') {
            $counts['link']++;
        }
    }

    return $counts;
}
