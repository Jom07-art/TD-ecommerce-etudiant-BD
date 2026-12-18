<?php

namespace app\models;

use PDO;

class categorie
{
    public function __construct(private PDO $db) {}

    public function liste_categorie() :array {
        $sql = "SELECT * FROM categorie";

        $st = $this->db->prepare($sql);
        $st->execute();
        return $st->fetchAll();
    }
}
