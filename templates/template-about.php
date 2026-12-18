<?php
/*
Template Name: À propos
*/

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

if (!function_exists('radio_asset_url')) {
    function radio_asset_url($relative)
    {
        $rel = radio_find_asset($relative);
        return $rel ? get_template_directory_uri() . '/' . $rel : null;
    }
}

if (!function_exists('radio_wave')) {
    function radio_wave($classes)
    {
    ?>
        <svg class="hero-wave -mt-px -mb-px block h-16 w-full rotate-180 md:h-24 <?php echo esc_attr($classes); ?>" viewBox="0 0 1440 100"
            preserveAspectRatio="none" aria-hidden="true">
            <path fill="currentColor"
                d="M0 40 Q 60 0 120 40 T 240 40 T 360 40 T 480 40 T 600 40 T 720 40 T 840 40 T 960 40 T 1080 40 T 1200 40 T 1320 40 T 1440 40 V100 H0 Z" />
        </svg>
    <?php
    }
}

if (!function_exists('radio_decorations')) {
    function radio_decorations($items, $base_class = 'soutenir-attraper donation-float')
    {
        foreach ($items as $item) {
            $url = radio_asset_url('assets/objets/' . $item['asset']);
            if (!$url) {
                continue;
            }
            printf(
                '<img src="%s" alt="" aria-hidden="true" class="%s">',
                esc_url($url),
                esc_attr($base_class . ' ' . $item['class'])
            );
        }
    }
}

// numéros de téléphone -> liens tel:
if (!function_exists('radio_phone_links')) {
    function radio_phone_links($html)
    {
        return preg_replace_callback(
            '~<a\b[^>]*>.*?</a>(*SKIP)(*F)|(?<![\w/])(\+?1?[\s().-]*\d{3}[\s().-]*\d{3}[\s.-]*\d{4})(?!\w)~is',
            function ($matches) {
                if (empty($matches[1])) {
                    return $matches[0];
                }
                $number = trim($matches[1]);
                $telephone = preg_replace('/[^\d+]/', '', $number);
                return '<a href="tel:' . esc_attr($telephone) . '">' . esc_html($number) . '</a>';
            },
            $html
        );
    }
}

