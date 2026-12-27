<?php

require_once __DIR__ . '/../config.php';

function getTotalPlants() 
{
     global $pdo;

     $sql = " SELECT COUNT(*) FROM plante ";

     $stmt = $pdo->query($sql);

     return $stmt->fetchColumn();
}

function getTotalStock(): int 
{
    global $pdo;

    $sql = " SELECT SUM(stock) FROM plante ";

    $stmt = $pdo->query($sql);
    
    return (int) $stmt->fetchColumn();
}

function getStockValue() : float 
{
    global $pdo;

    $sql = "SELECT SUM(prix_vente * stock) FROM plante ";

    $stmt = $pdo->query($sql);

    return (float) $stmt->fetchColumn();
}

function getCriticalPlantsCount(): int
{
    global $pdo;

    $sql = "
        SELECT COUNT(*)
        FROM plante
        WHERE stock <= seuil_alerte
    ";

    $stmt = $pdo->query($sql);

    return (int) $stmt->fetchColumn();
}

function getTotalRevenue(): float
{
    global $pdo;

    $sql = "
        SELECT SUM(cp.quantite * cp.prix_unitaire)
        FROM commande_plante cp
        JOIN commande c ON c.id = cp.commande_id
        WHERE c.statut = 'livrée'
    ";

    $stmt = $pdo->query($sql);

    return (float) $stmt->fetchColumn();
}