<?php get_header();

$query_text = trim((string) get_search_query());
$has_query  = ($query_text !== '');

$normalize = static function (string $str): string {
    $str = remove_accents(wp_strip_all_tags(strip_shortcodes($str)));
    return function_exists('mb_strtolower') ? mb_strtolower($str, 'UTF-8') : strtolower($str);
};

$find_template_url = static function (string $filename, string $fallback = '/'): string {
    $pages = get_pages([
        'meta_key'    => '_wp_page_template',
        'meta_value'  => 'templates/' . $filename,
        'number'      => 1,
        'post_status' => 'publish',
    ]) ?: get_pages([
        'meta_key'    => '_wp_page_template',
        'meta_value'  => $filename,
        'number'      => 1,
        'post_status' => 'publish',
    ]);
    return !empty($pages) ? get_permalink($pages[0]->ID) : home_url($fallback);
};

$url_about      = $find_template_url('template-about.php', '/a-propos/');
$url_concours   = $find_template_url('template-concours.php', '/communaute/');
$url_prog       = $find_template_url('template-programmation.php', '/programmation/');
$url_soutenir   = $find_template_url('template-soutenir.php', '/soutenir/');
$url_annonceurs = $find_template_url('template-annonceurs.php', '/annonceurs/');

$section_results = [];
$people_results  = [];
$post_results    = [];

