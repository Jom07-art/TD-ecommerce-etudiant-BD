<?php

declare(strict_types=1);

use app\models\categorie;
use app\models\produit;

require_once __DIR__ . '/../vendor/autoload.php';

Flight::set('flight.views.path', dirname(__DIR__) . '/app/views');
Flight::set('flight.debug', true);

function page(string $view, array $data = []): void
{
    $categorie = new categorie(Flight::db());

    Flight::render('partials/header', ['categories' => $categorie->liste_categorie()], 'header');
    Flight::render('partials/footer', [], 'footer');
    Flight::render($view, $data, 'contenu');
    Flight::render('layout', [
        'titre' => $data['titre'] ?? 'Boutique',
    ]);
}

Flight::register('db', 'PDO', ['sqlite:' . __DIR__ . '/../data/shop.db'], function ($pdo) {
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
});

Flight::route('/', function () {
    page('home', ['titre' => 'Accueil']);
});
Flight::route('/categorie/@id:[0-9]+', function ($id) {
$p = new produit(Flight::db()); 
$produits = $p->produits_par_categorie($id);

page('produits', ['produits' => $produits]);
});

Flight::start();
