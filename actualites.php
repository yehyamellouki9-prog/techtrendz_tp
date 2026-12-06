<?php
require_once __DIR__ . "/lib/config.php";
require_once __DIR__ . "/lib/pdo.php";
require_once __DIR__ . "/lib/article.php";
require_once __DIR__ . "/lib/category.php";
require_once __DIR__ . "/templates/header.php";

$categories = getCategories($pdo);

// Filtre par catégorie (null = toutes)
$category_id = filter_input(INPUT_GET, "category", FILTER_VALIDATE_INT) ?: null;

// Pagination, avec un numéro de page toujours compris entre 1 et le total
$totalPages = max(1, (int)ceil(getTotalArticles($pdo, $category_id) / _FRONT_ITEM_PER_PAGE_));
$page = min($totalPages, max(1, (int)($_GET["page"] ?? 1)));

$articles = getArticles($pdo, _FRONT_ITEM_PER_PAGE_, $page, $category_id);
?>

<h1>TechTrendz Actualités</h1>

<form method="GET" class="d-flex gap-2 my-3">
    <select name="category" class="form-select w-auto" aria-label="Catégorie">
        <option value="">Toutes les catégories</option>
        <?php foreach ($categories as $category) { ?>
            <option value="<?= $category["id"] ?>" <?= $category_id === (int)$category["id"] ? "selected" : "" ?>><?= htmlspecialchars($category["name"]) ?></option>
        <?php } ?>
    </select>
    <button type="submit" class="btn btn-primary">Filtrer</button>
</form>

<div class="row text-center">
    <?php foreach ($articles as $article) {
        require __DIR__ . "/templates/article_part.php";
    } ?>
    <?php if (!$articles) { ?>
        <p>Aucun article.</p>
    <?php } ?>
</div>

<?php if ($totalPages > 1) { ?>
    <nav aria-label="Pagination">
        <ul class="pagination justify-content-center my-4">
            <?php for ($i = 1; $i <= $totalPages; $i++) { ?>
                <li class="page-item <?= $i === $page ? "active" : "" ?>">
                    <a class="page-link" href="?<?= htmlspecialchars(http_build_query(["category" => $category_id, "page" => $i])) ?>"><?= $i ?></a>
                </li>
            <?php } ?>
        </ul>
    </nav>
<?php } ?>

<?php require_once __DIR__ . "/templates/footer.php"; ?>
