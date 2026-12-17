<?php
/* Template Name: Annonceurs */
get_header(); ?>

<!-- Vague supérieure (jaune -> orange) -->
<svg class="hero-wave relative z-20 -mt-px -mb-px block h-16 w-full rotate-180 bg-orange text-[#fdbe00] md:h-24" viewBox="0 0 1440 100"
    preserveAspectRatio="none" aria-hidden="true">
    <path fill="currentColor"
        d="M0 40 Q 60 0 120 40 T 240 40 T 360 40 T 480 40 T 600 40 T 720 40 T 840 40 T 960 40 T 1080 40 T 1200 40 T 1320 40 T 1440 40 V100 H0 Z" />
</svg>

<main class="annonceurs-page w-full overflow-x-clip">
    <?php
    // Récupère l'URL d'un champ fichier/image SCF ou WP
    function annonceurs_url($champ)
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
        $courriel  = get_field('courriel');
        $telephone = get_field('telephone');
    ?>
        <!-- Section : Plan de visibilité 2026 -->
        <section id="plan-visibilite" class="relative bg-orange px-4 pt-10 pb-12 md:px-8 md:pt-16 md:pb-16">
            <!-- Assets décoratifs (PC xl+) -->
            <img src="<?php echo esc_url(get_stylesheet_directory_uri()); ?>/assets/objets/Star.png"
                alt="" aria-hidden="true"
                class="pointer-events-none hidden xl:block w-24 absolute top-14 left-12 -rotate-15 meteo-sun-spin z-20">
            <img src="<?php echo esc_url(get_stylesheet_directory_uri()); ?>/assets/objets/Personnage2.png"
                alt="" aria-hidden="true"
                class="pointer-events-none hidden xl:block w-52 absolute -top-2 right-[28%] donation-float z-20">
            <img src="<?php echo esc_url(get_stylesheet_directory_uri()); ?>/assets/objets/Star5.png"
                alt="" aria-hidden="true"
                class="pointer-events-none hidden xl:block w-28 absolute top-64 right-10 -rotate-15 meteo-sun-spin z-20">
            <img src="<?php echo esc_url(get_stylesheet_directory_uri()); ?>/assets/objets/flowers 1.png"
                alt="" aria-hidden="true"
                class="hidden xl:block w-56 absolute bottom-2 left-8 -rotate-12 z-20 deco-saut">

            <div class="container relative z-10 mx-auto max-w-6xl">
                <!-- En-tête de section -->
                <div class="mb-8 flex flex-wrap items-center justify-between gap-4">
                    <div>
                        <h2 class="titre-section-accueil titre-section-accueil--meteo font-title text-4xl uppercase leading-none text-white sm:text-5xl md:text-6xl">
                            Plan de visibilité
                        </h2>
                        <p class="mt-3 max-w-2xl text-base leading-relaxed text-white sm:text-lg">
                            Différentes occasions de visibilité s’offrent aux organismes et entreprises souhaitant soutenir la création de la première radio communautaire de La Matanie.
                        </p>
                    </div>
                    <span class="inline-flex items-center rounded-xl bg-black px-5 py-2 font-title text-xl font-black text-white">
                        2026
                    </span>
                </div>

                <?php
                $visibilite_paliers = ['500 $', '1 000 $', '1 500 $', '2 000 $'];
                $visibilite_lignes = [
                    ['label' => 'Remerciement Facebook',                       'tiers' => [true,  true,  true,  true]],
                    ['label' => 'Petit logo sur affiche lors de réimpressions', 'tiers' => [false, true,  false, false]],
                    ['label' => 'Grand logo sur affiche lors de réimpressions', 'tiers' => [false, false, true,  true]],
                    ['label' => 'Bannière à l’événement-bénéfice',              'tiers' => [false, false, false, true]],
                    ['label' => 'Logo sur le site Internet',                    'tiers' => [false, false, false, true]],
                ];
                ?>

                <!-- Tableau des paliers de visibilité -->
                <div class="annonceurs-plan-table overflow-hidden rounded-3xl border-[3px] border-black bg-white shadow-[0_8px_0_#0f0e0f] transition-transform duration-300 ease-out md:hover:scale-102">
                    <!-- Vagues décoratives en haut de la carte -->
                    <div class="relative bg-orange pt-3">
                        <svg class="block h-6 w-full text-yellow" viewBox="0 0 1440 100" preserveAspectRatio="none" aria-hidden="true">
                            <path fill="currentColor" d="M0 40 Q 120 0 240 40 T 480 40 T 720 40 T 960 40 T 1200 40 T 1440 40 V100 H0 Z" />
                        </svg>
                        <svg class="-mt-3 block h-6 w-full text-violet" viewBox="0 0 1440 100" preserveAspectRatio="none" aria-hidden="true">
                            <path fill="currentColor" d="M0 50 Q 120 10 240 50 T 480 50 T 720 50 T 960 50 T 1200 50 T 1440 50 V100 H0 Z" />
                        </svg>
                    </div>

                    <!-- Mobile (< md) : cartes empilées par palier -->
                    <div class="md:hidden">
                        <div class="bg-purple px-5 py-3.5 text-center font-title text-base font-black text-white">
                            Une radio accessible et inclusive!
                        </div>
                        <div class="divide-y-2 divide-black/15">
                            <?php foreach ($visibilite_paliers as $tier_index => $palier) : ?>
                                <div class="p-4">
                                    <div class="mb-3 flex items-center justify-between">
                                        <span class="inline-flex rounded-full border-2 border-black bg-yellow px-4 py-1 font-title text-base font-black text-black">
                                            <?php echo esc_html($palier); ?>
                                        </span>
                                    </div>
                                    <ul class="space-y-2">
                                        <?php foreach ($visibilite_lignes as $ligne) : ?>
                                            <?php if (!empty($ligne['tiers'][$tier_index])) : ?>
                                                <li class="flex items-start gap-2.5 text-sm font-bold text-black">
                                                    <span class="mt-0.5 inline-flex size-5 shrink-0 items-center justify-center rounded-full bg-purple text-xs font-black text-white" aria-hidden="true">✓</span>
                                                    <span><?php echo esc_html($ligne['label']); ?></span>
                                                </li>
                                            <?php endif; ?>
                                        <?php endforeach; ?>
                                    </ul>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    </div>

                    <!-- Tablette & PC (md+) : tableau complet -->
                    <div class="hidden overflow-x-auto md:block">
                        <table class="w-full min-w-[680px] border-collapse text-left">
                            <thead>
                                <tr class="bg-purple text-white">
                                    <th scope="col" class="px-6 py-4 font-title text-base font-black sm:text-lg">
                                        <span>Une radio accessible et inclusive!</span>
                                    </th>
                                    <?php foreach ($visibilite_paliers as $palier) : ?>
                                        <th scope="col" class="px-4 py-4 text-center font-title text-base font-black whitespace-nowrap sm:text-lg">
                                            <?php echo esc_html($palier); ?>
                                        </th>
                                    <?php endforeach; ?>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($visibilite_lignes as $ligne) : ?>
                                    <tr class="border-t-2 border-black/15">
                                        <th scope="row" class="px-6 py-4 text-sm font-bold text-black sm:text-base">
                                            <?php echo esc_html($ligne['label']); ?>
                                        </th>
                                        <?php foreach ($ligne['tiers'] as $inclus) : ?>
                                            <td class="border-l-2 border-black/15 px-4 py-4 text-center <?php echo $inclus ? 'bg-beige' : 'bg-white'; ?>">
                                                <?php if ($inclus) : ?>
                                                    <span class="inline-flex size-7 items-center justify-center rounded-full bg-purple text-sm font-black text-white" aria-label="Inclus">✓</span>
                                                <?php else : ?>
                                                    <span class="text-black/20" aria-label="Non inclus">—</span>
                                                <?php endif; ?>
                                            </td>
                                        <?php endforeach; ?>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </section>

        <!-- Vague intermédiaire (orange -> beige) -->
        <svg class="hero-wave relative z-20 -mt-px -mb-px block h-16 w-full rotate-180 bg-beige text-orange md:h-24" viewBox="0 0 1440 100"
            preserveAspectRatio="none" aria-hidden="true">
            <path fill="currentColor"
                d="M0 40 Q 60 0 120 40 T 240 40 T 360 40 T 480 40 T 600 40 T 720 40 T 840 40 T 960 40 T 1080 40 T 1200 40 T 1320 40 T 1440 40 V100 H0 Z" />
        </svg>

        <!-- Section : Nous joindre (équipe des ventes) -->
        <section class="relative overflow-hidden bg-beige bg-[linear-gradient(to_right,rgba(255,102,0,0.14)_1px,transparent_1px),linear-gradient(to_bottom,rgba(255,102,0,0.14)_1px,transparent_1px)] bg-[size:3.5rem_3.5rem] px-4 py-10 md:px-8 md:py-16">
            <div class="annonceurs-contact container relative mx-auto flex max-w-6xl flex-col items-center gap-6 md:flex-row md:items-center md:justify-between md:gap-8 lg:gap-16">
                <!-- Colonne gauche : Titre + téléphone -->
                <div class="relative flex w-full flex-col items-center text-center md:w-1/2 md:items-start md:text-left">
                    <h2 class="titre-section-accueil relative z-10 w-auto rotate-[-3deg] text-center font-title text-5xl text-violet md:text-left md:text-6xl lg:text-7xl">
                        On jase?
                    </h2>
                    <div class="relative mt-2 flex w-full items-center justify-center py-6 md:mt-2 md:w-auto md:py-0 md:pl-10 lg:pl-20">
                        <!-- Halo de points (max-w-none pour ne pas être bridé à la largeur du téléphone sur mobile) -->
                        <img src="<?php echo esc_url(get_stylesheet_directory_uri()); ?>/assets/objets/rond-points.png"
                            alt="" aria-hidden="true"
                            class="pointer-events-none absolute left-1/2 top-1/2 w-80 max-w-none -translate-x-1/2 -translate-y-1/2 rotate-[30deg] brightness-1000 mix-blend-overlay sm:w-96 lg:w-105">
                        <img src="<?php echo esc_url(get_stylesheet_directory_uri()); ?>/assets/objets/phone2.png"
                            alt="Main qui tient un téléphone"
                            class="donation-float relative z-10 w-44 rotate-[30deg] sm:w-48 md:w-52 lg:w-60">
                    </div>
                </div>

                <!-- Colonne droite : Coordonnées de l'équipe des ventes -->
                <div class="relative z-10 w-full max-w-md md:w-1/2 md:max-w-xl">
                    <!-- Boule disco (tablette & PC) -->
                    <img src="<?php echo esc_url(get_stylesheet_directory_uri()); ?>/assets/objets/disco-ball2.png"
                        alt="" aria-hidden="true"
                        class="pointer-events-none hidden md:block md:absolute md:-top-14 md:right-6 md:z-20 md:w-36 lg:right-8 lg:w-42">
                    <!-- Soleil décoratif (PC xl+) -->
                    <img src="<?php echo esc_url(get_stylesheet_directory_uri()); ?>/assets/objets/soleil.png"
                        alt="" aria-hidden="true"
                        class="pointer-events-none hidden xl:block meteo-sun-spin absolute -bottom-10 right-20 z-20 w-56">

                    <div class="annonceurs-union-card w-full rounded-3xl border-[3px] border-black bg-violet p-6 shadow-[0_8px_0_#0f0e0f] transition-transform duration-300 ease-out md:min-h-72 md:rounded-none md:border-0 md:p-12 md:pb-24 md:pr-[32%] md:shadow-none md:hover:scale-102 lg:p-14 lg:pb-24 lg:pr-[35%]">
                        <h2 class="mb-6 font-title text-3xl text-beige sm:text-4xl md:mt-20 md:mb-8 md:text-4xl lg:text-[2.6rem]">
                            Équipe des ventes :
                        </h2>
                        <ul class="flex flex-col items-start gap-4 md:gap-6">
                            <?php if ($courriel) : ?>
                                <li class="max-w-full">
                                    <a class="btn-press inline-block max-w-full whitespace-nowrap rounded-full bg-orange px-4 py-2.5 text-center text-sm font-bold text-black no-underline sm:px-5 sm:py-3 sm:text-base"
                                        href="mailto:<?php echo esc_attr($courriel); ?>">
                                        <?php echo esc_html($courriel); ?>
                                    </a>
                                </li>
                            <?php endif; ?>
                            <?php if ($telephone) : ?>
                                <li>
                                    <a class="btn-press inline-block whitespace-nowrap rounded-full bg-orange px-4 py-2.5 text-center text-sm font-bold text-black no-underline sm:px-5 sm:py-3 sm:text-base"
                                        href="tel:<?php echo esc_attr(preg_replace('/[^+\d]/', '', (string) $telephone)); ?>">
                                        <?php echo esc_html($telephone); ?>
                                    </a>
                                </li>
                            <?php endif; ?>
                        </ul>
                    </div>
                </div>
            </div>
        </section>
    <?php endwhile; ?>
</main>

<!-- Vague inférieure (beige -> pied de page) -->
<svg class="hero-wave -mt-px -mb-px block h-12 w-full rotate-180 text-beige md:h-16" viewBox="0 20 1440 80"
    preserveAspectRatio="none" aria-hidden="true">
    <path fill="currentColor"
        d="M0 40 Q 60 0 120 40 T 240 40 T 360 40 T 480 40 T 600 40 T 720 40 T 840 40 T 960 40 T 1080 40 T 1200 40 T 1320 40 T 1440 40 V100 H0 Z" />
</svg>

<?php get_footer(); ?>