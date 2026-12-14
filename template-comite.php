<?php
/**
 * Template Name: Comité exécutif
 *
 * Page « Comité exécutif » : le contenu reste dans l'éditeur WordPress
 * (tableau photo | texte). Chaque ligne du tableau devient une carte « membre »
 * mise en forme par css/comite.css (mobile, tablette, bureau).
 *
 * @package Underscores
 */

require_once get_theme_file_path('inc/comite-contenu.php');

get_header();
?>

<main id="primary" class="site-main">
    <!-- template-comite.php chargé -->

    <div class="comite">

        <?php while (have_posts()) : the_post(); ?>

            <h1 class="comite__titre"><?php the_title(); ?></h1>

            <?php
            // Contenu de l'éditeur, avec les filtres habituels de WordPress, puis mise en cartes.
            $contenu = apply_filters('the_content', get_the_content());
            $rendu   = sppcm_comite_rendre($contenu);
            echo '<!-- comite : ' . substr_count($rendu, 'class="membre"') . ' membre(s) trouvé(s) -->';
            echo $rendu; // phpcs:ignore WordPress.Security.EscapeOutput
            ?>

        <?php endwhile; ?>

    </div>

</main>

<?php
get_footer();
