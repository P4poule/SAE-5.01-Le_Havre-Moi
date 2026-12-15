document.querySelectorAll('.lh-auth form').forEach((formulaire) => {
    const confirmation = formulaire.elements.confirmation;
    const message = formulaire.querySelector('[role="status"]');

    formulaire.addEventListener('input', () => {
        message.textContent = '';
        if (confirmation) {
            const identiques = confirmation.value === formulaire.elements.mot_de_passe.value;
            confirmation.setCustomValidity(identiques ? '' : 'Les mots de passe ne correspondent pas.');
        }
    });

    formulaire.addEventListener('submit', (evenement) => {
        const estActionAuthentification = formulaire.action.includes('/auth/connexion')
            || formulaire.action.includes('/auth/motdepasseoublie');

        if (!estActionAuthentification) {
            return;
        }

        evenement.preventDefault();
        fetch(formulaire.action, {
            method: 'POST',
            body: new FormData(formulaire),
            headers: {'X-Requested-With': 'XMLHttpRequest'}
        })
        .then(async (reponse) => {
            const donnees = await reponse.json();
            message.textContent = donnees.message || '';
            if (reponse.ok && formulaire.action.endsWith('/auth/connexion')) {
                window.location.href = '/';
            }
        })
        .catch(() => {
            message.textContent = 'Une erreur est survenue.';
        });
    });
});
