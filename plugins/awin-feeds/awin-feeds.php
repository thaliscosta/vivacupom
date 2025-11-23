<?php

/**
 * Importação de produtos Awin → CPT 'produto' + ACF
 */

// CRON diário
add_action('init', function () {
    if (!wp_next_scheduled('atualizar_produtos_awin')) {
        wp_schedule_event(time(), 'daily', 'atualizar_produtos_awin');
    }
});
add_action('atualizar_produtos_awin', 'importar_produtos_awin_csv');

// Rodar manualmente via URL: ?rodar_awin_csv=1
add_action('init', function () {
    if (isset($_GET['rodar_awin_csv']) && $_GET['rodar_awin_csv'] === '1') {
        importar_produtos_awin_csv();
        echo '<pre>✅ Importação CSV da Awin concluída.</pre>';
        exit;
    }
});

function importar_produtos_awin_csv()
{

    require_once(ABSPATH . 'wp-admin/includes/media.php');
    require_once(ABSPATH . 'wp-admin/includes/file.php');
    require_once(ABSPATH . 'wp-admin/includes/image.php');

    // URL do feed (ajuste com sua API key e columns)
    $feeds = get_field('awin_feeds');
    $url = 'https://productdata.awin.com/datafeed/download/apikey/e856f4e115412c02000f7f1ff36bf871/language/pt/fid/91869/rid/0/hasEnhancedFeeds/0/columns/aw_deep_link,product_name,aw_product_id,merchant_product_id,merchant_image_url,description,merchant_category,search_price,merchant_name,merchant_id,category_name,category_id,aw_image_url,currency,store_price,delivery_cost,merchant_deep_link,language,last_updated,display_price,data_feed_id,brand_name,brand_id,colour,product_short_description,specifications,condition,product_model,model_number,dimensions,keywords,promotional_text,product_type,commission_group,merchant_product_category_path,merchant_product_second_category,merchant_product_third_category,rrp_price,saving,savings_percent,base_price,base_price_amount,base_price_text,product_price_old,delivery_restrictions,delivery_weight,warranty,terms_of_contract,delivery_time,in_stock,stock_quantity,valid_from,valid_to,is_for_sale,web_offer,pre_order,stock_status,size_stock_status,size_stock_amount,merchant_thumb_url,large_image,alternate_image,aw_thumb_url,alternate_image_two,alternate_image_three,alternate_image_four,reviews,average_rating,rating,number_available,custom_1,custom_2,custom_3,custom_4,custom_5,custom_6,custom_7,custom_8,custom_9,ean,isbn,upc,mpn,parent_product_id,product_GTIN,basket_link,Fashion%3Asuitable_for,Fashion%3Acategory,Fashion%3Asize,Fashion%3Amaterial,Fashion%3Apattern,Fashion%3Aswatch/format/csv/delimiter/%2C/compression/zip/adultcontent/1/';

    // Diretório temporário
    $upload = wp_upload_dir();
    $tmp_dir = $upload['basedir'] . '/awin-temp';
    if (!file_exists($tmp_dir)) wp_mkdir_p($tmp_dir);
    $zip = $tmp_dir . '/feed.zip';

    // Baixa o arquivo
    $response = wp_remote_get($url, ['timeout' => 120]);
    if (is_wp_error($response)) return;

    file_put_contents($zip, wp_remote_retrieve_body($response));

    // Descompacta
    $zipper = new ZipArchive;
    if ($zipper->open($zip) === TRUE) {
        $zipper->extractTo($tmp_dir);
        $zipper->close();
    } else {
        return;
    }

    // Pega CSV
    $files = glob("$tmp_dir/*.csv");
    if (!$files) return;
    $csv = $files[0];

    // Abrir CSV
    if (($handle = fopen($csv, "r")) !== FALSE) {
        $header = fgetcsv($handle);

        // Campos simples (texto/número)
        $campos_simples = [
            'aw_deep_link',
            'product_name',
            'aw_product_id',
            'merchant_product_id',
            'description',
            'merchant_category',
            'search_price',
            'merchant_name',
            'merchant_id',
            'category_name',
            'category_id',
            'currency',
            'store_price',
            'delivery_cost',
            'merchant_deep_link',
            'language',
            'last_updated',
            'display_price',
            'data_feed_id',
            'brand_name',
            'brand_id',
            'colour',
            'product_short_description',
            'specifications',
            'condition',
            'product_model',
            'model_number',
            'dimensions',
            'keywords',
            'promotional_text',
            'product_type',
            'base_price',
            'base_price_text',
            'saving',
            'rrp_price',
            'savings_percent',
            'base_price_amount',
            'product_price_old',
            'reviews',
            'average_rating',
            'rating',
            'number_available',
            'ean',
            'isbn',
            'upc',
            'mpn',
            'parent_product_id',
            'product_GTIN',
            'in_stock',
            'stock_quantity',
            'valid_from',
            'valid_to',
            'is_for_sale',
            'web_offer',
            'pre_order',
            'stock_status',
            'size_stock_status',
            'size_stock_amount',
            'delivery_restrictions',
            'delivery_weight',
            'warranty',
            'terms_of_contract',
            'delivery_time',
            'commission_group',
            'merchant_product_category_path',
            'merchant_product_second_category',
            'merchant_product_third_category'
        ];

        // Campos de imagem
        $campos_imagem = [
            'merchant_image_url',
            'aw_image_url',
            'merchant_thumb_url',
            'large_image',
            'alternate_image',
            'aw_thumb_url',
            'alternate_image_two',
            'alternate_image_three',
            'alternate_image_four'
        ];

        while (($data = fgetcsv($handle)) !== FALSE) {
            $produto = array_combine($header, $data);

            if (empty($produto['product_name'])) continue;

            // Verifica por SKU
            $existente = get_posts([
                'post_type' => 'produto',
                'meta_key' => 'merchant_product_id',
                'meta_value' => $produto['merchant_product_id'],
                'posts_per_page' => 1,
                'fields' => 'ids'
            ]);

            $post_data = [
                'post_title' => sanitize_text_field($produto['product_name']),
                'post_type' => 'produto',
                'post_status' => 'publish'
            ];

            $post_id = $existente ? wp_update_post(array_merge($post_data, ['ID' => $existente[0]])) : wp_insert_post($post_data);

            // Salva todos os campos simples no ACF
            foreach ($campos_simples as $campo) {
                if (isset($produto[$campo])) {
                    update_field($campo, $produto[$campo], $post_id);
                }
            }

            // Imagens
            foreach ($campos_imagem as $campo_img) {
                if (!empty($produto[$campo_img])) {
                    $img_id = media_sideload_image($produto[$campo_img], $post_id, '', 'id');
                    if (!is_wp_error($img_id)) update_field($campo_img, $img_id, $post_id);
                }
            }

            // Histórico de preço
            $preco = floatval($produto['search_price'] ?? 0);
            $hoje = date('Y-m-d');
            $historico = get_field('produto_preco_historico', $post_id);
            if (!$historico) $historico = [];
            $ultimo = end($historico);
            if (!$ultimo || $ultimo['data'] !== $hoje) {
                $historico[] = ['data' => $hoje, 'preco' => $preco];
                update_field('produto_preco_historico', $historico, $post_id);
            }
        }
        fclose($handle);
    }

    unlink($csv);
    unlink($zip);
}





















