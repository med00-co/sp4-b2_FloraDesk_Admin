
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

<body class="min-h-screen bg-cream-50 text-ink-900 flex flex-col">

    <header class="bg-white border-b border-line-200 sticky top-0 z-50">
        <nav class="max-w-7xl mx-auto px-6 py-4 flex flex-wrap items-center justify-between gap-4">

            <!-- Logo -->
            <a href="index.php" class="flex items-center gap-3">
                <img src="assets/logo.png"
                     alt="FloraDesk Logo"
                     class="w-11 h-11 object-contain">

                <div>
                    <span class="block text-xl font-bold text-forest-950">
                        FloraDesk
                    </span>
                    <span class="block text-xs text-ink-500">
                        Administration
                    </span>
                </div>
            </a>

            <!-- Navigation -->
            <div class="flex items-center gap-2 flex-wrap">

                <a href="index.php"
                   class="<?= $currentPage === 'dashboard'
                       ? 'bg-leaf-100 text-leaf-700'
                       : 'text-ink-600 hover:bg-cream-100 hover:text-forest-950' ?>
                       px-4 py-2 rounded-lg font-semibold transition-colors duration-200">
                    Dashboard
                </a>

                <a href="plantes.php"
                   class="<?= $currentPage === 'plantes'
                       ? 'bg-leaf-100 text-leaf-700'
                       : 'text-ink-600 hover:bg-cream-100 hover:text-forest-950' ?>
                       px-4 py-2 rounded-lg font-semibold transition-colors duration-200">
                    Plantes
                </a>

                <a href="commandes.php"
                   class="<?= $currentPage === 'commandes'
                       ? 'bg-leaf-100 text-leaf-700'
                       : 'text-ink-600 hover:bg-cream-100 hover:text-forest-950' ?>
                       px-4 py-2 rounded-lg font-semibold transition-colors duration-200">
                    Commandes
                </a>

            </div>

        </nav>
    </header>

    <main class="flex-1">
