<?php
/**
 * Template Name: Page texte
 */

get_header();
?>

<main id="primary" class="site-main">

    <div id="contenuTexte">

        <?php while (have_posts()) : the_post(); ?>

            <!-- Titre de la page -->
            <h1 class="titre-page">
                <?php the_title(); ?>
            </h1>

            <!-- Sections bleues -->
            <?php for ($i = 1; $i <= 10; $i++) :

                $titre = get_field('titresectionbleue' . $i);
                $texte = get_field('textesectionbleue' . $i);

                if ($titre || $texte) :
            ?>

                <section class="section-bleue">

                    <?php if ($titre) : ?>

                        <h2 class="titre-section-bleue">
                            <?php echo esc_html($titre); ?>
                        </h2>

                    <?php endif; ?>

                    <?php if ($texte) : ?>

                        <div class="texte-section-bleue">
                            <?php echo wp_kses_post($texte); ?>
                        </div>

                    <?php endif; ?>

                </section>

            <?php endif; endfor; ?>


            <!-- Sections rouges -->
            <?php for ($i = 1; $i <= 10; $i++) :

                $titre = get_field('titresectionrouge' . $i);
                $texte = get_field('textesectionrouge' . $i);

                if ($titre || $texte) :
            ?>

                <section class="section-rouge">

                    <?php if ($titre) : ?>

                        <h2 class="titre-section-rouge">
                            <?php echo esc_html($titre); ?>
                        </h2>

                    <?php endif; ?>

                    <?php if ($texte) : ?>

                        <div class="texte-section-rouge">
                            <?php echo wp_kses_post($texte); ?>
                        </div>

                    <?php endif; ?>

                </section>

            <?php endif; endfor; ?>

        <?php endwhile; ?>
    </div>

</main>

<?php
get_footer();
?>