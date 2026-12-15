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
$routes->get('composants', 'Home::composants'); // page de test de la charte graphique (TEMPORAIRE)

$routes->get('activites', 'Activites::index');
$routes->get('activites/(:num)', 'Activites::show/$1');
$routes->get('evenements', 'Evenements::index');
$routes->get('evenements/(:num)', 'Evenements::show/$1');
$routes->get('bons-plans', 'BonsPlans::index');
$routes->get('bons-plans/(:num)', 'BonsPlans::show/$1');

$routes->get('connexion', 'Authentification::connexion');
$routes->get('inscription', 'Authentification::inscription');
$routes->get('mot-de-passe-oublie', 'Authentification::motDePasseOublie');
$routes->get('reinitialiser-mot-de-passe/(:segment)', 'Authentification::reinitialiserMotDePasse/$1'); // lien reçu par e-mail

// ---------------------------------------------------------------------------
// Étudiant connecté
// ---------------------------------------------------------------------------
$routes->get('compte', 'Compte::index');
$routes->get('compte/favoris', 'Compte::favoris');
$routes->get('compte/propositions', 'Compte::propositions');
$routes->get('communaute', 'Communaute::index');
$routes->get('forum', 'Communaute::forum');

// ---------------------------------------------------------------------------
// Administrateur
// ---------------------------------------------------------------------------
$routes->get('admin/connexion', 'Admin::connexion');
$routes->get('admin', 'Admin::tableauDeBord');
$routes->get('admin/propositions', 'Admin::propositions');
$routes->get('admin/contenus', 'Admin::contenus');
$routes->get('admin/moderation', 'Admin::moderation');
$routes->get('admin/utilisateurs', 'Admin::utilisateurs');
$routes->get('admin/messages', 'Admin::messages');


// ---------------------------------------------------------------------------
// Controleurs
// ---------------------------------------------------------------------------
$routes->post('auth/connexion', 'Auth::connexion');
$routes->post('auth/motdepasseoublie', 'Auth::motdepasseoublie');
$routes->post('auth/deconnexion', 'Auth::deconnexion');
