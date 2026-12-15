<?php

namespace App\Controllers;

/**
 * Événements étudiants du Havre : liste et fiche détaillée.
 */
class Evenements extends BaseController
{
    public function index(): string
    {
        return $this->page('evenements/index', 'Événements', 'evenements');
    }

    public function show(int $id): string
    {
        return $this->page('evenements/show', 'Événement', 'evenements', ['id' => $id]);
    }
}
