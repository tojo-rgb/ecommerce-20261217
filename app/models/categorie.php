<?php
function liste_categories() {
    $requete = Flight::db()->query('SELECT * FROM categorie ORDER BY id');
    return $requete->fetchAll();
}
