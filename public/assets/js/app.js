// Scripts communs du site LeHavre & Moi

// Bouton favori des cartes activité : bascule l'état visuel (à brancher sur une route AJAX plus tard).
document.addEventListener('click', (event) => {
    const button = event.target.closest('[data-lh-favorite]');
    if (!button) return;

    const pressed = button.getAttribute('aria-pressed') === 'true';
    button.setAttribute('aria-pressed', String(!pressed));
    button.setAttribute('aria-label', pressed ? 'Ajouter aux favoris' : 'Retirer des favoris');
});

// Message de confirmation (partials/message_flash) : se ferme tout seul après 6 secondes.
document.querySelectorAll('.lh-flash .alert').forEach((alerte) => {
    setTimeout(() => bootstrap.Alert.getOrCreateInstance(alerte).close(), 6000);
});
