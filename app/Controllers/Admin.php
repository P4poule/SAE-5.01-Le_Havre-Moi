<?php

namespace App\Controllers;

/**
 * Espace d'administration.
 * Chaque onglet correspond à une méthode ; $adminTab indique l'onglet actif (partials/admin_onglets).
 */
class Admin extends BaseController
{
    public function connexion(): string
    {
        return $this->page('admin/connexion', 'Connexion administrateur');
    }

    public function tableauDeBord(): string
    {
        return $this->onglet('tableau_de_bord', 'Tableau de bord');
    }

    public function propositions(): string
    {
        return $this->onglet('propositions', 'Propositions');
    }

    public function contenus(): string
    {
        return $this->onglet('contenus', 'Gestion du contenu');
    }

    public function moderation(): string
    {
        return $this->onglet('moderation', 'Modération');
    }

    public function utilisateurs(): string
    {
        return $this->onglet('utilisateurs', 'Utilisateurs');
    }

    public function messages(): string
    {
        return $this->onglet('messages', 'Messages de contact');
    }

    private function onglet(string $tab, string $title): string
    {
        return $this->page('admin/' . $tab, $title . ' - Admin', null, ['adminTab' => $tab]);
    }
}
