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

    formulaire.addEventListener('submit', async (evenement) => {
        evenement.preventDefault();

        // Formulaires sans route POST côté back-end : aucune donnée ne quitte la page.
        if (!formulaire.hasAttribute('action')) {
            message.textContent = 'test';
            return;
        }

        const bouton = formulaire.querySelector('[type="submit"]');
        bouton.disabled = true;
        message.textContent = '';

        try {
            const reponse = await fetch(formulaire.action, {
                method: 'POST',
                body: new FormData(formulaire),
                headers: { 'X-Requested-With': 'XMLHttpRequest', Accept: 'application/json' },
            });
            const donnees = await reponse.json().catch(() => ({}));

            if (reponse.ok && formulaire.dataset.redirection) {
                window.location.href = formulaire.dataset.redirection;
                return;
            }
            message.textContent = donnees.message || 'Une erreur est survenue, réessaie plus tard.';
        } catch {
            message.textContent = 'Impossible de joindre le serveur, vérifie ta connexion.';
        }
        bouton.disabled = false;
    });
});
