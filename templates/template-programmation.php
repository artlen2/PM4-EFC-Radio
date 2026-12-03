<?php
/*
 * Template Name: Programmation
 */
get_header();

$days = [
    'lundi' => 'Lundi',
    'mardi' => 'Mardi',
    'mercredi' => 'Mercredi',
    'jeudi' => 'Jeudi',
    'vendredi' => 'Vendredi',
    'samedi' => 'Samedi',
    'dimanche' => 'Dimanche',
];

$programmes = get_posts([
    'post_type' => 'programme',
    'post_status' => 'publish',
    'posts_per_page' => -1,
    'orderby' => 'menu_order title',
    'order' => 'ASC',
]);

$active_day = 'lundi';
$marquee_text = '';
if (function_exists('get_field')) {
    $marquee_text = get_field('texte_defilant') ?: get_field('programmation_texte_defilant');
}
$marquee_text = trim((string) $marquee_text);
if ($marquee_text === '') {
    $marquee_text = '';
}
?>

<!-- la vague reste en haut avant le titre -->
<svg class="hero-wave -mb-px -mt-px block h-16 w-full rotate-180 bg-white text-yellow md:h-24"
    viewBox="0 0 1440 100" preserveAspectRatio="none" aria-hidden="true">
    <path fill="currentColor"
        d="M0 40 Q60 0 120 40 T240 40 T360 40 T480 40 T600 40 T720 40 T840 40 T960 40 T1080 40 T1200 40 T1320 40 T1440 40 V100 H0 Z" />
</svg>

