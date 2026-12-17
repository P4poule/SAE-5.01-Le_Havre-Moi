# Favoris : ce qui manque côté back-end

Le front de la page **Mon espace › Mes favoris** (`/compte/favoris`) est branché sur la base : liste réelle et retrait / remise en favori enregistrés.

Fichiers front concernés :

- `app/Views/pages/compte/favoris.php` : la page
- `app/Views/components/carte_favori.php` : une carte de favori
- `app/Views/partials/compte_menu.php` : menu latéral de Mon espace
- `public/assets/js/favoris.js` : filtre par type, retrait et remise en favori
- `public/assets/css/favoris.css`

## 1. Liste des favoris (fait)

`Compte::favoris()` passe `$favoris` à la vue via `App\Services\FavorisService::pourUtilisateur()` : activités (`ActiviteModele::pourCatalogue`), événements (type, date, lieu) et bons plans validés de l'utilisateur connecté, au format du composant `carte_favori`.

## 2. Routes d'ajout et de retrait (existantes, à sécuriser)

Les routes du contrôleur `Favoris` existent déjà et le front s'en sert :

```
GET compte/favoris/ajouter/{Type}/{id_utilisateur}/{id}    Type : Activite | Evenement | BonPlan
GET compte/favoris/retirer/{Type}/{id_utilisateur}/{id}
```

Sur la page, un favori retiré reste affiché (grisé, cœur vide) pour rattraper un clic par erreur : un second clic appelle `ajouter`. Le front considère qu'il y a une erreur sur un statut non 2xx ou sur une redirection vers `/connexion`.

À corriger côté back-end :

- **Identifiant utilisateur dans l'URL** : n'importe quel compte connecté peut modifier les favoris d'un autre en changeant l'id. Utiliser `session('user_id')` et retirer ce segment de la route (le front n'aura qu'à ne plus l'envoyer).
- **GET pour une modification** : un simple lien ou une image sur une autre page peut ajouter ou retirer un favori à l'insu de l'utilisateur. Passer en `POST` avec le jeton CSRF.
- **Réponse** : toujours une redirection, même pour un type invalide (le front croit alors que ça a marché). Pour une requête AJAX, répondre en JSON avec un vrai statut (400 type invalide, 404 élément inexistant).
- **Élément inexistant** : l'id n'est pas vérifié avant l'insertion (erreur de clé étrangère si l'élément n'existe pas).

## 3. Ajouter / retirer depuis les fiches (cœur des cartes)

Le cœur des cartes activité (`components/carte_activite.php`, `data-lh-favorite`) ne fait aujourd'hui que changer d'aspect (`public/assets/js/app.js`). Il manque :

- appeler les routes de la section 2 dans `app.js`, avec `type` et `id` sur le bouton (ex. `data-type`, `data-id`) ;
- le paramètre `favorite` (déjà en favori) passé à `carte_activite` par les contrôleurs, pour afficher le cœur plein ;
- un visiteur non connecté : renvoyer vers `/connexion` (réponse 401 + redirection côté JS).

## 4. Autres manques repérés

- **Mes discussions** : pas de page dédiée, le lien du menu pointe pour l'instant vers `/forum`.
- **Compte::propositions()** : la vue `compte/propositions.php` est vide.
