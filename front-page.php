<?php get_header(); ?>

<!-- vague du haut -->
<svg class="hero-wave relative z-10 -mt-px -mb-px block h-16 w-full rotate-180 text-[#fdbe00] md:h-24" style="background-color: transparent;" viewBox="0 0 1440 100"
    preserveAspectRatio="none" aria-hidden="true">
    <path fill="currentColor"
        d="M0 40 Q 60 0 120 40 T 240 40 T 360 40 T 480 40 T 600 40 T 720 40 T 840 40 T 960 40 T 1080 40 T 1200 40 T 1320 40 T 1440 40 V100 H0 Z" />
</svg>

<main class="container mx-auto bg-beige px-4">
    <!-- meteo + etat des routes -->
    <?php
    $meteo_announcement = get_field('meteo-announcement');
    $meteo_date         = get_field('meteo-date');
    $meteo              = function_exists('efc_get_meteo') ? efc_get_meteo() : null;
    ?>
    <section id="section-meteo" class="section-meteo flow-root relative z-0 -mt-14 pt-14 md:-mt-22 md:pt-28"
        style="--fond-meteo: url('<?php echo esc_url(get_template_directory_uri() . '/images/fond-meteo.png'); ?>'); --fond-meteo-mobile: url('<?php echo esc_url(get_template_directory_uri() . '/assets/objets/ciel mobile.png'); ?>');">
        <div class="grid grid-cols-1 items-start gap-10 px-4 pt-16 pb-10 md:pt-7 xl:grid-cols-[28rem_1fr] xl:gap-16 xl:py-12">
            <!-- gauche : titre, mascotte, intro -->
            <div class="mt-3 mb-6 -rotate-2 xl:mb-0 xl:-rotate-3">
                <div class="md:flex md:flex-row-reverse md:items-center md:gap-4 xl:block">
                    <h2 class="titre-section-accueil titre-section-accueil--meteo text-right uppercase md:text-left xl:text-right text-orange"><?php echo esc_html(get_field('accueil_meteo_titre')); ?></h2>
                    <button type="button" class="mascotte-meteo md:shrink-0" aria-label="Faire sauter le personnage">
                        <img src="<?php echo esc_url(get_template_directory_uri() . '/assets/objets/Personnage2.png'); ?>" alt="" aria-hidden="true"
                            class="-mt-16 w-40 md:mt-0 -translate-x-2 rotate-2 sm:w-48 xl:-mt-35 xl:w-60 xl:-translate-x-10">
                        <span class="mascotte-meteo__note-musicale mascotte-meteo__note-musicale--one" aria-hidden="true">♪</span>
                        <span class="mascotte-meteo__note-musicale mascotte-meteo__note-musicale--two" aria-hidden="true">♫</span>
                        <span class="mascotte-meteo__note-musicale mascotte-meteo__note-musicale--three" aria-hidden="true">♪</span>
                    </button>
                </div>
                <p class="mt-2 ml-0 text-xl font-light leading-snug sm:text-2xl xl:mt-0 xl:ml-10 xl:text-3xl">
                    <?php echo esc_html(get_field('accueil_meteo_intro')); ?>
                </p>
            </div>

            <!-- droite : widget meteo -->
            <?php if ($meteo) :
                $wind_deg_map = [
                    'N' => 0,
                    'NNE' => 22.5,
                    'NE' => 45,
                    'ENE' => 67.5,
                    'E' => 90,
                    'ESE' => 112.5,
                    'SE' => 135,
                    'SSE' => 157.5,
                    'S' => 180,
                    'SSO' => 202.5,
                    'SSW' => 202.5,
                    'SO' => 225,
                    'SW' => 225,
                    'OSO' => 247.5,
                    'WSW' => 247.5,
                    'O' => 270,
                    'W' => 270,
                    'ONO' => 292.5,
                    'WNW' => 292.5,
                    'NO' => 315,
                    'NW' => 315,
                    'NNO' => 337.5,
                    'NNW' => 337.5,
                ];
                $dir_key  = strtoupper(trim((string) ($meteo['direction'] ?? '')));
                $wind_deg = $wind_deg_map[$dir_key] ?? null;

                $tz_meteo = new DateTimeZone(defined('EFC_METEO_FUSEAU') ? EFC_METEO_FUSEAU : 'America/Toronto');
                $to_ts    = static function ($val) use ($tz_meteo): ?int {
                    if (is_numeric($val)) {
                        return (int) $val;
                    }
                    if (is_string($val) && trim($val) !== '') {
                        try {
                            return (new DateTimeImmutable(trim($val), $tz_meteo))->getTimestamp();
                        } catch (Throwable $e) {
                            return null;
                        }
                    }
                    return null;
                };
                $lever_ts   = $to_ts($meteo['lever'] ?? null);
                $coucher_ts = $to_ts($meteo['coucher'] ?? null);
                $now_meteo  = current_time('timestamp');
                $sun_pct    = null;
                if ($lever_ts && $coucher_ts && $coucher_ts > $lever_ts) {
                    $sun_pct = max(0, min(1, ($now_meteo - $lever_ts) / ($coucher_ts - $lever_ts)));
                }
            ?>
                <div id="meteo-widget" class="meteo-widget relative min-w-0 rounded-4xl bg-white p-5 lg:p-6">
                    <img src="<?php echo esc_url(get_template_directory_uri() . '/assets/objets/soleil.png'); ?>" alt="" class="meteo-sun-spin pointer-events-none absolute -top-16 right-28 hidden w-40 md:block md:-top-12 md:right-20 md:w-32 xl:-top-16 xl:right-28 xl:w-40">
                    <img src="<?php echo esc_url(get_template_directory_uri() . '/assets/objets/nuage.png'); ?>" alt="" class="meteo-cloud-float pointer-events-none absolute -top-14 -right-12 hidden w-64 md:block md:w-44 md:-top-10 xl:-top-14 xl:w-64">

                    <h2 class="titre-section-accueil mb-3 text-4xl uppercase text-orange-light sm:text-5xl"><?php echo esc_html(get_field('accueil_meteo_widget_titre')); ?></h2>

                    <div class="flex flex-col gap-4">
                        <!-- carte meteo + heures -->
                        <div class="grid grid-cols-1 gap-8 rounded-3xl bg-blue p-5 text-white md:gap-5 lg:p-6 xl:grid-cols-[2fr_3fr] xl:gap-10">
                            <!-- maintenant -->
                            <div class="flex flex-col justify-between gap-2 md:grid md:grid-cols-[1fr_auto] md:items-center md:gap-x-6 md:gap-y-1 xl:flex">
                                <div class="md:row-span-2 md:self-start">
                                    <h3 class="text-2xl uppercase leading-none">Matane, QC</h3>
                                    <p class="mt-1 text-xs opacity-80">Mis à jour il y a <?php echo esc_html(human_time_diff($meteo['mis_a_jour'])); ?></p>
                                </div>
                                <div class="flex items-center justify-end gap-3 py-2 sm:-translate-y-2 sm:py-0 md:col-start-2 md:row-start-1 md:translate-y-0 xl:-translate-y-2">
                                    <img class="meteo-icon-float mr-2 size-18" src="<?php echo esc_url(efc_meteo_icone($meteo['code'], $meteo['jour'])); ?>" alt="<?php echo esc_attr(efc_meteo_description($meteo['code'])); ?>">
                                    <p class="font-title text-6xl font-black leading-none">
                                        <span data-meteo-count="<?php echo esc_attr($meteo['temp']); ?>"><?php echo esc_html($meteo['temp']); ?></span>°
                                    </p>
                                </div>
                                <p class="text-xs opacity-90 sm:-mt-3 md:col-start-2 md:row-start-2 md:mt-0 md:text-right xl:-mt-3 xl:text-left">Ressenti <?php echo esc_html($meteo['ressenti']); ?>° · Max <?php echo esc_html($meteo['max']); ?>° · Min <?php echo esc_html($meteo['min']); ?>°</p>
                            </div>

                            <!-- prochaines heures -->
                            <div class="flex flex-col gap-3">
                                <h4 class="font-title text-sm font-black uppercase tracking-wide text-white">Prochaines heures</h4>
                                <ul class="grid grid-cols-3 gap-2 sm:grid-cols-6">
                                    <?php foreach ($meteo['prochaines'] as $i => $heure) : ?>
                                        <li class="meteo-hour-card flex flex-col items-center gap-1 rounded-xl px-2 py-3 text-black sm:px-3 <?php echo $i === 0 ? 'bg-beige ring-2 ring-orange' : 'bg-white'; ?>"
                                            style="--meteo-delay: <?php echo (int) ($i * 55); ?>ms;">
                                            <p class="flex items-center gap-1 whitespace-nowrap text-xs font-bold text-black/65">
                                                <?php if ($i === 0) : ?>
                                                    <span class="meteo-live-dot inline-block size-2 rounded-full bg-orange" aria-hidden="true"></span>
                                                    <span>En direct</span>
                                                <?php else : ?>
                                                    <?php echo esc_html(wp_date('G \h', $heure['heure'], new DateTimeZone(EFC_METEO_FUSEAU))); ?>
                                                <?php endif; ?>
                                            </p>
                                            <img class="h-7 w-7" src="<?php echo esc_url(efc_meteo_icone($heure['code'], $heure['jour'])); ?>" alt="<?php echo esc_attr(efc_meteo_description($heure['code'])); ?>">
                                            <p class="font-title text-3xl font-black leading-none text-black sm:text-4xl"><?php echo esc_html($heure['temp']); ?>°</p>
                                            <p class="flex items-center gap-1 text-xs font-bold text-blue">
                                                <img class="h-3 w-3" src="<?php echo esc_url(get_template_directory_uri() . '/assets/objets/icons/mini-pluie.svg'); ?>" alt="Probabilité de pluie">
                                                <?php echo esc_html($heure['pluie']); ?> %
                                            </p>
                                        </li>
                                    <?php endforeach; ?>
                                </ul>
                            </div>
                        </div>

                        <!-- les 4 tuiles -->
                        <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-4">
                            <!-- vent -->
                            <div class="meteo-tile flex min-h-44 flex-col gap-4 rounded-3xl bg-[#EFF0F4] p-5">
                                <div>
                                    <div class="mb-2 flex items-center justify-between">
                                        <h4 class="font-title text-sm font-black uppercase tracking-wide text-yellow">Vent</h4>
                                        <?php if ($wind_deg !== null) : ?>
                                            <span class="inline-flex size-8 items-center justify-center rounded-full bg-white text-black shadow-xs" title="Direction : <?php echo esc_attr($meteo['direction']); ?>" aria-hidden="true">
                                                <svg class="size-4 transition-transform duration-700" style="transform: rotate(<?php echo esc_attr($wind_deg); ?>deg);" viewBox="0 0 24 24" fill="currentColor">
                                                    <path d="M12 2L19 21L12 17L5 21L12 2Z" />
                                                </svg>
                                            </span>
                                        <?php endif; ?>
                                    </div>
                                    <p class="flex items-baseline gap-2">
                                        <span class="font-title text-6xl font-black leading-none sm:text-7xl" data-meteo-count="<?php echo esc_attr($meteo['vent']); ?>"><?php echo esc_html($meteo['vent']); ?></span>
                                        <span class="text-lg font-bold">km/h</span>
                                    </p>
                                </div>
                                <p class="mt-auto text-sm text-black/60">Rafales <?php echo esc_html($meteo['rafales']); ?> km/h · <?php echo esc_html($meteo['direction']); ?></p>
                            </div>

                            <!-- humidite -->
                            <div class="meteo-tile flex min-h-44 flex-col gap-4 rounded-3xl bg-[#3d3b3b] p-5 text-white">
                                <div>
                                    <h4 class="mb-2 font-title text-sm font-black uppercase tracking-wide text-blue">Humidité</h4>
                                    <p class="flex items-baseline gap-2 text-white">
                                        <span class="font-title text-6xl font-black leading-none sm:text-7xl" data-meteo-count="<?php echo esc_attr($meteo['humidite']); ?>"><?php echo esc_html($meteo['humidite']); ?></span>
                                        <span class="text-lg font-bold">%</span>
                                    </p>
                                </div>
                                <div class="mt-auto flex flex-col gap-3">
                                    <div class="h-2.5 overflow-hidden rounded-full bg-white/20" role="progressbar" aria-valuemin="0" aria-valuemax="100" aria-valuenow="<?php echo esc_attr($meteo['humidite']); ?>">
                                        <div class="meteo-humidity-fill h-full rounded-full bg-blue" data-meteo-bar="<?php echo esc_attr($meteo['humidite']); ?>"></div>
                                    </div>
                                    <p class="text-sm">Point de rosée <?php echo esc_html($meteo['rosee']); ?>°</p>
                                </div>
                            </div>

                            <!-- maree -->
                            <?php if ($meteo['maree']) : ?>
                                <div class="meteo-tile relative flex min-h-44 min-w-0 flex-col gap-4 overflow-hidden rounded-3xl bg-blue p-5 text-white">
                                    <div class="relative">
                                        <h4 class="mb-2 font-title text-sm font-black uppercase tracking-wide text-beige">Marée</h4>
                                        <p class="flex items-center gap-2 font-title text-xl font-black uppercase leading-none wrap-break-word">
                                            <span><?php echo $meteo['maree']['montante'] ? 'Montante' : 'Descendante'; ?></span>
                                            <span class="inline-block <?php echo $meteo['maree']['montante'] ? 'meteo-tide-arrow--up' : 'meteo-tide-arrow--down'; ?>" aria-hidden="true">
                                                <?php echo $meteo['maree']['montante'] ? '↑' : '↓'; ?>
                                            </span>
                                        </p>
                                    </div>
                                    <div class="absolute inset-x-0 bottom-0" aria-hidden="true">
                                        <svg class="block h-10 w-full" xmlns="http://www.w3.org/2000/svg" viewBox="0 24 150 28" preserveAspectRatio="none">
                                            <defs>
                                                <path id="maree-vague" d="M-160 44c30 0 58-18 88-18s58 18 88 18 58-18 88-18 58 18 88 18v44h-352z" />
                                            </defs>
                                            <g class="maree-parallax">
                                                <use href="#maree-vague" x="50" y="0" fill="#ABCEE6" />
                                                <use href="#maree-vague" x="50" y="8" fill="#FFF0CB" />
                                            </g>
                                        </svg>
                                        <div class="-mt-px h-16 bg-[#FFF0CB]"></div>
                                    </div>
                                    <p class="relative mt-auto text-sm font-semibold text-blue">
                                        <?php echo $meteo['maree']['montante'] ? 'Pleine mer' : 'Basse mer'; ?>
                                        à <?php echo esc_html(efc_meteo_heure($meteo['maree']['heure'])); ?>
                                    </p>
                                </div>
                            <?php endif; ?>

                            <!-- soleil + lien env canada -->
                            <div class="flex flex-col gap-4">
                                <div class="meteo-tile flex flex-col gap-2 rounded-3xl bg-yellow p-5">
                                    <div class="flex items-start justify-between gap-2">
                                        <h4 class="font-title text-sm font-black uppercase tracking-wide text-white">Soleil</h4>
                                        <?php if ($sun_pct !== null) :
                                            $sun_x = round(50 - 36 * cos($sun_pct * M_PI), 1);
                                            $sun_y = round(36 - 30 * sin($sun_pct * M_PI), 1);
                                        ?>
                                            <svg class="h-9 w-20 shrink-0 overflow-visible" viewBox="0 0 100 44" aria-hidden="true">
                                                <path d="M 14 36 A 36 30 0 0 1 86 36" fill="none" stroke="rgba(255,255,255,0.45)" stroke-width="2.5" stroke-dasharray="4 4" stroke-linecap="round" />
                                                <circle cx="<?php echo esc_attr($sun_x); ?>" cy="<?php echo esc_attr($sun_y); ?>" r="5.5" fill="#fefdfd" />
                                            </svg>
                                        <?php endif; ?>
                                    </div>
                                    <div class="grid grid-cols-2 gap-4">
                                        <div>
                                            <p class="text-sm text-black/60">Lever</p>
                                            <p class="whitespace-nowrap text-2xl font-bold"><?php echo esc_html(efc_meteo_heure($meteo['lever'])); ?></p>
                                        </div>
                                        <div>
                                            <p class="text-sm text-black/60">Coucher</p>
                                            <p class="whitespace-nowrap text-2xl font-bold"><?php echo esc_html(efc_meteo_heure($meteo['coucher'])); ?></p>
                                        </div>
                                    </div>
                                </div>

                                <a class="btn-press flex min-h-16 flex-1 items-center justify-center rounded-full bg-white text-xl font-bold sm:text-2xl"
                                    href="https://meteo.gc.ca/fr/location/index.html?coords=48.849,-67.533" target="_blank" rel="noopener noreferrer">
                                    <?php echo esc_html(get_field('accueil_meteo_bouton')); ?>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>

                <script>
                    document.addEventListener('DOMContentLoaded', () => {
                        const widget = document.getElementById('meteo-widget');
                        if (!widget) return;

                        const animateMeteo = () => {
                            widget.classList.add('est-visible');
                            const bar = widget.querySelector('[data-meteo-bar]');
                            if (bar) {
                                requestAnimationFrame(() => {
                                    bar.style.width = bar.dataset.meteoBar + '%';
                                });
                            }

                            widget.querySelectorAll('[data-meteo-count]').forEach((el) => {
                                const target = parseInt(el.dataset.meteoCount, 10);
                                if (Number.isNaN(target)) return;
                                const duration = 700;
                                const start = performance.now();
                                const tick = (now) => {
                                    const progress = Math.min(1, (now - start) / duration);
                                    const eased = 1 - Math.pow(1 - progress, 3);
                                    el.textContent = Math.round(target * eased);
                                    if (progress < 1) {
                                        requestAnimationFrame(tick);
                                    } else {
                                        el.textContent = target;
                                    }
                                };
                                requestAnimationFrame(tick);
                            });
                        };

                        if (!('IntersectionObserver' in window)) {
                            animateMeteo();
                            return;
                        }

                        const observer = new IntersectionObserver((entries) => {
                            if (entries[0].isIntersecting) {
                                animateMeteo();
                                observer.disconnect();
                            }
                        }, {
                            threshold: 0.15
                        });

                        observer.observe(widget);
                    });
                </script>
            <?php endif; ?>
        </div>

        <!-- etat des routes -->
        <div id="etat-routes" class="vecteurs-routes relative isolate mb-14 md:mb-20 grid grid-cols-1 items-stretch gap-10 px-4 pt-8 pb-12 xl:box-content xl:h-[600px] xl:grid-cols-2 xl:gap-16 xl:pt-16">
            <!-- etoiles dans la marge (pc) -->
            <div class="vecteurs-routes__calque pointer-events-none absolute inset-0 z-30 overflow-visible" aria-hidden="true">
                <img src="<?php echo esc_url(get_template_directory_uri() . '/assets/objets/Star2.png'); ?>" alt=""
                    class="vecteur-route soutenir-attraper donation-float vecteur-route--marge absolute top-[-4%]" style="--pos: 1%; --taille: 5rem;">
                <img src="<?php echo esc_url(get_template_directory_uri() . '/assets/objets/Star5.png'); ?>" alt=""
                    class="vecteur-route soutenir-attraper donation-float donation-float-delayed vecteur-route--marge absolute top-[16%]" style="--pos: 9%; --taille: 3rem;">
                <img src="<?php echo esc_url(get_template_directory_uri() . '/assets/objets/Star3.png'); ?>" alt=""
                    class="vecteur-route soutenir-attraper donation-float vecteur-route--marge absolute top-[36%]" style="--pos: 2%; --taille: 4.5rem;">
                <img src="<?php echo esc_url(get_template_directory_uri() . '/assets/objets/Star2.png'); ?>" alt=""
                    class="vecteur-route soutenir-attraper donation-float donation-float-delayed vecteur-route--marge absolute top-[58%]" style="--pos: 9%; --taille: 3.5rem;">
                <div class="vecteur-route vecteur-route--orange-pale soutenir-attraper donation-float vecteur-route--marge absolute top-[-17rem]" style="--pos: 3%; --taille: 3.5rem;"></div>
                <img src="<?php echo esc_url(get_template_directory_uri() . '/assets/objets/Star2.png'); ?>" alt=""
                    class="vecteur-route soutenir-attraper donation-float donation-float-delayed vecteur-route--marge absolute top-[-10rem]" style="--pos: 9%; --taille: 2.5rem;">
                <div class="vecteur-route vecteur-route--orange-pale soutenir-attraper donation-float donation-float-delayed vecteur-route--libre absolute top-[-2.5rem]" style="--pos: 18%; --taille: 3rem;"></div>
                <img src="<?php echo esc_url(get_template_directory_uri() . '/assets/objets/Star5.png'); ?>" alt=""
                    class="vecteur-route soutenir-attraper donation-float vecteur-route--libre absolute top-[-1rem]" style="--pos: 31%; --taille: 2.25rem;">
                <div class="vecteur-route vecteur-route--orange-pale soutenir-attraper donation-float vecteur-route--libre absolute top-[-3rem]" style="--pos: 43%; --taille: 2.75rem;"></div>
            </div>

            <!-- avertissement routes -->
            <div class="relative z-10 min-w-0 overflow-hidden rounded-4xl bg-white p-6 lg:p-8">
                <?php if ($meteo_date) : ?>
                    <h2 class="titre-section-accueil relative z-10 mt-3 mb-3 w-auto text-4xl uppercase text-orange-light sm:text-5xl lg:w-70"><?php echo esc_html(get_field('accueil_routes_titre')); ?></h2>
                    <p class="relative z-10 archivo text-right text-xl font-bold uppercase text-white sm:text-2xl"><?php echo esc_html($meteo_date); ?></p>
                <?php else : ?>
                    <h2 class="titre-section-accueil relative z-10 mt-3 mb-3 w-auto text-4xl uppercase text-orange-light sm:text-5xl lg:w-90 lg:text-6xl"><?php echo esc_html(get_field('accueil_routes_titre')); ?></h2>
                    <p class="relative z-10 archivo text-left text-xl font-bold uppercase text-[#3d3b3b] sm:text-2xl lg:text-3xl"><?php echo esc_html(wp_date('j F Y')); ?></p>
                <?php endif; ?>

                <?php if ($meteo_announcement) : ?>
                    <h3 class="relative z-10 mb-3 text-2xl uppercase text-black sm:text-3xl"><?php echo esc_html(get_field('accueil_routes_avertissements_titre')); ?></h3>
                    <img src="<?php echo esc_url(get_template_directory_uri() . '/assets/objets/highway.png'); ?>" alt="" aria-hidden="true" class="deco-saut absolute top-14 -right-10 z-5 w-96 opacity-60 sm:w-120 lg:w-150 lg:opacity-100">
                    <div class="relative z-20 mt-10 flex min-h-[240px] flex-col gap-4 rounded-3xl bg-yellow p-6 lg:mt-15 lg:min-h-[300px]">
                        <img src="<?php echo esc_url(get_template_directory_uri() . '/assets/objets/alert.png'); ?>" alt="" aria-hidden="true" class="deco-saut absolute -top-12 left-0 w-28 sm:w-35 lg:-top-15">
                        <p class="text-base text-black sm:text-lg lg:text-[1.25rem]"><?php echo nl2br(esc_html($meteo_announcement)); ?></p>
                    </div>
                <?php else : ?>
                    <img src="<?php echo esc_url(get_template_directory_uri() . '/assets/objets/highway.png'); ?>" alt="" aria-hidden="true" class="deco-saut absolute top-16 -right-10 z-0 w-96 opacity-60 sm:w-128 lg:top-20 lg:w-175 lg:opacity-100">
                    <div class="relative z-20 mt-8 flex min-h-[220px] flex-col gap-4 rounded-3xl bg-yellow p-6 lg:mt-15 lg:min-h-[270px]">
                        <p class="text-base leading-relaxed text-black sm:text-lg lg:pt-5 lg:text-[1.35rem]">
                            <?php echo nl2br(esc_html(get_field('accueil_routes_aucun_avertissement'))); ?>
                        </p>
                    </div>
                <?php endif; ?>
            </div>

            <!-- google maps + btn quebec 511 -->
            <div class="relative z-10 h-[360px] sm:h-[420px] xl:h-full">
                <div class="carte-routes h-full">
                    <div class="carte-routes__inner">
                        <iframe src="https://www.google.com/maps/embed?pb=!1m14!1m12!1m3!1d49965.67457830342!2d-67.56261623299348!3d48.83919038373369!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!5e0!3m2!1sfr!2sca!4v1795459922725!5m2!1sfr!2sca"
                            width="100%" height="100%" style="border:0; display:block; height:100%;" allowfullscreen="" loading="lazy" referrerpolicy="strict-origin-when-cross-origin"></iframe>
                        <a class="btn-quebec511" href="https://www.quebec511.info/fr/Carte/Default.aspx" target="_blank" rel="noopener noreferrer">
                            <p class="pl-2 text-sm">Ouvrir Québec 511</p>
                            <svg viewBox="0 0 24 24" width="16" height="16" aria-hidden="true">
                                <path fill="currentColor" d="M19 19H5V5h7V3H5a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14c1.1 0 2-.9 2-2v-7h-2v7zM14 3v2h3.59l-9.83 9.83 1.41 1.41L19 6.41V10h2V3h-7z" />
                            </svg>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- boule disco (tablette/pc) -->
    <div class="relative z-20 hidden h-0 xl:block">
        <div class="disco-swing pointer-events-none absolute top-0 left-2 h-56 w-36 -translate-y-[38%] lg:left-24 lg:h-72 lg:w-48 xl:left-50 xl:h-85 xl:w-55">
            <img src="<?php echo esc_url(get_template_directory_uri() . '/assets/objets/disco-ball2.png'); ?>" alt="" aria-hidden="true" class="h-full w-full -scale-x-100 object-cover object-bottom">
        </div>
    </div>

    <!-- prochaines emissions -->
    <section id="home-upcoming" class="clip-waves2 relative z-10 -mt-(--wave-h) bg-[#fff] bg-cover bg-center pb-40 max-md:pb-32! md:max-xl:pb-40! xl:h-[916px] xl:pb-0"
        style="background-image: url('<?php echo esc_url(get_template_directory_uri() . '/assets/objets/overlay-texturepapier.png'); ?>');">
        <div class="flex items-center justify-end gap-2">
            <h2 class="titre-section-accueil mt-10 ml-auto w-auto text-right text-3xl leading-tight uppercase text-violet sm:mt-10 sm:text-5xl md:w-110 md:text-6xl md:leading-14"><?php echo esc_html(get_field('accueil_emissions_titre')); ?></h2>
            <img src="<?php echo esc_url(get_template_directory_uri() . '/assets/objets/micro.png'); ?>" alt="micro" class="micro-emissions-flottant -mt-4 w-24 shrink-0 translate-y-4 scale-105 sm:w-36 md:-mt-20 md:w-44 md:translate-y-13 lg:w-60 md:scale-110">
        </div>

        <?php
        $maintenant        = new DateTime('now', wp_timezone());
        $jours             = ['dimanche', 'lundi', 'mardi', 'mercredi', 'jeudi', 'vendredi', 'samedi'];
        $jour_actuel       = $jours[(int) $maintenant->format('w')];
        $minutes_actuelles = (int) $maintenant->format('G') * 60 + (int) $maintenant->format('i');

        $emissions_du_jour    = [];
        $toutes_les_emissions = get_posts(['post_type' => 'programme', 'numberposts' => -1]);

        foreach ($toutes_les_emissions as $emission) {
            if (efc_jour_emission($emission->ID) !== $jour_actuel) {
                continue;
            }
            $debut = efc_heure_en_minutes(get_field('time_start', $emission->ID));
            $fin   = efc_heure_en_minutes(get_field('time_end', $emission->ID));
            if ($debut === null || $fin === null) {
                continue;
            }
            if ($fin <= $debut) {
                $fin += 1440;
            }
            $emissions_du_jour[] = [
                'id'    => $emission->ID,
                'titre' => get_the_title($emission),
                'debut' => $debut,
                'fin'   => $fin,
            ];
        }

        usort($emissions_du_jour, fn($a, $b) => $a['debut'] <=> $b['debut']);

        $index_en_cours = null;
        foreach ($emissions_du_jour as $index => $emission) {
            if ($emission['debut'] <= $minutes_actuelles && $minutes_actuelles < $emission['fin']) {
                $index_en_cours = $index;
                break;
            }
        }
        if ($index_en_cours === null) {
            foreach ($emissions_du_jour as $index => $emission) {
                if ($emission['debut'] > $minutes_actuelles) {
                    $index_en_cours = $index;
                    break;
                }
            }
        }
        ?>

        <?php if ($index_en_cours !== null) :
            $id_en_cours = $emissions_du_jour[$index_en_cours]['id'];
            $depart      = max(0, $index_en_cours - 1);
            $cartes      = array_slice($emissions_du_jour, $depart, 4);
        ?>
            <div class="carrousel-emissions-accueil mt-8 flex items-end gap-3 overflow-x-auto px-4 pt-4 pb-4"
                role="region" aria-label="Émissions du jour" tabindex="0">
                <?php
                $position_en_cours = $index_en_cours - $depart;
                foreach ($cartes as $position => $carte) :
                    $est_en_cours = $carte['id'] === $id_en_cours;
                    $est_passee   = $carte['fin'] <= $minutes_actuelles;
                    $cache_tablette = $est_passee || $position > $position_en_cours + 2;
                    $image        = efc_image_en_cours($carte['id']);
                    $heure        = sprintf('%02d:%02d', intdiv($carte['debut'], 60) % 24, $carte['debut'] % 60);
                    if ($est_passee) {
                        $statut = 'Passé';
                    } elseif ($carte['debut'] <= $minutes_actuelles) {
                        $statut = 'Maintenant';
                    } else {
                        $statut = 'Prochainement';
                    }
                    $description = get_field('description', $carte['id']) ?: get_post_field('post_content', $carte['id']);
                ?>
                    <a href="<?php echo esc_url(get_permalink($carte['id'])); ?>"
                        class="carte-emission-accueil group shrink-0 no-underline <?php echo $est_en_cours ? 'est-en-cours' : ''; ?> <?php echo $cache_tablette ? 'md:max-xl:hidden' : ''; ?>">
                        <p class="archivo mb-2 text-2xl sm:text-3xl <?php echo $est_en_cours ? 'text-violet' : 'text-gray-400'; ?>">
                            <?php echo esc_html($heure); ?>
                        </p>
                        <div class="carte-emission-accueil__visuel overflow-hidden rounded-3xl <?php echo $est_en_cours ? 'bg-black' : 'bg-gray-200'; ?>">
                            <?php if ($image) : ?>
                                <img src="<?php echo esc_url($image); ?>" alt="<?php echo esc_attr($carte['titre']); ?>"
                                    class="carte-emission-accueil__image block h-full w-full object-cover">
                            <?php endif; ?>
                            <div class="carte-emission-accueil__details flex flex-col justify-center gap-2 text-white">
                                <span class="self-start rounded-full bg-orange px-3 py-1 text-xs font-bold uppercase"><?php echo esc_html($statut); ?></span>
                                <h3 class="archivo text-xl uppercase"><?php echo esc_html($carte['titre']); ?></h3>
                                <p class="text-sm"><?php echo esc_html(wp_trim_words(wp_strip_all_tags($description), 25)); ?></p>
                            </div>
                        </div>
                    </a>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>

        <div class="mt-4 mr-4 ml-auto flex w-full max-w-[260px] md:w-[280px]">
            <a class="btn-press flex min-h-14 flex-1 items-center justify-center rounded-full bg-white text-xl font-bold sm:min-h-16 sm:text-2xl"
                href="<?php echo esc_url(efc_get_template_page_url('templates/template-programmation.php', '/programmation/')); ?>">
                <?php echo esc_html(get_field('accueil_emissions_bouton')); ?>
            </a>
        </div>
    </section>

    <!-- vague -->
    <svg class="hero-wave full-bleed relative z-10 -mt-16 -mb-px block h-16 w-full text-violet md:-mt-24 md:h-24" viewBox="0 0 1440 100"
        preserveAspectRatio="none" aria-hidden="true">
        <path fill="currentColor"
            d="M0 40 Q 60 0 120 40 T 240 40 T 360 40 T 480 40 T 600 40 T 720 40 T 840 40 T 960 40 T 1080 40 T 1200 40 T 1320 40 T 1440 40 V100 H0 Z" />
    </svg>

    <!-- dernieres nouvelles -->
    <section id="home-news" class="relative z-10 overflow-x-clip bg-violet bg-cover bg-center pb-16 md:pb-24">
        <div class="grid grid-cols-1 items-start gap-10 px-4 pt-16 pb-12 md:pt-16 xl:pt-12 xl:grid-cols-[28rem_1fr] xl:gap-16">
            <!-- gauche : titre + btn -->
            <div class="mt-3 w-full -rotate-2 md:mx-auto md:max-w-[800px] xl:mx-0 xl:max-w-none xl:-rotate-3">
                <div class="mb-6 flex items-end gap-3 md:items-center xl:mb-12 xl:items-end">
                    <img src="<?php echo esc_url(get_template_directory_uri() . '/assets/objets/megaphone-orange.png'); ?>" alt="" aria-hidden="true"
                        class="deco-saut deco-saut--transform pointer-events-none hidden w-48 rotate-2 xl:block xl:w-110 xl:absolute xl:translate-y-75 xl:-translate-x-60">
                    <h2 class="titre-section-accueil relative w-full text-left text-4xl leading-tight uppercase text-white sm:text-5xl md:w-auto md:text-6xl md:leading-14 xl:left-25 xl:w-110 xl:text-right">
                        <?php echo esc_html(get_field('accueil_nouvelles_titre')); ?>
                    </h2>
                </div>
                <p class="w-full text-lg font-light leading-snug text-white sm:text-xl md:max-w-[640px] md:text-[26px] xl:ml-10 xl:w-[500px]">
                    <?php echo esc_html(get_field('accueil_nouvelles_intro')); ?>
                </p>
                <div class="mt-8 flex items-center justify-start gap-4 md:justify-end rotate-2 md:mt-6 md:rotate-3 xl:mt-12">
                    <a class="btn-press flex min-h-14 w-[220px] shrink-0 items-center justify-center rounded-full bg-white text-xl font-bold sm:min-h-16 sm:w-[250px] sm:text-2xl"
                        href="<?php echo esc_url(get_post_type_archive_link('post')); ?>">
                        <?php echo esc_html(get_field('accueil_nouvelles_bouton')); ?>
                    </a>
                </div>
            </div>

            <!-- droite : les 3 dernieres -->
            <div class="w-full min-w-0 max-w-[800px] justify-self-center self-start xl:justify-self-end">
                <div class="grid grid-cols-1 items-start gap-6 sm:grid-cols-3">
                    <?php
                    $dernieres_nouvelles = get_posts([
                        'post_type'   => 'post',
                        'numberposts' => 3,
                        'orderby'     => 'date',
                        'order'       => 'DESC',
                    ]);
                    foreach ($dernieres_nouvelles as $nouvelle) :
                        $image      = get_the_post_thumbnail_url($nouvelle->ID, 'medium');
                        $titre      = get_the_title($nouvelle);
                        $date       = get_the_date('j M. Y', $nouvelle);
                        $lien       = get_permalink($nouvelle);
                        $categories = get_the_category($nouvelle->ID);
                    ?>
                        <a href="<?php echo esc_url($lien); ?>" class="home-news-card group min-w-0 no-underline">
                            <div class="btn-press flex flex-col overflow-hidden rounded-3xl bg-white sm:h-[450px]">
                                <div class="h-52 shrink-0 overflow-hidden bg-gray-200 sm:h-[250px]">
                                    <?php if ($image) : ?>
                                        <img src="<?php echo esc_url($image); ?>" alt="<?php echo esc_attr($titre); ?>" class="h-full w-full object-cover transition-transform duration-300 group-hover:scale-105">
                                    <?php endif; ?>
                                </div>
                                <div class="flex flex-1 flex-col gap-2 p-5">
                                    <?php if (!empty($categories)) : ?>
                                        <p class="text-xs font-bold tracking-widest uppercase text-orange"><?php echo esc_html($categories[0]->name); ?></p>
                                    <?php endif; ?>
                                    <h3 class="line-clamp-3 min-h-[4.125em] text-lg font-bold leading-snug text-black"><?php echo esc_html($titre); ?></h3>
                                    <p class="mt-auto text-sm text-black/40"><?php echo esc_html($date); ?></p>
                                </div>
                            </div>
                        </a>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
    </section>

    <!-- concours + bingo -->
    <section id="home-contests" class="clip-waves2 relative z-10 -mt-(--wave-h) overflow-hidden bg-beige pb-16! md:max-xl:pt-17! md:max-xl:pb-24! xl:pb-12!">
        <?php
        $maintenant       = current_time('timestamp');
        $concours_accueil = [];
        foreach (get_posts(['post_type' => 'concours', 'numberposts' => -1]) as $concours) {
            $fin_brute = function_exists('get_field') ? get_field('concours_date_time_end', $concours->ID) : '';
            $fin_date  = $fin_brute ? DateTime::createFromFormat('d/m/Y g:i a', $fin_brute, wp_timezone()) : false;
            $fin_ts    = $fin_date ? $fin_date->getTimestamp() : ($fin_brute ? strtotime($fin_brute) : false);
            if ($fin_ts && $fin_ts < $maintenant) {
                continue;
            }
            $concours_accueil[] = $concours;
            if (count($concours_accueil) === 4) {
                break;
            }
        }

        $pages_concours = get_pages(['meta_key' => '_wp_page_template', 'meta_value' => 'templates/template-concours.php'])
            ?: get_pages(['meta_key' => '_wp_page_template', 'meta_value' => 'template-concours.php']);
        $url_concours = !empty($pages_concours) ? get_permalink($pages_concours[0]->ID) : home_url('/');
        ?>
        <!-- fond plage -->
        <img src="<?php echo esc_url(get_template_directory_uri() . '/assets/objets/plage.png'); ?>" alt="" aria-hidden="true"
            class="pointer-events-none absolute inset-y-0 left-0 hidden h-full w-1/3 object-cover xl:block">
        <img src="<?php echo esc_url(get_template_directory_uri() . '/assets/objets/plage mobile.png'); ?>" alt="" aria-hidden="true"
            class="pointer-events-none absolute inset-0 h-full w-full object-cover object-top opacity-50 xl:hidden">

        <div class="relative grid grid-cols-1 items-center gap-10 px-4 py-12 xl:grid-cols-[1fr_34rem] xl:gap-24">
            <!-- cards concours -->
            <div class="order-2 flex w-full max-w-[800px] min-w-0 flex-col md:max-w-none xl:max-w-[800px] gap-5 justify-self-start xl:order-none xl:w-[80%] xl:gap-6">
                <?php if ($concours_accueil) : ?>
                    <?php foreach ($concours_accueil as $concours) : ?>
                        <a href="<?php echo esc_url(get_permalink($concours)); ?>"
                            class="home-contest-card flex w-full flex-col items-stretch gap-3 rounded-3xl bg-white p-3 no-underline transition-transform duration-300 hover:scale-103 sm:flex-row sm:items-center sm:gap-4">
                            <div class="h-44 w-full shrink-0 overflow-hidden rounded-2xl bg-gray-200 sm:h-[150px] sm:w-[130px] sm:rounded-r-none sm:rounded-l-2xl">
                                <?php if (has_post_thumbnail($concours)) : ?>
                                    <?php echo get_the_post_thumbnail($concours, 'medium', ['class' => 'h-full w-full object-cover']); ?>
                                <?php endif; ?>
                            </div>
                            <div class="flex min-w-0 flex-col gap-1 px-1 pb-1 sm:px-0 sm:pb-0">
                                <span class="mb-1 self-start rounded-full bg-orange px-3 py-1 text-xs font-bold uppercase text-white">En cours</span>
                                <h3 class="text-lg font-bold leading-snug text-black"><?php echo esc_html(get_the_title($concours)); ?></h3>
                                <p class="pr-2 text-sm leading-snug text-black/60"><?php echo esc_html(has_excerpt($concours) ? get_the_excerpt($concours) : wp_trim_words(wp_strip_all_tags($concours->post_content), 25)); ?></p>
                            </div>
                        </a>
                    <?php endforeach; ?>
                <?php else : ?>
                    <div class="rounded-3xl bg-white/90 p-5">
                        <h3 class="archivo text-sm uppercase text-black"><?php echo esc_html(get_field('accueil_concours_vide_titre')); ?></h3>
                        <p class="text-lg text-black/80 xl:text-[26px]"><?php echo esc_html(get_field('accueil_concours_vide_texte')); ?></p>
                    </div>
                <?php endif; ?>
            </div>

            <!-- titre + mascotte + btn -->
            <div class="relative order-1 flex flex-col items-start text-left text-black xl:order-none xl:items-end xl:text-right">
                <!-- radio + points -->
                <div class="relative hidden h-[200px] w-[220px] xl:mr-16 xl:block xl:h-[300px] xl:w-[340px]">
                    <img src="<?php echo esc_url(get_template_directory_uri() . '/assets/objets/rond-points.png'); ?>" alt="" aria-hidden="true"
                        class="meteo-sun-spin absolute inset-0 h-full w-full translate-x-30 translate-15 scale-135 object-contain">
                    <img src="<?php echo esc_url(get_template_directory_uri() . '/assets/objets/radio.png'); ?>" alt="" aria-hidden="true"
                        class="deco-saut deco-saut--transform absolute top-[35%] left-1/2 w-[100px] -translate-x-1/2 -translate-y-25 rotate-20 xl:w-[140px]">
                </div>

                <!-- titre + fleches -->
                <div class="relative flex items-center gap-3 xl:-mt-28 xl:-translate-x-12">
                    <h2 class="titre-section-accueil text-left text-4xl leading-[0.95] uppercase text-black sm:text-5xl xl:whitespace-nowrap xl:text-right xl:text-6xl">
                        <?php echo nl2br(esc_html(get_field('accueil_concours_titre'))); ?>
                    </h2>
                    <img src="<?php echo esc_url(get_template_directory_uri() . '/assets/objets/2fleches.png'); ?>" alt="" aria-hidden="true"
                        class="deco-saut w-16 shrink-0 rotate-6 sm:w-24 xl:w-[150px]">
                </div>

                <p class="z-10 mt-4 w-full text-lg font-light leading-snug text-black sm:mt-6 sm:text-xl xl:text-[26px]">
                    <?php echo esc_html(get_field('accueil_concours_intro')); ?>
                </p>

                <!-- mascotte + voir plus -->
                <div class="mt-6 flex w-full flex-row-reverse items-center justify-between gap-4 xl:mt-2 xl:flex-row xl:pl-12">
                    <button type="button" class="programme-hero__mascot mascotte-concours-accueil !w-24 !basis-24 sm:!w-32 sm:!basis-32 xl:!w-[150px] xl:!basis-[150px]" aria-label="Faire sauter la mascotte">
                        <img class="programme-hero__mascot-image xl:translate-x-20 xl:translate-y-18"
                            src="<?php echo esc_url(get_template_directory_uri() . '/assets/objets/Personnage.png'); ?>"
                            alt="" aria-hidden="true">
                        <span class="programme-hero__note programme-hero__note--one" aria-hidden="true">♪</span>
                        <span class="programme-hero__note programme-hero__note--two" aria-hidden="true">♫</span>
                        <span class="programme-hero__note programme-hero__note--three" aria-hidden="true">♪</span>
                    </button>
                    <a class="btn-press flex min-h-14 w-[180px] shrink-0 items-center justify-center rounded-full bg-violet text-xl font-bold text-white xl:-mt-10 xl:w-[250px] xl:text-2xl"
                        href="<?php echo esc_url($url_concours); ?>">
                        <?php echo esc_html(get_field('accueil_concours_bouton')); ?>
                    </a>
                </div>
            </div>
        </div>
    </section>

    <!-- vie locale -->
    <?php
    $vie_locale_slugs = static function ($raw): array {
        $slugs = [];
        foreach ((array) $raw as $item) {
            $val     = is_array($item) ? ($item['value'] ?? ($item['label'] ?? '')) : (string) $item;
            $slug    = sanitize_title($val);
            $slugs[] = $slug === 'avis-de-deces' ? 'avis-deces' : $slug;
        }
        return $slugs;
    };

    $vie_locale = ['anniversaires' => [], 'annonces' => [], 'commerces' => [], 'emplois' => [], 'avis-deces' => []];
    foreach (get_posts(['post_type' => 'vitrine', 'numberposts' => -1, 'orderby' => 'date', 'order' => 'DESC']) as $v_post) {
        $raw_cat = function_exists('get_field') ? get_field('vitrine_categorie', $v_post->ID) : [];
        foreach ($vie_locale_slugs($raw_cat) as $slug) {
            if (isset($vie_locale[$slug])) {
                $vie_locale[$slug][] = $v_post;
            }
        }
    }

    $vie_locale_image = static function (array $posts): string {
        foreach ($posts as $p) {
            $img = function_exists('get_field') ? get_field('vitrine_image', $p->ID) : '';
            $url = is_array($img) ? ($img['sizes']['medium_large'] ?? $img['url'] ?? '') : (string) $img;
            if (!$url && has_post_thumbnail($p->ID)) {
                $url = get_the_post_thumbnail_url($p->ID, 'medium_large');
            }
            if ($url) {
                return $url;
            }
        }
        return '';
    };

    $vie_locale_cartes = [
        'annonces'   => ['titre' => get_field('accueil_annonces_titre'),   'texte' => get_field('accueil_annonces_texte')],
        'commerces'  => ['titre' => get_field('accueil_commerces_titre'),  'texte' => get_field('accueil_commerces_texte')],
        'emplois'    => ['titre' => get_field('accueil_emplois_titre'),    'texte' => get_field('accueil_emplois_texte')],
        'avis-deces' => ['titre' => get_field('accueil_avis_deces_titre'), 'texte' => get_field('accueil_avis_deces_texte'), 'image' => 'https://projet4.timmatane.ca/2026/efc/eq1/wp-content/uploads/2026/12/david-tomaseti-AaZlf5FgUws-unsplash-scaled-e1796674816257.jpg'],
    ];

    $url_vitrine = static fn(string $slug): string => add_query_arg('filtre_vitrine', $slug, $url_concours) . '#vitrine-locale';

    $carte_vie_locale = static function (string $slug, string $classes = '') use ($vie_locale, $vie_locale_cartes, $vie_locale_image, $url_vitrine): void {
        $carte = $vie_locale_cartes[$slug];
        $posts = $vie_locale[$slug];
        $image = $carte['image'] ?? $vie_locale_image($posts);
        $date  = !empty($posts) ? get_the_date('j M. Y', $posts[0]) : '';
    ?>
        <a href="<?php echo esc_url($url_vitrine($slug)); ?>"
            class="carte-vie-locale carte-vie-locale-reveal btn-press group relative z-10 flex flex-col overflow-hidden rounded-3xl bg-white no-underline sm:min-h-[300px] sm:flex-row <?php echo esc_attr($classes); ?>">
            <div class="order-2 flex flex-1 flex-col gap-2.5 p-5 sm:order-1 sm:gap-3 sm:p-6">
                <?php if ($date) : ?>
                    <p class="text-sm text-black/70"><?php echo esc_html($date); ?></p>
                <?php endif; ?>
                <h3 class="font-title text-2xl font-black uppercase leading-none text-purple sm:text-3xl lg:text-4xl"><?php echo nl2br(esc_html($carte['titre'])); ?></h3>
                <p class="text-base leading-snug text-black sm:text-lg"><?php echo esc_html($carte['texte']); ?></p>
            </div>
            <?php if ($image) : ?>
                <div class="order-1 h-44 w-full shrink-0 overflow-hidden bg-gray-200 sm:order-2 sm:h-auto sm:w-[38%]">
                    <img src="<?php echo esc_url($image); ?>" alt="" class="h-full w-full object-cover transition-transform duration-300 group-hover:scale-105">
                </div>
            <?php endif; ?>
        </a>
    <?php
    };
    ?>
    <section id="home-vie-locale" class="clip-waves2 relative z-10 -mt-(--wave-h) overflow-hidden bg-yellow pb-12! md:max-xl:pb-12! xl:pb-24!">
        <img src="<?php echo esc_url(get_template_directory_uri() . '/assets/objets/vecteur4.png'); ?>" alt="" aria-hidden="true"
            class="pointer-events-none absolute inset-x-0 top-35 z-0 hidden w-350 max-w-none translate-x-100 opacity-85 lg:block">

        <div class="relative px-4 py-12">
            <h2 class="titre-section-accueil mb-10 -rotate-2 text-[10.5vw] leading-tight uppercase text-white max-sm:-mx-2 max-sm:text-center sm:mb-12 sm:-rotate-3 sm:text-6xl sm:leading-14">
                <span class="inline-flex items-center gap-[1.5vw] whitespace-nowrap sm:gap-3">
                    <svg class="w-[11vw] shrink-0 -translate-y-3 text-violet sm:w-16 sm:-translate-y-5" viewBox="-5 -5 60 96" fill="none" aria-hidden="true">
                        <path d="M25 3L44 19M4 40L30 47M1 78L25 74" stroke="currentColor" stroke-width="7" stroke-linecap="round" />
                    </svg>
                    <span><?php echo esc_html(get_field('accueil_vie_locale_titre')); ?></span>
                    <svg class="w-[11vw] shrink-0 -translate-y-3 -scale-x-100 text-violet sm:w-16 sm:-translate-y-5" viewBox="-5 -5 60 96" fill="none" aria-hidden="true">
                        <path d="M25 3L44 19M4 40L30 47M1 78L25 74" stroke="currentColor" stroke-width="7" stroke-linecap="round" />
                    </svg>
                </span>
            </h2>

            <div class="relative mx-auto grid max-w-[1400px] grid-cols-1 gap-8 lg:grid-cols-[minmax(0,6fr)_minmax(0,5fr)] lg:gap-x-12 lg:gap-y-10 xl:grid-cols-[6fr_5fr] xl:gap-x-16">
                <img src="<?php echo esc_url(get_template_directory_uri() . '/assets/objets/bouledisco2.png'); ?>" alt="" aria-hidden="true"
                    class="deco-saut absolute -top-78 -right-75 z-0 hidden w-130 -scale-x-100 xl:block">

                <!-- gauche -->
                <div class="flex flex-col gap-8 md:gap-12">
                    <!-- anniversaires -->
                    <div class="carte-vie-locale-reveal btn-press relative z-10 -rotate-1 rounded-3xl bg-white p-5 sm:-rotate-3 sm:p-8 md:p-12 lg:p-8 xl:p-12">
                        <img src="<?php echo esc_url(get_template_directory_uri() . '/assets/objets/sun 1.png'); ?>" alt="" aria-hidden="true"
                            class="pointer-events-none meteo-sun-spin absolute -top-40 -right-40 z-20 hidden w-90 lg:block">
                        <h3 class="font-title text-3xl font-black uppercase leading-none text-purple break-words sm:text-5xl md:text-6xl lg:text-4xl xl:text-6xl"><?php echo esc_html(get_field('accueil_anniversaires_titre')); ?></h3>
                        <p class="mt-3 text-lg leading-tight text-black/80 sm:text-2xl"><?php echo esc_html(get_field('accueil_anniversaires_intro')); ?></p>
                        <ul class="mt-6 flex flex-col gap-2">
                            <?php if (empty($vie_locale['anniversaires'])) : ?>
                                <li class="text-lg text-black/60 sm:text-xl"><?php echo esc_html(get_field('accueil_anniversaires_vide')); ?></li>
                            <?php endif; ?>
                            <?php foreach (array_slice($vie_locale['anniversaires'], 0, 10) as $fete) :
                                $ville = function_exists('get_field') ? get_field('vitrine_sous_titre', $fete->ID) : '';
                            ?>
                                <li class="flex flex-wrap items-baseline gap-x-3 gap-y-0.5">
                                    <a href="<?php echo esc_url(get_permalink($fete)); ?>" class="font-title text-xl font-black uppercase text-black no-underline transition-colors ease-in hover:text-purple sm:text-2xl"><?php echo esc_html(get_the_title($fete)); ?></a>
                                    <?php if ($ville) : ?>
                                        <span class="text-sm font-semibold text-orange"><?php echo esc_html($ville); ?></span>
                                    <?php endif; ?>
                                </li>
                            <?php endforeach; ?>
                        </ul>
                    </div>

                    <div class="relative">
                        <img src="<?php echo esc_url(get_template_directory_uri() . '/assets/objets/bags 1.png'); ?>" alt="" aria-hidden="true"
                            class="deco-saut deco-saut--transform absolute top-1/2 -left-65 z-20 hidden w-75 -translate-y-90 xl:block">
                        <?php $carte_vie_locale('commerces', '-rotate-1 sm:-rotate-3 lg:translate-x-6 xl:translate-x-10'); ?>
                    </div>
                    <div class="relative">
                        <?php $carte_vie_locale('avis-deces', '-rotate-1 sm:-rotate-3 xl:-translate-x-6'); ?>
                        <img src="<?php echo esc_url(get_template_directory_uri() . '/assets/objets/flowers 1.png'); ?>" alt="" aria-hidden="true"
                            class="deco-saut absolute -bottom-43 -right-45 z-30 hidden w-74 xl:block">
                    </div>
                </div>

                <!-- droite -->
                <div class="flex flex-col gap-8 md:gap-12 lg:pt-48">
                    <?php $carte_vie_locale('annonces', 'rotate-1 sm:rotate-3'); ?>
                    <?php $carte_vie_locale('emplois', 'rotate-1 sm:rotate-2 xl:translate-x-6'); ?>
                </div>
            </div>
        </div>
    </section>

    <!-- vague -->
    <svg class="hero-wave full-bleed relative z-20 -mt-5 -mb-12 block h-16 w-full rotate-180 text-yellow md:-mb-24 md:h-24" viewBox="0 0 1440 100"
        preserveAspectRatio="none" aria-hidden="true">
        <path fill="currentColor"
            d="M0 40 Q 60 0 120 40 T 240 40 T 360 40 T 480 40 T 600 40 T 720 40 T 840 40 T 960 40 T 1080 40 T 1200 40 T 1320 40 T 1440 40 V100 H0 Z" />
    </svg>

    <!-- pubs -->
    <section id="home-publicitaires" class="relative z-10 min-h-[500px] bg-[#fff] bg-cover bg-center pt-24 pb-24 md:min-h-[600px] md:pt-36 md:pb-32"
        style="background-image: url('<?php echo esc_url(get_template_directory_uri() . '/assets/objets/overlay-texturepapier.png'); ?>');">
        <div class="flex flex-col gap-10 px-4 xl:flex-row-reverse xl:items-center xl:justify-between">
            <div class="w-full text-left xl:max-w-[520px] xl:mr-10 xl:ml-auto xl:text-right">
                <h2 class="titre-section-accueil mt-4 mb-6 w-full text-left text-4xl leading-none uppercase text-orange sm:text-5xl xl:mt-10 xl:mb-12 xl:text-right xl:text-6xl xl:leading-14">
                    <?php echo esc_html(get_field('accueil_pubs_titre')); ?>
                </h2>
                <p class="mt-2 w-full max-w-[520px] xl:max-w-none text-lg font-light leading-snug text-black sm:text-xl xl:text-[26px]">
                    <?php echo esc_html(get_field('accueil_pubs_intro')); ?>
                </p>
                <a class="btn-press mt-6 flex min-h-14 w-[220px] items-center justify-center rounded-full bg-white text-xl font-bold sm:min-h-16 sm:w-[250px] sm:text-2xl md:ml-auto"
                    href="<?php echo esc_url(efc_get_template_page_url('templates/template-annonceurs.php', '/annonceurs/')); ?>">
                    <?php echo esc_html(get_field('accueil_pubs_bouton')); ?>
                </a>
            </div>

            <div class="grid w-full max-w-[600px] grid-cols-2 place-items-center gap-6 p-2 sm:gap-10 sm:p-4 md:max-w-none md:grid-cols-3 xl:max-w-[800px]">
                <?php for ($i = 1; $i <= 8; $i++) :
                    $logo = get_field($i === 1 ? 'logo' : 'logo' . $i);
                    if (empty($logo['url'])) {
                        continue;
                    }
                ?>
                    <img class="max-h-24 object-contain transition-transform duration-300 ease-in-out hover:scale-105 sm:max-h-28"
                        src="<?php echo esc_url($logo['url']); ?>"
                        alt="<?php echo esc_attr($logo['alt'] ?: $logo['title']); ?>">
                <?php endfor; ?>
            </div>
        </div>
    </section>

    <!-- nous soutenir -->
    <section id="home-soutenir" class="clip-waves2 relative z-10 -mt-(--wave-h) overflow-hidden bg-orange pb-8! md:max-xl:pb-6! xl:pb-16!">
        <div class="relative grid grid-cols-1 items-center gap-12 px-4 pt-12 lg:grid-cols-2 lg:gap-20 lg:pt-20">
            <!-- texte + btn -->
            <div class="relative flex flex-col items-start">
                <div class="mb-4 -rotate-1 sm:mb-6 sm:-rotate-2">
                    <h2 class="titre-section-accueil relative mb-6 inline-block text-4xl leading-none uppercase text-white sm:text-5xl md:mb-8 md:text-6xl md:leading-14">
                        <?php echo esc_html(get_field('accueil_soutenir_titre')); ?>
                    </h2>
                    <p class="soutenir-accueil-reveal max-w-[440px] text-lg font-light leading-snug text-white sm:text-xl lg:text-[26px]">
                        <?php echo esc_html(get_field('accueil_soutenir_intro')); ?>
                    </p>
                </div>
                <a class="soutenir-accueil-reveal btn-press mt-6 flex md:self-end xl:self-auto min-h-14 w-[220px] items-center justify-center rounded-full bg-violet text-xl font-bold text-white sm:mt-10 sm:min-h-16 sm:w-[250px] sm:text-2xl"
                    href="<?php echo esc_url(efc_get_template_page_url('templates/template-soutenir.php', '/soutenir/')); ?>">
                    <?php echo esc_html(get_field('accueil_soutenir_bouton')); ?>
                </a>
            </div>

            <!-- photo studio + merci -->
            <div class="soutenir-accueil-reveal relative mt-8 mb-10 lg:mt-0 lg:mb-0">
                <img src="<?php echo esc_url(get_template_directory_uri() . '/assets/objets/antenne.png'); ?>" alt="" aria-hidden="true"
                    class="pointer-events-none absolute -top-14 left-4 z-20 hidden w-24 sm:-top-20 sm:left-10 sm:w-32 md:-top-24 md:w-40 xl:block">
                <img class="relative z-10 aspect-[4/3] w-full rounded-3xl object-cover grayscale xl:w-[80%] xl:translate-x-28"
                    src="<?php echo esc_url(get_template_directory_uri() . '/assets/objets/photo-équipe1.png'); ?>"
                    alt="L’équipe de la radio en studio">
                <span class="pointer-events-none absolute -bottom-8 right-2 z-20 -rotate-6 text-5xl italic text-white lg:-bottom-10 lg:text-6xl xl:-right-10 xl:text-7xl"
                    style="font-family: 'Segoe Script', 'Brush Script MT', 'Lucida Handwriting', cursive;" aria-hidden="true">
                    <?php echo esc_html(get_field('accueil_soutenir_merci')); ?>
                </span>
            </div>
        </div>
    </section>

    <!-- vague du bas -->
    <svg class="hero-wave full-bleed relative z-10 -mt-px -mb-16 block h-16 w-full rotate-180 text-orange md:-mb-24 md:h-24" viewBox="0 0 1440 100"
        preserveAspectRatio="none" aria-hidden="true">
        <path fill="currentColor"
            d="M0 40 Q 60 0 120 40 T 240 40 T 360 40 T 480 40 T 600 40 T 720 40 T 840 40 T 960 40 T 1080 40 T 1200 40 T 1320 40 T 1440 40 V100 H0 Z" />
    </svg>
</main>

<?php get_footer(); ?>