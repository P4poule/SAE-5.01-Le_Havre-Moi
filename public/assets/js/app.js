// Scripts communs du site LeHavre & Moi

// Bouton favori des cartes activité : bascule l'état visuel (à brancher sur une route AJAX plus tard).
document.addEventListener('click', (event) => {
    const button = event.target.closest('[data-lh-favorite]');
    if (!button) return;

    const pressed = button.getAttribute('aria-pressed') === 'true';
    button.setAttribute('aria-pressed', String(!pressed));
    button.setAttribute('aria-label', pressed ? 'Ajouter aux favoris' : 'Retirer des favoris');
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
