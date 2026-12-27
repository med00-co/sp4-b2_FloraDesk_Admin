
<?php

$pageTitle = 'Modifier une plante';
$currentPage = 'plantes';

require_once 'src/plantes.php';
require_once 'src/categories.php';

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

if (!$id || $id <= 0) {
    header('Location: plantes.php');
    exit;
}

$plante = getPlantById($id);

if (!$plante) {
    header('Location: plantes.php');
    exit;
}

$categories = getAllCategories();

$nom = $plante['nom'];
$prix = $plante['prix_vente'];
$stock = $plante['stock'];
$seuil = $plante['seuil_alerte'];
$categorieId = $plante['categorie_id'];

$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $nom = trim($_POST['nom'] ?? '');
    $prix = $_POST['prix'] ?? '';
    $stock = $_POST['stock'] ?? '';
    $seuil = $_POST['seuil'] ?? '';
    $categorieId = $_POST['categorie_id'] ?? '';

    if ($nom === '') {
        $errors[] = "Le nom est obligatoire.";
    }

    if (!is_numeric($prix) || (float) $prix <= 0) {
        $errors[] = "Le prix doit être supérieur à 0.";
    }

    if (filter_var($stock, FILTER_VALIDATE_INT) === false || (int) $stock < 0) {
        $errors[] = "Le stock doit être un entier positif ou nul.";
    }

    if (filter_var($seuil, FILTER_VALIDATE_INT) === false || (int) $seuil < 0) {
        $errors[] = "Le seuil doit être un entier positif ou nul.";
    }

    $validCategoryIds = array_map(
        'intval',
        array_column($categories, 'id')
    );

    if (
        filter_var($categorieId, FILTER_VALIDATE_INT) === false ||
        !in_array((int) $categorieId, $validCategoryIds, true)
    ) {
        $errors[] = "Veuillez choisir une catégorie valide.";
    }

    if (empty($errors)) {

        updatePlant(
            $id,
            $nom,
            (float) $prix,
            (int) $stock,
            (int) $seuil,
            (int) $categorieId
        );

        header('Location: plantes.php');
        exit;
    }
}

require_once 'includes/header.php';

?>

<div class="max-w-3xl mx-auto px-6 py-8">

    <h1 class="text-3xl font-bold text-forest-950 mb-6">
        Modifier une plante
    </h1>

    <?php if (!empty($errors)): ?>
        <div class="bg-alert-100 text-alert-600 p-4 rounded-lg mb-6">
            <ul>
                <?php foreach ($errors as $error): ?>
                    <li><?= htmlspecialchars($error) ?></li>
                <?php endforeach; ?>
            </ul>
        </div>
    <?php endif; ?>

    <form method="POST" class="bg-white p-6 rounded-xl shadow space-y-5">

        <div>
            <label class="block mb-2">Nom</label>
            <input type="text" name="nom"
                   value="<?= htmlspecialchars((string) $nom) ?>"
                   class="w-full border rounded-lg p-3">
        </div>

        <div>
            <label class="block mb-2">Prix de vente (DH)</label>
            <input type="number" step="0.01" name="prix"
                   value="<?= htmlspecialchars((string) $prix) ?>"
                   class="w-full border rounded-lg p-3">
        </div>

        <div>
            <label class="block mb-2">Stock</label>
            <input type="number" name="stock"
                   value="<?= htmlspecialchars((string) $stock) ?>"
                   class="w-full border rounded-lg p-3">
        </div>

        <div>
            <label class="block mb-2">Seuil d'alerte</label>
            <input type="number" name="seuil"
                   value="<?= htmlspecialchars((string) $seuil) ?>"
                   class="w-full border rounded-lg p-3">
        </div>

        <div>
            <label class="block mb-2">Catégorie</label>
            <select name="categorie_id" class="w-full border rounded-lg p-3">

                <?php foreach ($categories as $category): ?>
                    <option value="<?= (int) $category['id'] ?>"
                        <?= (int) $categorieId === (int) $category['id'] ? 'selected' : '' ?>>
                        <?= htmlspecialchars($category['nom']) ?>
                    </option>
                <?php endforeach; ?>

            </select>
        </div>

        <div class="flex gap-3">
            <button type="submit"
                    class="bg-leaf-600 text-white px-6 py-3 rounded-lg hover:bg-leaf-500 transition-colors duration-200 cursor-pointer">
                Enregistrer
            </button>

            <a href="plantes.php"
               class="bg-cream-100 text-forest-950 px-6 py-3 rounded-lg hover:bg-cream-200 transition-colors duration-200">
                Annuler
            </a>
        </div>

    </form>

</div>

<?php require_once 'includes/footer.php'; ?>
