<?php
$id = is_tax() ? get_queried_object_id() : get_the_ID();
$faq = get_field('faq', $id);

if (is_array($faq) && !empty($faq)) {
?>

    <section class="bloco-faq">

        <h2>Perguntas Frequentes</h2>

        <?php foreach ($faq as $item) { ?>
            <div class="item-faq">
                <h3 class="pergunta"><?php echo esc_html($item['title']); ?></h3>
                <p>
                    <?php echo esc_html($item['text']); ?>
                </p>
            </div>
        <?php } ?>

    </section>

<?php
}
