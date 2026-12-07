<?php get_header();

$query_text   = trim((string) get_search_query());
$has_query    = ($query_text !== '');
$total_found  = $has_query ? (int) $GLOBALS['wp_query']->found_posts : 0;
$paged        = max(1, (int) get_query_var('paged'));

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
        <section class="mb-10 rounded-[2rem] border-[3px] border-black bg-white p-5 shadow-[0_6px_0_#0f0e0f] sm:p-7" aria-label="Nouvelle recherche">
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
                        placeholder="Rechercher une émission, une nouvelle, un concours…"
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
                    Tapez un mot-clé ci-dessus (ex. : bingo, Matane, météo, chalet…).
                </p>
            <?php endif; ?>
        </section>

        <?php if ($has_query && have_posts()) : ?>

            <div class="grid grid-cols-1 gap-6 md:grid-cols-2 lg:gap-8">
                <?php while (have_posts()) : the_post();
                    $post_id   = get_the_ID();
                    $ptype     = get_post_type($post_id);
                    $badge     = $post_type_badges[$ptype] ?? ['label' => 'Contenu', 'class' => 'bg-black text-white'];

                    // Image selon le type de post (sans afficher la photo sur Avis de décès / Anniversaires)
                    $thumb_url = '';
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

                    // Extrait selon le type de post
                    $excerpt_raw = has_excerpt($post_id) ? get_the_excerpt($post_id) : get_the_content();
                    if (!$excerpt_raw && function_exists('get_field')) {
                        if ($ptype === 'programme') {
                            $excerpt_raw = get_field('description', $post_id);
                        } elseif ($ptype === 'vitrine') {
                            $excerpt_raw = get_field('vitrine_description', $post_id) ?: get_field('vitrine_sous_titre', $post_id);
                        }
                    }
                    $excerpt = $excerpt_raw ? wp_trim_words(wp_strip_all_tags(strip_shortcodes((string) $excerpt_raw)), 20, '…') : '';
                ?>
                    <article class="group flex flex-col overflow-hidden rounded-[2rem] border-[3px] border-black bg-white shadow-[0_6px_0_#0f0e0f] transition-transform duration-200 hover:-translate-y-1 sm:flex-row">
                        <?php if ($thumb_url) : ?>
                            <a href="<?php the_permalink(); ?>" class="block h-44 w-full shrink-0 overflow-hidden border-b-2 border-black bg-beige sm:h-auto sm:w-40 sm:border-r-2 sm:border-b-0 lg:w-44">
                                <img src="<?php echo esc_url($thumb_url); ?>"
                                    alt="<?php echo esc_attr(get_the_title()); ?>"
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
                                    <?php echo esc_html(get_the_date('j M Y')); ?>
                                </span>
                            </div>

                            <h2 class="mb-2 font-title text-lg font-black uppercase leading-snug text-black sm:text-xl">
                                <a href="<?php the_permalink(); ?>" class="transition-colors hover:text-orange">
                                    <?php the_title(); ?>
                                </a>
                            </h2>

                            <?php if ($excerpt) : ?>
                                <p class="mb-4 text-sm leading-relaxed text-black/75">
                                    <?php echo esc_html($excerpt); ?>
                                </p>
                            <?php endif; ?>

                            <a href="<?php the_permalink(); ?>"
                                class="btn-press mt-auto inline-flex w-fit items-center justify-center rounded-full bg-yellow px-5 py-2 text-xs font-bold leading-none text-black hover:bg-orange hover:text-white">
                                Voir →
                            </a>
                        </div>
                    </article>
                <?php endwhile; ?>
            </div>

            <!-- Pagination -->
            <nav class="mt-12 flex flex-wrap justify-center gap-2
                        [&_.page-numbers]:rounded-full [&_.page-numbers]:border-2 [&_.page-numbers]:border-black [&_.page-numbers]:bg-white [&_.page-numbers]:px-4 [&_.page-numbers]:py-2 [&_.page-numbers]:text-sm [&_.page-numbers]:font-bold
                        [&_a.page-numbers:hover]:bg-yellow [&_.current]:bg-yellow"
                aria-label="Pagination des résultats">
                <?php
                echo paginate_links([
                    'total'     => $GLOBALS['wp_query']->max_num_pages,
                    'current'   => $paged,
                    'prev_text' => '←',
                    'next_text' => '→',
                ]);
                ?>
            </nav>

        <?php elseif ($has_query) : ?>

            <div class="rounded-[2rem] border-[3px] border-black bg-white p-8 text-center shadow-[0_6px_0_#0f0e0f] sm:p-12">
                <h2 class="font-title text-2xl font-black uppercase text-orange sm:text-3xl">
                    Aucun résultat pour « <?php echo esc_html($query_text); ?> »
                </h2>
                <p class="mx-auto mt-3 max-w-lg text-base leading-relaxed text-black/75">
                    Essayez avec un autre mot-clé ou explorez directement les sections de la radio :
                </p>
                <div class="mt-6 flex flex-wrap justify-center gap-3">
                    <a href="<?php echo esc_url(home_url('/')); ?>" class="btn-press rounded-full bg-yellow px-5 py-2.5 text-sm font-bold text-black hover:bg-orange hover:text-white">Accueil</a>
                    <a href="<?php echo esc_url(home_url('/programmation/')); ?>" class="btn-press rounded-full bg-white px-5 py-2.5 text-sm font-bold text-black hover:bg-yellow">Programmation</a>
                    <a href="<?php echo esc_url(home_url('/communaute/')); ?>" class="btn-press rounded-full bg-white px-5 py-2.5 text-sm font-bold text-black hover:bg-yellow">Communauté</a>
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