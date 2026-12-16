(() => {
    const grille = document.querySelector('.activites-grille');
    const filtres = document.querySelector('.lh-carte-filtres');
    const recherche = document.querySelector('.activites-recherche');
    const champ = recherche.elements.q;
    const minimum = filtres.elements.prix_min;
    const maximum = filtres.elements.prix_max;
    const euros = new Intl.NumberFormat('fr-FR', { style: 'currency', currency: 'EUR', minimumFractionDigits: 0 });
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
        if (!minimum.validity.valid || !maximum.validity.valid) return;
        if (!minimum.value) params.delete('prix_min');
        if (!maximum.value) params.delete('prix_max');
        const bas = minimum.valueAsNumber || 0;
        const haut = maximum.value === '' ? Infinity : maximum.valueAsNumber;
        const acces = params.getAll('accessibilite[]');
        const mots = normaliser(champ.value).split(' ');
        const selection = cases.filter(c => c.checked).map(c => c.labels[0].textContent.trim());
        if (haut === 0) selection.push('Gratuit');
        else if (maximum.value && minimum.value) selection.push(euros.format(bas) + ' – ' + euros.format(haut));
        else if (maximum.value) selection.push('Jusqu’à ' + euros.format(haut));
        else if (minimum.value) selection.push('À partir de ' + euros.format(bas));

        const resultats = activites.filter(a =>
            mots.every(mot => a.texte.includes(mot))
            && (!categories.length || categories.some(c => a.categories.includes(c)))
            && a.prix >= bas && a.prix <= haut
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
    for (const borne of [minimum, maximum]) {
        borne.value = initial.get(borne.name) ?? '';
        if (!borne.validity.valid) borne.value = '';
    }
    minimum.dispatchEvent(new Event('input', { bubbles: true }));
    if (Object.hasOwn(tris, initial.get('tri'))) tri.value = initial.get('tri');
    afficher(Number(initial.get('page')));

    champ.addEventListener('input', () => afficher());
    tri.addEventListener('change', () => afficher());
    filtres.addEventListener('input', () => afficher());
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
        champ.value = minimum.value = maximum.value = '';
        tri.selectedIndex = 0;
        minimum.dispatchEvent(new Event('input', { bubbles: true }));
    });
})();
