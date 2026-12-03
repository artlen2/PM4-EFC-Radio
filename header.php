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

        #site-header-bg {
            position: absolute;
            inset: 0;
            z-index: -1;
            background-color: rgba(255, 134, 0, 0.95);
            backdrop-filter: blur(8px);
            -webkit-backdrop-filter: blur(8px);
            box-shadow: 0 4px 20px rgba(15, 14, 15, 0.14);
            opacity: 0;
            pointer-events: none;
            transition: opacity 250ms ease;
        }

        #site-header.is-scrolled #site-header-bg,
        #site-header.is-menu-open #site-header-bg {
            opacity: 1;
        }

        #site-nav-menu.is-mobile-open {
            background-color: rgba(255, 134, 0, 0.95);
            backdrop-filter: blur(8px);
            -webkit-backdrop-filter: blur(8px);
            box-shadow: 0 10px 20px rgba(15, 14, 15, 0.14);
        }

        @media (min-width: 1024px) {
            #site-nav-menu.is-mobile-open {
                background-color: transparent;
                backdrop-filter: none;
                -webkit-backdrop-filter: none;
                box-shadow: none;
            }
        }
    </style>

    <!-- Accueil / Hero -->
    <div class="relative">

        <header id="site-header" class="text-beige">
            <!-- Fond animé d'opacité 0 -> 1 au scroll ou à l'ouverture du menu -->
            <div id="site-header-bg" aria-hidden="true"></div>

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

                <!-- Menu principal (même style sur PC et mobile) -->
                <div id="site-nav-menu"
                    class="hidden absolute inset-x-0 top-full w-full px-6 pb-6 pt-2 text-beige lg:static lg:block lg:w-auto lg:bg-transparent lg:p-0">
                    <?php
                    wp_nav_menu(array(
                        'theme_location' => 'main-menu',
                        'container'      => false,
                        'menu_class'     => 'flex flex-col items-start gap-2 lg:flex-row lg:flex-wrap lg:items-center lg:gap-6 xl:gap-10 text-xl lg:text-xl xl:text-2xl font-extrabold [&_a]:block [&_a]:px-2 [&_a]:py-1 [&_a]:transition-[color] [&_a]:duration-300 [&_a]:ease-in-out [&_a:hover]:text-black [&_.current-menu-item>a]:text-purple [&_.current-menu-item>a]:-rotate-6',
                    ));
                    ?>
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