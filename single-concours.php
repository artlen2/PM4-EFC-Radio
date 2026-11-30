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

        $is_upcoming = $start_dt && $now_ts < $start_dt->getTimestamp();
        $is_ended    = $end_dt && $now_ts > $end_dt->getTimestamp();
    ?>
        <article class="container mx-auto px-8 py-12 md:py-16">

            <a href="<?php echo esc_url($back_url); ?>"
                class="btn-press mb-8 inline-flex items-center gap-2 rounded-full bg-white px-5 py-2 text-sm font-bold text-black hover:bg-yellow">
                ← Retour aux concours
            </a>

            <div class="rounded-[2rem] border-[3px] border-black bg-white p-6 shadow-[0_8px_0_#0f0e0f] sm:p-10">

                <div class="mb-4 flex flex-wrap items-center gap-3">
                    <?php if ($is_ended) : ?>
                        <span class="inline-block rounded-full bg-black/15 px-3.5 py-1 text-xs font-bold uppercase tracking-wider text-black">
                            Terminé
                        </span>
                    <?php elseif ($is_upcoming) : ?>
                        <span class="inline-block rounded-full bg-violet px-3.5 py-1 text-xs font-bold uppercase tracking-wider text-white">
                            À venir
                        </span>
                    <?php else : ?>
                        <span class="inline-block rounded-full bg-orange px-3.5 py-1 text-xs font-bold uppercase tracking-wider text-white">
                            En cours
                        </span>
                    <?php endif; ?>

                    <?php if ($start_dt || $end_dt) : ?>
                        <p class="text-xs font-semibold text-black/70 sm:text-sm">
                            <?php if ($start_dt) : ?>
                                Du <?php echo esc_html(wp_date('j F Y · H\hi', $start_dt->getTimestamp())); ?>
                            <?php endif; ?>
                            <?php if ($end_dt) : ?>
                                <?php echo $start_dt ? 'au ' : 'Jusqu’au '; ?>
                                <strong class="text-purple"><?php echo esc_html(wp_date('j F Y · H\hi', $end_dt->getTimestamp())); ?></strong>
                            <?php endif; ?>
                        </p>
                    <?php endif; ?>
                </div>

                <h1 class="mb-6 font-title text-3xl font-black uppercase leading-tight text-orange sm:text-5xl">
                    <?php the_title(); ?>
                </h1>

                <?php if (has_post_thumbnail()) : ?>
                    <figure class="mb-8 overflow-hidden rounded-2xl border-2 border-black/10">
                        <?php the_post_thumbnail('large', [
                            'class'   => 'max-h-[480px] w-full object-cover',
                            'loading' => 'eager',
                        ]); ?>
                    </figure>
                <?php endif; ?>

                <?php if (get_the_content()) : ?>
                    <div class="content space-y-4 text-base leading-relaxed text-black/85 sm:text-lg">
                        <?php the_content(); ?>
                    </div>
                <?php endif; ?>

            </div>

        </article>
    <?php endwhile; ?>
</main>

<?php get_footer(); ?>