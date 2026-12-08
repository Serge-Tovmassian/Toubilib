<?php
declare(strict_types=1);

require dirname(__DIR__) . '/vendor/autoload.php';

use MongoDB\Client;

$client = new Client(getenv('MONGODB_URI') ?: 'mongodb://127.0.0.1:27018');
$db = $client->selectDatabase('chopizza');
$produits = $db->selectCollection('produits');
$recettes = $db->selectCollection('recettes');

function afficher(string $titre, mixed $resultat): void
{
    echo "\n--- {$titre} ---\n";
    foreach ($resultat as $document) {
        echo json_encode($document, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) . "\n";
    }
}

afficher('1. Produits (numéro, catégorie, libellé)', $produits->find([], ['projection' => ['_id' => 0, 'numero' => 1, 'categorie' => 1, 'libelle' => 1]]));
afficher('2. Produit 6', $produits->find(['numero' => 6], ['projection' => ['_id' => 0, 'numero' => 1, 'libelle' => 1, 'categorie' => 1, 'description' => 1, 'tarifs' => 1]]));
afficher('3. Tarif normal <= 3', $produits->find(['tarifs' => ['$elemMatch' => ['taille' => 'normale', 'prix' => ['$lte' => 3]]]], ['projection' => ['_id' => 0]]));
afficher('4. Produits liés à quatre recettes', $produits->aggregate([
    ['$lookup' => ['from' => 'recettes', 'localField' => 'numero', 'foreignField' => 'produits', 'as' => 'recettes']],
    ['$match' => ['$expr' => ['$eq' => [['$size' => '$recettes'], 4]]]],
    ['$project' => ['_id' => 0, 'numero' => 1, 'libelle' => 1, 'nombre_recettes' => ['$size' => '$recettes']]],
]));
$recettes6 = $recettes->find(['produits' => 6], ['projection' => ['_id' => 0, 'nom' => 1, 'difficulte' => 1]]);
afficher('5. Recettes du produit 6', $recettes6);

function produitParTaille(MongoDB\Collection $produits, int $numero, string $taille): ?array
{
    $produit = $produits->findOne(['numero' => $numero]);
    if ($produit === null) {
        return null;
    }
    foreach ($produit['tarifs'] as $tarif) {
        if ($tarif['taille'] === $taille) {
            return ['numero' => $produit['numero'], 'libelle' => $produit['libelle'], 'categorie' => $produit['categorie'], 'taille' => $taille, 'tarif' => $tarif['prix']];
        }
    }
    return null;
}

echo "\n--- 6. Produit 6 en taille grande (JSON) ---\n";
echo json_encode(produitParTaille($produits, 6, 'grande'), JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE) . "\n";
