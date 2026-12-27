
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

function addPlant(string $nom, float $prix, int $stock, int $seuil, int $categorieId): bool
{
    global $pdo;

    $sql = "
        INSERT INTO plante (nom, prix_vente, stock, seuil_alerte, categorie_id)
        VALUES (:nom, :prix, :stock, :seuil, :categorie_id)
    ";

    $stmt = $pdo->prepare($sql);

    return $stmt->execute([
        'nom' => $nom,
        'prix' => $prix,
        'stock' => $stock,
        'seuil' => $seuil,
        'categorie_id' => $categorieId
    ]);
}

function getPlantById(int $id): array|false
{
    global $pdo;

    $sql = "SELECT * FROM plante WHERE id = :id";

    $stmt = $pdo->prepare($sql);
    $stmt->execute(['id' => $id]);

    return $stmt->fetch();
}

function updatePlant(
    int $id,
    string $nom,
    float $prix,
    int $stock,
    int $seuil,
    int $categorieId
): bool {
    global $pdo;

    $sql = "
        UPDATE plante
        SET nom = :nom,
            prix_vente = :prix,
            stock = :stock,
            seuil_alerte = :seuil,
            categorie_id = :categorie_id
        WHERE id = :id
    ";

    $stmt = $pdo->prepare($sql);

    return $stmt->execute([
        'id' => $id,
        'nom' => $nom,
        'prix' => $prix,
        'stock' => $stock,
        'seuil' => $seuil,
        'categorie_id' => $categorieId
    ]);
}
