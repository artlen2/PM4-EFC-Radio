<?php

require_once "includes/post-types.php";
require_once "includes/meteo.php";
require_once "includes/programme.php";
require_once "includes/helpers.php";

if (function_exists('acf_add_local_field_group')) {
    acf_add_local_field_group([
        'key' => 'group_news_single_ticker',
        'title' => 'Actualité — bandeau défilant',
        'fields' => [[
            'key' => 'field_text_defilant',
            'label' => 'Texte du bandeau',
            'name' => 'text_defilant',
            'type' => 'text',
            'default_value' => 'La Matanie en mouvement',
            'instructions' => 'Texte affiché dans le bandeau défilant de cette actualité.',
        ]],
        'location' => [[[
            'param' => 'post_type',
            'operator' => '==',
            'value' => 'post',
        ]]],
        'position' => 'normal',
        'style' => 'seamless',
    ]);

    $project_copy_fields = [
        'programme_project_heading' => ['Titre de la section', 'T’as un projet ?'],
        'programme_project_description' => ['Texte de présentation', 'Une idée d’émission, une chronique, un événement à faire connaître ou l’envie de devenir bénévole ? La radio, c’est aussi la tienne. Remplis le formulaire et notre équipe te recontactera pour en jaser.', 'textarea'],
        'programme_project_form_heading' => ['Titre du formulaire', 'Dépose ton projet'],
        'programme_project_name_label' => ['Libellé du nom', 'Nom'],
        'programme_project_title_label' => ['Libellé du titre du projet', 'Titre du projet'],
        'programme_project_message_label' => ['Libellé de la description', 'Description'],
        'programme_project_email_label' => ['Libellé du courriel', 'Courriel'],
        'programme_project_phone_label' => ['Libellé du téléphone', 'Téléphone (facultatif)'],
        'programme_project_submit_label' => ['Libellé du bouton', 'Envoyer'],
        'programme_project_success_message' => ['Confirmation après envoi', 'Merci ! Ton projet a bien été envoyé.'],
        'programme_project_error_message' => ['Erreur d’envoi', 'L’envoi a échoué. Réessaie plus tard.'],
        'programme_project_invalid_message' => ['Erreur de validation', 'Vérifie les champs du formulaire et réessaie.'],
        'programme_project_security_message' => ['Message de sécurité', 'Le formulaire a expiré. Recharge la page et réessaie.'],
    ];
    $project_fields = [];
    foreach ($project_copy_fields as $name => $copy) {
        $project_fields[] = [
            'key' => 'field_' . $name,
            'label' => $copy[0],
            'name' => $name,
            'type' => $copy[2] ?? 'text',
            'default_value' => $copy[1],
        ];
    }

    acf_add_local_field_group([
        'key' => 'group_programmation_project_section',
        'title' => 'Programmation — dépôt de projet',
        'fields' => $project_fields,
        'location' => [[[
            'param' => 'page_template',
            'operator' => '==',
            'value' => 'templates/template-programmation.php',
        ]]],
        'position' => 'normal',
        'style' => 'seamless',
    ]);

    acf_add_local_field_group([
        'key' => 'group_vitrine_newsletter',
        'title' => 'Vitrine — infolettre',
        'fields' => [
            [
                'key' => 'field_vitrine_newsletter_title',
                'label' => 'Titre de l’infolettre',
                'name' => 'vitrine_newsletter_title',
                'type' => 'text',
                'default_value' => 'Les nouvelles qui font vibrer la région',
            ],
            [
                'key' => 'field_vitrine_newsletter_description',
                'label' => 'Texte de l’infolettre',
                'name' => 'vitrine_newsletter_description',
                'type' => 'textarea',
                'rows' => 3,
                'default_value' => 'Recevez les nouvelles de la communauté, les rendez-vous à venir et les histoires de chez nous.',
            ],
        ],
        'location' => [[[
            'param' => 'post_type',
            'operator' => '==',
            'value' => 'vitrine',
        ]]],
        'position' => 'normal',
        'style' => 'seamless',
    ]);
}

