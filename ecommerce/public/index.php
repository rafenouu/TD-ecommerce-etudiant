<?php
ini_set('display_errors', '1');
error_reporting(E_ALL);

require __DIR__ . '/../vendor/autoload.php';
require __DIR__ . '/../app/models/categorie.php';
require __DIR__ . '/../app/models/produit.php';

try {
    Flight::set('flight.views.path', __DIR__ . '/../app/views');

    Flight::register('db', 'PDO', [
        'mysql:host=127.0.0.1;dbname=shop_db;charset=utf8mb4',
        'root',
        '' 
    ], function ($pdo) {
        $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
    });

    Flight::route('/', function () {
        $categories = getCategories();

        Flight::render('partials/header', ['categories' => $categories], 'header');
        Flight::render('partials/footer', [], 'footer');
        Flight::render('home', ['titre' => 'Accueil'], 'contenu');
        Flight::render('layout', ['titre' => 'Accueil']);
    });

    Flight::route('/produits', function () {
    $categories = getCategories();
    $categorieSlug = Flight::request()->query->categorie;
    $produits = getProduits(is_string($categorieSlug) ? $categorieSlug : null);

    Flight::render('partials/header', ['categories' => $categories], 'header');
    Flight::render('partials/footer', [], 'footer');
    Flight::render('produits', [
        'titre' => 'Produits',
        'produits' => $produits,
        'categorieActive' => $categorieSlug,
    ], 'contenu');
    Flight::render('layout', ['titre' => 'Produits']);
});

    Flight::start();
} catch (Throwable $e) {
    echo '<pre>';
    echo 'Erreur : ' . $e->getMessage() . "\n";
    echo 'Fichier : ' . $e->getFile() . ' (ligne ' . $e->getLine() . ")\n";
    echo '</pre>';
}