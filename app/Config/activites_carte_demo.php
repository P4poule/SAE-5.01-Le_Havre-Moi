<?php

// Aperçu sans base configurée. Les associations de catégories et d'accès sont simulées.
return [
    [
        'nom' => 'Visite du MuMa', 'prix' => 7, 'categories' => ['Culture'],
        'text_horaire' => 'Mardi au dimanche, 11h-18h', 'acces_transport' => 'Bus', 'acces_pmr' => true,
    ],
    [
        'nom' => 'Balade sur la plage', 'prix' => 0, 'categories' => ['Nature'],
        'text_horaire' => 'Tous les jours', 'acces_transport' => 'Tram et bus',
    ],
    [
        'nom' => 'Visite des Jardins suspendus', 'prix' => 0, 'categories' => ['Nature'],
        'text_horaire' => 'Tous les jours, 10h-18h', 'acces_transport' => 'Bus',
    ],
    [
        'nom' => 'Cours de paddle', 'prix' => 25, 'categories' => ['Sport'],
        'text_horaire' => 'Mercredi et samedi, 14h', 'acces_transport' => 'Tram',
    ],
    [
        'nom' => 'Visite de l’église Saint-Joseph', 'prix' => 0, 'categories' => ['Culture'],
        'text_horaire' => 'Mercredi au dimanche, 14h-17h', 'acces_pmr' => true,
    ],
];