// fonction pour le plugin mailpoet(en gros ca permet davoir une vrai infolettre mis faut configurer le plugin)
add_action('admin_init', static function () {
    register_setting('general', 'efc_mailpoet_form_id', [
        'type'              => 'integer',
        'sanitize_callback' => 'absint',
        'default'           => 0,
    ]);

    add_settings_field(
        'efc_mailpoet_form_id',
        'Formulaire MailPoet',
        static function () {
            printf(
                '<input name="efc_mailpoet_form_id" id="efc_mailpoet_form_id" type="number" min="0" step="1" value="%s" class="small-text">',
                esc_attr((string) get_option('efc_mailpoet_form_id', 0))
            );
            echo '<p class="description">ID du formulaire MailPoet à afficher dans la section infolettre des fiches vitrine.</p>';
        },
        'general'
    );
});

function efc_enqueue_scripts()
{
    wp_enqueue_style("main", get_stylesheet_uri(), [], filemtime(get_stylesheet_directory() . "/style.css"));

    if (is_front_page()) {
        $meteo_mascot_script = get_template_directory() . '/assets/scripts/mascotte-meteo.js';
        wp_enqueue_script(
            'efc-meteo-mascot',
            get_template_directory_uri() . '/assets/scripts/mascotte-meteo.js',
            [],
            filemtime($meteo_mascot_script),
            true
        );

        $carousel_accueil_script = get_template_directory() . '/assets/scripts/carousel-accueil.js';
        wp_enqueue_script(
            'efc-carousel-accueil',
            get_template_directory_uri() . '/assets/scripts/carousel-accueil.js',
            [],
            filemtime($carousel_accueil_script),
            true
        );
    }

    if (is_page_template('templates/template-about.php')) {
        $about_title_animation_script = get_template_directory() . '/assets/scripts/carousel-accueil.js';
        wp_enqueue_script(
            'efc-about-title-animation',
            get_template_directory_uri() . '/assets/scripts/carousel-accueil.js',
            [],
            filemtime($about_title_animation_script),
            true
        );

        $about_mascot_script = get_template_directory() . '/assets/scripts/mascotte-meteo.js';
        wp_enqueue_script(
            'efc-about-mascot',
            get_template_directory_uri() . '/assets/scripts/mascotte-meteo.js',
            [],
            filemtime($about_mascot_script),
            true
        );

        $about_carousel_script = get_template_directory() . '/assets/scripts/carousel-equipe.js';
        wp_enqueue_script(
            'efc-about-carousel',
            get_template_directory_uri() . '/assets/scripts/carousel-equipe.js',
            [],
            filemtime($about_carousel_script),
            true
        );
    }

    if (is_page_template('templates/template-identite.php')) {
        $identite_title_animation_script = get_template_directory() . '/assets/scripts/carousel-accueil.js';
        wp_enqueue_script(
            'efc-identite-title-animation',
            get_template_directory_uri() . '/assets/scripts/carousel-accueil.js',
            [],
            filemtime($identite_title_animation_script),
            true
        );

        $identite_script = get_template_directory() . '/assets/scripts/page-identite.js';
        wp_enqueue_script(
            'efc-identite',
            get_template_directory_uri() . '/assets/scripts/page-identite.js',
            [],
            filemtime($identite_script),
            true
        );
    }



    if (is_page_template('templates/template-annonceurs.php')) {
        $annonceurs_title_animation_script = get_template_directory() . '/assets/scripts/carousel-accueil.js';
        wp_enqueue_script(
            'efc-annonceurs-title-animation',
            get_template_directory_uri() . '/assets/scripts/carousel-accueil.js',
            [],
            filemtime($annonceurs_title_animation_script),
            true
        );
    }

    if (is_singular('post')) {
        $news_dark_mode_script = get_template_directory() . '/assets/scripts/mode-sombre.js';
        wp_enqueue_script(
            'efc-news-dark-mode',
            get_template_directory_uri() . '/assets/scripts/mode-sombre.js',
            [],
            filemtime($news_dark_mode_script),
            true
        );

        $soutenir_mascotte_script = get_template_directory() . '/assets/scripts/soutenir-mascotte.js';
        wp_enqueue_script(
            'efc-soutenir-mascotte',
            get_template_directory_uri() . '/assets/scripts/soutenir-mascotte.js',
            [],
            filemtime($soutenir_mascotte_script),
            true
        );
    }

    if (is_singular('vitrine')) {
        $vitrine_vectors_script = get_template_directory() . '/assets/scripts/soutenir-mascotte.js';
        wp_enqueue_script(
            'efc-vitrine-vectors',
            get_template_directory_uri() . '/assets/scripts/soutenir-mascotte.js',
            [],
            filemtime($vitrine_vectors_script),
            true
        );
    }

    if (is_front_page() || is_home() || is_singular('vitrine') || is_page_template('templates/template-about.php') || is_page_template('templates/template-identite.php') || is_page_template('templates/template-annonceurs.php') || is_page_template('templates/template-programmation.php') || is_page_template('templates/template-soutenir.php') || is_page_template('templates/template-concours.php') || is_page('programmation') || is_page('soutenir') || is_singular('programme')) {
        $scroll_reveal_script = get_template_directory() . '/assets/scripts/scroll.js';
        wp_enqueue_script(
            'efc-scroll',
            get_template_directory_uri() . '/assets/scripts/scroll.js',
            [],
            filemtime($scroll_reveal_script),
            true
        );
    }

    // charge les animations de la page communauté

    if (is_page_template('templates/template-concours.php')) {
        $communaute_title_animation_script = get_template_directory() . '/assets/scripts/carousel-accueil.js';
        wp_enqueue_script(
            'efc-communaute-title-animation',
            get_template_directory_uri() . '/assets/scripts/carousel-accueil.js',
            [],
            filemtime($communaute_title_animation_script),
            true
        );

        $communaute_mascot_script = get_template_directory() . '/assets/scripts/mascotte-meteo.js';
        wp_enqueue_script(
            'efc-communaute-mascot',
            get_template_directory_uri() . '/assets/scripts/mascotte-meteo.js',
            [],
            filemtime($communaute_mascot_script),
            true
        );
    }

    $disco_confettis_script = get_template_directory() . '/assets/scripts/disco-confettis.js';
    wp_enqueue_script(
        'efc-disco-confettis',
        get_template_directory_uri() . '/assets/scripts/disco-confettis.js',
        [],
        filemtime($disco_confettis_script),
        true
    );

    // lecteur radio
    $lecteur_script = get_template_directory() . '/assets/scripts/lecteur-radio.js';
    wp_enqueue_script(
        'efc-lecteur-radio',
        get_template_directory_uri() . '/assets/scripts/lecteur-radio.js',
        [],
        filemtime($lecteur_script),
        true
    );
    wp_localize_script('efc-lecteur-radio', 'efcLecteur', [
        'flux'        => get_theme_mod('efc_lecteur_flux') ?: EFC_FLUX_DEFAUT,
        // passe par notre route rest sinon cors bloque
        'meta'        => efc_lecteur_meta_url() ? rest_url('efc/v1/en-ondes') : '',
        'photoDefaut' => get_template_directory_uri() . '/assets/objets/kim_et_madame2.webp',
    ]);



    // filtre pour la page programmation
    if (is_page_template('templates/template-programmation.php') || is_page('programmation')) {
        $programme_filter_script = get_template_directory() . '/assets/scripts/programme-filtre.js';
        wp_enqueue_script(
            'efc-programme-filter',
            get_template_directory_uri() . '/assets/scripts/programme-filtre.js',
            [],
            filemtime($programme_filter_script),
            true
        );
    }

    if (is_singular('programme') || is_page_template('templates/template-programmation.php') || is_page('programmation')) {
        $programme_title_spotlight_script = get_template_directory() . '/assets/scripts/programme-title-spotlight.js';
        wp_enqueue_script(
            'efc-programme-title-spotlight',
            get_template_directory_uri() . '/assets/scripts/programme-title-spotlight.js',
            [],
            filemtime($programme_title_spotlight_script),
            true
        );

        $programme_interactions_script = get_template_directory() . '/assets/scripts/programme-personnage.js';
        wp_enqueue_script(
            'efc-programme-personnage',
            get_template_directory_uri() . '/assets/scripts/programme-personnage.js',
            [],
            filemtime($programme_interactions_script),
            true
        );
    }

    if (is_home()) {
        $news_title_spotlight_script = get_template_directory() . '/assets/scripts/programme-title-spotlight.js';
        wp_enqueue_script(
            'efc-news-title-spotlight',
            get_template_directory_uri() . '/assets/scripts/programme-title-spotlight.js',
            [],
            filemtime($news_title_spotlight_script),
            true
        );
    }

    if (
        is_page('soutenir') ||
        is_front_page() ||
        is_page_template('templates/template-soutenir.php') ||
        is_page_template('templates/template-programmation.php') ||
        is_page_template('templates/template-about.php') ||
        is_page_template('templates/template-concours.php') ||
        is_page('programmation')
    ) {
        $soutenir_mascotte_script = get_template_directory() . '/assets/scripts/soutenir-mascotte.js';
        wp_enqueue_script(
            'efc-soutenir-mascotte',
            get_template_directory_uri() . '/assets/scripts/soutenir-mascotte.js',
            [],
            filemtime($soutenir_mascotte_script),
            true
        );
    }

    // Vue.js 
    if (is_page_template("templates/template-evenements-vue.php")) {
        wp_enqueue_script("vue-lib", "https://unpkg.com/vue@3/dist/vue.global.js");
        wp_enqueue_script("vue-main", get_template_directory_uri() . "/assets/scripts/main-vue.js", ["vue-lib"]);
        wp_localize_script("vue-main", "wpData", [
            "restUrl" => get_rest_url()
        ]);
    }
}
add_action("wp_enqueue_scripts", "efc_enqueue_scripts");

