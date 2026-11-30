<?php
// includes/programme.php

function efc_weekday_aliases(): array
{
    return [
        'lundi' => 'lundi',
        'lun' => 'lundi',
        'monday' => 'lundi',
        'mon' => 'lundi',
        'mardi' => 'mardi',
        'mar' => 'mardi',
        'tuesday' => 'mardi',
        'tue' => 'mardi',
        'mercredi' => 'mercredi',
        'mer' => 'mercredi',
        'wednesday' => 'mercredi',
        'wed' => 'mercredi',
        'jeudi' => 'jeudi',
        'jeu' => 'jeudi',
        'thursday' => 'jeudi',
        'thu' => 'jeudi',
        'vendredi' => 'vendredi',
        'ven' => 'vendredi',
        'friday' => 'vendredi',
        'fri' => 'vendredi',
        'samedi' => 'samedi',
        'sam' => 'samedi',
        'saturday' => 'samedi',
        'sat' => 'samedi',
        'dimanche' => 'dimanche',
        'dim' => 'dimanche',
        'sunday' => 'dimanche',
        'sun' => 'dimanche',
    ];
}

/**
 * Retourne les slugs de jours (ex: ['lundi', 'mercredi']) d'une émission,
 * qu'elle utilise le champ ACF "jour" (texte/checkbox) ou "date" (Ymd, d/m/Y, etc.).
 */
function efc_get_programme_days(int $post_id): array
{
    if (!function_exists('get_field')) {
        return [];
    }

    $aliases = efc_weekday_aliases();
    $tz      = wp_timezone();
    $slugs   = [];

    $raw_values = [
        get_field('jour', $post_id),
        get_field('date', $post_id),
        get_field('date', $post_id, false),
    ];

    $stack = $raw_values;
    while ($stack) {
        $val = array_pop($stack);
        if (is_array($val)) {
            foreach ($val as $nested) {
                $stack[] = $nested;
            }
            continue;
        }
        if (!is_scalar($val) || trim((string) $val) === '') {
            continue;
        }

        $text = trim((string) $val);

        // 1. Vérifier si c'est une date formatée (Ymd, d/m/Y, etc.)
        foreach (['Ymd', 'Y-m-d', 'd/m/Y', 'd-m-Y', 'm/d/Y'] as $fmt) {
            $dt = DateTimeImmutable::createFromFormat('!' . $fmt, $text, $tz);
            $err = DateTimeImmutable::getLastErrors();
            if ($dt && (!$err || ($err['warning_count'] === 0 && $err['error_count'] === 0))) {
                $w = (int) $dt->format('w');
                $map = ['dimanche', 'lundi', 'mardi', 'mercredi', 'jeudi', 'vendredi', 'samedi'];
                $slugs[] = $map[$w];
                continue 2;
            }
        }

        // 2. Sinon extraire les noms de jours ("Lundi, Mercredi", "mon", etc.)
        $tokens = preg_split('/[^a-z0-9]+/', sanitize_title($text), -1, PREG_SPLIT_NO_EMPTY);
        foreach ($tokens as $token) {
            if (isset($aliases[$token])) {
                $slugs[] = $aliases[$token];
            }
        }
    }

    return array_values(array_unique($slugs));
}

/**
 * Retourne les émissions du jour triées, et identifie celle en cours (ou la prochaine).
 * Utile autant pour front-page.php que pour le lecteur "En direct".
 */
function efc_get_today_schedule(): array
{
    $tz  = wp_timezone();
    $now = new DateTimeImmutable('now', $tz);
    $jours = ['dimanche', 'lundi', 'mardi', 'mercredi', 'jeudi', 'vendredi', 'samedi'];
    $w = (int) $now->format('w');

    $today_slug     = $jours[$w];
    $yesterday_slug = $jours[($w + 6) % 7];
    $now_minutes    = (int) $now->format('G') * 60 + (int) $now->format('i');

    $posts = get_posts([
        'post_type'      => 'programme',
        'post_status'    => 'publish',
        'posts_per_page' => -1,
    ]);

    $emissions = [];

    foreach ($posts as $post) {
        $days  = efc_get_programme_days($post->ID);
        $raw_start = function_exists('get_field') ? (get_field('time_start', $post->ID) ?: get_field('heure_debut', $post->ID)) : '';
        $raw_end   = function_exists('get_field') ? (get_field('time_end', $post->ID) ?: get_field('heure_fin', $post->ID)) : '';

        $start = efc_heure_en_minutes($raw_start);
        $end   = efc_heure_en_minutes($raw_end);

        if ($start === null || $end === null) {
            continue;
        }

        // Émission d'hier qui déborde après minuit (ex: 23h -> 01h)
        if ($end <= $start && in_array($yesterday_slug, $days, true) && $now_minutes < $end) {
            $emissions[] = [
                'id'      => $post->ID,
                'titre'   => get_the_title($post),
                'url'     => get_permalink($post),
                'debut'   => $start - 1440,
                'fin'     => $end,
                'horaire' => sprintf('%02d:%02d – %02d:%02d', intdiv($start, 60), $start % 60, intdiv($end, 60), $end % 60),
                'image'   => efc_image_en_cours($post->ID),
            ];
        }

        if (in_array($today_slug, $days, true)) {
            $adjusted_end = ($end <= $start) ? $end + 1440 : $end;
            $emissions[] = [
                'id'      => $post->ID,
                'titre'   => get_the_title($post),
                'url'     => get_permalink($post),
                'debut'   => $start,
                'fin'     => $adjusted_end,
                'horaire' => sprintf('%02d:%02d – %02d:%02d', intdiv($start, 60), $start % 60, intdiv($end, 60), $end % 60),
                'image'   => efc_image_en_cours($post->ID),
            ];
        }
    }

    usort($emissions, static fn($a, $b) => $a['debut'] <=> $b['debut']);

    $current_index = null;
    foreach ($emissions as $i => $item) {
        if ($item['debut'] <= $now_minutes && $now_minutes < $item['fin']) {
            $current_index = $i;
            break;
        }
    }

    if ($current_index === null) {
        foreach ($emissions as $i => $item) {
            if ($item['debut'] > $now_minutes) {
                $current_index = $i;
                break;
            }
        }
    }

    return [
        'emissions' => $emissions,
        'current_index' => $current_index,
        'now_minutes' => $now_minutes,
    ];
}

function efc_get_current_programme(): ?array
{
    $schedule = efc_get_today_schedule();
    if ($schedule['current_index'] === null) {
        return null;
    }
    return $schedule['emissions'][$schedule['current_index']] ?? null;
}

/**
 * Retourne le permalien de la page qui utilise un template donné (ex: 'templates/template-soutenir.php').
 */
function efc_get_template_page_url(string $template_path, string $fallback = '/'): string
{
    $pages = get_pages([
        'meta_key'    => '_wp_page_template',
        'meta_value'  => $template_path,
        'number'      => 1,
        'post_status' => 'publish',
    ]);

    if (!empty($pages)) {
        return get_permalink($pages[0]->ID);
    }

    return home_url($fallback);
}
