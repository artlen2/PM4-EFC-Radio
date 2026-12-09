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
            <!-- Fond unique + vagues animées du bas (couvre tout le header, menu mobile et recherche) -->
            <div id="site-header-bg" aria-hidden="true">
                <?php get_template_part('templates/vagues-animees'); ?>
            </div>

            <nav class="relative flex w-full flex-wrap items-center justify-between gap-x-4 px-4 py-2 md:px-8 md:py-2.5 lg:flex-nowrap" aria-label="Navigation principale">

                <!-- Logo à gauche -->
                <a href="<?php echo esc_url(home_url('/')); ?>" class="order-1 shrink-0 [&_img]:size-10 [&_img]:object-contain md:[&_img]:size-15">
                    <?php
                    if (has_custom_logo()) {
                        echo wp_get_attachment_image(get_theme_mod('custom_logo'), 'medium', false, ['alt' => get_bloginfo('name')]);
                    } elseif (has_site_icon()) {
                        echo '<img src="' . esc_url(get_site_icon_url(192)) . '" alt="' . esc_attr(get_bloginfo('name')) . '">';
                    }
                    ?>
                </a>

                <!-- Recherche + bouton burger à droite -->
                <div class="order-2 flex shrink-0 items-center gap-3 lg:order-3">
                    <button type="button"
                        id="header-search-btn"
                        aria-controls="site-search-panel"
                        aria-expanded="false"
                        aria-label="Ouvrir la recherche"
                        class="inline-flex size-10 cursor-pointer items-center justify-center bg-transparent text-beige transition-colors duration-300 hover:text-black">
                        <svg class="size-6 md:size-7" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <circle cx="11" cy="11" r="7" />
                            <path d="m20 20-3.5-3.5" />
                        </svg>
                    </button>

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

                <!-- Menu principal (glisse vers le bas avec les vagues sur mobile) -->
                <div id="site-nav-menu" class="order-3 w-full text-beige lg:order-2 lg:w-auto">
                    <div class="site-nav-inner">
                        <?php
                        wp_nav_menu(array(
                            'theme_location' => 'main-menu',
                            'container'      => false,
                            'menu_class'     => 'flex flex-col items-start gap-2 lg:flex-row lg:flex-wrap lg:items-center lg:gap-6 xl:gap-10 text-xl lg:text-xl xl:text-2xl font-extrabold [&_a]:block [&_a]:px-2 [&_a]:py-1 [&_a]:transition-[color] [&_a]:duration-300 [&_a]:ease-in-out [&_a:hover]:text-black [&_.current-menu-item>a]:text-purple [&_.current-menu-item>a]:-rotate-6',
                        ));
                        ?>
                    </div>
                </div>

            </nav>

            <!-- Barre de recherche dépliante (PC et mobile, en dehors de #site-nav-menu) -->
            <div id="site-search-panel" class="w-full px-4 md:px-8">
                <div class="site-search-inner">
                    <form role="search" method="get" action="<?php echo esc_url(home_url('/')); ?>"
                        class="mx-auto flex w-full max-w-2xl items-center gap-2">
                        <label for="header-search-input" class="sr-only">Rechercher sur le site</label>
                        <div class="flex min-w-0 flex-1 items-center gap-2 rounded-full border-2 border-black bg-white p-1 pl-4 shadow-[0_4px_0_#0f0e0f]">
                            <input id="header-search-input"
                                type="text"
                                name="s"
                                enterkeyhint="search"
                                value="<?php echo esc_attr(get_search_query()); ?>"
                                placeholder="Rechercher sur la radio…"
                                class="min-w-0 flex-1 bg-transparent text-base font-semibold text-black placeholder:text-black/45 focus:outline-none">
                            <button type="submit"
                                class="shrink-0 cursor-pointer rounded-full border-2 border-black bg-yellow px-4 py-1.5 font-title text-xs font-black uppercase text-black transition-colors hover:bg-orange hover:text-white sm:px-5 sm:text-sm">
                                OK
                            </button>
                        </div>
                        <button type="button"
                            id="header-search-close"
                            aria-label="Fermer la recherche"
                            class="inline-flex size-10 shrink-0 cursor-pointer items-center justify-center rounded-full bg-transparent text-beige transition-colors hover:text-black">
                            <svg class="size-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" aria-hidden="true">
                                <path d="M6 6l12 12M18 6 6 18" />
                            </svg>
                        </button>
                    </form>
                </div>
            </div>
        </header>

        <script>
            document.addEventListener('DOMContentLoaded', () => {
                const header = document.getElementById('site-header');
                const btn = document.getElementById('burger-menu-btn');
                const menu = document.getElementById('site-nav-menu');
                const iconOpen = document.getElementById('burger-icon-open');
                const iconClose = document.getElementById('burger-icon-close');

                const searchBtn = document.getElementById('header-search-btn');
                const searchPanel = document.getElementById('site-search-panel');
                const searchInput = document.getElementById('header-search-input');
                const searchClose = document.getElementById('header-search-close');
                const progressInput = document.getElementById('live-player-progress');

                if (progressInput instanceof HTMLInputElement) {
                    const updateProgress = () => {
                        progressInput.style.setProperty('--progress', progressInput.value + '%');
                    };

                    updateProgress();
                    progressInput.addEventListener('input', updateProgress);
                }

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

                const setMenuOpen = (open) => {
                    if (!btn || !menu) return;
                    menu.classList.toggle('is-mobile-open', open);
                    header.classList.toggle('is-menu-open', open);
                    btn.setAttribute('aria-expanded', open ? 'true' : 'false');
                    btn.setAttribute('aria-label', open ? 'Fermer le menu' : 'Ouvrir le menu');
                    iconOpen?.classList.toggle('hidden', open);
                    iconClose?.classList.toggle('hidden', !open);
                };

                const setSearchOpen = (open) => {
                    if (!searchBtn || !searchPanel) return;
                    if (open) setMenuOpen(false);
                    searchPanel.classList.toggle('is-search-open', open);
                    header.classList.toggle('is-search-open', open);
                    searchBtn.setAttribute('aria-expanded', open ? 'true' : 'false');
                    searchBtn.setAttribute('aria-label', open ? 'Fermer la recherche' : 'Ouvrir la recherche');
                    if (open && searchInput) {
                        setTimeout(() => searchInput.focus(), 120);
                    }
                };

                btn?.addEventListener('click', () => {
                    const next = btn.getAttribute('aria-expanded') !== 'true';
                    if (next) setSearchOpen(false);
                    setMenuOpen(next);
                });

                searchBtn?.addEventListener('click', () => {
                    setSearchOpen(searchBtn.getAttribute('aria-expanded') !== 'true');
                });

                searchClose?.addEventListener('click', () => {
                    setSearchOpen(false);
                    searchBtn?.focus();
                });

                document.addEventListener('click', (e) => {
                    if (header.classList.contains('is-search-open') && !header.contains(e.target)) {
                        setSearchOpen(false);
                    }
                });

                window.addEventListener('resize', () => {
                    updateScrollState();
                    if (window.innerWidth >= 1024 && btn?.getAttribute('aria-expanded') === 'true') {
                        setMenuOpen(false);
                    }
                });

                document.addEventListener('keydown', (e) => {
                    if (e.key === 'Escape') {
                        if (header.classList.contains('is-search-open')) {
                            setSearchOpen(false);
                            searchBtn?.focus();
                        } else if (btn?.getAttribute('aria-expanded') === 'true') {
                            setMenuOpen(false);
                            btn.focus();
                        }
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
                            echo 'Recherche';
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


        <!-- img disque -->
        <img src="<?php echo esc_url(get_template_directory_uri() . '/assets/objets/cd.png'); ?>" alt="disque" class="absolute fixed inset-x-0 ml-8 mb-3 bottom-0  z-30  w-30  meteo-sun-spin ">


        <!-- lecteur en direct -->
        <div class="fixed inset-x-0 mb-3 bottom-0 z-50 mx-auto grid w-440 p-4 grid-cols-3 items-center gap-2 rounded-full  border-4 border-b-10 border-black bg-purple hover:scale-105 transition-all duration-300 p-1 md:gap-6 lg:gap-8">

            <div class="flex items-center gap-4 mx-8">

                <!-- img des podacst ici -->
                <img src="<?php echo esc_url(get_template_directory_uri() . '/assets/objets/Ellipse10.png'); ?>" alt="ellipse violette" class="w-10 h-10 md:w-12 md:h-12">

                <p class=" uppercase text-white font-bold ">Podcast #58</p>
                <p class="rounded-full bg-orange p-2 text-white scale-50 uppercase font-bold">⦁ en ondeS</p>
            </div>


            <!-- les btn du player -->
            <div class="absolute flex items-center justify-center gap-1" style="left: 50%; transform: translateX(-50%);">
                <!-- btn before -->
                <button class="place-items-center rounded-full scale-50 hover:scale-55 hover:-rotate-12 transition-all duration-300 cursor-pointer" aria-label="Revenir en arrière">
                    <img src="<?php echo esc_url(get_template_directory_uri() . '/assets/objets/before.png'); ?>" alt="bouton précédent" class="object-contain md:size-12">
                </button>

                <!-- btn player -->
                <button class="place-items-center rounded-full bg-yellow p-2 text-white scale-80 cursor-pointer btn-press hover:bg-violet transition-all duration-300 border-4 border-black" aria-label="Lire le podcast en direct">
                    <img src="<?php echo esc_url(get_template_directory_uri() . '/assets/objets/player.png'); ?>" alt="bouton lecture" class="object-contain scale-50 md:size-12">
                </button>

                <!-- btn next -->
                <button class="place-items-center rounded-full scale-50 hover:scale-55 hover:rotate-12 transition-all duration-300 cursor-pointer" aria-label="Passer au podcast suivant">
                    <img src="<?php echo esc_url(get_template_directory_uri() . '/assets/objets/next.png'); ?>" alt="bouton suivant" class="object-contain md:size-12">
                </button>
            </div>


            <!-- progress bar -->
            <div class="flex min-w-0 items-center gap-2" style="grid-column: 3;">
                <div class="flex min-w-0 flex-1 items-center gap-2">
                    <p class="uppercase text-beige font-bold scale-50">00:00</p>

                    <input id="live-player-progress" type="range" min="0" max="100" value="50" class="live-player-progress min-w-0 w-full cursor-pointer ">

                    <p class="uppercase text-beige font-bold scale-50">03:45</p>


                </div>

                <!-- volume controler -->
                <div class="flex min-w-0 flex-1 items-center gap-2 scale-60">
                    <img src="<?php echo esc_url(get_template_directory_uri() . '/assets/objets/volume.png'); ?>" alt="icone volume" class="object-contain scale-50 md:size-12">
                    <input type="range" min="0" max="100" value="50" class="min-w-0 w-full h-1 bg-beige rounded-lg appearance-none cursor-pointer dark:bg-purple volume-player-progress">
                </div>
            </div>
        </div>