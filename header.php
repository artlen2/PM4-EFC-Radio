<!DOCTYPE html>
<html <?php language_attributes(); ?>>

<head>
    <meta charset="<?php bloginfo('charset'); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <?php wp_head(); ?>
</head>

<body <?php body_class(); ?>>
    <?php wp_body_open(); ?>

    <!-- Accueil / Hero -->
    <div class="relative">

        <header id="site-header" class="text-beige">
            <!-- Fond + vagues animées du bas (opacité 0 -> visible au scroll ou menu ouvert) -->
            <div id="site-header-bg" aria-hidden="true">
                <?php get_template_part('templates/vagues-animees'); ?>
            </div>

            <nav class="relative flex w-full items-center justify-between gap-4 px-4 py-2 md:px-8 md:py-2.5" aria-label="Navigation principale">

                <!-- Logo à gauche -->
                <a href="<?php echo esc_url(home_url('/')); ?>" class="shrink-0 [&_img]:size-10 [&_img]:object-contain md:[&_img]:size-11">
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

                const isAdminBar = document.body.classList.contains('admin-bar');

                const updateScrollState = () => {
                    header.classList.toggle('is-scrolled', window.scrollY > 20);
                    if (isAdminBar && window.innerWidth <= 600) {
                        header.style.top = Math.max(0, 46 - window.scrollY) + 'px';
                    } else {
                        header.style.top = '';
                    }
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
                    updateScrollState();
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
        <section class="relative overflow-hidden pt-16 <?php echo is_front_page() ? 'pb-8' : 'pb-12'; ?> md:h-svh md:p-0">
            <!-- bg -->
            <img class="absolute inset-0 size-full object-cover" src="<?php echo esc_url(get_template_directory_uri() . '/assets/objets/background.png'); ?>" alt="">

            <!-- Titre mobile -->
            <div class="relative z-10 mx-auto w-[88vw] max-w-[420px] md:hidden">
                <img class="block h-auto w-full" src="<?php echo esc_url(get_template_directory_uri() . '/assets/objets/title-mobile.png'); ?>" alt="<?php echo esc_attr(get_bloginfo('name')); ?>">
            </div>

            <!-- Titre desktop (inchangé) -->
            <div class="hidden md:block md:absolute md:left-1/2 md:top-[10%] md:z-10 md:aspect-[1440/900] md:w-[min(77vw,130svh)] md:-translate-x-1/2 lg:scale-115">
                <img class="size-full" src="<?php echo esc_url(get_template_directory_uri() . '/assets/objets/title.png'); ?>" alt="<?php echo esc_attr(get_bloginfo('name')); ?>">
            </div>

            <?php if (!is_front_page()) : ?>
                <!-- Titre des autres pages -->
                <div class="relative z-10 mt-2 px-6 md:absolute md:inset-x-0 md:bottom-[22%] md:mt-0 md:pl-[20%] md:pr-8">
                    <p class="inter max-w-[min(90vw,48rem)] break-words text-3xl -rotate-3 font-extrabold leading-tight text-violet sm:text-4xl md:text-6xl">
                        <?php
                        if (is_singular('post')) {
                            echo esc_html(wp_trim_words(get_the_title(), 5, '…'));
                        } elseif (is_singular()) {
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

        <!-- la boule reste fixe -->
        <div class="disco-fixed-page">
            <button type="button" class="disco-confettis-trigger disco-fixed cursor-pointer border-0 bg-transparent p-0" aria-label="Faire exploser des confettis depuis la boule disco">
                <img class="disco-swing block w-full" src="<?php echo esc_url(get_template_directory_uri() . '/assets/objets/disco-ball.png'); ?>" alt="">
            </button>
        </div>

        <!--  -->
        <div class="pointer-events-none absolute inset-x-0 -bottom-1 z-20 h-2 bg-yellow" aria-hidden="true"></div>

    </div>