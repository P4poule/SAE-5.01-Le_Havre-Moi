// Mon espace : vérification du nouveau mot de passe et confirmation de suppression du compte.

const formulaireMdp = document.querySelector('.lh-form-mdp');
if (formulaireMdp) {
    const { mot_de_passe: nouveau, confirmation } = formulaireMdp.elements;
    formulaireMdp.addEventListener('input', () => {
        confirmation.setCustomValidity(confirmation.value === nouveau.value ? '' : 'Les mots de passe ne correspondent pas.');
    });
}

// Rouvre la fenêtre de suppression si le mot de passe saisi était incorrect
const modalSuppression = document.getElementById('modal-suppression');
if (modalSuppression && modalSuppression.hasAttribute('data-ouvrir')) {
    bootstrap.Modal.getOrCreateInstance(modalSuppression).show();
}
