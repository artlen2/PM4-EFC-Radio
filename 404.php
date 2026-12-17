<?php get_header(); ?>

<div class="relative isolate overflow-hidden bg-black text-white">

    <!-- Fond texture + halos violets/oranges plus larges -->
    <div class="pointer-events-none absolute inset-0 z-0 [mask-image:linear-gradient(to_bottom,black_65%,transparent_100%)]" aria-hidden="true">
        <img src="<?php echo esc_url(efc_theme_asset('assets/objets/vecteur.png')); ?>" alt=""
            class="size-full object-cover opacity-5">
        <div class="absolute inset-0 bg-[radial-gradient(ellipse_65%_55%_at_50%_45%,rgba(167,104,244,0.38)_0%,rgba(84,13,110,0.32)_45%,transparent_80%)]"></div>
        <div class="absolute -left-24 top-1/4 size-96 rounded-full bg-orange/20 blur-3xl"></div>
        <div class="absolute -right-24 bottom-1/4 size-96 rounded-full bg-violet/25 blur-3xl"></div>
    </div>

    <!-- Éléments décoratifs flottants dans les marges sur tablette/PC -->
    <div class="pointer-events-none absolute inset-0 z-10 hidden md:block" aria-hidden="true">
        <img src="<?php echo esc_url(efc_theme_asset('assets/objets/Star2.png')); ?>" alt=""
            class="soutenir-attraper donation-float pointer-events-auto absolute left-[6%] top-[18%] w-20 lg:w-28">
        <img src="<?php echo esc_url(efc_theme_asset('assets/objets/Ellipse9.png')); ?>" alt=""
            class="soutenir-attraper donation-float donation-float-delayed pointer-events-auto absolute right-[8%] top-[20%] w-28 lg:w-40">
        <img src="<?php echo esc_url(efc_theme_asset('assets/objets/Star5.png')); ?>" alt=""
            class="soutenir-attraper donation-float pointer-events-auto absolute right-[10%] bottom-[16%] w-24 lg:w-32">
        <img src="<?php echo esc_url(efc_theme_asset('assets/objets/Star3.png')); ?>" alt=""
            class="soutenir-attraper donation-float donation-float-delayed pointer-events-auto absolute left-[8%] bottom-[16%] w-20 lg:w-28">
    </div>

    <svg class="hero-wave relative z-20 -mt-px block h-16 w-full rotate-180 text-[#fdbe00] md:h-24" viewBox="0 0 1440 100"
        preserveAspectRatio="none" aria-hidden="true">
        <path fill="currentColor"
            d="M0 40 Q 60 0 120 40 T 240 40 T 360 40 T 480 40 T 600 40 T 720 40 T 840 40 T 960 40 T 1080 40 T 1200 40 T 1320 40 T 1440 40 V100 H0 Z" />
    </svg>

    <main class="relative z-10 px-4 py-12 sm:px-6 md:py-20">
        <div class="container mx-auto max-w-5xl">
            <article class="flex flex-col items-center gap-6 text-center sm:gap-8">

                <div class="relative flex flex-wrap items-center justify-center gap-4 sm:gap-8">
                    <img src="<?php echo esc_url(efc_theme_asset('assets/objets/Personnage2.png')); ?>"
                        alt="" aria-hidden="true"
                        class="donation-float hidden w-28 sm:block md:w-36">

                    <div class="relative inline-block">
                        <h1 class="font-title text-[5.5rem] font-black leading-none tracking-tight text-yellow drop-shadow-[0_8px_0_#540d6e] sm:text-[9.5rem] md:text-[12rem]">
                            404
                        </h1>
                    </div>

                    <img src="<?php echo esc_url(efc_theme_asset('assets/objets/micro.png')); ?>"
                        alt="Micro vintage"
                        class="donation-float donation-float-delayed w-20 rotate-12 sm:w-28 md:w-32">
                </div>

                <div class="flex flex-col items-center justify-center text-center">
                    <h2 class="font-title text-3xl font-black uppercase leading-tight text-white sm:text-5xl">
                        Oups… mauvaise fréquence!
                    </h2>

                    <p class="mt-4 max-w-xl text-base leading-relaxed text-beige/90 sm:text-xl">
                        Désolé, cette page est introuvable ou la bobine s’est emmêlée.
                    </p>
                </div>

                <!-- Bouton d'action -->
                <div class="mt-2 flex flex-wrap items-center justify-center gap-4">
                    <a href="<?php echo esc_url(home_url('/')); ?>"
                        class="inline-flex items-center justify-center rounded-full border-2 border-purple bg-yellow px-7 py-3.5 font-title text-base font-black text-black no-underline shadow-[0_6px_0_#540d6e] transition-[transform,box-shadow,background-color,color] duration-150 hover:translate-y-1.5 hover:bg-orange hover:text-white hover:shadow-none">
                        ← Revenir à l’accueil
                    </a>
                </div>

            </article>
        </div>
    </main>

</div>

<svg class="hero-wave -mt-px -mb-px block h-12 w-full rotate-180 text-black md:h-16" viewBox="0 20 1440 80"
    preserveAspectRatio="none" aria-hidden="true">
    <path fill="currentColor"
        d="M0 40 Q 60 0 120 40 T 240 40 T 360 40 T 480 40 T 600 40 T 720 40 T 840 40 T 960 40 T 1080 40 T 1200 40 T 1320 40 T 1440 40 V100 H0 Z" />
</svg>

<?php get_footer(); ?>