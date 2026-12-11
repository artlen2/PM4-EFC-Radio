<?php get_header(); ?>
<svg class="hero-wave relative z-10 -mt-px -mb-px block h-16 w-full rotate-180 text-[#fdbe00] md:h-24" style="background-color: transparent;" viewBox="0 0 1440 100"
    preserveAspectRatio="none" aria-hidden="true">
    <path fill="currentColor"
        d="M0 40 Q 60 0 120 40 T 240 40 T 360 40 T 480 40 T 600 40 T 720 40 T 840 40 T 960 40 T 1080 40 T 1200 40 T 1320 40 T 1440 40 V100 H0 Z" />
</svg>
<main class="container mx-auto px-4 bg-beige">
    <!-- Météo -->
    <?php
    $meteo_announcement = get_field('meteo-announcement');
    $meteo_date = get_field('meteo-date');

    // météo en direct (includes/meteo.php)
    $meteo = function_exists('efc_get_meteo') ? efc_get_meteo() : null;

    ?>
    <section id="section-meteo" class="section-meteo flow-root relative z-0 -mt-14 md:-mt-22 pt-14 md:pt-28" style="--fond-meteo: url('<?php echo esc_url(get_template_directory_uri() . '/images/fond-meteo.png'); ?>'); --fond-meteo-mobile: url('<?php echo esc_url(get_template_directory_uri() . '/assets/objets/ciel mobile.png'); ?>');">
        <div class="grid grid-cols-1 lg:grid-cols-[28rem_1fr] gap-16 items-start px-4 py-12">

            <!-- titre et texte -->
            <div class="mb-16 lg:mb-0 -rotate-3 mt-3">
                <div>
                    <h2 class="titre-section-accueil titre-section-accueil--meteo text-orange text-right uppercase">En direct de la région</h2>
                    <button type="button" class="mascotte-meteo" aria-label="Faire sauter le personnage">
                        <img src="<?php echo esc_url(get_template_directory_uri() . '/assets/objets/Personnage2.png'); ?>" alt="" aria-hidden="true" class="w-60 -mt-35 -translate-x-10 rotate-2">
                        <span class="mascotte-meteo__note-musicale mascotte-meteo__note-musicale--one" aria-hidden="true">♪</span>
                        <span class="mascotte-meteo__note-musicale mascotte-meteo__note-musicale--two" aria-hidden="true">♫</span>
                        <span class="mascotte-meteo__note-musicale mascotte-meteo__note-musicale--three" aria-hidden="true">♪</span>
                    </button>
                </div>
                <p class="text-3xl font-light ml-10">Ici, vous trouverez un aperçu
                    des principales conditions
                    météorologiques, des vents,
                    des marées et de l'état des routes afin
                    de rester informés et de
                    vous déplacer en toute
                    sécurité.</p>
            </div>

            <!-- météo -->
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
                <div id="meteo-widget" class="meteo-widget relative min-w-0 bg-white rounded-[3rem] p-5 lg:p-6">

                    <img src="<?php echo esc_url(get_template_directory_uri() . '/assets/objets/soleil.png'); ?>" alt="" class="meteo-sun-spin pointer-events-none absolute -top-16 right-28 w-40 hidden md:block">
                    <img src="<?php echo esc_url(get_template_directory_uri() . '/assets/objets/nuage.png'); ?>" alt="" class="meteo-cloud-float pointer-events-none absolute -top-14 -right-12 w-64 hidden md:block">

                    <h2 class="titre-section-accueil text-5xl uppercase mb-3 text-orange-light">Météo</h2>

                    <div class="flex flex-col gap-4">

                        <div class="grid grid-cols-1 xl:grid-cols-[2fr_3fr] gap-8 xl:gap-10 bg-blue text-white rounded-[2rem] p-5 lg:p-6">
                            <!-- maintenant -->
                            <div class="flex flex-col justify-between gap-2">
                                <div>
                                    <h3 class="text-2xl uppercase leading-none">Matane, QC</h3>
                                    <p class="mt-1 text-xs opacity-80">Mis à jour il y a <?php echo esc_html(human_time_diff($meteo['mis_a_jour'])); ?></p>
                                </div>
                                <div class="flex items-center justify-end gap-3 py-2 sm:py-0 sm:-translate-y-2">
                                    <img class="meteo-icon-float size-18 mr-2" src="<?php echo esc_url(efc_meteo_icone($meteo['code'], $meteo['jour'])); ?>" alt="<?php echo esc_attr(efc_meteo_description($meteo['code'])); ?>">
                                    <p class="font-title font-black text-6xl leading-none">
                                        <span data-meteo-count="<?php echo esc_attr($meteo['temp']); ?>"><?php echo esc_html($meteo['temp']); ?></span>°
                                    </p>
                                </div>
                                <p class="text-xs opacity-90 sm:-mt-3">Ressenti <?php echo esc_html($meteo['ressenti']); ?>° · Max <?php echo esc_html($meteo['max']); ?>° · Min <?php echo esc_html($meteo['min']); ?>°</p>
                            </div>

                            <!-- prochaines heures -->
                            <div class="flex flex-col gap-3">
                                <h4 class="text-sm text-white font-title font-black uppercase tracking-wide">Prochaines heures</h4>
                                <ul class="grid grid-cols-3 sm:grid-cols-6 gap-2">
                                    <?php foreach ($meteo['prochaines'] as $i => $heure) : ?>
                                        <li class="meteo-hour-card flex flex-col items-center gap-1 rounded-2xl py-3 px-3 text-black <?php echo $i === 0 ? 'bg-beige ring-2 ring-orange' : 'bg-white'; ?>"
                                            style="--meteo-delay: <?php echo (int) ($i * 55); ?>ms;">
                                            <p class="flex items-center gap-1 text-xs font-bold text-black/65 whitespace-nowrap">
                                                <?php if ($i === 0) : ?>
                                                    <span class="meteo-live-dot inline-block size-2 rounded-full bg-orange" aria-hidden="true"></span>
                                                    <span>En direct</span>
                                                <?php else : ?>
                                                    <?php echo esc_html(wp_date('G \h', $heure['heure'], new DateTimeZone(EFC_METEO_FUSEAU))); ?>
                                                <?php endif; ?>
                                            </p>
                                            <img class="w-7 h-7" src="<?php echo esc_url(efc_meteo_icone($heure['code'], $heure['jour'])); ?>" alt="<?php echo esc_attr(efc_meteo_description($heure['code'])); ?>">
                                            <p class="font-title font-black text-4xl leading-none text-black"><?php echo esc_html($heure['temp']); ?>°</p>
                                            <p class="flex items-center gap-1 text-xs font-bold text-blue">
                                                <img class="w-3 h-3" src="<?php echo esc_url(get_template_directory_uri() . '/assets/objets/icons/mini-pluie.svg'); ?>" alt="Probabilité de pluie">
                                                <?php echo esc_html($heure['pluie']); ?> %
                                            </p>
                                        </li>
                                    <?php endforeach; ?>
                                </ul>
                            </div>
                        </div>

                        <!-- 4 tuiles -->
                        <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-4">

                            <!-- vent -->
                            <div class="meteo-tile flex flex-col gap-4 min-h-44 bg-[#EFF0F4] rounded-[2rem] p-5">
                                <div>
                                    <div class="mb-2 flex items-center justify-between">
                                        <h4 class="text-sm text-yellow font-title font-black uppercase tracking-wide">Vent</h4>
                                        <?php if ($wind_deg !== null) : ?>
                                            <span class="inline-flex size-8 items-center justify-center rounded-full bg-white text-black shadow-xs" title="Direction : <?php echo esc_attr($meteo['direction']); ?>" aria-hidden="true">
                                                <svg class="size-4 transition-transform duration-700" style="transform: rotate(<?php echo esc_attr($wind_deg); ?>deg);" viewBox="0 0 24 24" fill="currentColor">
                                                    <path d="M12 2L19 21L12 17L5 21L12 2Z" />
                                                </svg>
                                            </span>
                                        <?php endif; ?>
                                    </div>
                                    <p class="flex items-baseline gap-2">
                                        <span class="font-title font-black text-7xl leading-none" data-meteo-count="<?php echo esc_attr($meteo['vent']); ?>"><?php echo esc_html($meteo['vent']); ?></span>
                                        <span class="text-lg font-bold">km/h</span>
                                    </p>
                                </div>
                                <p class="mt-auto text-sm text-black/60">Rafales <?php echo esc_html($meteo['rafales']); ?> km/h · <?php echo esc_html($meteo['direction']); ?></p>
                            </div>

                            <!-- humidité -->
                            <div class="meteo-tile flex flex-col gap-4 min-h-44 bg-[#3d3b3b] text-white rounded-[2rem] p-5">
                                <div>
                                    <h4 class="text-sm text-blue font-title font-black uppercase tracking-wide mb-2">Humidité</h4>
                                    <p class="flex items-baseline gap-2 text-white">
                                        <span class="font-title font-black text-7xl leading-none" data-meteo-count="<?php echo esc_attr($meteo['humidite']); ?>"><?php echo esc_html($meteo['humidite']); ?></span>
                                        <span class="text-lg font-bold">%</span>
                                    </p>
                                </div>
                                <div class="mt-auto flex flex-col gap-3">
                                    <!-- barre humidité animée -->
                                    <div class="h-2.5 overflow-hidden rounded-full bg-white/20" role="progressbar" aria-valuemin="0" aria-valuemax="100" aria-valuenow="<?php echo esc_attr($meteo['humidite']); ?>">
                                        <div class="meteo-humidity-fill h-full rounded-full bg-blue" data-meteo-bar="<?php echo esc_attr($meteo['humidite']); ?>"></div>
                                    </div>
                                    <p class="text-sm">Point de rosée <?php echo esc_html($meteo['rosee']); ?>°</p>
                                </div>
                            </div>

                            <!-- marée -->
                            <?php if ($meteo['maree']) : ?>
                                <div class="meteo-tile relative overflow-hidden flex flex-col gap-4 min-w-0 min-h-44 bg-blue text-white rounded-[2rem] p-5">
                                    <div class="relative">
                                        <h4 class="text-sm text-beige font-title font-black uppercase tracking-wide mb-2">Marée</h4>
                                        <!-- montante / descendante -->
                                        <p class="flex items-center gap-2 font-title font-black text-xl uppercase leading-none wrap-break-word">
                                            <span><?php echo $meteo['maree']['montante'] ? 'Montante' : 'Descendante'; ?></span>
                                            <span class="inline-block <?php echo $meteo['maree']['montante'] ? 'meteo-tide-arrow--up' : 'meteo-tide-arrow--down'; ?>" aria-hidden="true">
                                                <?php echo $meteo['maree']['montante'] ? '↑' : '↓'; ?>
                                            </span>
                                        </p>
                                    </div>
                                    <!-- vagues -->
                                    <div class="absolute inset-x-0 bottom-0" aria-hidden="true">
                                        <svg class="block w-full h-10" xmlns="http://www.w3.org/2000/svg" viewBox="0 24 150 28" preserveAspectRatio="none">
                                            <defs>
                                                <path id="maree-vague" d="M-160 44c30 0 58-18 88-18s58 18 88 18 58-18 88-18 58 18 88 18v44h-352z" />
                                            </defs>
                                            <g class="maree-parallax">
                                                <use href="#maree-vague" x="50" y="0" fill="#ABCEE6" />
                                                <use href="#maree-vague" x="50" y="8" fill="#FFF0CB" />
                                            </g>
                                        </svg>
                                        <div class="h-16 -mt-px bg-[#FFF0CB]"></div>
                                    </div>
                                    <p class="relative mt-auto text-sm font-semibold text-blue">
                                        <?php echo $meteo['maree']['montante'] ? 'Pleine mer' : 'Basse mer'; ?>
                                        à <?php echo esc_html(efc_meteo_heure($meteo['maree']['heure'])); ?>
                                    </p>
                                </div>
                            <?php endif; ?>

                            <!-- soleil et voir plus -->
                            <div class="flex flex-col gap-4">
                                <div class="meteo-tile flex flex-col gap-2 bg-yellow rounded-[2rem] p-5">
                                    <div class="flex items-start justify-between gap-2">
                                        <h4 class="text-sm text-white font-title font-black uppercase tracking-wide">Soleil</h4>

                                        <?php if ($sun_pct !== null) :
                                            $sun_x = round(50 - 36 * cos($sun_pct * M_PI), 1);
                                            $sun_y = round(36 - 30 * sin($sun_pct * M_PI), 1);
                                        ?>
                                            <svg class="w-20 h-9 shrink-0 overflow-visible" viewBox="0 0 100 44" aria-hidden="true">
                                                <path d="M 14 36 A 36 30 0 0 1 86 36" fill="none" stroke="rgba(255,255,255,0.45)" stroke-width="2.5" stroke-dasharray="4 4" stroke-linecap="round" />
                                                <circle cx="<?php echo esc_attr($sun_x); ?>" cy="<?php echo esc_attr($sun_y); ?>" r="5.5" fill="#fefdfd" />
                                            </svg>
                                        <?php endif; ?>
                                    </div>

                                    <div class="grid grid-cols-2 gap-4">
                                        <div>
                                            <p class="text-sm text-black/60">Lever</p>
                                            <p class="text-2xl font-bold whitespace-nowrap"><?php echo esc_html(efc_meteo_heure($meteo['lever'])); ?></p>
                                        </div>
                                        <div>
                                            <p class="text-sm text-black/60">Coucher</p>
                                            <p class="text-2xl font-bold whitespace-nowrap"><?php echo esc_html(efc_meteo_heure($meteo['coucher'])); ?></p>
                                        </div>
                                    </div>
                                </div>

                                <!-- lien vers un site météo -->
                                <a class="flex flex-1 items-center justify-center min-h-16 bg-white rounded-full btn-press text-2xl font-bold" href="https://meteo.gc.ca/fr/location/index.html?coords=48.849,-67.533" target="_blank" rel="noopener noreferrer">Voir plus</a>
                            </div>

                        </div>
                    </div>
                </div>

                <script>
                    document.addEventListener('DOMContentLoaded', () => {
                        const widget = document.getElementById('meteo-widget');
                        if (!widget) return;

                        const reduced = false;
                        const animateMeteo = () => {
                            widget.classList.add('est-visible');

                            const bar = widget.querySelector('[data-meteo-bar]');
                            if (bar) {
                                requestAnimationFrame(() => {
                                    bar.style.width = bar.dataset.meteoBar + '%';
                                });
                            }

                            if (reduced) return;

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

                        if (reduced || !('IntersectionObserver' in window)) {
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
        <!-- état des routes -->
        <div id="etat-routes" class="vecteurs-routes relative isolate grid grid-cols-1 lg:grid-cols-2 gap-16 items-stretch px-4 pt-12 lg:pt-16 pb-12 mb-20 lg:h-[600px] lg:box-content">
            <div class="vecteurs-routes__calque pointer-events-none absolute inset-0 z-30 overflow-visible" aria-hidden="true">
                <!-- marge de gauche : en zigzag pour pas que ce soit tapponé -->
                <img src="<?php echo esc_url(get_template_directory_uri() . '/assets/objets/Star2.png'); ?>" alt=""
                    class="vecteur-route soutenir-attraper donation-float absolute vecteur-route--marge top-[-4%]" style="--pos: 1%; --taille: 5rem;">
                <img src="<?php echo esc_url(get_template_directory_uri() . '/assets/objets/Star5.png'); ?>" alt=""
                    class="vecteur-route soutenir-attraper donation-float donation-float-delayed absolute vecteur-route--marge top-[16%]" style="--pos: 9%; --taille: 3rem;">
                <img src="<?php echo esc_url(get_template_directory_uri() . '/assets/objets/Star3.png'); ?>" alt=""
                    class="vecteur-route soutenir-attraper donation-float absolute vecteur-route--marge top-[36%]" style="--pos: 2%; --taille: 4.5rem;">
                <img src="<?php echo esc_url(get_template_directory_uri() . '/assets/objets/Star2.png'); ?>" alt=""
                    class="vecteur-route soutenir-attraper donation-float donation-float-delayed absolute vecteur-route--marge top-[58%]" style="--pos: 9%; --taille: 3.5rem;">

                <!-- marge à côté du texte de la météo (au-dessus des routes) -->
                <div class="vecteur-route vecteur-route--orange-pale soutenir-attraper donation-float absolute vecteur-route--marge top-[-17rem]" style="--pos: 3%; --taille: 3.5rem;"></div>
                <img src="<?php echo esc_url(get_template_directory_uri() . '/assets/objets/Star2.png'); ?>" alt=""
                    class="vecteur-route soutenir-attraper donation-float donation-float-delayed absolute vecteur-route--marge top-[-10rem]" style="--pos: 9%; --taille: 2.5rem;">

                <!-- espace entre la météo et les routes -->
                <div class="vecteur-route vecteur-route--orange-pale soutenir-attraper donation-float donation-float-delayed absolute vecteur-route--libre top-[-2.5rem]" style="--pos: 18%; --taille: 3rem;"></div>
                <img src="<?php echo esc_url(get_template_directory_uri() . '/assets/objets/Star5.png'); ?>" alt=""
                    class="vecteur-route soutenir-attraper donation-float absolute vecteur-route--libre top-[-1rem]" style="--pos: 31%; --taille: 2.25rem;">
                <div class="vecteur-route vecteur-route--orange-pale soutenir-attraper donation-float absolute vecteur-route--libre top-[-3rem]" style="--pos: 43%; --taille: 2.75rem;"></div>
            </div>
            <!-- annonce -->
            <div class="relative z-10 min-w-0 bg-white rounded-[3rem] p-6 lg:p-8 overflow-hidden">
                <?php if($meteo_date) :?>
                <h2 class="titre-section-accueil text-5xl uppercase mb-3 text-orange-light w-70 relative z-10 mt-3">État des routes</h2>
                <?php else : ?>
                <h2 class="titre-section-accueil text-6xl uppercase mb-3 text-orange-light w-90 relative z-10 mt-3">État des routes</h2>
                <?php endif; ?>
                <?php if ($meteo_date) : ?>
                    <p class="relative z-10 font-bold archivo text-white text-right text-2xl uppercase"><?php echo esc_html($meteo_date); ?></p>
                <?php else : ?>
                    <p class="relative z-10 font-bold archivo text-[#3d3b3b] text-left text-3xl uppercase"><?php echo esc_html(wp_date('j F Y')); ?></p>
                <?php endif; ?>

                <?php if ($meteo_announcement) : ?>
                    <h3 class="text-3xl uppercase mb-3 text-black relative z-10">Avertissements en vigueur</h3>
                    <img src="<?php echo esc_url(get_template_directory_uri() . '/assets/objets/highway.png'); ?>" alt="#" class="deco-saut z-5 w-150 absolute top-15 -right-10 ">
                    <div class="relative bg-yellow rounded-[2rem] p-6 flex flex-col gap-4 z-20 mt-15 h-[300px]">

                        <img src="<?php echo esc_url(get_template_directory_uri() . '/assets/objets/alert.png'); ?>" alt="#" class="deco-saut w-35 absolute -top-15 left-0">

                        <p class="text-black text-[1.25rem]"><?php echo nl2br(esc_html($meteo_announcement)); ?></p>
                    <?php else : ?>

                        <img src="<?php echo esc_url(get_template_directory_uri() . '/assets/objets/highway.png'); ?>" alt="#" class="deco-saut z-0 w-175 absolute top-20 -right-10 ">
                        <div class="relative bg-yellow rounded-[2rem] p-6 flex flex-col gap-4 z-20 mt-15 h-[270px] translate-y-0">



                            <p class="text-black text-[1.35rem] pt-5">Aucun avertissement météo n'est actuellement en vigueur en Matanie.
                                <br>
                                <br>
                                Planifiez vos déplacements en toute tranquillité et consultez ici les conditions météorologiques complètes en temps réel, les prévisions détaillées et l'état du réseau routier.
                            </p>
                        <?php endif; ?>

                        </div>

                    </div>
                    <!-- état des routes -->
                    <div class="relative z-10 h-[400px] lg:h-full">
                        <div class="carte-routes h-full">
                            <div class="carte-routes__inner">
                                <iframe src="https://www.google.com/maps/embed?pb=!1m14!1m12!1m3!1d49965.67457830342!2d-67.56261623299348!3d48.83919038373369!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!5e0!3m2!1sfr!2sca!4v1795459922725!5m2!1sfr!2sca" width="100%" style="border:0; display:block; height:100%;" allowfullscreen="" loading="lazy" referrerpolicy="strict-origin-when-cross-origin"></iframe>
                                <!-- notre bouton Québec 511, placé par-dessus celui de Google Maps -->
                                <a class="btn-quebec511" href="https://www.quebec511.info/fr/Carte/Default.aspx" target="_blank" rel="noopener noreferrer">
                                    <p class="text-sm pl-2">Ouvrir Québec 511</p>
                                    <svg viewBox="0 0 24 24" width="16" height="16" aria-hidden="true">
                                        <path fill="currentColor" d="M19 19H5V5h7V3H5a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14c1.1 0 2-.9 2-2v-7h-2v7zM14 3v2h3.59l-9.83 9.83 1.41 1.41L19 6.41V10h2V3h-7z" />
                                    </svg>
                                </a>
                            </div>
                        </div>

                    </div>
            </div>

    </section>

    <!-- boule disco  -->
    <div class="relative z-20 h-0">
        <div class="disco-swing pointer-events-none absolute left-50 top-0 h-85 w-55 -translate-y-[38%]">
            <img src="<?php echo esc_url(get_template_directory_uri() . '/assets/objets/disco-ball2.png'); ?>" alt="" aria-hidden="true" class="h-full w-full -scale-x-100 object-cover object-bottom">
        </div>
    </div>

    <!-- programmation -->
    <section id="home-upcoming" class="clip-waves2 relative z-10 -mt-(--wave-h) pb-28 md:pb-0 md:h-[916px] bg-[#fff] bg-cover bg-center" style="background-image: url('<?php echo esc_url(get_template_directory_uri() . '/assets/objets/overlay-texturepapier.png'); ?>');">
        <div class="flex">
            <h2 class="titre-section-accueil text-violet text-5xl leading-12 md:text-6xl md:leading-14 w-auto md:w-110 ml-auto text-right uppercase mt-10">Prochaines émissions</h2>
            <img src="<?php echo esc_url(get_template_directory_uri() . '/assets/objets/micro.png'); ?>" alt="micro" class="micro-emissions-flottant w-32 md:w-60 shrink-0 -mt-10 md:-mt-20 translate-y-13 scale-110">
        </div>
        <!-- 4 cartes d'émissions, celle en ondes est la 2e -->
        <?php
        // date et heure de maintenant (fuseau du site)
        $maintenant = new DateTime('now', wp_timezone());
        // jour de la semaine, ex. "lundi"
        $jours = ['dimanche', 'lundi', 'mardi', 'mercredi', 'jeudi', 'vendredi', 'samedi'];
        $jour_actuel = $jours[(int) $maintenant->format('w')];
        // l'heure en minutes depuis minuit, plus simple à comparer
        $minutes_actuelles = (int) $maintenant->format('G') * 60 + (int) $maintenant->format('i');

        // les émissions d'aujourd'hui
        $emissions_du_jour = [];

        $toutes_les_emissions = get_posts(['post_type' => 'programme', 'numberposts' => -1]);

        foreach ($toutes_les_emissions as $emission) {
            // on saute celles qui passent pas aujourd'hui
            if (efc_jour_emission($emission->ID) !== $jour_actuel) {
                continue;
            }

            $debut = efc_heure_en_minutes(get_field('time_start', $emission->ID));
            $fin   = efc_heure_en_minutes(get_field('time_end', $emission->ID));

            // pas d'heure entrée, on peut rien en faire
            if ($debut === null || $fin === null) {
                continue;
            }

            // si l'émission finit après minuit, on ajoute 24h à la fin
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

        // en ordre d'heure
        usort($emissions_du_jour, function ($a, $b) {
            return $a['debut'] <=> $b['debut'];
        });

        // on cherche celle qui joue en ce moment
        $index_en_cours = null;

        foreach ($emissions_du_jour as $index => $emission) {
            if ($emission['debut'] <= $minutes_actuelles && $minutes_actuelles < $emission['fin']) {
                $index_en_cours = $index;
                break;
            }
        }

        // rien en ondes ? on prend la prochaine
        if ($index_en_cours === null) {
            foreach ($emissions_du_jour as $index => $emission) {
                if ($emission['debut'] > $minutes_actuelles) {
                    $index_en_cours = $index;
                    break;
                }
            }
        }

        ?>

        <?php if ($index_en_cours !== null) : // pas d'émission = pas de cartes
            $id_en_cours = $emissions_du_jour[$index_en_cours]['id'];
            // on part une carte avant celle en cours (sans descendre sous 0)
            $depart = max(0, $index_en_cours - 1);
            // celle d'avant, celle en cours, pis les 2 suivantes
            $cartes = array_slice($emissions_du_jour, $depart, 4);
        ?>

            <div class="carrousel-emissions-accueil flex items-end gap-3 overflow-x-auto px-4 pt-4 pb-4 mt-8"
                role="region" aria-label="Émissions du jour" tabindex="0">
                <?php foreach ($cartes as $carte) :
                    $est_en_cours = $carte['id'] === $id_en_cours;
                    $est_passee = $carte['fin'] <= $minutes_actuelles;
                    $image = efc_image_en_cours($carte['id']);
                    // remet les minutes en format "15:30"
                    $heure = sprintf('%02d:%02d', intdiv($carte['debut'], 60) % 24, $carte['debut'] % 60);
                    // texte de la petite pastille orange
                    if ($est_passee) {
                        $statut = 'Passé';
                    } elseif ($carte['debut'] <= $minutes_actuelles) {
                        $statut = 'Maintenant';
                    } else {
                        $statut = 'Prochainement';
                    }
                ?>
                    <!-- carte (plus large si elle joue en ce moment) -->
                    <a href="<?php echo esc_url(get_permalink($carte['id'])); ?>"
                        class="carte-emission-accueil group shrink-0 no-underline <?php echo $est_en_cours ? 'est-en-cours' : ''; ?>">

                        <!-- heure (violet si en cours) -->
                        <p class="archivo mb-2 text-3xl <?php echo $est_en_cours ? 'text-violet' : 'text-gray-400'; ?>">
                            <?php echo esc_html($heure); ?>
                        </p>

                        <div class="carte-emission-accueil__visuel overflow-hidden rounded-[1.5rem] <?php echo $est_en_cours ? 'bg-black' : 'bg-gray-200'; ?>">
                            <!-- image -->
                            <?php if ($image) : ?>
                                <img src="<?php echo esc_url($image); ?>" alt="<?php echo esc_attr($carte['titre']); ?>"
                                    class="carte-emission-accueil__image block h-full w-full object-cover">
                            <?php endif; ?>

                            <?php
                            $description = get_field('description', $carte['id']) ?: get_post_field('post_content', $carte['id']);
                            ?>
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
        <div class="flex mt-4 mr-4 ml-auto w-[280px]">
            <!-- lien vers la programmation -->
            <a class=" flex flex-1  items-center justify-center min-h-16 bg-white rounded-full btn-press text-2xl font-bold" href="<?php echo esc_url(efc_get_template_page_url('templates/template-programmation.php', '/programmation/')); ?>" target="_blank" rel="noopener noreferrer">Voir plus</a>
        </div>
    </section>

    <!-- dernières nouvelles -->
    <!-- vague en svg ici parce que le clip-path buggait au scroll -->
    <svg class="hero-wave full-bleed relative z-10 -mt-16 md:-mt-24 -mb-px block h-16 w-full text-violet md:h-24" viewBox="0 0 1440 100"
        preserveAspectRatio="none" aria-hidden="true">
        <path fill="currentColor"
            d="M0 40 Q 60 0 120 40 T 240 40 T 360 40 T 480 40 T 600 40 T 720 40 T 840 40 T 960 40 T 1080 40 T 1200 40 T 1320 40 T 1440 40 V100 H0 Z" />
    </svg>
    <section id="home-news" class="relative z-10 overflow-x-clip bg-violet bg-cover bg-center pb-16 md:pb-24">
        <div class="grid grid-cols-1 lg:grid-cols-[28rem_1fr] gap-16 px-4 py-12 items-start">
            <!-- titre et texte -->
            <div class="-rotate-3 mt-3 ">
                <div class="flex items-end gap-3 mb-12">

                    <img src="<?php echo esc_url(get_template_directory_uri() . '/assets/objets/megaphone-orange.png'); ?>" alt="img-nouvelles" class="deco-saut deco-saut--transform w-48 md:w-110 absolute translate-y-40 -translate-x-10 md:translate-y-75 md:-translate-x-60 rotate-2">
                    <h2 class="titre-section-accueil text-white text-5xl leading-12 md:text-6xl md:leading-14 w-full md:w-110 text-right uppercase relative md:left-25">Dernières nouvelles</h2>
                </div>
                <p class="text-xl md:text-[26px] font-light md:ml-10 text-white w-full md:w-[500px]">Restez branchés sur ce qui fait vibrer La Matanie :
                    actualités locales, vie communautaire, culture et sport.
                    Toute l'info de chez nous, racontée par votre radio.</p>
                <div class="flex items-center gap-4 mt-12 md:ml-[35px] rotate-3">
                    <!-- lien vers nouvelles -->
                    <a class="flex shrink-0 w-[250px] items-center justify-center min-h-16 bg-white rounded-full btn-press text-2xl font-bold" href="<?php echo esc_url(get_post_type_archive_link('post')); ?>" target="_blank" rel="noopener noreferrer">Voir plus</a>

                </div>
            </div>
            <!-- cartes et bouton (colonne de droite) -->
            <div class="w-full min-w-0 max-w-[800px] justify-self-end self-start">
                <!-- les 3 dernières nouvelles -->
                <div class="grid grid-cols-1 sm:grid-cols-3 gap-6 items-start">
                    <?php
                    $dernieres_nouvelles = get_posts([
                        'post_type' => 'post',
                        'numberposts' => 3,
                        'orderby' => 'date',
                        'order' => 'DESC',
                    ]);

                    foreach ($dernieres_nouvelles as $nouvelle) :
                        $image = get_the_post_thumbnail_url($nouvelle->ID, 'medium');
                        $titre = get_the_title($nouvelle);
                        $date = get_the_date('j M. Y', $nouvelle);
                        $lien = get_permalink($nouvelle);
                        $categories = get_the_category($nouvelle->ID);
                    ?>
                        <a href="<?php echo esc_url($lien); ?>" class="home-news-card min-w-0 no-underline group">
                            <div class="bg-white rounded-[2rem] overflow-hidden flex flex-col btn-press h-[450px]">
                                <!-- image -->
                                <div class="h-[250px] overflow-hidden bg-gray-200">
                                    <?php if ($image) : ?>
                                        <img src="<?php echo esc_url($image); ?>" alt="<?php echo esc_attr($titre); ?>" class="h-full w-full object-cover transition-transform duration-300 group-hover:scale-105">
                                    <?php endif; ?>
                                </div>
                                <!-- infos -->
                                <div class="p-5 flex flex-col gap-2 flex-1">
                                    <?php if (!empty($categories)) : ?>
                                        <p class="text-orange text-xs font-bold uppercase tracking-widest"><?php echo esc_html($categories[0]->name); ?></p>
                                    <?php endif; ?>
                                    <h3 class="text-black text-lg font-bold leading-snug"><?php echo esc_html($titre); ?></h3>
                                    <p class="text-black/40 text-sm mt-auto"><?php echo esc_html($date); ?></p>
                                </div>
                            </div>
                        </a>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
    </section>

    <!-- Concours et Radio Bingo -->
    <section id="home-contests" class="clip-waves2 relative z-10 -mt-(--wave-h) overflow-hidden bg-beige pb-12!">
        <?php
        // on garde les 4 premiers concours qui sont pas encore finis
        $maintenant = current_time('timestamp');
        $concours_accueil = [];
        foreach (get_posts(['post_type' => 'concours', 'numberposts' => -1]) as $concours) {
            $fin_brute = function_exists('get_field') ? get_field('concours_date_time_end', $concours->ID) : '';
            $fin_date  = $fin_brute ? DateTime::createFromFormat('d/m/Y g:i a', $fin_brute, wp_timezone()) : false;
            $fin_ts    = $fin_date ? $fin_date->getTimestamp() : ($fin_brute ? strtotime($fin_brute) : false);
            if ($fin_ts && $fin_ts < $maintenant) {
                continue; // concours terminé
            }
            $concours_accueil[] = $concours;
            if (count($concours_accueil) === 4) {
                break;
            }
        }

        // lien vers la page concours (peu importe où le template est rangé)
        $pages_concours = get_pages(['meta_key' => '_wp_page_template', 'meta_value' => 'templates/template-concours.php'])
            ?: get_pages(['meta_key' => '_wp_page_template', 'meta_value' => 'template-concours.php']);
        $url_concours = !empty($pages_concours) ? get_permalink($pages_concours[0]->ID) : home_url('/');
        ?>
        <!-- image de plage en fondu à gauche (ordi) -->
        <img src="<?php echo esc_url(get_template_directory_uri() . '/assets/objets/plage.png'); ?>" alt="" aria-hidden="true"
            class="pointer-events-none absolute inset-y-0 left-0 hidden h-full w-1/3 object-cover lg:block">
        <!-- image de plage en fond de toute la section (mobile) -->
        <img src="<?php echo esc_url(get_template_directory_uri() . '/assets/objets/plage mobile.png'); ?>" alt="" aria-hidden="true"
            class="pointer-events-none absolute inset-0 h-full w-full object-cover object-top lg:hidden">

        <div class="relative grid grid-cols-1 lg:grid-cols-[1fr_34rem] gap-16 px-4 py-12 items-center">
            <!-- cartes des concours (colonne de gauche) -->
            <div class="order-2 lg:order-none flex flex-col gap-6 w-full lg:w-[80%] min-w-0 max-w-[800px] justify-self-start">
                <?php if ($concours_accueil) : ?>
                    <?php foreach ($concours_accueil as $concours) : ?>
                        <a href="<?php echo esc_url(get_permalink($concours)); ?>" class="home-contest-card flex w-full items-center gap-4 rounded-[2rem] bg-white p-3 no-underline transition-transform duration-300 hover:scale-103">
                            <div class="h-[150px] w-[130px] shrink-0 overflow-hidden bg-gray-200 rounded-l-3xl">
                                <?php if (has_post_thumbnail($concours)) : ?>
                                    <?php echo get_the_post_thumbnail($concours, 'thumbnail', ['class' => 'h-full w-full object-cover']); ?>
                                <?php endif; ?>
                            </div>
                            <div class="flex min-w-0 flex-col gap-1">
                                <span class="self-start rounded-full bg-orange px-3 py-1 text-xs font-bold uppercase text-white mb-1">En cours</span>
                                <h3 class="text-black text-lg font-bold leading-snug"><?php echo esc_html(get_the_title($concours)); ?></h3>
                                <p class="text-sm leading-snug text-black/60 pr-2"><?php echo esc_html(has_excerpt($concours) ? get_the_excerpt($concours) : wp_trim_words(wp_strip_all_tags($concours->post_content), 25)); ?></p>
                            </div>
                        </a>
                    <?php endforeach; ?>
                <?php else : ?>
                    <div class="rounded-[1.25rem] bg-white/90 p-5">
                        <h3 class="archivo text-sm uppercase text-black">Aucun concours en cours</h3>
                        <p class="text-[26px] text-black/80">Restez à l'écoute pour nos prochains concours !</p>
                    </div>
                <?php endif; ?>
            </div>

            <!-- titre, texte et bouton (colonne de droite) -->
            <div class="order-1 lg:order-none relative flex flex-col items-end text-right text-black">
                <!-- radio et points -->
                <div class="relative mr-10 lg:mr-24 h-[200px] w-[220px] lg:h-[300px] lg:w-[340px]">
                    <img src="<?php echo esc_url(get_template_directory_uri() . '/assets/objets/rond-points.png'); ?>" alt="" aria-hidden="true" class="absolute inset-0 h-full w-full scale-135 object-contain translate-x-30 translate-15 meteo-sun-spin">
                    <img src="<?php echo esc_url(get_template_directory_uri() . '/assets/objets/radio.png'); ?>" alt="" aria-hidden="true" class="deco-saut deco-saut--transform absolute left-1/2 top-[35%] w-[100px] lg:w-[140px] -translate-x-1/2 -translate-y-25 rotate-20">
                </div>
                <!-- titre + point d'exclamation -->
                <div class="relative -mt-24 lg:-mt-36 flex items-center gap-3 lg:-translate-x-25">
                    <h2 class="titre-section-accueil text-black text-5xl lg:text-6xl text-right leading-[0.95] uppercase whitespace-nowrap">Concours<br>&amp; Radio Bingo</h2>
                    <img src="<?php echo esc_url(get_template_directory_uri() . '/assets/objets/2fleches.png'); ?>" alt="" aria-hidden="true" class="deco-saut w-[80px] lg:w-[150px] rotate-6">
                </div>
                <p class="mt-6 w-full text-xl lg:text-[26px] font-light leading-snug text-black z-10">Tentez votre chance au Radio Bingo en direct sur nos ondes et participez aux concours offerts par nos partenaires ! De beaux prix vous attendent, et chaque participation aide à faire vivre votre radio communautaire.</p>
                <!-- mascotte qui regarde le bouton -->
                <div class="mt-2 flex w-full items-center justify-between lg:pl-12">
                    <button type="button" class="programme-hero__mascot mascotte-concours-accueil" aria-label="Faire sauter la mascotte">
                        <img class="programme-hero__mascot-image translate-y-18 translate-x-20"
                            src="<?php echo esc_url(get_template_directory_uri() . '/assets/objets/Personnage.png'); ?>"
                            alt="" aria-hidden="true">
                        <span class="programme-hero__note programme-hero__note--one" aria-hidden="true">♪</span>
                        <span class="programme-hero__note programme-hero__note--two" aria-hidden="true">♫</span>
                        <span class="programme-hero__note programme-hero__note--three" aria-hidden="true">♪</span>
                    </button>
                    <a class="flex shrink-0 w-[180px] lg:w-[250px] items-center justify-center min-h-14 rounded-full bg-violet text-xl lg:text-2xl font-bold text-white btn-press lg:-mt-10" href="<?php echo esc_url($url_concours); ?>">Voir plus</a>
                </div>
            </div>
        </div>
    </section>

    <!-- Vie locale -->
    <?php
    // transforme les catégories ACF en slugs (avis-de-deces devient avis-deces)
    $vie_locale_slugs = static function ($raw): array {
        $slugs = [];
        foreach ((array) $raw as $item) {
            $val  = is_array($item) ? ($item['value'] ?? ($item['label'] ?? '')) : (string) $item;
            $slug = sanitize_title($val);
            $slugs[] = $slug === 'avis-de-deces' ? 'avis-deces' : $slug;
        }
        return $slugs;
    };

    // on classe les posts vitrine par catégorie
    $vie_locale = ['anniversaires' => [], 'annonces' => [], 'commerces' => [], 'emplois' => [], 'avis-deces' => []];
    foreach (get_posts(['post_type' => 'vitrine', 'numberposts' => -1, 'orderby' => 'date', 'order' => 'DESC']) as $v_post) {
        $raw_cat = function_exists('get_field') ? get_field('vitrine_categorie', $v_post->ID) : [];
        foreach ($vie_locale_slugs($raw_cat) as $slug) {
            if (isset($vie_locale[$slug])) {
                $vie_locale[$slug][] = $v_post;
            }
        }
    }

    // prend l'image du post le plus récent qui en a une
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
        'annonces'   => ['titre' => 'Annonces',                'texte' => 'Objets à vendre, services, activités et avis à la population : les petites annonces de chez nous, partagées en ondes et sur le site.'],
        'commerces'  => ['titre' => 'Commerces<br>&amp; organismes', 'texte' => 'Nouvelles ouvertures, événements et initiatives des commerces et organismes de la région. Découvrez ce qui bouge près de chez vous et encouragez l’achat local.'],
        'emplois'    => ['titre' => 'Emploi',                  'texte' => 'Les offres d’emploi des entreprises et organismes de La Matanie, mises à jour chaque semaine. Vous embauchez ? Faites-nous parvenir votre offre.'],
        'avis-deces' => ['titre' => 'Avis de<br>décès',        'texte' => 'Les avis de décès de la région, partagés avec respect. Une pensée pour les familles et les proches qui traversent un moment difficile.', 'image' => 'https://projet4.timmatane.ca/2026/efc/eq1/wp-content/uploads/2026/12/david-tomaseti-AaZlf5FgUws-unsplash-scaled-e1796674816257.jpg'],
    ];

    $url_vitrine = static fn(string $slug): string => add_query_arg('filtre_vitrine', $slug, $url_concours) . '#vitrine-locale';

    // affiche une carte : texte à gauche, image à droite
    $carte_vie_locale = static function (string $slug, string $classes = '') use ($vie_locale, $vie_locale_cartes, $vie_locale_image, $url_vitrine): void {
        $carte  = $vie_locale_cartes[$slug];
        $posts  = $vie_locale[$slug];
        $image  = $carte['image'] ?? $vie_locale_image($posts);
        $date   = !empty($posts) ? get_the_date('j M. Y', $posts[0]) : '';
    ?>
        <a href="<?php echo esc_url($url_vitrine($slug)); ?>" class="carte-vie-locale carte-vie-locale-reveal group relative z-10 flex <?php echo esc_attr($classes); ?> min-h-[300px] overflow-hidden rounded-[1.5rem] btn-press bg-white no-underline">
            <div class="flex flex-1 flex-col gap-3 p-6">
                <?php if ($date) : ?>
                    <p class="text-sm text-black/70"><?php echo esc_html($date); ?></p>
                <?php endif; ?>
                <h3 class="font-title text-4xl font-black uppercase leading-none text-purple"><?php echo wp_kses($carte['titre'], ['br' => []]); ?></h3>
                <p class="text-lg leading-snug text-black"><?php echo esc_html($carte['texte']); ?></p>
            </div>
            <div class="w-[38%] shrink-0 overflow-hidden bg-gray-200">
                <?php if ($image) : ?>
                    <img src="<?php echo esc_url($image); ?>" alt="" class="h-full w-full object-cover transition-transform duration-300 group-hover:scale-105">
                <?php endif; ?>
            </div>
        </a>
    <?php
    };
    ?>
    <section id="home-vie-locale" class="clip-waves2 relative z-10 -mt-(--wave-h) overflow-hidden bg-yellow pb-12! md:pb-24!">

        <img src="<?php echo esc_url(get_template_directory_uri() . '/assets/objets/vecteur4.png'); ?>" alt="" aria-hidden="true" class="pointer-events-none absolute inset-x-0 top-35 translate-x-100 z-0 hidden w-350 max-w-none md:block opacity-85">

        <div class="relative px-4 py-12">

            <h2 class="titre-section-accueil text-white text-6xl leading-14 uppercase -rotate-3 mb-12">
                <span class="inline-flex items-center gap-3">
                    <!-- lignes gauche -->
                    <svg class="w-16 shrink-0 -translate-y-5 text-violet" viewBox="-5 -5 60 96" fill="none" aria-hidden="true">
                        <path d="M25 3L44 19M4 40L30 47M1 78L25 74" stroke="currentColor" stroke-width="7" stroke-linecap="round" />
                    </svg>
                    <span>Vie Locale</span>
                    <!-- lignes droite -->
                    <svg class="w-16 shrink-0 -translate-y-5 -scale-x-100 text-violet" viewBox="-5 -5 60 96" fill="none" aria-hidden="true">
                        <path d="M25 3L44 19M4 40L30 47M1 78L25 74" stroke="currentColor" stroke-width="7" stroke-linecap="round" />
                    </svg>
                </span>
            </h2>

            <div class="relative mx-auto grid max-w-[1400px] grid-cols-1 gap-10 md:grid-cols-[6fr_5fr] md:gap-x-16">

                <img src="<?php echo esc_url(get_template_directory_uri() . '/assets/objets/bouledisco2.png'); ?>" alt="" aria-hidden="true" class="deco-saut absolute -top-78 -right-75 z-0 hidden w-130 -scale-x-100 md:block">

                <!-- colonne gauche -->
                <div class="flex flex-col gap-12">

                    <!-- anniversaires -->
                    <div class="carte-vie-locale-reveal relative z-10 -rotate-3 rounded-[2rem] bg-white p-8 md:p-12 btn-press">
                        <img src="<?php echo esc_url(get_template_directory_uri() . '/assets/objets/sun 1.png'); ?>" alt="" aria-hidden="true" class="pointer-events-none meteo-sun-spin absolute -top-40 -right-40 z-20 hidden w-90 md:block">
                        <h3 class="font-title text-5xl md:text-6xl font-black uppercase leading-none text-purple">Anniversaires</h3>
                        <p class="mt-3 text-2xl leading-tight text-black/80">Bonne fête à nos auditeurs et auditrices de La Matanie !</p>
                        <ul class="mt-6 flex flex-col gap-2">
                            <?php if (empty($vie_locale['anniversaires'])) : ?>
                                <li class="text-xl text-black/60">Aucun anniversaire pour le moment.</li>
                            <?php endif; ?>
                            <?php foreach (array_slice($vie_locale['anniversaires'], 0, 10) as $fete) :
                                $ville = function_exists('get_field') ? get_field('vitrine_sous_titre', $fete->ID) : '';
                            ?>
                                <li class="flex items-baseline gap-3">
                                    <a href="<?php echo esc_url(get_permalink($fete)); ?>" class="font-title text-2xl font-black uppercase text-black no-underline hover:text-purple transition-colors ease-in"><?php echo esc_html(get_the_title($fete)); ?></a>
                                    <?php if ($ville) : ?>
                                        <span class="text-sm font-semibold text-orange"><?php echo esc_html($ville); ?></span>
                                    <?php endif; ?>
                                </li>
                            <?php endforeach; ?>
                        </ul>
                    </div>

                    <div class="relative">
                        <img src="<?php echo esc_url(get_template_directory_uri() . '/assets/objets/bags 1.png'); ?>" alt="" aria-hidden="true" class="deco-saut deco-saut--transform absolute top-1/2 -left-65 z-20 hidden w-75 -translate-y-90 md:block">
                        <?php $carte_vie_locale('commerces', '-rotate-3 md:translate-x-10'); ?>
                    </div>
                    <div class="relative">
                        <?php $carte_vie_locale('avis-deces', '-rotate-3 md:-translate-x-6'); ?>
                        <img src="<?php echo esc_url(get_template_directory_uri() . '/assets/objets/flowers 1.png'); ?>" alt="" aria-hidden="true" class="deco-saut absolute -bottom-43 -right-45 z-30 hidden w-74 md:block">
                    </div>
                </div>

                <!-- colonne droite, descendue un peu pour l'effet décalé -->
                <div class="flex flex-col gap-12 md:pt-48">
                    <?php $carte_vie_locale('annonces', 'rotate-3'); ?>
                    <?php $carte_vie_locale('emplois', 'rotate-2 md:translate-x-6'); ?>
                </div>
            </div>
        </div>
    </section>

    <!-- Espace publicitaire -->
    <!-- vague jaune en svg qui descend par-dessus la section (le clip-path buggait) -->
    <svg class="hero-wave full-bleed relative z-20 -mt-5 -mb-12 md:-mb-24 block h-16 w-full rotate-180 z-10 text-yellow md:h-24" viewBox="0 0 1440 100"
        preserveAspectRatio="none" aria-hidden="true">
        <path fill="currentColor"
            d="M0 40 Q 60 0 120 40 T 240 40 T 360 40 T 480 40 T 600 40 T 720 40 T 840 40 T 960 40 T 1080 40 T 1200 40 T 1320 40 T 1440 40 V100 H0 Z" />
    </svg>
    <section id="home-upcoming" class="relative z-10 min-h-[600px] pt-28 md:pt-36 pb-32 bg-[#fff] bg-cover bg-center" style="background-image: url('<?php echo esc_url(get_template_directory_uri() . '/assets/objets/overlay-texturepapier.png'); ?>');">
        <div class="flex flex-row-reverse">
            <div class="w-[520px] max-w-full ml-auto mr-10 text-right">
                <h2 class="titre-section-accueil text-orange text-6xl w-full text-right leading-14 uppercase mt-10 mb-12">Espace publicitaires</h2>
                <p class="mt-2 w-full text-[26px]  font-light leading-snug text-black">
                    Merci à nos partenaires! Ces commerces et organismes d’ici font vivre votre radio communautaire. Vous aussi, faites rayonner votre entreprise sur nos ondes.
                </p>

                <!-- lien vers tarifs -->
                <a class="mt-6 ml-auto flex items-center justify-center min-h-16 bg-white rounded-full btn-press text-2xl font-bold w-[250px]" href="<?php echo esc_url(efc_get_template_page_url('templates/template-annonceurs.php', '/annonceurs/')); ?>" target="_blank" rel="noopener noreferrer">Voir plus</a>
            </div>
            <div class="grid grid-cols-2 md:grid-cols-3 gap-10 p-4 max-w-[600px] md:max-w-[800px] place-items-center">
                <?php for ($i = 1; $i <= 8; $i++) :
                    $logo = get_field($i === 1 ? 'logo' : 'logo' . $i);
                    if (empty($logo['url'])) {
                        continue;
                    }
                ?>
                    <img class="max-h-28 object-contain transition-transform duration-300 ease-in-out hover:scale-105" src="<?php echo esc_url($logo['url']); ?>" alt="<?php echo esc_attr($logo['alt'] ?: $logo['title']); ?>">
                <?php endfor; ?>
            </div>
        </div>
    </section>
    <!-- nous soutenir -->
    <section id="home-soutenir" class="clip-waves2 relative z-10 -mt-(--wave-h) overflow-hidden bg-orange pb-16!">
        <div class="relative grid grid-cols-1 items-center gap-16 px-4 pt-20 lg:grid-cols-2 lg:gap-20">

            <!-- texte -->
            <div class="relative flex flex-col items-start">
                <div class="-rotate-2 mb-6">
                    <h2 class="titre-section-accueil relative inline-block text-white text-5xl md:text-6xl leading-14 uppercase mb-8">
                        Nous soutenir

                    </h2>
                    <p class="soutenir-accueil-reveal max-w-[440px] text-[26px] font-light leading-snug text-white">
                        Nous soutenir, c’est contribuer à la culture québécoise! Aidez-nous à vous tenir informés de l’actualité. Une radio familiale pour vous, avec vous.
                    </p>
                </div>
                <!-- lien vers la page soutenir -->
                <a class="soutenir-accueil-reveal mt-10 flex items-center justify-center min-h-16 bg-violet text-white rounded-full btn-press text-2xl font-bold w-[250px]" href="<?php echo esc_url(efc_get_template_page_url('templates/template-soutenir.php', '/soutenir/')); ?>">Faire un don</a>
            </div>

            <!-- photo -->
            <div class="soutenir-accueil-reveal relative mt-10 mb-16 lg:mt-0 lg:mb-0">
                <!-- antenne -->
                <img src="<?php echo esc_url(get_template_directory_uri() . '/assets/objets/antenne.png'); ?>" alt="" aria-hidden="true" class="pointer-events-none absolute -top-20 left-10 z-20 w-32 md:-top-24 md:w-40">

                <img class="relative z-10 aspect-[4/3] translate-x-28  w-[80%] rounded-[1.5rem] object-cover grayscale" src="<?php echo esc_url(get_template_directory_uri() . '/assets/objets/photo-équipe1.png'); ?>" alt="L’équipe de la radio en studio">

                <!-- merci -->
                <span class="pointer-events-none absolute -bottom-10 right-2 z-20 -rotate-6 text-6xl italic text-white xl:-right-10 xl:text-7xl" style="font-family: 'Segoe Script', 'Brush Script MT', 'Lucida Handwriting', cursive;" aria-hidden="true">Merci !</span>
            </div>
        </div>
    </section>
    <!-- vague du bas, la même que celle des nouvelles mais à l'envers -->
    <svg class="hero-wave full-bleed relative z-10 -mt-px -mb-16 md:-mb-24 block h-16 w-full rotate-180 text-orange md:h-24" viewBox="0 0 1440 100"
        preserveAspectRatio="none" aria-hidden="true">
        <path fill="currentColor"
            d="M0 40 Q 60 0 120 40 T 240 40 T 360 40 T 480 40 T 600 40 T 720 40 T 840 40 T 960 40 T 1080 40 T 1200 40 T 1320 40 T 1440 40 V100 H0 Z" />
    </svg>
</main>
<?php get_footer(); ?>