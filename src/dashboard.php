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
