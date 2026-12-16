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

    function tranchePrix(valeur) {
        if (valeur === '') return '';
        const prix = Number(valeur);
        if (prix === 0) return 'gratuit';
        if (prix < 5) return 'moins-5';
        return prix <= 15 ? '5-15' : 'plus-15';
    }

    // Préparer les valeurs une seule fois, sans requête réseau à chaque lettre.
    const activites = Array.from(document.querySelectorAll('#resultats-carte li'), ligne => {
        const { categories, prix, transport, pmr } = ligne.dataset;
        const acces = normaliser(transport.replace(/tramway/gi, 'tram')).split(' ');
        if (pmr === '1') acces.push('pmr');
        return {
            ligne,
            texte: normaliser([ligne.querySelector('h3').textContent, categories, ligne.dataset.adresse].join(' ')),
            categories: categories.split('|').map(normaliser),
            prix: tranchePrix(prix),
            acces,
        };
    });

    function actualiserResultats() {
        const mots = normaliser(champ.value).split(' ');
        const parametres = new URLSearchParams(new FormData(filtres));
        const categories = parametres.getAll('categorie[]').map(normaliser);
        const prix = parametres.getAll('prix[]');
        const acces = parametres.getAll('accessibilite[]');
        const nombre = categories.length + prix.length + acces.length;
        document.querySelector('#nombre-filtres').textContent = nombre ? ' (' + nombre + ')' : '';

        let total = 0;
        for (const activite of activites) {
            const visible = mots.every(mot => activite.texte.includes(mot))
                && (!categories.length || categories.some(c => activite.categories.includes(c)))
                && (!prix.length || prix.includes(activite.prix))
                && acces.every(critere => activite.acces.includes(critere));
            activite.ligne.hidden = !visible;
            if (visible) total++;
        }

        compteur.textContent = total + (total > 1 ? ' résultats' : ' résultat');
        aucunResultat.hidden = total !== 0;
        if (champ.value.trim()) parametres.set('q', champ.value.trim());
        const url = new URL(location.href);
        url.search = parametres.toString();
        if (url.href !== location.href) history.replaceState(history.state, '', url);
    }

    champ.addEventListener('input', actualiserResultats);
    filtres.addEventListener('change', actualiserResultats);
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
        // Le reset natif rétablirait les cases cochées à l’ouverture de l’URL.
        evenement.preventDefault();
        for (const caseFiltre of cases) caseFiltre.checked = false;
        champ.value = '';
        actualiserResultats();
    });
    actualiserResultats();

    const centreHavre = [49.4944, 0.1079];
    const zoomInitial = 13;
    const carte = L.map('carte', { zoomControl: false }).setView(centreHavre, zoomInitial);

    L.tileLayer('https://tile.openstreetmap.org/{z}/{x}/{y}.png', {
        maxZoom: 19,
        attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a>',
    }).addTo(carte);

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
