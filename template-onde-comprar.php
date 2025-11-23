<?php
//Template Name: Onde Comprar
get_header();
?>

<style>
    .grid-links {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 35px;
    }

    .grid-links a {
        font-weight: 600;
        font-size: 18px;
    }

    @media(max-width: 768px) {
        .grid-links {
            flex-direction: column;
            gap: 30px;
            justify-content: flex-start;
            align-items: flex-start;
        }
    }
</style>

<main id="page">
    <div class="container">
        <div class="row">
            <div class="col-lg-10 offset-lg-1">
                <h1><?php the_title(); ?></h1>
                <article class="editor">
                    <h2 style="text-align: center; margin-top: 55px;">Clique nos links abaixos para ver os agasalhos:</h2>
                    <br><br><br>
                    <div class="grid-links">
                        <a href="https://amzn.to/3FpdN12" target="_blank">
                            Agasalhos para Pet na Amazon
                        </a>
                        <a href="https://mercadolivre.com/sec/2JFQT25" target="_blank">
                            Agasalhos para Pet no Mercado Livre
                        </a>
                        <a href="https://tidd.ly/4kvOauE" target="_blank">
                            Agasalhos para Pet na Cobasi
                        </a>
                    </div>

                    <?php the_content(); ?>
                </article>
            </div>
        </div>
    </div>
</main>

<?php get_footer(); ?>