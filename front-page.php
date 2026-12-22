<?php
/**
 * The template for displaying all pages
 *
 * This is the template that displays all pages by default.
 * Please note that this is the WordPress construct of pages
 * and that other 'pages' on your WordPress site may use a
 * different template.
 *
 * @link https://developer.wordpress.org/themes/basics/template-hierarchy/
 *
 * @package Underscores
 */
get_header();
?>
<main id="primary" class="site-main">
    <div class="container apparition-scroll">
        <h1 class="main-title"><span class="text-rouge-titre">Qui</span><span> sommes-nous?</span></h1>
        <p class="main-p1">
            Le syndicat des professeures et professeurs du Collège de Maisonneuve (SPPCM) a pour objectifs l’étude,
            la défense et la promotion des intérêts et des objectifs professionnels, syndicaux, économiques et sociaux de ses membres.
            Il vise également la promotion de la recherche et de la qualité du travail en éducation.
        </p>
        <p class="main-p2">
            Le SPPCM regroupe plus de 630 membres. Fondé le 7 mars 1968, il est affilié à la fédération nationale des enseignantes et enseignants du Québec (FNEEQ),
            elle-même membre (ou filiale) de la Confédération des syndicats nationaux (CSN).
        </p>
        <p class="main-p3 common-links">
            <a href="<?php echo esc_url(get_permalink(40)); ?>">
                <span>Notre</span>
                <span class="blue-links"> structure </span>
                <span>en détails-></span>
            </a>
        </p>
        <img class="image-accueil" src="<?php echo esc_url(get_stylesheet_directory_uri() . '/images/dom.png'); ?>" alt="">
    </div>
    <div id="fond-contrast" class="container2">
        <h1 class="main-title apparition-scroll">Actualités</h1>
        <p class="main-actualitelinks common-links apparition-scroll">
            <a href="<?php echo esc_url(get_category_link(196)); ?>">
                <span>Toutes les</span>
                <span class="blue-links"> actualités-></span>
            </a>
        </p>
        <div class="main-bigActualiteImage text-dark">
            <?php
            $args = array(
                'post_type'      => 'post',
                'posts_per_page' => 9,
                'post_status'    => 'publish',
                'orderby'        => 'date',
                'order'          => 'DESC'
            );
            $actualites = new WP_Query($args);
            ?>
            <?php if ($actualites->have_posts()) : ?>
                <div class="carousel-actualites apparition-scroll">
                    <div class="carousel-piste">
                        <?php
                        $compteur = 0;
                        while ($actualites->have_posts()) :
                            $actualites->the_post();
                        ?>
                            <!-- Ouvrir un groupe toutes les 3 actualités -->
                            <?php if ($compteur % 3 === 0) : ?>
                                <div class="carousel-groupe">
                            <?php endif; ?>
                            <article class="carousel-slide">
                                <div class="OffsetCouleur-carousel-slide">
                                    <div class="carousel-contenu">
                                        <!-- Date de publication -->
                                        <p class="carousel-date">
                                            <?php echo esc_html(get_the_date('j F Y')); ?>
                                        </p>
                                        <!-- Titre de l'actualité -->
                                        <h2><?php the_title(); ?></h2>
                                        <!-- Description -->
                                        <p><?php echo esc_html(wp_trim_words(get_the_excerpt(), 20)); ?></p>
                                        <?php
                                        // Récupérer le contenu de l'article
                                        $contenu = get_post_field('post_content', get_the_ID());
                                        // Initialiser le lien source
                                        $lien_source = '';
                                        // Récupérer tous les liens présents dans l'article
                                        if (preg_match_all(
                                            '/<a\b[^>]*\bhref\s*=\s*["\']([^"\']+)["\'][^>]*>(.*?)<\/a>/is',
                                            $contenu, $resultats, PREG_SET_ORDER
                                        )) {
                                            // Parcourir les liens trouvés
                                            foreach ($resultats as $resultat) {
                                                // Récupérer le texte du lien
                                                $texte_lien = trim(html_entity_decode(wp_strip_all_tags($resultat[2]), ENT_QUOTES | ENT_HTML5, 'UTF-8'));
                                                // Vérifier si le lien correspond à Source
                                                if (strcasecmp($texte_lien, 'Source') === 0) {
                                                    $lien_source = esc_url(html_entity_decode($resultat[1], ENT_QUOTES | ENT_HTML5, 'UTF-8'), array('http', 'https'));
                                                    break;
                                                }
                                            }
                                        }
                                        ?>
                                        <!-- Lien vers la source externe -->
                                        <?php if (!empty($lien_source)) : ?>
                                            <a class="carousel-lien" href="<?php echo esc_url($lien_source); ?>" target="_blank" rel="noopener noreferrer">Lire la suite →</a>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            </article>
                            <?php $compteur++; ?>
                            <!-- Fermer le groupe après 3 actualités -->
                            <?php if ($compteur % 3 === 0 || $compteur === $actualites->post_count) : ?>
                                </div>
                            <?php endif; ?>
                        <?php endwhile; ?>
                    </div>
                    <!-- Pastilles de navigation -->
                    <div class="carousel-navigation">
                        <?php
                        $nombreGroupes = ceil($actualites->post_count / 3);
                        for ($i = 0; $i < $nombreGroupes; $i++) :
                        ?>
                            <button type="button" class="carousel-pastille <?php echo $i === 0 ? 'active' : ''; ?>" aria-label="Groupe <?php echo $i + 1; ?>" aria-current="<?php echo $i === 0 ? 'true' : 'false'; ?>"></button>
                        <?php endfor; ?>
                    </div>
                </div>
            <?php endif; ?>
            <?php wp_reset_postdata(); ?>
        </div>
        <h1 class="main-lisez apparition-scroll">
            <span>Lisez notre</span>
            <span class="text-rouge-titre">infolettre</span>
        </h1>
        <div class="div-bg-red main-info apparition-scroll"><p class="text-button">Infolettre</p></div>
        <div class="div-bg-red main-lettre apparition-scroll"><p class="text-button"> 26 - 27</p></div>
        <p class="main-infolettrelinks common-links apparition-scroll">
            <a href="<?php echo esc_url(get_permalink(5569)); ?>">
                <span>Toutes les</span><span class="blue-links"> Infolettres-></span>
            </a>
        </p>
        <div class="main-tinyInfolettreImage apparition-scroll"></div>
    </div>
    <div id="" class="container3 apparition-scroll">
        <h1 class="main-title"><span>À</span><span class="text-rouge-titre"> votre</span><span> service</span></h1>
        <div class="imgC3"><img></div>
        <p class="main-p1">La convention collective définit les détails de l’entente entre vous et votre employeur.</p>
        <p class="main-p3 common-links lien-collection ">
            <a href="<?php echo esc_url(get_permalink(3738)); ?>">
                <span>Consulter la</span><span class="blue-links"> convention-></span>
            </a>
        </p>
    </div>
    <div id="" class="container4 apparition-scroll">
        <h1 class="main-title"><span class="text-rouge-titre">Avantages</span><span> sociaux</span></h1>
        <p class="main-p1">Votre adhésion au SPPCM vous donne droit à certains avantages sociaux.</p>
        <p class="main-p2 common-links">
            <a href="<?php echo esc_url(get_permalink(2422)); ?>">
                <span>Consulter les</span><span class="blue-links"> avantages sociaux-></span>
            </a>
        </p>
    </div>
    <?php
    /**
     * Récupérer toutes les entrées du Post Type, ici comite-executif
     */
    // args
    $args = array('posts_per_page' => -1, 'post_type' => 'texte-front-page');
    // query
    $the_query = new WP_Query($args);
    //var_dump($the_query);
    /**
     * Boucler sur toutes les entrées récupérées
     */
    if ($the_query->have_posts()): ?>
        <section>
            <div class="">
                <h2>Comité exécutif</h2>
                <div>
                    <?php while ($the_query->have_posts()) : $the_query->the_post();
                        $nom = get_the_title();
                        /**
                         * Récupérer les champs ACF de l'itération'
                         */
                        $champs = get_fields();
                        $url_image = $champs['comite_image'];
                        $poste = $champs['comite_poste'];
                    ?>
                        <article class="tile">
                            <a href="<?php the_permalink(); ?>">
                                <?php if ($url_image) : ?>
                                    <div><img src="<?php echo $url_image; ?>" class=""></div>
                                <?php endif ?>
                                <div>
                                    <h3><?php echo $nom; ?></h3>
                                    <?php if ($poste) : ?>
                                        <?php // Version avec la fonction WordPress the_title() directement dans la balise ?>
                                        <small><?php echo $poste; ?></small>
                                    <?php endif ?>
                                </div>
                            </a>
                        </article>
                    <?php endwhile; ?>
                </div>
            </div>
        </section>
    <?php endif; ?>
    <?php wp_reset_postdata(); ?>
</main><!-- #main -->
<?php
get_sidebar();
get_footer();
