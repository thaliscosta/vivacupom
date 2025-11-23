<?php
$taxonomy = 'loja';
$lojas = get_terms([
    'taxonomy'   => $taxonomy,
    'orderby'    => 'name',
    'order'      => 'ASC',
    'hide_empty' => false,
]);

$grupos = [];
if (!empty($lojas)) {
    foreach ($lojas as $term) {
        $letra = strtoupper(substr($term->name, 0, 1));
        $grupos[$letra][] = $term;
    }
}

$primeira_letra = 'A';
?>

<section class="glossario-lojas">
    <div class="container">
        <div class="row">
            <div class="col-lg-10">

                <h2 class="titulo">Glossário de Lojas</h2>

                <div class="topo-glossario">
                    <?php foreach (range('A', 'Z') as $letra) : ?>
                        <button
                            type="button"
                            class="btn-letra <?php echo ($letra === $primeira_letra) ? 'active' : ''; ?>"
                            data-letra="<?php echo $letra; ?>"
                            title="Ver lojas com a letra <?php echo $letra; ?>">
                            <?php echo $letra; ?>
                        </button>
                    <?php endforeach; ?>
                </div>

                <div class="lista-letras">
                    <?php foreach ($grupos as $letra => $lojas_letra) : ?>
                        <div class="bloco-letra <?php echo ($letra === $primeira_letra) ? 'active' : ''; ?>" data-letra="<?php echo $letra; ?>">
                            <h3 class="titulo min">Cupons para lojas com a letra <?php echo $letra; ?>:</h3>
                            <div class="links-lojas">
                                <?php foreach ($lojas_letra as $term) : ?>
                                    <a href="<?php echo esc_url(get_term_link($term->term_id)); ?>" title="<?php echo esc_attr($term->name); ?>">
                                        <?php echo esc_html($term->name); ?>
                                    </a>
                                <?php endforeach; ?>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>

            </div>
        </div>
    </div>
</section>

<script>
    document.addEventListener("DOMContentLoaded", () => {
        const buttons = document.querySelectorAll(".glossario-lojas .btn-letra");
        const blocks = document.querySelectorAll(".glossario-lojas .bloco-letra");

        buttons.forEach(btn => {
            btn.addEventListener("click", () => {
                const letra = btn.dataset.letra;

                blocks.forEach(block => block.classList.remove("active"));
                buttons.forEach(b => b.classList.remove("active"));

                const target = document.querySelector(`.bloco-letra[data-letra="${letra}"]`);
                if (target) {
                    target.classList.add("active");
                    btn.classList.add("active");
                }
            });
        });
    });
</script>