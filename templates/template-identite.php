<?php
/* Template Name: Identité Visuelle */


get_header(); ?>

<svg class="hero-wave -mt-px -mb-px block h-16 w-full rotate-180 text-[#fdbe00] z-20 md:h-24 bg-orange" viewBox="0 0 1440 100"
    preserveAspectRatio="none" aria-hidden="true">
    <path fill="currentColor"
        d="M0 40 Q 60 0 120 40 T 240 40 T 360 40 T 480 40 T 600 40 T 720 40 T 840 40 T 960 40 T 1080 40 T 1200 40 T 1320 40 T 1440 40 V100 H0 Z" />
</svg>

<main class=" w-full overflow-hidden ">
    <?php

    // url du fichier
    function identite_visuelle_url($champ)
    {
        if (is_array($champ)) {
            return $champ['url'] ?? '';
        }
        if (is_numeric($champ)) {
            return wp_get_attachment_url($champ);
        }
        return $champ ?: '';
    }

    while (have_posts()) : the_post();




        
    ?>

    <h2>Identité Visuelle</h2>




        


</main>

<svg class="hero-wave -mt-px -mb-px block h-12 w-full rotate-180 text-beige md:h-16" viewBox="0 20 1440 80"
    preserveAspectRatio="none" aria-hidden="true">
    <path fill="currentColor"
        d="M0 40 Q 60 0 120 40 T 240 40 T 360 40 T 480 40 T 600 40 T 720 40 T 840 40 T 960 40 T 1080 40 T 1200 40 T 1320 40 T 1440 40 V100 H0 Z" />
</svg>

<?php get_footer();?>