// lecteur radio : flux par defaut (boxradio sur azuracast)
define('EFC_FLUX_DEFAUT', 'https://a1.asurahosting.com/listen/boxradio.nl/radio.mp3');
define('EFC_META_DEFAUT', 'https://a1.asurahosting.com/api/nowplaying/boxradio.nl');

function efc_lecteur_meta_url()
{
    return get_theme_mod('efc_lecteur_meta') ?: EFC_META_DEFAUT;
}

// route rest pour les infos de la chanson (cache 10s)
// doc : https://developer.wordpress.org/rest-api/extending-the-rest-api/adding-custom-endpoints/
add_action('rest_api_init', function () {
    register_rest_route('efc/v1', '/en-ondes', [
        'methods'             => 'GET',
        'permission_callback' => '__return_true',
        'callback'            => function () {
            $data = get_transient('efc_en_ondes');
            if ($data === false) {
                $rep = wp_remote_get(efc_lecteur_meta_url(), ['timeout' => 5]);
                if (is_wp_error($rep) || wp_remote_retrieve_response_code($rep) !== 200) {
                    return new WP_Error('efc_meta', 'Métadonnées indisponibles', ['status' => 502]);
                }
                $data = json_decode(wp_remote_retrieve_body($rep), true);
                set_transient('efc_en_ondes', $data, 10);
            }
            return rest_ensure_response($data);
        },
    ]);
});

