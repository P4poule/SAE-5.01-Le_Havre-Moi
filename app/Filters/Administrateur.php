<?php

namespace App\Filters;

use App\Models\UtilisateurModele;
use CodeIgniter\Filters\FilterInterface;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;

/**
 * Filtre administrateur : réserve l'espace d'administration aux comptes « administrateur ».
 * - Non connecté : renvoie vers la connexion, puis vers la page demandée.
 * - Connecté sans être administrateur : renvoie vers l'accueil avec un message.
 * Le rôle est relu en base à chaque requête : un compte rétrogradé perd l'accès tout de suite.
 */
class Administrateur implements FilterInterface
{
    public function before(RequestInterface $request, $arguments = null)
    {
        if (session('connecte') !== true) {
            $retour = '/' . ltrim($request->getUri()->getRoutePath(), '/');

            return redirect()->to(site_url('connexion') . '?retour=' . rawurlencode($retour));
        }

        $utilisateur = (new UtilisateurModele())->find((int) session('user_id'));
        $role        = $utilisateur['niv_autor'] ?? null;
        session()->set('user_role', $role); // garde la navbar à jour

        if ($role === 'administrateur') {
            return null;
        }

        return redirect()->to(site_url('/'))->with('message', 'Cette page est réservée aux administrateurs.');
    }

    public function after(RequestInterface $request, ResponseInterface $response, $arguments = null)
    {
        return null;
    }
}
