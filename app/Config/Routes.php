<?php

use CodeIgniter\Router\RouteCollection;

/** @var RouteCollection $routes */
$routes->get('/', 'Home::index');
$routes->get('connexion', 'Authentification::connexion');
$routes->get('inscription', 'Authentification::inscription');
$routes->get('mot-de-passe-oublie', 'Authentification::motDePasseOublie');