// lecteur radio : Apparence > Personnaliser
function efc_lecteur_customizer($wp_customize)
{
    $wp_customize->add_section('efc_lecteur', [
        'title'    => 'Lecteur radio',
        'priority' => 30,
    ]);

    $wp_customize->add_setting('efc_lecteur_flux', ['default' => EFC_FLUX_DEFAUT, 'sanitize_callback' => 'esc_url_raw']);
    $wp_customize->add_control('efc_lecteur_flux', [
        'label'       => 'URL du flux audio',
        'description' => 'Ex. : https://serveur.exemple/radio.mp3 (en https)',
        'section'     => 'efc_lecteur',
        'type'        => 'url',
    ]);

    $wp_customize->add_setting('efc_lecteur_meta', ['default' => EFC_META_DEFAUT, 'sanitize_callback' => 'esc_url_raw']);
    $wp_customize->add_control('efc_lecteur_meta', [
        'label'       => 'URL des métadonnées (titre / artiste / pochette)',
        'description' => 'AzuraCast : /api/nowplaying/station — Icecast : /status-json.xsl — Radio Paradise : /api/now_playing?chan=0',
        'section'     => 'efc_lecteur',
        'type'        => 'url',
    ]);
}
add_action('customize_register', 'efc_lecteur_customizer');

