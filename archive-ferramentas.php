<?php
get_header();
$taxonomy = get_queried_object();
?>

<main id="archive-blog">

    <div class="container">

        <div class="content">
            <h1>Ferramentas</h1>

            <?php get_component('breadcrumb'); ?>

            <?php if (isset($_GET['s'])) { ?>
                <div class="search-results">Resultados de sua busca por <strong><?= sanitize_text_field($_GET['s']); ?></strong>:</div>
            <?php } ?>

            <div class="grid-blog">
                <?php if (have_posts()) {
                    while (have_posts()) {
                        the_post();
                        get_component('post-ferramenta', ['post_id' => $post->ID]);
                    }
                } ?>
            </div>

            <div class="paginacao">
                <?php
                $args = [
                    "current"      => max(1, get_query_var("paged")),
                    "prev_next"    => false,
                    "add_args"     => false,
                    "add_fragment" => "",
                ];
                echo paginate_links($args);
                ?>
            </div>
        </div>

    </div>

</main>

<?php get_footer(); ?>