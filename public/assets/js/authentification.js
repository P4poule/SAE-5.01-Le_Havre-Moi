// Formulaires d'authentification (connexion, inscription, mot de passe oublié…) envoyés en AJAX.
//
// Réponse JSON attendue du back-end :
//   { message: '…', errors: { nom_du_champ: 'message' }, redirect: '/url' }
//  - errors   : affichés sous les champs correspondants (sinon dans la zone [role="status"])
//  - redirect : ou data-redirection sur le <form>, page ouverte après un succès
//  - data-succes="id" sur le <form> : bloc affiché à la place du formulaire après un succès (ex. inscription)
//  - data-erreurs-de="champ" sur un champ visible : y affiche les erreurs d'un champ caché (ex. courriel → identifiant)

// Retire l'erreur affichée sous un champ.
function effacerErreur(champ) {
    if (!champ || !champ.classList) return;
    champ.classList.remove('is-invalid');
    champ.removeAttribute('aria-invalid');
    const erreur = document.getElementById(`${champ.id}-error`);
    if (erreur) erreur.remove();
    const decrit = (champ.getAttribute('aria-describedby') || '').split(' ').filter((id) => id && id !== `${champ.id}-error`);
    if (decrit.length) champ.setAttribute('aria-describedby', decrit.join(' '));
    else champ.removeAttribute('aria-describedby');
}

// Affiche un message d'erreur sous un champ, comme le composant formulaire/champ côté serveur.
function afficherErreur(champ, texte) {
    effacerErreur(champ);
    champ.classList.add('is-invalid');
    champ.setAttribute('aria-invalid', 'true');

    const erreur = document.createElement('div');
    erreur.className = 'invalid-feedback d-block';
    erreur.id = `${champ.id}-error`;
    erreur.textContent = texte;
    (champ.closest('.lh-password, .input-group, .form-check') || champ).after(erreur);
    champ.setAttribute('aria-describedby', `${erreur.id} ${champ.getAttribute('aria-describedby') || ''}`.trim());
}

document.querySelectorAll('.lh-auth form').forEach((formulaire) => {
    const confirmation = formulaire.elements.confirmation;
    const message = formulaire.querySelector('[role="status"]');

    formulaire.addEventListener('input', (evenement) => {
        message.textContent = '';
        effacerErreur(evenement.target);
        if (confirmation) {
            const identiques = confirmation.value === formulaire.elements.mot_de_passe.value;
            confirmation.setCustomValidity(identiques ? '' : 'Les mots de passe ne correspondent pas.');
            if (evenement.target === formulaire.elements.mot_de_passe) effacerErreur(confirmation);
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
        formulaire.querySelectorAll('.is-invalid').forEach(effacerErreur);

        try {
            const reponse = await fetch(formulaire.action, {
                method: 'POST',
                body: new FormData(formulaire),
                headers: { 'X-Requested-With': 'XMLHttpRequest', Accept: 'application/json' },
            });
            const donnees = await reponse.json().catch(() => ({}));

            if (reponse.ok) {
                const redirection = donnees.redirect || formulaire.dataset.redirection;
                if (redirection) {
                    window.location.href = redirection;
                    return;
                }

                const succes = formulaire.dataset.succes && document.getElementById(formulaire.dataset.succes);
                if (succes) {
                    const texte = succes.querySelector('[data-message]');
                    if (texte && donnees.message) texte.textContent = donnees.message;
                    formulaire.hidden = true;
                    succes.hidden = false;
                    succes.focus();
                    return;
                }
            }

            // Erreurs par champ ; celles qui ne correspondent à aucun champ vont dans la zone de statut
            const autres = [];
            Object.entries(donnees.errors || {}).forEach(([nom, texte]) => {
                const champ = formulaire.querySelector(`[data-erreurs-de="${nom}"]`) || formulaire.elements[nom];
                if (champ && champ.id) afficherErreur(champ, texte);
                else autres.push(texte);
            });
            const premierChamp = formulaire.querySelector('.is-invalid');
            if (premierChamp) premierChamp.focus();

            message.textContent = autres[0]
                || (premierChamp ? '' : donnees.message)
                || (premierChamp ? '' : 'Une erreur est survenue, réessaie plus tard.');
        } catch {
            message.textContent = 'Impossible de joindre le serveur, vérifie ta connexion.';
        }
        bouton.disabled = false;
    });
});
