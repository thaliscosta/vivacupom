<?php

add_action('template_redirect', function () {
    if (isset($_GET['s']) && !empty($_GET['s'])) {
        $termo = sanitize_text_field($_GET['s']);
        $ip = $_SERVER['REMOTE_ADDR'] ?? '';
        $url = home_url(add_query_arg(NULL, NULL));

        $body = json_encode([
            'token' => 'EnruHp4l1n2x94ILexZCuNCBVwETBdm3DZ6wIkINl2uHjpr3p79y67Dv19vH',
            'termo' => $termo,
            'ip' => $ip,
            'url' => $url,
        ]);

        wp_remote_post('https://script.google.com/macros/s/AKfycbx2xddwE_3ntkHS_InBxAEKK6AYh5Vxb09lwdEcWS2vWs1kcUgrYRKHqwY09BJsV7vkcA/exec', [
            'method' => 'POST',
            'headers' => ['Content-Type' => 'application/json'],
            'body' => $body,
            'timeout' => 5,
        ]);
    }
});
