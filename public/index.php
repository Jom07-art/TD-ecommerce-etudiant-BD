<?php
declare(strict_types=1);

require_once __DIR__ . '/../vendor/autoload.php';

Flight::set('flight.views.path', dirname(__DIR__) . '/app/views');
Flight::set('debug', true);

function renderPage(string $view, array $data = []): void
{
    Flight::render('partials/header', [], 'header');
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
    renderPage('home', ['titre' => 'Accueil']);
});

Flight::start();