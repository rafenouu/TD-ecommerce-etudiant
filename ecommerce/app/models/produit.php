<?php

function getProduits(?string $categorieSlug = null): array
{
    if ($categorieSlug !== null && $categorieSlug !== '') {
        $sql = 'SELECT p.*, c.nom AS categorie_nom, c.slug AS categorie_slug
                FROM produit p
                INNER JOIN categorie c ON c.id = p.categorie_id
                WHERE c.slug = :slug
                ORDER BY p.nom ASC';
        $stmt = Flight::db()->prepare($sql);
        $stmt->execute(['slug' => $categorieSlug]);
        return $stmt->fetchAll();
    }

    $sql = 'SELECT p.*, c.nom AS categorie_nom, c.slug AS categorie_slug
            FROM produit p
            INNER JOIN categorie c ON c.id = p.categorie_id
            ORDER BY p.nom ASC';
    return Flight::db()->query($sql)->fetchAll();
}