if ($has_query) {
    $needle = $normalize($query_text);
    $terms  = array_values(array_filter(preg_split('/\s+/', $needle) ?: []));

    $matches_query = static function (string $haystack) use ($normalize, $needle, $terms): bool {
        $hay = $normalize($haystack);
        if ($hay === '') {
            return false;
        }
        if (str_contains($hay, $needle)) {
            return true;
        }
        if (count($terms) > 1) {
            foreach ($terms as $t) {
                if (!str_contains($hay, $t)) {
                    return false;
                }
            }
            return true;
        }
        return false;
    };

    // 1. Accès directs aux sections clés (Météo, Routes, Bingo, Vitrine, etc.)
    $meteo_live_desc = 'Consultez les prévisions pour Matane, les vents, l’humidité, les marées et le lever/coucher du soleil.';
    $meteo_thumb     = '';
    if (function_exists('efc_get_meteo')) {
        $m = efc_get_meteo();
        if ($m) {
            $desc_txt        = function_exists('efc_meteo_description') ? efc_meteo_description($m['code']) : '';
            $meteo_live_desc = sprintf(
                'En direct à Matane : %s° (%s) · Vent %s km/h · Humidité %s%%.',
                $m['temp'],
                $desc_txt,
                $m['vent'],
                $m['humidite']
            );
            if (function_exists('efc_meteo_icone')) {
                $meteo_thumb = efc_meteo_icone($m['code'], $m['jour']);
            }
        }
    }

    $site_sections = [
        [
            'title'    => 'Météo de Matane',
            'badge'    => 'Accueil',
            'class'    => 'bg-blue text-white',
            'desc'     => $meteo_live_desc,
            'url'      => home_url('/#section-meteo'),
            'btn'      => 'Voir la météo →',
            'thumb'    => $meteo_thumb,
            'keywords' => 'meteo temperature soleil pluie neige vent rafales humidite maree marees lever coucher matane en direct region',
        ],
        [
            'title'    => 'État des routes & Québec 511',
            'badge'    => 'Accueil',
            'class'    => 'bg-blue text-white',
            'desc'     => 'Avertissements météo en vigueur et carte interactive de l’état du réseau routier en Matanie.',
            'url'      => home_url('/#etat-routes'),
            'btn'      => 'Voir les routes →',
            'thumb'    => '',
            'keywords' => 'routes etat des routes avertissements circulation carte quebec 511 deplacements',
        ],
        [
            'title'    => 'Radio Bingo & Vente de cartes',
            'badge'    => 'Communauté',
            'class'    => 'bg-violet text-white',
            'desc'     => 'Horaires hebdomadaires du Radio Bingo, règlements et achat de cartes en ligne.',
            'url'      => $url_concours . '#radio-bingo',
            'btn'      => 'Voir Radio Bingo →',
            'thumb'    => '',
            'keywords' => 'radio bingo cartes acheter en ligne horaires reglements tirage',
        ],
        [
            'title'    => 'Vitrine locale',
            'badge'    => 'Communauté',
            'class'    => 'bg-violet text-white',
            'desc'     => 'Annonces, commerces d’ici, avis de décès, anniversaires et offres d’emploi de La Matanie.',
            'url'      => $url_concours . '#vitrine-locale',
            'btn'      => 'Voir la vitrine →',
            'thumb'    => '',
            'keywords' => 'vitrine locale annonces commerces avis de deces anniversaires emplois petites annonces',
        ],
        [
            'title'    => 'Devenir bénévole',
            'badge'    => 'Communauté',
            'class'    => 'bg-violet text-white',
            'desc'     => 'Impliquez-vous à l’animation, au Radio Bingo ou lors des événements de la station.',
            'url'      => $url_concours . '#benevolat',
            'btn'      => 'Devenir bénévole →',
            'thumb'    => '',
            'keywords' => 'benevole benevolat implication aide candidature',
        ],
        [
            'title'    => 'Devenir membre & Faire un don',
            'badge'    => 'Soutenir',
            'class'    => 'bg-orange text-white',
            'desc'     => 'Participez à la création de la première radio communautaire de La Matanie en devenant membre ou en faisant un don.',
            'url'      => $url_soutenir,
            'btn'      => 'Soutenir la radio →',
            'thumb'    => '',
            'keywords' => 'membre adhesion formulaire virement don dons soutenir crtc appui',
        ],
        [
            'title'    => 'Plan de visibilité & Kit média',
            'badge'    => 'Annonceurs',
            'class'    => 'bg-orange text-white',
            'desc'     => 'Téléchargez nos logos et typographies, consultez le plan de visibilité 2026 ou contactez l’équipe des ventes.',
            'url'      => $url_annonceurs . '#plan-visibilite',
            'btn'      => 'Voir Annonceurs →',
            'thumb'    => '',
            'keywords' => 'annonceurs publicite partenaire partenaires visibilite plan de visibilite kit media logo typographie ventes',
        ],
        [
            'title'    => 'Déposer un projet d’émission',
            'badge'    => 'Programmation',
            'class'    => 'bg-orange text-white',
            'desc'     => 'Une idée d’émission ou de chronique? Consultez la grille horaire ou soumettez votre projet.',
            'url'      => $url_prog . '#depot-projet',
            'btn'      => 'Voir Programmation →',
            'thumb'    => '',
            'keywords' => 'projet emission chronique idee grille programmation horaire',
        ],
    ];

    foreach ($site_sections as $sec) {
        if ($matches_query($sec['title'] . ' ' . $sec['desc'] . ' ' . $sec['keywords'])) {
            $section_results[] = $sec;
        }
    }

    // 2. Recherche dans Animateurs & Équipe (non indexés par défaut par WP)
    $people_posts = get_posts([
        'post_type'      => ['animateur', 'equipe'],
        'post_status'    => 'publish',
        'posts_per_page' => -1,
    ]);

    foreach ($people_posts as $person) {
        $is_anim = ($person->post_type === 'animateur');
        $name    = (!$is_anim && function_exists('get_field'))
            ? (get_field('prenom_nom', $person->ID) ?: get_the_title($person))
            : get_the_title($person);
        $role    = function_exists('get_field') ? (string) get_field('role', $person->ID) : '';
        $bio     = function_exists('get_field')
            ? (string) get_field($is_anim ? 'bio' : 'description', $person->ID)
            : '';

        if (!$matches_query($name . ' ' . $role . ' ' . $bio)) {
            continue;
        }

        $photo_field = function_exists('get_field') ? get_field('photo', $person->ID) : null;
        $photo_url   = '';
        if (is_array($photo_field)) {
            $photo_url = $photo_field['url'] ?? '';
        } elseif (is_numeric($photo_field)) {
            $photo_url = wp_get_attachment_image_url((int) $photo_field, 'medium') ?: '';
        } elseif (is_string($photo_field)) {
            $photo_url = $photo_field;
        }

        $people_results[] = [
            'name'  => $name,
            'role'  => $role,
            'bio'   => $bio ? wp_trim_words(wp_strip_all_tags($bio), 20, '…') : '',
            'photo' => $photo_url,
            'badge' => $is_anim ? 'Animateur' : 'Équipe',
            'class' => $is_anim ? 'bg-orange text-white' : 'bg-purple text-white',
            'url'   => $url_about . ($is_anim ? '#animateurs' : '#equipe'),
        ];
    }

    // 3. Contenus WordPress (requête WP + champs SCF de programme / vitrine / concours)
    $found_ids = [];
    if (have_posts()) {
        while (have_posts()) {
            the_post();
            $pid              = get_the_ID();
            $found_ids[$pid]  = true;
            $post_results[]   = get_post($pid);
        }
        wp_reset_postdata();
    }

    $extra_posts = get_posts([
        'post_type'      => ['programme', 'vitrine', 'concours'],
        'post_status'    => 'publish',
        'posts_per_page' => -1,
    ]);

    foreach ($extra_posts as $ep) {
        if (isset($found_ids[$ep->ID])) {
            continue;
        }
        $meta_blob = get_the_title($ep);
        if (function_exists('get_field')) {
            if ($ep->post_type === 'programme') {
                $meta_blob .= ' ' . get_field('title', $ep->ID) . ' ' . get_field('description', $ep->ID);
            } elseif ($ep->post_type === 'vitrine') {
                $meta_blob .= ' ' . get_field('vitrine_sous_titre', $ep->ID)
                    . ' ' . get_field('vitrine_description', $ep->ID)
                    . ' ' . get_field('vitrine_contenu', $ep->ID)
                    . ' ' . get_field('vitrine_contact', $ep->ID);
            }
        }
        if ($matches_query($meta_blob)) {
            $found_ids[$ep->ID] = true;
            $post_results[]     = $ep;
        }
    }
}

