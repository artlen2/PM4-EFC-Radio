<?php

/**
 * Individual news articles - regular WordPress posts.
 */

get_header();

$blog_page_id = (int) get_option('page_for_posts');
$blog_url = $blog_page_id
    ? get_permalink($blog_page_id)
    : home_url('/');
?>

<!-- Wave transition: yellow header -> beige main -->
<svg
    class="hero-wave -mt-px -mb-px block h-16 w-full rotate-180 bg-[#a768f4] text-[#fdbe00] md:h-24"
    viewBox="0 0 1440 100"
    preserveAspectRatio="none"
    aria-hidden="true">
    <path
        fill="currentColor"
        d="M0 40 Q 60 0 120 40 T 240 40 T 360 40 T 480 40 T 600 40 T 720 40 T 840 40 T 960 40 T 1080 40 T 1200 40 T 1320 40 T 1440 40 V100 H0 Z" />
</svg>

<main
    class="news-single relative isolate overflow-x-clip bg-violet py-6 font-sans text-black sm:py-8">
    <div class="news-single__decorations" aria-hidden="true">
        <img src="<?php echo esc_url(get_theme_file_uri('assets/objets/Star2.png')); ?>" alt="" class="news-single__vector news-single__vector--star-one soutenir-attraper pointer-events-auto">
        <img src="<?php echo esc_url(get_theme_file_uri('assets/objets/Ellipse9.png')); ?>" alt="" class="news-single__vector news-single__vector--ellipse-one soutenir-attraper pointer-events-auto">
        <img src="<?php echo esc_url(get_theme_file_uri('assets/objets/Star5.png')); ?>" alt="" class="news-single__vector news-single__vector--star-two soutenir-attraper pointer-events-auto">
        <img src="<?php echo esc_url(get_theme_file_uri('assets/objets/Ellipse10.png')); ?>" alt="" class="news-single__vector news-single__vector--ellipse-two soutenir-attraper pointer-events-auto">
        <img src="<?php echo esc_url(get_theme_file_uri('assets/objets/Star3.png')); ?>" alt="" class="news-single__vector news-single__vector--star-three soutenir-attraper pointer-events-auto">
        <img src="<?php echo esc_url(get_theme_file_uri('assets/objets/Ellipse8.png')); ?>" alt="" class="news-single__vector news-single__vector--ellipse-three soutenir-attraper pointer-events-auto">
        <img src="<?php echo esc_url(get_theme_file_uri('assets/objets/Star.png')); ?>" alt="" class="news-single__vector news-single__vector--star-four soutenir-attraper pointer-events-auto">
        <img src="<?php echo esc_url(get_theme_file_uri('assets/objets/Ellipse9.png')); ?>" alt="" class="news-single__vector news-single__vector--ellipse-four soutenir-attraper pointer-events-auto">
        <img src="<?php echo esc_url(get_theme_file_uri('assets/objets/Star5.png')); ?>" alt="" class="news-single__vector news-single__vector--star-five soutenir-attraper pointer-events-auto">
        <img src="<?php echo esc_url(get_theme_file_uri('assets/objets/Ellipse10.png')); ?>" alt="" class="news-single__vector news-single__vector--ellipse-five soutenir-attraper pointer-events-auto">
        <img src="<?php echo esc_url(get_theme_file_uri('assets/objets/Star2.png')); ?>" alt="" class="news-single__vector news-single__vector--star-six soutenir-attraper pointer-events-auto">
        <img src="<?php echo esc_url(get_theme_file_uri('assets/objets/Ellipse8.png')); ?>" alt="" class="news-single__vector news-single__vector--ellipse-six soutenir-attraper pointer-events-auto">
        <img src="<?php echo esc_url(get_theme_file_uri('assets/objets/Star.png')); ?>" alt="" class="news-single__vector news-single__vector--circle-one soutenir-attraper pointer-events-auto">
        <img src="<?php echo esc_url(get_theme_file_uri('assets/objets/Star3.png')); ?>" alt="" class="news-single__vector news-single__vector--star-seven soutenir-attraper pointer-events-auto">
        <img src="<?php echo esc_url(get_theme_file_uri('assets/objets/Ellipse10.png')); ?>" alt="" class="news-single__vector news-single__vector--ellipse-seven soutenir-attraper pointer-events-auto">
        <img src="<?php echo esc_url(get_theme_file_uri('assets/objets/Star5.png')); ?>" alt="" class="news-single__vector news-single__vector--star-eight soutenir-attraper pointer-events-auto">
        <img src="<?php echo esc_url(get_theme_file_uri('assets/objets/Star.png')); ?>" alt="" class="news-single__vector news-single__vector--circle-two soutenir-attraper pointer-events-auto">
        <img src="<?php echo esc_url(get_theme_file_uri('assets/objets/Ellipse9.png')); ?>" alt="" class="news-single__vector news-single__vector--ellipse-eight soutenir-attraper pointer-events-auto">
    </div>
    <div class="news-single__content-wrap mx-auto max-w-6xl px-4 sm:px-6">

        <!-- Back to the news listing -->
        <nav class="news-return" aria-label="Retour aux actualités">
            <a
                href="<?php echo esc_url($blog_url); ?>"
                class="btn-press news-return__link">
                <span class="news-return__arrow" aria-hidden="true">←</span>
                <span>Toutes les actualités</span>
            </a>
        </nav>

        <?php while (have_posts()) : the_post(); ?>

            <article
                id="post-<?php the_ID(); ?>"
                <?php post_class('news-story'); ?>
                aria-labelledby="news-article-title">
                <?php
                $ticker_text = function_exists('get_field')
                    ? get_field('text_defilant')
                    : '';
                if ((!is_string($ticker_text) || trim($ticker_text) === '') && function_exists('get_field')) {
                    $ticker_text = get_field('news_ticker_text');
                }
                $ticker_text = is_string($ticker_text) && trim($ticker_text) !== ''
                    ? $ticker_text
                    : 'La Matanie en mouvement';
                ?>

                <div class="news-story__intro-scene">
                    <section class="news-story__hero <?php echo has_post_thumbnail() ? 'news-story__hero--image' : ''; ?>">
                    <?php if (has_post_thumbnail()) : ?>
                        <?php
                        the_post_thumbnail('full', [
                            'class'         => 'news-story__hero-image',
                            'loading'       => 'eager',
                            'fetchpriority' => 'high',
                            'sizes'         => '(min-width: 1152px) 1152px, 100vw',
                        ]);
                        ?>
                    <?php endif; ?>

                    <div class="news-story__hero-content">
                        <header class="news-story__header">
                            <div class="news-story__meta">
                                <?php $categories = get_the_category(); ?>

                                <?php if ($categories) : ?>
                                    <ul class="news-story__categories" aria-label="Catégories">
                                        <?php foreach ($categories as $category) : ?>
                                            <li class="news-story__category">
                                                <?php echo esc_html($category->name); ?>
                                            </li>
                                        <?php endforeach; ?>
                                    </ul>
                                <?php endif; ?>

                                <p class="news-story__date">
                                    <time datetime="<?php echo esc_attr(get_the_date('c')); ?>">
                                        <?php echo esc_html(get_the_date('j F Y')); ?>
                                        <span aria-hidden="true"> · </span>
                                        <?php echo esc_html(get_the_time('H \h i')); ?>
                                    </time>
                                </p>
                            </div>

                            <h1 id="news-article-title" class="news-story__headline">
                                <?php the_title(); ?>
                            </h1>

                            <?php if (has_excerpt()) : ?>
                                <p class="news-story__intro">
                                    <?php echo esc_html(wp_strip_all_tags(get_the_excerpt())); ?>
                                </p>
                            <?php endif; ?>
                        </header>
                    </div>
                    </section>

                    <?php if (has_post_thumbnail() && get_the_post_thumbnail_caption()) : ?>
                        <p class="news-story__caption">
                            <?php echo wp_kses_post(get_the_post_thumbnail_caption()); ?>
                        </p>
                    <?php endif; ?>

                    <div class="news-story__ticker" aria-hidden="true">
                        <div class="news-story__ticker-track">
                            <span><?php echo esc_html($ticker_text); ?> <b>•</b> Actualités locales <b>•</b> Culture et communauté <b>•</b></span>
                            <span><?php echo esc_html($ticker_text); ?> <b>•</b> Actualités locales <b>•</b> Culture et communauté <b>•</b></span>
                        </div>
                    </div>
                </div>

                <!-- Full article -->
                <div class="news-story__body">
                    <div class="news-story__tools">
                        <button
                            type="button"
                            class="news-story__contrast-toggle"
                            data-news-contrast-toggle
                            aria-pressed="false">
                            Mode sombre
                        </button>
                    </div>
                    <p class="news-story__eyebrow">À lire dans la Matanie</p>
                    <div class="news-single__content">
                        <?php the_content(); ?>

                        <?php
                        wp_link_pages([
                            'before' => '<nav class="news-single__pages" aria-label="Pages de l’article"><span>Pages :</span>',
                            'after'  => '</nav>',
                        ]);
                        ?>
                    </div>
                </div>

            </article>

            <!-- Previous / next article -->
            <?php
            $older_post = get_previous_post();
            $newer_post = get_next_post();
            ?>

            <?php if ($older_post || $newer_post) : ?>
                <nav
                    class="mt-12 grid gap-6 sm:grid-cols-2"
                    aria-label="Autres actualités">

                    <div>
                        <?php if ($older_post) : ?>
                            <a
                                href="<?php echo esc_url(get_permalink($older_post)); ?>"
                                class="news-nav-card news-nav-card--previous btn-press group flex h-full flex-col justify-between rounded-2xl p-6 no-underline focus-visible:outline-2 focus-visible:outline-offset-4">
                                <span class="news-nav-card__direction inline-flex items-center gap-2 text-xs font-extrabold uppercase tracking-wider">
                                    <span aria-hidden="true" class="news-nav-card__arrow transition-transform group-hover:-translate-x-1">&larr;</span>
                                    Article précédent
                                </span>
                                <span class="news-nav-card__title mt-5 block text-lg font-black leading-snug sm:text-xl">
                                    <?php echo esc_html(get_the_title($older_post)); ?>
                                </span>
                                <span class="news-nav-card__hint mt-4 text-xs font-bold uppercase tracking-wider">Lire l’article</span>
                            </a>
                        <?php endif; ?>
                    </div>

                    <div>
                        <?php if ($newer_post) : ?>
                            <a
                                href="<?php echo esc_url(get_permalink($newer_post)); ?>"
                                class="news-nav-card news-nav-card--next btn-press group flex h-full flex-col justify-between rounded-2xl p-6 no-underline focus-visible:outline-2 focus-visible:outline-offset-4">
                                <span class="news-nav-card__direction inline-flex items-center justify-end gap-2 text-xs font-extrabold uppercase tracking-wider">
                                    Article suivant
                                    <span aria-hidden="true" class="news-nav-card__arrow transition-transform group-hover:translate-x-1">→</span>
                                </span>
                                <span class="news-nav-card__title mt-5 block text-lg font-black leading-snug sm:text-xl">
                                    <?php echo esc_html(get_the_title($newer_post)); ?>
                                </span>
                                <span class="news-nav-card__hint mt-4 text-xs font-bold uppercase tracking-wider">Lire l’article</span>
                            </a>
                        <?php endif; ?>
                    </div>

                </nav>
            <?php endif; ?>

        <?php endwhile; ?>

    </div>
</main>

<!-- Wave transition: beige main -> footer -->
<svg
    class="hero-wave -mt-px -mb-px block h-16 w-full rotate-180 text-violet md:h-24"
    viewBox="0 0 1440 100"
    preserveAspectRatio="none"
    aria-hidden="true">
    <path
        fill="currentColor"
        d="M0 40 Q 60 0 120 40 T 240 40 T 360 40 T 480 40 T 600 40 T 720 40 T 840 40 T 960 40 T 1080 40 T 1200 40 T 1320 40 T 1440 40 V100 H0 Z" />
</svg>


<?php get_footer(); ?>