<?php
/* Template Name: Identité Visuelle */


if (!function_exists('identite_visuelle_url')) {
    function identite_visuelle_url($champ)
    {
        if (is_array($champ)) {
            return $champ['url'] ?? '';
        }
        if (is_numeric($champ)) {
            return wp_get_attachment_url($champ);
        }
        return $champ ?: '';
    }
}

get_header(); ?>


<?php while (have_posts()) : the_post();


    $titre      = get_field('titre');
    $description = get_field('description');
    $logos       = identite_visuelle_url(get_field('logos'));
    $image_logo  = identite_visuelle_url(get_field('image_logo'));
    $assets_graphiques = identite_visuelle_url(get_field('assets_graphiques'));
    $image_asset = identite_visuelle_url(get_field('image_asset'));
?>

    <svg class="hero-wave -mt-px -mb-px block h-16 w-full rotate-180 text-[#fdbe00] z-20 md:h-24 bg-violet" viewBox="0 0 1440 100"
        preserveAspectRatio="none" aria-hidden="true">
        <path fill="currentColor"
            d="M0 40 Q 60 0 120 40 T 240 40 T 360 40 T 480 40 T 600 40 T 720 40 T 840 40 T 960 40 T 1080 40 T 1200 40 T 1320 40 T 1440 40 V100 H0 Z" />
    </svg>

    <main class="identite-page w-full overflow-hidden ">

        <section class="  bg-violet text-beige py-8 px-4 md:py-16 md:px-8">

            <h2 class=" titre-section-accueil titre-section-accueil--meteo  uppercase  cursor-pointer container mx-auto px-4 md:px-8 text-7xl  "><?php the_title(); ?></h2>

            <!-- asset décoratif etoile jaune -->
            <img src="<?php echo esc_url(get_stylesheet_directory_uri()); ?>/assets/objets/Star5.png"
                alt="étoile blanche décorative"
                class="max-md:hidden w-30 absolute top-300 right-20 -rotate-15 donation-float ">

            <!-- asset décoratif ellipse purple -->
            <img src="<?php echo esc_url(get_stylesheet_directory_uri()); ?>/assets/objets/Ellipse9.png"
                alt="Ellipse mauve décorative"
                class="max-md:hidden w-30 absolute top-350 left-150 -rotate-15 donation-float ">

            <!-- asset décoratif étoile orange -->
            <img src="<?php echo esc_url(get_stylesheet_directory_uri()); ?>/assets/objets/Star2.png"
                alt="Étoile orange décorative"
                class="max-md:hidden w-20 absolute top-260 left-50 -rotate-15 donation-float ">

            <!-- asset décoratif point blanc -->
            <img src="<?php echo esc_url(get_stylesheet_directory_uri()); ?>/assets/objets/rond-points.png"
                alt="points blancs décorative"
                class="max-md:hidden w-100 absolute top-380 right-30 -rotate-15 donation-float  ">

            <!-- asset décoratif étoile orange -->
            <img src="<?php echo esc_url(get_stylesheet_directory_uri()); ?>/assets/objets/discoball1.png"
                alt="Étoile orange décorative"
                class="max-md:hidden w-100 absolute top-380 right-30 -rotate-15   ">

            <div class="container mx-auto px-4 md:px-8">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-8 items-center justify-center">
                    <?php if ($description) : ?>
                        <p class="text-lg w-150  "><?php echo esc_html($description); ?></p>
                    <?php endif; ?>

                    <!-- card logos -->
                    <article class="news-card flex flex-col items-center justify-center space-y-4 bg-white border-4 border-b-12 border-yellow rotate-2 p-6 rounded-[30px] shadow-md">

                        <?php if ($image_logo) : ?>
                            <img src="<?php echo esc_url($image_logo); ?>" alt="Logo de la station" class="w-48 h-auto hover:scale-105 transition-transform duration-300">
                        <?php endif; ?>

                        <?php if ($logos) : ?>
                            <a href="<?php echo esc_url($logos); ?>" download class="inline-block bg-orange text-beige font-bold btn-press no-underline hover:bg-violet hover:text-beige py-2 px-4 rounded-[20px] transition duration-300">Télécharger les logos</a>
                        <?php endif; ?>
                    </article>


                    <article class="news-card flex flex-col items-center justify-center space-y-4 bg-white border-4 border-b-12 border-yellow -rotate-2 p-6 rounded-[30px] shadow-md">

                        <?php if ($image_asset) : ?>
                            <img src="<?php echo esc_url($image_asset); ?>" alt="Asset graphique" class="w-48 h-auto hover:scale-105 transition-transform duration-300">
                        <?php endif; ?>
                        <?php if ($assets_graphiques) : ?>
                            <a href="<?php echo esc_url($assets_graphiques); ?>" download class="inline-block bg-orange text-beige font-bold btn-press no-underline hover:bg-violet hover:text-beige py-2 px-4 rounded-[20px] transition duration-300">Télécharger les assets graphiques</a>
                        <?php endif; ?>

                    </article>

                    <!-- palette de couleurs -->


                    <article class="news-card flex flex-col items-center justify-center space-y-4 bg-white border-4 border-b-12 border-yellow rotate-2 p-6 rounded-[30px] shadow-md">


                        <div class="identite-palette-items scale-150 m-20" aria-label="Couleurs de la charte">
                            <button type="button" class="identite-palette-item" style="--color: #0f0e0f" data-color="#0f0e0f" data-name="Noir" aria-label="Copier le noir, #0f0e0f"></button>
                            <button type="button" class="identite-palette-item" style="--color: #540d6e" data-color="#540d6e" data-name="Violet foncé" aria-label="Copier le violet foncé, #540d6e"></button>
                            <button type="button" class="identite-palette-item" style="--color: #a768f4" data-color="#a768f4" data-name="Violet" aria-label="Copier le violet, #a768f4"></button>
                            <button type="button" class="identite-palette-item" style="--color: #ff8600" data-color="#ff8600" data-name="Orange" aria-label="Copier l’orange, #ff8600"></button>
                            <button type="button" class="identite-palette-item" style="--color: #fdbe00" data-color="#fdbe00" data-name="Jaune" aria-label="Copier le jaune, #fdbe00"></button>
                            <button type="button" class="identite-palette-item" style="--color: #fef2ca" data-color="#fef2ca" data-name="Beige" aria-label="Copier le beige, #fef2ca"></button>
                        </div>
                        <p class="identite-palette-status" aria-live="polite"></p>
                    </article>

                </div>
            </div>


        <?php endwhile; ?>

        </section>
    </main>

    <svg class="hero-wave -mt-px -mb-px block h-12 w-full rotate-180 text-violet md:h-16" viewBox="0 20 1440 80"
        preserveAspectRatio="none" aria-hidden="true">
        <path fill="currentColor"
            d="M0 40 Q 60 0 120 40 T 240 40 T 360 40 T 480 40 T 600 40 T 720 40 T 840 40 T 960 40 T 1080 40 T 1200 40 T 1320 40 T 1440 40 V100 H0 Z" />
    </svg>

    <?php get_footer(); ?>