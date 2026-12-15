# Projet E-commerce FlightPHP — Todo et démarche

## 1. Objectif
Transformer le template Hexashop en boutique dynamique avec FlightPHP, SQLite, vues séparées, catalogue public et backoffice complet.

## 2. Structure réalisée
- `public/index.php` : point d'entrée unique et toutes les routes.
- `public/.htaccess` : réécriture Apache vers `index.php`.
- `public/assets/` : CSS, JavaScript, fonts et images copiés depuis le template Hexashop.
- `public/uploads/` : photos envoyées depuis le backoffice.
- `app/views/layout.php` : squelette HTML commun.
- `app/views/partials/header.php` : menu dynamique alimenté par SQLite.
- `app/views/partials/footer.php` : pied de page commun.
- `app/views/home.php`, `produits.php`, `fiche.php` : pages publiques.
- `app/views/admin/` : vues Bootstrap du backoffice.
- `app/models/categorie.php` : accès aux catégories.
- `app/models/produit.php` : accès aux produits et photos.
- `data/shop.db` : base SQLite.
- `sql/schema.sql` : création des tables et données initiales.

## 3. Étapes effectuées
- [x] Installation de FlightPHP avec Composer.
- [x] Création de l'arborescence du projet.
- [x] Copie des assets Hexashop dans `public/assets/`.
- [x] Création du layout, du header et du footer.
- [x] Création de la base SQLite avec les catégories Men's, Women's et Kid's.
- [x] Création des produits de démonstration.
- [x] Ajout des modèles `categorie` et `produit` avec requêtes préparées.
- [x] Route d'accueil `/`.
- [x] Route dynamique `/categorie/@id`.
- [x] Route dynamique `/produit/@id`.
- [x] Fiche produit avec quantité et calcul du total.
- [x] Liste des produits du backoffice.
- [x] Ajout et validation des produits.
- [x] Modification des produits.
- [x] Suppression des produits en POST.
- [x] Gestion des photos multiples dans `photo_produit`.
- [x] Upload de fichiers vers `public/uploads/`.
- [x] CRUD des catégories.
- [x] Protection contre la suppression d'une catégorie contenant des produits.
- [x] Documentation Git et lancement local.

## 4. Installation
Depuis la racine `ecommerce/` :

1. Vérifier que PHP dispose de PDO SQLite : `pdo_sqlite`.
2. Installer les dépendances : `/opt/lampp/bin/php composer.phar install`.
3. Créer la base :
   ```sh
   /opt/lampp/bin/php -r '$db=new PDO("sqlite:data/shop.db"); $db->exec(file_get_contents("sql/schema.sql"));'
   ```
4. Démarrer le serveur :
   ```sh
   /opt/lampp/lampp startapache
   /opt/lampp/bin/php -S localhost:8000 -t public
   ```

## 5. Routes principales
- `/` : accueil.
- `/categorie/1` : produits de la catégorie Men's.
- `/categorie/2` : produits de la catégorie Women's.
- `/categorie/3` : produits de la catégorie Kid's.
- `/produit/ID` : fiche produit.
- `/admin/produits` : gestion des produits.
- `/admin/produits/ajout` : formulaire d'ajout.
- `/admin/produits/ID/modifier` : modification.
- `/admin/categories` : CRUD catégories.

## 6. Base de données
- `categorie(id, nom)` : catégories dynamiques du menu.
- `produit(id, nom, prix, description, note, photo, categorie_id)` : catalogue.
- `photo_produit(id, produit_id, fichier)` : photos multiples.

## 7. Validations
- Nom obligatoire.
- Prix numérique strictement supérieur à zéro.
- Au moins deux photos lors de l'ajout.
- Catégorie impossible à supprimer si elle contient encore des produits.
- Textes échappés avec `htmlspecialchars` dans les vues.
- Paramètres liés avec `prepare` et `execute` dans les modèles.

## 8. Vérifications
1. Accéder à `/` et contrôler les chemins CSS/JS/images.
2. Cliquer sur chaque catégorie du menu.
3. Ouvrir une fiche produit.
4. Modifier la quantité et contrôler le total.
5. Ajouter un produit avec deux photos.
6. Modifier puis supprimer un produit.
7. Ajouter, modifier et essayer de supprimer une catégorie liée à des produits.
