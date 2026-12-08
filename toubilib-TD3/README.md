# TD3 — CMS headless Directus

## Démarrer Directus

Depuis ce dossier, lancer `docker compose up -d`, puis ouvrir <http://localhost:8055>. Le compte local initial est `admin@example.com` / `directus-local`. Après le premier démarrage, créer le modèle, les données et les droits des TD3/TD4 :

```powershell
powershell -ExecutionPolicy Bypass -File .\configure.ps1
powershell -ExecutionPolicy Bypass -File .\seed.ps1
powershell -ExecutionPolicy Bypass -File .\security.ps1
```

## Modèle à créer dans le backoffice

Le script `configure.ps1` crée les cinq collections métier, la collection de jonction, les champs et les relations. Les identifiants sont auto-incrémentés en entier dans ce jeu de TD. Les relations many-to-one sont des champs nommés `specialite_id` et `structure_id` sur `praticien`. L’association entre `specialite` et `motif_visite` est many-to-many, exposée côté spécialité sous le champ inverse `motifs_visite`.

| Collection | Champs métier |
|---|---|
| `specialite` | `libelle` (string), `description` (text), `motifs_visite` (M2M) |
| `structure` | `nom` (string), `adresse` (text), `ville` (string), `code_postal` (string), `telephone` (string), `praticiens` (inverse M2O) |
| `praticien` | `nom`, `prenom`, `rpps_id`, `titre`, `ville`, `email`, `telephone` (string), `organisation`, `accepte_nouveau_patient` (boolean), `specialite_id` (M2O), `structure_id` (M2O) |
| `motif_visite` | `libelle` (string) |
| `moyen_paiement` | `libelle` (string) |

Pour les deux relations M2O, le champ inverse `praticiens` est créé dans les collections `specialite` et `structure`. L’association M2M utilise la collection de jonction `specialite_motif_visite`.

## Données

Le script `seed.ps1` insère des données de démonstration dans l’ordre requis, notamment une spécialité d’ID `2`, des structures à `Paris` et `Bourdon-les-Bains`, une ville contenant `sur`, des praticiens, des motifs et des moyens de paiement. `security.ps1` crée aussi la policy, le rôle et les deux comptes demandés au TD4; il donne la lecture publique aux collections REST du TD3, mais pas à `motif_visite` ni `moyen_paiement`.

Dans **Settings → Access Control**, autoriser temporairement la lecture Public sur ces collections afin d’exécuter les requêtes REST. Le TD4 retire ensuite l’accès public à `motif_visite` et `moyen_paiement`.

## Exercices REST

Les sept requêtes sont dans [`requests/`](requests/) et utilisent `http://localhost:8055`. Elles couvrent la liste des praticiens, la spécialité d’ID 2 (complète puis avec son seul libellé), un praticien avec son libellé de spécialité, les structures avec leurs praticiens et spécialités, puis les structures dont la ville contient `sur`.
