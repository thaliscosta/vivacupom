<?php

/**
 * Adiciona dados estruturados Schema.org tipo "Store" para páginas de loja
 */
function cc_store_schema_jsonld()
{
    if (!is_tax('loja')) {
        return;
    }

    $taxonomy = get_queried_object();

    $store_name      = $taxonomy->name ?? '';
    $store_permalink = get_term_link($taxonomy->term_id);
    $store_logo      = get_field('logo_loja', $taxonomy);
    $store_url       = get_field('link_loja', $taxonomy);
    $store_rating    = get_field('avaliacao_media', $taxonomy);
    $store_reviews   = get_field('quantidade_avaliacoes', $taxonomy);

    // Fallback se o link_loja estiver vazio
    if (empty($store_url)) {
        $store_url = $store_permalink;
    }

    // Verifica se os principais dados estão preenchidos
    if (empty($store_name) || empty($store_logo) || empty($store_url)) {
        return; // não imprime nada
    }

    // Monta o schema básico
    $schema = [
        '@context' => 'https://schema.org',
        '@type' => 'Store',
        'name' => $store_name,
        'url' => $store_url,
        'image' => $store_logo,
        'mainEntityOfPage' => $store_permalink,
    ];

    // Adiciona descrição se existir
    if (has_excerpt()) {
        $schema['description'] = get_the_excerpt();
    }

    // Adiciona avaliação somente se ambos existirem
    if (!empty($store_rating) && !empty($store_reviews)) {
        $schema['aggregateRating'] = [
            '@type' => 'AggregateRating',
            'ratingValue' => (float) $store_rating,
            'reviewCount' => (int) $store_reviews
        ];
    }

    // Imprime o JSON-LD
    echo '<script type="application/ld+json">' .
        wp_json_encode($schema, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT) .
        '</script>';
}
add_action('wp_head', 'cc_store_schema_jsonld');
