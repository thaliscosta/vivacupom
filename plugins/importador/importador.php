<?php

/**
 * Plugin Name: Cupom Importer Unificado
 * Description: Integra cupons da Awin e Social Soul com opção de importação manual e automática.
 * Version: 1.0
 * Author: Thalis Costa
 */

if (!defined('ABSPATH')) exit;

class CupomImporterBase
{
    protected function log($msg)
    {
        error_log('[CupomImporter] ' . $msg);
    }

    protected function insert_coupon($args)
    {
        $post_data = [
            'post_title' => $args['title'],
            'post_content' => $args['content'] ?? '',
            'post_status' => 'publish',
            'post_type' => 'cupom',
        ];

        $post_id = wp_insert_post($post_data);

        if (!is_wp_error($post_id)) {
            foreach ($args['meta'] ?? [] as $key => $value) {
                add_post_meta($post_id, $key, $value, true);
            }
            foreach ($args['acf'] ?? [] as $key => $value) {
                update_field($key, $value, $post_id);
            }
            if (!empty($args['store_term_id'])) {
                wp_set_object_terms($post_id, $args['store_term_id'], 'loja');
            }
            return $post_id;
        }
        $this->log('Erro ao inserir cupom: ' . $args['title']);
        return false;
    }

    protected function create_or_update_term($args)
    {
        $existing_term = get_terms([
            'taxonomy' => 'loja',
            'meta_query' => [[
                'key' => $args['meta_key'],
                'value' => $args['meta_value'],
                'compare' => '='
            ]],
            'hide_empty' => false
        ]);

        if (empty($existing_term)) {
            $term = wp_insert_term($args['name'], 'loja');
            if (!is_wp_error($term)) {
                $term_id = $term['term_id'];
                foreach ($args['acf'] ?? [] as $key => $value) {
                    update_field($key, $value, 'loja_' . $term_id);
                }
                return $term_id;
            } else {
                $this->log('Erro ao criar loja: ' . $args['name']);
            }
        } else {
            return $existing_term[0]->term_id;
        }
        return false;
    }

    protected function importar_e_anexar_imagem($image_url, $context_id)
    {
        require_once ABSPATH . 'wp-admin/includes/image.php';
        require_once ABSPATH . 'wp-admin/includes/file.php';
        require_once ABSPATH . 'wp-admin/includes/media.php';

        $image_id = media_sideload_image($image_url, 0, null, 'id');
        return is_wp_error($image_id) ? false : $image_id;
    }
}

class AwinImporter extends CupomImporterBase
{
    private $apiUrl = 'https://api.awin.com/';
    private $apiKey;
    private $publisherId;

    public function __construct()
    {
        $this->apiKey = defined('AWIN_API_KEY') ? AWIN_API_KEY : '';
        $this->publisherId = defined('AWIN_PUBLISHER_ID') ? AWIN_PUBLISHER_ID : '';
    }

    public function run()
    {
        $this->import_stores();
        $this->import_coupons();
    }

    private function import_coupons()
    {
        $url = $this->apiUrl . 'publisher/' . $this->publisherId . '/promotions';
        $headers = [
            'Authorization: Bearer ' . $this->apiKey,
            'Content-Type: application/json'
        ];
        $page = 1;
        do {
            $body = json_encode([
                'filters' => ['membership' => 'joined'],
                'pagination' => ['page' => $page, 'pageSize' => 200]
            ]);

            $response = wp_remote_post($url, [
                'headers' => $headers,
                'body' => $body
            ]);

            $data = json_decode(wp_remote_retrieve_body($response), true);
            $cupons = $data['data'] ?? [];

            foreach ($cupons as $cupom) {
                $promotion_id = $cupom['promotionId'];
                if (get_posts(['meta_key' => 'promotion_id_awin', 'meta_value' => $promotion_id, 'post_type' => 'cupom', 'numberposts' => 1])) continue;

                $store_id = $cupom['advertiser']['id'];
                $store_term_id = $this->create_or_update_term([
                    'name' => rtrim($cupom['advertiser']['name'], ' BR'),
                    'meta_key' => 'id_awin',
                    'meta_value' => $store_id,
                    'acf' => [
                        'id_awin' => $store_id,
                        'link_home_awin' => $cupom['urlTracking'],
                        'logo_loja' => $this->importar_e_anexar_imagem($cupom['advertiser']['logoUrl'], 0)
                    ]
                ]);

                $this->insert_coupon([
                    'title' => (($cupom['type'] == 'voucher') ? 'Cupom ' : 'Oferta ') . $cupom['advertiser']['name'] . ': ' . $cupom['title'],
                    'content' => $cupom['description'],
                    'meta' => ['promotion_id_awin' => $promotion_id],
                    'acf' => [
                        'data_expiracao' => $cupom['endDate'],
                        'data_inicio' => $cupom['startDate'],
                        'link_afiliado' => $cupom['urlTracking'],
                        'tipo_cupom' => $cupom['type'] == 'voucher' ? 'codigo' : 'link',
                        'codigo_cupom' => $cupom['voucher']['code'] ?? null,
                        'paragrafo_topo' => $cupom['description'] ?? ''
                    ],
                    'store_term_id' => $store_term_id
                ]);
            }
            $page++;
        } while (!empty($cupons));
    }

