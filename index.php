
<?php

$pageTitle = 'Dashboard';
$currentPage = 'dashboard';

require_once 'src/dashboard.php';

$totalPlants = getTotalPlants();
$totalStock = getTotalStock();
$stockValue = getStockValue();
$criticalPlants = getCriticalPlantsCount();
$totalRevenue = getTotalRevenue();

require_once 'includes/header.php';

?>

<div class="max-w-7xl mx-auto px-6 py-10">

    <!-- Welcome Section -->
    <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4 mb-10">
        <div>
            <p class="text-leaf-600 font-semibold mb-2">
                ESPACE ADMINISTRATION
            </p>

            <h1 class="text-3xl md:text-4xl font-bold text-forest-950">
                Bonjour, bienvenue ! 
            </h1>

            <p class="text-ink-500 mt-2">
                Voici un aperçu de votre activité FloraDesk.
            </p>
        </div>

        <a href="ajouter-plante.php"
           class="inline-flex items-center justify-center gap-2 bg-leaf-600 text-white px-6 py-3 rounded-xl font-semibold hover:bg-leaf-500 transition-colors duration-200">
            <span>+</span>
            Ajouter une plante
        </a>
    </div>

    <!-- Statistics -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6 mb-10">

        <!-- Total Plants -->
        <div class="bg-white p-6 rounded-2xl shadow-sm border border-line-200">
            <div class="flex justify-between items-start">
                <div>
                    <p class="text-ink-500 font-medium">Total Plantes</p>
                    <h2 class="text-3xl font-bold text-forest-950 mt-3">
                        <?= (int) $totalPlants ?>
                    </h2>
                </div>
                <div class="bg-leaf-100 text-leaf-600 p-3 rounded-xl text-xl">
                    🌱
                </div>
            </div>
            <p class="text-sm text-ink-500 mt-4">Plantes dans votre catalogue</p>
        </div>

        <!-- Total Stock -->
        <div class="bg-white p-6 rounded-2xl shadow-sm border border-line-200">
            <div class="flex justify-between items-start">
                <div>
                    <p class="text-ink-500 font-medium">Stock Total</p>
                    <h2 class="text-3xl font-bold text-forest-950 mt-3">
                        <?= (int) $totalStock ?>
                    </h2>
                </div>
                <div class="bg-blue-100 text-blue-600 p-3 rounded-xl text-xl">
                    📦
                </div>
            </div>
            <p class="text-sm text-ink-500 mt-4">Unités disponibles</p>
        </div>

        <!-- Stock Value -->
        <div class="bg-white p-6 rounded-2xl shadow-sm border border-line-200">
            <div class="flex justify-between items-start">
                <div>
                    <p class="text-ink-500 font-medium">Valeur du Stock</p>
                    <h2 class="text-3xl font-bold text-forest-950 mt-3">
                        <?= number_format((float) $stockValue, 2) ?>
                        <span class="text-base">DH</span>
                    </h2>
                </div>
                <div class="bg-purple-100 text-purple-600 p-3 rounded-xl text-xl">
                    💰
                </div>
            </div>
            <p class="text-sm text-ink-500 mt-4">Valeur totale du stock actuel</p>
        </div>

        <!-- Critical Plants -->
        <div class="bg-white p-6 rounded-2xl shadow-sm border border-line-200">
            <div class="flex justify-between items-start">
                <div>
                    <p class="text-ink-500 font-medium">Plantes en Alerte</p>
                    <h2 class="text-3xl font-bold text-alert-600 mt-3">
                        <?= (int) $criticalPlants ?>
                    </h2>
                </div>
                <div class="bg-alert-100 text-alert-600 p-3 rounded-xl text-xl">
                    ⚠️
                </div>
            </div>
            <p class="text-sm text-ink-500 mt-4">Plantes nécessitant un réapprovisionnement</p>
        </div>

        <!-- Revenue -->
        <div class="bg-white p-6 rounded-2xl shadow-sm border border-line-200">
            <div class="flex justify-between items-start">
                <div>
                    <p class="text-ink-500 font-medium">Chiffre d'Affaires</p>
                    <h2 class="text-3xl font-bold text-forest-950 mt-3">
                        <?= number_format((float) $totalRevenue, 2) ?>
                        <span class="text-base">DH</span>
                    </h2>
                </div>
                <div class="bg-green-100 text-green-600 p-3 rounded-xl text-xl">
                    📈
                </div>
            </div>
            <p class="text-sm text-ink-500 mt-4">Total des commandes livrées</p>
        </div>

    </div>

    <!-- Quick Navigation -->
    <div class="mb-6">
        <h2 class="text-2xl font-bold text-forest-950">
            Accès rapide
        </h2>
        <p class="text-ink-500 mt-2">
            Gérez facilement les différentes sections de votre application.
        </p>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

        <!-- Plants -->
        <a href="plantes.php"
           class="group bg-white p-6 rounded-2xl border border-line-200 shadow-sm hover:shadow-md hover:border-leaf-600 transition-all duration-200">

            <div class="flex items-center justify-between">
                <div class="flex items-center gap-4">
                    <div class="bg-leaf-100 text-leaf-600 p-4 rounded-xl text-2xl">
                        🌿
                    </div>

                    <div>
                        <h3 class="text-lg font-bold text-forest-950">
                            Gestion des plantes
                        </h3>
                        <p class="text-ink-500 text-sm mt-1">
                            Consulter, ajouter, modifier et supprimer des plantes.
                        </p>
                    </div>
                </div>

                <span class="text-leaf-600 text-xl group-hover:translate-x-1 transition-transform">
                    →
                </span>
            </div>
        </a>

        <!-- Orders -->
        <a href="commandes.php"
           class="group bg-white p-6 rounded-2xl border border-line-200 shadow-sm hover:shadow-md hover:border-leaf-600 transition-all duration-200">

            <div class="flex items-center justify-between">
                <div class="flex items-center gap-4">
                    <div class="bg-blue-100 text-blue-600 p-4 rounded-xl text-2xl">
                        🧾
                    </div>

                    <div>
                        <h3 class="text-lg font-bold text-forest-950">
                            Gestion des commandes
                        </h3>
                        <p class="text-ink-500 text-sm mt-1">
                            Consulter les commandes et leurs détails.
                        </p>
                    </div>
                </div>

                <span class="text-leaf-600 text-xl group-hover:translate-x-1 transition-transform">
                    →
                </span>
            </div>
        </a>

    </div>

</div>

<?php require_once 'includes/footer.php'; ?>
