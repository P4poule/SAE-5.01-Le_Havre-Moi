(() => {
    const grille = document.querySelector('.activites-grille');
    const filtres = document.querySelector('.carte-filtres');
    const recherche = document.querySelector('.activites-recherche');
    const champ = recherche.elements.q;
    const tri = document.querySelector('#tri-activites');
    const pages = document.querySelector('.activites-pages');
    const parPage = 6;
    const cases = [...filtres.querySelectorAll('input[type="checkbox"]')];

    function normaliser(texte) {
        return texte.toLowerCase().normalize('NFD').replace(/\p{M}/gu, '')
            .replace(/[^a-z0-9]+/g, ' ').trim();
    }

    const activites = [...grille.children].map(element => {
        const { prix, categories, transport, pmr, note } = element.dataset;
        const nom = element.querySelector('h3').textContent;
        const adresse = element.querySelector('.lh-card-meta')?.textContent ?? '';
        const acces = normaliser(transport.replace(/tramway/gi, 'tram')).split(' ');
        if (pmr === '1') acces.push('pmr');
        return {
            element, nom, acces, prix: Number(prix), note: Number(note),
            texte: normaliser([nom, adresse, categories].join(' ')),
            categories: categories.split('|').map(normaliser),
            tranche: Number(prix) === 0 ? 'gratuit' : prix < 5 ? 'moins-5' : prix <= 15 ? '5-15' : 'plus-15',
        };
    });
    const tris = {
        popularite: (a, b) => b.note - a.note,
        prix: (a, b) => a.prix - b.prix,
        nom: (a, b) => a.nom.localeCompare(b.nom, 'fr'),
    };

    function afficher(page = 1) {
        const params = new URLSearchParams(new FormData(filtres));
        const categories = params.getAll('categorie[]');
        const prix = params.getAll('prix[]');
        const acces = params.getAll('accessibilite[]');
        const mots = normaliser(champ.value).split(' ');
        const selection = cases.filter(c => c.checked).map(c => c.labels[0].textContent.trim());
        const resultats = activites.filter(a =>
            mots.every(mot => a.texte.includes(mot))
            && (!categories.length || categories.some(c => a.categories.includes(c)))
            && (!prix.length || prix.includes(a.tranche))
            && acces.every(critere => a.acces.includes(critere))
        ).sort(tris[tri.value]);

        const total = resultats.length;
        const nombrePages = Math.ceil(total / parPage);
        if (!Number.isInteger(page) || page < 1 || page > nombrePages) page = 1;
        const debut = (page - 1) * parPage;
        grille.replaceChildren(...resultats.slice(debut, debut + parPage).map(a => a.element));
        document.querySelector('#compteur-activites').textContent = total + (total > 1 ? ' résultats' : ' résultat');
        document.querySelector('#aucun-resultat').hidden = total !== 0;
        document.querySelector('#criteres-actifs').textContent = selection.length ? ' · ' + selection.join(', ') : '';
        document.querySelector('#nombre-filtres').textContent = selection.length ? ' (' + selection.length + ')' : '';

        pages.replaceChildren();
        for (let i = 1; nombrePages > 1 && i <= nombrePages; i++) {
            const bouton = document.createElement('button');
            bouton.textContent = i;
            bouton.className = 'btn btn-sm ' + (i === page ? 'btn-primary' : 'btn-outline-primary');
            bouton.setAttribute('aria-label', 'Page ' + i);
            if (i === page) bouton.setAttribute('aria-current', 'page');
            bouton.addEventListener('click', () => {
                afficher(i);
                document.querySelector('#activites-resultats').scrollIntoView();
                pages.querySelector('[aria-current]').focus({ preventScroll: true });
            });
            pages.append(bouton);
        }

        if (champ.value.trim()) params.set('q', champ.value.trim());
        if (tri.selectedIndex) params.set('tri', tri.value);
        if (page > 1) params.set('page', page);
        const url = new URL(location.href);
        url.search = params.toString();
        if (url.href !== location.href) history.replaceState(history.state, '', url);
    }

    const initial = new URLSearchParams(location.search);
    champ.value = initial.get('q') ?? '';
    for (const caseFiltre of cases) {
        const nom = caseFiltre.name;
        caseFiltre.checked = initial.getAll(nom).includes(caseFiltre.value)
            || initial.getAll(nom.slice(0, -2)).includes(caseFiltre.value);
    }
    if (Object.hasOwn(tris, initial.get('tri'))) tri.value = initial.get('tri');
    afficher(Number(initial.get('page')));

    champ.addEventListener('input', () => afficher());
    tri.addEventListener('change', () => afficher());
    filtres.addEventListener('change', () => afficher());
    for (const formulaire of [filtres, recherche]) {
        formulaire.addEventListener('submit', event => {
            event.preventDefault();
            afficher();
            if (matchMedia('(max-width: 991.98px)').matches) {
                document.querySelector('#activites-resultats').scrollIntoView();
            }
        });
    }
    filtres.addEventListener('reset', event => {
        event.preventDefault();
        for (const caseFiltre of cases) caseFiltre.checked = false;
        champ.value = '';
        tri.selectedIndex = 0;
        afficher();
    });
})();
