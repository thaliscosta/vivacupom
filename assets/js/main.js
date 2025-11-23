$(function () {

    // Toggle Menu
    $('[js-toggle-menu]').on('click', function (e) {
        e.preventDefault();
        e.stopPropagation();
        $(this).toggleClass('active');
        $('nav').toggleClass('active');
        $('body').toggleClass('no-scroll');
    });


    $('.has-child').on('click', function (e) {
        e.preventDefault();

        if ($(this).siblings('.sub-menu').hasClass('active')) {
            $(this).siblings('.sub-menu').removeClass('active');
            $(this).removeClass('active');
        } else {
            $('.sub-menu').removeClass('active');
            $('.has-child').removeClass('active');
            $(this).siblings('.sub-menu').addClass('active');
            $(this).addClass('active');
        }

    });


    if ($(window).width() < 991) {

        $('header nav ul [js-data-scroll]').on('click', function () {
            $('nav').removeClass('active');
            $('[js-toggle-menu]').removeClass('active');
            $('body').removeClass('no-scroll');
        });

    }


    if (!$('.input-busca-topo').hasClass('active')) {

        $('.btn-busca-topo').on('click', function () {
            $('.input-busca-topo').addClass('active');
        })

    }

    $('main').on('click', function () {
        if ($('.input-busca-topo').hasClass('active')) {
            $('.input-busca-topo').removeClass('active');
        }
    })


    $('[js-data-top]').click(function (e) {
        e.preventDefault();
        $("html, body").animate({ scrollTop: 0 }, 600);
    });

    $('[js-data-scroll]').click(function (e) {
        e.preventDefault();
        $("html, body").animate({ scrollTop: $($(this).attr('href')).offset().top - 80 }, 600);
    });

    $("[js-back]").click(function (e) {
        e.preventDefault();
        history.go(-1);
    });



    //faq
    $('.item-faq .pergunta').on('click', function () {

        let faqItem = $(this).parent('.item-faq');
        if (faqItem.hasClass('active')) {
            faqItem.removeClass('active');
        } else {
            $('.item-faq').removeClass('active');
            faqItem.addClass('active');
        }

    });


    $('.box-ver-todas-lojas button').on('click', function (e) {
        e.preventDefault();
        $('.box-ver-todas-lojas').remove();
        $('.bloco-grid-lojas-padrao--oculto').addClass('active');
    });



    $("[js-cupom-codigo]").on("click", function () {

        var url = $(this).attr("href");
        var permalink = $(this).attr('permalink');
        var slug = $(this).attr('slug');

        var urlCupom = permalink + "#modal-" + slug;

        window.open(urlCupom, '_blank').focus();

    });



    $('[js-cupom-copiar]').on('click', function (e) {

        e.preventDefault();
        let cupomCodigo = $(this).attr('js-cupom-copiar');
        let href = $(this).attr('href');

        navigator.clipboard.writeText(cupomCodigo)
            .then(function () {
                console.log('Cupom copiado com sucesso');
            })
            .catch(function (err) {
                console.error('Erro ao copiar o cupom:', err);
            });

        window.open(href, '_blank');

    });





    /*HelloBar*/
    let hellobar = $('#hellobar');
    if (hellobar.length > 0) {
        $('main').addClass('mt-hellobar');
    }

    $('#hellobar button').on('click', function (e) {
        e.preventDefault();
        $('#hellobar').remove();
        $('main').removeClass('mt-hellobar');
    });


    $('[js-buscar-novo]').on("click", function (e) {
        e.preventDefault();
        var url = $(this).attr("href");

        $('[js-loader]').addClass('active');

        setTimeout(() => {
            $('[js-loader]').removeClass('active');
            window.open(url, '_blank').focus();
        }, 2000);
    });


    $('[js-filter-coupons]').on('click', function (e) {
        e.preventDefault();
        const type = $(this).attr('js-filter-coupons');

        let is_active = $(this).hasClass('active');

        $('[js-filter-coupons]').removeClass('active');
        $('[data-coupon-type]').removeClass('remove');

        if (is_active) {
            return;
        }

        if (type == 'codigo') {
            $('[js-filter-coupons="codigo"]').addClass('active');
            $('[data-coupon-type="link"]').addClass('remove');

        } else if (type == 'link') {
            $('[js-filter-coupons="link"]').addClass('active');
            $('[data-coupon-type="codigo"]').addClass('remove');
        }

    });



}); //function



Fancybox.bind('[data-fancybox]', {
    l10n: {
        CLOSE: "Fechar",
        NEXT: "Próximo",
        PREV: "Anterior",
        MODAL: "Você pode fechar este conteúdo modal com a tecla ESC",
        ERROR: "Algo deu errado, tente novamente mais tarde",
        IMAGE_ERROR: "Imagem não encontrada",
        ELEMENT_NOT_FOUND: "Elemento HTML não encontrado",
        AJAX_NOT_FOUND: "Erro ao carregar AJAX: não encontrado",
        AJAX_FORBIDDEN: "Erro ao carregar AJAX: Proibido",
        IFRAME_ERROR: "Erro ao carregar a página",
    }
});

Fancybox.bind('[data-modal]', {
    autoFocus: false,
    toolbar: false,
    closingSpeed: 0,
    dragToClose: false,
    hash: false,
    closeButton: true,
    hash: true,
});


$(document).on('click', '[js-close-modal]', function (e) {
    e.preventDefault();
    Fancybox.close();
});



//mascaras
$('[mask="date"]').mask('00/00/0000');
$('.time').mask('00:00:00');
$('.date_time').mask('00/00/0000 00:00:00');
$('.cep').mask('00000-000');
$('.phone').mask('0000-0000');
$('[type=tel]').mask('(00) 00000-0000');
$('.phone_us').mask('(000) 000-0000');
$('.mixed').mask('AAA 000-S0S');
$('.ip_address').mask('099.099.099.099');


var swiper = new Swiper(".swiper-blog", {
    pagination: {
        el: ".swiper-pagination",
        clickable: true,
    },
});


$(document).ready(function () {
    $('.money').maskMoney({
        prefix: 'R$ ',      // Adiciona o símbolo de Real
        allowNegative: false, // Impede números negativos
        thousands: '.',      // Separador de milhar
        decimal: ',',        // Separador decimal
        affixesStay: true   // Mantém o prefixo (R$)
    });
});