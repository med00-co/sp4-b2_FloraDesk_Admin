<?php

require_once __DIR__ . '/../config.php';

function getAllCategories(): array
{
    global $pdo;

    $sql = "SELECT id, nom FROM categorie ORDER BY nom ";

    $stmt = $pdo->query($sql);

    return $stmt->fetchAll();
}