PRAGMA foreign_keys = ON;

DROP TABLE IF EXISTS photo_produit;
DROP TABLE IF EXISTS produit;
DROP TABLE IF EXISTS categorie;

CREATE TABLE categorie (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    nom TEXT NOT NULL UNIQUE
);

CREATE TABLE produit (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    nom TEXT NOT NULL,
    prix REAL NOT NULL,
    description TEXT,
    note INTEGER NOT NULL DEFAULT 5,
    photo TEXT,
    categorie_id INTEGER NOT NULL,
    FOREIGN KEY (categorie_id) REFERENCES categorie(id)
);

CREATE TABLE photo_produit (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    produit_id INTEGER NOT NULL,
    fichier TEXT NOT NULL,
    FOREIGN KEY (produit_id) REFERENCES produit(id) ON DELETE CASCADE
);

INSERT INTO categorie (nom) VALUES ('Men''s'), ('Women''s'), ('Kid''s');

INSERT INTO produit (nom, prix, description, note, photo, categorie_id) VALUES
('Classic Spring', 120.00, 'A classic spring style made for everyday comfort.', 5, 'men-01.jpg', 1),
('Air Force 1 X', 90.00, 'A modern sneaker with a clean and versatile design.', 5, 'men-02.jpg', 1),
('Love Nana 20', 150.00, 'A stylish outfit for a refined contemporary look.', 4, 'men-03.jpg', 1),
('New Green Jacket', 75.00, 'A lightweight jacket in a fresh green shade.', 5, 'women-01.jpg', 2),
('Classic Dress', 45.00, 'An elegant dress suitable for many occasions.', 4, 'women-02.jpg', 2),
('Spring Collection', 130.00, 'A premium piece from the spring collection.', 5, 'women-03.jpg', 2),
('School Collection', 80.00, 'Comfortable and durable clothing for school days.', 5, 'kid-01.jpg', 3),
('Summer Cap', 12.00, 'A colorful cap to protect from the sun.', 4, 'kid-02.jpg', 3),
('Classic Kid', 30.00, 'Easy-to-wear clothing for active children.', 5, 'kid-03.jpg', 3);

INSERT INTO photo_produit (produit_id, fichier) VALUES
(1, 'men-01.jpg'), (1, 'single-product-01.jpg'),
(2, 'men-02.jpg'), (2, 'single-product-01.jpg'),
(3, 'men-03.jpg'), (3, 'single-product-02.jpg'),
(4, 'women-01.jpg'), (4, 'single-product-02.jpg'),
(5, 'women-02.jpg'), (5, 'single-product-01.jpg'),
(6, 'women-03.jpg'), (6, 'single-product-02.jpg'),
(7, 'kid-01.jpg'), (7, 'kid-02.jpg'),
(8, 'kid-02.jpg'), (8, 'kid-03.jpg'),
(9, 'kid-03.jpg'), (9, 'kid-01.jpg');
