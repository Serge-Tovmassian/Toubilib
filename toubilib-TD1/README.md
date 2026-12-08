# TD1 — Utiliser l'ORM Doctrine

Solution autonome du TD, avec uniquement Doctrine ORM, quatre entités, leurs repositories DQL et la base PostgreSQL issue des données Toubilib du dépôt parent.

## Lancer la base et le projet

Depuis ce dossier :

```sh
docker compose up -d --build
docker compose run --rm php php bin/td.php ex1
docker compose run --rm php php bin/td.php ex2
docker compose run --rm php php bin/td.php ex3
```

La base de démonstration utilise le port `5544` et n'interfère pas avec la base du projet principal. Les scripts d'initialisation Docker s'exécutent au premier démarrage du volume.

## Contenu

- `src/Entity` : les quatre entités métier, sans mapping embarqué.
- `config/doctrine` : mappings Doctrine XML (`.orm.xml`) et associations entre entités.
- `src/Repository` : requêtes de sélection et méthodes DQL pour les exercices 2 et 3.
- `bin/td.php` : exécute les manipulations de l'exercice 1 et affiche les résultats des trois exercices.
- `sql` : schéma minimal et données fournies avec Toubilib.

Les dates de l'exercice 3 utilisent les rendez-vous du jeu de données (décembre 2025). L'exercice 1 crée le praticien, le modifie, puis le supprime à chaque exécution.
