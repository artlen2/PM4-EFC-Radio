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
        <div class="mx-auto max-w-6xl">
            <!-- en gros str_split transforme programmation en tableau de lettres >https://www.php.net/manual/fr/function.str-split.php -->
            <!-- foreach prend les lettres une par une et le php met la lettre actuelle dans $letter >https://www.php.net/manual/fr/control-structures.foreach.php -->
            <!-- esc_attr et esc_html securisent la lettre et les spans activent les animations >https://developer.wordpress.org/apis/security/escaping/ -->
            <h1 class="programme-heading programme-titre-spotlight font-title text-[clamp(2.7rem,7vw,5rem)] font-black uppercase leading-none text-violet" aria-label="Programmation">
                <?php foreach (str_split('Programmation') as $letter) : ?><span class="programme-titre-lettre" role="button" tabindex="0" aria-label="Faire rebondir la lettre <?php echo esc_attr($letter); ?>"><?php echo esc_html($letter); ?></span><?php endforeach; ?>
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
            <img src="<?php echo esc_url(get_theme_file_uri('assets/objets/Ellipse9.png')); ?>" alt="" data-soutenir-draggable
                class="soutenir-draggable donation-float pointer-events-auto absolute left-[3%] top-12 z-0 w-32 sm:left-[7%] sm:w-44 md:w-56">
            <img src="<?php echo esc_url(get_theme_file_uri('assets/objets/Ellipse10.png')); ?>" alt="" data-soutenir-draggable
                class="soutenir-draggable donation-float donation-float-delayed pointer-events-auto absolute right-[2%] top-[28rem] z-0 w-36 sm:right-[6%] sm:w-48 md:w-60">
            <img src="<?php echo esc_url(get_theme_file_uri('assets/objets/Star2.png')); ?>" alt="" data-soutenir-draggable
                class="soutenir-draggable donation-float donation-float-delayed pointer-events-auto absolute right-[12%] top-24 z-0 w-14 sm:right-[16%] sm:w-20">
            <img src="<?php echo esc_url(get_theme_file_uri('assets/objets/Star5.png')); ?>" alt="" data-soutenir-draggable
                class="soutenir-draggable donation-float pointer-events-auto absolute left-[5%] top-[52rem] z-0 w-20 sm:left-[10%] sm:w-28">
            <img src="<?php echo esc_url(get_theme_file_uri('assets/objets/Star.png')); ?>" alt="" data-soutenir-draggable
                class="soutenir-draggable donation-float donation-float-delayed pointer-events-auto absolute right-[8%] top-[38rem] z-0 w-14 sm:w-20">
            <img src="<?php echo esc_url(get_theme_file_uri('assets/objets/Star3.png')); ?>" alt="" data-soutenir-draggable
                class="soutenir-draggable donation-float pointer-events-auto absolute left-[14%] top-[84rem] z-0 w-16 sm:left-[18%] sm:w-24">
            <img src="<?php echo esc_url(get_theme_file_uri('assets/objets/Star5.png')); ?>" alt="" data-soutenir-draggable
                class="soutenir-draggable donation-float donation-float-delayed pointer-events-auto absolute right-[14%] top-[68rem] z-0 w-16 sm:right-[18%] sm:w-24">
            <img src="<?php echo esc_url(get_theme_file_uri('assets/objets/Star2.png')); ?>" alt="" data-soutenir-draggable
                class="soutenir-draggable donation-float pointer-events-auto absolute right-[4%] top-[104rem] z-0 w-14 sm:right-[8%] sm:w-20">
            <img src="<?php echo esc_url(get_theme_file_uri('assets/objets/Star.png')); ?>" alt="" data-soutenir-draggable
                class="soutenir-draggable donation-float donation-float-delayed pointer-events-auto absolute bottom-24 left-[5%] z-0 w-14 sm:left-[10%] sm:w-20">
            <img src="<?php echo esc_url(get_theme_file_uri('assets/objets/Star3.png')); ?>" alt="" data-soutenir-draggable
                class="soutenir-draggable donation-float donation-float-delayed pointer-events-auto absolute left-[2%] top-[122rem] z-0 w-16 sm:left-[6%] sm:w-24">
            <img src="<?php echo esc_url(get_theme_file_uri('assets/objets/Ellipse9.png')); ?>" alt="" data-soutenir-draggable
                class="soutenir-draggable donation-float pointer-events-auto absolute right-[3%] top-[138rem] z-0 w-32 sm:right-[8%] sm:w-48">
        </div>

        <!-- les objets decoratifs restent dans les marges pour laisser les cards lisibles -->
        <div class="programme-side-art z-20" aria-hidden="true">
            <img class="programme-side-art__megaphone soutenir-draggable donation-float" data-soutenir-draggable src="<?php echo esc_url(get_theme_file_uri('assets/objets/megaphone23.png')); ?>" alt="" loading="lazy">
            <img class="programme-side-art__microphone soutenir-draggable donation-float donation-float-delayed" data-soutenir-draggable src="<?php echo esc_url(get_theme_file_uri('assets/objets/micro.png')); ?>" alt="" loading="lazy">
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

    <section id="depot-projet" class="relative isolate overflow-hidden bg-violet px-5 py-16 text-white sm:px-8 md:py-20" aria-labelledby="depot-projet-title">
        <div class="programme-project-art pointer-events-none absolute inset-0 z-0" aria-hidden="true">
            <img src="<?php echo esc_url(get_theme_file_uri('assets/objets/Star5.png')); ?>" alt="" data-soutenir-draggable
                class="soutenir-draggable donation-float pointer-events-auto absolute right-[4%] top-12 z-0 w-16 sm:w-24">
            <img src="<?php echo esc_url(get_theme_file_uri('assets/objets/Star2.png')); ?>" alt="" data-soutenir-draggable
                class="soutenir-draggable donation-float donation-float-delayed pointer-events-auto absolute bottom-8 left-[4%] z-0 w-14 sm:w-20">
            <img src="<?php echo esc_url(get_theme_file_uri('assets/objets/Ellipse9.png')); ?>" alt="" data-soutenir-draggable
                class="soutenir-draggable donation-float pointer-events-auto absolute left-[24%] top-8 z-0 w-28 sm:left-[30%] sm:w-40">
            <img src="<?php echo esc_url(get_theme_file_uri('assets/objets/Star3.png')); ?>" alt="" data-soutenir-draggable
                class="soutenir-draggable donation-float donation-float-delayed pointer-events-auto absolute right-[32%] bottom-8 z-0 w-16 sm:w-24">
            <img src="<?php echo esc_url(get_theme_file_uri('assets/objets/Ellipse10.png')); ?>" alt="" data-soutenir-draggable
                class="soutenir-draggable donation-float pointer-events-auto absolute left-[3%] bottom-12 z-0 w-24 sm:w-36">
        </div>

        <div class="relative z-10 mx-auto grid w-full max-w-6xl items-center gap-10 md:grid-cols-[minmax(0,0.9fr)_minmax(24rem,1.1fr)] md:gap-16">
            <div class="relative z-10 md:pl-10">
                <h2 id="depot-projet-title" class="font-title text-4xl font-black uppercase text-yellow sm:text-5xl md:text-6xl">
                    <?php echo esc_html($project_copy['heading']); ?>
                </h2>
                <p class="mt-4 max-w-lg text-base font-semibold leading-relaxed text-white/90 sm:text-lg">
                    <?php echo esc_html($project_copy['description']); ?>
                </p>
            </div>

            <div class="btn-press relative z-10 rounded-[1.75rem] bg-white p-5 text-black sm:p-8">
                <h3 class="font-title text-xl font-black text-purple sm:text-2xl"><?php echo esc_html($project_copy['form_heading']); ?></h3>
                <?php
                $project_status = isset($_GET['projet']) && is_string($_GET['projet'])
                    ? sanitize_key(wp_unslash($_GET['projet']))
                    : '';
                $project_messages = [
                    'envoye' => $project_copy['success_message'],
                    'erreur' => $project_copy['error_message'],
                    'invalide' => $project_copy['invalid_message'],
                    'securite' => $project_copy['security_message'],
                ];
                if (isset($project_messages[$project_status])) :
                ?>
                    <p class="mt-3 rounded-xl bg-white p-3 text-sm font-bold" role="status">
                        <?php echo esc_html($project_messages[$project_status]); ?>
                    </p>
                <?php endif; ?>

                <form action="<?php echo esc_url(admin_url('admin-post.php')); ?>" method="post" class="mt-5 grid gap-4">
                    <input type="hidden" name="action" value="efc_submit_project">
                    <?php wp_nonce_field('efc_submit_project', 'efc_project_nonce'); ?>

                    <label class="grid gap-1.5 text-sm font-bold">
                        <?php echo esc_html($project_copy['name_label']); ?>
                        <input type="text" name="project_name" required autocomplete="name"
                            class="min-h-11 rounded-full border-0 bg-beige px-4 py-2 text-black font-normal outline-offset-2 focus-visible:outline-2 focus-visible:outline-yellow">
                    </label>

                    <label class="grid gap-1.5 text-sm font-bold">
                        <?php echo esc_html($project_copy['title_label']); ?>
                        <input type="text" name="project_title" required
                            class="min-h-11 rounded-full border-0 bg-beige px-4 py-2 text-black font-normal outline-offset-2 focus-visible:outline-2 focus-visible:outline-yellow">
                    </label>

                    <label class="grid gap-1.5 text-sm font-bold">
                        <?php echo esc_html($project_copy['message_label']); ?>
                        <textarea name="project_message" rows="3" required
                            class="resize-y rounded-2xl border-0 bg-beige px-4 py-3 text-black font-normal outline-offset-2 focus-visible:outline-2 focus-visible:outline-yellow"></textarea>
                    </label>

                    <div class="grid gap-4 sm:grid-cols-2">
                        <label class="grid gap-1.5 text-sm font-bold">
                            <?php echo esc_html($project_copy['email_label']); ?>
                            <input type="email" name="project_email" required autocomplete="email"
                                class="min-h-11 rounded-full border-0 bg-beige px-4 py-2 text-black font-normal outline-offset-2 focus-visible:outline-2 focus-visible:outline-yellow">
                        </label>
                        <label class="grid gap-1.5 text-sm font-bold">
                            <?php echo esc_html($project_copy['phone_label']); ?>
                            <input type="tel" name="project_phone" autocomplete="tel"
                                class="min-h-11 rounded-full border-0 bg-beige px-4 py-2 text-black font-normal outline-offset-2 focus-visible:outline-2 focus-visible:outline-yellow">
                        </label>
                    </div>

                    <button type="submit" class="btn-press min-h-11 justify-self-end rounded-full bg-orange px-7 py-2 font-title font-black text-white">
                        <?php echo esc_html($project_copy['submit_label']); ?>
                    </button>
                </form>
            </div>
        </div>
    </section>

    <svg class="block h-12 w-full bg-beige text-violet md:h-16" viewBox="0 0 1440 100"
        preserveAspectRatio="none" aria-hidden="true">
        <path fill="currentColor"
            d="M0 40 Q60 0 120 40 T240 40 T360 40 T480 40 T600 40 T720 40 T840 40 T960 40 T1080 40 T1200 40 T1320 40 T1440 40 V100 H0 Z" />
    </svg>
</main>

<?php get_footer(); ?>