// actualites : pagination + filtres
add_action('pre_get_posts', function ($query) {
    if (
        is_admin() ||
        !$query->is_main_query() ||
        !$query->is_home()
    ) {
        return;
    }

    $query->set('posts_per_page', 4);
    $query->set('orderby', 'date');
    $query->set('order', 'DESC');

    $allowed_categories = [
        'communaute',
        'culturel',
        'politique',
        'sport',
    ];

    $category = (
        isset($_GET['categorie']) &&
        is_string($_GET['categorie'])
    )
        ? sanitize_key(wp_unslash($_GET['categorie']))
        : '';

    if (in_array($category, $allowed_categories, true)) {
        $query->set('category_name', $category);
    }
});

// Fromulaire benevolat
function efc_handle_benevolat_submit()
{
    $redirect_base = !empty($_POST['redirect_to'])
        ? esc_url_raw(wp_unslash($_POST['redirect_to']))
        : home_url('/');

    if (
        !isset($_POST['efc_benevolat_nonce']) ||
        !wp_verify_nonce(sanitize_text_field(wp_unslash($_POST['efc_benevolat_nonce'])), 'efc_benevolat_action') ||
        !empty($_POST['site_web'])
    ) {
        wp_safe_redirect(add_query_arg('benevolat', 'erreur', $redirect_base) . '#benevolat');
        exit;
    }

    $nom      = sanitize_text_field(wp_unslash($_POST['nom'] ?? ''));
    $courriel = sanitize_email(wp_unslash($_POST['courriel'] ?? ''));
    $tel      = sanitize_text_field(wp_unslash($_POST['telephone'] ?? ''));
    $interet  = sanitize_text_field(wp_unslash($_POST['interet'] ?? ''));
    $message  = sanitize_textarea_field(wp_unslash($_POST['message'] ?? ''));

    if (!$nom || !is_email($courriel) || !$message) {
        wp_safe_redirect(add_query_arg('benevolat', 'erreur', $redirect_base) . '#benevolat');
        exit;
    }

    $to      = get_option('admin_email');
    $subject = 'Nouvelle candidature bénévole — ' . $nom;
    $body    = "Nom : {$nom}\nCourriel : {$courriel}\nTéléphone : {$tel}\nIntérêt : {$interet}\n\nMessage :\n{$message}";
    $headers = ['Reply-To: ' . $nom . ' <' . $courriel . '>'];

    $sent   = wp_mail($to, $subject, $body, $headers);
    $status = $sent ? 'succes' : 'erreur';

    wp_safe_redirect(add_query_arg('benevolat', $status, $redirect_base) . '#benevolat');
    exit;
}
add_action('admin_post_nopriv_efc_benevolat_submit', 'efc_handle_benevolat_submit');
add_action('admin_post_efc_benevolat_submit', 'efc_handle_benevolat_submit');

// formulaire pour déposer son projet

function efc_redirect_project_submission($status)
{
    $redirect_url = wp_get_referer() ?: home_url('/');
    wp_safe_redirect(add_query_arg('projet', $status, $redirect_url) . '#depot-projet');
    exit;
}

