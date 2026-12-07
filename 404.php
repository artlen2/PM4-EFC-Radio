<?php get_header(); ?>

<div class="relative overflow-hidden bg-[radial-gradient(circle_at_center,_#6d28d9_0%,_black_25%)]">


    <svg class="hero-wave relative z-20 -mt-px block h-16 w-full rotate-180 text-[#fdbe00] md:h-24" viewBox="0 0 1440 100"
        preserveAspectRatio="none" aria-hidden="true">
        <path fill="currentColor"
            d="M0 40 Q 60 0 120 40 T 240 40 T 360 40 T 480 40 T 600 40 T 720 40 T 840 40 T 960 40 T 1080 40 T 1200 40 T 1320 40 T 1440 40 V100 H0 Z" />
    </svg>

    <main class="relative px-4 pt-12 pb-20">



        <div class="container relative z-10 mx-auto">
            <article class="relative flex flex-col items-center justify-center gap-4 text-center">
                <img src="<?php echo esc_url(efc_theme_asset('assets/objets/micro.png')); ?>"
                    alt="Micro vintage"
                    class="w-40 h-40 mb-4 rotate-[10deg] absolute top-54 left-[52%] translate-x-10 soutenir-mascotte-saut">
                <h2 class="text-9xl font-bold mb-4 text-yellow-500 donation-float">404</h2>
                <p class="mb-4 text-lg text-white">Désolé... Il n'y a rien ici.</p>
                <a href="<?php echo esc_url(home_url('/')); ?>" class="m-10 bg-violet hover:bg-yellow text-white font-bold p-4 rounded-[30px] btn-press">Revenir à la page d'accueil</a>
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