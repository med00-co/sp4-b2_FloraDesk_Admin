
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

<h1>Dashboard</h1>
<p>Bienvenue dans votre espace d'administration FloraDesk.</p>

<section class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">

    <div class="bg-white p-6 rounded-xl shadow">
        <h2>Total Plantes</h2>
        <p><?= $totalPlants ?></p>
    </div>

    <div class="bg-white p-6 rounded-xl shadow">
        <h2>Stock Total</h2>
        <p><?= $totalStock ?></p>
    </div>

    <div class="bg-white p-6 rounded-xl shadow">
        <h2>Valeur du Stock</h2>
        <p><?= number_format($stockValue, 2) ?> DH</p>
    </div>

    <div class="bg-white p-6 rounded-xl shadow">
        <h2>Plantes en Alerte</h2>
        <p><?= $criticalPlants ?></p>
    </div>

    <div class="bg-white p-6 rounded-xl shadow">
        <h2>Chiffre d'Affaires</h2>
        <p><?= number_format($totalRevenue, 2) ?> DH</p>
    </div>

</section>

<?php require_once 'includes/footer.php'; ?>
