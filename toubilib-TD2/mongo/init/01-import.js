const fs = require('fs');
const produits = JSON.parse(fs.readFileSync('/seed/produits.json', 'utf8'));
const recettes = JSON.parse(fs.readFileSync('/seed/recettes.json', 'utf8'));
const catalogue = db.getSiblingDB('chopizza');
catalogue.produits.insertMany(produits);
catalogue.recettes.insertMany(recettes);
