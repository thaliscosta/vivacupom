<?php

function cc_change_single_coupon()
{
    if (is_singular('cupom')) {
        $post_id = get_queried_object_id();
        $has_single = get_field('has_single', $post_id);

        if (!$has_single) {
            wp_redirect(home_url('/'), 301);
            exit;
        }
    }
}
add_action('template_redirect', 'cc_change_single_coupon');

function cc_exclude_coupons_from_sitemap($url, $type)
{
    if ($type === 'post' && get_post_type($url) === 'cupom') {
        $post_id = url_to_postid($url);
        $has_single = get_field('has_single', $post_id);

        if (!$has_single) {
            return false; // Não incluir no sitemap
        }
    }

    return $url; // Manter a URL no sitemap
}
add_filter('wpseo_sitemap_entry', 'cc_exclude_coupons_from_sitemap', 10, 2);
