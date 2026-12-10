// Lecteur radio en direct : lecture, volume, titre / artiste / pochette, progression
// Les URL viennent de Apparence > Personnaliser > Lecteur radio (window.efcLecteur, voir functions.php)
document.addEventListener('DOMContentLoaded', () => {
    const cfg = window.efcLecteur || {};
    const $ = (id) => document.getElementById(id);

    const toggle = $('live-player-toggle');
    if (!toggle) return;

    const volume = $('live-player-volume');
    const progress = $('live-player-progress');
    const elTitre = $('live-player-titre');
    const elArtiste = $('live-player-artiste');
    const elPhoto = $('live-player-photo');
    const elEcoule = $('live-player-ecoule');
    const elDuree = $('live-player-duree');

    const audio = new Audio();
    audio.preload = 'none';
    let enLecture = false;

    /* ---------- ligne colorée des sliders ---------- */
    const peindre = (input) => {
        if (!input) return;
        const min = Number(input.min) || 0;
        const max = Number(input.max) || 100;
        input.style.setProperty('--progress', ((input.value - min) / (max - min)) * 100 + '%');
    };

    /* ---------- 1. Lecture / pause ---------- */
    const majBouton = (playing) => {
        toggle.setAttribute('aria-pressed', playing ? 'true' : 'false');
        toggle.setAttribute('aria-label', playing ? 'Mettre en pause' : 'Écouter la radio en direct');
        toggle.querySelector('.live-player-icon-play')?.classList.toggle('hidden', playing);
        toggle.querySelector('.live-player-icon-pause')?.classList.toggle('hidden', !playing);
    };

    toggle.addEventListener('click', async () => {
        if (!cfg.flux) {
            console.warn('Lecteur : aucune URL de flux (Apparence > Personnaliser > Lecteur radio)');
            return;
        }

        if (enLecture) {
            // On coupe vraiment le flux (sinon il continue de télécharger)
            enLecture = false;
            audio.pause();
            audio.removeAttribute('src');
            audio.load();
            majBouton(false);
            return;
        }

        // On recharge le flux à chaque play pour revenir au direct
        audio.src = cfg.flux;
        try {
            await audio.play();
            enLecture = true;
            majBouton(true);
        } catch (err) {
            console.error('Lecture impossible :', err);
            majBouton(false);
        }
    });

    audio.addEventListener('error', () => {
        if (!enLecture) return; // erreur normale quand on vide la source en pause
        console.error('Le flux a coupé ou est introuvable :', cfg.flux);
        enLecture = false;
        majBouton(false);
    });

    /* ---------- 2. Volume (mémorisé entre les pages) ---------- */
    if (volume) {
        const sauve = localStorage.getItem('efc-volume');
        if (sauve !== null) volume.value = sauve;

        const appliquerVolume = () => {
            audio.volume = volume.value / 100;
            localStorage.setItem('efc-volume', volume.value);
            peindre(volume);
        };
        appliquerVolume();
        volume.addEventListener('input', appliquerVolume);
    }

    /* ---------- 3. Titre / artiste / pochette ---------- */
    // Transforme la réponse AzuraCast ou Icecast en { titre, artiste, photo, ecoule, duree }
    const lireMeta = (data) => {
        if (Array.isArray(data)) data = data[0]; // AzuraCast /api/nowplaying (toutes stations)

        if (data?.now_playing) { // AzuraCast
            const np = data.now_playing;
            return {
                titre: np.song?.title,
                artiste: np.song?.artist,
                photo: np.song?.art,
                ecoule: np.elapsed,
                duree: np.duration,
            };
        }

        if (data?.icestats) { // Icecast : "Artiste - Titre"
            let source = data.icestats.source;
            if (Array.isArray(source)) source = source[0];
            const morceaux = (source?.title || '').split(' - ');
            return morceaux.length > 1
                ? { artiste: morceaux.shift(), titre: morceaux.join(' - ') }
                : { titre: morceaux[0] };
        }

        return {};
    };

    let debutChanson = null; // timestamp (ms) du début de la chanson
    let dureeChanson = 0;    // secondes

    const majMeta = async () => {
        if (!cfg.meta) return;
        try {
            const rep = await fetch(cfg.meta, { cache: 'no-store' });
            const meta = lireMeta(await rep.json());

            if (elTitre) elTitre.textContent = meta.titre || 'Radio en direct';
            if (elArtiste) elArtiste.textContent = meta.artiste || '';
            if (elPhoto) {
                const photo = meta.photo || cfg.photoDefaut;
                if (photo && elPhoto.src !== photo) elPhoto.src = photo;
                elPhoto.alt = meta.titre ? `Pochette : ${meta.titre}` : '';
            }

            dureeChanson = Number(meta.duree) || 0;
            debutChanson = meta.ecoule != null ? Date.now() - meta.ecoule * 1000 : null;
            tic();
        } catch (err) {
            console.warn('Métadonnées indisponibles :', err);
        }
    };

    /* ---------- 4. Progression de la chanson ---------- */
    const format = (s) => {
        s = Math.max(0, Math.floor(s));
        return `${Math.floor(s / 60)}:${String(s % 60).padStart(2, '0')}`;
    };

    const tic = () => {
        if (!progress) return;

        if (debutChanson === null || !dureeChanson) {
            // Pas d'info de durée (ex. Icecast) : barre vide
            progress.value = 0;
            if (elEcoule) elEcoule.textContent = '--:--';
            if (elDuree) elDuree.textContent = '--:--';
        } else {
            const ecoule = Math.min((Date.now() - debutChanson) / 1000, dureeChanson);
            progress.value = (ecoule / dureeChanson) * 100;
            if (elEcoule) elEcoule.textContent = format(ecoule);
            if (elDuree) elDuree.textContent = format(dureeChanson);

            // Chanson finie : on va chercher la suivante tout de suite
            if (ecoule >= dureeChanson) {
                debutChanson = null;
                majMeta();
            }
        }
        peindre(progress);
    };

    tic();
    majMeta();
    setInterval(majMeta, 15000); // nouvelle chanson ? on revérifie aux 15 s
    setInterval(tic, 1000);      // la barre avance chaque seconde
});
