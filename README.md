# PM4-EFC-Radio

Thème WordPress « Radio La Matanie », stylé avec Tailwind CSS v4.

## Installation

```bash
npm install
npm run dev     # recompile le CSS à chaque modification
npm run build   # version minifiée
```

Le CSS source est `assets/css/main.css`, compilé dans `style.css` (chargé par `functions.php`).
Ne modifie pas `style.css` à la main : il est écrasé à chaque compilation.
L'en-tête du thème (Theme Name, etc.) est dans `assets/css/main.css`.

## Structure

```
assets/
  css/main.css       source Tailwind + en-tête du thème
  images/            images du thème
templates/           parties de gabarit (get_template_part)
style.css            CSS compilé (généré)
*.php                gabarits WordPress
```

## Lecteur radio en direct

Le lecteur est dans `header.php` (barre « Radio en direct ») et piloté par `assets/scripts/lecteur-radio.js`.

**Flux par défaut :** ICI Première Bas-Saint-Laurent (CJBR, Rimouski), en MP3 :
`https://playerservices.streamtheworld.com/api/livestream-redirect/CJBRFM_SRC.mp3`
C'est un flux temporaire pour la démo, en attendant le vrai flux de la radio.

**Changer le flux sans toucher au code :** Apparence > Personnaliser > **Lecteur radio**
- *URL du flux audio* : un flux MP3/AAC en `https` (les playlists HLS `.m3u8` ne jouent pas dans Chrome/Firefox).
- *URL des métadonnées* : facultatif. AzuraCast (`/api/nowplaying/<station>`) ou Icecast (`/status-json.xsl`).
  Si c'est vide, le lecteur affiche « Radio en direct » sans titre ni barre de progression.
- Une valeur enregistrée dans le Personnaliser a priorité sur les valeurs par défaut de `functions.php`.

**Comportement :**
- La radio essaie de démarrer toute seule. Si le navigateur bloque le son, elle démarre au premier clic ou à la première touche sur la page.
- Pause = coupe le son (le flux reste ouvert, donc la reprise est instantanée).
- L'état play/pause est gardé d'une page à l'autre (`localStorage`, clé `efc-lecture`) : si on a mis pause, la radio ne repart pas en changeant de page.
- Le volume est aussi retenu (`localStorage`, clé `efc-volume`).
- Les métadonnées sont relues toutes les 15 s ; la barre de progression avance chaque seconde.
- Image par défaut quand le flux n'envoie pas de pochette : `assets/objets/kim_et_madame2.webp`.

## Autres fonctionnalités

**Types de contenu** (`includes/post-types.php`) : `programme`, `concours`, `equipe`, `animateur`, `partenaire`, `vitrine`.
Les champs personnalisés passent par ACF / SCF.

**Programmation** (`includes/programme.php`)
- Calcule l'émission en cours et l'horaire du jour à partir des jours et heures de chaque `programme`.
- `efc_get_template_page_url()` retrouve l'URL d'une page à partir de son gabarit (utile pour les liens « Faire un don », etc.).
- Page Programmation : filtre par jour (`programme-filtre.js`) et animations (`programme-title-spotlight.js`, `programme-personnage.js`).

**Météo et marées de Matane** (`includes/meteo.php`)
- Météo : API Open-Meteo. Marées : API de Pêches et Océans Canada (station Matane).
- Résultat en cache (transient `efc_meteo`) pour 30 min max, vidé plus tôt au changement d'heure ou à la marée suivante.

**Formulaires** (`functions.php`, via `admin-post.php`)
- Bénévolat (`efc_benevolat_submit`) et proposition de projet (`efc_submit_project`) : envoyés par courriel avec `wp_mail`.

**Page Nous soutenir** (`templates/template-soutenir.php`)
- Les textes (titres, texte du don, shortcode du formulaire de paiement) se modifient dans l'admin, dans une boîte de champs sur la page.

**Accès protégé** (`includes/password-gate.php`)
- Mot de passe temporaire qui bloque le site pendant le développement (cookie de 30 jours).
- Pour l'enlever : supprimer le fichier et son `require_once` dans `functions.php`.

**Animations et interactions** (`assets/scripts/`)
- `scroll.js` : apparition des éléments au défilement.
- `disco-confettis.js` : confettis sur la boule disco.
- `mascotte-meteo.js`, `soutenir-mascotte.js` : mascottes et images qu'on peut cliquer ou glisser.
- `carousel-accueil.js` : carrousel et titres de l'accueil.
- `mode-sombre.js` : bouton de contraste sur les cartes de nouvelles.
- `page-identite.js` : copier les couleurs de la palette (page Identité).

**Nettoyage** : la version de WordPress et les émojis sont retirés du `<head>`.
