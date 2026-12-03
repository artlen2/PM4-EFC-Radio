<!DOCTYPE html>
<html <?php language_attributes(); ?>>

<head>
    <meta charset="<?php bloginfo('charset'); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <?php wp_head(); ?>
</head>

<body <?php body_class(); ?>>
    <?php wp_body_open(); ?>

    <style>
        #site-header {
            position: fixed;
            inset-inline: 0;
            top: 0;
            z-index: 40;
        }

        body.admin-bar #site-header {
            top: 46px;
        }

        @media (min-width: 783px) {
            body.admin-bar #site-header {
                top: 32px;
            }
        }

        /* Fond semi-transparent au scroll / menu ouvert (sans filter pour garder le SVG net) */
        #site-header-bg {
            position: absolute;
            inset: 0;
            z-index: -1;
            background-color: var(--color-orange, #ff8600);
            opacity: 0;
            pointer-events: none;
            transition: opacity 320ms cubic-bezier(0.22, 1, 0.36, 1);
        }

        #site-header.is-scrolled #site-header-bg,
        #site-header.is-menu-open #site-header-bg {
            opacity: 0.92;
        }

        /* Vagues animées 4 couleurs sous le header et le menu mobile */
        .waves-stack {
            display: block;
            width: 100%;
            overflow: hidden;
            pointer-events: none;
        }

        .site-header-wave-multi {
            position: absolute;
            top: calc(100% - 1px);
            left: 0;
            width: 100%;
            height: 2.75rem;
        }

        @media (min-width: 768px) {
            .site-header-wave-multi {
                height: 3.75rem;
            }
        }

        /* Apparition en cascade (vague par vague avec opacité) */
        .waves-reveal {
            opacity: 0;
            transform: translateY(-12px);
            transition: opacity 360ms cubic-bezier(0.22, 1, 0.36, 1),
                transform 380ms cubic-bezier(0.22, 1, 0.36, 1);
        }

        .waves-reveal--1 {
            transition-delay: 0ms;
        }

        .waves-reveal--2 {
            transition-delay: 60ms;
        }

        .waves-reveal--3 {
            transition-delay: 120ms;
        }

        .waves-reveal--4 {
            transition-delay: 180ms;
        }

        #site-header.is-scrolled .waves-reveal,
        #site-header.is-menu-open .waves-reveal {
            opacity: 1;
            transform: translateY(0);
        }

        /* Mouvement horizontal continu à vitesses différentes (sans will-change pour éviter la pixelisation) */
        .waves-stack__layer--orange {
            color: var(--color-orange, #ff8600);
            animation: rcm-wave-move 6s linear infinite;
        }

        .waves-stack__layer--yellow {
            color: var(--color-yellow, #fdbe00);
            animation: rcm-wave-move 9s linear infinite reverse;
        }

        .waves-stack__layer--violet {
            color: var(--color-violet, #a768f4);
            animation: rcm-wave-move 7.5s linear infinite;
        }

        .waves-stack__layer--purple {
            color: var(--color-purple, #540d6e);
            animation: rcm-wave-move 11.5s linear infinite reverse;
        }

        @keyframes rcm-wave-move {
            0% {
                transform: translateX(0);
            }

            100% {
                transform: translateX(-240px);
            }
        }

        @media (prefers-reduced-motion: reduce) {
            .waves-stack__layer {
                animation: none;
            }

            .waves-reveal {
                transition: none;
            }
        }

        #site-header-bg .site-header-wave-multi {
            display: block;
        }

        #site-nav-menu .site-header-wave-multi {
            display: none;
        }

        #site-nav-menu.is-mobile-open {
            background-color: rgba(255, 134, 0, 0.92);
        }

        #site-nav-menu.is-mobile-open .site-header-wave-multi {
            display: block;
        }

        /* Sous-menus */
        #site-nav-menu .menu-item-has-children {
            position: relative;
        }

        /* Mobile : sous-menu indenté proprement dans le menu burger */
        #site-nav-menu .sub-menu {
            display: flex;
            flex-direction: column;
            gap: 0.25rem;
            margin-top: 0.25rem;
            margin-left: 0.75rem;
            padding-left: 0.75rem;
            border-left: 2px solid rgba(254, 242, 202, 0.45);
            font-size: 1rem;
        }

        /* Desktop (lg+) : sous-menu caché, affiché uniquement au survol / focus */
        @media (min-width: 1024px) {
            #site-nav-menu.is-mobile-open {
                background-color: transparent;
            }

            #site-nav-menu.is-mobile-open .site-header-wave-multi {
                display: none;
            }

            #site-nav-menu .sub-menu {
                position: absolute;
                top: 100%;
                left: 0;
                z-index: 50;
                min-width: 12.5rem;
                margin-top: 0;
                margin-left: 0;
                padding: 0.65rem 0.9rem;
                border-left: 0;
                border-radius: 1rem;
                background-color: var(--color-orange, #ff8600);
                box-shadow: 0 10px 24px rgba(15, 14, 15, 0.18);
                font-size: 1.05rem;
                opacity: 0;
                visibility: hidden;
                pointer-events: none;
                transform: translateY(6px);
                transition: opacity 180ms ease, transform 180ms ease, visibility 180ms ease;
            }

            #site-nav-menu .menu-item-has-children:hover>.sub-menu,
            #site-nav-menu .menu-item-has-children:focus-within>.sub-menu {
                opacity: 1;
                visibility: visible;
                pointer-events: auto;
                transform: translateY(0);
            }
        }
    </style>

    <!-- Accueil / Hero -->
    <div class="relative">

        <header id="site-header" class="text-beige">
            <!-- Fond + vagues animées du bas (opacité 0 -> 0.92 au scroll ou à l'ouverture du menu) -->
            <div id="site-header-bg" aria-hidden="true">
                <?php get_template_part('templates/vagues-animees'); ?>
            </div>

            <nav class="relative flex w-full items-center justify-between gap-4 px-4 py-3 md:px-8" aria-label="Navigation principale">

                <!-- Logo à gauche -->
                <a href="<?php echo esc_url(home_url('/')); ?>" class="shrink-0 [&_img]:size-12 [&_img]:object-contain">
                    <?php
                    if (has_custom_logo()) {
                        echo wp_get_attachment_image(get_theme_mod('custom_logo'), 'medium', false, ['alt' => get_bloginfo('name')]);
                    } elseif (has_site_icon()) {
                        echo '<img src="' . esc_url(get_site_icon_url(192)) . '" alt="' . esc_attr(get_bloginfo('name')) . '">';
                    }
                    ?>
                </a>

                <!-- Menu principal -->
                <div id="site-nav-menu"
                    class="hidden absolute inset-x-0 top-full w-full px-6 pb-6 pt-2 text-beige lg:static lg:block lg:w-auto lg:bg-transparent lg:p-0">
                    <?php
                    wp_nav_menu(array(
                        'theme_location' => 'main-menu',
                        'container'      => false,
                        'menu_class'     => 'flex flex-col items-start gap-2 lg:flex-row lg:flex-wrap lg:items-center lg:gap-6 xl:gap-10 text-xl lg:text-xl xl:text-2xl font-extrabold [&_a]:block [&_a]:px-2 [&_a]:py-1 [&_a]:transition-[color] [&_a]:duration-300 [&_a]:ease-in-out [&_a:hover]:text-black [&_.current-menu-item>a]:text-purple [&_.current-menu-item>a]:-rotate-6',
                    ));
                    ?>
                    <?php get_template_part('templates/vagues-animees'); ?>
                </div>

                <!-- Recherche + bouton burger à droite -->
                <div class="flex shrink-0 items-center gap-3">
                    <a href="<?php echo esc_url(home_url('/?s=')); ?>"
                        aria-label="Rechercher"
                        class="inline-flex size-10 items-center justify-center text-beige transition-colors duration-300 hover:text-black">
                        <svg class="size-6 md:size-7" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <circle cx="11" cy="11" r="7" />
                            <path d="m20 20-3.5-3.5" />
                        </svg>
                    </a>

                    <button type="button"
                        id="burger-menu-btn"
                        aria-controls="site-nav-menu"
                        aria-expanded="false"
                        aria-label="Ouvrir le menu"
                        class="inline-flex size-10 cursor-pointer items-center justify-center bg-transparent text-beige transition-colors duration-300 hover:text-black lg:hidden">
                        <svg id="burger-icon-open" class="size-7" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" aria-hidden="true">
                            <path d="M4 7h16M4 12h16M4 17h16" />
                        </svg>
                        <svg id="burger-icon-close" class="hidden size-7" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" aria-hidden="true">
                            <path d="M6 6l12 12M18 6 6 18" />
                        </svg>
                    </button>
                </div>

            </nav>
        </header>

        <script>
            document.addEventListener('DOMContentLoaded', () => {
                const header = document.getElementById('site-header');
                const btn = document.getElementById('burger-menu-btn');
                const menu = document.getElementById('site-nav-menu');
                const iconOpen = document.getElementById('burger-icon-open');
                const iconClose = document.getElementById('burger-icon-close');

                if (!header) return;

                const updateScrollState = () => {
                    header.classList.toggle('is-scrolled', window.scrollY > 20);
                };

                updateScrollState();
                window.addEventListener('scroll', updateScrollState, {
                    passive: true
                });

                if (!btn || !menu) return;

                const setOpen = (open) => {
                    menu.classList.toggle('hidden', !open);
                    menu.classList.toggle('is-mobile-open', open);
                    header.classList.toggle('is-menu-open', open);
                    btn.setAttribute('aria-expanded', open ? 'true' : 'false');
                    btn.setAttribute('aria-label', open ? 'Fermer le menu' : 'Ouvrir le menu');
                    iconOpen?.classList.toggle('hidden', open);
                    iconClose?.classList.toggle('hidden', !open);
                };

                btn.addEventListener('click', () => {
                    setOpen(btn.getAttribute('aria-expanded') !== 'true');
                });

                window.addEventListener('resize', () => {
                    if (window.innerWidth >= 1024 && btn.getAttribute('aria-expanded') === 'true') {
                        setOpen(false);
                    }
                });

                document.addEventListener('keydown', (e) => {
                    if (e.key === 'Escape' && btn.getAttribute('aria-expanded') === 'true') {
                        setOpen(false);
                        btn.focus();
                    }
                });
            });
        </script>

        <!-- hero -->
        <section class="relative h-svh overflow-hidden">
            <!-- bg -->
            <img class="absolute inset-0 size-full object-cover" src="<?php echo esc_url(get_template_directory_uri() . '/assets/objets/background.png'); ?>" alt="">
            <?php if (is_front_page()) : ?>
                <!-- titre -->
                <div class="absolute left-1/2 top-[10%] z-10 aspect-[1440/900] w-[min(77vw,130svh)] -translate-x-1/2 lg:scale-115">
                    <img class="size-full" src="<?php echo esc_url(get_template_directory_uri() . '/assets/objets/title.png'); ?>" alt="<?php echo esc_attr(get_bloginfo('name')); ?>">
                </div>

            <?php else : ?>
                <!-- titre -->
                <div class="absolute left-1/2 top-[10%] z-10 aspect-[1440/900] w-[min(77vw,130svh)] -translate-x-1/2 lg:scale-115">
                    <img class="size-full" src="<?php echo esc_url(get_template_directory_uri() . '/assets/objets/title.png'); ?>" alt="<?php echo esc_attr(get_bloginfo('name')); ?>">
                </div>

                <!-- titre des autres pages -->
                <div class="absolute inset-x-0 bottom-[22%] z-10 px-4 md:pl-[20%] md:pr-8">
                    <p class="inter max-w-[min(90vw,48rem)] break-words text-4xl -rotate-3 font-extrabold leading-tight text-violet sm:text-5xl md:text-6xl">
                        <?php
                        if (is_singular()) {
                            echo esc_html(get_the_title());
                        } elseif (is_home()) {
                            echo esc_html(get_the_title(get_option('page_for_posts')));
                        } elseif (is_search()) {
                            echo 'Recherche : ' . esc_html(get_search_query());
                        } elseif (is_404()) {
                            echo 'Page introuvable';
                        } else {
                            echo esc_html(wp_strip_all_tags(get_the_archive_title()));
                        }
                        ?>
                    </p>
                </div>
            <?php endif; ?>
        </section>

        <!-- la boule reste fixe  -->
        <div class="disco-fixed-page">
            <button type="button" class="disco-confettis-trigger disco-fixed cursor-pointer border-0 bg-transparent p-0" aria-label="Faire exploser des confettis depuis la boule disco">
                <img class="disco-swing block w-full" src="<?php echo esc_url(get_template_directory_uri() . '/assets/objets/disco-ball.png'); ?>" alt="">
            </button>
        </div>

        <!--  -->
        <div class="pointer-events-none absolute inset-x-0 -bottom-1 z-20 h-2 bg-yellow" aria-hidden="true"></div>

    </div>