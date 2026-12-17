// Mon espace – Mes favoris : filtre par type, retrait et remise en favori.
//
// Le cœur bascule l'état de la carte sans la faire disparaître (un clic par erreur se rattrape) :
//  - cœur plein → retire : POST data-retirer (type, id, jeton CSRF), la carte reste affichée, grisée ;
//  - cœur vide → remet en favori : POST data-ajouter.
// Réponse attendue : 2xx. Toute erreur rétablit l'état précédent et affiche un message.
// Les cartes retirées disparaissent au prochain chargement de la page.
// Avec data-demonstration (exemples de la maquette), rien n'est envoyé au serveur.

const section = document.getElementById('favoris');

if (section) {
    const grille = document.getElementById('favoris-grille');
    const total = document.getElementById('favoris-total');
    const erreur = document.getElementById('favoris-erreur');
    const libelles = { activite: 'Activités', evenement: 'Événements', bon_plan: 'Bons plans' };
    const csrf = document.querySelector('input[name^="csrf"]');

    const typeChoisi = () => section.querySelector('input[name="type-favori"]:checked').value;
    const cartes = () => [...grille.querySelectorAll('.lh-favori')];
    const estFavori = (carte) => !carte.classList.contains('lh-favori-retire');

    // Compteurs (favoris encore actifs), filtre des cartes et encarts « aucun favori » (type sans aucune carte)
    function rafraichir() {
        const type = typeChoisi();
        const favoris = { activite: 0, evenement: 0, bon_plan: 0 };
        const affichees = { activite: 0, evenement: 0, bon_plan: 0 };
        cartes().forEach((carte) => {
            affichees[carte.dataset.type]++;
            if (estFavori(carte)) favoris[carte.dataset.type]++;
            carte.hidden = type !== 'tout' && carte.dataset.type !== type;
        });

        const somme = Object.values(favoris).reduce((a, b) => a + b, 0);
        const cartesTotal = Object.values(affichees).reduce((a, b) => a + b, 0);
        total.textContent = `${somme} élément${somme > 1 ? 's' : ''} enregistré${somme > 1 ? 's' : ''}`;
        section.querySelector('label[for="favoris-tout"]').lastChild.textContent = `Tout (${somme})`;
        Object.entries(libelles).forEach(([cle, libelle]) => {
            section.querySelector(`label[for="favoris-${cle}"]`).lastChild.textContent = `${libelle} (${favoris[cle]})`;
            section.querySelector(`[data-vide="${cle}"]`).hidden = type !== cle || affichees[cle] > 0;
        });
        section.querySelector('[data-vide="tout"]').hidden = type !== 'tout' || cartesTotal > 0;
    }

    function appliquerEtat(carte, favori) {
        const coeur = carte.querySelector('[data-favori-retirer]');
        const nom = carte.querySelector('.lh-favori-titre').textContent;
        carte.classList.toggle('lh-favori-retire', !favori);
        coeur.setAttribute('aria-pressed', String(favori));
        coeur.setAttribute('aria-label', favori ? `Retirer ${nom} des favoris` : `Remettre ${nom} en favori`);
    }

    async function envoyer(url, carte) {
        const donnees = new FormData();
        donnees.append('type', carte.dataset.type);
        donnees.append('id', carte.dataset.id);
        if (csrf) donnees.append(csrf.name, csrf.value);

        const reponse = await fetch(url, {
            method: 'POST',
            body: donnees,
            headers: { 'X-Requested-With': 'XMLHttpRequest', Accept: 'application/json' },
        });
        if (!reponse.ok) throw new Error(String(reponse.status));
    }

    section.addEventListener('change', (evenement) => {
        if (evenement.target.name === 'type-favori') rafraichir();
    });

    section.addEventListener('click', async (evenement) => {
        const coeur = evenement.target.closest('[data-favori-retirer]');
        if (!coeur || coeur.disabled) return;

        const carte = coeur.closest('.lh-favori');
        const etaitFavori = estFavori(carte);
        erreur.hidden = true;
        appliquerEtat(carte, !etaitFavori);
        rafraichir();

        if (section.hasAttribute('data-demonstration')) return;

        coeur.disabled = true;
        try {
            await envoyer(etaitFavori ? section.dataset.retirer : section.dataset.ajouter, carte);
        } catch {
            appliquerEtat(carte, etaitFavori);
            rafraichir();
            erreur.textContent = etaitFavori
                ? 'Impossible de retirer ce favori pour le moment. Réessaie plus tard.'
                : 'Impossible de remettre ce favori pour le moment. Réessaie plus tard.';
            erreur.hidden = false;
        } finally {
            coeur.disabled = false;
        }
    });

    rafraichir();
}
