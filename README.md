# PM4-EFC-Radio

Thème WordPress **« Radio La Matanie »**, stylé avec [Tailwind CSS v4](https://tailwindcss.com/).

## Sommaire

- [Installation](#installation)
- [Structure](#structure)
- [Lecteur radio en direct](#lecteur-radio-en-direct)
  - [Radio par défaut](#radio-par-défaut)
  - [Changer la radio](#changer-la-radio)
  - [Comportement](#comportement)

## Installation

```bash
npm install
npm run dev     # recompile le CSS à chaque modification
npm run build   # version minifiée
```

| Fichier              | Rôle                                                         |
| -------------------- | ------------------------------------------------------------ |
| `assets/css/main.css` | CSS source + en-tête du thème (Theme Name, etc.)            |
| `style.css`          | CSS compilé, chargé par `functions.php`                      |

> [!WARNING]
> Ne modifie pas `style.css` à la main : il est écrasé à chaque compilation.

## Structure

```text
assets/
├── css/main.css     source Tailwind + en-tête du thème
├── fonts/           polices (Archivo, Inter)
├── objets/          images et vidéos du thème
└── scripts/         JavaScript (lecteur radio, etc.)
templates/           parties de gabarit (get_template_part)
style.css            CSS compilé (généré)
*.php                gabarits WordPress
```

## Lecteur radio en direct

Le lecteur est dans `header.php` (barre « Radio en direct ») et piloté par `assets/scripts/lecteur-radio.js`.

### Radio par défaut

**Boxradio.nl**, une radio pop hébergée sur AzuraCast. Elle est choisie parce que son API donne le titre,
l'artiste, la pochette et le temps écoulé / la durée de la chanson (pour la barre de progression).

| Type         | URL                                                       |
| ------------ | --------------------------------------------------------- |
| Flux MP3     | `https://a1.asurahosting.com/listen/boxradio.nl/radio.mp3` |
| Métadonnées  | `https://a1.asurahosting.com/api/nowplaying/boxradio.nl`   |

> [!NOTE]
> C'est une radio temporaire pour la démo, en attendant le vrai flux de la radio.
> Les valeurs par défaut sont les constantes `EFC_FLUX_DEFAUT` et `EFC_META_DEFAUT` dans `functions.php`.

### Changer la radio

Sans toucher au code : **Apparence › Personnaliser › Lecteur radio**

- **URL du flux audio** : un flux MP3/AAC en `https`.
- **URL des métadonnées** : l'API de la même radio.

Une valeur enregistrée dans le Personnaliser a priorité sur les valeurs par défaut de `functions.php`.

> [!IMPORTANT]
> Si le flux et les métadonnées viennent de deux radios différentes, les titres ne correspondront pas à la musique.

### Comportement

- **Démarrage auto** : la radio essaie de démarrer toute seule. Si le navigateur bloque le son, elle démarre au premier clic ou à la première touche sur la page.
- **Pause** : coupe le son (le flux reste ouvert, donc la reprise est instantanée).
- **État play/pause** : gardé d'une page à l'autre (`localStorage`, clé `efc-lecture`). Si on a mis pause, la radio ne repart pas en changeant de page.
- **Volume** : retenu aussi (`localStorage`, clé `efc-volume`).
- **Rafraîchissement** : les métadonnées sont relues toutes les 15 s ; la barre de progression avance chaque seconde.
- **Pochette par défaut** : `assets/objets/kim_et_madame2.webp`, utilisée quand le flux n'envoie pas de pochette.
