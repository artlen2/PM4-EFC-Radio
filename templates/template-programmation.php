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
$project_copy = [
    'heading' => function_exists('get_field') ? (get_field('programme_project_heading') ?: 'T’as un projet ?') : 'T’as un projet ?',
    'description' => function_exists('get_field') ? (get_field('programme_project_description') ?: 'Une idée d’émission, une chronique, un événement à faire connaître ou l’envie de devenir bénévole ? La radio, c’est aussi la tienne. Remplis le formulaire et notre équipe te recontactera pour en jaser.') : 'Une idée d’émission, une chronique, un événement à faire connaître ou l’envie de devenir bénévole ? La radio, c’est aussi la tienne. Remplis le formulaire et notre équipe te recontactera pour en jaser.',
    'form_heading' => function_exists('get_field') ? (get_field('programme_project_form_heading') ?: 'Dépose ton projet') : 'Dépose ton projet',
    'name_label' => function_exists('get_field') ? (get_field('programme_project_name_label') ?: 'Nom') : 'Nom',
    'title_label' => function_exists('get_field') ? (get_field('programme_project_title_label') ?: 'Titre du projet') : 'Titre du projet',
    'message_label' => function_exists('get_field') ? (get_field('programme_project_message_label') ?: 'Description') : 'Description',
    'email_label' => function_exists('get_field') ? (get_field('programme_project_email_label') ?: 'Courriel') : 'Courriel',
    'phone_label' => function_exists('get_field') ? (get_field('programme_project_phone_label') ?: 'Téléphone (facultatif)') : 'Téléphone (facultatif)',
    'submit_label' => function_exists('get_field') ? (get_field('programme_project_submit_label') ?: 'Envoyer') : 'Envoyer',
    'success_message' => function_exists('get_field') ? (get_field('programme_project_success_message') ?: 'Merci ! Ton projet a bien été envoyé.') : 'Merci ! Ton projet a bien été envoyé.',
    'error_message' => function_exists('get_field') ? (get_field('programme_project_error_message') ?: 'L’envoi a échoué. Réessaie plus tard.') : 'L’envoi a échoué. Réessaie plus tard.',
    'invalid_message' => function_exists('get_field') ? (get_field('programme_project_invalid_message') ?: 'Vérifie les champs du formulaire et réessaie.') : 'Vérifie les champs du formulaire et réessaie.',
    'security_message' => function_exists('get_field') ? (get_field('programme_project_security_message') ?: 'Le formulaire a expiré. Recharge la page et réessaie.') : 'Le formulaire a expiré. Recharge la page et réessaie.',
];
?>

<!-- la vague reste en haut avant le titre -->
<svg class="hero-wave programme-hero-wave -mb-px -mt-px block h-16 w-full rotate-180 bg-black text-yellow md:h-24"
    viewBox="0 0 1440 100" preserveAspectRatio="none" aria-hidden="true">
    <path fill="currentColor"
        d="M0 40 Q60 0 120 40 T240 40 T360 40 T480 40 T600 40 T720 40 T840 40 T960 40 T1080 40 T1200 40 T1320 40 T1440 40 V100 H0 Z" />
</svg>

