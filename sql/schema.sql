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

INSERT INTO 