<?php
/* Template Name: Annonceurs */


get_header(); ?>

<svg class="hero-wave -mt-px -mb-px block h-16 w-full rotate-180 text-[#fdbe00] z-20 md:h-24 bg-orange" viewBox="0 0 1440 100"
    preserveAspectRatio="none" aria-hidden="true">
    <path fill="currentColor"
        d="M0 40 Q 60 0 120 40 T 240 40 T 360 40 T 480 40 T 600 40 T 720 40 T 840 40 T 960 40 T 1080 40 T 1200 40 T 1320 40 T 1440 40 V100 H0 Z" />
</svg>

<main class=" w-full overflow-hidden ">
    <?php

    // url du fichier
    function kit_media_url($champ)
    {
        if (is_array($champ)) {
            return $champ['url'] ?? '';
        }
        if (is_numeric($champ)) {
            return wp_get_attachment_url($champ);
        }
        return $champ ?: '';
    }

    while (have_posts()) : the_post();
        $titre       = get_field('titre');
        $logo_image_url    = get_field('logo_image');
        $logo_url    = kit_media_url(get_field('logo'));
        $typo_image_url = get_field('typo_image');
        $typo_url  = kit_media_url(get_field('typographie'));
        $courriel = get_field('courriel');
        $telephone = get_field('telephone');

    ?>


        <div>
            <!-- asset décoratif -->
            <svg class="max-md:hidden pointer-events-none absolute inset-0 top-240 z-[0]  size-full opacity-55" viewBox="0 0 1440 600" preserveAspectRatio="none" aria-hidden="true">
                <path d="M42 126 C150 38 245 54 330 96 S475 108 550 92 C638 73 700 130 770 202 C818 252 780 301 720 286 C622 262 538 248 450 284 S282 285 220 278 C126 267 56 322 56 386 C56 449 132 477 210 451 C305 420 366 358 480 378 S658 440 770 450 C882 460 934 432 1034 441 C1143 450 1212 514 1318 484 C1360 472 1380 440 1398 404"
                    fill="none" stroke="#fef2ca" stroke-width="6" stroke-linecap="round" stroke-dasharray="14 18" />
            </svg>


            <section class="bg-orange px-4 py-10  ">



                <div class="container mx-auto z-[20]">

                    <h1 class="text-5xl md:text-7xl font-bold text-white my-24 max-md:my-10 text-right rotate-[3deg] relative">
                        <?php echo esc_html($titre ?: get_the_title()); ?>
                    </h1>

                    <!-- asset décoratif -->
                    <img src="<?php echo esc_url(get_stylesheet_directory_uri()); ?>/assets/objets/Personnage2.png"
                        alt="asset bonhomme"
                        class="max-md:hidden w-60 absolute top-280 left-290 donation-float z-20 ">

                    <!-- asset décoratif -->
                    <img src="<?php echo esc_url(get_stylesheet_directory_uri()); ?>/assets/objets/Star.png"
                        alt="texture de point overlay"
                        class="max-md:hidden w-30 absolute top-270 left-150 -rotate-15 ">



                    <div class="relative z-10 grid gap-6 md:grid-cols-2 pb-12">



                        <!-- logos -->
                        <?php if ($logo_image_url || $logo_url) : ?>
                            <article class="bg-beige rounded-[24px] border-t-2 border-x-2 border-b-8 border-black hover:border-violet hover:scale-102 hover:-rotate-1 transition-all duration-300 p-6 flex flex-col gap-4">
                                <h2 class="text-2xl font-bold text-black">Logos</h2>

                                <?php if ($logo_image_url) : ?>
                                    <img class="w-full h-48 object-contain" src="<?php echo esc_url($logo_image_url); ?>" alt="Logo de la radio">
                                <?php endif; ?>

                                <?php if ($logo_url) : ?>
                                    <p class="text-black text-2xl max-md:text-xl">Téléchargez les logos utilisés par la radio.</p>

                                    <a href="<?php echo esc_url($logo_url); ?>" download
                                        class="bg-white hover:bg-violet text-black  font-bold no-underline text-center p-4 rounded-[30px] btn-press">
                                        Télécharger les logos
                                    </a>
                                <?php endif; ?>
                            </article>
                        <?php endif; ?>

                        <!-- typos -->
                        <?php if ($typo_image_url || $typo_url) : ?>
                            <article class="bg-beige rounded-[24px] border-t-2 border-x-2 border-b-8 border-black hover:border-violet hover:scale-102 hover:rotate-1 transition-all duration-300 p-6 flex flex-col gap-4">
                                <h2 class="text-2xl font-bold text-black">Typographie</h2>

                                <?php if ($typo_image_url) : ?>
                                    <img class="w-full h-20 my-14 max-md:my-6 object-contain" src="<?php echo esc_url($typo_image_url); ?>" alt="Aperçu de la typographie">
                                <?php endif; ?>

                                <?php if ($typo_url) : ?>
                                    <p class="text-black text-2xl max-md:text-xl">Téléchargez les polices d'écriture utilisées par la radio.</p>
                                    <a href="<?php echo esc_url($typo_url); ?>" download
                                        class="bg-white hover:bg-violet text-black  font-bold no-underline text-center p-4 rounded-[30px] btn-press">
                                        Télécharger les typographies
                                    </a>
                                <?php endif; ?>
                            </article>
                        <?php endif; ?>

                    </div>
                </div>

            </section>

            <svg class="hero-wave relative z-10 -mt-px -mb-px block h-16 w-full bg-beige rotate-180 text-orange md:h-24" viewBox="0 0 1440 100"
                preserveAspectRatio="none" aria-hidden="true">
                <path fill="currentColor"
                    d="M0 40 Q 60 0 120 40 T 240 40 T 360 40 T 480 40 T 600 40 T 720 40 T 840 40 T 960 40 T 1080 40 T 1200 40 T 1320 40 T 1440 40 V100 H0 Z" />
            </svg>


            <!-- asset décoratif -->
            <svg class="max-md:hidden pointer-events-none absolute inset-0 top-450 z-0  size-full opacity-55" viewBox="0 0 1440 600" preserveAspectRatio="none" aria-hidden="true">
                <path d="M42 126 C150 38 245 54 330 96 S475 108 550 92 C638 73 700 130 770 202 C818 252 780 301 720 286 C622 262 538 248 450 284 S282 285 220 278 C126 267 56 322 56 386 C56 449 132 477 210 451 C305 420 366 358 480 378 S658 440 770 450 C882 460 934 432 1034 441 C1143 450 1212 514 1318 484 C1360 472 1380 440 1398 404"
                    fill="none" stroke="#e0cafe" stroke-width="6" stroke-linecap="round" stroke-dasharray="14 18" />
            </svg>


            <!-- nous joindre -->
            <section class="bg-beige px-4 md:px-8 py-8 md:py-24 overflow-hidden md:overflow-visible">


                <article class="container mx-auto mx-32 max-md:mx-0 max-md:scale-100 relative flex flex-col scale-110 md:flex-row md:items-center  gap-4 md:gap-24">

                    <article class="container mx-auto relative flex flex-col scale md:flex-row md:items-center gap-4 md:gap-24">


                        <div class="flex flex-col items-center ml-32 max-md:ml-0 md:block">
                            <!-- asset décoratif -->
                            <img src="<?php echo esc_url(get_stylesheet_directory_uri()); ?>/assets/objets/disco-ball2.png"
                                alt="" aria-hidden="true"
                                class="w-30 self-end z-20  md:w-38 md:absolute md:-top-20 md:right-56">

                            <h2 class="text-5xl top-0 md:text-6xl text-violet rotate-[-3deg]   ">On jase?</h2>

                            <!-- asset décoratif -->
                            <img src="<?php echo esc_url(get_stylesheet_directory_uri()); ?>/assets/objets/phone2.png"
                                alt="main qui tient un téléphone"
                                class="rotate-[30deg] w-32 mt-6  donation-float md:mt-0 md:w-50 md:ml-30 ">

                            <!-- asset décoratif -->
                            <img src="<?php echo esc_url(get_stylesheet_directory_uri()); ?>/assets/objets/rond-points.png"
                                alt="texture de point overlay"
                                class="rotate-[30deg] w-110 max-md:w-64 max-md:left-1/2 max-md:-translate-x-1/2 absolute top-10 mix-blend-overlay brightness-1000 scale-90   ">

                        </div>

                        <div class="ml-50 max-md:ml-0 relative z-10">
                            <div class="bg-violet w-full   md:w-150 p-14 md:p-12 pb-16 md:pb-24 md:pr-[35%] min-h-[18rem] [-webkit-mask-size:100%_70%] [mask-size:100%_70%] md:[-webkit-mask-size:100%_70%] md:[mask-size:100%_70%]"
                                style="-webkit-mask-image: url('<?php echo esc_url(get_stylesheet_directory_uri()); ?>/assets/objets/Union.png');
                        mask-image: url('<?php echo esc_url(get_stylesheet_directory_uri()); ?>/assets/objets/Union.png');
                        -webkit-mask-position: center; mask-position: center;
                        -webkit-mask-repeat: no-repeat; mask-repeat: no-repeat;">



                                <h2 class="text-5xl max-md:text-4xl text-beige mb-8 mt-24 md:w-100">Équipe des ventes :</h2>

                                <ul class="w-full md:w-100 ">
                                    <li class="mb-8  ">
                                        <a class="bg-orange text-black font-bold btn-press no-underline text-center p-2 rounded-[30px] inline-block max-md:max-w-full max-md:break-words" href="mailto:radiolamatanie@gmail.com">
                                            <?php echo esc_html($courriel); ?></a>
                                    </li>

                                    <li class="mb-6 ">
                                        <a class=" bg-orange text-black font-bold btn-press no-underline text-center p-2 rounded-[30px] inline-block " href="tel:+15812327434">
                                            <?php echo esc_html($telephone); ?></a>
                                    </li>
                                </ul>

                            </div>
                        </div>

                    </article>
                </article>

            </section>



        </div>
    <?php endwhile; ?>


</main>

<svg class="hero-wave -mt-px -mb-px block h-12 w-full rotate-180 text-beige md:h-16" viewBox="0 20 1440 80"
    preserveAspectRatio="none" aria-hidden="true">
    <path fill="currentColor"
        d="M0 40 Q 60 0 120 40 T 240 40 T 360 40 T 480 40 T 600 40 T 720 40 T 840 40 T 960 40 T 1080 40 T 1200 40 T 1320 40 T 1440 40 V100 H0 Z" />
</svg>

<?php get_footer(); ?>