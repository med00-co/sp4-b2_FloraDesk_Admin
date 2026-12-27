
<?php

$pageTitle = 'Gestion des plantes';
$currentPage = 'plantes';

require_once 'src/plantes.php';
require_once 'src/categories.php';

$deleteMessage = '';
$deleteSuccess = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['delete_id'])) {

    $deleteId = filter_var($_POST['delete_id'], FILTER_VALIDATE_INT);

    if ($deleteId && $deleteId > 0) {
        if (deletePlant($deleteId)) {
            $deleteMessage = "La plante a été supprimée avec succès.";
            $deleteSuccess = true;
        } else {
            $deleteMessage = "Impossible de supprimer cette plante : elle est utilisée dans une commande.";
        }
    }
}

$search = trim($_GET['search'] ?? '');
$categoryId = (int) ($_GET['category'] ?? 0);

$plantes = getAllPlants($search, $categoryId);
$categories = getAllCategories();

require_once 'includes/header.php';

?>

<div class="max-w-7xl mx-auto px-6 py-8">
    <?php if ($deleteMessage !== ''): ?>
        <div class="<?= $deleteSuccess
            ? 'bg-green-100 text-green-700 border border-green-300'
            : 'bg-red-100 text-red-700 border border-red-300' ?>
            p-4 rounded-lg mb-6">
            <?= htmlspecialchars($deleteMessage) ?>
        </div>
    <?php endif; ?>

    <form method="GET" action="plantes.php"
        class="bg-white p-5 rounded-xl shadow mb-6 flex flex-wrap gap-4">

        <input
            type="text"
            name="search"
            placeholder="Rechercher une plante..."
            value="<?= htmlspecialchars($search) ?>"
            class="border border-line-200 rounded-lg px-4 py-2 flex-1"
        >

        <select name="category"
                class="border border-line-200 rounded-lg px-4 py-2">

            <option value="0">Toutes les catégories</option>

            <?php foreach ($categories as $category): ?>
                <option
                    value="<?= (int) $category['id'] ?>"
                    <?= $categoryId === (int) $category['id'] ? 'selected' : '' ?>
                >
                    <?= htmlspecialchars($category['nom']) ?>
                </option>
            <?php endforeach; ?>

        </select>

        <button type="submit"
                class="bg-leaf-600 text-white px-5 py-3 rounded-lg hover:bg-leaf-500 transition-colors duration-200 cursor-pointer">
            Rechercher
        </button>

        <a href="plantes.php"
        class="bg-cream-100 text-forest-950 px-5 py-2 rounded-lg">
            Réinitialiser
        </a>

    </form>

    <div class="flex justify-between items-center mb-8">
        <div>
            <h1 class="text-3xl font-bold text-forest-950">
                Gestion des plantes
            </h1>
            <p class="text-ink-500 mt-2">
                Consultez et gérez votre catalogue de plantes.
            </p>
        </div>

        <span class="bg-leaf-100 text-leaf-600 px-4 py-2 rounded-lg font-semibold">
            <?= count($plantes) ?> plantes
        </span>

        <a href="ajouter-plante.php"
        class="bg-leaf-600 text-white px-5 py-3 rounded-lg hover:bg-leaf-500 transition-colors duration-200 cursor-pointer">
            + Ajouter une plante
        </a>
    </div>

    <div class="bg-white rounded-xl shadow overflow-x-auto">

        <table class="w-full text-left">

            <thead class="bg-cream-100 text-forest-950">
                <tr>
                    <th class="p-4">Nom</th>
                    <th class="p-4">Catégorie</th>
                    <th class="p-4">Prix de vente</th>
                    <th class="p-4">Stock</th>
                    <th class="p-4">Seuil d'alerte</th>
                    <th class="p-4">Statut</th>
                    <th class="p-4">Actions</th>
                </tr>
            </thead>

            <tbody class="divide-y divide-line-200">

                <?php foreach ($plantes as $plante): ?>

                    <?php $isCritical = $plante['stock'] <= $plante['seuil_alerte']; ?>

                    <tr class="hover:bg-cream-50">

                        <td class="p-4 font-semibold text-ink-900">
                            <?= htmlspecialchars($plante['nom']) ?>
                        </td>

                        <td class="p-4 text-ink-700">
                            <?= htmlspecialchars($plante['categorie']) ?>
                        </td>

                        <td class="p-4">
                            <?= number_format((float) $plante['prix_vente'], 2) ?> DH
                        </td>

                        <td class="p-4">
                            <?= (int) $plante['stock'] ?>
                        </td>

                        <td class="p-4">
                            <?= (int) $plante['seuil_alerte'] ?>
                        </td>

                        <td class="p-4">
                            <?php if ($isCritical): ?>
                                <span class="bg-alert-100 text-alert-600 px-3 py-1 rounded-full text-sm font-semibold">
                                    Critique
                                </span>
                            <?php else: ?>
                                <span class="bg-leaf-100 text-leaf-600 px-3 py-1 rounded-full text-sm font-semibold">
                                    Normal
                                </span>
                            <?php endif; ?>
                        </td>
                        <td class="p-4">
                            <div class="flex gap-3 items-center">
                                <a href="modifier-plante.php?id=<?= (int) $plante['id'] ?>"
                                class="text-leaf-600 hover:text-leaf-500 font-semibold">
                                    Modifier
                                </a>

                                <form method="POST"
                                    onsubmit="return confirm('Voulez-vous vraiment supprimer cette plante ?');">
                                    <input type="hidden" name="delete_id"
                                        value="<?= (int) $plante['id'] ?>">

                                    <button type="submit"
                                            class="text-alert-600 hover:text-red-700 font-semibold cursor-pointer">
                                        Supprimer
                                    </button>
                                </form>
                            </div>
                        </td>

                    </tr>

                <?php endforeach; ?>

                <?php if (empty($plantes)): ?>
                    <tr>
                        <td colspan="7" class="p-8 text-center text-ink-500">
                            Aucune plante trouvée.
                        </td>
                    </tr>
                <?php endif; ?>

            </tbody>

        </table>

    </div>

</div>

<?php require_once 'includes/footer.php'; ?>
