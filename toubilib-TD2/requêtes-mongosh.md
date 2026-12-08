# Requêtes mongosh

À exécuter dans `mongosh chopizza` après le démarrage de `docker compose`.

```javascript
// 1. Liste des produits
db.produits.find()

// 2. Nombre de produits
db.produits.countDocuments()

// 3. Numéro décroissant
db.produits.find().sort({numero: -1})

// 4. Margherita
db.produits.findOne({libelle: "Margherita"})

// 5. Produits de la catégorie Boissons
db.produits.find({categorie: "Boissons"})

// 6. Projection demandée
db.produits.find({}, {_id: 0, categorie: 1, numero: 1, libelle: 1})

// 7. Avec tarifs (taille et prix)
db.produits.find({}, {_id: 0, categorie: 1, numero: 1, libelle: 1, tarifs: 1})

// 8. Un tarif inférieur à 8 euros
db.produits.find({tarifs: {$elemMatch: {prix: {$lt: 8}}}})

// 9. Tarif grande taille inférieur à 8 euros
db.produits.find({tarifs: {$elemMatch: {taille: "grande", prix: {$lt: 8}}}})

// 10. Insérer un produit
db.produits.insertOne({numero: 11, categorie: "Desserts", libelle: "Glace", description: "Glace vanille", image: "", tarifs: [{taille: "normale", prix: 3.5}]})

// 11. Recettes associées au produit 1 : jointure sur le tableau de références
db.recettes.find({produits: 1})
```
