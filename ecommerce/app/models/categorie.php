<?php
function getCategories(): array
{
    $stmt = Flight::db()->query('SELECT id, nom, slug FROM categorie ORDER BY nom ASC');
    return $stmt->fetchAll();
}