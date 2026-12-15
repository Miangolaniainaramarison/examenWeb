<?php

function produits_par_categorie($idCategorie) {
    $stmt = Flight::db()->prepare('SELECT p.*, c.nom AS categorie_nom FROM produit p JOIN categorie c ON c.id = p.categorie_id WHERE p.categorie_id = :id ORDER BY p.id');
    $stmt->execute([':id' => $idCategorie]);
    return $stmt->fetchAll();
}

function fiche_produit($id) {
    $stmt = Flight::db()->prepare('SELECT p.*, c.nom AS categorie_nom FROM produit p JOIN categorie c ON c.id = p.categorie_id WHERE p.id = :id');
    $stmt->execute([':id' => $id]);
    return $stmt->fetch() ?: null;
}

function toutes_photos_produit($id) {
    $stmt = Flight::db()->prepare('SELECT id, fichier FROM photo_produit WHERE produit_id = :id ORDER BY id');
    $stmt->execute([':id' => $id]);
    return $stmt->fetchAll();
}

function tous_les_produits() {
    $stmt = Flight::db()->query('SELECT p.*, c.nom AS categorie_nom FROM produit p JOIN categorie c ON c.id = p.categorie_id ORDER BY p.id DESC');
    return $stmt->fetchAll();
}

function creer_produit($d) {
    $stmt = Flight::db()->prepare('INSERT INTO produit (nom, prix, description, note, photo, categorie_id) VALUES (:nom, :prix, :description, :note, :photo, :categorie_id)');
    $stmt->execute([':nom' => $d['nom'], ':prix' => $d['prix'], ':description' => $d['description'], ':note' => $d['note'], ':photo' => $d['photo'], ':categorie_id' => $d['categorie_id']]);
    return Flight::db()->lastInsertId();
}

function modifier_produit($id, $d) {
    $sql = 'UPDATE produit SET nom = :nom, prix = :prix, description = :description, note = :note, categorie_id = :categorie_id';
    $params = [':nom' => $d['nom'], ':prix' => $d['prix'], ':description' => $d['description'], ':note' => $d['note'], ':categorie_id' => $d['categorie_id'], ':id' => $id];
    if (!empty($d['photo'])) {
        $sql .= ', photo = :photo';
        $params[':photo'] = $d['photo'];
    }
    $sql .= ' WHERE id = :id';
    $stmt = Flight::db()->prepare($sql);
    $stmt->execute($params);
}

function ajouter_photo_produit($produitId, $fichier) {
    $stmt = Flight::db()->prepare('INSERT INTO photo_produit (produit_id, fichier) VALUES (:produit_id, :fichier)');
    $stmt->execute([':produit_id' => $produitId, ':fichier' => $fichier]);
}

function supprimer_produit($id) {
    $photos = toutes_photos_produit($id);
    foreach ($photos as $photo) {
        $chemin = dirname(__DIR__, 2) . '/public/uploads/' . $photo['fichier'];
        if (is_file($chemin)) unlink($chemin);
    }
    $stmt = Flight::db()->prepare('DELETE FROM produit WHERE id = :id');
    $stmt->execute([':id' => $id]);
}
