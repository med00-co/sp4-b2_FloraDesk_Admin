
<?php

require_once __DIR__ . '/../config.php';

function getAllPlants(): array
{
    global $pdo;

    $sql = "
        SELECT
            p.id,
            p.nom,
            p.prix_vente,
            p.stock,
            p.seuil_alerte,
            c.nom AS categorie
        FROM plante p
        JOIN categorie c ON p.categorie_id = c.id
        ORDER BY p.nom ASC
    ";

    $stmt = $pdo->query($sql);

    return $stmt->fetchAll();
}
