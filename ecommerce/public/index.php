<?php
require __DIR__ . '/../vendor/autoload.php';
require __DIR__ . '/../app/models/categorie.php';
require __DIR__ . '/../app/models/produit.php';

Flight::set('flight.views.path', __DIR__ . '/../app/views');
Flight::register('db', 'PDO', ['sqlite:' . __DIR__ . '/../data/shop.db'], function ($pdo) {
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
});

function e($text) { return htmlspecialchars((string)$text, ENT_QUOTES, 'UTF-8'); }

function page($vue, $donnees = []) {
    $donnees['titre'] = isset($donnees['titre']) ? $donnees['titre'] : 'Hexashop';
    $donnees['categories'] = liste_categories();
    Flight::render('partials/header', $donnees, 'header');
    Flight::render('partials/footer', [], 'footer');
    Flight::render($vue, $donnees, 'contenu');
    Flight::render('layout', $donnees);
}

function adminPage($vue, $donnees = []) {
    $donnees['titre'] = isset($donnees['titre']) ? $donnees['titre'] : 'Administration';
    Flight::render($vue, $donnees, 'contenu');
    Flight::render('admin/layout', $donnees);
}

function uploader($champ, $multi = false) {
    $uploads = __DIR__ . '/uploads';
    $resultats = [];
    $files = $_FILES[$champ] ?? null;
    if (!$files) return $resultats;

    $noms = $multi ? $files['name'] : [$files['name']];
    $tmp = $multi ? $files['tmp_name'] : [$files['tmp_name']];
    $erreurs = $multi ? $files['error'] : [$files['error']];

    foreach ($noms as $i => $nom) {
        if (!$nom || $erreurs[$i] !== UPLOAD_ERR_OK) continue;
        $extension = strtolower(pathinfo($nom, PATHINFO_EXTENSION));
        if (!in_array($extension, ['jpg', 'jpeg', 'png', 'gif', 'webp'], true)) continue;
        $unique = time() . '_' . bin2hex(random_bytes(8)) . '.' . $extension;
        if (move_uploaded_file($tmp[$i], $uploads . '/' . $unique)) $resultats[] = $unique;
    }
    return $resultats;
}

Flight::route('/', function () {
    page('home', ['titre' => 'Accueil']);
});

Flight::route('/categorie/@id:[0-9]+', function ($id) {
    $categorie = fiche_categorie($id);
    if (!$categorie) { Flight::notFound(); return; }
    $produits = produits_par_categorie($id);
    page('produits', ['titre' => $categorie['nom'], 'categorie' => $categorie, 'produits' => $produits]);
});

Flight::route('/produit/@id:[0-9]+', function ($id) {
    $produit = fiche_produit($id);
    if (!$produit) { Flight::notFound(); return; }
    page('fiche', ['titre' => $produit['nom'], 'produit' => $produit, 'photos' => toutes_photos_produit($id)]);
});

Flight::route('/admin/produits', function () {
    adminPage('admin/produits', ['titre' => 'Liste des produits', 'produits' => tous_les_produits()]);
});

Flight::route('GET /admin/produits/ajout', function () {
    adminPage('admin/produit_form', ['titre' => 'Ajouter un produit', 'mode' => 'ajout', 'categories' => liste_categories(), 'produit' => [], 'erreurs' => []]);
}, ['GET']);

Flight::route('POST /admin/produits/ajout', function () {
    $d = (array) Flight::request()->data;
    $d['nom'] = trim(isset($d['nom']) ? $d['nom'] : '');
    $d['prix'] = isset($d['prix']) ? $d['prix'] : '';
    $d['description'] = isset($d['description']) ? $d['description'] : '';
    $d['note'] = isset($d['note']) ? (int)$d['note'] : 5;
    $d['categorie_id'] = isset($d['categorie_id']) ? (int)$d['categorie_id'] : 0;
    $d['photo'] = '';
    $erreurs = [];
    if ($d['nom'] === '') $erreurs[] = 'Le nom est obligatoire.';
    if (!is_numeric($d['prix']) || (float)$d['prix'] <= 0) $erreurs[] = 'Le prix doit être numérique et supérieur à 0.';

    $photos = uploader('photos', true);
    $photoPrincipale = uploader('photo', false);
    $nbPhotos = count($photos) + (count($photoPrincipale) > 0 ? 1 : 0);
    if ($nbPhotos < 2) $erreurs[] = 'Au moins 2 photos sont obligatoires.';

    if ($erreurs) {
        foreach ($photos as $fichier) @unlink(__DIR__ . '/uploads/' . $fichier);
        foreach ($photoPrincipale as $fichier) @unlink(__DIR__ . '/uploads/' . $fichier);
        adminPage('admin/produit_form', ['titre' => 'Ajouter un produit', 'mode' => 'ajout', 'categories' => liste_categories(), 'produit' => $d, 'erreurs' => $erreurs]);
        return;
    }

    $d['photo'] = count($photoPrincipale) ? $photoPrincipale[0] : $photos[0];
    $d['prix'] = (float)$d['prix'];
    $produitId = creer_produit($d);
    if (count($photoPrincipale)) ajouter_photo_produit($produitId, $photoPrincipale[0]);
    foreach ($photos as $fichier) ajouter_photo_produit($produitId, $fichier);
    Flight::redirect('/admin/produits');
});

