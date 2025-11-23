<?php
$coupon = get_coupon_info($args['post_id']);
if (!$args['post_id'] || empty($coupon)) {
    return;
}
?>

<div class="cupom-item-grande cupom-item-pequeno" data-coupon-type="<?= esc_attr($coupon['type']); ?>">

    <a href="https://api.whatsapp.com/send?text=<?= rawurlencode($coupon['name'] . ' - ' . $coupon['url']); ?>" class="share" target="_blank" rel="noopener">
        <?php get_svg('icos/share'); ?>
    </a>

    <?php if (!empty($coupon['store_logo'])) : ?>
        <a href="<?= esc_url($coupon['url']); ?>" class="logo">
            <img src="<?= esc_url($coupon['store_logo']); ?>" alt="<?= esc_attr($coupon['store_name']); ?>" title="<?= esc_attr($coupon['store_name']); ?>" loading="lazy">
        </a>
    <?php endif; ?>

    <div class="info">
        <div class="info-texto">
            <a href="<?= esc_url($coupon['url']); ?>">
                <h3><?= esc_html($coupon['name']); ?></h3>
            </a>
            <?php if (!empty($coupon['top_paragraph'])) : ?>
                <a href="<?= esc_url($coupon['url']); ?>">
                    <p><?= esc_html(limitString($coupon['top_paragraph'], 50)); ?></p>
                </a>
            <?php endif; ?>
        </div>
        <div class="info-btn">
            <?php if ($coupon['type'] === 'codigo') : ?>
                <a href="<?= esc_url($coupon['affiliate_link']); ?>" rel="nofollow noopener" class="btn"
                    permalink="<?= esc_url($coupon['url']); ?>"
                    slug="<?= esc_attr($coupon['slug']); ?>"
                    js-cupom-codigo="<?= esc_attr($coupon['code']); ?>"
                    title="Ver Código">
                    Ver Oferta
                </a>
            <?php elseif ($coupon['type'] === 'link') : ?>
                <a href="<?= esc_url($coupon['affiliate_link']); ?>" rel="nofollow noopener" target="_blank" class="btn" title="Ver Oferta">
                    <?= ($coupon['id'] == 214) ? 'Ver Cupons' : 'Ver Oferta'; ?>
                </a>
            <?php endif; ?>
        </div>
    </div>
</div>