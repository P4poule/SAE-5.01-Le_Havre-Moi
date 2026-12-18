(() => {
    const filtres = document.querySelector('.lh-carte-filtres');
    const recherche = document.querySelector('.lh-carte-recherche');

    const champ = recherche.elements.q;
    const cases = filtres.querySelectorAll('input[type="checkbox"]');
    const compteur = document.querySelector('#compteur-activites');
    const aucunResultat = document.querySelector('#aucun-resultat');

    function normaliser(texte) {
        return texte.toLowerCase().normalize('NFD').replace(/\p{M}/gu, '')
            .replace(/[^a-z0-9]+/g, ' ').trim();
    }

    // Préparer les valeurs une seule fois, sans requête réseau à chaque lettre.
    const activites = Array.from(document.querySelectorAll('#resultats-carte li'), ligne => {
        const { categories, prix, transport, pmr } = ligne.dataset;
        const acces = normaliser(transport.replace(/tramway/gi, 'tram')).split(' ');
        if (pmr === '1') acces.push('pmr');
        return {
            ligne,
            texte: normaliser([ligne.querySelector('h3').textContent.trim(), categories, ligne.dataset.adresse].join(' ')),
            categories: categories.split('|').map(normaliser),
            prix: prix === '' ? null : Number(prix),
            acces,
        };
    });

    function creerApercu(ligne) {
        return ligne.querySelector('template').content.cloneNode(true);
    }

    const dialogue = document.querySelector('.lh-dialogue-activite');
    for (const { ligne } of activites) {
        ligne.querySelector('.lh-ouvrir-apercu').addEventListener('click', () => {
            dialogue.querySelector('.lh-dialogue-contenu').replaceChildren(creerApercu(ligne));
            dialogue.showModal();
        });
    }

    const minimum = filtres.elements.prix_min;
    const maximum = filtres.elements.prix_max;
    const parametresInitiaux = new URLSearchParams(location.search);
    for (const saisie of [minimum, maximum]) {
        saisie.value = parametresInitiaux.get(saisie.name) ?? '';
        if (!saisie.validity.valid) saisie.value = '';
    }

    minimum.dispatchEvent(new Event('input', { bubbles: true }));

    const centreHavre = [49.4944, 0.1079];
    const zoomInitial = 13;
    const carte = L.map('carte', { zoomControl: false }).setView(centreHavre, zoomInitial);

    L.tileLayer('https://tile.openstreetmap.org/{z}/{x}/{y}.png', {
        maxZoom: 19,
        attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a>',
    }).addTo(carte);

    // Plusieurs activités peuvent partager exactement le même lieu.
    const lieux = new Map();

    function coordonneesValides(latitude, longitude) {
        if (![latitude, longitude].every(value => typeof value === 'number' || typeof value === 'string')
            || latitude === '' || longitude === ''
        ) return false;
        const lat = Number(latitude);
        const lon = Number(longitude);
        return Number.isFinite(lat) && Math.abs(lat) <= 90
            && Number.isFinite(lon) && Math.abs(lon) <= 180;
    }

    function ajouterLieu(ligne, latitude, longitude) {
        if (!coordonneesValides(latitude, longitude)) return;
        const lat = Number(latitude);
        const lon = Number(longitude);

        const cle = [lat, lon].join(',');
        if (!lieux.has(cle)) {
            const marqueur = L.marker([lat, lon], { icon: iconePoint(0) });
            lieux.set(cle, { marqueur, lignes: [] });
        }
        lieux.get(cle).lignes.push(ligne);
    }

    const requetesCoordonnees = new Map();
    let fileRequetesCoordonnees = Promise.resolve();
    let derniereRequeteCoordonnees = 0;

    function demanderCoordonnees(url) {
        const requete = fileRequetesCoordonnees.then(async () => {
            const attente = Math.max(0, 1100 - (Date.now() - derniereRequeteCoordonnees));
            if (attente) await new Promise(resolve => setTimeout(resolve, attente));
            derniereRequeteCoordonnees = Date.now();

            const reponse = await fetch(url, { headers: { Accept: 'application/json' } });
            if (!reponse.ok) throw new Error('Réponse API invalide (' + reponse.status + ')');

            const coordonnees = await reponse.json();
            if (!coordonneesValides(coordonnees.latitude, coordonnees.longitude)) {
                throw new Error('Coordonnées API invalides');
            }
            return coordonnees;
        });
        fileRequetesCoordonnees = requete.then(() => undefined, () => undefined);
        return requete;
    }

    async function chargerCoordonnees(ligne) {
        if (coordonneesValides(ligne.dataset.latitude, ligne.dataset.longitude)) {
            ajouterLieu(ligne, ligne.dataset.latitude, ligne.dataset.longitude);
            actualiserPoints();
            espacerPoints();
            return;
        }

        let requete = requetesCoordonnees.get(ligne.dataset.lieuId);
        if (!requete) {
            requete = demanderCoordonnees(ligne.dataset.coordonneesUrl);
            requetesCoordonnees.set(ligne.dataset.lieuId, requete);
        }

        try {
            const { latitude, longitude } = await requete;
            ligne.dataset.latitude = latitude;
            ligne.dataset.longitude = longitude;
        } catch (erreur) {
            console.error('Échec du chargement des coordonnées du lieu ' + ligne.dataset.lieuId, erreur);
        }

        ajouterLieu(ligne, ligne.dataset.latitude, ligne.dataset.longitude);
        actualiserPoints();
        espacerPoints();
    }

    function iconePoint(decalage) {
        return L.divIcon({
            className: 'lh-carte-point',
            iconSize: [24, 30],
            iconAnchor: [12 - decalage, 30],
            popupAnchor: [decalage, -28],
        });
    }

    // Décaler uniquement les icônes qui se recouvrent au zoom courant.
    function espacerPoints() {
        const positions = [];
        for (const lieu of lieux.values()) {
            const { marqueur } = lieu;
            if (!carte.hasLayer(marqueur)) continue;
            const { x, y } = carte.latLngToLayerPoint(marqueur.getLatLng());
            let decalage = 0;
            while (positions.some(p => Math.abs(p.x - x - decalage) < 28 && Math.abs(p.y - y) < 30)) {
                decalage = decalage > 0 ? -decalage : 28 - decalage;
            }
            positions.push({ x: x + decalage, y });
            if (decalage !== (lieu.decalage ?? 0)) {
                marqueur.setIcon(iconePoint(decalage));
                lieu.decalage = decalage;
                marqueur.getElement().setAttribute('aria-label', lieu.libelle);
            }
        }
    }

    carte.on('zoomend', espacerPoints);

    function actualiserPoints() {
        for (const lieu of lieux.values()) {
            const { marqueur, lignes } = lieu;
            const visibles = lignes.filter(ligne => !ligne.hidden);
            if (lieu.visibles?.length === visibles.length && visibles.every((ligne, i) => ligne === lieu.visibles[i])) {
                continue;
            }
            lieu.visibles = visibles;
            if (!visibles.length) {
                marqueur.remove();
                continue;
            }

            const noms = visibles.map(ligne => ligne.querySelector('h3').textContent.trim());
            const contenu = document.createElement('div');
            contenu.className = 'lh-apercus-carte';
            for (const ligne of visibles) contenu.append(creerApercu(ligne));
            contenu.append(visibles[0].dataset.adresse);
            if (marqueur.getPopup()) {
                marqueur.setPopupContent(contenu);
            } else {
                marqueur.bindPopup(contenu, {
                    autoPanPaddingTopLeft: [12, 68],
                    autoPanPaddingBottomRight: [12, 24],
                    maxWidth: 210,
                });
            }
            marqueur.addTo(carte);
            lieu.libelle = noms.join(', ');
            marqueur.getElement().setAttribute('aria-label', lieu.libelle);
        }
    }

    function actualiserResultats() {
        const mots = normaliser(champ.value).split(' ');
        const parametres = new URLSearchParams(new FormData(filtres));
        const categories = parametres.getAll('categorie[]').map(normaliser);
        if (!minimum.validity.valid || !maximum.validity.valid) return;
        if (!minimum.value) parametres.delete('prix_min');
        if (!maximum.value) parametres.delete('prix_max');
        const prixActif = minimum.value !== '' || maximum.value !== '';
        const prixMin = minimum.valueAsNumber || 0;
        const prixMax = maximum.value === '' ? Infinity : maximum.valueAsNumber;
        const acces = parametres.getAll('accessibilite[]');
        const nombre = categories.length + Number(prixActif) + acces.length;
        document.querySelector('#nombre-filtres').textContent = nombre ? ' (' + nombre + ')' : '';

        let total = 0;
        for (const activite of activites) {
            const visible = mots.every(mot => activite.texte.includes(mot))
                && (!categories.length || categories.some(c => activite.categories.includes(c)))
                && (!prixActif || (activite.prix !== null && activite.prix >= prixMin && activite.prix <= prixMax))
                && acces.every(critere => activite.acces.includes(critere));
            activite.ligne.hidden = !visible;
            if (visible) total++;
        }

        actualiserPoints();
        espacerPoints();
        compteur.textContent = total + (total > 1 ? ' résultats' : ' résultat');
        aucunResultat.hidden = total !== 0;
        if (champ.value.trim()) parametres.set('q', champ.value.trim());
        const url = new URL(location.href);
        url.search = parametres.toString();
        if (url.href !== location.href) history.replaceState(history.state, '', url);
    }

    champ.addEventListener('input', actualiserResultats);
    filtres.addEventListener('input', actualiserResultats);
    for (const formulaire of [filtres, recherche]) {
        formulaire.addEventListener('submit', evenement => {
            evenement.preventDefault();
            actualiserResultats();
            if (matchMedia('(max-width: 991.98px)').matches) {
                document.querySelector('.lh-carte-proximite').scrollIntoView();
            }
        });
    }

    filtres.addEventListener('reset', evenement => {
        // La carte efface aussi les critères présents à l’ouverture de l’URL.
        evenement.preventDefault();
        for (const caseFiltre of cases) caseFiltre.checked = false;
        champ.value = minimum.value = maximum.value = '';
        minimum.dispatchEvent(new Event('input', { bubbles: true }));
    });
    actualiserResultats();
    Promise.all(activites.map(({ ligne }) => chargerCoordonnees(ligne))).then(actualiserResultats);

    const agrandir = document.querySelector('[data-carte="agrandir"]');
    const reduire = document.querySelector('[data-carte="reduire"]');
    const recentrer = document.querySelector('[data-carte="recentrer"]');

    agrandir.addEventListener('click', () => carte.zoomIn());
    reduire.addEventListener('click', () => carte.zoomOut());
    recentrer.addEventListener('click', () => carte.setView(centreHavre, zoomInitial));

    function actualiserCommandes() {
        agrandir.disabled = carte.getZoom() >= carte.getMaxZoom();
        reduire.disabled = carte.getZoom() <= carte.getMinZoom();
    }

    carte.on('zoomend', actualiserCommandes);
    actualiserCommandes();
})();