<main class="programme-page overflow-x-clip bg-beige text-black">
    <section class="programme-hero relative bg-beige px-4 pt-10 pb-8 sm:px-6 md:pt-14 md:pb-10 lg:px-8">
        <div class="mx-auto max-w-6xl">
            <!-- en gros str_split transforme programmation en tableau de lettres >https://www.php.net/manual/fr/function.str-split.php -->
            <!-- foreach prend les lettres une par une et le php met la lettre actuelle dans $letter >https://www.php.net/manual/fr/control-structures.foreach.php -->
            <!-- esc_attr et esc_html securisent la lettre et les spans activent les animations >https://developer.wordpress.org/apis/security/escaping/ -->
            <h1 class="programme-heading programme-titre-spotlight font-title text-[clamp(2.7rem,7vw,5rem)] font-black uppercase leading-none text-orange" aria-label="Programmation">
                <?php foreach (str_split('Programmation') as $letter) : ?><span class="programme-titre-lettre" role="button" tabindex="0" aria-label="Faire rebondir la lettre <?php echo esc_attr($letter); ?>"><?php echo esc_html($letter); ?></span><?php endforeach; ?>
            </h1>
            <p class="mt-4 max-w-2xl text-base font-bold text-black/70 sm:text-lg">
                Lorem ipsum dolor sit amet, consectetur adipiscing elit. Nam vestibulum nisl sit amet elit scelerisque, et ornare erat mattis. Proin tempor tortor eget luctus ullamcorper.
            </p>
        </div>

    </section>

    <!-- le texte de la bande se modifie dans les champs de la page wordpress -->
    <div class="programme-marquee overflow-hidden bg-black py-3 text-orange" aria-label="Radio directe communautaire locale">
        <div class="programme-marquee__track font-title text-sm font-black uppercase tracking-[0.15em] whitespace-nowrap sm:text-base">
            <span><?php echo esc_html($marquee_text); ?>  <?php echo esc_html($marquee_text); ?> </span>
            <span aria-hidden="true"><?php echo esc_html($marquee_text); ?>  <?php echo esc_html($marquee_text); ?> </span>
        </div>
    </div>

    <section class="relative z-10 px-4 pt-8 pb-20 sm:px-6 md:pt-10 md:pb-28 lg:px-8" aria-label="Grille de programmation">
        <!-- les objets decoratifs restent dans les marges pour laisser les cards lisibles -->
        <div class="programme-side-art" aria-hidden="true">
            <img class="programme-side-art__megaphone" src="<?php echo esc_url(get_theme_file_uri('assets/objets/megaphone23.png')); ?>" alt="" loading="lazy">
            <img class="programme-side-art__microphone" src="<?php echo esc_url(get_theme_file_uri('assets/objets/micro.png')); ?>" alt="" loading="lazy">
        </div>

        <div class="relative z-10 mx-auto max-w-6xl">
            <nav class="programme-days mb-9 flex flex-wrap gap-2" aria-label="Choisir un jour">
                <?php foreach ($days as $day_slug => $day_label) : ?>
                    <button type="button"
                        class="programme-day<?php echo $day_slug === $active_day ? ' is-active' : ''; ?>"
                        data-programme-day="<?php echo esc_attr($day_slug); ?>"
                        aria-pressed="<?php echo $day_slug === $active_day ? 'true' : 'false'; ?>">
                        <?php echo esc_html($day_label); ?>
                    </button>
                <?php endforeach; ?>
            </nav>

            <div class="programme-timeline relative">
                <?php if ($programmes) : ?>
                    <?php $card_index = 0; ?>
                    <?php foreach ($programmes as $programme) : ?>
                        <?php
                        $programme_days = function_exists('efc_get_programme_days')
                            ? efc_get_programme_days($programme->ID)
                            : [];
                        $title = function_exists('get_field') ? (get_field('title', $programme->ID) ?: get_the_title($programme)) : get_the_title($programme);
                        $time_start = function_exists('get_field') ? (get_field('time_start', $programme->ID) ?: get_field('heure_debut', $programme->ID)) : '';
                        $time_end = function_exists('get_field') ? (get_field('time_end', $programme->ID) ?: get_field('heure_fin', $programme->ID)) : '';
                        $image = function_exists('get_field') ? get_field('image', $programme->ID) : null;
                        $description = function_exists('get_field') ? get_field('description', $programme->ID) : '';
                        $description = wp_strip_all_tags($description ?: get_the_excerpt($programme));
                        $description = wp_trim_words($description, 24, '…');
                        $image_url = '';
                        $image_alt = get_the_title($programme);
                        if (is_array($image)) {
                            $image_url = $image['url'] ?? '';
                            $image_alt = $image['alt'] ?: $image_alt;
                        } elseif (is_numeric($image)) {
                            $image_url = wp_get_attachment_image_url(absint($image), 'large') ?: '';
                        } elseif (is_string($image)) {
                            $image_url = $image;
                        }
                        if (!$image_url && has_post_thumbnail($programme)) {
                            $image_url = get_the_post_thumbnail_url($programme, 'large') ?: '';
                        }
                        $theme = $card_index % 3;
                        $card_index++;
                        ?>
                        <article class="programme-card programme-card--theme-<?php echo esc_attr((string) $theme); ?>"
                            data-programme-days="<?php echo esc_attr(implode(' ', $programme_days)); ?>">
                            <div class="programme-card__content">
                                <h2><?php echo esc_html($title); ?></h2>
                                <?php if ($time_start || $time_end) : ?>
                                    <p class="programme-card__schedule">
                                        <?php echo esc_html($time_start); ?><?php echo ($time_start && $time_end) ? ' - ' : ''; ?><?php echo esc_html($time_end); ?>
                                    </p>
                                <?php endif; ?>
                                <?php if ($description) : ?>
                                    <p class="programme-card__description"><?php echo esc_html($description); ?></p>
                                <?php endif; ?>
                                <a class="programme-card__button" href="<?php echo esc_url(get_permalink($programme)); ?>">Voir plus</a>
                            </div>

                            <aside class="programme-card__news" aria-label="<?php echo esc_attr($title); ?>">
                                <?php if ($image_url) : ?>
                                    <img src="<?php echo esc_url($image_url); ?>" alt="<?php echo esc_attr($image_alt); ?>" loading="lazy">
                                <?php endif; ?>
                            </aside>
                        </article>
                    <?php endforeach; ?>

                    <p class="programme-empty-state" hidden>Aucune émission prévue pour cette journée.</p>
                <?php else : ?>
                    <p class="programme-empty-state">Aucune émission n'est programmée pour le moment.</p>
                <?php endif; ?>
            </div>
        </div>
    </section>
</main>

<?php get_footer(); ?>
