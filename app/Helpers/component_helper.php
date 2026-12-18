<?php

/**
 * Helpers pour les composants d'interface réutilisables (app/Views/components).
 *
 * Exemple : <?= component('bouton', ['label' => 'Voir plus', 'href' => site_url('activites')]) ?>
 */

if (! function_exists('component')) {
    /**
     * Rend un composant de app/Views/components avec ses paramètres.
     * Les variables ne « fuient » pas d'un composant à l'autre (saveData = false).
     */
    function component(string $name, array $data = []): string
    {
        // Les boutons réservés deviennent des boutons natifs désactivés, sans URL.
        if (in_array($name, ['bouton', 'bouton_icone'], true) && ! empty($data['reserve']) && session('connecte') !== true) {
            $data['href'] = null;
            $data['attrs']['data-reserve'] = true;
            $data['attrs']['disabled'] = true;
            $data['attrs']['title'] = 'Connexion requise';
        }

        return view('components/' . $name, $data, ['saveData' => false]);
    }
}

/** Un lien réservé reste visible sans destination pour les visiteurs. */
function lh_lien(string $url, bool $reserve = false): string
{
    if ($reserve && session('connecte') !== true) {
        return lh_attrs(['role' => 'link', 'aria-disabled' => 'true', 'title' => 'Connexion requise']);
    }

    return lh_attrs(['href' => $url]);
}

if (! function_exists('icon_url')) {
    /**
     * URL d'une icône de la maquette, ex. icon_url('interface/pin') -> /assets/img/icons/interface/pin.svg
     */
    function icon_url(string $name): string
    {
        return base_url('assets/img/icons/' . $name . '.svg');
    }
}

if (! function_exists('lh_attrs')) {
    /**
     * Transforme un tableau en attributs HTML échappés : ['id' => 'x', 'disabled' => true].
     */
    function lh_attrs(array $attrs): string
    {
        $html = '';

        foreach ($attrs as $key => $value) {
            if ($value === null || $value === false) {
                continue;
            }
            $html .= $value === true ? ' ' . esc($key, 'attr') : ' ' . esc($key, 'attr') . '="' . esc((string) $value, 'attr') . '"';
        }

        return $html;
    }
}
