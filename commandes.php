<?php

$pageTitle = 'Gestion des commandes';
$currentPage = 'commandes';

require_once 'src/commandes.php';

$commandes = getAllOrders();

require_once 'includes/header.php';
?>

<div class="max-w-7xl mx-auto px-6 py-8">

    <div class="mb-8">
        <h1 class="text-3xl font-bold text-forest-950">
            Gestion des commandes
        </h1>
        <p class="text-ink-500 mt-2">
            Consultez toutes les commandes et leurs informations.
        </p>
    </div>

    <div class="bg-white rounded-xl shadow overflow-x-auto">
        <table class="w-full text-left">

            <thead class="bg-cream-100 text-forest-950">
                <tr>
                    <th class="p-4">N° Commande</th>
                    <th class="p-4">Client</th>
                    <th class="p-4">Date</th>
                    <th class="p-4">Statut</th>
                    <th class="p-4">Total</th>
                    <th class="p-4">Actions</th>
                </tr>
            </thead>

            <tbody class="divide-y divide-line-200">

                <?php foreach ($commandes as $commande): ?>
                    <tr class="hover:bg-cream-50">

                        <td class="p-4 font-semibold">
                            #<?= (int) $commande['id'] ?>
                        </td>

                        <td class="p-4">
                            <?= htmlspecialchars($commande['client']) ?>
                        </td>

                        <td class="p-4">
                            <?= htmlspecialchars($commande['date_commande']) ?>
                        </td>

                        <td class="p-4">
                            <?= htmlspecialchars($commande['statut']) ?>
                        </td>

                        <td class="p-4 font-semibold">
                            <?= number_format((float) $commande['total'], 2) ?> DH
                        </td>
                        <td class="p-4">
                            <a href="detail-commande.php?id=<?= (int) $commande['id'] ?>"
                            class="text-leaf-600 hover:text-leaf-500 font-semibold">
                                Voir détails
                            </a>
                        </td>

                    </tr>
                <?php endforeach; ?>

                <?php if (empty($commandes)): ?>
                    <tr>
                        <td colspan="6" class="p-8 text-center text-ink-500">
                            Aucune commande trouvée.
                        </td>
                    </tr>
                <?php endif; ?>

            </tbody>
        </table>
    </div>

</div>

<?php require_once 'includes/footer.php'; ?>