function efc_handle_project_submission()
{
    $nonce = isset($_POST['efc_project_nonce']) ? sanitize_text_field(wp_unslash($_POST['efc_project_nonce'])) : '';
    if (!$nonce || !wp_verify_nonce($nonce, 'efc_submit_project')) {
        efc_redirect_project_submission('securite');
    }

    $name = isset($_POST['project_name']) ? sanitize_text_field(wp_unslash($_POST['project_name'])) : '';
    $email = isset($_POST['project_email']) ? sanitize_email(wp_unslash($_POST['project_email'])) : '';
    $title = isset($_POST['project_title']) ? sanitize_text_field(wp_unslash($_POST['project_title'])) : '';
    $message = isset($_POST['project_message']) ? sanitize_textarea_field(wp_unslash($_POST['project_message'])) : '';
    $phone = isset($_POST['project_phone']) ? sanitize_text_field(wp_unslash($_POST['project_phone'])) : '';

    if (!$name || !is_email($email) || !$title || !$message) {
        efc_redirect_project_submission('invalide');
    }

    $body = "Nom : {$name}\nCourriel : {$email}\nTéléphone : {$phone}\n\nProjet : {$title}\n\n{$message}";
    $sent = wp_mail(
        'courriel@radiolamatanie.ca',
        'Nouvelle proposition de projet : ' . $title,
        $body,
        ['Reply-To: ' . $email]
    );

    efc_redirect_project_submission($sent ? 'envoye' : 'erreur');
}
add_action('admin_post_efc_submit_project', 'efc_handle_project_submission');
add_action('admin_post_nopriv_efc_submit_project', 'efc_handle_project_submission');

// champs scf dans l'api rest
add_filter('acf/rest/format_value_for_rest', '__return_true');

function efc_setup_scripts()
{
    add_theme_support("title-tag");
    add_theme_support("post-thumbnails");


    // Add custom header
    add_theme_support("custom-header", [
        "width" => 1920,
        "height" => 1080,
        "flex-width" => true,
        "flex-height" => true,
    ]);

    // Custom Logo
    add_theme_support("custom-logo", [
        'width'                => 512,
        'height'               => 512,
        'flex-height'          => true,
        'flex-width'           => true,
        'unlink-homepage-logo' => false,
    ]);

    // HTML5
    add_theme_support("html5", [
        "search-form",
        "style",
        "meta",
        "script",
    ]);

    // Add a menu
    register_nav_menu("main-menu", __("Menu principal"));
}

// heure -> minutes depuis minuit (null si vide)
function efc_heure_en_minutes($heure)
{
    if (!is_string($heure) || trim($heure) === '') {
        return null;
    }

    if (!preg_match('/(\d{1,2})\s*[:h]\s*(\d{2})?\s*(am|pm)?/i', $heure, $morceaux)) {
        return null;
    }

    $heures  = (int) $morceaux[1];
    $minutes = isset($morceaux[2]) && $morceaux[2] !== '' ? (int) $morceaux[2] : 0;
    $ampm    = isset($morceaux[3]) ? strtolower($morceaux[3]) : '';

    if ($ampm === 'pm' && $heures < 12) {
        $heures += 12;
    }
    if ($ampm === 'am' && $heures === 12) {
        $heures = 0;
    }

    return $heures * 60 + $minutes;
}

function efc_jour_emission($post_id)
{
    $date_texte = get_field('date', $post_id);

    if (!is_string($date_texte) || trim($date_texte) === '') {
        return null;
    }

    $date = DateTime::createFromFormat('d/m/Y', $date_texte, wp_timezone());

    if (!$date) {
        return null;
    }

    $jours = ['dimanche', 'lundi', 'mardi', 'mercredi', 'jeudi', 'vendredi', 'samedi'];
    return $jours[(int) $date->format('w')];
}

function efc_image_en_cours($post_id)
{
    $image = get_field('image', $post_id);
    if (is_array($image) && !empty($image['url'])) {
        return $image['url']; //tableau acf
    }
    if (is_numeric($image)) {
        return wp_get_attachment_image_url((int)$image, 'large'); //id d'image
    }
    if (is_string($image) && $image !== '') {
        return $image; // si deja une url 
    }

    return get_the_post_thumbnail_url($post_id, 'large') ?: ''; // plan B : image à la une, sinon vide
}

