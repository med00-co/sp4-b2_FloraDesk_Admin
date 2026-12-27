
<?php

$pageTitle = 'Gestion des plantes';
$currentPage = 'plantes';

require_once 'src/plantes.php';

$plantes = getAllPlants();

require_once 'includes/header.php';

?>

<div class="max-w-7xl mx-auto px-6 py-8">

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

                    </tr>

                <?php endforeach; ?>

                <?php if (empty($plantes)): ?>
                    <tr>
                        <td colspan="6" class="p-8 text-center text-ink-500">
                            Aucune plante trouvée.
                        </td>
                    </tr>
                <?php endif; ?>

            </tbody>

        </table>

    </div>

</div>

<?php require_once 'includes/footer.php'; ?>
