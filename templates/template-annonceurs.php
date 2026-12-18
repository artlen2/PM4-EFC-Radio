<?php
/* Template Name: Annonceurs */
get_header(); ?>

<!-- vague du haut -->
<svg class="hero-wave relative z-20 -mt-px -mb-px block h-16 w-full rotate-180 bg-orange text-[#fdbe00] md:h-24" viewBox="0 0 1440 100"
    preserveAspectRatio="none" aria-hidden="true">
    <path fill="currentColor"
        d="M0 40 Q 60 0 120 40 T 240 40 T 360 40 T 480 40 T 600 40 T 720 40 T 840 40 T 960 40 T 1080 40 T 1200 40 T 1320 40 T 1440 40 V100 H0 Z" />
</svg>

<main class="annonceurs-page w-full overflow-x-clip">
    <?php
    // url d'un champ fichier/image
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
        <!-- plan de visibilite -->
        <section id="plan-visibilite" class="relative bg-orange px-4 pt-10 pb-12 md:px-8 md:pt-16 md:pb-16">
            <!-- deco (pc) -->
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
                <!-- titre -->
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

                <!-- tableau des paliers -->
                <div class="annonceurs-plan-table overflow-hidden rounded-3xl border-[3px] border-black bg-white shadow-[0_8px_0_#0f0e0f] transition-transform duration-300 ease-out md:hover:scale-102">
                    <!-- vagues -->
                    <div class="relative bg-orange pt-3">
                        <svg class="block h-6 w-full text-yellow" viewBox="0 0 1440 100" preserveAspectRatio="none" aria-hidden="true">
                            <path fill="currentColor" d="M0 40 Q 120 0 240 40 T 480 40 T 720 40 T 960 40 T 1200 40 T 1440 40 V100 H0 Z" />
                        </svg>
                        <svg class="-mt-3 block h-6 w-full text-violet" viewBox="0 0 1440 100" preserveAspectRatio="none" aria-hidden="true">
                            <path fill="currentColor" d="M0 50 Q 120 10 240 50 T 480 50 T 720 50 T 960 50 T 1200 50 T 1440 50 V100 H0 Z" />
                        </svg>
                    </div>

                    <!-- mobile : une carte par palier -->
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

                    <!-- tablette/pc : le tableau -->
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

        <!-- vague -->
        <svg class="hero-wave relative z-20 -mt-px -mb-px block h-16 w-full rotate-180 bg-beige text-orange md:h-24" viewBox="0 0 1440 100"
            preserveAspectRatio="none" aria-hidden="true">
            <path fill="currentColor"
                d="M0 40 Q 60 0 120 40 T 240 40 T 360 40 T 480 40 T 600 40 T 720 40 T 840 40 T 960 40 T 1080 40 T 1200 40 T 1320 40 T 1440 40 V100 H0 Z" />
        </svg>

        <!-- nous joindre -->
        <section class="relative overflow-hidden lg:overflow-x-clip lg:overflow-y-visible bg-beige bg-[linear-gradient(to_right,rgba(255,102,0,0.14)_1px,transparent_1px),linear-gradient(to_bottom,rgba(255,102,0,0.14)_1px,transparent_1px)] bg-[size:3.5rem_3.5rem] px-4 py-10 md:px-8 md:py-16">
            <div class="annonceurs-contact container relative lg:z-30 mx-auto flex max-w-6xl flex-col items-center gap-6 lg:flex-row lg:items-center lg:justify-between lg:gap-8 lg:gap-16">
                <!-- gauche : titre + tel -->
                <div class="relative flex w-full flex-col items-center text-center lg:w-1/2 lg:items-start lg:text-left">
                    <h2 class="titre-section-accueil relative z-10 w-auto rotate-[-3deg] text-center font-title text-5xl text-violet lg:text-left lg:text-6xl lg:text-7xl">
                        On jase?
                    </h2>
                    <div class="relative mt-2 flex w-full items-center justify-center py-6 lg:mt-2 lg:w-auto lg:py-0 lg:pl-10 lg:pl-20">
                        <!-- halo de points (max-w-none sinon trop petit sur mobile) -->
                        <img src="<?php echo esc_url(get_stylesheet_directory_uri()); ?>/assets/objets/rond-points.png"
                            alt="" aria-hidden="true"
                            class="pointer-events-none absolute left-1/2 top-1/2 w-80 max-w-none -translate-x-1/2 -translate-y-1/2 rotate-[30deg] brightness-1000 mix-blend-overlay sm:w-96 lg:w-105">
                        <img src="<?php echo esc_url(get_stylesheet_directory_uri()); ?>/assets/objets/phone2.png"
                            alt="Main qui tient un téléphone"
                            class="donation-float relative z-10 w-44 rotate-[30deg] sm:w-48 lg:w-52 lg:w-60">
                    </div>
                </div>

                <!-- droite : coordonnees -->
                <div class="relative z-10 w-full max-w-md lg:z-30 lg:w-1/2 lg:max-w-xl">
                    <!-- boule disco  -->
                    <img src="<?php echo esc_url(get_stylesheet_directory_uri()); ?>/assets/objets/disco-ball2.png"
                        alt="" aria-hidden="true"
                        class="pointer-events-none hidden lg:block lg:absolute lg:-top-32 lg:right-6 lg:z-20 lg:w-36 lg:-top-25 lg:right-8 lg:w-42">
                    <!-- soleil -->
                    <img src="<?php echo esc_url(get_stylesheet_directory_uri()); ?>/assets/objets/soleil.png"
                        alt="" aria-hidden="true"
                        class="pointer-events-none hidden xl:block meteo-sun-spin absolute -bottom-10 right-20 z-20 w-56">

                    <div class="annonceurs-union-card mx-auto box-border w-full min-w-0 rounded-3xl border-[3px] border-black bg-violet p-6 shadow-[0_8px_0_#0f0e0f] transition-transform duration-300 ease-out lg:border-0 md:border-0 md:p-20 sm:p-8 lg:min-h-[30rem] lg:p-14 lg:pb-28 lg:hover:scale-102">
                        <h2 class="mb-6 font-title text-3xl text-beige sm:text-4xl md:text-[2rem] lg:relative lg:z-30 lg:mt-10 lg:mb-8 lg:pr-36 lg:text-4xl lg:text-[2.6rem]">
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

<!-- vague du bas -->
<svg class="hero-wave -mt-px -mb-px block h-12 w-full rotate-180 text-beige md:h-16" viewBox="0 20 1440 80"
    preserveAspectRatio="none" aria-hidden="true">
    <path fill="currentColor"
        d="M0 40 Q 60 0 120 40 T 240 40 T 360 40 T 480 40 T 600 40 T 720 40 T 840 40 T 960 40 T 1080 40 T 1200 40 T 1320 40 T 1440 40 V100 H0 Z" />
</svg>

<?php get_footer(); ?>