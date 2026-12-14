<?php
/**
 * Mise en page de la page « Comité exécutif » à partir du contenu de l'éditeur.
 *
 * Rien à configurer : la page garde son tableau habituel (photo à gauche,
 * à droite le nom + fonction, la discipline en italique, puis le texte).
 * Pour chaque ligne du tableau, cette fonction construit une carte « membre »
 * stylée par css/comite.css (mobile, tablette, bureau).
 *
 * Règles de lecture d'une ligne :
 * Le titre de la page (h1) est affiché par le gabarit ; le premier texte placé
 * avant le tableau (ex. « Comité exécutif 2025-2026 ») devient le sous-titre.
 *
 *  - 1re image            → photo
 *  - 1er paragraphe       → nom et fonction (« Nom, fonction »)
 *  - 2e paragraphe        → discipline (texte rouge) s'il est en italique ou court
 *  - paragraphes suivants → texte de présentation
 *
 * @package Underscores
 */

/**
 * Contenu d'un nœud en HTML (sans la balise elle-même).
 */
function sppcm_comite_inner_html(DOMNode $node)
{
    $html = '';
    foreach ($node->childNodes as $child) {
        $html .= $node->ownerDocument->saveHTML($child);
    }
    return $html;
}

/**
 * Texte d'un nœud, espaces insécables compris, nettoyé.
 */
function sppcm_comite_texte(DOMNode $node)
{
    $t = str_replace("\xC2\xA0", ' ', $node->textContent);
    return trim(preg_replace('/\s+/u', ' ', $t));
}

/**
 * Image d'un membre : version responsive WordPress si l'ID est connu.
 */
function sppcm_comite_image(DOMElement $img, $premiere)
{
    $alt = $img->getAttribute('alt');

    if (preg_match('/wp-image-(\d+)/', $img->getAttribute('class'), $m)) {
        $html = wp_get_attachment_image(
            (int) $m[1],
            'large',
            false,
            array(
                'alt'     => $alt,
                'loading' => $premiere ? 'eager' : 'lazy',
                'sizes'   => '(min-width: 64em) 20rem, (min-width: 48em) 35vw, 90vw',
            )
        );
        if ($html) {
            return $html;
        }
    }

    return sprintf(
        '<img src="%s" alt="%s" loading="%s">',
        esc_url($img->getAttribute('src')),
        esc_attr($alt),
        $premiere ? 'eager' : 'lazy'
    );
}

/**
 * Transforme le contenu de la page en liste de cartes.
 * Si le contenu n'a pas de tableau, il est renvoyé tel quel.
 */
function sppcm_comite_rendre($html)
{
    if (! class_exists('DOMDocument') || false === stripos($html, '<table')) {
        return $html;
    }

    $dom = new DOMDocument('1.0', 'UTF-8');
    libxml_use_internal_errors(true);
    $dom->loadHTML('<?xml encoding="utf-8" ?><div id="sppcm-racine">' . $html . '</div>');
    libxml_clear_errors();

    $racine = $dom->getElementsByTagName('div')->item(0);
    $xpath  = new DOMXPath($dom);

    $titre   = '';
    $intro   = '';
    $membres = '';
    $n       = 0;

    foreach (iterator_to_array($racine->childNodes) as $noeud) {

        // --- Contenu hors tableau : le 1er texte devient le titre de la page.
        if (! ($noeud instanceof DOMElement) || 'table' !== strtolower($noeud->nodeName)) {
            $texte = sppcm_comite_texte($noeud);
            if ('' === $texte) {
                continue;
            }
            if ('' === $titre && '' === $membres) {
                $titre = $texte;
            } else {
                $intro .= $dom->saveHTML($noeud);
            }
            continue;
        }

        // --- Tableau : une ligne = un membre.
        foreach ($xpath->query('.//tr', $noeud) as $ligne) {

            $img = $xpath->query('.//img', $ligne)->item(0);
            $photo = $img instanceof DOMElement ? sppcm_comite_image($img, 0 === $n) : '';

            // La cellule de texte est celle qui contient le plus de texte.
            $cellule = null;
            $max     = 0;
            foreach ($xpath->query('./td|./th', $ligne) as $td) {
                $len = mb_strlen(sppcm_comite_texte($td));
                if ($len > $max) {
                    $max     = $len;
                    $cellule = $td;
                }
            }
            if (! $cellule) {
                continue;
            }

            // Blocs de la cellule (paragraphes, titres) ; sinon découpe sur <br>.
            $blocs    = array();
            $a_blocs  = $xpath->query('./p|./h1|./h2|./h3|./h4|./h5|./h6|./div|./ul|./ol|./blockquote', $cellule)->length > 0;
            foreach ($cellule->childNodes as $enfant) {
                if ($a_blocs && ($enfant instanceof DOMElement) && '' !== sppcm_comite_texte($enfant)) {
                    $blocs[] = array(
                        'texte'  => sppcm_comite_texte($enfant),
                        'html'   => $dom->saveHTML($enfant),
                        'italic' => $xpath->query('descendant-or-self::em|descendant-or-self::i', $enfant)->length > 0,
                    );
                }
            }
            if (! $a_blocs || count($blocs) < 2) {
                $morceaux = preg_split('/<br\s*\/?>/i', sppcm_comite_inner_html($cellule));
                $blocs    = array();
                foreach ($morceaux as $morceau) {
                    $propre = trim(wp_strip_all_tags($morceau));
                    if ('' !== str_replace("\xC2\xA0", '', $propre)) {
                        $blocs[] = array(
                            'texte'  => trim(str_replace("\xC2\xA0", ' ', $propre)),
                            'html'   => '<p>' . $morceau . '</p>',
                            'italic' => (bool) preg_match('/<(em|i)[ >]/i', $morceau),
                        );
                    }
                }
            }
            if (! $blocs) {
                continue;
            }

            $nom  = array_shift($blocs);
            $role = '';
            if ($blocs && ($blocs[0]['italic'] || (count($blocs) > 1 && mb_strlen($blocs[0]['texte']) < 90))) {
                $role = array_shift($blocs);
            }
            $corps = '';
            foreach ($blocs as $bloc) {
                $corps .= $bloc['html'];
            }

            $n++;
            $membres .= '<article class="membre">';
            $membres .= '<h2 class="membre__nom">' . esc_html($nom['texte']) . '</h2>';
            if ($photo) {
                $membres .= '<figure class="membre__photo">' . $photo . '</figure>';
            }
            if ($role || '' !== trim(wp_strip_all_tags($corps))) {
                $membres .= '<div class="membre__carte">';
                if ($role) {
                    $membres .= '<p class="membre__role">' . esc_html($role['texte']) . '</p>';
                }
                if ('' !== trim(wp_strip_all_tags($corps))) {
                    $membres .= '<div class="membre__texte">' . wp_kses_post($corps) . '</div>';
                }
                $membres .= '</div>';
            }
            $membres .= '</article>';
        }
    }

    $sortie = '';
    if ('' !== $titre) {
        $sortie .= '<p class="comite__sous-titre">' . esc_html($titre) . '</p>';
    }
    if ('' !== $intro) {
        $sortie .= '<div class="comite__intro">' . wp_kses_post($intro) . '</div>';
    }
    $sortie .= '<div class="comite__liste">' . $membres . '</div>';

    return $sortie;
}
