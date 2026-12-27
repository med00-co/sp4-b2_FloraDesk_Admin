
<?php

require_once __DIR__ . '/../config.php';


function getAllPlants(string $search = '', int $categoryId = 0): array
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
    ";

    $conditions = [];
    $params = [];

    if ($search !== '') {
        $conditions[] = "p.nom LIKE :search";
        $params['search'] = "%$search%";
    }

    if ($categoryId > 0) {
        $conditions[] = "p.categorie_id = :category_id";
        $params['category_id'] = $categoryId;
    }

    if (!empty($conditions)) {
        $sql .= " WHERE " . implode(" AND ", $conditions);
    }

    $sql .= " ORDER BY p.nom ASC";

    $stmt = $pdo->prepare($sql);
    $stmt->execute($params);

    return $stmt->fetchAll();
}