    private function import_stores()
    {
        $url = $this->apiUrl . 'publishers/' . $this->publisherId . '/programmes?relationship=joined&countryCode=BR';
        $response = wp_remote_get($url, ['headers' => [
            'Authorization: Bearer ' . $this->apiKey
        ]]);
        $shops = json_decode(wp_remote_retrieve_body($response), true);

        foreach ($shops as $shop) {
            $this->create_or_update_term([
                'name' => rtrim($shop['name'], ' BR'),
                'meta_key' => 'id_awin',
                'meta_value' => $shop['id'],
                'acf' => [
                    'id_awin' => $shop['id'],
                    'link_home_awin' => $shop['clickThroughUrl'],
                    'url_site' => $shop['displayUrl'],
                    'logo_loja' => $this->importar_e_anexar_imagem($shop['logoUrl'], 0)
                ]
            ]);
        }
    }
}

class SocialSoulImporter extends CupomImporterBase
{
    private $token = '171571821161753896c44';
    private $source_id = '38210875';

    public function run()
    {
        $this->import_shops();
        $this->import_coupons();
    }

    private function import_coupons()
    {
        $url = 'https://api.lomadee.com/v2/' . $this->token . '/coupon/_all?sourceId=' . $this->source_id;
        $response = wp_remote_get($url);
        $data = json_decode(wp_remote_retrieve_body($response), true);

        foreach ($data['coupons'] ?? [] as $cupom) {
            $promotion_id = $cupom['id'];
            if (get_posts(['meta_key' => 'promotion_id_ss', 'meta_value' => $promotion_id, 'post_type' => 'cupom', 'numberposts' => 1])) continue;

            $store_id = $cupom['store']['id'];
            $store_term_id = $this->create_or_update_term([
                'name' => $cupom['store']['name'],
                'meta_key' => 'id_social_soul',
                'meta_value' => $store_id,
                'acf' => [
                    'id_social_soul' => $store_id,
                    'link_home_social_soul' => $cupom['link'],
                    'logo_loja' => $this->importar_e_anexar_imagem($cupom['store']['thumbnail'], 0)
                ]
            ]);

            $this->insert_coupon([
                'title' => 'Cupom ' . $cupom['store']['name'] . ': ' . $cupom['description'],
                'meta' => ['promotion_id_ss' => $promotion_id],
                'acf' => [
                    'data_expiracao' => $cupom['vigency'],
                    'link_afiliado' => $cupom['link'],
                    'tipo_cupom' => 'codigo',
                    'codigo_cupom' => $cupom['code']
                ],
                'store_term_id' => $store_term_id
            ]);
        }
    }

    private function import_shops()
    {
        $url = 'https://api.lomadee.com/v3/' . $this->token . '/store/_all?sourceId=' . $this->source_id;
        $response = wp_remote_get($url);
        $data = json_decode(wp_remote_retrieve_body($response), true);

        foreach ($data as $grupo) {
            foreach ($grupo as $loja) {
                $this->create_or_update_term([
                    'name' => $loja['name'],
                    'meta_key' => 'id_social_soul',
                    'meta_value' => $loja['id'],
                    'acf' => [
                        'id_social_soul' => $loja['id'],
                        'link_home_social_soul' => $loja['link'],
                        'logo_loja' => $this->importar_e_anexar_imagem($loja['thumbnail'], 0)
                    ]
                ]);
            }
        }
    }
}

add_action('admin_menu', function () {
    add_menu_page('Importar Cupons', 'Importar Cupons', 'manage_options', 'importar-cupons', 'cupom_importer_admin_page');
});

function cupom_importer_admin_page()
{
    echo '<div class="wrap"><h1>Importar Cupons Manualmente</h1>';
    echo '<form method="post">';
    submit_button('Importar Cupons da Awin', 'primary', 'import_awin');
    submit_button('Importar Cupons da Social Soul', 'secondary', 'import_social_soul');
    echo '</form></div>';

    if (isset($_POST['import_awin'])) {
        (new AwinImporter())->run();
        echo '<div class="updated"><p>Importação da Awin concluída.</p></div>';
    }
    if (isset($_POST['import_social_soul'])) {
        (new SocialSoulImporter())->run();
        echo '<div class="updated"><p>Importação da Social Soul concluída.</p></div>';
    }
}

if (!wp_next_scheduled('cupom_importer_daily_event')) {
    wp_schedule_event(time(), 'daily', 'cupom_importer_daily_event');
}

add_action('cupom_importer_daily_event', function () {
    (new AwinImporter())->run();
    (new SocialSoulImporter())->run();
});
