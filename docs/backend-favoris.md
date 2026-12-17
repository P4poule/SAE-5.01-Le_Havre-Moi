# Favoris : ce qui manque côté back-end

Le front de la page **Mon espace › Mes favoris** (`/compte/favoris`) est prêt. Tant que le back-end n’est pas branché, la page affiche des **exemples tirés de la maquette** et le cœur n’envoie rien.

Fichiers front concernés :

- `app/Views/pages/compte/favoris.php` : la page
- `app/Views/components/carte_favori.php` : une carte de favori
- `app/Views/partials/compte_menu.php` : menu latéral de Mon espace
- `public/assets/js/favoris.js` : filtre par type, retrait et remise en favori
- `public/assets/css/favoris.css`

## 1. Fournir la liste des favoris à la vue

`Compte::favoris()` doit passer `$favoris` à la vue. Dès que la variable existe (même vide), les exemples disparaissent et le retrait envoie les requêtes.

Tables : `favori_activite`, `favori_evenement`, `favori_bon_plan` (clé `id_utilisateur` + id de l'élément), filtrées sur `session('user_id')`, avec une jointure vers l'élément (et `lieu` pour l'adresse).

Format attendu, une entrée par favori (paramètres du composant `carte_favori`) :

```php
[
    'type'     => 'activite',            // 'activite' | 'evenement' | 'bon_plan'
    'id'       => 3,                     // id_activite / id_evenement / id_bon_plan
    'name'     => 'Jardins suspendus',   // « name », pas « title »
    'image'    => 'https://…',           // URL complète (illustration par défaut si vide)
    'category' => 'Nature',              // ou null
    'href'     => site_url('activites/3'),
    'infos'    => [                      // lignes d'info : [icône, texte]
        ['interface/pin', 'Rue du Fort'],
        ['interface/clock', '10h30 – 18h'],   // activité : horaires ; événement : ['categories/cal', '14 novembre · 19h']
        ['categories/euro', 'Gratuit'],       // tarif
    ],
]
```

Pour les activités, `ActiviteModele::pourCatalogue($ids)` renvoie déjà nom, image, catégories, adresse, horaires et tarif.

## 2. Routes pour retirer et remettre un favori

```
POST compte/favoris/retirer      (dans le groupe « compte », filtre « connecte »)
POST compte/favoris/ajouter      (idem)
```

- Champs envoyés : `type` (`activite` | `evenement` | `bon_plan`), `id`, jeton CSRF.
- En-têtes : `X-Requested-With: XMLHttpRequest`, `Accept: application/json`.
- `retirer` : supprimer la ligne de la table du `type`, pour `session('user_id')` uniquement. `ajouter` : l’insérer (sans erreur si elle existe déjà).
- Réponse : **2xx** si c’est fait (JSON facultatif). Toute autre réponse (400 type inconnu, 401 session expirée, 404…) rétablit l’état précédent de la carte avec un message d’erreur.
- Sur cette page, un favori retiré reste affiché (grisé, cœur vide) pour rattraper un clic par erreur : un second clic appelle `ajouter`. Il disparaît au rechargement, puisque `$favoris` ne le contient plus.

## 3. Ajouter / retirer depuis les fiches (cœur des cartes)

Le cœur des cartes activité (`components/carte_activite.php`, `data-lh-favorite`) ne fait aujourd'hui que changer d'aspect (`public/assets/js/app.js`). Il manque :

- réutiliser les routes `ajouter` et `retirer` ci-dessus ;
- l'appel à ces routes dans `app.js`, avec `type` et `id` sur le bouton (ex. `data-type`, `data-id`) ;
- le paramètre `favorite` (déjà en favori) passé à `carte_activite` par les contrôleurs, pour afficher le cœur plein ;
- un visiteur non connecté : renvoyer vers `/connexion` (réponse 401 + redirection côté JS).

## 4. Autres manques repérés

- **Mes discussions** : pas de page dédiée, le lien du menu pointe pour l'instant vers `/forum`.
- **Compte::propositions()** : la vue `compte/propositions.php` est vide.
