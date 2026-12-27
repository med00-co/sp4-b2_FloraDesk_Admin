
<?php
$pageTitle = $pageTitle ?? 'Dashboard';
$currentPage = $currentPage ?? 'dashboard';
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($pageTitle) ?> | FloraDesk Admin</title>

    <link rel="icon" type="image/png" href="assets/logo.png">
    <link rel="stylesheet" href="assets/css/output.css">
</head>

<body>
    <header>
        <nav>
            <a href="index.php">
                <img src="assets/logo.png" alt="FloraDesk Logo" width="40">
                <span>FloraDesk Admin</span>
            </a>

            <div>
                <a href="index.php">Dashboard</a>
                <a href="plantes.php">Plantes</a>
                <a href="commandes.php">Commandes</a>
            </div>
        </nav>
    </header>

    <main>
