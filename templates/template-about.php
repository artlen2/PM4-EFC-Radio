<?php

/*

Template Name: À propos

*/



get_header();





$query_args = [

    'post_status' => 'publish',

    'posts_per_page' => -1,

    'orderby' => ['menu_order' => 'ASC', 'title' => 'ASC'],

];



$all_animators = get_posts($query_args + ['post_type' => 'animateur']);

$all_team_members = get_posts($query_args + ['post_type' => 'equipe']);

$all_partners = get_posts($query_args + ['post_type' => 'partenaire']);





if (!function_exists('radio_image')) {

    function radio_image($field, $fallback_alt = '')

    {

        if (!$field) {

            return null;

        }

        if (is_array($field)) {

            return [

                'url' => $field['url'] ?? '',

                'alt' => !empty($field['alt']) ? $field['alt'] : $fallback_alt,

            ];

        }

        if (is_numeric($field)) {

            return [

                'url' => wp_get_attachment_image_url((int) $field, 'large'),

                'alt' => get_post_meta((int) $field, '_wp_attachment_image_alt', true) ?: $fallback_alt,

            ];

        }

        return ['url' => (string) $field, 'alt' => $fallback_alt];

    }

}





if (!function_exists('radio_find_asset')) {

    function radio_find_asset($relative)

    {

        $relative = ltrim((string) $relative, '/');

        $base = get_template_directory();

        if ($relative === '') {

            return null;

        }

        if (file_exists($base . '/' . $relative)) {

            return $relative;

        }

        $dir  = dirname($relative);

        $name = basename($relative);

        $files = @scandir($base . '/' . $dir);

        if ($files) {

            foreach ($files as $file) {

                if (strcasecmp($file, $name) === 0) {

                    return ($dir === '.' ? '' : $dir . '/') . $file;

                }

            }

        }

        return null;

    }

}



