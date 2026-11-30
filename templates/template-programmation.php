<?php
/* Template Name: Programmation */
get_header();
?>

<svg class="hero-wave -mt-px -mb-px block h-16 w-full rotate-180 text-yellow md:h-24 bg-transparent" viewBox="0 0 1440 100"
    preserveAspectRatio="none" aria-hidden="true">
    <path fill="currentColor"
        d="M0 40 Q 60 0 120 40 T 240 40 T 360 40 T 480 40 T 600 40 T 720 40 T 840 40 T 960 40 T 1080 40 T 1200 40 T 1320 40 T 1440 40 V100 H0 Z" />
</svg>

<main class="container mx-auto px-4 pt-12 bg-beige">



    <section class="relative left-1/2 w-screen -translate-x-1/2 px-4 py-12">
        <div class="mx-auto max-w-6xl">
            <h2 class="mb-6 block max-w-full break-words font-bold uppercase leading-tight text-orange text-4xl sm:mb-8 sm:text-5xl lg:text-6xl archivo"><?php the_title(); ?></h2>
            <p class="mb-10 max-w-4xl text-base font-light leading-relaxed sm:mb-12 sm:text-lg md:text-xl">Lorem ipsum dolor sit amet, consectetur adipiscing elit. Morbi at urna eget justo sollicitudin malesuada. Pellentesque volutpat ante quis orci pharetra, ac aliquam sapien congue. Fusce lacinia nisi tincidunt risus pellentesque, sit amet scelerisque diam suscipit. Fusce rhoncus eleifend lectus quis vulputate.</p>




            <?php
            $programmes = new WP_Query([
                'post_type' => 'programme',
                'post_status' => 'publish',
                'posts_per_page' => -1,
                'orderby' => [
                    'menu_order' => 'ASC',
                    'date' => 'ASC',
                ],
            ]);
            ?>

            <?php if ($programmes->have_posts()) : ?>
                <?php
                $weekdays = [
                    'lundi' => 'Lundi',
                    'mardi' => 'Mardi',
                    'mercredi' => 'Mercredi',
                    'jeudi' => 'Jeudi',
                    'vendredi' => 'Vendredi',
                    'samedi' => 'Samedi',
                    'dimanche' => 'Dimanche',
                ];
                $weekday_aliases = [
                    'lundi' => 'lundi',
                    'lun' => 'lundi',
                    'monday' => 'lundi',
                    'mon' => 'lundi',
                    'mardi' => 'mardi',
                    'mar' => 'mardi',
                    'tuesday' => 'mardi',
                    'tue' => 'mardi',
                    'mercredi' => 'mercredi',
                    'mer' => 'mercredi',
                    'wednesday' => 'mercredi',
                    'wed' => 'mercredi',
                    'jeudi' => 'jeudi',
                    'jeu' => 'jeudi',
                    'thursday' => 'jeudi',
                    'thu' => 'jeudi',
                    'vendredi' => 'vendredi',
                    'ven' => 'vendredi',
                    'friday' => 'vendredi',
                    'fri' => 'vendredi',
                    'samedi' => 'samedi',
                    'sam' => 'samedi',
                    'saturday' => 'samedi',
                    'sat' => 'samedi',
                    'dimanche' => 'dimanche',
                    'dim' => 'dimanche',
                    'sunday' => 'dimanche',
                    'sun' => 'dimanche',
                ];
                ?>
                <nav class="mb-10 overflow-x-auto [scrollbar-width:none] [&::-webkit-scrollbar]:hidden" aria-label="Filtrer les programmations par jour">
                    <div class="flex min-w-max items-center gap-1 sm:gap-2" role="group">
                        <?php foreach ($weekdays as $day_slug => $day_label) : ?>
                            <button
                                class="inline-flex h-12 shrink-0 appearance-none items-center justify-center rounded-full border-2 border-solid border-transparent bg-transparent px-4 font-title font-black uppercase leading-none text-black transition-colors duration-200 hover:border-orange hover:text-orange focus-visible:border-orange focus-visible:text-orange sm:h-14 sm:px-5  aria-pressed:border-orange aria-pressed:text-orange"
                                type="button"
                                data-programme-day="<?php echo esc_attr($day_slug); ?>"
                                aria-pressed="<?php echo $day_slug === 'lundi' ? 'true' : 'false'; ?>"><?php echo esc_html($day_label); ?></button>
                        <?php endforeach; ?>
                    </div>
                </nav>


                <div class="grid gap-12 md:gap-16">
                    <?php
                    $program_index = 0;
                    while ($programmes->have_posts()) :
                        $programmes->the_post();
                        $reverse = $program_index % 2 === 0;
                        $programme_days = [];
                        if (function_exists('get_field')) {
                            foreach (['date', 'jour'] as $field_name) {
                                $programme_days[] = get_field($field_name);
                                $programme_days[] = get_field($field_name, false, false);
                            }
                        }

                        $day_values = $programme_days;
                        $programme_day_slugs = [];

                        while ($day_values) {
                            $day_value = array_pop($day_values);
                            if (is_array($day_value)) {
                                foreach ($day_value as $nested_day_value) {
                                    $day_values[] = $nested_day_value;
                                }
                                continue;
                            }

                            if (!is_scalar($day_value)) {
                                continue;
                            }

                            $normalized_days = preg_split('/[^a-z0-9]+/', sanitize_title((string) $day_value), -1, PREG_SPLIT_NO_EMPTY);
                            foreach ($normalized_days as $normalized_day) {
                                if (isset($weekday_aliases[$normalized_day])) {
                                    $programme_day_slugs[] = $weekday_aliases[$normalized_day];
                                }
                            }
                        }

                        $programme_day_slugs = array_values(array_unique($programme_day_slugs));

                        foreach ($programme_days as $programme_day_value) {
                            $possible_dates = is_array($programme_day_value) ? $programme_day_value : [$programme_day_value];
                            foreach ($possible_dates as $possible_date) {
                                if (!is_scalar($possible_date)) {
                                    continue;
                                }
                                $timestamp = false;
                                $date_text = trim((string) $possible_date);
                                foreach (
                                    [
                                        'Ymd',
                                        'Y-m-d',
                                        'd/m/Y',
                                        'd-m-Y',
                                        'm/d/Y',
                                    ] as $date_format
                                ) {
                                    $parsed_date = DateTimeImmutable::createFromFormat('!' . $date_format, $date_text, wp_timezone());
                                    $errors = DateTimeImmutable::getLastErrors();
                                    if ($parsed_date && (!$errors || ($errors['warning_count'] === 0 && $errors['error_count'] === 0))) {
                                        $timestamp = $parsed_date->getTimestamp();
                                        break;
                                    }
                                }
                                if ($timestamp) {
                                    $weekday_keys = ['Sunday', 'Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday'];
                                    $weekday_key = strtolower($weekday_keys[(int) wp_date('w', $timestamp)]);
                                    $programme_day_slugs[] = $weekday_aliases[$weekday_key];
                                }
                            }
                        }

                        // images pour le site 
                        $programme_day_slugs = array_values(array_unique(array_filter($programme_day_slugs)));
                    ?>
                        <div class="programme-card relative mx-auto w-full transition-all duration-300 ease-out md:w-[91%] md:hover:scale-[1.02] <?php echo $reverse ? 'md:mr-auto' : 'md:ml-auto'; ?>" data-programme-days="<?php echo esc_attr(implode(' ', $programme_day_slugs)); ?>">
                            <?php get_template_part('templates/carte-programme', null, ['reverse' => $reverse]); ?>
                        </div>
                    <?php
                        $program_index++;
                    endwhile;
                    ?>
                </div>
                <p class="programme-empty-state mt-8 hidden text-center font-bold text-black" role="status" aria-live="polite">Aucune programmation publiée pour ce jour.</p>
            <?php else : ?>
                <p class="text-black">Aucun programme ici à date.</p>
            <?php endif; ?>

            <?php wp_reset_postdata(); ?>
        </div>
    </section>

    <section class="relative left-1/2 mt-20 w-screen -translate-x-1/2 bg-violet px-4 py-14 text-white md:py-20">
        <svg class="absolute bottom-full left-0 h-12 w-full text-violet md:h-20" viewBox="0 0 1440 100" preserveAspectRatio="none" aria-hidden="true">
            <path fill="currentColor" d="M0 42 Q60 0 120 42 T240 42 T360 42 T480 42 T600 42 T720 42 T840 42 T960 42 T1080 42 T1200 42 T1320 42 T1440 42 V100 H0 Z" />
        </svg>


        <!-- formulaire de projet -->
        <div class="mx-auto grid w-full max-w-7xl items-center gap-8 md:grid-cols-[minmax(0,0.8fr)_minmax(0,1.2fr)] md:gap-12">
            <div class="max-w-md">
                <h2 class="font-title text-3xl font-black uppercase leading-tight text-yellow sm:text-4xl lg:text-5xl">Tu as un projet?</h2>
                <p class="mt-4 text-base leading-relaxed text-white/90 sm:text-lg">
                    Une idée d'émission, une chronique ou un événement à faire connaître? Remplis le formulaire et notre équipe te recontactera pour en jaser.
                </p>
            </div>

            <div class="rounded-3xl bg-white p-5 text-black shadow-lg md:p-7">
                <?php
                $project_status = isset($_GET['projet']) ? sanitize_key(wp_unslash($_GET['projet'])) : '';
                if ($project_status === 'envoye') :
                ?>

                    <!-- sécurise l'envois / champs de renseignements -->
                    <p class="mb-4 rounded-xl bg-green-100 p-3 text-green-900" role="status" aria-live="polite">Merci! Ta proposition a bien été envoyée.</p>
                <?php elseif ($project_status === 'invalide') : ?>
                    <p class="mb-4 rounded-xl bg-red-100 p-3  text-red-900" role="alert">Vérifie les champs et l'adresse courriel, puis réessaie.</p>
                <?php elseif ($project_status === 'erreur') : ?>
                    <p class="mb-4 rounded-xl bg-red-100 p-3  text-red-900" role="alert">Le message n'a pas pu être envoyé. Réessaie plus tard ou écris-nous directement.</p>
                <?php elseif ($project_status === 'securite') : ?>
                    <p class="mb-4 rounded-xl bg-red-100 p-3  text-red-900" role="alert">Le formulaire a expiré. Recharge la page et réessaie.</p>
                <?php endif; ?>

                <form action="<?php echo esc_url(admin_url('admin-post.php')); ?>" method="post" class="grid gap-3">
                    <input type="hidden" name="action" value="efc_submit_project">
                    <?php wp_nonce_field('efc_submit_project', 'efc_project_nonce'); ?>

                    <label class="grid gap-1 font-bold text-purple">
                        Nom
                        <input class="min-h-10 rounded-full bg-[#f1f1f1] px-4 font-normal text-black outline-none focus-visible:ring-2 focus-visible:ring-violet" type="text" name="project_name" autocomplete="name" required>
                    </label>

                    <label class="grid gap-1  font-bold text-purple">
                        Courriel
                        <input class="min-h-10 rounded-full bg-[#f1f1f1] px-4 font-normal text-black outline-none focus-visible:ring-2 focus-visible:ring-violet" type="email" name="project_email" autocomplete="email" required>
                    </label>

                    <label class="grid gap-1 font-bold text-purple">
                        Ton idée de projet
                        <input class="min-h-10 rounded-full bg-[#f1f1f1] px-4 font-normal text-black outline-none focus-visible:ring-2 focus-visible:ring-violet" type="text" name="project_title" required>
                    </label>

                    <label class="grid gap-1 font-bold text-purple">
                        Parle-nous en avec quelques mots
                        <textarea class="min-h-24 resize-y rounded-2xl bg-[#f1f1f1] px-4 py-3  font-normal text-black outline-none focus-visible:ring-2 focus-visible:ring-violet" name="project_message" required></textarea>
                    </label>

                    <button class="bg-yellow text-black font-bold no-underline text-center p-4 rounded-[30px] btn-press" type="submit">Envoyer</button>
                </form>
            </div>
        </div>

        <svg class="absolute left-0 top-full h-12 w-full text-violet md:h-20" viewBox="0 0 1440 100" preserveAspectRatio="none" aria-hidden="true">
            <path fill="currentColor" d="M0 0 H1440 V58 Q1380 100 1320 58 T1200 58 T1080 58 T960 58 T840 58 T720 58 T600 58 T480 58 T360 58 T240 58 T120 58 T0 58 Z" />
        </svg>
    </section>
</main>

<?php get_footer(); ?>