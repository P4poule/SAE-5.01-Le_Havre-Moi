<?php

/**
 * Helpers d'affichage des fiches (activités, événements, bons plans).
 */

if (! function_exists('lien_externe')) {
    /** Garde un lien uniquement s'il est en http(s). */
    function lien_externe(?string $lien): ?string
    {
        return preg_match('#^https?://[^/]#i', (string) $lien) === 1 ? $lien : null;
    }
}

if (! function_exists('lien_maps')) {
    /** Recherche Google Maps de l'adresse, ou null si elle n'est pas renseignée. */
    function lien_maps(?string $adresse): ?string
    {
        $adresse = trim((string) $adresse);

        return $adresse !== '' ? 'https://www.google.com/maps/search/?api=1&query=' . rawurlencode($adresse) : null;
    }
}

if (! function_exists('est_vrai')) {
    /** Booléen de la base, renvoyé sous la forme « t » par PostgreSQL. */
    function est_vrai(mixed $valeur): bool
    {
        return in_array($valeur, [true, 1, '1', 't', 'true'], true);
    }
}
