<?php

use CodeIgniter\Router\RouteCollection;

/**
 * Routes du site LeHavre & Moi (cahier des charges, « Routes et contrôle d'accès »).
 *
 * @var RouteCollection $routes
 */

// ---------------------------------------------------------------------------
// Visiteur (public)
// ---------------------------------------------------------------------------
$routes->get('/', 'Home::index');
$routes->get('carte', 'Home::carte');
$routes->get('recherche', 'Home::recherche');
$routes->get('contact', 'Home::contact');
$routes->get('a-propos', 'Home::aPropos');
$routes->get('mentions-legales', 'Home::mentionsLegales');
$routes->get('accessibilite', 'Home::accessibilite');
$routes->get('confidentialite', 'Home::confidentialite');
$routes->get('composants', 'Home::composants'); // page de test de la charte graphique (TEMPORAIRE)

$routes->get('activites', 'Activites::index');
$routes->get('api/activites/(:num)/coordonnees', 'Activites::coordonnees/$1');
$routes->get('activites/(:num)', 'Activites::show/$1');
$routes->post('activites/(:num)/commPost', 'Activites::ajoutCommentaire/$1');
$routes->post('activites/(:num)/avis/(:num)/supprimer', 'Activites::supprimerCommentaire/$1/$2', ['filter' => 'connecte']);
$routes->get('evenements', 'Evenements::index');
$routes->get('api/evenements/(:num)/coordonnees', 'Evenements::coordonnees/$1');
$routes->get('evenements/(:num)', 'Evenements::show/$1');
$routes->post('evenements/(:num)/commPost', 'Evenements::ajoutCommentaire/$1');
$routes->post('evenements/(:num)/avis/(:num)/supprimer', 'Evenements::supprimerCommentaire/$1/$2', ['filter' => 'connecte']);
$routes->get('bons-plans', 'BonsPlans::index');
$routes->get('bons-plans/(:num)', 'BonsPlans::show/$1');
$routes->post('bons-plans/(:num)/commPost', 'BonsPlans::ajoutCommentaire/$1');
$routes->post('bons-plans/(:num)/avis/(:num)/supprimer', 'BonsPlans::supprimerCommentaire/$1/$2', ['filter' => 'connecte']);

$routes->get('connexion', 'Authentification::afficherConnexion');
$routes->get('inscription', 'Authentification::afficherInscription');
$routes->get('mot-de-passe-oublie', 'Authentification::afficherMotDePasseOublie');
$routes->get('reinitialiser-mot-de-passe/(:segment)', 'Authentification::afficherReinitialisationMotDePasse/$1'); // lien reçu par e-mail

// ---------------------------------------------------------------------------
// Étudiant connecté
// ---------------------------------------------------------------------------
// Filtre « connecte » : renvoie vers /connexion si l'utilisateur n'est pas connecté
$routes->group('compte', ['filter' => 'connecte'], static function ($routes) {
    $routes->get('/', 'Compte::index');
    $routes->get('favoris', 'Compte::favoris');
    $routes->post('favoris/ajouter/(:segment)/(:num)', 'Favoris::ajouter/$1/$2');
    $routes->post('favoris/retirer/(:segment)/(:num)', 'Favoris::retirer/$1/$2');
    $routes->get('propositions', 'Compte::propositions');
    $routes->post('profil', 'Compte::modifierProfil');
    $routes->post('mot-de-passe', 'Compte::modifierMotDePasse');
    $routes->post('supprimer', 'Compte::supprimer');
});
$routes->get('communaute', 'Communaute::index');
$routes->get('forum', 'Communaute::forum');

// ---------------------------------------------------------------------------
// Administrateur
// ---------------------------------------------------------------------------
$routes->get('admin/connexion', 'Admin::connexion');
// Filtre « admin » : réservé aux comptes administrateur (connexion requise, sinon retour à l'accueil)
$routes->group('admin', ['filter' => 'admin'], static function ($routes) {
    $routes->get('/', 'Admin::tableauDeBord');
    $routes->get('propositions', 'Admin::propositions');
    $routes->get('contenus', 'Admin::contenus');
    $routes->get('moderation', 'Admin::moderation');
    $routes->get('utilisateurs', 'Admin::utilisateurs');
    $routes->get('messages', 'Admin::messages');
});


// ---------------------------------------------------------------------------
// Controleurs
// ---------------------------------------------------------------------------
$routes->post('auth/connexion', 'Authentification::traiterConnexion');
$routes->post('auth/inscription', 'Authentification::traiterInscription');
$routes->get('auth/verifier-adresse/(:segment)', 'Authentification::verifierAdresseEmail/$1');
$routes->post('auth/motdepasseoublie', 'Authentification::traiterMotDePasseOublie');
$routes->post('auth/reinitialiser-mot-de-passe', 'Authentification::traiterReinitialisationMotDePasse');
$routes->post('auth/deconnexion', 'Authentification::traiterDeconnexion');
