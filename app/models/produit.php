<?php

namespace app\models;

use PDO;

class produit
{
    public function __construct(private PDO $db) {}

    public function produits_par_categorie($idCategorie) :array {
        $st = $this->db->prepare("SELECT p.*,c.nom as nomCategorie FROM produit p JOIN categorie c ON c.id=p.categorie_id WHERE categorie_id = ?");
        $st->execute([$idCategorie]);
        return $st->fetchAll();
    }
}
