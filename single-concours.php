<?php
/*
 * Single — Concours
 */
get_header();

// Convertit une date SCF en DateTimeImmutable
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

// Trouve automatiquement la page Communauté (avec ou sans sous-dossier templates/)
$concours_pages = get_pages([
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
$url_communaute = !empty($concours_pages) ? get_permalink($concours_pages[0]->ID) : home_url('/');
$url_concours   = $url_communaute . '#concours';
$back_url       = wp_get_referer() ?: $url_concours;
$now_ts         = current_time('timestamp');
?>

<!-- Fond quadrillé beige/orange -->
<div class="bg-beige bg-[linear-gradient(to_right,rgba(255,134,0,0.16)_1px,transparent_1px),linear-gradient(to_bottom,rgba(255,134,0,0.16)_1px,transparent_1px)] bg-[size:2.75rem_2.75rem]">
    <!-- Vague supérieure jaune -->
    <svg class="hero-wave relative z-10 -mt-px -mb-px block h-16 w-full rotate-180 bg-transparent text-yellow md:h-24"
        viewBox="0 0 1440 100" preserveAspectRatio="none" aria-hidden="true">
        <path fill="currentColor"
            d="M0 40 Q 60 0 120 40 T 240 40 T 360 40 T 480 40 T 600 40 T 720 40 T 840 40 T 960 40 T 1080 40 T 1200 40 T 1320 40 T 1440 40 V100 H0 Z" />
    </svg>

    <main class="relative isolate overflow-x-clip bg-transparent pb-16 font-sans text-black md:pb-24">
        <!-- Étoiles décoratives (tablette & PC) -->
        <div class="pointer-events-none absolute inset-0 z-0 hidden overflow-hidden md:block" aria-hidden="true">
            <img src="<?php echo esc_url(get_theme_file_uri('assets/objets/Star2.png')); ?>" alt=""
                class="donation-float absolute top-24 left-[1.5%] w-12 sm:w-16">
            <img src="<?php echo esc_url(get_theme_file_uri('assets/objets/Star.png')); ?>" alt=""
                class="donation-float donation-float-delayed absolute top-[22rem] right-[1%] w-14 sm:w-20">
            <img src="<?php echo esc_url(get_theme_file_uri('assets/objets/Star5.png')); ?>" alt=""
                class="donation-float absolute bottom-32 left-[3%] w-14 sm:w-18">
        </div>

        <?php while (have_posts()) : the_post();
            $start_raw = function_exists('get_field') ? get_field('concours_date_time_start') : '';
            $end_raw   = function_exists('get_field') ? get_field('concours_date_time_end') : '';
            $start_dt  = $parse_scf_datetime($start_raw);
            $end_dt    = $parse_scf_datetime($end_raw);

            $start_ts = $start_dt ? $start_dt->getTimestamp() : 0;
            $end_ts   = $end_dt ? $end_dt->getTimestamp() : 0;

            $is_upcoming = $start_ts && $now_ts < $start_ts;
            $is_ended    = $end_ts && $now_ts > $end_ts;

            if ($is_ended) {
                $status_label = 'Terminé';
                $status_class = 'bg-black text-white';
                $status_note  = 'Ce concours est terminé. Merci à toutes les personnes qui ont participé !';
            } elseif ($is_upcoming) {
                $status_label = 'À venir';
                $status_class = 'bg-violet text-white';
                $status_note  = 'Débute dans ' . human_time_diff($now_ts, $start_ts);
            } else {
                $status_label = 'En cours';
                $status_class = 'bg-orange text-white';
                $status_note  = $end_ts ? 'Il reste ' . human_time_diff($now_ts, $end_ts) . ' pour participer !' : 'Participez dès maintenant !';
            }

            $has_image = has_post_thumbnail();
        ?>
            <!-- Fiche principale du concours -->
            <article class="relative z-10 mx-auto w-full max-w-7xl px-4 py-6 sm:px-6 md:py-10">
                <a href="<?php echo esc_url($back_url); ?>"
                    class="btn-press mb-6 inline-flex items-center gap-2 rounded-full bg-orange px-5 py-2.5 text-sm font-bold text-white no-underline hover:bg-yellow hover:text-black">
                    ← Retour aux concours
                </a>

                <div class="grid grid-cols-1 items-start gap-8 lg:gap-10 <?php echo $has_image ? 'lg:grid-cols-[minmax(0,1.05fr)_minmax(0,0.95fr)]' : ''; ?>">
                    <?php if ($has_image) : ?>
                        <!-- Visuel séparé sans rognage (haut sur mobile, droite sur PC) -->
                        <figure class="order-1 m-0 overflow-hidden rounded-3xl border-[3px] border-black bg-white shadow-[0_8px_0_#0f0e0f] lg:order-2">
                            <div class="relative">
                                <?php the_post_thumbnail('large', [
                                    'class'   => 'block h-auto w-full',
                                    'loading' => 'eager',
                                ]); ?>
                                <span class="absolute top-4 left-4 rounded-full border-2 border-black px-4 py-1.5 font-title text-xs font-black uppercase tracking-wider shadow-sm <?php echo esc_attr($status_class); ?>">
                                    <?php echo esc_html($status_label); ?>
                                </span>
                            </div>
                        </figure>
                    <?php endif; ?>

                    <!-- Carte d'informations (bas sur mobile, gauche sur PC) -->
                    <div class="order-2 min-w-0 rounded-3xl border-[3px] border-black bg-yellow p-5 shadow-[0_8px_0_#0f0e0f] sm:p-7 lg:order-1 lg:p-9">
                        <header class="mb-6">
                            <div class="mb-4 flex flex-wrap items-center justify-between gap-3">
                                <span class="font-title text-xs font-black uppercase tracking-widest text-purple">
                                    Concours · 88,5 FM
                                </span>
                                <?php if (!$has_image) : ?>
                                    <span class="rounded-full border-2 border-black px-3.5 py-1 text-xs font-black uppercase tracking-wider <?php echo esc_attr($status_class); ?>">
                                        <?php echo esc_html($status_label); ?>
                                    </span>
                                <?php endif; ?>
                            </div>

                            <h1 class="vitrine-title-float mb-3 break-words font-title text-2xl font-black uppercase leading-[1.02] text-black sm:text-3xl lg:text-4xl">
                                <?php the_title(); ?>
                            </h1>

                            <p class="inline-flex rounded-full border-2 border-black bg-white px-4 py-1.5 text-xs font-extrabold text-purple sm:text-sm">
                                <?php echo esc_html($status_note); ?>
                            </p>
                        </header>

                        <?php if ($start_dt || $end_dt) : ?>
                            <!-- Dates de début et de fin -->
                            <dl class="mb-6 grid grid-cols-1 gap-3 sm:grid-cols-2">
                                <?php if ($start_dt) : ?>
                                    <div class="rounded-2xl border-2 border-black bg-beige px-4 py-3">
                                        <dt class="text-[11px] font-extrabold uppercase tracking-wider text-black/60">Début</dt>
                                        <dd class="mt-0.5 font-title text-base font-black text-black">
                                            <?php echo esc_html(wp_date('j F Y', $start_ts)); ?>
                                            <span class="block text-xs font-bold text-black/65"><?php echo esc_html(wp_date('H\hi', $start_ts)); ?></span>
                                        </dd>
                                    </div>
                                <?php endif; ?>
                                <?php if ($end_dt) : ?>
                                    <div class="rounded-2xl border-2 border-black bg-white px-4 py-3<?php echo $start_dt ? '' : ' sm:col-span-2'; ?>">
                                        <dt class="text-[11px] font-extrabold uppercase tracking-wider text-black/60">Fin</dt>
                                        <dd class="mt-0.5 font-title text-base font-black text-purple">
                                            <?php echo esc_html(wp_date('j F Y', $end_ts)); ?>
                                            <span class="block text-xs font-bold text-black/65"><?php echo esc_html(wp_date('H\hi', $end_ts)); ?></span>
                                        </dd>
                                    </div>
                                <?php endif; ?>
                            </dl>
                        <?php endif; ?>

                        <?php if (get_the_content()) : ?>
                            <div class="content min-w-0 space-y-3 border-t-2 border-black/15 pt-5 text-sm leading-relaxed text-black/90 sm:text-base [&_a]:font-bold [&_a]:text-purple [&_a]:underline [&_li]:my-1 [&_ul]:list-disc [&_ul]:pl-5">
                                <?php the_content(); ?>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            </article>
        <?php endwhile; ?>

        <!-- Bandeau CTA bas de page -->
        <section class="relative isolate z-10 mx-4 mt-4 mb-6 overflow-hidden rounded-3xl border-[3px] border-black bg-purple px-5 py-8 text-white shadow-[0_8px_0_#0f0e0f] sm:mx-6 sm:px-8 sm:py-10 lg:mx-auto lg:max-w-5xl" aria-labelledby="concours-cta-title">
            <img src="<?php echo esc_url(get_theme_file_uri('assets/objets/Personnage2.png')); ?>" alt="" aria-hidden="true"
                class="donation-float pointer-events-none absolute -bottom-4 -left-4 z-0 hidden w-32 sm:block md:w-40">
            <img src="<?php echo esc_url(get_theme_file_uri('assets/objets/Star5.png')); ?>" alt="" aria-hidden="true"
                class="meteo-sun-spin pointer-events-none absolute -top-6 -right-6 z-0 w-24 opacity-90 sm:w-32">

            <div class="relative z-10 mx-auto max-w-2xl text-center">
                <h2 id="concours-cta-title" class="font-title text-2xl font-black uppercase leading-tight text-yellow sm:text-3xl md:text-4xl">
                    Envie de jouer encore plus ?
                </h2>
                <p class="mx-auto mt-3 max-w-lg text-sm font-semibold leading-relaxed text-beige sm:text-base">
                    Découvrez nos autres concours en ondes et procurez-vous vos cartes pour le prochain Radio Bingo de La Matanie !
                </p>
                <div class="mt-6 flex flex-wrap items-center justify-center gap-3">
                    <a href="<?php echo esc_url($url_concours); ?>"
                        class="btn-press inline-flex min-h-11 items-center justify-center rounded-full bg-yellow px-6 py-2.5 font-title text-sm font-black text-black no-underline hover:bg-orange hover:text-white">
                        Tous les concours
                    </a>
                    <a href="<?php echo esc_url($url_communaute . '#radio-bingo'); ?>"
                        class="btn-press inline-flex min-h-11 items-center justify-center rounded-full bg-white px-6 py-2.5 font-title text-sm font-black text-black no-underline hover:bg-orange hover:text-white">
                        Voir Radio Bingo
                    </a>
                </div>
            </div>
        </section>
    </main>
</div>

<?php get_footer(); ?>