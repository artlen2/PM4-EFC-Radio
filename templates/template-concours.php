<?php
/*
 * Template Name: Communauté (Concours, Bingo, Vitrine & Bénévolat)
 */
get_header();

// Helper sécuritaire SCF/ACF
$get_acf = static function (string $key, $post_id = false, $default = '', bool $format = true) {
    if (!function_exists('get_field')) {
        return $default;
    }
    $val = get_field($key, $post_id, $format);
    return ($val !== null && $val !== '' && $val !== false) ? $val : $default;
};

// Parse les dates SCF ("29/11/2026 11:00 pm" ou "2026-11-29 23:00:00")
$parse_scf_datetime = static function ($raw): ?DateTimeImmutable {
    if (!$raw || !is_string($raw)) {
        return null;
    }
    $tz = wp_timezone();
    $formats = ['d/m/Y g:i a', 'd/m/Y h:i a', 'd/m/Y H:i:s', 'd/m/Y H:i', 'Y-m-d H:i:s', 'Y-m-d H:i'];
    foreach ($formats as $fmt) {
        $dt = DateTimeImmutable::createFromFormat($fmt, trim($raw), $tz);
        if ($dt instanceof DateTimeImmutable) {
            return $dt;
        }
    }
    $ts = strtotime($raw);
    return $ts ? (new DateTimeImmutable('@' . $ts))->setTimezone($tz) : null;
};

// Normalise le champ Checkbox "vitrine_categorie" en liste de slugs
$extract_vitrine_slugs = static function ($raw): array {
    if (empty($raw)) {
        return [];
    }
    $items = is_array($raw) ? $raw : [$raw];
    $slugs = [];
    foreach ($items as $item) {
        $val  = is_array($item) ? ($item['value'] ?? ($item['label'] ?? '')) : (string) $item;
        $slug = sanitize_title($val);
        if ($slug === 'avis-de-deces') {
            $slug = 'avis-deces';
        }
        if ($slug !== '') {
            $slugs[] = $slug;
        }
    }
    return array_unique($slugs);
};

// Récupère l'URL d'un fichier dans le thème (gère les accents comme photo-équipe.png)
$theme_asset = static function (string $relative_path): string {
    $full_path = get_theme_file_path($relative_path);
    if (!file_exists($full_path)) {
        return '';
    }
    $parts = explode('/', $relative_path);
    $file  = array_pop($parts);
    return get_theme_file_uri(implode('/', $parts) . '/' . rawurlencode($file));
};

// Fichiers dans assets/objets/
$boombox_url   = $theme_asset('assets/objets/Personnage.png');
$cassette_url  = $theme_asset('assets/objets/Personnage2.png');
$star_mascotte = $theme_asset('assets/objets/Personnage3.png');
$micro_url     = $theme_asset('assets/objets/micro.png');
$megaphone_url = $theme_asset('assets/objets/megaphone.png');
$studio_def    = $theme_asset('assets/objets/photo-équipe.png');
$star_beige    = $theme_asset('assets/objets/Star.png');
$star_orange   = $theme_asset('assets/objets/Star2.png');
$star_yellow   = $theme_asset('assets/objets/Star5.png');
$ellipse_purp  = $theme_asset('assets/objets/Ellipse9.png');
$paper_tex_url = $theme_asset('assets/objets/overlay-texturepapier.png');

// Catégories de la Vitrine locale ("Annonces" en premier, sans "Tous")
$vitrine_categories = [
    'annonces'      => 'Annonces',
    'commerces'     => 'Commerces',
    'avis-deces'    => 'Avis de décès',
    'anniversaires' => 'Anniversaires',
    'emplois'       => 'Emplois',
];

$vitrine_tabs = $vitrine_categories;

$active_vitrine = isset($_GET['filtre_vitrine']) ? sanitize_key(wp_unslash($_GET['filtre_vitrine'])) : 'annonces';
if (!isset($vitrine_tabs[$active_vitrine])) {
    $active_vitrine = 'annonces';
}

$benevolat_status = isset($_GET['benevolat']) ? sanitize_key(wp_unslash($_GET['benevolat'])) : '';
?>

