<?php
/**
 * Mot de passe TEMPORAIRE pour bloquer l'accès au site.
 * Pour l'enlever : supprimer ce fichier et la ligne require_once dans functions.php.
 */

add_action('template_redirect', function () {
    $password = 'Salopelemdp';
    $cookie   = 'efc_site_gate';
    $token    = hash('sha256', $password . wp_salt('auth'));

    if (isset($_COOKIE[$cookie]) && hash_equals($token, $_COOKIE[$cookie])) {
        return;
    }

    $error = false;
    if (isset($_POST['efc_gate_password'])) {
        if (hash_equals($password, (string) wp_unslash($_POST['efc_gate_password']))) {
            setcookie($cookie, $token, time() + 30 * DAY_IN_SECONDS, COOKIEPATH ?: '/', COOKIE_DOMAIN, is_ssl(), true);
            wp_safe_redirect(esc_url_raw(add_query_arg([])));
            exit;
        }
        $error = true;
    }

    status_header(401);
    nocache_headers();
    ?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex, nofollow">
    <title>Accès restreint</title>
    <style>
        * { box-sizing: border-box; }
        body { margin: 0; min-height: 100vh; display: grid; place-items: center; background: #111; color: #f3ead8; font-family: system-ui, sans-serif; }
        form { display: flex; flex-direction: column; gap: 12px; width: min(320px, 90vw); }
        h1 { margin: 0 0 8px; font-size: 1.25rem; text-align: center; }
        input, button { padding: 12px; border-radius: 8px; border: 1px solid #555; font-size: 1rem; }
        input { background: #1d1d1d; color: inherit; }
        button { background: #f3ead8; color: #111; border: 0; cursor: pointer; font-weight: 600; }
        .err { color: #ff7a7a; text-align: center; margin: 0; }
    </style>
</head>
<body>
    <form method="post">
        <h1>Site en construction</h1>
        <input type="password" name="efc_gate_password" placeholder="Mot de passe" autofocus required>
        <?php if ($error) : ?><p class="err">Mot de passe incorrect</p><?php endif; ?>
        <button type="submit">Entrer</button>
    </form>
</body>
</html>
    <?php
    exit;
}, 0);
