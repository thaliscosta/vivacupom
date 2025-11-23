<!doctype html>
<html lang="pt-BR">

<head>
    <meta charset="utf-8">
    <title><?php wp_title(); ?></title>
    <meta http-equiv="X-UA-Compatible" content="IE=edge,chrome=1">
    <meta http-equiv="Content-Language" content="pt-br">
    <meta name="language" content="portuguese, BR, PT">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <?php wp_head(); ?>
    <meta name="msapplication-TileColor" content="#000000">
    <meta name="theme-color" content="#000000">

    <meta name="lomadee" content="2324685" />
    <meta name="verify-admitad" content="05a13ba9a8" />

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@100..900&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="<?= get_file('assets/css/plugins/fancybox.css'); ?>">
    <link rel="stylesheet" href="<?= get_file('assets/css/plugins/swiper.css'); ?>">
    <link rel="stylesheet" href="<?= get_file('assets/scss/style.min.css'); ?>">

    <?php
    $general_scripts_head = get_field('general_scripts_head', 'option');
    if ($general_scripts_head) echo $general_scripts_head;
    ?>

    <script type="text/javascript">
        function verificarEAtualizarURL() {

            if (window.location.search.indexOf('gad_source') !== -1) {
                var novaURL = window.location.pathname;
                window.location.href = novaURL;
            }
        }
        verificarEAtualizarURL();
    </script>

    <meta name="google-adsense-account" content="ca-pub-8071996807466441">

    <!-- Google tag (gtag.js) -->
    <script async src="https://www.googletagmanager.com/gtag/js?id=AW-11313536490">
    </script>
    <script>
        window.dataLayer = window.dataLayer || [];

        function gtag() {
            dataLayer.push(arguments);
        }
        gtag('js', new Date());

        gtag('config', 'AW-11313536490');
    </script>


    <script type="text/javascript">
        (function(c, l, a, r, i, t, y) {
            c[a] = c[a] || function() {
                (c[a].q = c[a].q || []).push(arguments)
            };
            t = l.createElement(r);
            t.async = 1;
            t.src = "https://www.clarity.ms/tag/" + i;
            y = l.getElementsByTagName(r)[0];
            y.parentNode.insertBefore(t, y);
        })(window, document, "clarity", "script", "mlcez8h4w7");
    </script>

    <!-- Event snippet for Visualização de página conversion page -->
    <script>
        gtag('event', 'conversion', {
            'send_to': 'AW-11313536490/7jecCLfCrtcYEOq725Iq'
        });
    </script>

</head>

<body <?php body_class(); ?>>

    <?php
    $general_scripts_body_open = get_field('general_scripts_body_open', 'option');
    if ($general_scripts_body_open) echo $general_scripts_body_open;
    ?>

    <header class="clearfix">
        <div class="container">
            <div class="top-site">

                <a href="<?= site_url('/') ?>" title="Ir para home" class="logo">
                    <?php
                    $appearance_logo_text = get_field('appearance_logo_text', 'option');
                    $appearance_logo_image = get_field('appearance_logo_image', 'option');
                    if (empty($appearance_logo_image)) {
                        echo $appearance_logo_text;
                    } else {
                    ?>
                        <img src="<?php echo $appearance_logo_image; ?>" alt="Cupons de desconto">
                    <?php } ?>
                </a>

                <nav>

                    <?php

                    wp_nav_menu(array(
                        'theme_location' => 'header_menu',
                    ));

                    ?>

                    <?php
                    $language_form_header = get_field('language_form_header', 'option');
                    ?>
                    <form action="<?= site_url('/'); ?>" method="get">
                        <input type="text" placeholder="<?php echo $language_form_header['placeholder']; ?>" required value="<?php the_search_query(); ?>" name="s" title="<?php echo $language_form_header['title']; ?>" class="input-busca-topo">
                        <button class="btn-busca-topo" title="<?php echo $language_form_header['title']; ?>"><?php get_svg('icos/search'); ?></button>
                    </form>

                </nav>
                <div class="toggle-menu" js-toggle-menu>
                    <span class="line1"></span>
                    <span class="line2"></span>
                    <span class="line3"></span>
                </div>
            </div>
        </div>
    </header>