if (!function_exists('radio_member_card')) {
    function radio_member_card($member)
    {
        $uid = 'member-' . $member['id'];
        $img = radio_image($member['photo'], $member['name']);
        $radius = $member['shape'] === 'round' ? 'rounded-full' : 'rounded-3xl';
    ?>
        <li class="radio-card group shrink-0 snap-center scale-75 opacity-50 transition duration-300 data-[active=true]:scale-115 data-[active=true]:opacity-100" data-card>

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
                <div class="radio-card__photo aspect-square overflow-hidden bg-white <?php echo $radius; ?>">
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
                           bg-yellow px-4 py-1.5 text-base font-bold text-white shadow-[2px_2px_0_0_#0F0E0F]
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
                   rounded-3xl border-[3px] border-black bg-beige p-0 text-black shadow-[0_6px_0_#0F0E0F] backdrop:bg-black/60"
            aria-labelledby="<?php echo esc_attr($uid); ?>-title">
            <div class="radio-dialog__inner relative isolate">

                <span class="radio-dialog__bubble radio-dialog__bubble--two" aria-hidden="true"></span>

                <button type="button" data-close
                    class="absolute right-4 top-4 z-10 grid size-10 cursor-pointer place-items-center rounded-full border-2 border-black bg-white font-bold shadow-[0_4px_0_#0F0E0F]
                           transition hover:translate-y-1 hover:bg-yellow hover:shadow-none focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-purple"
                    aria-label="Fermer">
                    ✕
                </button>

                <!-- en-tête violet : photo + nom + rôle -->
                <header class="radio-dialog__header flex flex-col items-center gap-5 bg-violet px-6 pt-10 pb-7 text-center sm:flex-row sm:items-center sm:gap-8 sm:px-10 sm:pt-8 sm:text-left">
                    <?php if ($img && $img['url']) : ?>
                        <img src="<?php echo esc_url($img['url']); ?>"
                            alt="<?php echo esc_attr($img['alt']); ?>"
                            class="aspect-square w-36 shrink-0 border-[3px] border-black bg-white object-cover shadow-[-5px_6px_0_#0F0E0F] sm:w-44 <?php echo $radius; ?>">
                    <?php endif; ?>

                    <div class="min-w-0 flex-1 sm:pr-10">
                        <h3 id="<?php echo esc_attr($uid); ?>-title"
                            class="font-title text-3xl font-black uppercase leading-none text-white wrap-anywhere sm:text-5xl">
                            <?php echo esc_html($member['name']); ?>
                        </h3>
                        <?php if ($member['role']) : ?>
                            <p class="mt-4 inline-block rounded-full border-2 border-black bg-yellow px-4 py-1.5 font-bold text-black shadow-[0_3px_0_#0F0E0F]">
                                <?php echo esc_html($member['role']); ?>
                            </p>
                        <?php endif; ?>
                    </div>
                </header>

                <?php if ($member['text']) : ?>
                    <div class="radio-dialog__bio border-t-[3px] border-black px-6 py-7 text-base leading-relaxed wrap-anywhere sm:px-10 sm:py-9 sm:text-lg">
                        <?php echo wp_kses_post(wpautop($member['text'])); ?>
                    </div>
                <?php endif; ?>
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
        $icon_url = radio_asset_url($icon);
        $line_url = $line ? radio_asset_url($line) : null;
        $nav = [
            -1 => ['label' => 'Afficher le précédent : ', 'arrow' => '←'],
            1  => ['label' => 'Afficher le suivant : ',   'arrow' => '→'],
        ];
    ?>
        <section class="about-team-section about-team-section--<?php echo esc_attr($align); ?> relative isolate py-10 md:py-14" aria-labelledby="<?php echo esc_attr($id); ?>">
            <span class="about-team-section__bubble about-team-section__bubble--middle" aria-hidden="true"></span>

            <div class="about-reveal container relative z-10 mx-auto mb-10 flex items-center gap-4 px-10<?php echo $align === 'right' ? ' flex-row-reverse justify-start' : ''; ?>">
                <h2 id="<?php echo esc_attr($id); ?>"
                    class="titre-section-accueil font-title text-4xl font-black uppercase text-yellow sm:text-5xl lg:text-6xl">
                    <?php echo esc_html($title); ?>
                </h2>
                <?php if ($icon_url) : ?>
                    <img src="<?php echo esc_url($icon_url); ?>" alt="" class="radio-icon scale-90" aria-hidden="true">
                <?php else : ?>
                    <?php echo esc_html($icon); ?>
                <?php endif; ?>
            </div>

            <div class="about-reveal relative">
                <?php if ($line_url) : ?>
                    <!-- ligne pointillée : moitié de la page, départ juste au-dessus des cercles -->
                    <img src="<?php echo esc_url($line_url); ?>" alt="" aria-hidden="true" class="about-team-line">
                <?php endif; ?>
                <ul id="<?php echo esc_attr($id); ?>-track" data-track
                    class="radio-track relative z-1 flex snap-x snap-mandatory overflow-x-auto pb-12 pt-10
                           list-none m-0 scrollbar-none [&::-webkit-scrollbar]:hidden">
                    <?php foreach ($members as $member) {
                        radio_member_card($member);
                    } ?>
                </ul>
            </div>

            <div class="about-reveal container mx-auto mt-2 flex justify-center gap-3 px-10">
                <?php foreach ($nav as $direction => $btn) : ?>
                    <button type="button" data-scroll="<?php echo $direction; ?>" data-target="<?php echo esc_attr($id); ?>-track"
                        class="cursor-pointer rounded-full btn-press bg-white size-11 font-bold shadow-[0_4px_0_#0F0E0F]
                               hover:bg-yellow focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-purple
                               disabled:cursor-not-allowed disabled:opacity-40 disabled:shadow-none"
                        aria-label="<?php echo esc_attr($btn['label'] . $title); ?>"
                        <?php if (count($members) < 2) : ?>disabled title="Ajoutez au moins deux profils pour naviguer." <?php endif; ?>><?php echo $btn['arrow']; ?></button>
                <?php endforeach; ?>
            </div>

            <?php foreach ($members as $member) {
                radio_member_dialog($member);
            } ?>
        </section>
<?php
    }
}

// mission
$mission_title = get_field('mission_title') ?: get_the_title();
$mission_text  = get_field('mission_text');
$mission_img   = [
    'vector'    => radio_asset_url('assets/objets/vecteur.png'),
    'megaphone' => radio_asset_url('assets/objets/megaphone.png'),
    'mascot'    => radio_asset_url('assets/objets/Personnage2.png'),
];
$mission_stars = [
    ['asset' => 'Star2.png', 'class' => 'about-mission__star--one'],
    ['asset' => 'Star5.png', 'class' => 'about-mission__star--two'],
    ['asset' => 'Star3.png', 'class' => 'about-mission__star--three'],
];

// animateurs + employés
$query_args = [
    'post_status'    => 'publish',
    'posts_per_page' => -1,
    'orderby'        => ['menu_order' => 'ASC', 'title' => 'ASC'],
];

$animators = array_map(function ($p) {
    return [
        'id'    => $p->ID,
        'name'  => get_the_title($p),
        'role'  => get_field('role', $p->ID),
        'photo' => get_field('photo', $p->ID),
        'text'  => get_field('bio', $p->ID),
        'shape' => 'round',
    ];
}, get_posts($query_args + ['post_type' => 'animateur']));

$team = array_map(function ($p) {
    return [
        'id'    => $p->ID,
        'name'  => get_field('prenom_nom', $p->ID) ?: get_the_title($p),
        'role'  => get_field('role', $p->ID),
        'photo' => get_field('photo', $p->ID),
        'text'  => get_field('description', $p->ID),
        'shape' => 'squircle',
    ];
}, get_posts($query_args + ['post_type' => 'equipe']));

// partenaires
$all_partners = get_posts($query_args + ['post_type' => 'partenaire']);
$partners_art = [
    ['asset' => 'Star3.png',     'class' => 'about-section-art__star about-section-art__star--partners-one'],
    ['asset' => 'Star2.png',     'class' => 'about-section-art__star about-section-art__star--partners-two'],
    ['asset' => 'Star4.png',     'class' => 'about-section-art__wave about-section-art__wave--partners'],
    ['asset' => 'Star5.png',     'class' => 'about-section-art__star about-section-art__star--partners-three'],
    ['asset' => 'Star.png',      'class' => 'about-section-art__star about-section-art__star--partners-four'],
    ['asset' => 'Ellipse10.png', 'class' => 'about-section-art__dot about-section-art__dot--partners'],
    ['asset' => 'vecteur2.png',  'class' => 'about-section-art__wave about-section-art__wave--partners-two'],
];

// nous joindre
$nous_joindre_title = get_field('nous_joindre_title');
$nous_joindre_texte = get_field('nous_joindre_texte');
$nous_joindre_html  = $nous_joindre_texte ? radio_phone_links(make_clickable(wpautop($nous_joindre_texte))) : '';
$contact_art = [
    ['asset' => 'Star5.png',     'class' => 'about-section-art__star about-section-art__star--contact-one'],
    ['asset' => 'Star2.png',     'class' => 'about-section-art__star about-section-art__star--contact-two'],
    ['asset' => 'Ellipse9.png',  'class' => 'about-section-art__dot about-section-art__dot--contact'],
    ['asset' => 'Ellipse10.png', 'class' => 'about-section-art__dot about-section-art__dot--contact-two'],
];

get_header();
?>

<main class="about-page overflow-x-clip bg-beige pb-12 font-sans text-black">

    <?php radio_wave('text-[#fdbe00] bg-violet'); ?>

    <section class="about-mission relative isolate overflow-hidden bg-violet text-white" aria-labelledby="mission-title">

        <!-- décor -->
        <?php if ($mission_img['vector']) : ?>
            <img src="<?php echo esc_url($mission_img['vector']); ?>" alt="" aria-hidden="true" class="about-mission__vector">
        <?php endif; ?>
        <div class="about-mission__sound" aria-hidden="true"></div>
        <?php if ($mission_img['megaphone']) : ?>
            <img src="<?php echo esc_url($mission_img['megaphone']); ?>" alt="" aria-hidden="true" class="about-mission__megaphone">
        <?php endif; ?>
        <?php radio_decorations($mission_stars, 'soutenir-attraper soutenir-draggable donation-float about-mission__star'); ?>

        <!-- texte -->
        <div class="container relative z-10 mx-auto px-6 py-14 sm:px-10 md:py-20">
            <div class="about-mission__copy">
                <div class="about-reveal about-mission__heading mb-5 flex items-center gap-3 sm:gap-6">
                    <h1 id="mission-title" class="titre-section-accueil about-mission__title font-title font-black uppercase">
                        <?php echo esc_html($mission_title); ?>
                    </h1>

                    <?php if ($mission_img['mascot']) : ?>
                        <button type="button" class="mascotte-meteo about-mission__mascot" aria-label="Faire sauter la mascotte">
                            <img src="<?php echo esc_url($mission_img['mascot']); ?>" alt="" aria-hidden="true">
                            <span class="mascotte-meteo__note-musicale mascotte-meteo__note-musicale--one" aria-hidden="true">♪</span>
                            <span class="mascotte-meteo__note-musicale mascotte-meteo__note-musicale--two" aria-hidden="true">♫</span>
                            <span class="mascotte-meteo__note-musicale mascotte-meteo__note-musicale--three" aria-hidden="true">♪</span>
                        </button>
                    <?php endif; ?>
                </div>

                <?php if ($mission_text) : ?>
                    <div class="about-reveal about-mission__text leading-relaxed">
                        <?php echo wp_kses_post(wpautop($mission_text)); ?>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </section>

    <?php radio_wave('text-violet'); ?>

    <div class="about-team-wrap relative isolate overflow-hidden">
        <?php radio_carousel('animateurs', 'Animateurs', 'assets/objets/micro.png', $animators, 'left', 'assets/objets/vecteur5.png'); ?>
        <?php radio_carousel('equipe', 'Employés', 'assets/objets/old-cam.png', $team, 'right'); ?>
    </div>

    <div class="container mx-auto px-4">

        <?php if (!empty($all_partners)) : ?>
            <section class="about-reveal about-partners my-20 min-[1580px]:-translate-x-20" aria-labelledby="partenaires-title">
                <div class="about-section-art about-section-art--partners" aria-hidden="true">
                    <?php radio_decorations($partners_art); ?>
                </div>

                <h2 id="partenaires-title" class="about-partners__title font-title font-black uppercase">
                    NOS RÉSEAUX
                </h2>

                <ul class="about-partners__grid grid list-none grid-cols-1 gap-6 p-0 m-0 sm:grid-cols-2 lg:grid-cols-4">
                    <?php foreach ($all_partners as $partner) :
                        $partner_name = get_the_title($partner);
                        $logo = radio_image(get_field('logo', $partner->ID), $partner_name);
                        $link = get_field('link', $partner->ID);
                        if (!$logo || !$logo['url']) {
                            continue;
                        }
                    ?>
                        <li class="about-partner-card">
                            <h3 class="about-partner-card__name font-title font-black uppercase">
                                <?php echo esc_html($partner_name); ?>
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
                                        aria-label="<?php echo esc_attr(sprintf('Visiter le site de %s (nouvel onglet)', $partner_name)); ?>">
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
            <section class="about-reveal about-contact my-20 min-[1580px]:translate-x-80" aria-labelledby="contact-title">
                <div class="about-section-art about-section-art--contact" aria-hidden="true">
                    <?php radio_decorations($contact_art); ?>
                </div>

                <h2 id="contact-title" class="about-contact__title font-title font-black uppercase">
                    <?php echo esc_html($nous_joindre_title ?: 'Nous joindre'); ?>
                </h2>

                <?php if ($nous_joindre_html) : ?>
                    <div class="about-contact__text leading-relaxed">
                        <?php echo wp_kses_post($nous_joindre_html); ?>
                    </div>
                <?php endif; ?>
            </section>
        <?php endif; ?>

    </div>

</main>

<?php radio_wave('text-beige bg-transparent'); ?>

<?php get_footer(); ?>