$total_found = count($section_results) + count($people_results) + count($post_results);

$post_type_badges = [
    'post'      => ['label' => 'Actualité',      'class' => 'bg-purple text-white'],
    'programme' => ['label' => 'Émission',       'class' => 'bg-orange text-white'],
    'concours'  => ['label' => 'Concours',       'class' => 'bg-yellow text-black'],
    'vitrine'   => ['label' => 'Vitrine locale', 'class' => 'bg-violet text-white'],
    'page'      => ['label' => 'Page',           'class' => 'bg-black text-white'],
];
?>

<svg class="hero-wave -mt-px -mb-px block h-16 w-full rotate-180 bg-beige text-[#fdbe00] md:h-24"
    viewBox="0 0 1440 100" preserveAspectRatio="none" aria-hidden="true">
    <path fill="currentColor"
        d="M0 40 Q 60 0 120 40 T 240 40 T 360 40 T 480 40 T 600 40 T 720 40 T 840 40 T 960 40 T 1080 40 T 1200 40 T 1320 40 T 1440 40 V100 H0 Z" />
</svg>

<main class="overflow-x-clip bg-beige font-sans text-black">
    <div class="container mx-auto max-w-6xl px-4 py-10 sm:px-6 md:py-16">

        <!-- Barre de recherche sur la page -->
        <section class="mb-10 rounded-3xl border-[3px] border-black bg-white p-5 shadow-[0_6px_0_#0f0e0f] sm:p-7" aria-label="Nouvelle recherche">
            <form role="search" method="get" action="<?php echo esc_url(home_url('/')); ?>"
                class="flex flex-col gap-3 sm:flex-row sm:items-center">
                <label for="page-search-input" class="sr-only">Rechercher sur le site</label>
                <div class="relative flex flex-1 items-center">
                    <svg class="pointer-events-none absolute left-4 size-5 text-black/45" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <circle cx="11" cy="11" r="7" />
                        <path d="m20 20-3.5-3.5" />
                    </svg>
                    <input id="page-search-input"
                        type="search"
                        name="s"
                        value="<?php echo esc_attr($query_text); ?>"
                        placeholder="Rechercher une émission, un animateur, la météo, un concours…"
                        class="min-h-12 w-full rounded-full border-2 border-black/25 bg-[#f8f7f3] py-2.5 pr-4 pl-11 text-base font-medium text-black placeholder:text-black/45 focus:border-purple focus:bg-white focus:outline-none">
                </div>
                <button type="submit"
                    class="btn-press inline-flex min-h-12 shrink-0 cursor-pointer items-center justify-center rounded-full bg-yellow px-7 py-2.5 font-title text-sm font-black uppercase text-black hover:bg-orange hover:text-white">
                    Rechercher
                </button>
            </form>

            <?php if ($has_query) : ?>
                <p class="mt-4 text-sm font-bold text-black/70 sm:text-base">
                    <?php
                    if ($total_found === 0) {
                        echo 'Aucun résultat trouvé pour « ' . esc_html($query_text) . ' ».';
                    } elseif ($total_found === 1) {
                        echo '1 résultat trouvé pour « ' . esc_html($query_text) . ' ».';
                    } else {
                        echo esc_html($total_found) . ' résultats trouvés pour « ' . esc_html($query_text) . ' ».';
                    }
                    ?>
                </p>
            <?php else : ?>
                <p class="mt-4 text-sm font-semibold text-black/70 sm:text-base">
                    Tapez un mot-clé ci-dessus (ex. : météo, bingo, un animateur, chalet…).
                </p>
            <?php endif; ?>
        </section>

        <?php if ($has_query && $total_found > 0) : ?>

            <div class="grid grid-cols-1 gap-6 md:grid-cols-2 lg:gap-8">

                <!-- 1. Sections du site (Météo, Routes, Bingo, etc.) -->
                <?php foreach ($section_results as $sec) : ?>
                    <article class="group flex flex-col overflow-hidden rounded-3xl border-[3px] border-black bg-white p-5 shadow-[0_6px_0_#0f0e0f] transition-transform duration-200 hover:-translate-y-1 sm:p-6">
                        <div class="mb-2.5 flex items-center justify-between gap-2">
                            <span class="inline-block rounded-full px-3 py-1 text-[11px] font-bold uppercase tracking-wider <?php echo esc_attr($sec['class']); ?>">
                                <?php echo esc_html($sec['badge']); ?>
                            </span>
                            <?php if (!empty($sec['thumb'])) : ?>
                                <img src="<?php echo esc_url($sec['thumb']); ?>" alt="" class="size-9" loading="lazy">
                            <?php endif; ?>
                        </div>

                        <h2 class="mb-2 font-title text-xl font-black uppercase leading-snug text-black">
                            <a href="<?php echo esc_url($sec['url']); ?>" class="transition-colors hover:text-orange">
                                <?php echo esc_html($sec['title']); ?>
                            </a>
                        </h2>

                        <p class="mb-4 text-sm leading-relaxed text-black/75">
                            <?php echo esc_html($sec['desc']); ?>
                        </p>

                        <a href="<?php echo esc_url($sec['url']); ?>"
                            class="btn-press mt-auto inline-flex w-fit items-center justify-center rounded-full bg-yellow px-5 py-2 text-xs font-bold leading-none text-black hover:bg-orange hover:text-white">
                            <?php echo esc_html($sec['btn']); ?>
                        </a>
                    </article>
                <?php endforeach; ?>

                <!-- 2. Animateurs & Équipe -->
                <?php foreach ($people_results as $person) : ?>
                    <article class="group flex flex-col overflow-hidden rounded-3xl border-[3px] border-black bg-white shadow-[0_6px_0_#0f0e0f] transition-transform duration-200 hover:-translate-y-1 sm:flex-row md:flex-col xl:flex-row">
                        <?php if ($person['photo']) : ?>
                            <a href="<?php echo esc_url($person['url']); ?>" class="block h-44 w-full shrink-0 overflow-hidden border-b-2 border-black bg-beige sm:h-auto sm:w-40 sm:border-r-2 sm:border-b-0 md:h-48 md:w-full md:border-r-0 md:border-b-2 xl:h-auto xl:w-44 xl:border-r-2 xl:border-b-0">
                                <img src="<?php echo esc_url($person['photo']); ?>"
                                    alt="<?php echo esc_attr($person['name']); ?>"
                                    class="h-full w-full object-cover object-top transition-transform duration-300 group-hover:scale-105"
                                    loading="lazy">
                            </a>
                        <?php endif; ?>

                        <div class="flex min-w-0 flex-1 flex-col p-5 sm:p-6">
                            <div class="mb-2 flex items-center justify-between gap-2">
                                <span class="inline-block rounded-full px-3 py-1 text-[11px] font-bold uppercase tracking-wider <?php echo esc_attr($person['class']); ?>">
                                    <?php echo esc_html($person['badge']); ?>
                                </span>
                            </div>

                            <h2 class="mb-1 font-title text-lg font-black uppercase leading-snug text-black sm:text-xl break-words">
                                <a href="<?php echo esc_url($person['url']); ?>" class="transition-colors hover:text-orange">
                                    <?php echo esc_html($person['name']); ?>
                                </a>
                            </h2>

                            <?php if ($person['role']) : ?>
                                <p class="mb-2 text-sm font-bold text-purple"><?php echo esc_html($person['role']); ?></p>
                            <?php endif; ?>

                            <?php if ($person['bio']) : ?>
                                <p class="mb-4 text-sm leading-relaxed text-black/75"><?php echo esc_html($person['bio']); ?></p>
                            <?php endif; ?>

                            <a href="<?php echo esc_url($person['url']); ?>"
                                class="btn-press mt-auto inline-flex w-fit items-center justify-center rounded-full bg-yellow px-5 py-2 text-xs font-bold leading-none text-black hover:bg-orange hover:text-white">
                                Voir sur À propos →
                            </a>
                        </div>
                    </article>
                <?php endforeach; ?>

                <!-- 3. Articles, Émissions, Concours, Vitrine & Pages -->
                <?php foreach ($post_results as $res_post) :
                    $post_id = $res_post->ID;
                    $ptype   = get_post_type($post_id);
                    $badge   = $post_type_badges[$ptype] ?? ['label' => 'Contenu', 'class' => 'bg-black text-white'];

                    $thumb_url        = '';
                    $hide_vitrine_img = false;

                    if ($ptype === 'vitrine' && function_exists('get_field')) {
                        $raw_cats = get_field('vitrine_categorie', $post_id);
                        $cat_list = is_array($raw_cats) ? $raw_cats : ($raw_cats ? [$raw_cats] : []);
                        foreach ($cat_list as $cat_item) {
                            $val  = is_array($cat_item) ? ($cat_item['value'] ?? ($cat_item['label'] ?? '')) : (string) $cat_item;
                            $slug = sanitize_title($val);
                            if (in_array($slug, ['avis-deces', 'avis-de-deces', 'anniversaires'], true)) {
                                $hide_vitrine_img = true;
                                break;
                            }
                        }
                        if (!$hide_vitrine_img) {
                            $v_img     = get_field('vitrine_image', $post_id);
                            $thumb_url = is_array($v_img) ? ($v_img['url'] ?? '') : (is_string($v_img) ? $v_img : '');
                        }
                    } elseif ($ptype === 'programme' && function_exists('efc_image_en_cours')) {
                        $thumb_url = efc_image_en_cours($post_id);
                    }

                    if (!$thumb_url && !$hide_vitrine_img && has_post_thumbnail($post_id)) {
                        $thumb_url = get_the_post_thumbnail_url($post_id, 'medium_large');
                    }

                    $excerpt_raw = has_excerpt($post_id) ? get_the_excerpt($post_id) : $res_post->post_content;
                    if (!$excerpt_raw && function_exists('get_field')) {
                        if ($ptype === 'programme') {
                            $excerpt_raw = get_field('description', $post_id);
                        } elseif ($ptype === 'vitrine') {
                            $excerpt_raw = get_field('vitrine_description', $post_id) ?: get_field('vitrine_sous_titre', $post_id);
                        }
                    }
                    $excerpt = $excerpt_raw ? wp_trim_words(wp_strip_all_tags(strip_shortcodes((string) $excerpt_raw)), 20, '…') : '';
                ?>
                    <article class="group flex flex-col overflow-hidden rounded-3xl border-[3px] border-black bg-white shadow-[0_6px_0_#0f0e0f] transition-transform duration-200 hover:-translate-y-1 sm:flex-row md:flex-col xl:flex-row">
                        <?php if ($thumb_url) : ?>
                            <a href="<?php echo esc_url(get_permalink($post_id)); ?>" class="block h-44 w-full shrink-0 overflow-hidden border-b-2 border-black bg-beige sm:h-auto sm:w-40 sm:border-r-2 sm:border-b-0 md:h-48 md:w-full md:border-r-0 md:border-b-2 xl:h-auto xl:w-44 xl:border-r-2 xl:border-b-0">
                                <img src="<?php echo esc_url($thumb_url); ?>"
                                    alt="<?php echo esc_attr(get_the_title($post_id)); ?>"
                                    class="h-full w-full object-cover object-top transition-transform duration-300 group-hover:scale-105"
                                    loading="lazy">
                            </a>
                        <?php endif; ?>

                        <div class="flex min-w-0 flex-1 flex-col p-5 sm:p-6">
                            <div class="mb-2.5 flex flex-wrap items-center justify-between gap-2">
                                <span class="inline-block rounded-full px-3 py-1 text-[11px] font-bold uppercase tracking-wider <?php echo esc_attr($badge['class']); ?>">
                                    <?php echo esc_html($badge['label']); ?>
                                </span>
                                <span class="text-xs font-semibold text-black/55">
                                    <?php echo esc_html(get_the_date('j M Y', $post_id)); ?>
                                </span>
                            </div>

                            <h2 class="mb-2 font-title text-lg font-black uppercase leading-snug text-black sm:text-xl break-words">
                                <a href="<?php echo esc_url(get_permalink($post_id)); ?>" class="transition-colors hover:text-orange">
                                    <?php echo esc_html(get_the_title($post_id)); ?>
                                </a>
                            </h2>

                            <?php if ($excerpt) : ?>
                                <p class="mb-4 text-sm leading-relaxed text-black/75">
                                    <?php echo esc_html($excerpt); ?>
                                </p>
                            <?php endif; ?>

                            <a href="<?php echo esc_url(get_permalink($post_id)); ?>"
                                class="btn-press mt-auto inline-flex w-fit items-center justify-center rounded-full bg-yellow px-5 py-2 text-xs font-bold leading-none text-black hover:bg-orange hover:text-white">
                                Voir →
                            </a>
                        </div>
                    </article>
                <?php endforeach; ?>

            </div>

        <?php elseif ($has_query) : ?>

            <div class="rounded-3xl border-[3px] border-black bg-white p-8 text-center shadow-[0_6px_0_#0f0e0f] sm:p-12">
                <h2 class="font-title text-2xl font-black uppercase text-orange sm:text-3xl">
                    Aucun résultat pour « <?php echo esc_html($query_text); ?> »
                </h2>
                <p class="mx-auto mt-3 max-w-lg text-base leading-relaxed text-black/75">
                    Essayez avec un autre mot-clé ou explorez directement les sections de la radio :
                </p>
                <div class="mt-6 flex flex-wrap justify-center gap-3">
                    <a href="<?php echo esc_url(home_url('/')); ?>" class="btn-press rounded-full bg-yellow px-5 py-2.5 text-sm font-bold text-black hover:bg-orange hover:text-white">Accueil</a>
                    <a href="<?php echo esc_url($url_prog); ?>" class="btn-press rounded-full bg-white px-5 py-2.5 text-sm font-bold text-black hover:bg-yellow">Programmation</a>
                    <a href="<?php echo esc_url($url_concours); ?>" class="btn-press rounded-full bg-white px-5 py-2.5 text-sm font-bold text-black hover:bg-yellow">Communauté</a>
                </div>
            </div>

        <?php endif; ?>

    </div>
</main>

<svg class="hero-wave -mt-px -mb-px block h-12 w-full rotate-180 text-beige md:h-16" viewBox="0 20 1440 80"
    preserveAspectRatio="none" aria-hidden="true">
    <path fill="currentColor"
        d="M0 40 Q 60 0 120 40 T 240 40 T 360 40 T 480 40 T 600 40 T 720 40 T 840 40 T 960 40 T 1080 40 T 1200 40 T 1320 40 T 1440 40 V100 H0 Z" />
</svg>

<?php get_footer(); ?>