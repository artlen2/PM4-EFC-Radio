<?php
/*
 * Single — Concours
 */
get_header();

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

// Trouve automatiquement la page qui utilise template-concours.php
$concours_pages = get_pages([
    'meta_key'    => '_wp_page_template',
    'meta_value'  => 'template-concours.php',
    'number'      => 1,
    'post_status' => 'publish',
]);
$url_concours = !empty($concours_pages) ? get_permalink($concours_pages[0]->ID) . '#concours' : home_url('/');
$back_url     = wp_get_referer() ?: $url_concours;
$now_ts       = current_time('timestamp');
?>

<!-- Vague supérieure jaune -->
<svg class="hero-wave relative z-10 -mt-px -mb-px block h-16 w-full rotate-180 bg-transparent text-yellow md:h-24"
    viewBox="0 0 1440 100" preserveAspectRatio="none" aria-hidden="true">
    <path fill="currentColor"
        d="M0 40 Q 60 0 120 40 T 240 40 T 360 40 T 480 40 T 600 40 T 720 40 T 840 40 T 960 40 T 1080 40 T 1200 40 T 1320 40 T 1440 40 V100 H0 Z" />
</svg>

<main class="overflow-x-clip bg-beige font-sans text-black">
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
            $status_note  = $end_ts ? 'Il reste ' . human_time_diff($now_ts, $end_ts) . ' pour participer' : 'Participez dès maintenant !';
        }

        $has_image = has_post_thumbnail();
    ?>
        <article class="container mx-auto max-w-5xl px-6 py-12 sm:px-10 md:py-16 lg:px-16">

            <a href="<?php echo esc_url($back_url); ?>"
                class="btn-press mb-10 inline-flex items-center gap-2 rounded-full bg-white px-5 py-2 text-sm font-bold text-black hover:bg-yellow">
                ← Retour aux concours
            </a>

            <div class="overflow-hidden rounded-3xl border-[3px] border-black bg-white shadow-[0_8px_0_#0f0e0f]">
                <div class="flex flex-col">

                    <?php if ($has_image) : ?>
                        <figure class="relative m-0 aspect-[4/3] overflow-hidden border-b-[3px] border-black bg-yellow sm:aspect-[16/9] lg:aspect-[21/9]">
                            <?php the_post_thumbnail('large', [
                                'class'   => 'absolute inset-0 !h-full !w-full max-w-none object-cover object-[center_30%]',
                                'loading' => 'eager',
                            ]); ?>
                            <span class="absolute top-5 left-5 rounded-full border-2 border-black px-4 py-1.5 font-title text-xs font-black uppercase tracking-wider <?php echo esc_attr($status_class); ?>">
                                <?php echo esc_html($status_label); ?>
                            </span>
                        </figure>
                    <?php endif; ?>

                    <div class="flex min-w-0 flex-col gap-10 p-8 sm:p-12 lg:p-16">
                        <header>
                            <div class="mb-5 flex flex-wrap items-center gap-3">
                                <span class="font-title text-xs font-black uppercase tracking-widest text-purple">
                                    Concours · EFC Radio
                                </span>
                                <?php if (!$has_image) : ?>
                                    <span class="rounded-full px-3.5 py-1 text-xs font-bold uppercase tracking-wider <?php echo esc_attr($status_class); ?>">
                                        <?php echo esc_html($status_label); ?>
                                    </span>
                                <?php endif; ?>
                            </div>

                            <h1 class="break-words font-title text-3xl font-black uppercase leading-[1.08] tracking-wide text-orange sm:text-4xl xl:text-[2.75rem]">
                                <?php the_title(); ?>
                            </h1>

                            <p class="mt-4 text-sm font-bold text-black/70 sm:text-base">
                                <?php echo esc_html($status_note); ?>
                            </p>
                        </header>

                        <?php if ($start_dt || $end_dt) : ?>
                            <dl class="grid grid-cols-1 gap-5 sm:grid-cols-2">
                                <?php if ($start_dt) : ?>
                                    <div class="rounded-2xl border-2 border-black bg-beige px-5 py-4">
                                        <dt class="text-xs font-bold uppercase tracking-wider text-black/55">Début</dt>
                                        <dd class="mt-1 font-title text-base font-black text-black sm:text-lg">
                                            <?php echo esc_html(wp_date('j F Y', $start_ts)); ?>
                                            <span class="block text-sm font-bold text-black/60"><?php echo esc_html(wp_date('H\hi', $start_ts)); ?></span>
                                        </dd>
                                    </div>
                                <?php endif; ?>
                                <?php if ($end_dt) : ?>
                                    <div class="rounded-2xl border-2 border-black bg-yellow px-5 py-4<?php echo $start_dt ? '' : ' sm:col-span-2'; ?>">
                                        <dt class="text-xs font-bold uppercase tracking-wider text-black/55">Fin</dt>
                                        <dd class="mt-1 font-title text-base font-black text-purple sm:text-lg">
                                            <?php echo esc_html(wp_date('j F Y', $end_ts)); ?>
                                            <span class="block text-sm font-bold text-black/60"><?php echo esc_html(wp_date('H\hi', $end_ts)); ?></span>
                                        </dd>
                                    </div>
                                <?php endif; ?>
                            </dl>
                        <?php endif; ?>

                        <?php if (get_the_content()) : ?>
                            <div class="content min-w-0 space-y-6 border-t-2 border-black/10 pt-10 text-base leading-[1.75] text-black/85 sm:text-lg">
                                <?php the_content(); ?>
                            </div>
                        <?php endif; ?>
                    </div>

                </div>
            </div>

        </article>
    <?php endwhile; ?>
</main>

<!-- Vague inférieure beige -->
<svg class="hero-wave -mt-px -mb-px block h-16 w-full rotate-180 bg-transparent text-beige md:h-24"
    viewBox="0 0 1440 100" preserveAspectRatio="none" aria-hidden="true">
    <path fill="currentColor"
        d="M0 40 Q 60 0 120 40 T 240 40 T 360 40 T 480 40 T 600 40 T 720 40 T 840 40 T 960 40 T 1080 40 T 1200 40 T 1320 40 T 1440 40 V100 H0 Z" />
</svg>

<?php get_footer(); ?>