<main class="communaute-page overflow-x-clip bg-[#f8f7f3] font-sans text-black">

    <!-- ============================================================
         1. VITRINE LOCALE (Fond papier texturé — Masonry & Cartes unifiées)
         ============================================================ -->
    <?php
    $vitrine_posts = get_posts([
        'post_type'      => 'vitrine',
        'post_status'    => 'publish',
        'posts_per_page' => -1,
        'orderby'        => 'date',
        'order'          => 'DESC',
    ]);

    $vitrine_badge_styles = [
        'annonces'      => 'bg-violet text-white',
        'commerces'     => 'bg-orange text-white',
        'avis-deces'    => 'bg-black text-white',
        'anniversaires' => 'bg-yellow text-black',
        'emplois'       => 'bg-purple text-white',
    ];

    $today_ymd     = wp_date('Y-m-d');
    $vitrine_items = [];

    foreach ($vitrine_posts as $v_post) {
        // Masque automatiquement les publications expirées si "vitrine_date_fin" est rempli
        $v_end_raw = $get_acf('vitrine_date_fin', $v_post->ID);
        if ($v_end_raw && is_string($v_end_raw)) {
            $tz     = wp_timezone();
            $end_dt = DateTimeImmutable::createFromFormat('d/m/Y', trim($v_end_raw), $tz)
                ?: DateTimeImmutable::createFromFormat('Ymd', trim($v_end_raw), $tz)
                ?: DateTimeImmutable::createFromFormat('Y-m-d', trim($v_end_raw), $tz);
            if ($end_dt && $end_dt->format('Y-m-d') < $today_ymd) {
                continue;
            }
        }

        $v_slugs = array_values(array_filter(
            $extract_vitrine_slugs($get_acf('vitrine_categorie', $v_post->ID)),
            static fn($slug) => isset($vitrine_categories[$slug])
        ));

        $vitrine_items[] = [
            'post'   => $v_post,
            'slugs'  => $v_slugs,
            'badges' => array_map(static fn($slug) => [
                'slug'  => $slug,
                'label' => $vitrine_categories[$slug],
                'class' => $vitrine_badge_styles[$slug] ?? 'bg-purple text-white',
            ], $v_slugs),
        ];
    }

    $vitrine_by_tab = [];
    foreach ($vitrine_categories as $cat_slug => $cat_label) {
        $vitrine_by_tab[$cat_slug] = array_values(array_filter(
            $vitrine_items,
            static fn($item) => in_array($cat_slug, $item['slugs'], true)
        ));
    }
    ?>

    <style>
        .vitrine-masonry {
            column-count: 1;
            column-gap: 1.5rem;
        }

        @media (min-width: 640px) {
            .vitrine-masonry {
                column-count: 2;
            }
        }

        @media (min-width: 1024px) {
            .vitrine-masonry {
                column-count: 3;
            }
        }

        .vitrine-masonry>li {
            break-inside: avoid;
            margin-bottom: 1.5rem;
        }
    </style>

    <section id="vitrine-locale"
        class="relative -mt-px bg-[#f8f7f3] bg-[linear-gradient(to_right,rgba(15,14,15,0.04)_1px,transparent_1px),linear-gradient(to_bottom,rgba(15,14,15,0.04)_1px,transparent_1px)] bg-[size:2.75rem_2.75rem] pt-16 pb-12 md:pt-24 md:pb-20"
        <?php echo $paper_tex_url ? 'style="background-image: url(' . esc_url($paper_tex_url) . '); background-size: cover;"' : ''; ?>>

        <!-- Vague supérieure jaune du Hero -->
        <svg class="hero-wave pointer-events-none z-20 block h-16 w-full rotate-180 text-yellow md:h-24"
            style="position: absolute; top: -1px; left: 0; background: transparent;"
            viewBox="0 0 1440 100" preserveAspectRatio="none" aria-hidden="true">
            <path fill="currentColor"
                d="M0 40 Q 60 0 120 40 T 240 40 T 360 40 T 480 40 T 600 40 T 720 40 T 840 40 T 960 40 T 1080 40 T 1200 40 T 1320 40 T 1440 40 V100 H0 Z" />
        </svg>

        <div class="relative z-10 container mx-auto px-10 py-12 md:py-16">
            <div class="mb-8 flex flex-col gap-3 md:flex-row md:items-end md:justify-between">
                <div>
                    <h2 class="communaute-reveal titre-section-accueil mb-3 block max-w-full wrap-break-word font-title text-4xl font-black uppercase leading-tight text-purple sm:text-5xl lg:text-6xl">
                        Vitrine locale
                    </h2>
                    <p class="max-w-2xl text-base leading-snug text-black/80 sm:text-lg md:text-2xl">
                        <?php echo esc_html($get_acf('vitrine_intro', false, 'Commerces d’ici, avis de décès, anniversaires, emplois et petites annonces de La Matanie.')); ?>
                    </p>
                </div>
            </div>

            <!-- Onglets -->
            <div role="tablist" aria-label="Catégories de la vitrine locale" class="mb-10 flex flex-wrap gap-3">
                <?php foreach ($vitrine_tabs as $slug => $label) :
                    $is_active = ($active_vitrine === $slug);
                    $count     = count($vitrine_by_tab[$slug]);
                ?>
                    <button type="button"
                        role="tab"
                        id="tab-<?php echo esc_attr($slug); ?>"
                        aria-controls="panel-<?php echo esc_attr($slug); ?>"
                        aria-selected="<?php echo $is_active ? 'true' : 'false'; ?>"
                        data-vitrine-tab="<?php echo esc_attr($slug); ?>"
                        class="btn-press inline-flex cursor-pointer items-center gap-2 rounded-full px-5 py-2.5 text-sm font-bold transition-colors <?php echo $is_active ? 'bg-yellow text-black' : 'bg-white text-black hover:bg-yellow'; ?> <?php echo ($count === 0 && !$is_active) ? 'opacity-65' : ''; ?>">
                        <span><?php echo esc_html($label); ?></span>
                        <span class="rounded-full bg-black/10 px-2 py-0.5 text-[11px] font-extrabold leading-none">
                            <?php echo (int) $count; ?>
                        </span>
                    </button>
                <?php endforeach; ?>
            </div>

            <!-- Panneaux -->
            <?php foreach ($vitrine_tabs as $slug => $label) :
                $is_active = ($active_vitrine === $slug);
                $items     = $vitrine_by_tab[$slug];
            ?>
                <div role="tabpanel"
                    id="panel-<?php echo esc_attr($slug); ?>"
                    aria-labelledby="tab-<?php echo esc_attr($slug); ?>"
                    data-vitrine-panel="<?php echo esc_attr($slug); ?>"
                    <?php echo $is_active ? '' : 'hidden'; ?>>

                    <?php if (!empty($items)) : ?>
                        <ul class="vitrine-masonry list-none p-0">
                            <?php foreach ($items as $item) :
                                $v_post   = $item['post'];
                                $v_badges = $item['badges'];
                                $v_url    = get_permalink($v_post->ID);

                                $v_event_date = $get_acf('vitrine_date_evenement', $v_post->ID);
                                $v_date       = $v_event_date ?: get_the_date('j M Y', $v_post->ID);

                                // Pas d'image sur les cartes "Avis de décès" et "Anniversaires" (visible uniquement au clic dans single-vitrine.php)
                                $hide_card_image = !empty(array_intersect($item['slugs'], ['avis-deces', 'anniversaires']));
                                $v_img_url       = '';
                                $v_img_alt       = get_the_title($v_post->ID);

                                if (!$hide_card_image) {
                                    $v_img     = $get_acf('vitrine_image', $v_post->ID);
                                    $v_img_url = is_array($v_img) ? ($v_img['url'] ?? '') : $v_img;
                                    if (!$v_img_url && has_post_thumbnail($v_post->ID)) {
                                        $v_img_url = get_the_post_thumbnail_url($v_post->ID, 'medium_large');
                                    }
                                    if (is_array($v_img) && !empty($v_img['alt'])) {
                                        $v_img_alt = $v_img['alt'];
                                    }
                                }
                                $v_desc_raw = $get_acf('vitrine_description', $v_post->ID);
                                if (!$v_desc_raw) {
                                    $v_desc_raw = $v_post->post_excerpt ?: strip_shortcodes($v_post->post_content);
                                }
                                $v_desc = $v_desc_raw ? wp_trim_words(wp_strip_all_tags($v_desc_raw), 24, '…') : '';

                                $v_sous_titre = $get_acf('vitrine_sous_titre', $v_post->ID);
                                $v_contact    = $get_acf('vitrine_contact', $v_post->ID);
                            ?>
                                <li class="communaute-reveal min-w-0">
                                    <article class="group overflow-hidden rounded-3xl border-2 border-black bg-white shadow-[0_5px_0_#0f0e0f] transition-transform duration-200 hover:-translate-y-1">
                                        <?php if ($v_img_url) : ?>
                                            <a href="<?php echo esc_url($v_url); ?>" class="relative block aspect-[16/10] overflow-hidden border-b-2 border-black bg-beige">
                                                <img src="<?php echo esc_url($v_img_url); ?>"
                                                    alt="<?php echo esc_attr($v_img_alt); ?>"
                                                    class="h-full w-full object-cover object-top transition-transform duration-300 group-hover:scale-105"
                                                    loading="lazy">

                                                <?php if ($v_badges) : ?>
                                                    <div class="absolute top-3 left-3 flex flex-wrap gap-1.5">
                                                        <?php foreach ($v_badges as $badge) : ?>
                                                            <span class="inline-block rounded-full border border-black/20 px-3 py-1 text-[11px] font-bold uppercase tracking-wider shadow-sm <?php echo esc_attr($badge['class']); ?>">
                                                                <?php echo esc_html($badge['label']); ?>
                                                            </span>
                                                        <?php endforeach; ?>
                                                    </div>
                                                <?php endif; ?>
                                            </a>
                                        <?php endif; ?>

                                        <div class="p-5 sm:p-6">
                                            <div class="mb-3 flex flex-wrap items-center justify-between gap-2">
                                                <?php if (!$v_img_url && $v_badges) : ?>
                                                    <div class="flex flex-wrap gap-1.5">
                                                        <?php foreach ($v_badges as $badge) : ?>
                                                            <span class="inline-block rounded-full px-3 py-1 text-[11px] font-bold uppercase tracking-wider <?php echo esc_attr($badge['class']); ?>">
                                                                <?php echo esc_html($badge['label']); ?>
                                                            </span>
                                                        <?php endforeach; ?>
                                                    </div>
                                                <?php else : ?>
                                                    <span></span>
                                                <?php endif; ?>

                                                <span class="text-xs font-semibold text-black/55">
                                                    <?php echo esc_html($v_date); ?>
                                                </span>
                                            </div>

                                            <h3 class="mb-1.5 font-title text-xl font-black uppercase leading-snug text-black">
                                                <a href="<?php echo esc_url($v_url); ?>" class="transition-colors hover:text-orange">
                                                    <?php echo esc_html(get_the_title($v_post->ID)); ?>
                                                </a>
                                            </h3>

                                            <?php if ($v_sous_titre) : ?>
                                                <p class="mb-2.5 text-sm font-bold text-purple">
                                                    <?php echo esc_html($v_sous_titre); ?>
                                                </p>
                                            <?php endif; ?>

                                            <?php if ($v_desc) : ?>
                                                <p class="mb-4 text-sm leading-relaxed text-black/80">
                                                    <?php echo esc_html($v_desc); ?>
                                                </p>
                                            <?php endif; ?>

                                            <div class="mt-4 flex flex-wrap items-center justify-between gap-3 border-t border-black/10 pt-3.5">
                                                <?php if ($v_contact) : ?>
                                                    <p class="text-xs font-semibold text-black/70">
                                                        <?php echo esc_html($v_contact); ?>
                                                    </p>
                                                <?php else : ?>
                                                    <span></span>
                                                <?php endif; ?>

                                                <a href="<?php echo esc_url($v_url); ?>"
                                                    class="btn-press inline-flex items-center justify-center rounded-full bg-yellow px-4 py-2 text-xs font-bold leading-none text-black hover:bg-orange hover:text-white">
                                                    Voir plus →
                                                </a>
                                            </div>
                                        </div>
                                    </article>
                                </li>
                            <?php endforeach; ?>
                        </ul>
                    <?php else : ?>
                        <div class="max-w-xl rounded-3xl border-2 border-black bg-white p-8 shadow-[0_5px_0_#0f0e0f]">
                            <p class="text-base font-semibold text-black">
                                Aucune publication dans « <?php echo esc_html($label); ?> » pour le moment.
                            </p>
                        </div>
                    <?php endif; ?>

                </div>
            <?php endforeach; ?>
        </div>
    </section>

    <!-- Vague Vitrine (papier texturé) -> Radio Bingo (Violet) -->
    <svg class="pointer-events-none relative z-20 -mt-12 -mb-px block h-12 w-full bg-transparent text-violet md:-mt-20 md:h-20"
        viewBox="0 0 1440 100" preserveAspectRatio="none" aria-hidden="true">
        <path fill="currentColor"
            d="M0 42 Q 60 0 120 42 T 240 42 T 360 42 T 480 42 T 600 42 T 720 42 T 840 42 T 960 42 T 1080 42 T 1200 42 T 1320 42 T 1440 42 V100 H0 Z" />
    </svg>

    <!-- ============================================================
         2. RADIO BINGO (Violet quadrillé + Horaires + Étoile + Bulle)
         ============================================================ -->
    <?php
    $pub_img      = $get_acf('bingo_pub_image');
    $pub_img_url  = is_array($pub_img) ? ($pub_img['url'] ?? '') : $pub_img;
    $pub_url      = $get_acf('bingo_pub_lien');

    $bingo_jour   = $get_acf('bingo_jour', false, 'Mardi');
    $bingo_date   = $get_acf('bingo_date', false, 'Chaque semaine');
    $bingo_heure  = $get_acf('bingo_heure', false, '18H30');
    $bingo_regles = $get_acf('bingo_reglements');
    $bingo_pdf    = $get_acf('bingo_reglements_pdf');
    $pdf_url      = is_array($bingo_pdf) ? ($bingo_pdf['url'] ?? '') : $bingo_pdf;
    ?>

    <section id="radio-bingo"
        class="relative overflow-hidden bg-violet bg-[linear-gradient(to_right,rgba(255,255,255,0.08)_1px,transparent_1px),linear-gradient(to_bottom,rgba(255,255,255,0.08)_1px,transparent_1px)] bg-[size:3.5rem_3.5rem] text-white">

        <!-- petites formes qu'on peut attraper (comme dans la météo) -->
        <div class="pointer-events-none absolute inset-0 z-20 hidden overflow-visible md:block" aria-hidden="true">
            <img src="<?php echo esc_url(get_theme_file_uri('assets/objets/Star2.png')); ?>" alt="" class="soutenir-attraper donation-float pointer-events-auto absolute top-[6%] right-[3%] w-14 lg:w-16">
            <div class="vecteur-route--orange-pale soutenir-attraper donation-float pointer-events-auto absolute donation-float-delayed top-[24%] right-[1%] w-9"></div>
            <img src="<?php echo esc_url(get_theme_file_uri('assets/objets/Star5.png')); ?>" alt="" class="soutenir-attraper donation-float pointer-events-auto absolute top-[44%] right-[4%] w-10">
            <img src="<?php echo esc_url(get_theme_file_uri('assets/objets/Star3.png')); ?>" alt="" class="soutenir-attraper donation-float pointer-events-auto absolute donation-float-delayed bottom-[22%] right-[1.5%] w-12">
            <div class="vecteur-route--orange-pale soutenir-attraper donation-float pointer-events-auto absolute bottom-[6%] right-[6%] w-8"></div>
            <img src="<?php echo esc_url(get_theme_file_uri('assets/objets/Star4.png')); ?>" alt="" class="soutenir-attraper donation-float pointer-events-auto absolute donation-float-delayed top-[30%] left-[1%] w-9">
            <img src="<?php echo esc_url(get_theme_file_uri('assets/objets/Star.png')); ?>" alt="" class="soutenir-attraper donation-float pointer-events-auto absolute top-[62%] left-[2.5%] w-11">
            <div class="vecteur-route--orange-pale soutenir-attraper donation-float pointer-events-auto absolute donation-float-delayed bottom-[8%] left-[1%] w-10"></div>
            <img src="<?php echo esc_url(get_theme_file_uri('assets/objets/Star2.png')); ?>" alt="" class="soutenir-attraper donation-float pointer-events-auto absolute bottom-[3%] left-[40%] w-8">
        </div>

        <div class="relative z-10 container mx-auto px-10 py-12 md:py-16">
            <div class="flex flex-col gap-10 lg:flex-row lg:items-start">

                <?php if ($pub_img_url) : ?>
                    <aside class="hidden w-36 shrink-0 lg:block" aria-label="Commanditaire">
                        <a href="<?php echo esc_url($pub_url ?: '#'); ?>" target="_blank" rel="noopener noreferrer"
                            class="block overflow-hidden rounded-xl bg-white shadow-md">
                            <img src="<?php echo esc_url($pub_img_url); ?>" alt="Commanditaire Radio Bingo" class="h-auto w-full object-cover" loading="lazy">
                        </a>
                    </aside>
                <?php endif; ?>

                <div class="relative min-w-0 flex-1">
                    <?php if ($star_orange) : ?>
                        <img src="<?php echo esc_url($star_orange); ?>" alt=""
                            class="meteo-icon-float donation-float-delayed pointer-events-none absolute -top-2 -left-48 z-0 hidden w-24 lg:block"
                            aria-hidden="true">
                    <?php endif; ?>
                    <h2 class="communaute-reveal titre-section-accueil mb-3 block max-w-full wrap-break-word font-title text-4xl font-black uppercase leading-tight text-white sm:text-5xl lg:text-6xl">
                        Radio Bingo
                    </h2>
                    <p class="mb-8 max-w-xl text-base leading-snug text-white/90 sm:text-lg md:text-2xl lg:mb-10">
                        <?php echo esc_html($get_acf('bingo_intro', false, 'Une partie hebdomadaire en direct sur nos ondes. Vérifiez l’horaire et les règlements avant le tirage !')); ?>
                    </p>

                    <div class="grid grid-cols-1 items-stretch gap-12 lg:grid-cols-12">

                        <!-- Carte Calendrier HORAIRES + micro.png + Star.png -->
                        <div class="relative flex lg:col-span-5">
                            <div class="flex w-full flex-col overflow-hidden rounded-3xl border-[3px] border-black bg-yellow shadow-[0_6px_0_#0f0e0f]">
                                <div class="border-b-[3px] border-black bg-white py-3 text-center">
                                    <h3 class="font-title text-xl font-black uppercase tracking-wide text-black">
                                        Horaires
                                    </h3>
                                </div>
                                <div class="communaute-reveal relative flex flex-1 flex-col items-center justify-center px-6 py-10 text-center">
                                    <?php if ($star_beige) : ?>
                                        <img src="<?php echo esc_url($star_beige); ?>" alt=""
                                            class="meteo-icon-float pointer-events-none absolute top-3 right-3 w-11 sm:w-12"
                                            aria-hidden="true">
                                    <?php endif; ?>

                                    <p class="font-title text-4xl font-black uppercase leading-none text-white sm:text-5xl">
                                        <?php echo esc_html($bingo_jour); ?>
                                    </p>
                                    <p class="mt-2 font-title text-lg font-extrabold uppercase tracking-wide text-white sm:text-xl">
                                        <?php echo esc_html($bingo_date); ?>
                                    </p>

                                    <div class="mt-6 rounded-xl bg-purple px-8 py-3 font-title text-lg font-black uppercase text-white shadow-sm">
                                        <?php echo esc_html($bingo_heure); ?>
                                    </div>
                                </div>
                            </div>

                            <?php if ($micro_url) : ?>
                                <img src="<?php echo esc_url($micro_url); ?>" alt=""
                                    class="pointer-events-none absolute -bottom-7 -left-7 z-20 w-28 sm:-left-10 sm:w-32"
                                    aria-hidden="true">
                            <?php endif; ?>
                        </div>

                        <!-- Bulle blanche RÈGLEMENTS + Personnage3.png posée sur le bord supérieur -->
                        <div class="communaute-reveal relative mt-32 flex lg:col-span-7 lg:mt-0">
                            <?php if ($ellipse_purp) : ?>
                                <img src="<?php echo esc_url($ellipse_purp); ?>" alt=""
                                    class="meteo-cloud-float pointer-events-none absolute -top-36 right-4 z-0 w-48 sm:-top-42 sm:right-6 sm:w-54"
                                    aria-hidden="true">
                            <?php endif; ?>

                            <?php if ($star_mascotte) : ?>
                                <img src="<?php echo esc_url($star_mascotte); ?>" alt=""
                                    class="meteo-icon-float pointer-events-none absolute -top-42 right-10 z-0 w-66 sm:-top-48 sm:right-14 sm:w-78"
                                    aria-hidden="true">
                            <?php endif; ?>

                            <?php if ($star_orange) : ?>
                                <img src="<?php echo esc_url($star_orange); ?>" alt=""
                                    class="meteo-icon-float donation-float-delayed pointer-events-none absolute -top-18 -right-12 z-0 hidden w-36 sm:block"
                                    aria-hidden="true">
                            <?php endif; ?>

                            <div class="relative z-10 flex w-full flex-col rounded-3xl bg-white p-6 text-black shadow-lg sm:p-8">
                                <span class="mb-3 inline-block self-start rounded-full bg-orange px-3.5 py-1 text-xs font-bold uppercase tracking-wider text-white">
                                    En cours
                                </span>
                                <h3 class="mb-3 font-title text-2xl font-black uppercase text-black sm:text-3xl">
                                    Règlements
                                </h3>

                                <?php if ($bingo_regles) : ?>
                                    <div class="space-y-2.5 text-sm leading-relaxed text-black/85 sm:text-base [&_li]:text-black/85 [&_ul]:list-disc [&_ul]:space-y-2 [&_ul]:pl-5">
                                        <?php echo wp_kses_post($bingo_regles); ?>
                                    </div>
                                <?php else : ?>
                                    <ul class="list-disc space-y-2 pl-5 text-sm leading-relaxed text-black/85 sm:text-base">
                                        <li>Jeu réservé aux personnes de 18 ans et plus.</li>
                                        <li>Conservez votre numéro de carte et votre preuve d’achat.</li>
                                        <li>Lorsqu’une carte est gagnante, téléphonez immédiatement en studio au numéro annoncé en ondes.</li>
                                    </ul>
                                <?php endif; ?>

                                <?php if ($pdf_url) : ?>
                                    <div class="mt-auto flex justify-end pt-6">
                                        <a href="<?php echo esc_url($pdf_url); ?>" target="_blank" rel="noopener noreferrer"
                                            class="btn-press inline-flex items-center rounded-full bg-yellow px-5 py-2.5 text-sm font-bold leading-none text-black hover:bg-orange hover:text-white">
                                            Télécharger le règlement (PDF) ↗
                                        </a>
                                    </div>
                                <?php endif; ?>

                                <!-- Pointe de bulle blanche -->
                                <svg class="pointer-events-none absolute right-10 -bottom-5 h-5 w-8 drop-shadow-sm" viewBox="0 0 32 20" fill="none" aria-hidden="true">
                                    <path d="M2 0H30L18 18L2 0Z" fill="#ffffff" />
                                </svg>
                            </div>
                        </div>

                    </div>
                </div>

            </div>
        </div>
    </section>

    <!-- Vague Violet -> Orange -->
    <svg class="-mt-px -mb-px block h-12 w-full bg-orange text-violet md:h-20"
        viewBox="0 0 1440 100" preserveAspectRatio="none" aria-hidden="true">
        <path fill="currentColor"
            d="M0 0 H1440 V58 Q1380 100 1320 58 T1200 58 T1080 58 T960 58 T840 58 T720 58 T600 58 T480 58 T360 58 T240 58 T120 58 T0 58 Z" />
    </svg>

    <!-- ============================================================
         3. VENTE DE CARTES EN LIGNE (Orange + photo-équipe + megaphone23 + Personnage2)
         ============================================================ -->
    <?php
    $studio_img      = $get_acf('bingo_studio_image');
    $studio_img_url  = (is_array($studio_img) ? ($studio_img['url'] ?? '') : $studio_img) ?: $studio_def;
    $achat_shortcode = $get_acf('bingo_shortcode_achat');
    $achat_url       = $get_acf('bingo_lien_achat');
    $woo_product_id  = (int) $get_acf('bingo_produit_id', false, 0);

    if (!$achat_url && $woo_product_id && function_exists('wc_get_cart_url')) {
        $achat_url = add_query_arg('add-to-cart', $woo_product_id, wc_get_cart_url());
    }
    ?>

    <section id="achat-cartes" class="relative overflow-hidden bg-orange text-white">
        <?php if ($megaphone_url) : ?>
            <img src="<?php echo esc_url($megaphone_url); ?>" alt=""
                class="meteo-cloud-float pointer-events-none absolute -top-28 -left-16 z-20 w-64 sm:w-72 md:-top-32 md:-left-12 md:w-80 lg:-top-40 lg:w-[28rem]"
                aria-hidden="true">
        <?php endif; ?>
        <div class="relative container mx-auto px-10 py-14 md:py-20">
            <!-- Cercle décoratif derrière le titre -->
            <div class="pointer-events-none absolute top-6 left-[55%] hidden h-44 w-44 rounded-full bg-white/15 lg:block" aria-hidden="true"></div>

            <div class="relative z-10 grid grid-cols-1 items-center gap-10 lg:grid-cols-12">

                <!-- Photo studio (photo-équipe.png) + Star5.png + megaphone.png -->
                <div class="relative flex justify-center lg:col-span-4">
                    <div class="relative w-full max-w-xs">
                        <?php if ($star_yellow) : ?>
                            <img src="<?php echo esc_url($star_yellow); ?>" alt=""
                                class="meteo-icon-float donation-float-delayed pointer-events-none absolute -bottom-10 -left-10 z-0 w-40"
                                aria-hidden="true">
                        <?php endif; ?>

                        <?php if ($studio_img_url) : ?>
                            <figure class="communaute-reveal relative z-10 m-0 aspect-square overflow-hidden rounded-3xl shadow-md">
                                <img src="<?php echo esc_url($studio_img_url); ?>"
                                    alt="Équipe en studio à la Radio Communautaire de La Matanie"
                                    class="h-full w-full object-cover"
                                    loading="lazy">
                            </figure>
                        <?php endif; ?>
                    </div>
                </div>

                <!-- Titre + Texte + Bouton Acheter -->
                <div class="lg:col-span-5">
                    <h2 class="communaute-reveal titre-section-accueil mb-4 block max-w-full wrap-break-word font-title text-4xl font-black uppercase leading-tight text-white sm:text-5xl">
                        Vente de cartes en ligne
                    </h2>
                    <p class="communaute-reveal mb-8 max-w-xl text-base leading-snug text-white/95 sm:text-lg md:text-2xl">
                        <?php echo esc_html($get_acf('bingo_achat_intro', false, 'Nous soutenir, c’est contribuer à la culture québécoise ! Procurez-vous vos cartes de Radio Bingo en ligne pour le prochain tirage.')); ?>
                    </p>

                    <?php if ($achat_shortcode) : ?>
                        <div class="rounded-3xl border-2 border-black bg-white p-6 text-black">
                            <?php echo do_shortcode($achat_shortcode); ?>
                        </div>
                    <?php else : ?>
                        <a href="<?php echo esc_url($achat_url ?: '#'); ?>"
                            class="btn-press inline-flex items-center justify-center rounded-full bg-violet px-10 py-3.5 text-base font-bold leading-none text-white hover:bg-yellow hover:text-black">
                            Acheter
                        </a>
                    <?php endif; ?>
                </div>

                <!-- Mascotte Cassette (Personnage2.png) -->
                <div class="flex scale-145 justify-center lg:col-span-3 lg:justify-end tr">
                    <?php if ($cassette_url) : ?>
                        <img src="<?php echo esc_url($cassette_url); ?>"
                            alt="Mascotte cassette audio"
                            class="deco-saut w-48 max-w-full sm:w-60"
                            loading="lazy">
                    <?php endif; ?>
                </div>

            </div>
        </div>
    </section>

    <!-- ============================================================
         4. CONCOURS EN COURS (Beige + Boombox + 0 à 3 cartes adaptatives)
         ============================================================ -->
    <?php
    $concours_bg     = $get_acf('concours_bg_image');
    $concours_bg_url = is_array($concours_bg) ? ($concours_bg['url'] ?? '') : $concours_bg;
    $now_ts          = current_time('timestamp');

    $concours_raw = get_posts([
        'post_type'      => 'concours',
        'post_status'    => 'publish',
        'posts_per_page' => -1,
    ]);

    $concours_actifs = [];
    foreach ($concours_raw as $c_post) {
        $start_dt = $parse_scf_datetime($get_acf('concours_date_time_start', $c_post->ID));
        $end_dt   = $parse_scf_datetime($get_acf('concours_date_time_end', $c_post->ID));

        $start_ts = $start_dt ? $start_dt->getTimestamp() : null;
        $end_ts   = $end_dt ? $end_dt->getTimestamp() : null;

        // 0 = en cours, 1 = à venir (les concours terminés sont cachés)
        if ($start_ts && $now_ts < $start_ts) {
            $status = 1;
        } elseif ($end_ts && $now_ts > $end_ts) {
            continue; // concours terminé : caché
        } else {
            $status = 0;
        }

        $concours_actifs[] = [
            'post'     => $c_post,
            'start_dt' => $start_dt,
            'end_dt'   => $end_dt,
            'status'   => $status,
            'start_ts' => $start_ts ?? 0,
            'end_ts'   => $end_ts ?? PHP_INT_MAX,
        ];
    }

    // En cours (fin la plus proche) → à venir (début le plus proche)
    usort($concours_actifs, static function ($a, $b) {
        if ($a['status'] !== $b['status']) {
            return $a['status'] <=> $b['status'];
        }
        if ($a['status'] === 1) {
            return $a['start_ts'] <=> $b['start_ts'];
        }
        if ($a['status'] === 2) {
            return $b['end_ts'] <=> $a['end_ts'];
        }
        return $a['end_ts'] <=> $b['end_ts'];
    });

    $concours_count = count($concours_actifs);
    ?>

    <section id="concours" class="relative z-30 -mt-px overflow-x-clip bg-beige pt-16 pb-12 md:pt-24 md:pb-16">

        <!-- Vague supérieure Orange -> Beige posée PAR-DESSUS le haut de la section -->
        <svg class="pointer-events-none z-20 block h-12 w-full rotate-180 text-orange md:h-20"
            style="position: absolute; top: -1px; left: 0; background: transparent;"
            viewBox="0 0 1440 100" preserveAspectRatio="none" aria-hidden="true">
            <path fill="currentColor"
                d="M0 42 Q 60 0 120 42 T 240 42 T 360 42 T 480 42 T 600 42 T 720 42 T 840 42 T 960 42 T 1080 42 T 1200 42 T 1320 42 T 1440 42 V100 H0 Z" />
        </svg>

        <?php if ($concours_bg_url) : ?>
            <div class="pointer-events-none absolute top-20 -bottom-20 right-0 hidden w-1/2 lg:block opacity-35" aria-hidden="true">
                <img src="<?php echo esc_url($concours_bg_url); ?>" alt=""
                    class="h-full w-full object-cover opacity-90"
                    style="-webkit-mask-image: linear-gradient(to right, transparent 0%, #000 40%, #000 60%, transparent 100%), linear-gradient(to bottom, transparent 0%, #000 30%, #000 50%, transparent 85%); -webkit-mask-composite: source-in; mask-image: linear-gradient(to right, transparent 0%, #000 40%, #000 60%, transparent 100%), linear-gradient(to bottom, transparent 0%, #000 30%, #000 50%, transparent 85%); mask-composite: intersect;">
            </div>
        <?php endif; ?>

        <!-- Lignes pointillées blanches décoratives -->
        <svg class="pointer-events-none absolute inset-0 h-full w-full text-white/75" viewBox="0 0 1440 720" fill="none" preserveAspectRatio="none" aria-hidden="true">
            <path d="M-40 520 C 260 400, 420 120, 820 170 C 1180 215, 1340 60, 1480 120"
                stroke="currentColor" stroke-width="3" stroke-dasharray="10 12" stroke-linecap="round" />
            <path d="M220 700 C 560 560, 920 680, 1480 440"
                stroke="currentColor" stroke-width="3" stroke-dasharray="10 12" stroke-linecap="round" />
        </svg>

        <div class="relative z-10 container mx-auto px-10 pt-12 pb-6 md:pt-16 md:pb-8">
            <div class="grid grid-cols-1 items-center gap-10 lg:grid-cols-12">

                <!-- Mascotte Boombox retournée vers la droite -->
                <div class="flex justify-center translate-y-25 lg:translate-x-24 lg:translate-y-48 lg:col-span-4 lg:justify-start mt-20 z-20">
                    <?php if ($boombox_url) : ?>
                        <button type="button" class="programme-hero__mascot mascotte-concours-accueil"
                            style="width: clamp(15rem, 26vw, 21rem); flex-basis: clamp(15rem, 26vw, 21rem);"
                            aria-label="Faire sauter la mascotte">
                            <img src="<?php echo esc_url($boombox_url); ?>"
                                alt=""
                                class="programme-hero__mascot-image drop-shadow-md"
                                aria-hidden="true"
                                loading="lazy">
                            <span class="programme-hero__note programme-hero__note--one" aria-hidden="true">♪</span>
                            <span class="programme-hero__note programme-hero__note--two" aria-hidden="true">♫</span>
                            <span class="programme-hero__note programme-hero__note--three" aria-hidden="true">♪</span>
                        </button>
                    <?php endif; ?>
                </div>

                <!-- Titre + Éclats violets + Intro + Cartes -->
                <div class="lg:col-span-8">
                    <div class="-translate-x-1/2 transform">
                        <!-- mêmes traits que le titre « Vie Locale » de l'accueil -->
                        <div class="mb-2 inline-flex max-w-full items-center gap-3">
                            <!-- lignes gauche -->
                            <svg class="pointer-events-none w-10 shrink-0 -translate-y-3 text-violet sm:w-14 sm:-translate-y-4 rotate-3" viewBox="-5 -5 60 96" fill="none" aria-hidden="true">
                                <path d="M25 3L44 19M4 40L30 47M1 78L25 74" stroke="currentColor" stroke-width="7" stroke-linecap="round" />
                            </svg>
                            <h2 class="communaute-reveal titre-section-accueil min-w-0 wrap-break-word font-title text-4xl font-black uppercase leading-tight text-orange sm:text-5xl xl:text-6xl">
                                Concours en cours
                            </h2>
                            <!-- lignes droite -->
                            <svg class="pointer-events-none w-10 shrink-0 -translate-y-3 -scale-x-100 text-violet sm:w-14 sm:-translate-y-4" viewBox="-5 -5 60 96" fill="none" aria-hidden="true">
                                <path d="M25 3L44 19M4 40L30 47M1 78L25 74" stroke="currentColor" stroke-width="7" stroke-linecap="round" />
                            </svg>
                        </div>
                    
                    <p class="communaute-reveal mb-10 max-w-xl  text-base leading-snug text-black/85 sm:text-lg md:text-2xl">
                        <?php echo esc_html($get_acf('concours_intro', false, 'Tentez votre chance au Radio Bingo en direct sur nos ondes et participez aux concours offerts par nos partenaires ! De beaux prix vous attendent, et chaque participation aide à faire vivre votre radio communautaire.')); ?>
                    </p>
                </div>
                    <?php if ($concours_count > 0) : ?>
                        <div class="flex flex-col gap-6 -mb-40">
                            <?php foreach ($concours_actifs as $idx => $item) :
                                $c_post    = $item['post'];
                                $end_dt    = $item['end_dt'];
                                $start_dt  = $item['start_dt'];
                                $status    = $item['status'];
                                $excerpt   = wp_trim_words(wp_strip_all_tags(strip_shortcodes($c_post->post_content)), 22, '…');
                                $ends_soon = $status === 0 && $end_dt && ($end_dt->getTimestamp() - $now_ts) <= 7 * DAY_IN_SECONDS;

                                $offset = '';
                                if ($concours_count >= 2) {
                                    $offset = ($idx % 2 === 0) ? 'md:ml-12 md:mr-0' : 'md:ml-0 md:mr-12';
                                }
                            ?>
                                <article class="communaute-reveal relative rounded-3xl scale-85 bg-white p-4  sm:p-5 -translate-y-40 translate-x-20 <?php echo esc_attr($offset); ?>">
                                    <div class="flex flex-col sm:flex-row sm:items-center">
                                        <?php if (has_post_thumbnail($c_post->ID)) : ?>
                                            <div class="min-h-40 w-full shrink-0 overflow-hidden rounded-xl sm:h-28 sm:w-44">
                                                <?php echo get_the_post_thumbnail($c_post->ID, 'medium', [
                                                    'class'   => 'h-full w-full object-cover',
                                                    'loading' => 'lazy',
                                                ]); ?>
                                            </div>
                                        <?php endif; ?>

                                        <div class="min-w-0 flex-1 pb-2 sm:pb-0 ml-6" >
                                            <div class="mb-1.5 flex flex-wrap items-center gap-2">
                                                <?php if ($status === 1) : ?>
                                                    <span class="inline-block rounded-full bg-violet px-3 py-0.5 text-[11px] font-bold uppercase tracking-wider text-white">
                                                        À venir
                                                    </span>
                                                <?php elseif ($status === 2) : ?>
                                                    <span class="inline-block rounded-full bg-black/15 px-3 py-0.5 text-[11px] font-bold uppercase tracking-wider text-black">
                                                        Terminé
                                                    </span>
                                                <?php else : ?>
                                                    <span class="inline-block rounded-full bg-orange px-3 py-0.5 text-[11px] font-bold uppercase tracking-wider text-white">
                                                        En cours
                                                    </span>
                                                <?php endif; ?>
                                                <?php if ($status === 1 && $start_dt) : ?>
                                                    <span class="text-xs font-semibold text-black/60">
                                                        Début : <?php echo esc_html(wp_date('j M Y · H \h i', $start_dt->getTimestamp())); ?>
                                                    </span>
                                                <?php elseif ($end_dt) : ?>
                                                    <span class="text-xs font-semibold <?php echo $ends_soon ? 'text-purple' : 'text-black/60'; ?>">
                                                        Fin : <?php echo esc_html(wp_date('j M Y · H \h i', $end_dt->getTimestamp())); ?>
                                                    </span>
                                                <?php endif; ?>
                                            </div>

                                            <h3 class="mb-1 font-title text-lg font-black uppercase leading-snug text-black sm:text-xl">
                                                <?php echo esc_html(get_the_title($c_post->ID)); ?>
                                            </h3>

                                            <?php if ($excerpt) : ?>
                                                <p class="text-xs leading-relaxed text-black/80 sm:text-sm">
                                                    <?php echo esc_html($excerpt); ?>
                                                </p>
                                            <?php endif; ?>
                                        </div>
                                    </div>

                                    <div class="mt-3 flex justify-end sm:-mb-8 sm:mr-2 sm:mt-1">
                                        <a href="<?php echo esc_url(get_permalink($c_post->ID)); ?>"
                                            class="btn-press inline-flex items-center justify-center rounded-full bg-yellow px-7 py-2.5 text-sm font-bold leading-none text-black hover:bg-orange hover:text-white scale-135 translate-x-20">
                                            Voir plus
                                        </a>
                                    </div>
                                </article>
                            <?php endforeach; ?>
                        </div>
                    <?php else : ?>
                        <div class="communaute-reveal max-w-xl rounded-3xl bg-white p-6 sm:p-8 translate-x-95">
                            <span class="mb-3 inline-block rounded-full bg-violet px-3 py-1 text-[11px] font-bold uppercase tracking-wider text-white">
                                Bientôt
                            </span>
                            <h3 class="mb-2 font-title text-xl font-black uppercase text-black">
                                Aucun concours en cours pour le moment
                            </h3>
                            <p class="text-sm leading-relaxed text-black/80 sm:text-base">
                                Restez à l’écoute de la Radio Communautaire de La Matanie pour ne pas manquer nos prochains tirages et cadeaux !
                            </p>
                        </div>
                    <?php endif; ?>
                </div>

            </div>
        </div>
    </section>



    <!-- Vague Concours (beige) -> Bénévolat (noir) -->
    <svg class="-mt-px -mb-px block h-12 w-full bg-black text-beige md:h-20"
        viewBox="0 0 1440 100" preserveAspectRatio="none" aria-hidden="true">
        <path fill="currentColor"
            d="M0 0 H1440 V58 Q1380 100 1320 58 T1200 58 T1080 58 T960 58 T840 58 T720 58 T600 58 T480 58 T360 58 T240 58 T120 58 T0 58 Z" />
    </svg>

    <!-- ============================================================
         5. FORMULAIRE BÉNÉVOLAT
         ============================================================ -->
    <section id="benevolat" class="relative isolate -mt-px overflow-hidden bg-black">
        <!-- halos colorés, comme le haut de la page Programmation -->
        <div class="programme-hero__glows" style="inset: 0;" aria-hidden="true">
            <span class="programme-hero__glow programme-hero__glow--orange" style="top: 5rem;"></span>
            <span class="programme-hero__glow programme-hero__glow--violet" style="top: 4rem; left: auto; right: -12%;"></span>
        </div>

        <!-- petites formes qu'on peut attraper (comme dans la météo) -->
        <div class="pointer-events-none absolute inset-0 z-20 hidden overflow-visible md:block" aria-hidden="true">
            <img src="<?php echo esc_url(get_theme_file_uri('assets/objets/Star2.png')); ?>" alt="" class="soutenir-attraper donation-float pointer-events-auto absolute top-[8%] left-[2%] w-14 lg:w-16">
            <img src="<?php echo esc_url(get_theme_file_uri('assets/objets/Star5.png')); ?>" alt="" class="soutenir-attraper donation-float pointer-events-auto absolute donation-float-delayed top-[38%] left-[4%] w-9 lg:w-11">
            <div class="vecteur-route--orange-pale soutenir-attraper donation-float pointer-events-auto absolute bottom-[14%] left-[1.5%] w-12"></div>
            <img src="<?php echo esc_url(get_theme_file_uri('assets/objets/Star3.png')); ?>" alt="" class="soutenir-attraper donation-float pointer-events-auto absolute donation-float-delayed top-[4%] right-[3%] w-12 lg:w-14">
            <div class="vecteur-route--orange-pale soutenir-attraper donation-float pointer-events-auto absolute top-[34%] right-[1.5%] w-10"></div>
            <img src="<?php echo esc_url(get_theme_file_uri('assets/objets/Star2.png')); ?>" alt="" class="soutenir-attraper donation-float pointer-events-auto absolute bottom-[18%] right-[4%] w-9 lg:w-11">
            <img src="<?php echo esc_url(get_theme_file_uri('assets/objets/Star4.png')); ?>" alt="" class="soutenir-attraper donation-float pointer-events-auto absolute donation-float-delayed top-[22%] left-[0.5%] w-8">
            <img src="<?php echo esc_url(get_theme_file_uri('assets/objets/Star.png')); ?>" alt="" class="soutenir-attraper donation-float pointer-events-auto absolute bottom-[4%] left-[6%] w-10 lg:w-12">
            <div class="vecteur-route--orange-pale soutenir-attraper donation-float pointer-events-auto absolute donation-float-delayed top-[60%] left-[3%] w-7"></div>
            <img src="<?php echo esc_url(get_theme_file_uri('assets/objets/Star5.png')); ?>" alt="" class="soutenir-attraper donation-float pointer-events-auto absolute top-[18%] right-[0.5%] w-8">
            <img src="<?php echo esc_url(get_theme_file_uri('assets/objets/Star4.png')); ?>" alt="" class="soutenir-attraper donation-float pointer-events-auto absolute donation-float-delayed top-[56%] right-[3.5%] w-11 lg:w-12">
            <div class="vecteur-route--orange-pale soutenir-attraper donation-float pointer-events-auto absolute bottom-[4%] right-[1%] w-8"></div>
            <img src="<?php echo esc_url(get_theme_file_uri('assets/objets/Star3.png')); ?>" alt="" class="soutenir-attraper donation-float pointer-events-auto absolute donation-float-delayed bottom-[2%] left-[30%] w-9">
            <div class="vecteur-route--orange-pale soutenir-attraper donation-float pointer-events-auto absolute bottom-[3%] right-[28%] w-7"></div>
        </div>
        <!-- border-[3px] border-black shadow-[0_8px_0_#0f0e0f] --> 
        <div class="pointer-events-none relative z-30 container mx-auto px-10 pt-12 pb-4 md:pt-16 md:pb-6">
            <div class="pointer-events-auto grid grid-cols-1 overflow-hidden rounded-4xl  bg-white  lg:grid-cols-12">

                <div class="flex flex-col justify-between bg-yellow p-8 text-black lg:col-span-5 lg:p-10">
                    <div>
                        <span class="mb-4 inline-block rounded-full bg-purple px-4 py-1 text-xs font-bold uppercase tracking-wider text-white">
                            Implication
                        </span>
                        <h2 class="communaute-reveal titre-section-accueil mb-4 font-title text-3xl font-black uppercase leading-tight text-black sm:text-4xl">
                            Devenir bénévole
                        </h2>
                        <p class="communaute-reveal text-base leading-snug text-black/85 sm:text-lg md:text-2xl">
                            <?php echo esc_html($get_acf('benevolat_intro', false, 'Donnez un coup de main à l’animation, au Radio Bingo ou lors de nos événements locaux !')); ?>
                        </p>
                    </div>

                    <ul class="mt-8 list-disc space-y-2 pl-5 border-t-2 border-black/15 pt-6 text-sm font-bold text-black">
                        <li>Ambiance conviviale et équipe passionnée</li>
                        <li>Formation offerte sur place</li>
                        <li>Horaire flexible selon vos disponibilités</li>
                    </ul>
                </div>

                <div class="communaute-reveal p-8 lg:col-span-7 lg:p-10">
                    <?php if ($benevolat_status === 'succes') : ?>
                        <div role="status" data-benevolat-alert class="mb-6 rounded-3xl border-2 border-black bg-yellow p-4 text-sm font-bold text-black transition-opacity duration-500 sm:text-base">
                            Merci ! Votre candidature bénévole a bien été envoyée.
                        </div>
                    <?php elseif ($benevolat_status === 'erreur') : ?>
                        <div role="alert" data-benevolat-alert class="mb-6 rounded-3xl border-2 border-black bg-orange p-4 text-sm font-bold text-white transition-opacity duration-500 sm:text-base">
                            Une erreur est survenue. Veuillez vérifier les champs obligatoires.
                        </div>
                    <?php endif; ?>

                    <?php $benevolat_shortcode = $get_acf('benevolat_shortcode'); ?>

                    <?php if ($benevolat_shortcode) : ?>
                        <div class="text-base">
                            <?php echo do_shortcode($benevolat_shortcode); ?>
                        </div>
                    <?php else : ?>
                        <form action="<?php echo esc_url(admin_url('admin-post.php')); ?>" method="post" class="grid grid-cols-1 gap-5 sm:grid-cols-2">
                            <input type="hidden" name="action" value="efc_benevolat_submit">
                            <input type="hidden" name="redirect_to" value="<?php echo esc_url(get_permalink()); ?>">
                            <?php wp_nonce_field('efc_benevolat_action', 'efc_benevolat_nonce'); ?>

                            <div class="hidden" aria-hidden="true">
                                <label for="efc_site_web">Ne pas remplir</label>
                                <input type="text" id="efc_site_web" name="site_web" tabindex="-1" autocomplete="off">
                            </div>

                            <div>
                                <label for="ben_nom" class="mb-1.5 block text-sm font-bold text-black">
                                    Nom complet <span class="text-orange">*</span>
                                </label>
                                <input type="text" id="ben_nom" name="nom" required
                                    class="w-full rounded-xl border-2 border-black/25 bg-white px-4 py-2.5 text-base text-black focus:border-purple focus:outline-none">
                            </div>

                            <div>
                                <label for="ben_courriel" class="mb-1.5 block text-sm font-bold text-black">
                                    Courriel <span class="text-orange">*</span>
                                </label>
                                <input type="email" id="ben_courriel" name="courriel" required
                                    class="w-full rounded-xl border-2 border-black/25 bg-white px-4 py-2.5 text-base text-black focus:border-purple focus:outline-none">
                            </div>

                            <div>
                                <label for="ben_tel" class="mb-1.5 block text-sm font-bold text-black">
                                    Téléphone
                                </label>
                                <input type="tel" id="ben_tel" name="telephone"
                                    class="w-full rounded-xl border-2 border-black/25 bg-white px-4 py-2.5 text-base text-black focus:border-purple focus:outline-none">
                            </div>

                            <div>
                                <label for="ben_interet" class="mb-1.5 block text-sm font-bold text-black">
                                    Secteur d’intérêt
                                </label>
                                <select id="ben_interet" name="interet"
                                    class="w-full rounded-xl border-2 border-black/25 bg-white px-4 py-2.5 text-base text-black focus:border-purple focus:outline-none">
                                    <option value="Animation / émission">Animation / émission</option>
                                    <option value="Radio Bingo">Radio Bingo</option>
                                    <option value="Événements et technique">Événements et technique</option>
                                    <option value="Soutien administratif">Soutien administratif</option>
                                </select>
                            </div>

                            <div class="sm:col-span-2">
                                <label for="ben_message" class="mb-1.5 block text-sm font-bold text-black">
                                    Disponibilités et message <span class="text-orange">*</span>
                                </label>
                                <textarea id="ben_message" name="message" rows="3" required
                                    class="w-full rounded-xl border-2 border-black/25 bg-white px-4 py-2.5 text-base text-black focus:border-purple focus:outline-none"></textarea>
                            </div>

                            <div class="sm:col-span-2">
                                <button type="submit"
                                    class="btn-press cursor-pointer rounded-full bg-orange px-8 py-3.5 text-sm font-bold leading-none text-white hover:bg-purple">
                                    Envoyer ma candidature →
                                </button>
                            </div>
                        </form>
                    <?php endif; ?>
                </div>

            </div>
        </div>
    </section>

</main>


<svg class="relative z-10 -mt-px -mb-16 block h-16 w-full rotate-180 bg-transparent text-black md:-mb-24 md:h-24"
    viewBox="0 0 1440 100" preserveAspectRatio="none" aria-hidden="true">
    <path fill="currentColor"
        d="M0 40 Q 60 0 120 40 T 240 40 T 360 40 T 480 40 T 600 40 T 720 40 T 840 40 T 960 40 T 1080 40 T 1200 40 T 1320 40 T 1440 40 V100 H0 Z" />
</svg>

<script>
    // Onglets de la Vitrine locale : affiche le panneau choisi et met l'URL à jour (?filtre_vitrine=...)
    document.addEventListener('DOMContentLoaded', () => {
        const tabs = document.querySelectorAll('[data-vitrine-tab]');
        const panels = document.querySelectorAll('[data-vitrine-panel]');

        tabs.forEach((tab) => {
            tab.addEventListener('click', () => {
                const slug = tab.dataset.vitrineTab;
                tabs.forEach((t) => {
                    const active = t.dataset.vitrineTab === slug;
                    t.setAttribute('aria-selected', active ? 'true' : 'false');
                    t.classList.toggle('bg-yellow', active);
                    t.classList.toggle('bg-white', !active);
                });
                panels.forEach((p) => {
                    p.hidden = p.dataset.vitrinePanel !== slug;
                });

                const url = new URL(window.location.href);
                if (slug === 'annonces') {
                    url.searchParams.delete('filtre_vitrine');
                } else {
                    url.searchParams.set('filtre_vitrine', slug);
                }
                window.history.replaceState({}, '', url);
            });
        });

        // Fait disparaître le message du formulaire bénévole après 5 secondes et nettoie l'URL
        const benevolatAlert = document.querySelector('[data-benevolat-alert]');
        if (benevolatAlert) {
            const cleanUrl = new URL(window.location.href);
            if (cleanUrl.searchParams.has('benevolat')) {
                cleanUrl.searchParams.delete('benevolat');
                window.history.replaceState({}, '', cleanUrl);
            }

            setTimeout(() => {
                benevolatAlert.style.opacity = '0';
                setTimeout(() => benevolatAlert.remove(), 500);
            }, 5000);
        }
    });
</script>

<?php get_footer(); ?>