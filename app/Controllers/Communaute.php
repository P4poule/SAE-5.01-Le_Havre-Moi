<?php

namespace App\Controllers;

/**
 * Espace communautaire : activités proposées par les étudiants et forum.
 */
class Communaute extends BaseController
{
    public function index(): string
    {
        return $this->page('communaute/index', 'Communauté', 'communaute');
    }

    public function forum(): string
    {
        return $this->page('communaute/forum', 'Forum', 'communaute');
    }
}