if (!function_exists('radio_member_card')) {

    function radio_member_card($member)

    {

        $uid = 'member-' . $member['id'];

        $img = radio_image($member['photo'], $member['name']);

        $radius = $member['shape'] === 'round' ? 'rounded-full' : 'rounded-3xl';

?>

       

        <li class="radio-card group shrink-0 snap-center scale-80 opacity-50 transition duration-300 data-[active=true]:scale-100 data-[active=true]:opacity-100" data-card>

           

            <div class="radio-card-head flex flex-col justify-end">

                <h4 class="font-title text-lg font-black uppercase leading-tight text-black/60 transition-colors group-data-[active=true]:text-black sm:text-xl wrap-anywhere">

                    <?php echo esc_html($member['name']); ?>

                </h4>

                <?php if ($member['role']) : ?>

                    <p class="mt-0.5 font-semibold leading-tight text-purple">

                        <?php echo esc_html($member['role']); ?>

                    </p>

                <?php endif; ?>

            </div>



     

            <div class="relative mt-2">

                <div class="aspect-square overflow-hidden border-[3px] border-purple bg-white shadow-[0_4px_0_var(--color-purple)]

                            group-data-[active=true]:border-purple <?php echo $radius; ?>">

                    <?php if ($img && $img['url']) : ?>

                        <img src="<?php echo esc_url($img['url']); ?>"

                            alt="<?php echo esc_attr($img['alt']); ?>"

                            class="h-full w-full object-cover"

                            loading="lazy">

                    <?php else : ?>

                        <div class="flex h-full w-full items-center justify-center bg-violet/20 font-title text-purple"

                            aria-hidden="true">

                            <?php echo esc_html(mb_substr($member['name'], 0, 1)); ?>

                        </div>

                    <?php endif; ?>

                </div>



               

                <button type="button"

                    data-open="<?php echo esc_attr($uid); ?>"

                    class="absolute -bottom-2 right-0 translate-x-2 cursor-pointer rounded-xl border-2 border-black

                           bg-yellow px-3 py-1 text-sm font-bold text-white shadow-[2px_2px_0_0_#0F0E0F]

                           transition hover:bg-orange hover:translate-y-0.5 hover:shadow-none focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-purple"

                    aria-label="<?php echo esc_attr(sprintf('Voir plus sur %s', $member['name'])); ?>">

                    Voir plus

                </button>

            </div>

        </li>

    <?php

    }

}



if (!function_exists('radio_member_dialog')) {

    function radio_member_dialog($member)

    {

        $uid = 'member-' . $member['id'];

        $img = radio_image($member['photo'], $member['name']);

        $radius = $member['shape'] === 'round' ? 'rounded-full' : 'rounded-3xl';

    ?>

        <!-- détail des cards pop up-->

        <dialog id="<?php echo esc_attr($uid); ?>"

            class="radio-dialog m-auto max-h-[85dvh] overflow-x-hidden overflow-y-auto overscroll-contain

                   rounded-3xl border-[3px] border-purple bg-beige p-0 text-black shadow-[0_6px_0_var(--color-purple)] backdrop:bg-black/60"

            aria-labelledby="<?php echo esc_attr($uid); ?>-title">

            <div class="radio-dialog__inner relative isolate flex flex-col gap-6 p-6 sm:flex-row sm:items-start sm:gap-8 sm:p-10">


                <span class="radio-dialog__bubble radio-dialog__bubble--two" aria-hidden="true"></span>



                <button type="button" data-close

                    class="absolute right-4 top-4 z-10 grid size-10 cursor-pointer place-items-center rounded-full border-2 border-black bg-white font-bold shadow-[0_4px_0_#0F0E0F]

                           transition hover:translate-y-1 hover:bg-yellow hover:shadow-none focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-purple"

                    aria-label="Fermer">

                    ✕

                </button>



                <?php if ($img && $img['url']) : ?>

                    <img src="<?php echo esc_url($img['url']); ?>"

                        alt="<?php echo esc_attr($img['alt']); ?>"

                        class="mx-auto aspect-square w-40 shrink-0 border-[3px] border-purple object-cover shadow-[0_4px_0_var(--color-purple)] sm:mx-0 sm:w-52 <?php echo $radius; ?>">

                <?php endif; ?>



                <div class="min-w-0 flex-1 text-center sm:pt-2 sm:text-left">

                    <h3 id="<?php echo esc_attr($uid); ?>-title"

                        class="pr-0 font-title text-2xl font-black uppercase leading-tight text-purple wrap-anywhere sm:pr-10 sm:text-4xl">

                        <?php echo esc_html($member['name']); ?>

                    </h3>

                    <?php if ($member['role']) : ?>

                        <p class="mt-3 inline-block rounded-full border-2 border-black bg-yellow px-4 py-1 text-sm font-bold text-white shadow-[0_3px_0_#0F0E0F]">

                            <?php echo esc_html($member['role']); ?>

                        </p>

                    <?php endif; ?>

                    <?php if ($member['text']) : ?>

                        <div class="mt-5 max-w-prose space-y-3 text-left leading-relaxed wrap-anywhere">

                            <?php echo wp_kses_post(wpautop($member['text'])); ?>

                        </div>

                    <?php endif; ?>

                </div>

            </div>

        </dialog>

    <?php

    }

}



if (!function_exists('radio_carousel')) {

    function radio_carousel($id, $title, $icon, $members, $align = 'left', $line = null)

    {

        if (empty($members)) {

            return;

        }

    ?>

        <section class="about-team-section relative isolate py-10" aria-labelledby="<?php echo esc_attr($id); ?>">

            <span class="about-team-section__bubble about-team-section__bubble--middle" aria-hidden="true"></span>



            <div class="container relative z-10 mx-auto mb-8 flex items-center gap-4 px-10<?php echo $align === 'right' ? ' flex-row-reverse justify-start' : ''; ?>">

                <h2 id="<?php echo esc_attr($id); ?>"

                    class="font-title font-black uppercase text-yellow">

                    <?php echo esc_html($title); ?>

                </h2>

                <?php

                $icon_rel = radio_find_asset($icon);

                if ($icon_rel) : ?>

                    <img src="<?php echo esc_url(get_template_directory_uri() . '/' . $icon_rel); ?>"

                        alt="" class="radio-icon" aria-hidden="true">

                <?php else : ?>

                    <?php echo esc_html($icon); ?>

                <?php endif; ?>



            </div>



         

            <div class="relative">

                <?php $line_rel = $line ? radio_find_asset($line) : null; ?>

                <?php if ($line_rel) : ?>

                    <!-- ligne pointillée : moitié de la page, départ juste au-dessus des cercles -->

                    <img src="<?php echo esc_url(get_template_directory_uri() . '/' . $line_rel); ?>"

                        alt="" aria-hidden="true" class="about-team-line">

                <?php endif; ?>

                <ul id="<?php echo esc_attr($id); ?>-track" data-track

                    class="radio-track relative z-1 flex snap-x snap-mandatory overflow-x-auto pb-8 pt-6

                           list-none m-0 scrollbar-none [&::-webkit-scrollbar]:hidden">

                    <?php foreach ($members as $member) {

                        radio_member_card($member);

                    } ?>

                </ul>

            </div>



            <div class="container mx-auto mt-2 flex justify-center gap-3 px-10">

                <button type="button" data-scroll="-1" data-target="<?php echo esc_attr($id); ?>-track"

                    class="cursor-pointer rounded-full btn-press bg-white size-11 font-bold shadow-[0_4px_0_#0F0E0F]

                           hover:bg-yellow focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-purple

                           disabled:cursor-not-allowed disabled:opacity-40 disabled:shadow-none"

                    aria-label="<?php echo esc_attr('Afficher le précédent : ' . $title); ?>"

                    <?php if (count($members) < 2) : ?>disabled title="Ajoutez au moins deux profils pour naviguer." <?php endif; ?>>←</button>

                <button type="button" data-scroll="1" data-target="<?php echo esc_attr($id); ?>-track"



                    class="cursor-pointer rounded-full btn-press bg-white size-11 font-bold shadow-[0_4px_0_#0F0E0F]

                           hover:bg-yellow focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-purple

                           disabled:cursor-not-allowed disabled:opacity-40 disabled:shadow-none"

                    aria-label="<?php echo esc_attr('Afficher le suivant : ' . $title); ?>"

                    <?php if (count($members) < 2) : ?>disabled title="Ajoutez au moins deux profils pour naviguer." <?php endif; ?>>→</button>

            </div>



           

            <?php foreach ($members as $member) {

                radio_member_dialog($member);

            } ?>

        </section>

<?php

    }

}





$animators = array_map(function ($p) {

    return [

        'id'    => $p->ID,

        'name'  => get_the_title($p),

        'role'  => get_field('role', $p->ID),

        'photo' => get_field('photo', $p->ID),

        'text'  => get_field('bio', $p->ID),

        'shape' => 'round',

    ];

}, $all_animators);



$team = array_map(function ($p) {

    return [

        'id'    => $p->ID,

        'name'  => get_field('prenom_nom', $p->ID) ?: get_the_title($p),

        'role'  => get_field('role', $p->ID),

        'photo' => get_field('photo', $p->ID),

        'text'  => get_field('description', $p->ID),

        'shape' => 'squircle',

    ];

}, $all_team_members);





$mission_title = get_field('mission_title');

$mission_text = get_field('mission_text');

$politique_title = get_field('politique_title');

$politique_texte = get_field('politique_texte');

$nous_joindre_title = get_field('nous_joindre_title');

$nous_joindre_texte = get_field('nous_joindre_texte');

$nous_joindre_html = $nous_joindre_texte ? make_clickable(wpautop($nous_joindre_texte)) : '';

if ($nous_joindre_html) {

    $nous_joindre_html = preg_replace_callback(

        '~<a\b[^>]*>.*?</a>(*SKIP)(*F)|(?<![\w/])(\+?1?[\s().-]*\d{3}[\s().-]*\d{3}[\s.-]*\d{4})(?!\w)~is',

        function ($matches) {

            if (empty($matches[1])) {

                return $matches[0];

            }

            $number = trim($matches[1]);

            $telephone = preg_replace('/[^\d+]/', '', $number);

            return '<a href="tel:' . esc_attr($telephone) . '">' . esc_html($number) . '</a>';

        },

        $nous_joindre_html

    );

}

$nos_frequences_title = get_field('nos_frequences_title');

$nos_frequences_texte = get_field('nos_frequences_texte');

$about_section_art = [

    'partners' => [

        ['asset' => 'Star3.png', 'class' => 'about-section-art__star about-section-art__star--partners-one'],

        ['asset' => 'Star2.png', 'class' => 'about-section-art__star about-section-art__star--partners-two'],

        ['asset' => 'Star4.png', 'class' => 'about-section-art__wave about-section-art__wave--partners'],

        ['asset' => 'Star5.png', 'class' => 'about-section-art__star about-section-art__star--partners-three'],

        ['asset' => 'Star.png', 'class' => 'about-section-art__star about-section-art__star--partners-four'],

        ['asset' => 'Ellipse10.png', 'class' => 'about-section-art__dot about-section-art__dot--partners'],

        ['asset' => 'vecteur2.png', 'class' => 'about-section-art__wave about-section-art__wave--partners-two'],

    ],

    'contact' => [

        ['asset' => 'Star5.png', 'class' => 'about-section-art__star about-section-art__star--contact-one'],

        ['asset' => 'Star2.png', 'class' => 'about-section-art__star about-section-art__star--contact-two'],

        ['asset' => 'Ellipse9.png', 'class' => 'about-section-art__dot about-section-art__dot--contact'],



     

        ['asset' => 'Ellipse10.png', 'class' => 'about-section-art__dot about-section-art__dot--contact-two'],

    ],

];

?>





<?php



?>





<main class="overflow-x-clip bg-beige pb-12 font-sans text-black">

    <svg class="hero-wave -mt-px -mb-px block h-16 w-full rotate-180 text-[#fdbe00] md:h-24 bg-violet" viewBox="0 0 1440 100"

        preserveAspectRatio="none" aria-hidden="true">

        <path fill="currentColor"

            d="M0 40 Q 60 0 120 40 T 240 40 T 360 40 T 480 40 T 600 40 T 720 40 T 840 40 T 960 40 T 1080 40 T 1200 40 T 1320 40 T 1440 40 V100 H0 Z" />

    </svg>



   

    <?php

    $mission_mascot_rel = radio_find_asset('assets/objets/Personnage2.png');

    $mission_megaphone_rel = radio_find_asset('assets/objets/megaphone.png');

    $mission_vector_rel = radio_find_asset('assets/objets/vecteur.png');

    $mission_stars = [

        ['asset' => 'Star2.png', 'class' => 'about-mission__star--one'],

        ['asset' => 'Star5.png', 'class' => 'about-mission__star--two'],

        ['asset' => 'Star3.png', 'class' => 'about-mission__star--three'],

    ];

    ?>

    <section class="about-mission relative isolate overflow-hidden bg-violet text-white" aria-labelledby="mission-title">

        <?php if ($mission_vector_rel) : ?>

            <img src="<?php echo esc_url(get_template_directory_uri() . '/' . $mission_vector_rel); ?>"

                alt="" aria-hidden="true" class="about-mission__vector">

        <?php endif; ?>



        <div class="about-mission__sound" aria-hidden="true"></div>

        <?php if ($mission_megaphone_rel) : ?>

            <img src="<?php echo esc_url(get_template_directory_uri() . '/' . $mission_megaphone_rel); ?>"

                alt="" aria-hidden="true" class="about-mission__megaphone">

        <?php endif; ?>

        <?php foreach ($mission_stars as $star) :

            $star_rel = radio_find_asset('assets/objets/' . $star['asset']);

            if (!$star_rel) {

                continue;

            }

        ?>

            <img src="<?php echo esc_url(get_template_directory_uri() . '/' . $star_rel); ?>"

                alt="" aria-hidden="true"

                class="soutenir-attraper soutenir-draggable donation-float about-mission__star <?php echo esc_attr($star['class']); ?>">

        <?php endforeach; ?>

        <div class="container relative z-10 mx-auto px-6 py-14 sm:px-10 md:py-20">

            <div class="about-mission__copy">

                <div class="about-mission__heading mb-5 flex items-center gap-3 sm:gap-6">

                    <h1 id="mission-title" class="titre-section-accueil about-mission__title font-title font-black uppercase">

                        <?php echo esc_html($mission_title ?: get_the_title()); ?>

                    </h1>

                    <?php if ($mission_mascot_rel) : ?>

                        <button type="button" class="mascotte-meteo about-mission__mascot" aria-label="Faire sauter la mascotte">

                            <img src="<?php echo esc_url(get_template_directory_uri() . '/' . $mission_mascot_rel); ?>"

                                alt="" aria-hidden="true">

                            <span class="mascotte-meteo__note-musicale mascotte-meteo__note-musicale--one" aria-hidden="true">♪</span>

                            <span class="mascotte-meteo__note-musicale mascotte-meteo__note-musicale--two" aria-hidden="true">♫</span>

                            <span class="mascotte-meteo__note-musicale mascotte-meteo__note-musicale--three" aria-hidden="true">♪</span>

                        </button>

                    <?php endif; ?>

                </div>



                <?php if ($mission_text) : ?>

                    <div class="about-mission__text leading-relaxed">

                        <?php echo wp_kses_post(wpautop($mission_text)); ?>

                    </div>

                <?php endif; ?>

            </div>

        </div>

    </section>



    <svg class="hero-wave -mt-px -mb-px block h-16 w-full rotate-180 text-violet md:h-24" viewBox="0 0 1440 100"

        preserveAspectRatio="none" aria-hidden="true">

        <path fill="currentColor"

            d="M0 40 Q 60 0 120 40 T 240 40 T 360 40 T 480 40 T 600 40 T 720 40 T 840 40 T 960 40 T 1080 40 T 1200 40 T 1320 40 T 1440 40 V100 H0 Z" />

    </svg>



   

    <div class="about-team-wrap relative isolate overflow-hidden">

        <?php radio_carousel('animateurs', 'Animateurs', 'assets/objets/micro.png', $animators, 'left', 'assets/objets/vecteur5.png'); ?>

        <?php radio_carousel('equipe', 'Employés', 'assets/objets/old-cam.png', $team, 'right'); ?>

    </div>



   

    <div class="container mx-auto px-4">





       

        <?php if (!empty($all_partners)) : ?>

            <section class="about-partners my-16" aria-labelledby="partenaires-title">

                <div class="about-section-art about-section-art--partners" aria-hidden="true">

                    <?php foreach ($about_section_art['partners'] as $art) :

                        $art_rel = radio_find_asset('assets/objets/' . $art['asset']);

                        if (!$art_rel) {

                            continue;

                        }

                    ?>

                        <img src="<?php echo esc_url(get_template_directory_uri() . '/' . $art_rel); ?>"

                            alt="" class="donation-float <?php echo esc_attr($art['class']); ?>">

                    <?php endforeach; ?>

                </div>

                <h2 id="partenaires-title" class="about-partners__title font-title font-black uppercase">

                    NOS RÉSEAUX

                </h2>



                <ul class="about-partners__grid grid list-none grid-cols-1 gap-6 p-0 m-0 sm:grid-cols-2 lg:grid-cols-4">

                    <?php foreach ($all_partners as $partner) :

                        $logo = radio_image(get_field('logo', $partner->ID), get_the_title($partner));

                        $link = get_field('link', $partner->ID);

                       

                        if (!$logo || !$logo['url']) {

                            continue;

                        }

                    ?>

                        <li class="about-partner-card">

                            <h3 class="about-partner-card__name font-title font-black uppercase">

                                <?php echo esc_html(get_the_title($partner)); ?>

                            </h3>

                            <div class="about-partner-card__body">

                                <img src="<?php echo esc_url($logo['url']); ?>"

                                    alt="<?php echo esc_attr($logo['alt']); ?>"

                                    class="about-partner-card__logo"

                                    loading="lazy">

                                <?php if ($link) : ?>

                                    <a href="<?php echo esc_url($link); ?>"

                                        target="_blank" rel="noopener noreferrer"

                                        class="about-card-button"

                                        aria-label="<?php echo esc_attr(sprintf('Visiter le site de %s (nouvel onglet)', get_the_title($partner))); ?>">

                                        Découvrir

                                    </a>

                                <?php endif; ?>

                            </div>

                        </li>

                    <?php endforeach; ?>

                </ul>

            </section>

        <?php endif; ?>



       

        <?php if ($nous_joindre_title || $nous_joindre_texte) : ?>

            <section class="about-contact my-16" aria-labelledby="contact-title">

                <div class="about-section-art about-section-art--contact" aria-hidden="true">

                    <?php foreach ($about_section_art['contact'] as $art) :

                        $art_rel = radio_find_asset('assets/objets/' . $art['asset']);

                        if (!$art_rel) {

                            continue;

                        }

                    ?>

                        <img src="<?php echo esc_url(get_template_directory_uri() . '/' . $art_rel); ?>"

                            alt="" class="donation-float <?php echo esc_attr($art['class']); ?>">

                    <?php endforeach; ?>

                </div>

                <h2 id="contact-title" class="about-contact__title font-title font-black uppercase">

                    <?php echo esc_html($nous_joindre_title ?: 'Nous joindre'); ?>

                </h2>

                <?php if ($nous_joindre_texte) : ?>

                    <div class="about-contact__text leading-relaxed">

                        <?php echo wp_kses_post($nous_joindre_html); ?>

                    </div>

                <?php endif; ?>

            </section>

        <?php endif; ?>





    </div>



</main>





<script>

    (function() {

        var reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;



       

        function makeClone(card) {

            var clone = card.cloneNode(true);

            clone.setAttribute('aria-hidden', 'true');

            clone.querySelectorAll('button').forEach(function(b) {

                b.tabIndex = -1;

            });

            return clone;

        }



     

        document.querySelectorAll('[data-track]').forEach(function(track) {

            var originals = Array.prototype.slice.call(track.querySelectorAll('[data-card]'));

            var count = originals.length;

            if (!count) return;

            if (count < 2) {

                originals[0].dataset.active = 'true';

                return;

            }



            var gap = parseFloat(getComputedStyle(track).columnGap) || 0;

            var setWidth = count * (originals[0].offsetWidth + gap);



           

            function jump(left) {

                track.style.scrollSnapType = 'none';

                track.scrollLeft = left;

                track.style.scrollSnapType = '';

            }



             

            var perSide = Math.ceil(track.clientWidth / setWidth) + 1;

            var before = document.createDocumentFragment();

            var after = document.createDocumentFragment();

            for (var i = 0; i < perSide; i++) {

                originals.forEach(function(card) {

                    before.appendChild(makeClone(card));

                    after.appendChild(makeClone(card));

                });

            }

            track.insertBefore(before, originals[0]);

            track.appendChild(after);



           

            var cards = track.querySelectorAll('[data-card]');



           

            function updateActive() {

                var center = track.scrollLeft + track.clientWidth / 2;

                var best = null;

                var bestDist = Infinity;

                cards.forEach(function(card) {

                    var dist = Math.abs(card.offsetLeft + card.offsetWidth / 2 - center);

                    if (dist < bestDist) {

                        bestDist = dist;

                        best = card;

                    }

                });

                cards.forEach(function(card) {

                    card.dataset.active = card === best ? 'true' : 'false';

                });

            }



            var touching = false;

            var timer = null;

            var ticking = false;



            function wrap() {

                if (!touching) {

                    var start = originals[0].offsetLeft;

                    var center = track.scrollLeft + track.clientWidth / 2;

                    var target = null;

                    if (center < start) {

                        target = track.scrollLeft + setWidth;

                    } else if (center >= start + setWidth) {

                        target = track.scrollLeft - setWidth;

                    }

                    if (target !== null) {

                       

                        track.classList.add('is-jumping');

                        jump(target);

                        updateActive();

                        void track.offsetWidth;

                        requestAnimationFrame(function() {

                            track.classList.remove('is-jumping');

                        });

                        return;

                    }

                }

                updateActive();

            }



           

            track.addEventListener('scroll', function() {

                if (!ticking) {

                    ticking = true;

                    requestAnimationFrame(function() {

                        updateActive();

                        ticking = false;

                    });

                }

                clearTimeout(timer);

                timer = setTimeout(wrap, 120);

            }, {

                passive: true

            });



           

            track.addEventListener('touchstart', function() {

                touching = true;

            }, {

                passive: true

            });

            ['touchend', 'touchcancel'].forEach(function(type) {

                track.addEventListener(type, function() {

                    touching = false;

                    clearTimeout(timer);

                    timer = setTimeout(wrap, 150);

                }, {

                    passive: true

                });

            });



         

            jump(originals[0].offsetLeft - (track.clientWidth - originals[0].offsetWidth) / 2);

            updateActive();

        });



       

        document.querySelectorAll('[data-scroll]').forEach(function(btn) {

            btn.addEventListener('click', function() {

                var track = document.getElementById(btn.dataset.target);

                if (!track) return;



                var cards = Array.prototype.slice.call(track.querySelectorAll('[data-card]'));

                if (!cards.length) return;



                var center = track.scrollLeft + track.clientWidth / 2;

                var currentIndex = 0;

                var closestDistance = Infinity;

                cards.forEach(function(card, index) {

                    var cardCenter = card.offsetLeft + card.offsetWidth / 2;

                    var distance = Math.abs(cardCenter - center);

                    if (distance < closestDistance) {

                        closestDistance = distance;

                        currentIndex = index;

                    }

                });



                var direction = Number(btn.dataset.scroll) < 0 ? -1 : 1;

                var target = cards[currentIndex + direction];

                if (!target) return;



                track.scrollTo({

                    left: target.offsetLeft - (track.clientWidth - target.offsetWidth) / 2,

                    behavior: reduceMotion ? 'auto' : 'smooth'

                });

            });

        });



        // ---- voir plus pop up ----

     

        document.addEventListener('click', function(e) {

            var openBtn = e.target instanceof Element ? e.target.closest('[data-open]') : null;

            if (!openBtn) return;

            var dlg = document.getElementById(openBtn.dataset.open);

            if (dlg instanceof HTMLDialogElement && !dlg.open) dlg.showModal();

        });

       

        document.querySelectorAll('dialog').forEach(function(dlg) {

            dlg.querySelector('[data-close]').addEventListener('click', function() {

                dlg.close();

            });

            dlg.addEventListener('click', function(e) {

                if (e.target === dlg) dlg.close();

            });

        });

    })();

</script>



<svg class="hero-wave -mt-px -mb-px block h-16 w-full rotate-180 text-beige md:h-24  bg-transparent" viewBox="0 0 1440 100"

    preserveAspectRatio="none" aria-hidden="true">

    <path fill="currentColor"

        d="M0 40 Q 60 0 120 40 T 240 40 T 360 40 T 480 40 T 600 40 T 720 40 T 840 40 T 960 40 T 1080 40 T 1200 40 T 1320 40 T 1440 40 V100 H0 Z" />

</svg>



<?php get_footer(); ?>