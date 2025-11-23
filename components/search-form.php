<?php
$language_form_big = get_field('language_form_big', 'option');
?>
<div class="form-busca-topo">
    <div class="container">
        <div class="row">
            <div class="col-lg-6 offset-lg-3">
                <form action="<?= site_url('/'); ?>" method="get">
                    <input type="text" placeholder="<?php echo $language_form_big['placeholder']; ?>" required value="<?php the_search_query(); ?>" name="s" title="<?php echo $language_form_big['placeholder']; ?>">
                    <button title="Buscar"><?php get_svg('icos/search'); ?></button>
                </form>
            </div>
        </div>
    </div>
</div>