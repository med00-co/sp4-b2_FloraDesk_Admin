<?php

$pageTitle = 'Détails de la commande';
$currentPage = 'commandes';

require_once 'src/commandes.php';

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

if (!$id || $id <= 0) {
    header('Location: commandes.php');
    exit;
}

$commande = getOrderById($id);

if (!$commande) {
    header('Location: commandes.php');
    exit;
}

$items = getOrderItems($id);

$total = 0;

foreach ($items as $item) {
    $total += (float) $item['subtotal'];
}

require_once 'includes/header.php';
?>

<div class="max-w-7xl mx-auto px-6 py-8">

    <div class="flex justify-between items-center mb-8">
        <div>
            <h1 class="text-3xl font-bold text-forest-950">
                Commande #<?= (int) $commande['id'] ?>
            </h1>
            <p class="text-ink-500 mt-2">
                Détails et produits de la commande.
            </p>
        </div>

        <a href="commandes.php"
           class="bg-cream-100 text-forest-950 px-5 py-3 rounded-lg">
            Retour
        </a>
    </div>

    <div class="bg-white rounded-xl shadow p-6 mb-8">
        <h2 class="text-xl font-bold text-forest-950 mb-4">
            Informations de la commande
        </h2>

        <p class="mb-2">
            <strong>Client :</strong>
            <?= htmlspecialchars($commande['client']) ?>
        </p>

        <p class="mb-2">
            <strong>Date :</strong>
            <?= htmlspecialchars($commande['date_commande']) ?>
        </p>

        <p>
            <strong>Statut :</strong>
            <?= htmlspecialchars($commande['statut']) ?>
        </p>
    </div>

    <div class="bg-white rounded-xl shadow overflow-x-auto">
        <table class="w-full text-left">

            <thead class="bg-cream-100 text-forest-950">
                <tr>
                    <th class="p-4">Plante</th>
                    <th class="p-4">Quantité</th>
                    <th class="p-4">Prix unitaire</th>
                    <th class="p-4">Sous-total</th>
                </tr>
            </thead>

            <tbody class="divide-y divide-line-200">

                <?php foreach ($items as $item): ?>
                    <tr>
                        <td class="p-4 font-semibold">
                            <?= htmlspecialchars($item['nom']) ?>
                        </td>

                        <td class="p-4">
                            <?= (int) $item['quantite'] ?>
                        </td>

                        <td class="p-4">
                            <?= number_format((float) $item['prix_unitaire'], 2) ?> DH
                        </td>

                        <td class="p-4">
                            <?= number_format((float) $item['subtotal'], 2) ?> DH
                        </td>
                    </tr>
                <?php endforeach; ?>

                <?php if (empty($items)): ?>
                    <tr>
                        <td colspan="4" class="p-8 text-center text-ink-500">
                            Aucun produit dans cette commande.
                        </td>
                    </tr>
                <?php endif; ?>

            </tbody>

            <tfoot class="bg-cream-100">
                <tr>
                    <td colspan="3" class="p-4 text-right font-bold">
                        Total
                    </td>
                    <td class="p-4 font-bold text-forest-950">
                        <?= number_format($total, 2) ?> DH
                    </td>
                </tr>
            </tfoot>

        </table>
    </div>

</div>

<?php require_once 'includes/footer.php'; ?>