<?php
require __DIR__ . '/../vendor/autoload.php';
require __DIR__ . '/../app/models/categorie.php';
require __DIR__ . '/../app/models/produit.php';
require __DIR__ . '/../app/helpers.php';

Flight::register('db', 'PDO', ['sqlite:' . __DIR__ . '/../data/shop.db'], function ($pdo) {
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
});

Flight::route('/', function () {
    page('home', ['titre' => 'Accueil']);
});

Flight::route('/produits', function () {
    page('produits', [
        'titre' => 'Tous nos produits.',
        'produits' => tous_les_produits(),
        'active' => null
    ]);
});

Flight::route('/categorie/@id:[0-9]+', function ($id) {
    $categorie = null;
    foreach (liste_categories() as $cat) {
        if ((int)$cat['id'] === (int)$id) {
            $categorie = $cat;
            break;
        }
    }
    if (!$categorie) {
        Flight::notFound();
        return;
    }
    page('produits', [
        'titre' => $categorie['nom'] . '.',
        'produits' => produits_par_categorie($id),
        'active' => (int)$id
    ]);
});

Flight::route('/produit/@id:[0-9]+', function ($id) {
    $produit = fiche_produit($id);
    if (!$produit) {
        Flight::notFound();
        return;
    }
    $autres = produits_similaires($id, $produit['categorie_id'], 3);
    page('fiche', [
        'titre' => $produit['nom'],
        'produit' => $produit,
        'autres' => $autres
    ]);
});

Flight::start();
