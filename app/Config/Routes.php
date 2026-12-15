<?php

use CodeIgniter\Router\RouteCollection;

/** @var RouteCollection $routes */
$routes->get('/', 'Accueil::index');

$routes->post('auth/connexion', 'Auth::connexion');
$routes->post('auth/motdepasseoublie', 'Auth::motdepasseoublie');
$routes->post('auth/deconnexion', 'Auth::deconnexion');