<?php

function liste_categories() {
    $stmt = Flight::db()->query('SELECT id, nom FROM categorie ORDER BY id');
    return $stmt->fetchAll();
}

function fiche_categorie($id) {
    $stmt = Flight::db()->prepare('SELECT id, nom FROM categorie WHERE id = :id');
    $stmt->execute([':id' => $id]);
    return $stmt->fetch() ?: null;
}

function creer_categorie($nom) {
    $stmt = Flight::db()->prepare('INSERT INTO categorie (nom) VALUES (:nom)');
    $stmt->execute([':nom' => $nom]);
    return Flight::db()->lastInsertId();
}

function modifier_categorie($id, $nom) {
    $stmt = Flight::db()->prepare('UPDATE categorie SET nom = :nom WHERE id = :id');
    $stmt->execute([':nom' => $nom, ':id' => $id]);
}

function supprimer_categorie($id) {
    $stmt = Flight::db()->prepare('DELETE FROM categorie WHERE id = :id');
    $stmt->execute([':id' => $id]);
}

function categorie_a_des_produits($id) {
    $stmt = Flight::db()->prepare('SELECT COUNT(*) FROM produit WHERE categorie_id = :id');
    $stmt->execute([':id' => $id]);
    return (int) $stmt->fetchColumn() > 0;
}
