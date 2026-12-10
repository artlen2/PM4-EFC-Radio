<?php
/*
 * Single — Vitrine locale
 */
get_header();

$get_acf = static function (string $key, $post_id = false, $default = '') {
    if (!function_exists('get_field')) {
        return $default;
    }
    $val = get_field($key, $post_id);
    return ($val !== null && $val !== '' && $val !== false) ? $val : $default;
};

$vitrine_categories = [
    'commerces'     => ['label' => 'Commerces',     'class' => 'bg-orange text-white'],
    'avis-deces'    => ['label' => 'Avis de décès', 'class' => 'bg-black text-white'],
    'anniversaires' => ['label' => 'Anniversaires', 'class' => 'bg-yellow text-black'],
    'emplois'       => ['label' => 'Emplois',       'class' => 'bg-purple text-white'],
    'annonces'      => ['label' => 'Annonces',      'class' => 'bg-violet text-white'],
];

$communaute_pages = get_pages([
    'meta_key'    => '_wp_page_template',
    'meta_value'  => 'template-concours.php',
    'number'      => 1,
    'post_status' => 'publish',
]);
$url_vitrine = !empty($communaute_pages) ? get_permalink($communaute_pages[0]->ID) . '#vitrine-locale' : home_url('/');
$back_url    = wp_get_referer() ?: $url_vitrine;
?>

<!-- Vague supérieure jaune -->
<svg class="hero-wave relative z-10 -mt-px -mb-px block h-16 w-full rotate-180 bg-transparent text-yellow md:h-24"
    viewBox="0 0 1440 100" preserveAspectRatio="none" aria-hidden="true">
    <path fill="currentColor"
        d="M0 40 Q 60 0 120 40 T 240 40 T 360 40 T 480 40 T 600 40 T 720 40 T 840 40 T 960 40 T 1080 40 T 1200 40 T 1320 40 T 1440 40 V100 H0 Z" />
</svg>

<main class="overflow-x-clip bg-[#f8f7f3] bg-[linear-gradient(to_right,rgba(15,14,15,0.04)_1px,transparent_1px),linear-gradient(to_bottom,rgba(15,14,15,0.04)_1px,transparent_1px)] bg-[size:2.75rem_2.75rem] font-sans text-black">
    <?php while (have_posts()) : the_post();
        $post_id = get_the_ID();

        // Catégories
        $raw_cats = $get_acf('vitrine_categorie', $post_id, []);
        $cat_items = is_array($raw_cats) ? $raw_cats : [$raw_cats];
        $badges = [];
        foreach ($cat_items as $item) {
            $val  = is_array($item) ? ($item['value'] ?? ($item['label'] ?? '')) : (string) $item;
            $slug = sanitize_title($val);
            if ($slug === 'avis-de-deces') {
                $slug = 'avis-deces';
            }
            if (isset($vitrine_categories[$slug])) {
                $badges[] = $vitrine_categories[$slug];
            }
        }

        // Image
        $v_img     = $get_acf('vitrine_image', $post_id);
        $v_img_url = is_array($v_img) ? ($v_img['url'] ?? '') : $v_img;
        if (!$v_img_url && has_post_thumbnail($post_id)) {
            $v_img_url = get_the_post_thumbnail_url($post_id, 'large');
        }
        $v_img_alt = (is_array($v_img) && !empty($v_img['alt'])) ? $v_img['alt'] : get_the_title();

        $v_sous_titre = $get_acf('vitrine_sous_titre', $post_id);
        $v_event_date = $get_acf('vitrine_date_evenement', $post_id);
        $v_desc       = $get_acf('vitrine_description', $post_id);
        $v_contenu    = $get_acf('vitrine_contenu', $post_id);
        $v_contact    = $get_acf('vitrine_contact', $post_id);
        $v_lien       = $get_acf('vitrine_lien', $post_id);
    ?>
        <article class="container mx-auto max-w-4xl px-8 py-12 md:py-16">

            <a href="<?php echo esc_url($back_url); ?>"
                class="btn-press mb-8 inline-flex items-center gap-2 rounded-full bg-white px-5 py-2 text-sm font-bold text-black hover:bg-yellow">
                ← Retour à la vitrine locale
            </a>

            <div class="overflow-hidden rounded-[2rem] border-[3px] border-black bg-white shadow-[0_8px_0_#0f0e0f]">
                <?php if ($v_img_url) : ?>
                    <figure class="m-0 border-b-[3px] border-black bg-beige">
                        <img src="<?php echo esc_url($v_img_url); ?>"
                            alt="<?php echo esc_attr($v_img_alt); ?>"
                            class="max-h-[460px] w-full object-cover object-top"
                            loading="eager">
                    </figure>
                <?php endif; ?>

                <div class="p-6 sm:p-10">
                    <div class="mb-4 flex flex-wrap items-center justify-between gap-3">
                        <div class="flex flex-wrap gap-2">
                            <?php foreach ($badges as $badge) : ?>
                                <span class="inline-block rounded-full px-3.5 py-1 text-xs font-bold uppercase tracking-wider <?php echo esc_attr($badge['class']); ?>">
                                    <?php echo esc_html($badge['label']); ?>
                                </span>
                            <?php endforeach; ?>
                        </div>

                        <span class="text-xs font-semibold text-black/60 sm:text-sm">
                            <?php echo esc_html($v_event_date ?: get_the_date('j F Y')); ?>
                        </span>
                    </div>

                    <h1 class="mb-2 font-title text-3xl font-black uppercase leading-tight text-black sm:text-5xl">
                        <?php the_title(); ?>
                    </h1>

                    <?php if ($v_sous_titre) : ?>
                        <p class="mb-6 text-lg font-bold text-purple sm:text-xl">
                            <?php echo esc_html($v_sous_titre); ?>
                        </p>
                    <?php endif; ?>

                    <?php if ($v_desc) : ?>
                        <p class="mb-6 text-base font-medium leading-relaxed text-black/85 sm:text-lg">
                            <?php echo nl2br(esc_html($v_desc)); ?>
                        </p>
                    <?php endif; ?>

                    <?php if ($v_contenu) : ?>
                        <div class="content mb-8 space-y-4 text-base leading-relaxed text-black/85 sm:text-lg">
                            <?php echo wp_kses_post($v_contenu); ?>
                        </div>
                    <?php elseif (get_the_content()) : ?>
                        <div class="content mb-8 space-y-4 text-base leading-relaxed text-black/85 sm:text-lg">
                            <?php the_content(); ?>
                        </div>
                    <?php endif; ?>

                    <?php if ($v_contact || $v_lien) : ?>
                        <div class="mt-8 flex flex-col justify-between gap-4 rounded-2xl border-2 border-black bg-beige p-5 sm:flex-row sm:items-center">
                            <?php if ($v_contact) : ?>
                                <div>
                                    <p class="text-xs font-bold uppercase tracking-wider text-black/60">Contact / Lieu</p>
                                    <p class="mt-1 text-base font-bold text-black"><?php echo esc_html($v_contact); ?></p>
                                </div>
                            <?php endif; ?>

                            <?php if ($v_lien) : ?>
                                <a href="<?php echo esc_url($v_lien); ?>" target="_blank" rel="noopener noreferrer"
                                    class="btn-press inline-flex w-fit items-center justify-center rounded-full bg-yellow px-6 py-3 text-sm font-bold leading-none text-black hover:bg-orange hover:text-white">
                                    En savoir plus ↗
                                </a>
                            <?php endif; ?>
                        </div>
                    <?php endif; ?>
                </div>
            </div>

        </article>
    <?php endwhile; ?>
</main>

<?php get_footer(); ?>