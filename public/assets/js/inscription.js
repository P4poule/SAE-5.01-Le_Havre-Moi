// Inscription en deux étapes : prénom + nom, puis adresse prenom.nom@etu.univ-lehavre.fr pré-remplie et modifiable.
// Les champs cachés pseudo (« Prénom Nom ») et courriel (adresse complète) sont ceux lus par le back-end.
// L'envoi est fait par assets/js/authentification.js.

const DOMAINE = '@etu.univ-lehavre.fr';

// « Jean Pierre », « Le Gall » → « jean-pierre », « le-gall »
function versIdentifiant(texte) {
    return texte
        .normalize('NFD')
        .replace(/[̀-ͯ]/g, '')
        .toLowerCase()
        .replace(/['’]/g, '')
        .replace(/[^a-z0-9]+/g, '-')
        .replace(/^-+|-+$/g, '');
}

const formulaire = document.querySelector('form[data-succes="inscription-succes"]');

if (formulaire) {
    const { prenom, nom, identifiant, pseudo, courriel } = formulaire.elements;
    const continuer = document.getElementById('inscription-continuer');
    const etape2 = document.getElementById('inscription-etape-2');
    // Devient vrai dès que l'étudiant modifie lui-même l'adresse ; s'il la vide, elle se remplit de nouveau
    let saisieManuelle = false;

    function synchroniser() {
        pseudo.value = `${prenom.value.trim()} ${nom.value.trim()}`.trim();
        if (!saisieManuelle) {
            identifiant.value = [versIdentifiant(prenom.value), versIdentifiant(nom.value)].filter(Boolean).join('.');
        }
        courriel.value = identifiant.value.trim() ? identifiant.value.trim() + DOMAINE : '';
    }

    function passerEtape2() {
        if (!prenom.reportValidity() || !nom.reportValidity()) return;
        synchroniser();
        continuer.hidden = true;
        etape2.hidden = false;
        identifiant.focus();
    }

    continuer.addEventListener('click', passerEtape2);

    // Entrée pendant l'étape 1 : passe à l'étape 2 au lieu d'envoyer
    [prenom, nom].forEach((champ) => champ.addEventListener('keydown', (evenement) => {
        if (evenement.key === 'Enter' && etape2.hidden) {
            evenement.preventDefault();
            passerEtape2();
        }
    }));

    formulaire.addEventListener('input', (evenement) => {
        if (evenement.target === identifiant) saisieManuelle = identifiant.value.trim() !== '';
        synchroniser();
    });
}

// « J'accepte » dans la fenêtre de la politique de confidentialité : coche la case du formulaire.
document.querySelector('[data-accepter-conditions]')?.addEventListener('click', () => {
    const conditions = document.querySelector('input[name="conditions"]');
    conditions.checked = true;
    conditions.dispatchEvent(new Event('input', { bubbles: true })); // efface l'erreur éventuelle
});
