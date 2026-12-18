CREATE TABLE categorie (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    nom TEXT NOT NULL
);
INSERT INTO categorie (nom)
VALUES ('Men''s'),
    ('Women''s'),
    ('Kid''s');
INSERT INTO categorie (nom)
VALUES ('Accessories');

CREATE TABLE produit (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    nom TEXT NOT NULL,
    prix REAL NOT NULL,
    description TEXT,
    note INTEGER,
    photo TEXT,
    categorie_id INT NOT NULL,

    CONSTRAINT fk_produit_categorie FOREIGN KEY (categorie_id) REFERENCES categorie(id)
);

INSERT INTO produit (nom, prix, description, note, photo, categorie_id) VALUES
('Classic Spring', 120.00, 'Chaussures classiques pour homme.', 5, 'men-1.jpg', 1),
('Air Force X', 90.00, 'Baskets confortables pour homme.', 4, 'men-2.jpg', 1),
('Love Nana', 75.00, 'Modèle tendance pour homme.', 3, 'men-3.jpg', 1);
INSERT INTO produit (nom, prix, description, note, photo, categorie_id) VALUES
('New Green Jacket', 80.00, 'Veste verte pour femme.', 4, 'women-1.jpg', 2),
('Robe Été', 60.00, 'Robe légère pour femme.', 5, 'women-2.jpg', 2),
('Sac Élégant', 45.00, 'Sac à main pour femme.', 3, 'women-3.jpg', 2),
('Ensemble Kid', 35.00, 'Ensemble confortable pour enfant.', 4, 'kid-1.jpg', 3),
('Pull Kid', 30.00, 'Pull chaud pour enfant.', 5, 'kid-2.jpg', 3),
('Short Kid', 25.00, 'Short d''été pour enfant.', 3, 'kid-3.jpg', 3);
