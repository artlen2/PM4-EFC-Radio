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

    // garde l'état play/pause d'une page à l'autre
    const CLE_ETAT = 'efc-lecture';
    const sauverEtat = (playing) => localStorage.setItem(CLE_ETAT, playing ? 'play' : 'pause');
    const etatSauve = localStorage.getItem(CLE_ETAT);

    // la ligne colorée suit la boule
    const peindre = (input) => {
        if (!input) return;
        const min = Number(input.min) || 0;
        const max = Number(input.max) || 100;
        input.style.setProperty('--progress', ((input.value - min) / (max - min)) * 100 + '%');
    };

    // btn play / pause
    const majBouton = (playing) => {
        toggle.setAttribute('aria-pressed', playing ? 'true' : 'false');
        toggle.setAttribute('aria-label', playing ? 'Couper le son' : 'Écouter la radio en direct');
        toggle.querySelector('.live-player-icon-play')?.classList.toggle('hidden', playing);
        toggle.querySelector('.live-player-icon-pause')?.classList.toggle('hidden', !playing);
    };

    const demarrer = async () => {
        if (!cfg.flux) {
            console.warn('Lecteur : pas d\'URL de flux');
            return false;
        }
        if (enLecture) return true;

        audio.src = cfg.flux;
        audio.muted = false;
        try {
            await audio.play();
            enLecture = true;
            majBouton(true);
            return true;
        } catch (err) {
            majBouton(false);
            return false;
        }
    };

    toggle.addEventListener('click', () => {
        // pause = mute, play = remet le son
        if (enLecture) {
            audio.muted = !audio.muted;
            majBouton(!audio.muted);
            sauverEtat(!audio.muted);
            return;
        }
        demarrer().then((ok) => { if (ok) sauverEtat(true); });
    });

    // play de base : si le navigateur bloque, on part au premier clic sur la page
    const premierClic = (e) => {
        if (toggle.contains(e.target)) return;
        document.removeEventListener('pointerdown', premierClic);
        document.removeEventListener('keydown', premierClic);
        demarrer();
    };

    // si on avait mis pause, on ne relance pas en changeant de page
    if (etatSauve === 'pause') {
        majBouton(false);
    } else {
        demarrer().then((ok) => {
            if (ok) return;
            document.addEventListener('pointerdown', premierClic);
            document.addEventListener('keydown', premierClic);
        });
    }

    audio.addEventListener('error', () => {
        enLecture = false;
        majBouton(false);
    });

    // volume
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

    // coupe un texte trop long avec « … » (le titre complet reste dans l'infobulle)
    const raccourcir = (texte, max) =>
        texte.length > max ? texte.slice(0, max - 1).trimEnd() + '…' : texte;

    // titre / artiste / photo (AzuraCast ou Icecast)
    const lireMeta = (data) => {
        if (Array.isArray(data)) data = data[0];

        if (data?.now_playing) {
            const np = data.now_playing;
            return {
                titre: np.song?.title,
                artiste: np.song?.artist,
                photo: np.song?.art,
                ecoule: np.elapsed,
                duree: np.duration,
            };
        }

        if (data?.icestats) {
            let source = data.icestats.source;
            if (Array.isArray(source)) source = source[0];
            const morceaux = (source?.title || '').split(' - ');
            return morceaux.length > 1
                ? { artiste: morceaux.shift(), titre: morceaux.join(' - ') }
                : { titre: morceaux[0] };
        }

        // Radio Paradise (ou tout JSON simple avec title / artist / cover)
        if (data?.title || data?.artist) {
            return {
                titre: data.title,
                artiste: data.artist,
                photo: data.cover_med || data.cover,
            };
        }

        return {};
    };

    let debutChanson = null;
    let dureeChanson = 0;

    const majMeta = async () => {
        if (!cfg.meta) return;
        try {
            const rep = await fetch(cfg.meta, { cache: 'no-store' });
            const meta = lireMeta(await rep.json());

            if (elTitre) {
                elTitre.textContent = raccourcir(meta.titre || 'Radio en direct', 32);
                elTitre.title = meta.titre || '';
            }
            if (elArtiste) elArtiste.textContent = raccourcir(meta.artiste || '', 40);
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

    // progression
    const format = (s) => {
        s = Math.max(0, Math.floor(s));
        return `${Math.floor(s / 60)}:${String(s % 60).padStart(2, '0')}`;
    };

    const tic = () => {
        if (!progress) return;

        if (debutChanson === null || !dureeChanson) {
            progress.value = 0;
            if (elEcoule) elEcoule.textContent = '--:--';
            if (elDuree) elDuree.textContent = '--:--';
        } else {
            const ecoule = Math.min((Date.now() - debutChanson) / 1000, dureeChanson);
            progress.value = (ecoule / dureeChanson) * 100;
            if (elEcoule) elEcoule.textContent = format(ecoule);
            if (elDuree) elDuree.textContent = format(dureeChanson);

            if (ecoule >= dureeChanson) {
                debutChanson = null;
                majMeta();
            }
        }
        peindre(progress);
    };

    tic();
    majMeta();
    setInterval(majMeta, 15000);
    setInterval(tic, 1000);
});
