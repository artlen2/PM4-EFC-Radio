<?php
// includes/helpers.php

/**
 * Normalise un champ image ACF/SCF (ID, tableau ou URL) en ['id', 'url', 'alt'].
 */
function efc_get_image_data($field, string $fallback_alt = '', string $size = 'large'): ?array
{
    if (!$field) {
        return null;
    }

    if (is_array($field)) {
        $id  = !empty($field['ID']) ? absint($field['ID']) : (!empty($field['id']) ? absint($field['id']) : 0);
        $url = $field['sizes'][$size] ?? ($field['url'] ?? '');
        if (!$url && $id) {
            $url = wp_get_attachment_image_url($id, $size) ?: '';
        }
        return [
            'id'  => $id,
            'url' => (string) $url,
            'alt' => !empty($field['alt']) ? $field['alt'] : $fallback_alt,
        ];
    }

    if (is_numeric($field)) {
        $id  = absint($field);
        $url = wp_get_attachment_image_url($id, $size);
        if (!$url) {
            return null;
        }
        return [
            'id'  => $id,
            'url' => $url,
            'alt' => get_post_meta($id, '_wp_attachment_image_alt', true) ?: $fallback_alt,
        ];
    }

    if (is_string($field) && $field !== '') {
        return [
            'id'  => 0,
            'url' => $field,
            'alt' => $fallback_alt,
        ];
    }

    return null;
}

/**
 * Affiche une image ACF/SCF (utilise wp_get_attachment_image pour srcset/lazy-loading quand l'ID existe).
 */
function efc_render_image($field, string $size = 'large', array $attrs = [], string $fallback_alt = ''): string
{
    $img = efc_get_image_data($field, $fallback_alt, $size);
    if (!$img || !$img['url']) {
        return '';
    }

    $attrs = wp_parse_args($attrs, [
        'alt'     => $img['alt'],
        'loading' => 'lazy',
    ]);

    if ($img['id']) {
        return wp_get_attachment_image($img['id'], $size, false, $attrs);
    }

    $attr_html = '';
    foreach ($attrs as $key => $val) {
        $attr_html .= sprintf(' %s="%s"', esc_attr($key), esc_attr($val));
    }

    return sprintf('<img src="%s"%s>', esc_url($img['url']), $attr_html);
}

/**
 * Récupère l'URL sécurisée d'un asset du thème (gère la casse et les accents).
 */
function efc_theme_asset(string $relative_path): string
{
    $relative_path = ltrim($relative_path, '/');
    if ($relative_path === '') {
        return '';
    }

    $full_path = get_theme_file_path($relative_path);
    if (!file_exists($full_path)) {
        $dir   = dirname($relative_path);
        $name  = basename($relative_path);
        $files = @scandir(get_theme_file_path($dir));
        if (!$files) {
            return '';
        }
        $found = false;
        foreach ($files as $file) {
            if (strcasecmp($file, $name) === 0) {
                $relative_path = ($dir === '.' ? '' : $dir . '/') . $file;
                $found = true;
                break;
            }
        }
        if (!$found) {
            return '';
        }
    }

    $parts = array_map('rawurlencode', explode('/', $relative_path));
    return get_theme_file_uri(implode('/', $parts));
}
