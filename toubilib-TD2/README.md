# TD2 — MongoDB

Solution autonome du TD MongoDB : import des collections `produits` et `recettes`, requêtes mongosh, exemples PHP et mini-catalogue avec ajout de produit.

L’archive de données `chopizza` mentionnée dans le sujet n’est pas présente dans le dépôt. `data/` contient donc un petit jeu de démonstration compatible avec les questions, avec ses recettes liées aux produits par leurs numéros.

## Démarrer

Depuis ce dossier :

```sh
docker compose up -d --build
docker compose exec php composer install
docker compose exec php php src/exercices.php
```

Les données sont importées automatiquement au démarrage du conteneur MongoDB. L’application est disponible sur <http://localhost:8082>.

## Contenu

- `data/produits.json`, `data/recettes.json` : jeu de démonstration JSON.
- `mongo/init/` : import automatique des deux collections.
- `app/src/exercices.php` : requêtes PHP du TD.
- `app/public/index.php` : navigation par catégorie et formulaire d’ajout.
- `requêtes-mongosh.md` : requêtes des exercices shell.
