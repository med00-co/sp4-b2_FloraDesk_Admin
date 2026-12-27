<?php

require_once __DIR__ . '/../config.php';

function getTotalPlants() 
{
     global $pdo;

     $sql = " SELECT COUNT(*) FROM plante ";

     $stmt = $pdo->query($sql);

     return $stmt->fetchColumn();
}