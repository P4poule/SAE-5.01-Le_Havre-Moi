<?php

namespace App\Controllers;

/**
 * Catalogue des activités : liste filtrable (/activites?categorie=nature&prix=gratuit) et fiche détaillée.
 */
class Activites extends BaseController
{
    public function index(): string
    {
        return $this->page('activites/index', 'Activités', 'activites');
    }

    public function show(int $id): string
    {
        return $this->page('activites/show', 'Activité', 'activites', ['id' => $id]);
    }
}
