<?php
/* Template Name: Soutenir */
get_header();

if (!function_exists('efc_soutenir_field')) {
    function efc_soutenir_field($name, $fallback = '')
    {
        $value = function_exists('get_field') ? get_field($name) : '';
        if ($value === null || $value === false || $value === '') {
            $value = get_post_meta(get_the_ID(), '_efc_' . $name, true);
        }
        return $value !== '' && $value !== null ? $value : $fallback;
    }
}

while (have_posts()) : the_post();
    $asset = get_template_directory_uri() . '/assets/objets/';
    $member_title = efc_soutenir_field('member_title', 'Devenir membre');
    $member_text = efc_soutenir_field(
        'member_text',
        "Devenez membre pour participer à la création de la première radio communautaire de La Matanie!\n\nRemplissez ce formulaire pour devenir membre. Le frais d’adhésion peut être payé par virement à l’adresse : radiolamatanie@gmail.com. Votre adhésion sera valide un an.\n\nL’échéancier de création de la radio communautaire s’échelonne sur trois ans. En devenant membre dès maintenant, vous ajoutez du poids au projet dans les représentations à venir auprès de partenaires potentiels et du CRTC. De plus, vous contribuez à couvrir certains frais de démarrage, comme les études techniques requises.\n\nMerci pour votre confiance et votre soutien!"
    );
    $member_button = efc_soutenir_field('member_button', 'S\'inscrire');
    $member_url = efc_soutenir_field('member_url', 'https://forms.gle/YxnD5owvpGwMGDH48');
    $donate_title = efc_soutenir_field('donate_title', 'Faites un don');
    $donate_badge = efc_soutenir_field('donate_badge', 'Chaque geste compte');
    $donate_text = efc_soutenir_field(
        'donate_text',
        'Votre don aide notre radio communautaire à couvrir certains frais de démarrage, comme les études techniques requises, et à faire vivre une programmation locale, vivante et proche des gens.'
    );
    $donate_form_shortcode = efc_soutenir_field('donate_form_shortcode', '');
    $community_badge = efc_soutenir_field('community_badge', 'La Matanie');
    $donate_fallback_badge = efc_soutenir_field('donate_fallback_badge', 'Formulaire de don');
    $donate_fallback_title = efc_soutenir_field('donate_fallback_title', 'Payer par carte');
    $donate_fallback_text = efc_soutenir_field('donate_fallback_text', 'Vous pouvez aussi soutenir la radio par virement à radiolamatanie@gmail.com.');
    $payment_security_text = efc_soutenir_field('payment_security_text', 'Merci pour votre confiance et votre soutien!');