add_action("after_setup_theme", "efc_setup_scripts");

/* champs pages soutenir */
function efc_soutenir_admin_fields($post_type, $post)
{
    if (
        $post_type !== 'page' ||
        !$post ||
        (
            $post->post_name !== 'soutenir' &&
            get_page_template_slug($post->ID) !== 'templates/template-soutenir.php'
        )
    ) {
        return;
    }

    add_meta_box(
        'efc-soutenir-fields',
        'Contenu de la page Soutenir',
        'efc_soutenir_admin_fields_html',
        'page',
        'normal',
        'high'
    );
}
add_action('add_meta_boxes', 'efc_soutenir_admin_fields', 10, 2);

function efc_soutenir_admin_fields_html($post)
{
    wp_nonce_field('efc_save_soutenir_fields', 'efc_soutenir_nonce');

    $fields = [
        'member_title' => 'Titre de l’article',
        'member_text' => 'Texte descriptif',
        'member_button' => 'Texte du bouton',
        'member_url' => 'URL du bouton',
        'donate_title' => 'Don — titre',
        'donate_badge' => 'Don — étiquette',
        'donate_text' => 'Don — texte descriptif',
        'donate_form_shortcode' => 'Don — shortcode du formulaire de paiement',
        'community_title' => 'Partenariat — titre du bloc communautaire',
        'community_text' => 'Partenariat — texte du bloc communautaire',
        'partner_title' => 'Partenariat — titre',
        'partner_text' => 'Partenariat — texte descriptif',
        'partner_button' => 'Partenariat — texte du bouton',
        'partner_url' => 'Partenariat — URL du bouton',
        'community_badge' => 'Partenariat — étiquette de la carte communautaire',
        'donate_fallback_badge' => 'Don — étiquette sans formulaire',
        'donate_fallback_title' => 'Don — titre sans formulaire',
        'donate_fallback_text' => 'Don — texte sans formulaire',
        'payment_security_text' => 'Don — message de sécurité du paiement',
    ];

    $defaults = [
        'community_title' => 'Une radio proche de sa communauté',
        'community_text' => 'Faites rayonner votre entreprise auprès des gens d’ici en soutenant une radio locale.',
        'partner_title' => 'Devenir partenaire',
        'partner_text' => 'Faites connaître votre entreprise et appuyez la radio communautaire de la Matanie.',
        'partner_button' => 'En savoir plus',
        'community_badge' => 'La Matanie',
        'donate_fallback_badge' => 'Formulaire de don',
        'donate_fallback_title' => 'Payer par carte',
        'donate_fallback_text' => 'il faut mettre un formulaire de don en pluggin wordpress je crois.',
        'payment_security_text' => 'Vos informations de paiement seront traitées de façon sécurisée.',
    ];

    echo '<p><strong>Modifiez ici le contenu des sections de la page Soutenir.</strong></p>';
    echo '<p>Le formulaire de paiement doit provenir du plugin de dons choisi. Ne saisissez jamais de données de carte bancaire dans ce thème.</p>';
    foreach ($fields as $key => $label) {
        $value = get_post_meta($post->ID, '_efc_' . $key, true);
        if ($value === '' && isset($defaults[$key])) {
            $value = $defaults[$key];
        }
        if ($key === 'donate_text' && $value === '') {
            $value = 'Votre don aide notre radio communautaire à faire vivre une programmation locale, vivante et proche des gens.';
        }
        echo '<p><label for="efc-' . esc_attr($key) . '" style="display:block;font-weight:600;margin-bottom:4px">' . esc_html($label) . '</label>';
        $textarea = in_array($key, ['member_text', 'donate_text', 'donate_form_shortcode', 'community_text', 'partner_text', 'donate_fallback_text', 'payment_security_text'], true);
        if ($textarea) {
            echo '<textarea id="efc-' . esc_attr($key) . '" name="efc_' . esc_attr($key) . '" rows="4" style="width:100%">' . esc_textarea($value) . '</textarea>';
        } else {
            $input_type = in_array($key, ['member_url', 'partner_url'], true) ? 'url' : 'text';
            echo '<input id="efc-' . esc_attr($key) . '" name="efc_' . esc_attr($key) . '" type="' . esc_attr($input_type) . '" value="' . esc_attr($value) . '" style="width:100%">';
        }
        echo '</p>';
    }
}

