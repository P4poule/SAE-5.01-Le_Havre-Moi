document.querySelectorAll('.authentification form').forEach((formulaire) => {
    const confirmation = formulaire.elements.confirmation;
    const message = formulaire.querySelector('[role="status"]');

    formulaire.addEventListener('input', () => {
        message.textContent = '';
        if (confirmation) {
            const identiques = confirmation.value === formulaire.elements.mot_de_passe.value;
            confirmation.setCustomValidity(identiques ? '' : 'Les mots de passe ne correspondent pas.');
        }
    });

    // En attendant les routes POST du back-end, aucune donnée ne quitte la page.
    formulaire.addEventListener('submit', (evenement) => {
        evenement.preventDefault();
        message.textContent = 'Aperçu de l’interface : le service n’est pas encore raccordé. Aucune donnée envoyée.';
    });
});
