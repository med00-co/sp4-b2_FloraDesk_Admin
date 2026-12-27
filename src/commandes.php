<?php

require_once __DIR__ . '/../config.php';

function getAllOrders(): array
{
    global $pdo;

    $sql = "
        SELECT
            c.id,
            c.date_commande,
            c.statut,
            cl.nom AS client,
            COALESCE(SUM(cp.quantite * cp.prix_unitaire), 0) AS total
        FROM commande c
        JOIN client cl ON c.client_id = cl.id
        LEFT JOIN commande_plante cp ON c.id = cp.commande_id
        GROUP BY c.id, c.date_commande, c.statut, cl.nom
        ORDER BY c.date_commande DESC
    ";

    $stmt = $pdo->query($sql);

    return $stmt->fetchAll();
}

function getOrderById(int $id): array|false
{
    global $pdo;

    $sql = "
        SELECT
            c.id,
            c.date_commande,
            c.statut,
            cl.nom AS client
        FROM commande c
        JOIN client cl ON c.client_id = cl.id
        WHERE c.id = :id
    ";

    $stmt = $pdo->prepare($sql);
    $stmt->execute(['id' => $id]);

    return $stmt->fetch();
}

function getOrderItems(int $id): array
{
    global $pdo;

    $sql = "
        SELECT
            p.nom,
            cp.quantite,
            cp.prix_unitaire,
            (cp.quantite * cp.prix_unitaire) AS subtotal
        FROM commande_plante cp
        JOIN plante p ON cp.plante_id = p.id
        WHERE cp.commande_id = :id
        ORDER BY p.nom ASC
    ";

    $stmt = $pdo->prepare($sql);
    $stmt->execute(['id' => $id]);

    return $stmt->fetchAll();
}