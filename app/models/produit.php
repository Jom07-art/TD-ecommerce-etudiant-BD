<?php

namespace app\models;

use PDO;

class produit
{
    public function __construct(private PDO $db) {}

    public function produits_par_categorie($idCategorie) :array {
        $sql = "SELECT * FROM produit where categorie_id = ".$idCategorie;

        $st = $this->db->prepare($sql);
        return $st->fetchAll();
    }
}