Flight::route('GET /admin/produits/@id:[0-9]+/modifier', function ($id) {
    $produit = fiche_produit($id);
    if (!$produit) { Flight::notFound(); return; }
    adminPage('admin/produit_form', ['titre' => 'Modifier un produit', 'mode' => 'modifier', 'categories' => liste_categories(), 'produit' => $produit, 'erreurs' => []]);
}, ['GET']);

Flight::route('POST /admin/produits/@id:[0-9]+/modifier', function ($id) {
    $produit = fiche_produit($id);
    if (!$produit) { Flight::notFound(); return; }
    $d = (array) Flight::request()->data;
    $d['nom'] = trim(isset($d['nom']) ? $d['nom'] : '');
    $d['prix'] = isset($d['prix']) ? $d['prix'] : '';
    $d['description'] = isset($d['description']) ? $d['description'] : '';
    $d['note'] = isset($d['note']) ? (int)$d['note'] : 5;
    $d['categorie_id'] = isset($d['categorie_id']) ? (int)$d['categorie_id'] : 0;
    $d['photo'] = '';
    $erreurs = [];
    if ($d['nom'] === '') $erreurs[] = 'Le nom est obligatoire.';
    if (!is_numeric($d['prix']) || (float)$d['prix'] <= 0) $erreurs[] = 'Le prix doit être numérique et supérieur à 0.';

    $photos = uploader('photos', true);
    $photoPrincipale = uploader('photo', false);
    if ($erreurs) {
        foreach ($photos as $fichier) @unlink(__DIR__ . '/uploads/' . $fichier);
        foreach ($photoPrincipale as $fichier) @unlink(__DIR__ . '/uploads/' . $fichier);
        adminPage('admin/produit_form', ['titre' => 'Modifier un produit', 'mode' => 'modifier', 'categories' => liste_categories(), 'produit' => array_merge($produit, $d), 'erreurs' => $erreurs]);
        return;
    }

    $nbPhotosExistantes = count(toutes_photos_produit($id));
    $nbPhotos = $nbPhotosExistantes + count($photos) + count($photoPrincipale);
    if ($nbPhotos < 2) $erreurs[] = 'Au moins 2 photos sont obligatoires pour le produit.';
    if ($erreurs) {
        foreach ($photos as $fichier) @unlink(__DIR__ . '/uploads/' . $fichier);
        foreach ($photoPrincipale as $fichier) @unlink(__DIR__ . '/uploads/' . $fichier);
        adminPage('admin/produit_form', ['titre' => 'Modifier un produit', 'mode' => 'modifier', 'categories' => liste_categories(), 'produit' => array_merge($produit, $d), 'erreurs' => $erreurs]);
        return;
    }

    if (count($photoPrincipale)) $d['photo'] = $photoPrincipale[0];
    $d['prix'] = (float)$d['prix'];
    modifier_produit($id, $d);
    if (count($photoPrincipale)) ajouter_photo_produit($id, $photoPrincipale[0]);
    foreach ($photos as $fichier) ajouter_photo_produit($id, $fichier);
    Flight::redirect('/admin/produits');
});

Flight::route('POST /admin/produits/@id:[0-9]+/supprimer', function ($id) {
    supprimer_produit($id);
    Flight::redirect('/admin/produits');
});

Flight::route('GET /admin/categories', function () {
    $query = Flight::request()->query;
    $message = isset($query->erreur) && $query->erreur === 'produits' ? 'Cette catégorie contient des produits et ne peut pas être supprimée.' : '';
    adminPage('admin/categories', ['titre' => 'Catégories', 'categories' => liste_categories(), 'message' => $message, 'messageType' => 'danger']);
});

Flight::route('POST /admin/categories/ajout', function () {
    $nom = trim((string) Flight::request()->data->nom);
    if ($nom !== '') {
        try { creer_categorie($nom); } catch (PDOException $e) {}
    }
    Flight::redirect('/admin/categories');
});

Flight::route('POST /admin/categories/@id:[0-9]+/modifier', function ($id) {
    $nom = trim((string) Flight::request()->data->nom);
    if ($nom !== '') {
        try { modifier_categorie($id, $nom); } catch (PDOException $e) {}
    }
    Flight::redirect('/admin/categories');
});

Flight::route('POST /admin/categories/@id:[0-9]+/supprimer', function ($id) {
    if (categorie_a_des_produits($id)) {
        Flight::redirect('/admin/categories?erreur=produits');
        return;
    }
    supprimer_categorie($id);
    Flight::redirect('/admin/categories');
});

Flight::start();
