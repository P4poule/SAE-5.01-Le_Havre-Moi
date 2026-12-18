<?php
/**
 * Politique de confidentialité, partagée entre la page /confidentialite (avec sommaire)
 * et la fenêtre ouverte depuis le formulaire d'inscription.
 *
 * @var bool   $sommaire Affiche le sommaire (défaut true)
 * @var string $niveau   'h2' (page, défaut) | 'h3' (fenêtre modale)
 */
$sections = [
    ['id' => 'responsable', 'title' => 'Qui est responsable de tes données ?', 'html' => '<p>LeHavre &amp; Moi est un projet étudiant de la SAE 5.01 (IUT du Havre, rue Boris Vian, 76600 Le Havre). L’équipe du projet est responsable du traitement de tes données.</p>'],
    ['id' => 'donnees', 'title' => 'Quelles données sont collectées ?', 'html' => '<ul>'
        . '<li><strong>Compte</strong> : prénom et nom, adresse e-mail universitaire, mot de passe (chiffré, jamais lisible par l’équipe), date d’inscription.</li>'
        . '<li><strong>Utilisation du site</strong> : tes favoris, tes publications, tes avis et tes messages sur le forum.</li>'
        . '<li><strong>Contact</strong> : les messages que tu envoies via la page Contact.</li></ul>'],
    ['id' => 'finalites', 'title' => 'À quoi servent-elles ?', 'html' => '<p>Uniquement au fonctionnement du site : te connecter, vérifier que tu es étudiant, enregistrer tes favoris, afficher tes contributions et répondre à tes messages. Aucune donnée n’est vendue, ni utilisée à des fins publicitaires.</p>'],
    ['id' => 'visibilite', 'title' => 'Qui peut les voir ?', 'html' => '<p>Ton nom court (ex. « Sarah M. ») apparaît à côté de tes publications et de tes avis. Le reste n’est accessible qu’aux administrateurs du site. Rien n’est transmis à des tiers.</p>'],
    ['id' => 'conservation', 'title' => 'Combien de temps sont-elles conservées ?', 'html' => '<p>Tant que ton compte existe. Quand tu supprimes ton compte, tes données personnelles, tes favoris et tes contributions sont effacés.</p>'],
    ['id' => 'droits', 'title' => 'Quels sont tes droits ?', 'html' => '<p>Conformément au RGPD, tu peux consulter, corriger ou supprimer tes données à tout moment depuis <a' . lh_lien(site_url('compte'), true) . '>Mon espace</a>, ou nous écrire via la page <a' . lh_lien(site_url('contact'), true) . '>Contact</a>. Tu peux aussi adresser une réclamation à la <abbr title="Commission nationale de l’informatique et des libertés">CNIL</abbr>.</p>'],
    ['id' => 'cookies', 'title' => 'Cookies', 'html' => '<p>Le site n’utilise qu’un cookie technique de session, nécessaire pour rester connecté. Aucun cookie publicitaire ni de mesure d’audience n’est déposé.</p>'],
];
?>
<?= view('partials/texte_legal', ['sections' => $sections, 'sommaire' => $sommaire ?? true, 'niveau' => $niveau ?? 'h2'], ['saveData' => false]) ?>