if (function_exists('acf_add_local_field_group')) :

    acf_add_local_field_group(array(
        'key' => 'group_awin_produto',
        'title' => 'Dados do Produto - Awin',
        'fields' => array(
            array(
                'key'   => 'field_product_name',
                'label' => 'Nome do Produto',
                'name'  => 'product_name',
                'type'  => 'text',
            ),
            array(
                'key'   => 'field_aw_product_id',
                'label' => 'AW Product ID',
                'name'  => 'aw_product_id',
                'type'  => 'text',
            ),
            array(
                'key'   => 'field_merchant_product_id',
                'label' => 'Merchant Product ID (SKU)',
                'name'  => 'merchant_product_id',
                'type'  => 'text',
            ),
            array(
                'key'   => 'field_product_GTIN',
                'label' => 'GTIN',
                'name'  => 'product_GTIN',
                'type'  => 'text',
            ),
            array(
                'key'   => 'field_ean',
                'label' => 'EAN',
                'name'  => 'ean',
                'type'  => 'text',
            ),
            array(
                'key'   => 'field_isbn',
                'label' => 'ISBN',
                'name'  => 'isbn',
                'type'  => 'text',
            ),
            array(
                'key'   => 'field_upc',
                'label' => 'UPC',
                'name'  => 'upc',
                'type'  => 'text',
            ),
            array(
                'key'   => 'field_mpn',
                'label' => 'MPN / Modelo',
                'name'  => 'mpn',
                'type'  => 'text',
            ),
            array(
                'key'   => 'field_parent_product_id',
                'label' => 'Produto Pai (variação)',
                'name'  => 'parent_product_id',
                'type'  => 'text',
            ),
            array(
                'key'   => 'field_aw_deep_link',
                'label' => 'Link de Afiliado (Awin)',
                'name'  => 'aw_deep_link',
                'type'  => 'url',
            ),
            array(
                'key'   => 'field_merchant_deep_link',
                'label' => 'Link da Loja',
                'name'  => 'merchant_deep_link',
                'type'  => 'url',
            ),
            array(
                'key'   => 'field_merchant_name',
                'label' => 'Nome da Loja',
                'name'  => 'merchant_name',
                'type'  => 'text',
            ),
            array(
                'key'   => 'field_merchant_id',
                'label' => 'ID da Loja',
                'name'  => 'merchant_id',
                'type'  => 'text',
            ),
            array(
                'key'   => 'field_brand_name',
                'label' => 'Marca',
                'name'  => 'brand_name',
                'type'  => 'text',
            ),
            array(
                'key'   => 'field_brand_id',
                'label' => 'ID da Marca',
                'name'  => 'brand_id',
                'type'  => 'text',
            ),

            /* =====================
         * ✅ CATEGORIAS
         * ===================== */
            array(
                'key'   => 'field_category_name',
                'label' => 'Categoria (Awin)',
                'name'  => 'category_name',
                'type'  => 'text',
            ),
            array(
                'key'   => 'field_category_id',
                'label' => 'ID da Categoria',
                'name'  => 'category_id',
                'type'  => 'text',
            ),
            array(
                'key'   => 'field_merchant_product_category_path',
                'label' => 'Categoria Completa da Loja',
                'name'  => 'merchant_product_category_path',
                'type'  => 'text',
            ),
            array(
                'key'   => 'field_merchant_product_second_category',
                'label' => 'Categoria Secundária',
                'name'  => 'merchant_product_second_category',
                'type'  => 'text',
            ),
            array(
                'key'   => 'field_merchant_product_third_category',
                'label' => 'Categoria Terciária',
                'name'  => 'merchant_product_third_category',
                'type'  => 'text',
            ),
            /* =====================
         * ✅ PREÇOS / MOEDA / EXIBIÇÃO
         * ===================== */
            array(
                'key'   => 'field_currency',
                'label' => 'Moeda',
                'name'  => 'currency',
                'type'  => 'text',
            ),
            array(
                'key'   => 'field_display_price',
                'label' => 'Preço (Exibição)',
                'name'  => 'display_price',
                'type'  => 'text',
            ),
            array(
                'key'   => 'field_data_feed_id',
                'label' => 'Data Feed ID',
                'name'  => 'data_feed_id',
                'type'  => 'text',
            ),
            array(
                'key'   => 'field_base_price',
                'label' => 'Base Price',
                'name'  => 'base_price',
                'type'  => 'number',
            ),
            array(
                'key'   => 'field_base_price_text',
                'label' => 'Base Price (Texto)',
                'name'  => 'base_price_text',
                'type'  => 'text',
            ),
            array(
                'key'   => 'field_saving',
                'label' => 'Economia (valor)',
                'name'  => 'saving',
                'type'  => 'number',
            ),
            array(
                'key'   => 'field_base_price_amount',
                'label' => 'Base Price Amount',
                'name'  => 'base_price_amount',
                'type'  => 'number',
            ),
            array(
                'key'   => 'field_product_price_old',
                'label' => 'Preço Antigo',
                'name'  => 'product_price_old',
                'type'  => 'number',
            ),

            /* =====================
         * ✅ ATRIBUTOS / CONTEÚDO
         * ===================== */
            array(
                'key'   => 'field_colour',
                'label' => 'Cor',
                'name'  => 'colour',
                'type'  => 'text',
            ),
            array(
                'key'   => 'field_product_short_description',
                'label' => 'Descrição Curta',
                'name'  => 'product_short_description',
                'type'  => 'textarea',
                'rows'  => 3,
            ),
            array(
                'key'   => 'field_description',
                'label' => 'Descrição',
                'name'  => 'description',
                'type'  => 'textarea',
                'rows'  => 5,
            ),
            array(
                'key'   => 'field_specifications',
                'label' => 'Especificações',
                'name'  => 'specifications',
                'type'  => 'textarea',
                'rows'  => 5,
            ),
            array(
                'key'   => 'field_condition',
                'label' => 'Condição',
                'name'  => 'condition',
                'type'  => 'text',
            ),
            array(
                'key'   => 'field_product_model',
                'label' => 'Modelo do Produto',
                'name'  => 'product_model',
                'type'  => 'text',
            ),
            array(
                'key'   => 'field_model_number',
                'label' => 'Número do Modelo',
                'name'  => 'model_number',
                'type'  => 'text',
            ),
            array(
                'key'   => 'field_dimensions',
                'label' => 'Dimensões',
                'name'  => 'dimensions',
                'type'  => 'text',
            ),
            array(
                'key'   => 'field_keywords',
                'label' => 'Palavras-chave',
                'name'  => 'keywords',
                'type'  => 'textarea',
                'rows'  => 3,
            ),
            array(
                'key'   => 'field_promotional_text',
                'label' => 'Texto Promocional',
                'name'  => 'promotional_text',
                'type'  => 'textarea',
                'rows'  => 3,
            ),
            array(
                'key'   => 'field_product_type',
                'label' => 'Tipo de Produto',
                'name'  => 'product_type',
                'type'  => 'text',
            ),
            array(
                'key'   => 'field_merchant_image_url',
                'label' => 'Imagem Merchant',
                'name'  => 'merchant_image_url',
                'type'  => 'image',
                'return_format' => 'id',
                'preview_size'  => 'thumbnail',
            ),
            array(
                'key'   => 'field_aw_image_url',
                'label' => 'Imagem Awin',
                'name'  => 'aw_image_url',
                'type'  => 'image',
                'return_format' => 'id',
                'preview_size'  => 'medium',
            ),
            array(
                'key'   => 'field_merchant_thumb_url',
                'label' => 'Thumb Merchant',
                'name'  => 'merchant_thumb_url',
                'type'  => 'image',
                'return_format' => 'id',
                'preview_size'  => 'thumbnail',
            ),
            array(
                'key'   => 'field_large_image',
                'label' => 'Imagem Grande',
                'name'  => 'large_image',
                'type'  => 'image',
                'return_format' => 'id',
                'preview_size'  => 'medium',
            ),
            array(
                'key'   => 'field_alternate_image',
                'label' => 'Imagem Alternativa 1',
                'name'  => 'alternate_image',
                'type'  => 'image',
                'return_format' => 'id',
                'preview_size'  => 'thumbnail',
            ),
            array(
                'key'   => 'field_aw_thumb_url',
                'label' => 'Thumb Awin',
                'name'  => 'aw_thumb_url',
                'type'  => 'image',
                'return_format' => 'id',
                'preview_size'  => 'thumbnail',
            ),
            array(
                'key'   => 'field_alternate_image_two',
                'label' => 'Imagem Alternativa 2',
                'name'  => 'alternate_image_two',
                'type'  => 'image',
                'return_format' => 'id',
                'preview_size'  => 'thumbnail',
            ),
            array(
                'key'   => 'field_alternate_image_three',
                'label' => 'Imagem Alternativa 3',
                'name'  => 'alternate_image_three',
                'type'  => 'image',
                'return_format' => 'id',
                'preview_size'  => 'thumbnail',
            ),
            array(
                'key'   => 'field_alternate_image_four',
                'label' => 'Imagem Alternativa 4',
                'name'  => 'alternate_image_four',
                'type'  => 'image',
                'return_format' => 'id',
                'preview_size'  => 'thumbnail',
            ),
            /* =====================
         * ✅ AVALIAÇÕES / REVIEWS
         * ===================== */
            array(
                'key'   => 'field_reviews',
                'label' => 'Reviews (texto)',
                'name'  => 'reviews',
                'type'  => 'textarea',
                'rows'  => 4,
            ),
            array(
                'key'   => 'field_average_rating',
                'label' => 'Rating Médio',
                'name'  => 'average_rating',
                'type'  => 'number',
                'step'  => '0.01',
            ),
            array(
                'key'   => 'field_rating',
                'label' => 'Rating',
                'name'  => 'rating',
                'type'  => 'number',
                'step'  => '0.01',
            ),
            array(
                'key'   => 'field_number_available',
                'label' => 'Nº Disponível',
                'name'  => 'number_available',
                'type'  => 'number',
            ),

            /* =====================
         * ✅ ESTOQUE / STATUS
         * ===================== */
            array(
                'key'   => 'field_in_stock',
                'label' => 'Em estoque?',
                'name'  => 'in_stock',
                'type'  => 'true_false',
                'ui'    => 1,
            ),
            array(
                'key'   => 'field_stock_quantity',
                'label' => 'Quantidade em Estoque',
                'name'  => 'stock_quantity',
                'type'  => 'number',
            ),
            array(
                'key'   => 'field_stock_status',
                'label' => 'Status do Estoque',
                'name'  => 'stock_status',
                'type'  => 'text',
            ),
            array(
                'key'   => 'field_size_stock_status',
                'label' => 'Status Estoque (Tamanho)',
                'name'  => 'size_stock_status',
                'type'  => 'text',
            ),
            array(
                'key'   => 'field_size_stock_amount',
                'label' => 'Qtd Estoque (Tamanho)',
                'name'  => 'size_stock_amount',
                'type'  => 'number',
            ),

            /* =====================
         * ✅ FLAGS COMERCIAIS
         * ===================== */
            array(
                'key'   => 'field_is_for_sale',
                'label' => 'À venda?',
                'name'  => 'is_for_sale',
                'type'  => 'true_false',
                'ui'    => 1,
            ),
            array(
                'key'   => 'field_web_offer',
                'label' => 'Oferta Web?',
                'name'  => 'web_offer',
                'type'  => 'true_false',
                'ui'    => 1,
            ),
            array(
                'key'   => 'field_pre_order',
                'label' => 'Pré-venda?',
                'name'  => 'pre_order',
                'type'  => 'true_false',
                'ui'    => 1,
            ),

            /* =====================
         * ✅ DATAS / LÍNGUA
         * ===================== */
            array(
                'key'   => 'field_language',
                'label' => 'Idioma',
                'name'  => 'language',
                'type'  => 'text',
            ),
            array(
                'key'   => 'field_last_updated',
                'label' => 'Última Atualização',
                'name'  => 'last_updated',
                'type'  => 'date_picker',
                'display_format' => 'Y-m-d',
                'return_format'  => 'Y-m-d',
            ),
            array(
                'key'   => 'field_valid_from',
                'label' => 'Válido de',
                'name'  => 'valid_from',
                'type'  => 'date_picker',
                'display_format' => 'Y-m-d',
                'return_format'  => 'Y-m-d',
            ),
            array(
                'key'   => 'field_valid_to',
                'label' => 'Válido até',
                'name'  => 'valid_to',
                'type'  => 'date_picker',
                'display_format' => 'Y-m-d',
                'return_format'  => 'Y-m-d',
            ),
            array(
                'key'   => 'field_delivery_cost',
                'label' => 'Custo de Entrega',
                'name'  => 'delivery_cost',
                'type'  => 'number',
            ),
            array(
                'key'   => 'field_delivery_restrictions',
                'label' => 'Restrições de Entrega',
                'name'  => 'delivery_restrictions',
                'type'  => 'text',
            ),
            array(
                'key'   => 'field_delivery_weight',
                'label' => 'Peso para Entrega',
                'name'  => 'delivery_weight',
                'type'  => 'number',
                'step'  => '0.01',
            ),
            array(
                'key'   => 'field_delivery_time',
                'label' => 'Tempo de Entrega',
                'name'  => 'delivery_time',
                'type'  => 'text',
            ),
            array(
                'key'   => 'field_warranty',
                'label' => 'Garantia',
                'name'  => 'warranty',
                'type'  => 'text',
            ),
            array(
                'key'   => 'field_terms_of_contract',
                'label' => 'Termos do Contrato',
                'name'  => 'terms_of_contract',
                'type'  => 'text',
            ),
            array(
                'key'   => 'field_language_dup',
                'label' => 'Idioma (duplicado do feed se vier)',
                'name'  => 'language',
                'type'  => 'text',
                'wrapper' => ['width' => 50],
            ),
            array(
                'key'   => 'field_commission_group',
                'label' => 'Commission Group',
                'name'  => 'commission_group',
                'type'  => 'text',
                'wrapper' => ['width' => 50],
            ),
        ),
        'location' => array(
            array(
                array(
                    'param'    => 'post_type',
                    'operator' => '==',
                    'value'    => 'produto',
                ),
            ),
        ),
        'menu_order'            => 0,
        'position'              => 'normal',
        'style'                 => 'default',
        'label_placement'       => 'top',
        'instruction_placement' => 'label',
        'hide_on_screen'        => '',
        'active'                => true,
        'description'           => 'Campos populados via feed Awin',
    ));

endif;
