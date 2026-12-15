<?php

use CodeIgniter\Router\RouteCollection;

/** @var RouteCollection $routes */
$routes->get('/', 'Accueil::index');

// Authentification
$routes->get('auth/connexion', 'Auth::index');
$routes->post('auth/connexion', 'Auth::connexion');
$routes->get('auth/motdepasseoublie', 'Auth::motdepasseoublie');
$routes->post('auth/motdepasseoublie', 'Auth::motdepasseoublie');
$routes->get('auth/deconnexion', 'Auth::deconnexion');