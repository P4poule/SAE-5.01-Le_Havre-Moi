<?php

// Compléments visuels temporaires pour les cinq activités de la carte.
$illustrations = [
    'Visite du MuMa' => ['museum', '2 boulevard Clemenceau', 4.7],
    'Balade sur la plage' => ['beach', 'Boulevard Clemenceau', 4.6],
    'Visite des Jardins suspendus' => ['jardins', 'Rue du Fort', 4.7],
    'Cours de paddle' => ['paddle', 'Boulevard Clemenceau', null],
    'Visite de l’église Saint-Joseph' => ['saint-joseph', '130 boulevard François 1er', 4.8],
];

$catalogue = [];
foreach (require APPPATH . 'Config/activites_carte_demo.php' as $index => $lieu) {
    [$image, $adresse, $note] = $illustrations[$lieu['nom']] ?? ['beach', '', null];
    $catalogue[$index + 1] = $lieu + [
        'adresse' => $adresse,
        'image' => base_url("assets/img/photos/$image.svg"),
        'note' => $note,
        'tarif' => $lieu['prix'] == 0 ? 'Gratuit' : $lieu['prix'] . ' €',
    ];
}
return $catalogue;
