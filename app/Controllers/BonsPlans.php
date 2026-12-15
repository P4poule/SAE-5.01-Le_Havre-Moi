<?php

namespace App\Controllers;

/**
 * Bons plans : offres, réductions et activités gratuites pour les étudiants.
 */
class BonsPlans extends BaseController
{
    public function index(): string
    {
        return $this->page('bons_plans/index', 'Bons plans', 'bons-plans');
    }

    public function show(int $id): string
    {
        return $this->page('bons_plans/show', 'Bon plan', 'bons-plans', ['id' => $id]);
    }
}