<main class="programme-page overflow-x-clip bg-beige text-black">
    <section class="programme-hero relative bg-black px-4 pt-10 pb-8 text-white sm:px-6 md:pt-14 md:pb-10 lg:px-8">
        <div class="programme-hero__glows" aria-hidden="true">
            <span class="programme-hero__glow programme-hero__glow--violet"></span>
            <span class="programme-hero__glow programme-hero__glow--orange"></span>
            <span class="programme-hero__glow programme-hero__glow--yellow"></span>
        </div>
        <button type="button" class="programme-hero__mascot" aria-label="Faire sauter le personnage">
            <img class="programme-hero__mascot-image"
                src="<?php echo esc_url(get_theme_file_uri('assets/objets/Personnage.png')); ?>"
                alt="" aria-hidden="true">
            <span class="programme-hero__note programme-hero__note--one" aria-hidden="true">♪</span>
            <span class="programme-hero__note programme-hero__note--two" aria-hidden="true">♫</span>
            <span class="programme-hero__note programme-hero__note--three" aria-hidden="true">♪</span>
        </button>
        <div class="programme-hero__content mx-auto max-w-6xl">
            <!-- en gros str_split transforme programmation en tableau de lettres >https://www.php.net/manual/fr/function.str-split.php -->
            <!-- foreach prend les lettres une par une et le php met la lettre actuelle dans $letter >https://www.php.net/manual/fr/control-structures.foreach.php -->
            <!-- esc_attr et esc_html securisent la lettre et les spans activent les animations >https://developer.wordpress.org/apis/security/escaping/ -->
            <h1 class="programme-heading font-title text-[clamp(2.7rem,7vw,5rem)] font-black uppercase leading-none text-violet" programme-title-spotlight>
                Programmation
            </h1>
            <p class="mt-4 max-w-2xl text-base font-bold text-white/75 sm:text-lg">
                Lorem ipsum dolor sit amet, consectetur adipiscing elit. Nam vestibulum nisl sit amet elit scelerisque, et ornare erat mattis. Proin tempor tortor eget luctus ullamcorper.
            </p>
        </div>
    </section>

    <svg class="-mb-px block h-12 w-full bg-beige text-black md:h-16" viewBox="0 0 1440 100"
        preserveAspectRatio="none" aria-hidden="true">
        <path fill="currentColor"
            d="M0 40 Q60 0 120 40 T240 40 T360 40 T480 40 T600 40 T720 40 T840 40 T960 40 T1080 40 T1200 40 T1320 40 T1440 40 V0 H0 Z" />
    </svg>

    <section class="relative z-10 px-4 pt-8 pb-20 sm:px-6 md:pt-10 md:pb-28 lg:px-8" aria-label="Grille de programmation">
        <div class="programme-floating-art absolute inset-0 z-0" aria-hidden="true">
            <img src="<?php echo esc_url(get_theme_file_uri('assets/objets/Ellipse9.png')); ?>" alt=""
                class="soutenir-attraper soutenir-draggable donation-float pointer-events-auto absolute left-[1%] top-12 z-0 w-40 sm:w-56 md:w-64">
            <img src="<?php echo esc_url(get_theme_file_uri('assets/objets/Star2.png')); ?>" alt=""
                class="soutenir-attraper soutenir-draggable donation-float donation-float-delayed pointer-events-auto absolute right-[3%] top-[34rem] z-0 w-28 sm:w-36">
            <img src="<?php echo esc_url(get_theme_file_uri('assets/objets/Star5.png')); ?>" alt=""
                class="soutenir-attraper soutenir-draggable donation-float pointer-events-auto absolute left-[2%] top-[58rem] z-0 w-28 sm:w-36 md:w-40">
            <img src="<?php echo esc_url(get_theme_file_uri('assets/objets/Star3.png')); ?>" alt=""
                class="soutenir-attraper soutenir-draggable donation-float pointer-events-auto absolute right-[2%] top-[82rem] z-0 w-28 sm:w-36 md:w-40">
            <img src="<?php echo esc_url(get_theme_file_uri('assets/objets/Star5.png')); ?>" alt=""
                class="soutenir-attraper soutenir-draggable donation-float donation-float-delayed pointer-events-auto absolute left-[4%] top-[108rem] z-0 w-28 sm:w-36 md:w-40">
            <img src="<?php echo esc_url(get_theme_file_uri('assets/objets/Star2.png')); ?>" alt=""
                class="soutenir-attraper soutenir-draggable donation-float pointer-events-auto absolute right-[4%] top-[130rem] z-0 w-28 sm:w-36">
            <img src="<?php echo esc_url(get_theme_file_uri('assets/objets/Star3.png')); ?>" alt=""
                class="soutenir-attraper soutenir-draggable donation-float donation-float-delayed pointer-events-auto absolute left-[2%] top-[158rem] z-0 w-28 sm:w-36 md:w-40">
        </div>

        <!-- les objets decoratifs restent dans les marges pour laisser les cards lisibles -->
        <div class="programme-side-art z-20" aria-hidden="true">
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
                        $side = $card_index % 2 === 0 ? 'left' : 'right';
                        $card_index++;
                        ?>
                        <article class="programme-card programme-card--<?php echo esc_attr($side); ?> programme-card--theme-<?php echo esc_attr((string) $theme); ?>"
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

    <svg class="-mb-px block h-12 w-full bg-violet text-beige md:h-16" viewBox="0 0 1440 100"
        preserveAspectRatio="none" aria-hidden="true">
        <path fill="currentColor"
            d="M0 40 Q60 0 120 40 T240 40 T360 40 T480 40 T600 40 T720 40 T840 40 T960 40 T1080 40 T1200 40 T1320 40 T1440 40 V0 H0 Z" />
    </svg>

    <?php
    $soutenir_url = function_exists('efc_get_template_page_url')
        ? efc_get_template_page_url('templates/template-soutenir.php', '/soutenir/')
        : home_url('/soutenir/');
    $projet_form_url = 'https://forms.gle/VZBdBTL92RdwpJyHA';
    ?>

    <section id="depot-projet" class="relative isolate overflow-hidden bg-violet px-5 py-16 text-white sm:px-8 md:py-20" aria-labelledby="depot-projet-title">
        <div class="programme-project-art pointer-events-none absolute inset-0 z-0" aria-hidden="true">
            <img src="<?php echo esc_url(get_theme_file_uri('assets/objets/megaphone23.png')); ?>" alt="" data-programme-megaphone
                class="programme-project-megaphone">
            <img src="<?php echo esc_url(get_theme_file_uri('assets/objets/Star5.png')); ?>" alt=""
                class="soutenir-attraper soutenir-draggable donation-float pointer-events-auto absolute left-[8%] top-[8%] z-0 w-28 sm:w-36">
            <img src="<?php echo esc_url(get_theme_file_uri('assets/objets/Star2.png')); ?>" alt=""
                class="soutenir-attraper soutenir-draggable donation-float donation-float-delayed pointer-events-auto absolute right-[10%] top-[24%] z-0 w-28 sm:w-36">
            <img src="<?php echo esc_url(get_theme_file_uri('assets/objets/Ellipse9.png')); ?>" alt=""
                class="soutenir-attraper soutenir-draggable donation-float pointer-events-auto absolute right-[6%] bottom-[3%] z-0 w-40 sm:w-56 md:w-64">
            <img src="<?php echo esc_url(get_theme_file_uri('assets/objets/Star3.png')); ?>" alt=""
                class="soutenir-attraper soutenir-draggable donation-float donation-float-delayed pointer-events-auto absolute left-[38%] bottom-[12%] z-0 w-28 sm:w-36 md:w-40">
        </div>

        <div class="relative z-10 mx-auto grid w-full max-w-6xl items-center gap-10 md:grid-cols-[minmax(0,0.9fr)_minmax(24rem,1.1fr)] md:gap-16">
            <div class="relative z-10">
                <h2 id="depot-projet-title" class="font-title text-4xl font-black uppercase text-yellow sm:text-5xl md:text-6xl">
                    Déposez un projet d’émission
                </h2>
                <p class="mt-4 max-w-lg text-base font-semibold leading-relaxed text-white/90 sm:text-lg">
                    Une idée d’émission, une chronique ou un événement à faire connaître? La radio, c’est aussi la tienne!
                </p>
            </div>

            <div class="btn-press relative z-10 rounded-[1.75rem] bg-white p-6 text-black sm:p-8">
                <span class="inline-flex rounded-full bg-purple px-4 py-1 text-xs font-black uppercase tracking-wider text-white">
                    Projet d’émission
                </span>
                <h3 class="mt-4 font-title text-2xl font-black uppercase text-black sm:text-3xl">
                    En remplissant ce formulaire
                </h3>
                <p class="mt-3 text-base leading-relaxed text-black/80">
                    Présentez-nous votre concept d’émission ou de chronique en quelques minutes via notre formulaire en ligne.
                </p>

                <div class="mt-5 rounded-2xl border-2 border-black bg-beige p-4 text-sm font-bold text-black">
                    Seuls les membres pourront réaliser un projet d’émission.
                    <a href="<?php echo esc_url($soutenir_url . '#member-title'); ?>" class="ml-1 underline hover:text-orange">
                        Devenir membre →
                    </a>
                </div>

                <a href="<?php echo esc_url($projet_form_url); ?>"
                    target="_blank" rel="noopener noreferrer"
                    class="btn-press mt-6 inline-flex min-h-12 items-center justify-center rounded-full bg-orange px-8 py-3 font-title text-base font-black text-white no-underline hover:bg-yellow hover:text-black">
                    Remplir le formulaire ↗
                </a>
            </div>
        </div>
    </section>

    <svg class="block h-12 w-full bg-violet text-beige md:h-16" viewBox="0 0 1440 100"
        preserveAspectRatio="none" aria-hidden="true">
        <path fill="currentColor"
            d="M0 40 Q60 0 120 40 T240 40 T360 40 T480 40 T600 40 T720 40 T840 40 T960 40 T1080 40 T1200 40 T1320 40 T1440 40 V100 H0 Z" />
    </svg>
</main>

<?php get_footer(); ?>