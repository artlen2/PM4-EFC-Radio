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

// Trouve automatiquement la page Communauté (avec ou sans sous-dossier templates/)
$communaute_pages = get_pages([
    'meta_key'    => '_wp_page_template',
    'meta_value'  => 'templates/template-concours.php',
    'number'      => 1,
    'post_status' => 'publish',
]) ?: get_pages([
    'meta_key'    => '_wp_page_template',
    'meta_value'  => 'template-concours.php',
    'number'      => 1,
    'post_status' => 'publish',
]);
$url_vitrine = !empty($communaute_pages) ? get_permalink($communaute_pages[0]->ID) . '#vitrine-locale' : home_url('/');
$back_url    = wp_get_referer() ?: $url_vitrine;
?>

<!-- Fond quadrillé beige/orange -->
<div class="bg-beige bg-[linear-gradient(to_right,rgba(255,134,0,0.16)_1px,transparent_1px),linear-gradient(to_bottom,rgba(255,134,0,0.16)_1px,transparent_1px)] bg-[size:2.75rem_2.75rem]">
    <!-- Vague supérieure jaune -->
    <svg class="hero-wave relative z-10 -mt-px -mb-px block h-16 w-full rotate-180 bg-transparent text-yellow md:h-24"
        viewBox="0 0 1440 100" preserveAspectRatio="none" aria-hidden="true">
        <path fill="currentColor"
            d="M0 40 Q 60 0 120 40 T 240 40 T 360 40 T 480 40 T 600 40 T 720 40 T 840 40 T 960 40 T 1080 40 T 1200 40 T 1320 40 T 1440 40 V100 H0 Z" />
    </svg>

    <main class="vitrine-single-scene relative isolate overflow-x-clip bg-transparent pb-20 font-sans text-black md:pb-28">
        <!-- Étoiles attrapables (tablette & PC) -->
        <div class="pointer-events-none absolute inset-0 z-0 hidden overflow-hidden md:block" aria-hidden="true">
            <img src="<?php echo esc_url(get_theme_file_uri('assets/objets/Star2.png')); ?>" alt=""
                class="soutenir-attraper soutenir-draggable donation-float pointer-events-auto absolute top-24 left-[1%] z-0 w-12 sm:w-16">
            <img src="<?php echo esc_url(get_theme_file_uri('assets/objets/Star.png')); ?>" alt=""
                class="soutenir-attraper soutenir-draggable donation-float donation-float-delayed pointer-events-auto absolute top-[34rem] right-0 z-0 w-16 sm:w-20">
            <img src="<?php echo esc_url(get_theme_file_uri('assets/objets/Star2.png')); ?>" alt=""
                class="soutenir-attraper soutenir-draggable donation-float pointer-events-auto absolute top-[18rem] right-0 z-0 w-10 sm:w-14">
            <img src="<?php echo esc_url(get_theme_file_uri('assets/objets/Star2.png')); ?>" alt=""
                class="soutenir-attraper soutenir-draggable donation-float pointer-events-auto absolute bottom-36 left-[5%] z-0 w-10 sm:w-14">
            <img src="<?php echo esc_url(get_theme_file_uri('assets/objets/Star.png')); ?>" alt=""
                class="soutenir-attraper soutenir-draggable donation-float donation-float-delayed pointer-events-auto absolute right-0 bottom-16 z-0 w-12 sm:w-16">
        </div>

        <?php while (have_posts()) : the_post();
            $post_id = get_the_ID();

            // Catégories
            $raw_cats  = $get_acf('vitrine_categorie', $post_id, []);
            $cat_items = is_array($raw_cats) ? $raw_cats : [$raw_cats];
            $badges    = [];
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

            $v_sous_titre             = $get_acf('vitrine_sous_titre', $post_id);
            $v_event_date             = $get_acf('vitrine_date_evenement', $post_id);
            $v_desc                   = $get_acf('vitrine_description', $post_id);
            $v_contenu                = $get_acf('vitrine_contenu', $post_id);
            $v_contact                = $get_acf('vitrine_contact', $post_id);
            $v_lien                   = $get_acf('vitrine_lien', $post_id);
            $v_newsletter_title       = $get_acf('vitrine_newsletter_title', $post_id, 'La Newsletter, c\'est ici !');
            $v_newsletter_description = $get_acf('vitrine_newsletter_description', $post_id, 'Recevez les nouvelles de la communauté, les rendez-vous à venir et les histoires de chez nous.');
            $mailpoet_form_id         = absint(get_option('efc_mailpoet_form_id', 0));
        ?>
            <!-- Fiche Vitrine locale -->
            <article class="relative z-10 mx-auto w-full max-w-7xl px-4 py-6 sm:px-6 md:py-8">
                <a href="<?php echo esc_url($back_url); ?>"
                    class="vitrine-reveal vitrine-back-link btn-press mb-6 inline-flex items-center gap-2 rounded-full bg-orange px-4 py-2 text-sm font-bold text-white hover:bg-yellow hover:text-black">
                    ← Retour à la vitrine locale
                </a>

                <div class="overflow-hidden rounded-3xl border-[3px] border-black bg-yellow shadow-[0_8px_0_#0f0e0f]">
                    <div class="vitrine-single-layout<?php echo $v_img_url ? ' vitrine-single-layout--with-image' : ''; ?>">
                        <?php if ($v_img_url) : ?>
                            <!-- Image (gauche sur PC, haut sur mobile) -->
                            <figure class="vitrine-reveal group relative m-0 aspect-[16/10] overflow-hidden border-b-[3px] border-black bg-yellow sm:aspect-video lg:aspect-auto lg:h-full lg:min-h-[36rem] lg:self-stretch lg:border-b-0 lg:border-r-[3px]">
                                <img src="<?php echo esc_url($v_img_url); ?>"
                                    alt="<?php echo esc_attr($v_img_alt); ?>"
                                    class="absolute inset-0 h-full w-full object-cover object-center transition-[filter] duration-700 ease-out group-hover:brightness-105"
                                    loading="eager">
                                <figcaption class="absolute bottom-4 left-4 rounded-full border-2 border-black bg-yellow px-4 py-2 font-title text-xs font-black uppercase text-black sm:bottom-7 sm:left-7">
                                    Vitrine locale
                                </figcaption>
                            </figure>
                        <?php endif; ?>

                        <!-- Contenu texte (droite sur PC) -->
                        <div class="flex min-h-[35vh] min-w-0 flex-col p-5 sm:p-6 lg:p-8">
                            <header class="vitrine-reveal mb-5">
                                <div class="mb-4 flex flex-wrap items-center justify-between gap-3">
                                    <span class="font-title text-xs font-black uppercase tracking-widest text-purple">
                                        La Matanie · Communauté
                                    </span>
                                    <time class="text-xs font-semibold text-black/60 sm:text-sm">
                                        <?php echo esc_html($v_event_date ?: get_the_date('j F Y')); ?>
                                    </time>
                                </div>

                                <?php if ($badges) : ?>
                                    <div class="mb-4 flex flex-wrap gap-2">
                                        <?php foreach ($badges as $badge) : ?>
                                            <span class="inline-block rounded-full px-3.5 py-1 text-xs font-bold uppercase tracking-wider <?php echo esc_attr($badge['class']); ?>">
                                                <?php echo esc_html($badge['label']); ?>
                                            </span>
                                        <?php endforeach; ?>
                                    </div>
                                <?php endif; ?>

                                <h1 class="vitrine-title-float mb-3 break-words font-title text-2xl font-black uppercase leading-[0.98] text-black sm:text-3xl lg:text-4xl">
                                    <?php the_title(); ?>
                                </h1>

                                <?php if ($v_sous_titre) : ?>
                                    <p class="mb-4 text-base font-bold text-purple sm:text-lg">
                                        <?php echo esc_html($v_sous_titre); ?>
                                    </p>
                                <?php endif; ?>

                                <?php if ($v_desc) : ?>
                                    <p class="mb-0 text-base font-medium leading-relaxed text-black/85 sm:text-lg">
                                        <?php echo nl2br(esc_html($v_desc)); ?>
                                    </p>
                                <?php endif; ?>
                            </header>

                            <?php if ($v_contenu) : ?>
                                <div class="vitrine-reveal content min-w-0 space-y-3 border-t-2 border-black/10 pt-4 text-sm leading-relaxed text-black/85 sm:text-base">
                                    <?php echo wp_kses_post($v_contenu); ?>
                                </div>
                            <?php elseif (get_the_content()) : ?>
                                <div class="vitrine-reveal content min-w-0 space-y-3 border-t-2 border-black/10 pt-4 text-sm leading-relaxed text-black/85 sm:text-base">
                                    <?php the_content(); ?>
                                </div>
                            <?php endif; ?>

                            <?php if ($v_contact || $v_lien) : ?>
                                <div class="vitrine-reveal mt-auto flex flex-col justify-between gap-4 border-t-2 border-black/10 pt-4 sm:flex-row sm:items-center">
                                    <?php if ($v_contact) : ?>
                                        <div class="min-w-0">
                                            <p class="text-xs font-bold uppercase tracking-wider text-black/55">Contact / Lieu</p>
                                            <p class="mt-1 text-base font-bold text-black"><?php echo esc_html($v_contact); ?></p>
                                        </div>
                                    <?php endif; ?>
                                    <?php if ($v_lien) : ?>
                                        <a href="<?php echo esc_url($v_lien); ?>" target="_blank" rel="noopener noreferrer"
                                            class="btn-press inline-flex w-fit shrink-0 items-center justify-center rounded-full bg-yellow px-6 py-3 text-sm font-bold leading-none text-black hover:bg-orange hover:text-white">
                                            En savoir plus
                                        </a>
                                    <?php endif; ?>
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </article>
        <?php endwhile; ?>

        <!-- Section Infolettre -->
        <section class="vitrine-reveal relative isolate z-10 mx-4 mt-8 mb-10 overflow-hidden rounded-3xl border-[3px] border-black bg-orange px-4 py-8 text-white shadow-[0_8px_0_#0f0e0f] sm:mx-6 sm:px-8 sm:py-10 lg:mx-auto lg:max-w-5xl" aria-labelledby="vitrine-newsletter-title">
            <img src="<?php echo esc_url(get_theme_file_uri('assets/objets/cd.png')); ?>" alt="" aria-hidden="true"
                class="meteo-sun-spin pointer-events-auto absolute top-auto -bottom-8 -left-7 z-0 w-24 transition-[filter] duration-300 hover:brightness-125 sm:-bottom-10 sm:-left-9 sm:w-36 md:-bottom-14 md:-left-12 md:w-56">
            <img src="<?php echo esc_url(get_theme_file_uri('assets/objets/2fleches.png')); ?>" alt="" aria-hidden="true"
                class="donation-float pointer-events-auto absolute top-[18%] right-[7%] z-0 hidden w-14 transition-[filter] duration-300 hover:brightness-125 sm:w-20 md:block md:w-24">
            <img src="<?php echo esc_url(get_theme_file_uri('assets/objets/phone1.png')); ?>" alt="" aria-hidden="true"
                class="donation-float donation-float-delayed pointer-events-auto absolute right-[6%] bottom-3 z-0 hidden w-16 transition-[filter] duration-300 hover:brightness-125 sm:w-24 md:block md:w-28">

            <div class="relative z-10 mx-auto max-w-2xl text-center">
                <h2 id="vitrine-newsletter-title" class="vitrine-title-float vitrine-newsletter-title font-title text-2xl font-black uppercase leading-tight text-purple sm:text-3xl md:text-4xl">
                    <?php echo esc_html($v_newsletter_title); ?>
                </h2>
                <p class="mx-auto mt-3 max-w-lg text-sm font-semibold leading-relaxed text-white/90 sm:text-base">
                    <?php echo nl2br(esc_html($v_newsletter_description)); ?>
                </p>
                <?php if ($mailpoet_form_id && shortcode_exists('mailpoet_form')) : ?>
                    <div class="vitrine-newsletter-form mt-5">
                        <?php echo do_shortcode('[mailpoet_form id="' . $mailpoet_form_id . '"]'); ?>
                    </div>
                <?php else : ?>
                    <a href="mailto:courriel@radiolamatanie.ca?subject=Inscription%20%C3%A0%20l%27infolettre"
                        class="btn-press mt-5 inline-flex min-h-11 items-center justify-center rounded-full border-2 border-black bg-yellow px-6 py-2.5 font-title text-sm font-black text-black no-underline transition-colors duration-300 hover:bg-purple hover:text-white">
                        S'inscrire à l'infolettre
                    </a>
                <?php endif; ?>
            </div>
        </section>
    </main>
</div>

<?php get_footer(); ?>