function efc_save_soutenir_fields($post_id)
{
    if (!isset($_POST['efc_soutenir_nonce']) || !wp_verify_nonce(sanitize_text_field(wp_unslash($_POST['efc_soutenir_nonce'])), 'efc_save_soutenir_fields')) {
        return;
    }
    if (defined('DOING_AUTOSAVE') && DOING_AUTOSAVE) {
        return;
    }
    if (!current_user_can('edit_post', $post_id)) {
        return;
    }

    $keys = [
        'member_title',
        'member_text',
        'member_button',
        'member_url',
        'donate_title',
        'donate_badge',
        'donate_text',
        'donate_form_shortcode',
        'community_title',
        'community_text',
        'partner_title',
        'partner_text',
        'partner_button',
        'partner_url',
        'community_badge',
        'donate_fallback_badge',
        'donate_fallback_title',
        'donate_fallback_text',
        'payment_security_text',
    ];
    $text_fields = ['member_text', 'donate_text', 'donate_form_shortcode', 'community_text', 'partner_text', 'donate_fallback_text', 'payment_security_text'];
    $url_fields = ['member_url', 'partner_url'];

    foreach ($keys as $key) {
        if (!isset($_POST['efc_' . $key])) {
            continue;
        }
        $raw_value = wp_unslash($_POST['efc_' . $key]);
        if (in_array($key, $text_fields, true)) {
            $value = sanitize_textarea_field($raw_value);
        } elseif (in_array($key, $url_fields, true)) {
            $value = esc_url_raw($raw_value);
        } else {
            $value = sanitize_text_field($raw_value);
        }
        update_post_meta($post_id, '_efc_' . $key, $value);
    }
}
add_action('save_post_page', 'efc_save_soutenir_fields');

// CLEANINGGG #SqueakyClean

// Retire le lien 'rsd-link' du head
remove_action('wp_head', 'rsd_link');

// Retire l'affichage de la version de Wordpress dans le code
add_filter('the_generator', function () {
    return "";
});

// Retire le lien wlwmanifest (Anciennement utilisé par Window Live Writer)
remove_action('wp_head', 'wlwmanifest_link');

// Retire le shortlink (Anciennement, retiré depuis Wordpress 4.4)
remove_action('wp_head', 'wp_shortlink_wp_head');

// Cacher la version des assets utilisés
function mytheme_hide_assets_version($src)
{
    $disco_confettis_script_url = get_template_directory_uri() . '/assets/scripts/disco-confettis.js';
    if (strpos($src, $disco_confettis_script_url) === 0) {
        return $src;
    }

    $parts = explode('?', $src);
    return $parts[0];
}
add_filter('script_loader_src', 'mytheme_hide_assets_version', 15, 1);
add_filter('style_loader_src', 'mytheme_hide_assets_version', 15, 1);

// Retire la découverte des liens oEmbed
remove_action('wp_head', 'wp_oembed_add_discovery_links', 10);

// Retire les emojis (autant dans le backend que le frontend)
function mytheme_remove_emojis()
{
    remove_action('wp_head', 'print_emoji_detection_script', 7);
    remove_action('admin_print_scripts', 'print_emoji_detection_script');
    remove_action('wp_print_styles', 'print_emoji_styles');
    remove_action('admin_print_styles', 'print_emoji_styles');
    remove_filter('the_content_feed', 'wp_staticize_emoji');
    remove_filter('comment_text_rss', 'wp_staticize_emoji');
    remove_filter('wp_mail', 'wp_staticize_emoji_for_email');
}
add_action('init', 'mytheme_remove_emojis');
