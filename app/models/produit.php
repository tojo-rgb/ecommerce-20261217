<?php
function tous_les_produits() {
    $requete = Flight::db()->query(
        'SELECT produit.*, categorie.nom AS categorie_nom
         FROM produit JOIN categorie ON categorie.id = produit.categorie_id
         ORDER BY produit.id'
    );
    return $requete->fetchAll();
}

function produits_par_categorie($idCategorie) {
    $requete = Flight::db()->prepare(
        'SELECT produit.*, categorie.nom AS categorie_nom
         FROM produit JOIN categorie ON categorie.id = produit.categorie_id
         WHERE categorie_id = ? ORDER BY produit.id'
    );
    $requete->execute([$idCategorie]);
    return $requete->fetchAll();
}

function derniers_produits($idCategorie, $limite) {
    $requete = Flight::db()->prepare(
        'SELECT * FROM produit WHERE categorie_id = ? ORDER BY id DESC LIMIT ?'
    );
    $requete->bindValue(1, (int)$idCategorie, PDO::PARAM_INT);
    $requete->bindValue(2, (int)$limite, PDO::PARAM_INT);
    $requete->execute();
    return $requete->fetchAll();
}

function fiche_produit($id) {
    $requete = Flight::db()->prepare(
        'SELECT produit.*, categorie.nom AS categorie_nom
         FROM produit JOIN categorie ON categorie.id = produit.categorie_id
         WHERE produit.id = ?'
    );
    $requete->execute([$id]);
    return $requete->fetch();
}

function produits_similaires($id, $categorieId, $limite) {
    $requete = Flight::db()->prepare(
        'SELECT * FROM produit WHERE id != ?
         ORDER BY (categorie_id = ?) DESC, id DESC LIMIT ?'
    );
    $requete->bindValue(1, (int)$id, PDO::PARAM_INT);
    $requete->bindValue(2, (int)$categorieId, PDO::PARAM_INT);
    $requete->bindValue(3, (int)$limite, PDO::PARAM_INT);
    $requete->execute();
    return $requete->fetchAll();
}
