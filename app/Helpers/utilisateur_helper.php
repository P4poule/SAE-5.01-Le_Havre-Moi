<?php

/**
 * Helpers d'affichage liés à l'utilisateur connecté.
 */

if (! function_exists('nom_court')) {
    /**
     * Prénom suivi de l'initiale du nom : « Camille Dupont » -> « Camille D. ».
     */
    function nom_court(string $nom): string
    {
        $mots = preg_split('/\s+/u', trim($nom), -1, PREG_SPLIT_NO_EMPTY);

        if (count($mots) < 2) {
            return $mots[0] ?? '';
        }

        return $mots[0] . ' ' . mb_strtoupper(mb_substr(end($mots), 0, 1)) . '.';
    }
}

if (! function_exists('initiales')) {
    /**
     * Initiales affichées dans l'avatar : « Camille Dupont » -> « CD ».
     */
    function initiales(string $nom): string
    {
        $mots = preg_split('/[\s.\-]+/u', trim($nom), -1, PREG_SPLIT_NO_EMPTY);

        if ($mots === []) {
            return '?';
        }
        if (count($mots) === 1) {
            return mb_strtoupper(mb_substr($mots[0], 0, 2));
        }

        return mb_strtoupper(mb_substr($mots[0], 0, 1) . mb_substr(end($mots), 0, 1));
    }
}

if (! function_exists('retour_valide')) {
    /**
     * Garde une adresse de retour uniquement si c'est un chemin interne (« /compte »),
     * pour éviter une redirection vers un autre site.
     */
    function retour_valide(?string $retour): ?string
    {
        if ($retour === null || ! preg_match('#^/(?![/\\\\])[^\s]*$#', $retour)) {
            return null;
        }

        return $retour;
    }
}
