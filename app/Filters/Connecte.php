<?php

namespace App\Filters;

use CodeIgniter\Filters\FilterInterface;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;

/**
 * Filtre authentification : renvoie vers la page de connexion si l'utilisateur n'est pas connecté.
 * La page demandée est passée en paramètre « retour » pour y revenir après la connexion.
 */
class Connecte implements FilterInterface
{
    public function before(RequestInterface $request, $arguments = null)
    {
        if (session('connecte') === true) {
            return null;
        }

        // Chemin de la route sans « index.php » (ex. /compte/favoris) ; un envoi de formulaire revient sur la page.
        $route  = $request->getMethod() === 'GET' ? $request->getUri()->getRoutePath() : 'compte';
        $retour = '/' . ltrim($route, '/');

        return redirect()->to(site_url('connexion') . '?retour=' . rawurlencode($retour));
    }

    public function after(RequestInterface $request, ResponseInterface $response, $arguments = null)
    {
        return null;
    }
}