?>

    <main class="soutenir-page overflow-x-clip bg-violet font-sans text-black">
        <svg class="hero-wave -mb-px -mt-px block h-16 w-full rotate-180 bg-white text-yellow md:h-24"
            viewBox="0 0 1440 100" preserveAspectRatio="none" aria-hidden="true">
            <path fill="currentColor"
                d="M0 40 Q60 0 120 40 T240 40 T360 40 T480 40 T600 40 T720 40 T840 40 T960 40 T1080 40 T1200 40 T1320 40 T1440 40 V100 H0 Z" />
        </svg>

        <!-- Section 1 : Devenir membre -->
        <section class="relative isolate overflow-hidden bg-white" aria-labelledby="member-title">
            <img src="<?php echo esc_url($asset . 'overlay-texturepapier.png'); ?>" alt="" aria-hidden="true"
                class="pointer-events-none absolute inset-0 size-full object-cover opacity-40">

            <!-- étoile -->
            <button type="button" data-soutenir-star
                class="soutenir-attraper soutenir-star soutenir-draggable soutenir-star-float absolute right-2 top-6 z-20 w-24 border-0 bg-transparent p-2 sm:right-[clamp(2rem,10vw,8rem)] md:top-10 md:w-[clamp(6rem,12vw,10rem)] focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-purple"
                aria-label="Déplacer l’étoile ou cliquer pour faire apparaître des petites étoiles">
                <img src="<?php echo esc_url($asset . 'Star2.png'); ?>" alt="" aria-hidden="true" class="block w-full">
            </button>
            <div data-soutenir-star-burst class="pointer-events-none absolute inset-0 z-20 overflow-hidden" aria-hidden="true"></div>

            <div class="container relative mx-auto grid min-h-[32rem] items-center gap-6 px-6 py-12 md:min-h-[38rem] md:grid-cols-[minmax(0,1fr)_14rem] md:gap-8 md:px-10 md:py-20 lg:grid-cols-[minmax(0,1fr)_18rem] lg:gap-10 xl:min-h-[40rem] xl:grid-cols-[minmax(0,1fr)_20rem] xl:py-24">
                <img src="<?php echo esc_url($asset . 'micro.png'); ?>" alt="" aria-hidden="true"
                    class="pointer-events-none absolute left-2 top-4 z-10 w-24 select-none md:-left-6 md:top-1/2 md:w-36 md:-translate-y-1/2 lg:-left-28 lg:w-72 xl:-left-56 xl:w-128">

                <div class="soutenir-reveal relative z-10 pt-24 md:py-4 md:pl-28 lg:pl-44 xl:pl-72">
                    <div class="flex flex-wrap items-center gap-4">
                        <h1 id="member-title" class="font-title text-4xl font-black uppercase text-orange sm:text-5xl md:text-6xl">
                            <?php echo esc_html($member_title); ?>
                        </h1>
                    </div>

                    <div class="mt-6 max-w-2xl">
                        <p class="text-lg leading-relaxed md:text-xl"><?php echo nl2br(esc_html($member_text)); ?></p>
                        <a href="<?php echo esc_url($member_url); ?>"
                            <?php echo strpos((string) $member_url, 'http') === 0 ? 'target="_blank" rel="noopener noreferrer"' : ''; ?>
                            class="btn-press mt-6 inline-flex rounded-full bg-yellow px-8 py-3 text-lg font-bold text-black no-underline">
                            <?php echo esc_html($member_button); ?>
                        </a>
                    </div>
                </div>

                <div class="relative z-20 mx-auto flex w-full max-w-[15rem] items-center justify-center sm:max-w-[17rem] md:ml-0 md:max-w-none md:-translate-x-4 md:translate-y-4">
                    <button type="button" data-soutenir-mascotte
                        class="soutenir-reveal relative z-20 w-full cursor-pointer border-0 bg-transparent p-0 focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-purple"
                        aria-label="Faire sauter la mascotte">
                        <img src="<?php echo esc_url($asset . 'disque.png'); ?>" alt="" aria-hidden="true"
                            class="block w-full object-contain" loading="lazy">
                    </button>
                </div>
            </div>
        </section>

        <?php
        $partner_page = get_page_by_path('annonceurs');
        $community_title = efc_soutenir_field('community_title', 'Une radio proche de sa communauté');
        $community_text = efc_soutenir_field('community_text', 'Ce projet de radio communautaire est une opportunité de montrer votre soutien à un projet structurant. En devenant partenaire dès maintenant, vous ajoutez du poids au projet dans les représentations à venir auprès du CRTC.');
        $partner_title = efc_soutenir_field('partner_title', 'Devenir partenaire');
        $partner_text = efc_soutenir_field('partner_text', 'Différentes occasions de visibilité vous sont proposées. Consultez le plan de visibilité et n\'hésitez pas à nous contacter pour en discuter.');
        $partner_button = efc_soutenir_field('partner_button', 'En savoir plus');
        $partner_url = efc_soutenir_field('partner_url', ($partner_page ? get_permalink($partner_page) : home_url('/annonceurs/')) . '#plan-visibilite');
        ?>
        <svg class="-mb-px block h-12 w-full bg-white text-violet md:h-16" viewBox="0 0 1440 100" preserveAspectRatio="none" aria-hidden="true">
            <path fill="currentColor" d="M0 40 Q60 0 120 40 T240 40 T360 40 T480 40 T600 40 T720 40 T840 40 T960 40 T1080 40 T1200 40 T1320 40 T1440 40 V100 H0 Z" />
        </svg>

        <!-- Section 2 : Devenir partenaire -->
        <section class="relative isolate overflow-hidden bg-violet px-5 py-16 sm:px-8 sm:py-20 md:min-h-[38rem] md:py-20" aria-labelledby="partner-cta-title">
            <!-- Fond pointillé : remplace l'ancien <svg> ici (ajoutez "hidden md:block" si vous voulez le cacher sur mobile) -->
            <svg class="pointer-events-none absolute inset-0 size-full opacity-55" viewBox="0 0 1440 600" preserveAspectRatio="xMidYMid slice" aria-hidden="true">
                <path vector-effect="non-scaling-stroke"
                    d="M42 126 C150 38 245 54 330 96 S475 108 550 92 C638 73 700 130 770 202 C818 252 780 301 720 286 C622 262 538 248 450 284 S282 285 220 278 C126 267 56 322 56 386 C56 449 132 477 210 451 C305 420 366 358 480 378 S658 440 770 450 C882 460 934 432 1034 441 C1143 450 1212 514 1318 484 C1360 472 1380 440 1398 404"
                    fill="none" stroke="#fef2ca" stroke-width="6" stroke-linecap="round" stroke-dasharray="14 18" />
            </svg>
            <img src="<?php echo esc_url($asset . 'Ellipse9.png'); ?>" alt="" aria-hidden="true"
                class="soutenir-attraper soutenir-draggable donation-float absolute left-[22%] top-8 w-40 sm:w-56 md:left-[29%] md:top-10 md:w-64">
            <img src="<?php echo esc_url($asset . 'Ellipse10.png'); ?>" alt="" aria-hidden="true"
                class="soutenir-attraper soutenir-draggable donation-float donation-float-delayed absolute -right-10 top-8 w-44 sm:right-[4%] sm:top-10 sm:w-56">
            <img src="<?php echo esc_url($asset . 'Star5.png'); ?>" alt="" aria-hidden="true"
                class="soutenir-attraper soutenir-draggable donation-float absolute bottom-4 right-[8%] w-28 sm:right-[12%] sm:w-36">

            <div class="relative z-10 mx-auto grid w-full max-w-7xl items-center gap-10 md:grid-cols-2 md:gap-10 lg:gap-16">
                <article class="soutenir-reveal btn-press relative max-w-xl -rotate-1 rounded-3xl border-2 border-black bg-white p-6 shadow-[0_8px_0_#540d6e] sm:-rotate-2 sm:p-8">
                    <span class="inline-flex -rotate-2 rounded-full bg-yellow px-4 py-1 text-xs font-black uppercase text-black"><?php echo esc_html($community_badge); ?></span>
                    <h2 class="mt-5 font-title text-2xl font-black uppercase leading-tight sm:text-3xl"><?php echo esc_html($community_title); ?></h2>
                    <p class="mt-3 text-base font-semibold leading-relaxed text-black/75 sm:text-lg">
                        <?php echo esc_html($community_text); ?>
                    </p>
                </article>

                <article class="soutenir-reveal relative mx-auto flex min-h-[18rem] w-full max-w-lg flex-col justify-center px-7 py-10 sm:px-11 sm:py-12 md:mr-0 md:px-8 md:py-10 lg:p-12">
                    <!-- Blob gardé sur desktop ET mobile, NON draggable -->
                    <img src="<?php echo esc_url($asset . 'union2.png'); ?>" alt="" aria-hidden="true"
                        class="pointer-events-none absolute inset-0 size-full select-none object-fill">
                    <img src="<?php echo esc_url($asset . 'Star.png'); ?>" alt="" aria-hidden="true"
                        class="soutenir-attraper soutenir-draggable donation-float donation-float-delayed absolute right-0 -top-5 z-10 w-12 sm:-right-4 sm:-top-6 sm:w-16">
                    <div class="relative z-10">
                        <h2 id="partner-cta-title" class="font-title text-3xl font-black uppercase leading-tight text-orange sm:text-4xl">
                            <?php echo esc_html($partner_title); ?>
                        </h2>
                        <p class="mt-4 max-w-[17rem] font-semibold leading-relaxed text-orange sm:max-w-sm sm:text-lg">
                            <?php echo esc_html($partner_text); ?>
                        </p>
                        <a href="<?php echo esc_url($partner_url); ?>"
                            class="btn-press mt-6 inline-flex min-h-12 items-center justify-center rounded-full bg-yellow px-6 py-3 font-title text-lg font-black text-black no-underline">
                            <?php echo esc_html($partner_button); ?>
                        </a>
                    </div>
                </article>
            </div>
        </section>

        <!-- Section 3 : Faites un don -->
        <section class="donation-scene relative isolate z-10 w-full overflow-hidden bg-orange px-5 py-16 text-black sm:px-8 md:py-20" aria-labelledby="donate-title">
            <svg class="pointer-events-none absolute inset-0 z-0 size-full" viewBox="0 0 1440 900" preserveAspectRatio="none" aria-hidden="true">
                <defs>
                    <pattern id="donation-grid" width="24" height="24" patternUnits="userSpaceOnUse">
                        <path d="M.5 .5H23.5 M.5 .5V23.5" fill="none" stroke="#fff" stroke-opacity=".1" stroke-linecap="butt" />
                    </pattern>
                </defs>
                <rect width="100%" height="100%" fill="url(#donation-grid)" />
            </svg>
            <img src="<?php echo esc_url($asset . 'vecteur2.png'); ?>" alt="" aria-hidden="true"
                class="pointer-events-none absolute left-0 top-[42%] z-0 h-auto w-full max-w-none object-contain lg:top-[52%]">
            <svg class="pointer-events-none absolute inset-x-0 top-0 h-9 w-full text-violet sm:h-12" viewBox="0 0 1440 100" preserveAspectRatio="none" aria-hidden="true">
                <path fill="currentColor" d="M0 0 H1440 V45 Q1380 100 1320 45 T1200 45 T1080 45 T960 45 T840 45 T720 45 T600 45 T480 45 T360 45 T240 45 T120 45 T0 45 Z" />
            </svg>
            <div class="donation-spark donation-spark-one" aria-hidden="true"></div>
            <div class="donation-spark donation-spark-two" aria-hidden="true"></div>

            <!-- Étoiles à gauche cachées sous xl pour ne pas chevaucher le titre sur mobile/tablette -->
            <img src="<?php echo esc_url($asset . 'Star3.png'); ?>" alt="" aria-hidden="true"
                class="soutenir-attraper soutenir-draggable donation-float absolute left-[4%] top-16 z-0 hidden w-28 sm:left-[7%] sm:top-14 sm:w-36 md:w-40 xl:block">
            <svg class="soutenir-attraper soutenir-draggable donation-float absolute left-[1%] top-36 z-0 hidden w-14 sm:left-[2%] sm:top-40 sm:w-20 xl:block"
                viewBox="0 0 100 100" aria-hidden="true">
                <path fill="#ffd43b" d="M50 0 59 35 88 12 68 42 100 50 68 58 88 88 58 68 50 100 42 68 12 88 32 58 0 50 32 42 12 12 42 35Z" />
            </svg>
            <img src="<?php echo esc_url($asset . 'Star.png'); ?>" alt="" aria-hidden="true"
                class="soutenir-attraper soutenir-draggable donation-float donation-float-delayed absolute right-[4%] top-24 z-0 hidden w-16 sm:right-[8%] sm:w-20 md:block">

            <div class="relative mx-auto grid w-full max-w-7xl items-center gap-6 pt-5 sm:gap-10 lg:min-h-[42rem] lg:grid-cols-[minmax(0,1fr)_minmax(20rem,0.92fr)] lg:gap-16">
                <div class="soutenir-reveal relative flex flex-col items-start lg:min-h-[42rem]">
                    <span class="relative z-10 inline-flex rounded-full bg-purple px-4 py-1.5 text-xs font-black uppercase text-white shadow-sm sm:text-sm">
                        <?php echo esc_html($donate_badge); ?>
                    </span>
                    <h2 id="donate-title" class="relative z-10 mt-4 max-w-xl font-title text-4xl font-black uppercase leading-none text-white drop-shadow-sm sm:text-5xl md:text-6xl lg:text-7xl">
                        <?php echo esc_html($donate_title); ?>
                    </h2>
                    <p class="relative z-10 mt-4 max-w-lg text-base font-semibold leading-relaxed text-black/80 sm:text-lg lg:pb-80">
                        <?php echo esc_html($donate_text); ?>
                    </p>

                    <!-- Mobile/tablette uniquement : collée juste derrière le haut de la carte -->
                    <img src="<?php echo esc_url($asset . 'noir_et_blanc.png'); ?>" alt="" aria-hidden="true"
                        class="pointer-events-none relative z-[1] -mb-12 mt-4 block h-auto w-full max-w-[24rem] self-center sm:-mb-14 sm:max-w-[28rem] lg:hidden">
                </div>

                <div class="relative z-10 mx-auto w-full max-w-xl lg:ml-auto lg:mr-0">
                    <img src="<?php echo esc_url($asset . 'phone1.png'); ?>" alt="" aria-hidden="true"
                        class="soutenir-attraper soutenir-draggable absolute right-3 -top-7 z-20 w-14 -rotate-6 sm:-right-4 sm:w-20">
                    <div class="soutenir-reveal btn-press relative rounded-3xl bg-white/95 p-5 sm:rounded-3xl sm:p-7 md:p-8">
                        <?php if ($donate_form_shortcode !== '') : ?>
                            <div class="mb-5">
                                <span class="inline-flex rounded-full bg-purple px-6 py-2 text-sm font-black uppercase text-white shadow-sm sm:px-7 sm:py-2.5 sm:text-base">
                                    <?php echo esc_html($donate_badge); ?>
                                </span>
                                <h3 class="mt-4 font-title text-2xl font-black uppercase sm:text-3xl"><?php echo esc_html($donate_title); ?></h3>
                                <p class="mt-2 text-sm font-semibold leading-relaxed text-black/70 sm:text-base"><?php echo esc_html($donate_text); ?></p>
                            </div>
                            <div class="donation-form-content">
                                <?php echo do_shortcode($donate_form_shortcode); ?>
                            </div>
                        <?php else : ?>
                            <span class="inline-flex rounded-full bg-yellow px-4 py-1 text-xs font-black uppercase text-black">
                                <?php echo esc_html($donate_fallback_badge); ?>
                            </span>
                            <h3 class="mt-4 font-title text-2xl font-black uppercase sm:text-3xl"><?php echo esc_html($donate_fallback_title); ?></h3>
                            <p class="mt-3 text-sm font-semibold leading-relaxed text-black/70 sm:text-base">
                                <?php echo esc_html($donate_fallback_text); ?>
                            </p>
                            <div class="mt-6 flex items-center gap-3 rounded-2xl bg-beige p-4 text-sm font-bold text-black/75">
                                <span><?php echo esc_html($payment_security_text); ?></span>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>

            <!-- Desktop uniquement (lg+) -->
            <img src="<?php echo esc_url($asset . 'noir_et_blanc.png'); ?>" alt="" aria-hidden="true"
                class="pointer-events-none absolute bottom-0 left-0 z-[1] hidden h-auto w-[min(46vw,44rem)] max-w-none lg:block xl:w-[min(58vw,46rem)]">

            <svg class="pointer-events-none absolute inset-x-0 bottom-0 z-20 h-10 w-full text-white sm:h-14" viewBox="0 0 1440 100" preserveAspectRatio="none" aria-hidden="true">
                <path fill="currentColor" d="M0 55 Q60 0 120 55 T240 55 T360 55 T480 55 T600 55 T720 55 T840 55 T960 55 T1080 55 T1200 55 T1320 55 T1440 55 V100 H0 Z" />
            </svg>
        </section>

    </main>

<?php endwhile; ?>
<?php get_footer(); ?>