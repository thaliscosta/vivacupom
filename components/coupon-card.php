<?php
$coupon = get_coupon_info($args['post_id']);
if (!$args['post_id'] || empty($coupon)) {
    return;
}
$force_logo = $args['force_logo'] ?? false;
?>

<div class="cupom-item-grande" data-coupon-type="<?= $coupon['type']; ?>">
    <a href="<?= $coupon['url']; ?>" class="logo label">

        <?php if ($coupon['offer_text'] && $force_logo === false) { ?>

            <span><?= $coupon['offer_text']; ?></span>

        <?php } else { ?>

            <img src="<?= $coupon['store_logo']; ?>" alt="<?= $coupon['store_name']; ?>" title="<?= $coupon['store_name']; ?>" loading="lazy">

        <?php } ?>

    </a>
    <div class="info">
        <div class="info-texto">
            <a href="<?= $coupon['url']; ?>">
                <h3><?= $coupon['name'];; ?></h3>
            </a>
            <a href="<?= $coupon['url']; ?>">
                <p><?= limitString($coupon['top_paragraph'], 140); ?></p>
            </a>
            <span><?= $coupon['coupons_used_today']; ?> usados hoje</span>
        </div>
        <div class="info-btn">

            <?php
            if ($coupon['type'] == 'codigo') { ?>

                <a href="<?= $coupon['affiliate_link']; ?>" rel="nofollow noopener" class="btn btn-coupon btn-coupon-code" permalink="<?= $coupon['url']; ?>" slug="<?= $coupon['slug']; ?>" js-cupom-codigo="<?= $coupon['code']; ?>" title="Ver Código">
                    <?php get_svg('icos/ticket'); ?>
                    <?php echo $coupon['custom_button_text'] ? $coupon['custom_button_text'] : 'Ver Cupom'; ?>
                </a>

            <?php } else if ($coupon['type'] == 'link') { ?>

                <a href="<?= $coupon['affiliate_link']; ?>" rel="nofollow noopener" target="_blank" class="btn btn-coupon" title="Ver Oferta">
                    <?php get_svg('icos/ticket'); ?>
                    <?php echo $coupon['custom_button_text'] ? $coupon['custom_button_text'] : 'Ver Oferta'; ?>
                </a>

            <?php
            } ?>

        </div>
    </div>
</div>