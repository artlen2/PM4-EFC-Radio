<?php get_header(); ?>

<!-- Vague supérieure (jaune -> beige) -->
<svg class="hero-wave relative z-10 -mt-px -mb-px block h-16 w-full rotate-180 text-[#fdbe00] md:h-24" style="background-color: transparent;" viewBox="0 0 1440 100"
    preserveAspectRatio="none" aria-hidden="true">
    <path fill="currentColor"
        d="M0 40 Q 60 0 120 40 T 240 40 T 360 40 T 480 40 T 600 40 T 720 40 T 840 40 T 960 40 T 1080 40 T 1200 40 T 1320 40 T 1440 40 V100 H0 Z" />
</svg>

<main class="container mx-auto bg-beige px-4">
    <!-- Section 1 : Météo et État des routes -->
    <?php
    $meteo_announcement = get_field('meteo-announcement');
    $meteo_date         = get_field('meteo-date');
    $meteo              = function_exists('efc_get_meteo') ? efc_get_meteo() : null;
    ?>
    <section id="section-meteo" class="section-meteo flow-root relative z-0 -mt-14 pt-14 md:-mt-22 md:pt-28"
        style="--fond-meteo: url('<?php echo esc_url(get_template_directory_uri() . '/images/fond-meteo.png'); ?>'); --fond-meteo-mobile: url('<?php echo esc_url(get_template_directory_uri() . '/assets/objets/ciel mobile.png'); ?>');">
        <div class="grid grid-cols-1 items-start gap-10 px-4 py-10 lg:grid-cols-[28rem_1fr] lg:gap-16 lg:py-12">
            <!-- Colonne gauche : Titre + mascotte + intro -->
            <div class="mt-3 mb-6 -rotate-2 lg:mb-0 lg:-rotate-3">
                <div>
                    <h2 class="titre-section-accueil titre-section-accueil--meteo text-right uppercase text-orange">En direct de la région</h2>
                    <button type="button" class="mascotte-meteo" aria-label="Faire sauter le personnage">
                        <img src="<?php echo esc_url(get_template_directory_uri() . '/assets/objets/Personnage2.png'); ?>" alt="" aria-hidden="true"
                            class="-mt-16 w-40 -translate-x-2 rotate-2 sm:w-48 lg:-mt-35 lg:w-60 lg:-translate-x-10">
                        <span class="mascotte-meteo__note-musicale mascotte-meteo__note-musicale--one" aria-hidden="true">♪</span>
                        <span class="mascotte-meteo__note-musicale mascotte-meteo__note-musicale--two" aria-hidden="true">♫</span>
                        <span class="mascotte-meteo__note-musicale mascotte-meteo__note-musicale--three" aria-hidden="true">♪</span>
                    </button>
                </div>
                <p class="mt-2 ml-0 text-xl font-light leading-snug sm:text-2xl lg:mt-0 lg:ml-10 lg:text-3xl">
                    Ici, vous trouverez un aperçu des principales conditions météorologiques, des vents, des marées et de l'état des routes afin de rester informés et de vous déplacer en toute sécurité.
                </p>
            </div>

            <!-- Colonne droite : Widget météo -->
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
                    <img src="<?php echo esc_url(get_template_directory_uri() . '/assets/objets/soleil.png'); ?>" alt="" class="meteo-sun-spin pointer-events-none absolute -top-16 right-28 hidden w-40 md:block">
                    <img src="<?php echo esc_url(get_template_directory_uri() . '/assets/objets/nuage.png'); ?>" alt="" class="meteo-cloud-float pointer-events-none absolute -top-14 -right-12 hidden w-64 md:block">

                    <h2 class="titre-section-accueil mb-3 text-4xl uppercase text-orange-light sm:text-5xl">Météo</h2>

                    <div class="flex flex-col gap-4">
                        <!-- Carte météo actuelle + prévisions horaires -->
                        <div class="grid grid-cols-1 gap-8 rounded-3xl bg-blue p-5 text-white lg:p-6 xl:grid-cols-[2fr_3fr] xl:gap-10">
                            <!-- Conditions actuelles -->
                            <div class="flex flex-col justify-between gap-2">
                                <div>
                                    <h3 class="text-2xl uppercase leading-none">Matane, QC</h3>
                                    <p class="mt-1 text-xs opacity-80">Mis à jour il y a <?php echo esc_html(human_time_diff($meteo['mis_a_jour'])); ?></p>
                                </div>
                                <div class="flex items-center justify-end gap-3 py-2 sm:-translate-y-2 sm:py-0">
                                    <img class="meteo-icon-float mr-2 size-18" src="<?php echo esc_url(efc_meteo_icone($meteo['code'], $meteo['jour'])); ?>" alt="<?php echo esc_attr(efc_meteo_description($meteo['code'])); ?>">
                                    <p class="font-title text-6xl font-black leading-none">
                                        <span data-meteo-count="<?php echo esc_attr($meteo['temp']); ?>"><?php echo esc_html($meteo['temp']); ?></span>°
                                    </p>
                                </div>
                                <p class="text-xs opacity-90 sm:-mt-3">Ressenti <?php echo esc_html($meteo['ressenti']); ?>° · Max <?php echo esc_html($meteo['max']); ?>° · Min <?php echo esc_html($meteo['min']); ?>°</p>
                            </div>

                            <!-- Prochaines heures -->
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

                        <!-- 4 tuiles détaillées (vent, humidité, marée, soleil) -->
                        <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-4">
                            <!-- Tuile Vent -->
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

                            <!-- Tuile Humidité -->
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

                            <!-- Tuile Marée -->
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

                            <!-- Tuile Soleil + lien Environnement Canada -->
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
                                    Voir plus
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

        <!-- Sous-section : État des routes -->
        <div id="etat-routes" class="vecteurs-routes relative isolate mb-20 grid grid-cols-1 items-stretch gap-10 px-4 pt-8 pb-12 lg:box-content lg:h-[600px] lg:grid-cols-2 lg:gap-16 lg:pt-16">
            <!-- Étoiles flottantes dans la marge (PC uniquement) -->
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

            <!-- Carte d'avertissement routier -->
            <div class="relative z-10 min-w-0 overflow-hidden rounded-4xl bg-white p-6 lg:p-8">
                <?php if ($meteo_date) : ?>
                    <h2 class="titre-section-accueil relative z-10 mt-3 mb-3 w-auto text-4xl uppercase text-orange-light sm:text-5xl lg:w-70">État des routes</h2>
                    <p class="relative z-10 archivo text-right text-xl font-bold uppercase text-white sm:text-2xl"><?php echo esc_html($meteo_date); ?></p>
                <?php else : ?>
                    <h2 class="titre-section-accueil relative z-10 mt-3 mb-3 w-auto text-4xl uppercase text-orange-light sm:text-5xl lg:w-90 lg:text-6xl">État des routes</h2>
                    <p class="relative z-10 archivo text-left text-xl font-bold uppercase text-[#3d3b3b] sm:text-2xl lg:text-3xl"><?php echo esc_html(wp_date('j F Y')); ?></p>
                <?php endif; ?>

                <?php if ($meteo_announcement) : ?>
                    <h3 class="relative z-10 mb-3 text-2xl uppercase text-black sm:text-3xl">Avertissements en vigueur</h3>
                    <img src="<?php echo esc_url(get_template_directory_uri() . '/assets/objets/highway.png'); ?>" alt="" aria-hidden="true" class="deco-saut absolute top-14 -right-10 z-5 w-96 opacity-60 sm:w-120 lg:w-150 lg:opacity-100">
                    <div class="relative z-20 mt-10 flex min-h-[240px] flex-col gap-4 rounded-3xl bg-yellow p-6 lg:mt-15 lg:min-h-[300px]">
                        <img src="<?php echo esc_url(get_template_directory_uri() . '/assets/objets/alert.png'); ?>" alt="" aria-hidden="true" class="deco-saut absolute -top-12 left-0 w-28 sm:w-35 lg:-top-15">
                        <p class="text-base text-black sm:text-lg lg:text-[1.25rem]"><?php echo nl2br(esc_html($meteo_announcement)); ?></p>
                    </div>
                <?php else : ?>
                    <img src="<?php echo esc_url(get_template_directory_uri() . '/assets/objets/highway.png'); ?>" alt="" aria-hidden="true" class="deco-saut absolute top-16 -right-10 z-0 w-96 opacity-60 sm:w-128 lg:top-20 lg:w-175 lg:opacity-100">
                    <div class="relative z-20 mt-8 flex min-h-[220px] flex-col gap-4 rounded-3xl bg-yellow p-6 lg:mt-15 lg:min-h-[270px]">
                        <p class="text-base leading-relaxed text-black sm:text-lg lg:pt-5 lg:text-[1.35rem]">
                            Aucun avertissement météo n'est actuellement en vigueur en Matanie.
                            <br><br>
                            Planifiez vos déplacements en toute tranquillité et consultez ici les conditions météorologiques complètes en temps réel, les prévisions détaillées et l'état du réseau routier.
                        </p>
                    </div>
                <?php endif; ?>
            </div>

            <!-- Carte Google Maps + bouton Québec 511 -->
            <div class="relative z-10 h-[360px] sm:h-[420px] lg:h-full">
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

    <!-- Boule disco entre Météo et Prochaines émissions (tablette & PC) -->
    <div class="relative z-20 hidden h-0 md:block">
        <div class="disco-swing pointer-events-none absolute top-0 left-24 h-72 w-48 -translate-y-[38%] lg:left-50 lg:h-85 lg:w-55">
            <img src="<?php echo esc_url(get_template_directory_uri() . '/assets/objets/disco-ball2.png'); ?>" alt="" aria-hidden="true" class="h-full w-full -scale-x-100 object-cover object-bottom">
        </div>
    </div>

    <!-- Section 2 : Prochaines émissions -->
    <section id="home-upcoming" class="clip-waves2 relative z-10 -mt-(--wave-h) bg-[#fff] bg-cover bg-center pb-28 md:h-[916px] md:pb-0"
        style="background-image: url('<?php echo esc_url(get_template_directory_uri() . '/assets/objets/overlay-texturepapier.png'); ?>');">
        <div class="flex items-center justify-end gap-2">
            <h2 class="titre-section-accueil mt-6 ml-auto w-auto text-right text-3xl leading-tight uppercase text-violet sm:mt-10 sm:text-5xl md:w-110 md:text-6xl md:leading-14">Prochaines émissions</h2>
            <img src="<?php echo esc_url(get_template_directory_uri() . '/assets/objets/micro.png'); ?>" alt="micro" class="micro-emissions-flottant -mt-4 w-24 shrink-0 translate-y-4 scale-105 sm:w-36 md:-mt-20 md:w-60 md:translate-y-13 md:scale-110">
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
                <?php foreach ($cartes as $carte) :
                    $est_en_cours = $carte['id'] === $id_en_cours;
                    $est_passee   = $carte['fin'] <= $minutes_actuelles;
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
                        class="carte-emission-accueil group shrink-0 no-underline <?php echo $est_en_cours ? 'est-en-cours' : ''; ?>">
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

        <div class="mx-auto mt-4 flex w-full max-w-[260px] md:mr-4 md:ml-auto md:w-[280px]">
            <a class="btn-press flex min-h-14 flex-1 items-center justify-center rounded-full bg-white text-xl font-bold sm:min-h-16 sm:text-2xl"
                href="<?php echo esc_url(efc_get_template_page_url('templates/template-programmation.php', '/programmation/')); ?>">
                Voir plus
            </a>
        </div>
    </section>

    <!-- Vague Prochaines émissions -> Dernières nouvelles -->
    <svg class="hero-wave full-bleed relative z-10 -mt-16 -mb-px block h-16 w-full text-violet md:-mt-24 md:h-24" viewBox="0 0 1440 100"
        preserveAspectRatio="none" aria-hidden="true">
        <path fill="currentColor"
            d="M0 40 Q 60 0 120 40 T 240 40 T 360 40 T 480 40 T 600 40 T 720 40 T 840 40 T 960 40 T 1080 40 T 1200 40 T 1320 40 T 1440 40 V100 H0 Z" />
    </svg>

    <!-- Section 3 : Dernières nouvelles -->
    <section id="home-news" class="relative z-10 overflow-x-clip bg-violet bg-cover bg-center pb-16 md:pb-24">
        <div class="grid grid-cols-1 items-start gap-10 px-4 py-12 lg:grid-cols-[28rem_1fr] lg:gap-16">
            <!-- Colonne gauche : Titre + intro + bouton -->
            <div class="mt-3 -rotate-2 lg:-rotate-3">
                <div class="mb-6 flex items-end gap-3 md:mb-12">
                    <img src="<?php echo esc_url(get_template_directory_uri() . '/assets/objets/megaphone-orange.png'); ?>" alt="" aria-hidden="true"
                        class="deco-saut deco-saut--transform pointer-events-none hidden w-48 rotate-2 md:block md:w-110 md:absolute md:translate-y-75 md:-translate-x-60">
                    <h2 class="titre-section-accueil relative w-full text-left text-4xl leading-tight uppercase text-white sm:text-5xl md:left-25 md:w-110 md:text-right md:text-6xl md:leading-14">
                        Dernières nouvelles
                    </h2>
                </div>
                <p class="w-full text-lg font-light leading-snug text-white sm:text-xl md:ml-10 md:w-[500px] md:text-[26px]">
                    Restez branchés sur ce qui fait vibrer La Matanie : actualités locales, vie communautaire, culture et sport. Toute l'info de chez nous, racontée par votre radio.
                </p>
                <div class="mt-8 flex items-center gap-4 rotate-2 md:mt-12 md:ml-[35px] md:rotate-3">
                    <a class="btn-press flex min-h-14 w-[220px] shrink-0 items-center justify-center rounded-full bg-white text-xl font-bold sm:min-h-16 sm:w-[250px] sm:text-2xl"
                        href="<?php echo esc_url(get_post_type_archive_link('post')); ?>">
                        Voir plus
                    </a>
                </div>
            </div>

            <!-- Colonne droite : 3 dernières nouvelles -->
            <div class="w-full min-w-0 max-w-[800px] justify-self-end self-start">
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
                                <div class="h-52 overflow-hidden bg-gray-200 sm:h-[250px]">
                                    <?php if ($image) : ?>
                                        <img src="<?php echo esc_url($image); ?>" alt="<?php echo esc_attr($titre); ?>" class="h-full w-full object-cover transition-transform duration-300 group-hover:scale-105">
                                    <?php endif; ?>
                                </div>
                                <div class="flex flex-1 flex-col gap-2 p-5">
                                    <?php if (!empty($categories)) : ?>
                                        <p class="text-xs font-bold tracking-widest uppercase text-orange"><?php echo esc_html($categories[0]->name); ?></p>
                                    <?php endif; ?>
                                    <h3 class="text-lg font-bold leading-snug text-black"><?php echo esc_html($titre); ?></h3>
                                    <p class="mt-auto text-sm text-black/40"><?php echo esc_html($date); ?></p>
                                </div>
                            </div>
                        </a>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
    </section>

    <!-- Section 4 : Concours et Radio Bingo -->
    <section id="home-contests" class="clip-waves2 relative z-10 -mt-(--wave-h) overflow-hidden bg-beige pb-12!">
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
        <!-- Fond plage (PC à gauche / Mobile plein écran) -->
        <img src="<?php echo esc_url(get_template_directory_uri() . '/assets/objets/plage.png'); ?>" alt="" aria-hidden="true"
            class="pointer-events-none absolute inset-y-0 left-0 hidden h-full w-1/3 object-cover lg:block">
        <img src="<?php echo esc_url(get_template_directory_uri() . '/assets/objets/plage mobile.png'); ?>" alt="" aria-hidden="true"
            class="pointer-events-none absolute inset-0 h-full w-full object-cover object-top lg:hidden">

        <div class="relative grid grid-cols-1 items-center gap-10 px-4 py-12 lg:grid-cols-[1fr_34rem] lg:gap-16">
            <!-- Cartes des concours (gauche sur PC, bas sur mobile) -->
            <div class="order-2 flex w-full max-w-[800px] min-w-0 flex-col gap-5 justify-self-start lg:order-none lg:w-[80%] lg:gap-6">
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
                        <h3 class="archivo text-sm uppercase text-black">Aucun concours en cours</h3>
                        <p class="text-lg text-black/80 lg:text-[26px]">Restez à l'écoute pour nos prochains concours !</p>
                    </div>
                <?php endif; ?>
            </div>

            <!-- Titre, mascotte et bouton (droite sur PC, haut sur mobile) -->
            <div class="relative order-1 flex flex-col items-start text-left text-black lg:order-none lg:items-end lg:text-right">
                <!-- Radio et points (PC) -->
                <div class="relative hidden h-[200px] w-[220px] lg:mr-24 lg:block lg:h-[300px] lg:w-[340px]">
                    <img src="<?php echo esc_url(get_template_directory_uri() . '/assets/objets/rond-points.png'); ?>" alt="" aria-hidden="true"
                        class="meteo-sun-spin absolute inset-0 h-full w-full translate-x-30 translate-15 scale-135 object-contain">
                    <img src="<?php echo esc_url(get_template_directory_uri() . '/assets/objets/radio.png'); ?>" alt="" aria-hidden="true"
                        class="deco-saut deco-saut--transform absolute top-[35%] left-1/2 w-[100px] -translate-x-1/2 -translate-y-25 rotate-20 lg:w-[140px]">
                </div>

                <!-- Titre + flèches -->
                <div class="relative flex items-center gap-3 lg:-mt-36 lg:-translate-x-25">
                    <h2 class="titre-section-accueil text-left text-4xl leading-[0.95] uppercase text-black sm:text-5xl lg:whitespace-nowrap lg:text-right lg:text-6xl">
                        Concours<br>&amp; Radio Bingo
                    </h2>
                    <img src="<?php echo esc_url(get_template_directory_uri() . '/assets/objets/2fleches.png'); ?>" alt="" aria-hidden="true"
                        class="deco-saut w-16 shrink-0 rotate-6 sm:w-24 lg:w-[150px]">
                </div>

                <p class="z-10 mt-4 w-full text-lg font-light leading-snug text-black sm:mt-6 sm:text-xl lg:text-[26px]">
                    Tentez votre chance au Radio Bingo en direct sur nos ondes et participez aux concours offerts par nos partenaires ! De beaux prix vous attendent, et chaque participation aide à faire vivre votre radio communautaire.
                </p>

                <!-- Mascotte + bouton Voir plus -->
                <div class="mt-6 flex w-full items-center justify-between gap-4 lg:mt-2 lg:pl-12">
                    <button type="button" class="programme-hero__mascot mascotte-concours-accueil !w-24 !basis-24 sm:!w-32 sm:!basis-32 lg:!w-[150px] lg:!basis-[150px]" aria-label="Faire sauter la mascotte">
                        <img class="programme-hero__mascot-image lg:translate-x-20 lg:translate-y-18"
                            src="<?php echo esc_url(get_template_directory_uri() . '/assets/objets/Personnage.png'); ?>"
                            alt="" aria-hidden="true">
                        <span class="programme-hero__note programme-hero__note--one" aria-hidden="true">♪</span>
                        <span class="programme-hero__note programme-hero__note--two" aria-hidden="true">♫</span>
                        <span class="programme-hero__note programme-hero__note--three" aria-hidden="true">♪</span>
                    </button>
                    <a class="btn-press flex min-h-14 w-[180px] shrink-0 items-center justify-center rounded-full bg-violet text-xl font-bold text-white lg:-mt-10 lg:w-[250px] lg:text-2xl"
                        href="<?php echo esc_url($url_concours); ?>">
                        Voir plus
                    </a>
                </div>
            </div>
        </div>
    </section>

    <!-- Section 5 : Vie locale -->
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
        'annonces'   => ['titre' => 'Annonces',                     'texte' => 'Objets à vendre, services, activités et avis à la population : les petites annonces de chez nous, partagées en ondes et sur le site.'],
        'commerces'  => ['titre' => 'Commerces<br>&amp; organismes', 'texte' => 'Nouvelles ouvertures, événements et initiatives des commerces et organismes de la région. Découvrez ce qui bouge près de chez vous et encouragez l’achat local.'],
        'emplois'    => ['titre' => 'Emploi',                       'texte' => 'Les offres d’emploi des entreprises et organismes de La Matanie, mises à jour chaque semaine. Vous embauchez ? Faites-nous parvenir votre offre.'],
        'avis-deces' => ['titre' => 'Avis de<br>décès',             'texte' => 'Les avis de décès de la région, partagés avec respect. Une pensée pour les familles et les proches qui traversent un moment difficile.', 'image' => 'https://projet4.timmatane.ca/2026/efc/eq1/wp-content/uploads/2026/12/david-tomaseti-AaZlf5FgUws-unsplash-scaled-e1796674816257.jpg'],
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
                <h3 class="font-title text-2xl font-black uppercase leading-none text-purple sm:text-3xl lg:text-4xl"><?php echo wp_kses($carte['titre'], ['br' => []]); ?></h3>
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
    <section id="home-vie-locale" class="clip-waves2 relative z-10 -mt-(--wave-h) overflow-hidden bg-yellow pb-12! md:pb-24!">
        <img src="<?php echo esc_url(get_template_directory_uri() . '/assets/objets/vecteur4.png'); ?>" alt="" aria-hidden="true"
            class="pointer-events-none absolute inset-x-0 top-35 z-0 hidden w-350 max-w-none translate-x-100 opacity-85 md:block">

        <div class="relative px-4 py-12">
            <h2 class="titre-section-accueil mb-10 -rotate-2 text-4xl leading-tight uppercase text-white sm:mb-12 sm:-rotate-3 sm:text-6xl sm:leading-14">
                <span class="inline-flex items-center gap-2 sm:gap-3">
                    <svg class="w-10 shrink-0 -translate-y-3 text-violet sm:w-16 sm:-translate-y-5" viewBox="-5 -5 60 96" fill="none" aria-hidden="true">
                        <path d="M25 3L44 19M4 40L30 47M1 78L25 74" stroke="currentColor" stroke-width="7" stroke-linecap="round" />
                    </svg>
                    <span>Vie Locale</span>
                    <svg class="w-10 shrink-0 -translate-y-3 -scale-x-100 text-violet sm:w-16 sm:-translate-y-5" viewBox="-5 -5 60 96" fill="none" aria-hidden="true">
                        <path d="M25 3L44 19M4 40L30 47M1 78L25 74" stroke="currentColor" stroke-width="7" stroke-linecap="round" />
                    </svg>
                </span>
            </h2>

            <div class="relative mx-auto grid max-w-[1400px] grid-cols-1 gap-8 md:grid-cols-[6fr_5fr] md:gap-x-16 md:gap-y-10">
                <img src="<?php echo esc_url(get_template_directory_uri() . '/assets/objets/bouledisco2.png'); ?>" alt="" aria-hidden="true"
                    class="deco-saut absolute -top-78 -right-75 z-0 hidden w-130 -scale-x-100 md:block">

                <!-- Colonne gauche -->
                <div class="flex flex-col gap-8 md:gap-12">
                    <!-- Anniversaires -->
                    <div class="carte-vie-locale-reveal btn-press relative z-10 -rotate-1 rounded-3xl bg-white p-5 sm:-rotate-3 sm:p-8 md:p-12">
                        <img src="<?php echo esc_url(get_template_directory_uri() . '/assets/objets/sun 1.png'); ?>" alt="" aria-hidden="true"
                            class="pointer-events-none meteo-sun-spin absolute -top-40 -right-40 z-20 hidden w-90 md:block">
                        <h3 class="font-title text-3xl font-black uppercase leading-none text-purple break-words sm:text-5xl md:text-6xl">Anniversaires</h3>
                        <p class="mt-3 text-lg leading-tight text-black/80 sm:text-2xl">Bonne fête à nos auditeurs et auditrices de La Matanie !</p>
                        <ul class="mt-6 flex flex-col gap-2">
                            <?php if (empty($vie_locale['anniversaires'])) : ?>
                                <li class="text-lg text-black/60 sm:text-xl">Aucun anniversaire pour le moment.</li>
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
                            class="deco-saut deco-saut--transform absolute top-1/2 -left-65 z-20 hidden w-75 -translate-y-90 md:block">
                        <?php $carte_vie_locale('commerces', '-rotate-1 sm:-rotate-3 md:translate-x-10'); ?>
                    </div>
                    <div class="relative">
                        <?php $carte_vie_locale('avis-deces', '-rotate-1 sm:-rotate-3 md:-translate-x-6'); ?>
                        <img src="<?php echo esc_url(get_template_directory_uri() . '/assets/objets/flowers 1.png'); ?>" alt="" aria-hidden="true"
                            class="deco-saut absolute -bottom-43 -right-45 z-30 hidden w-74 md:block">
                    </div>
                </div>

                <!-- Colonne droite (décalée sur tablette & PC) -->
                <div class="flex flex-col gap-8 md:gap-12 md:pt-48">
                    <?php $carte_vie_locale('annonces', 'rotate-1 sm:rotate-3'); ?>
                    <?php $carte_vie_locale('emplois', 'rotate-1 sm:rotate-2 md:translate-x-6'); ?>
                </div>
            </div>
        </div>
    </section>

    <!-- Vague Vie locale -> Espace publicitaires -->
    <svg class="hero-wave full-bleed relative z-20 -mt-5 -mb-12 block h-16 w-full rotate-180 text-yellow md:-mb-24 md:h-24" viewBox="0 0 1440 100"
        preserveAspectRatio="none" aria-hidden="true">
        <path fill="currentColor"
            d="M0 40 Q 60 0 120 40 T 240 40 T 360 40 T 480 40 T 600 40 T 720 40 T 840 40 T 960 40 T 1080 40 T 1200 40 T 1320 40 T 1440 40 V100 H0 Z" />
    </svg>

    <!-- Section 6 : Espace publicitaires -->
    <section id="home-publicitaires" class="relative z-10 min-h-[500px] bg-[#fff] bg-cover bg-center pt-20 pb-24 md:min-h-[600px] md:pt-36 md:pb-32"
        style="background-image: url('<?php echo esc_url(get_template_directory_uri() . '/assets/objets/overlay-texturepapier.png'); ?>');">
        <div class="flex flex-col gap-10 px-4 lg:flex-row-reverse lg:items-center lg:justify-between">
            <div class="w-full max-w-[520px] text-left lg:mr-10 lg:ml-auto lg:text-right">
                <h2 class="titre-section-accueil mt-4 mb-6 w-full text-left text-4xl leading-none uppercase text-orange sm:text-5xl lg:mt-10 lg:mb-12 lg:text-right lg:text-6xl lg:leading-14">
                    Espace publicitaires
                </h2>
                <p class="mt-2 w-full text-lg font-light leading-snug text-black sm:text-xl lg:text-[26px]">
                    Merci à nos partenaires! Ces commerces et organismes d’ici font vivre votre radio communautaire. Vous aussi, faites rayonner votre entreprise sur nos ondes.
                </p>
                <a class="btn-press mt-6 flex min-h-14 w-[220px] items-center justify-center rounded-full bg-white text-xl font-bold sm:min-h-16 sm:w-[250px] sm:text-2xl lg:ml-auto"
                    href="<?php echo esc_url(efc_get_template_page_url('templates/template-annonceurs.php', '/annonceurs/')); ?>">
                    Voir plus
                </a>
            </div>

            <div class="grid w-full max-w-[600px] grid-cols-2 place-items-center gap-6 p-2 sm:gap-10 sm:p-4 md:max-w-[800px] md:grid-cols-3">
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

    <!-- Section 7 : Nous soutenir -->
    <section id="home-soutenir" class="clip-waves2 relative z-10 -mt-(--wave-h) overflow-hidden bg-orange pb-16!">
        <div class="relative grid grid-cols-1 items-center gap-12 px-4 pt-12 lg:grid-cols-2 lg:gap-20 lg:pt-20">
            <!-- Texte + bouton -->
            <div class="relative flex flex-col items-start">
                <div class="mb-4 -rotate-1 sm:mb-6 sm:-rotate-2">
                    <h2 class="titre-section-accueil relative mb-6 inline-block text-4xl leading-none uppercase text-white sm:text-5xl md:mb-8 md:text-6xl md:leading-14">
                        Nous soutenir
                    </h2>
                    <p class="soutenir-accueil-reveal max-w-[440px] text-lg font-light leading-snug text-white sm:text-xl lg:text-[26px]">
                        Nous soutenir, c’est contribuer à la culture québécoise! Aidez-nous à vous tenir informés de l’actualité. Une radio familiale pour vous, avec vous.
                    </p>
                </div>
                <a class="soutenir-accueil-reveal btn-press mt-6 flex min-h-14 w-[220px] items-center justify-center rounded-full bg-violet text-xl font-bold text-white sm:mt-10 sm:min-h-16 sm:w-[250px] sm:text-2xl"
                    href="<?php echo esc_url(efc_get_template_page_url('templates/template-soutenir.php', '/soutenir/')); ?>">
                    Faire un don
                </a>
            </div>

            <!-- Photo studio + antenne + Merci -->
            <div class="soutenir-accueil-reveal relative mt-8 mb-10 lg:mt-0 lg:mb-0">
                <img src="<?php echo esc_url(get_template_directory_uri() . '/assets/objets/antenne.png'); ?>" alt="" aria-hidden="true"
                    class="pointer-events-none absolute -top-14 left-4 z-20 w-24 sm:-top-20 sm:left-10 sm:w-32 md:-top-24 md:w-40">
                <img class="relative z-10 aspect-[4/3] w-full rounded-3xl object-cover grayscale lg:w-[80%] lg:translate-x-28"
                    src="<?php echo esc_url(get_template_directory_uri() . '/assets/objets/photo-équipe1.png'); ?>"
                    alt="L’équipe de la radio en studio">
                <span class="pointer-events-none absolute -bottom-8 right-2 z-20 -rotate-6 text-5xl italic text-white lg:-bottom-10 lg:text-6xl xl:-right-10 xl:text-7xl"
                    style="font-family: 'Segoe Script', 'Brush Script MT', 'Lucida Handwriting', cursive;" aria-hidden="true">
                    Merci !
                </span>
            </div>
        </div>
    </section>

    <!-- Vague inférieure (orange -> pied de page) -->
    <svg class="hero-wave full-bleed relative z-10 -mt-px -mb-16 block h-16 w-full rotate-180 text-orange md:-mb-24 md:h-24" viewBox="0 0 1440 100"
        preserveAspectRatio="none" aria-hidden="true">
        <path fill="currentColor"
            d="M0 40 Q 60 0 120 40 T 240 40 T 360 40 T 480 40 T 600 40 T 720 40 T 840 40 T 960 40 T 1080 40 T 1200 40 T 1320 40 T 1440 40 V100 H0 Z" />
    </svg>
</main>

<?php get_footer(); ?>