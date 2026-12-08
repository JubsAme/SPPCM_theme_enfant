<?php
/**
 * Template Name: Comité exécutif
 *
 * Page des membres du comité exécutif. Le contenu reste modifiable dans
 * l'éditeur de la page (tableau photo | texte) ; la mise en page des cartes
 * est faite par inc/comite-contenu.php et css/comite.css.
 *
 * @package Underscores
 */

get_header();
?>

<main id="primary" class="site-main page-comite">

    <?php
    while (have_posts()) :
        the_post();
        echo sppcm_comite_rendre(apply_filters('the_content', get_the_content())); // phpcs:ignore WordPress.Security.EscapeOutput
    endwhile;
    ?>

</main>

<?php
get_footer();
