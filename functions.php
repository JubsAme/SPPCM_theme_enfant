<?php

/**
 * Vrai pour la page « Comité exécutif » : la page /a-propos/ ou l'évènement
 * /evenement/comite-executif-63/ (ou tout contenu qui utilise le modèle « Comité exécutif »).
 */
function underscores_child_est_page_comite()
{
    if (is_page('a-propos') || is_page_template('template-comite.php')) {
        return true;
    }
    return is_singular('evenement') && 'comite-executif-63' === get_post_field('post_name', get_queried_object_id());
}

/**
 * Charge les styles du thème parent et du thème enfant.
 */
function underscores_child_assets()
{

    // Style du thème parent
    wp_enqueue_style(
        'underscores-style',
        get_template_directory_uri() . '/style.css'
    );

    // style.css du thème enfant
    wp_enqueue_style(
        'underscores-child-style',
        get_stylesheet_uri(),
        array('underscores-style')
    );

    // CSS compilé depuis Sass
    wp_enqueue_style(
        'underscores-child-main',
        get_stylesheet_directory_uri() . '/css/main.css',
        array('underscores-child-style')
        // Version dynamique recommandée en production :
        // , filemtime( get_stylesheet_directory() . '/css/main.css' )
    );
    // CSS du header (doit venir après main.css : utilise ses variables --header-height-*)
    wp_enqueue_style(
        'underscores-child-header',
        get_stylesheet_directory_uri() . '/css/header.css',
        array('underscores-child-main'),
        filemtime(get_stylesheet_directory() . '/css/header.css')
    );

    // CSS de la page « Comité exécutif »
    if (underscores_child_est_page_comite()) {
        wp_enqueue_style(
            'underscores-child-comite',
            get_stylesheet_directory_uri() . '/css/comite.css',
            array('underscores-child-main'),
            filemtime(get_stylesheet_directory() . '/css/comite.css')
        );
    }
}
// CSS de la page front-page
if (('front-page')) {

    wp_enqueue_style(
        'underscores-child-front-page',
        get_stylesheet_directory_uri() . '/css/front-page.css',
        array('underscores-child-main'),
        filemtime(
            get_stylesheet_directory() . '/css/front-page.css'
        )
    );
    // CSS du footer
    if (('footer')) {
        wp_enqueue_style(
            'underscores-child-convention',
            get_stylesheet_directory_uri() . '/css/footer.css',
            array('underscores-child-main'),
            filemtime(
                get_stylesheet_directory() . '/css/footer.css'
            )
        );
    }
    //CSS du credit
    if (('credits')) {
        wp_enqueue_style(
            'underscores-child-credits',
            get_stylesheet_directory_uri() . '/css/credits.css',
            array('underscores-child-main'),
            filemtime(
                get_stylesheet_directory() . '/css/credits.css'
            )
        );
    }
    // CSS de la page front-page
    if (('front-page')) {
        wp_enqueue_style(
            'underscores-child-front-page',
            get_stylesheet_directory_uri() . '/css/front-page.css',
            array('underscores-child-main'),
            filemtime(
                get_stylesheet_directory() . '/css/front-page.css'
            )
        );
    }
        // CSS de l'animation de scroll
    if (('front-page')) {
        wp_enqueue_style(
            'underscores-child-animations-css',
            get_stylesheet_directory_uri() . '/css/animations.css',
            array('underscores-child-main'),
            filemtime(
                get_stylesheet_directory() . '/css/animations.css'
            )
        );
    }
}
// CSS de la page regie-interne
if (('front-page')) {
    wp_enqueue_style(
        'underscores-child-regie-interne',
        get_stylesheet_directory_uri() . '/css/regie-interne.css',
        array('underscores-child-main'),
        filemtime(
            get_stylesheet_directory() . '/css/regie-interne.css'
        )
    );
}
// CSS du template texte
if (('template-textes')) {

    wp_enqueue_style(
        'underscores-child-template-textes',
        get_stylesheet_directory_uri() . '/css/template-textes.css',
        array('underscores-child-main'),
        filemtime(
            get_stylesheet_directory() . '/css/template-textes.css'
        )
    );
}
// CSS du convention collective
if (('convention-collective')) {

    wp_enqueue_style(
        'underscores-child-convention-collective',
        get_stylesheet_directory_uri() . '/css/convention-collective.css',
        array('underscores-child-main'),
        filemtime(
            get_stylesheet_directory() . '/css/convention-collective.css'
        )
    );
}
add_action('wp_enqueue_scripts', 'underscores_child_assets');
// CSS de la page Infolettre
if (is_page('infolettre-accueil')) {

    wp_enqueue_style(
        'underscores-child-infolettre-accueil',
        get_stylesheet_directory_uri() . '/css/infolettres.css',
        array('underscores-child-main'),
        filemtime(
            get_stylesheet_directory() . '/css/infolettres.css'
        )
    );
}
add_action('wp_enqueue_scripts', 'underscores_child_assets');




/**
 * Enregistre et charge le script JS principal du thème enfant en tant que module ES natif.
 *
 * Utilise wp_enqueue_script_module() (disponible depuis WordPress 6.5), qui permet
 * d'utiliser directement la syntaxe import/export dans main.js sans bundler (webpack, etc.).
 */
function underscores_child_scripts()
{

    wp_enqueue_script_module(
        'underscores-child-main',
        get_stylesheet_directory_uri() . '/js/main.js',
        array(),                // Dépendances de modules (autres modules requis avant celui-ci, si besoin).
        '1.0.0'
    );
    wp_enqueue_script(
        'underscores-child-carousel',
        get_stylesheet_directory_uri() . '/js/carousel.js',
        array(),                // Dépendances de modules (autres modules requis avant celui-ci, si besoin).
        '1.0.0'
    );
    wp_enqueue_script(
        'underscores-child-header',
        get_stylesheet_directory_uri() . '/js/header.js',
        array(),
        '1.0.0',
        true
    );
        wp_enqueue_script(
        'underscores-child-animations-js',
        get_stylesheet_directory_uri() . '/js/animations.js',
        array(),
        '1.0.0',
        true
    );
}
add_action('wp_enqueue_scripts', 'underscores_child_scripts');


/**
 * [ALTERNATIVE — désactivée] Enregistre et charge main.js via l'API classique wp_enqueue_script().
 *
 * À utiliser pour les équipes qui écrivent leur JS en procédural plutôt qu'en orienté objet
 * (voir l'alternative correspondante dans main.js).
 *
 * Si le projet grandit et que d'autres fichiers JS s'ajoutent, ceux-ci peuvent être enregistrés
 * séparément et déclarés comme dépendances dans le tableau ci-dessous pour garantir leur ordre
 * de chargement avant main.js.
 */
/*
function underscores_child_scripts() {

    wp_enqueue_script(
        'main',
        get_stylesheet_directory_uri() . '/js/main.js',
        array(),
        '1.0.0',
        array( 'strategy' => 'defer' )
    );
}
add_action( 'wp_enqueue_scripts', 'underscores_child_scripts' );
*/


/**
 * Page « Comité exécutif » : impose le gabarit template-comite.php,
 * même si un autre modèle (ex. « Page texte ») est sélectionné dans l'éditeur.
 */
function underscores_child_template_comite($template)
{
    if (underscores_child_est_page_comite()) {
        $gabarit = locate_template('template-comite.php');
        if ($gabarit) {
            return $gabarit;
        }
    }
    return $template;
}
add_filter('template_include', 'underscores_child_template_comite', 99);
