<?php
declare(strict_types=1);

require dirname(__DIR__) . '/vendor/autoload.php';

use MongoDB\Client;

$client = new Client(getenv('MONGODB_URI') ?: 'mongodb://mongo:27017');
$produits = $client->selectDatabase('chopizza')->selectCollection('produits');
$erreur = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $libelle = trim((string) ($_POST['libelle'] ?? ''));
    $categorie = trim((string) ($_POST['categorie'] ?? ''));
    $description = trim((string) ($_POST['description'] ?? ''));
    $tarifs = [];
    foreach (['normale', 'grande'] as $taille) {
        if (($_POST['taille_' . $taille] ?? '') === $taille) {
            $prixTaille = filter_var($_POST['prix_' . $taille] ?? null, FILTER_VALIDATE_FLOAT);
            if ($prixTaille === false || $prixTaille < 0) {
                $erreur = 'Indiquez un prix positif pour chaque taille choisie.';
                break;
            }
            $tarifs[] = ['taille' => $taille, 'prix' => $prixTaille];
        }
    }

    if ($erreur !== null) {
        // Le formulaire contient un prix invalide pour l'une des tailles choisies.
    } elseif ($libelle === '' || $categorie === '' || $description === '' || $tarifs === []) {
        $erreur = 'Complétez tous les champs et sélectionnez au moins une taille avec son prix.';
    } else {
        $dernier = $produits->findOne([], ['sort' => ['numero' => -1], 'projection' => ['numero' => 1]]);
        $numero = (int) ($dernier['numero'] ?? 0) + 1;
        $produits->insertOne([
            'numero' => $numero,
            'categorie' => $categorie,
            'libelle' => $libelle,
            'description' => $description,
            'image' => '',
            'tarifs' => $tarifs,
        ]);
        header('Location: /?categorie=' . rawurlencode($categorie));
        exit;
    }
}

$categories = $produits->distinct('categorie');
$categorieChoisie = (string) ($_GET['categorie'] ?? ($categories[0] ?? ''));
$liste = $produits->find(['categorie' => $categorieChoisie], ['sort' => ['numero' => 1]]);
$e = static fn (mixed $v): string => htmlspecialchars((string) $v, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
?>
<!doctype html>
<html lang="fr">
<head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title>Catalogue Chopizza</title>
<style>body{font:16px system-ui;max-width:900px;margin:2rem auto;padding:0 1rem;color:#222}form,.carte{border:1px solid #ddd;border-radius:8px;padding:1rem;margin:1rem 0}label{display:block;margin:.7rem 0}input,select,textarea{display:block;padding:.5rem;max-width:100%;width:24rem}button{padding:.6rem 1rem}.prix{color:#765018}</style></head>
<body>
<h1>Catalogue Chopizza</h1>
<form method="get"><label for="categorie">Catégorie</label><select id="categorie" name="categorie" onchange="this.form.submit()">
<?php foreach ($categories as $categorie): ?><option value="<?= $e($categorie) ?>" <?= $categorie === $categorieChoisie ? 'selected' : '' ?>><?= $e($categorie) ?></option><?php endforeach; ?>
</select><noscript><button>Afficher</button></noscript></form>
<?php foreach ($liste as $produit): ?>
<article class="carte"><h2><?= $e($produit['numero']) ?> — <?= $e($produit['libelle']) ?></h2><p><?= $e($produit['description']) ?></p>
<ul><?php foreach ($produit['tarifs'] as $tarif): ?><li class="prix"><?= $e($tarif['taille']) ?> : <?= $e(number_format((float) $tarif['prix'], 2, ',', ' ')) ?> €</li><?php endforeach; ?></ul></article>
<?php endforeach; ?>
<h2>Ajouter un produit</h2>
<?php if ($erreur !== null): ?><p role="alert"><?= $e($erreur) ?></p><?php endif; ?>
<form method="post"><label>Libellé<input name="libelle" required></label><label>Catégorie<select name="categorie" required><?php foreach ($categories as $categorie): ?><option value="<?= $e($categorie) ?>"><?= $e($categorie) ?></option><?php endforeach; ?><option value="Nouvelle catégorie">Nouvelle catégorie</option></select></label><label>Description<textarea name="description" required></textarea></label><fieldset><legend>Tailles et tarifs</legend><label>Taille normale<select name="taille_normale"><option value="">Ne pas ajouter</option><option value="normale">Normale</option></select></label><label>Tarif normal<input type="number" name="prix_normale" min="0" step="0.01"></label><label>Grande taille<select name="taille_grande"><option value="">Ne pas ajouter</option><option value="grande">Grande</option></select></label><label>Tarif grande taille<input type="number" name="prix_grande" min="0" step="0.01"></label></fieldset><button>Ajouter</button></form>
</body></html>
