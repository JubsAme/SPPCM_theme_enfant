<?php

/*
Template Name: regie-interne
*/

get_header();
?>
<main id="primary" class="site-main">
	<div class="container-regie-interne">
		<h1 class="main-title-regie-interne">Régie interne</h1>
		<?php
		$i = 0;
		while ($i < 3) :
		?>
			<div class="meow">
			<?php
			$i = $i + 1;
		endwhile; // End of the loop.
			?>
			<div class="meow">
				<h1>PDF</h1>
			</div>
			<?php
			/**
			 * Récupérer toutes les entrées du Post Type, ici comite-executif
			 */

			// args
			$args = array(
				'posts_per_page'    => -1,
				'post_type'     => 'texte-front-page',
			);

			// query
			$the_query = new WP_Query($args);
			//var_dump($the_query);
			?>


			<?php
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
											<div>
												<img src="<?php echo $url_image; ?>" class="">
											</div>
										<?php endif ?>
										<div>
											<h3><?php echo $nom; ?></h3>
											<?php if ($poste) : ?>
												<?php // Version avec la fonction WordPress the_title() directement dans la balise 
												?>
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

			</div>
</main><!-- #main -->

<?php
get_sidebar();
get_footer();
