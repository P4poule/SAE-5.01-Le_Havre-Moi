// Scripts communs du site LeHavre & Moi

// Bouton favori des cartes activité : bascule l'état visuel (à brancher sur une route AJAX plus tard).
document.addEventListener('click', (event) => {
    const button = event.target.closest('[data-lh-favorite]');
    if (!button) return;

    const pressed = button.getAttribute('aria-pressed') === 'true';
    button.setAttribute('aria-pressed', String(!pressed));
    button.setAttribute('aria-label', pressed ? 'Ajouter aux favoris' : 'Retirer des favoris');
});

// Chaque fourchette possède ses propres champs et ses propres limites.
document.querySelectorAll('.lh-fourchette-prix').forEach(groupe => {
    const [minimum, maximum] = groupe.querySelectorAll('input[type="number"]');
    const echelle = groupe.querySelector('.lh-echelle-prix');
    const [debut, fin] = echelle.querySelectorAll('input');
    const erreurPrix = groupe.querySelector('[role="alert"]');
    const plafondInitial = Number(groupe.dataset.plafond);
    let plafond = plafondInitial;

    function synchroniserPrix() {
        const bas = minimum.valueAsNumber || 0;
        const haut = maximum.value === '' ? Infinity : maximum.valueAsNumber;
        erreurPrix.hidden = bas <= haut;
        maximum.setCustomValidity(erreurPrix.hidden ? '' : erreurPrix.textContent);
        if (!minimum.validity.valid || !maximum.validity.valid) return;

        if (!minimum.value && !maximum.value) plafond = plafondInitial;
        plafond = Math.max(plafond, Math.ceil(Math.max(bas, maximum.valueAsNumber || 0) / 10) * 10);
        minimum.placeholder = '0';
        maximum.placeholder = String(plafond);
        debut.max = fin.max = plafond;
        debut.value = bas;
        fin.value = Math.min(haut, plafond);
        echelle.style.setProperty('--debut', debut.valueAsNumber / plafond);
        echelle.style.setProperty('--fin', fin.valueAsNumber / plafond);
    }

    debut.addEventListener('input', () => {
        minimum.value = Math.min(debut.valueAsNumber, fin.valueAsNumber);
    });
    fin.addEventListener('input', () => {
        maximum.value = Math.max(fin.valueAsNumber, debut.valueAsNumber);
    });
    groupe.addEventListener('input', synchroniserPrix);
    groupe.form?.addEventListener('reset', evenement => {
        // Attendre que le navigateur ait restauré les valeurs initiales.
        setTimeout(() => {
            if (evenement.defaultPrevented) return;
            plafond = plafondInitial;
            synchroniserPrix();
        }, 0);
    });
    synchroniserPrix();
});

// Champ mot de passe (formulaire/champ) : le bouton œil affiche ou masque le texte saisi.
document.addEventListener('click', (event) => {
    const button = event.target.closest('[data-lh-password-toggle]');
    if (!button) return;

    const input = document.getElementById(button.getAttribute('aria-controls'));
    const visible = input.type === 'password';
    input.type = visible ? 'text' : 'password';
    button.setAttribute('aria-pressed', String(visible));
    button.setAttribute('aria-label', visible ? 'Masquer le mot de passe' : 'Afficher le mot de passe');
    button.querySelector('i').className = visible ? 'bi bi-eye-slash' : 'bi bi-eye';
});

// Message de confirmation (partials/message_flash) : se ferme tout seul après 6 secondes.
document.querySelectorAll('.lh-flash .alert').forEach((alerte) => {
    setTimeout(() => bootstrap.Alert.getOrCreateInstance(alerte).close(), 6000);
});

// Sommaire des pages légales (partials/texte_legal) : surligne la section en cours de lecture.
if (document.getElementById('sommaire')) {
    new bootstrap.ScrollSpy(document.body, { target: '#sommaire', rootMargin: '0px 0px -60%' });
}
