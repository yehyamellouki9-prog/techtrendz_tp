<?php
require_once __DIR__ . "/../lib/config.php";
require_once __DIR__ . "/../lib/session.php";
adminOnly();

require_once __DIR__ . "/../lib/pdo.php";
require_once __DIR__ . "/../lib/article.php";
require_once __DIR__ . "/templates/header.php";

$totalPages = max(1, (int)ceil(getTotalArticles($pdo) / _ADMIN_ITEM_PER_PAGE_));
$page = min($totalPages, max(1, (int)($_GET['page'] ?? 1)));
$articles = getArticles($pdo, _ADMIN_ITEM_PER_PAGE_, $page);

?>

<h1 class="display-5 fw-bold text-body-emphasis">Articles</h1>
<div class="d-flex gap-2 justify-content-left py-5">
  <a class="btn btn-primary d-inline-flex align-items-left" href="article.php">
    Ajouter un article
  </a>
</div>
<table class="table">
  <thead>
    <tr>
      <th scope="col">#</th>
      <th scope="col">Titre</th>
      <th scope="col">Actions</th>
    </tr>
  </thead>
  <tbody>
    <?php foreach ($articles as $article) { ?>
      <tr>
        <th scope="row"><?= $article['id'] ?></th>
        <td><?= htmlspecialchars($article['title']) ?></td>
        <td>
          <a href="article.php?id=<?= $article['id'] ?>">Modifier</a>
          |
          <form method="POST" action="article_delete.php" class="d-inline" onsubmit="return confirm('Êtes-vous sûr de vouloir supprimer cet article ?')">
            <?= csrfField() ?>
            <input type="hidden" name="id" value="<?= $article['id'] ?>">
            <button type="submit" class="btn btn-link p-0 align-baseline">Supprimer</button>
          </form>
        </td>
      </tr>
    <?php } ?>
  </tbody>
</table>

<nav aria-label="Pagination">
  <ul class="pagination">
    <?php for ($i = 1; $i <= $totalPages; $i++) { ?>
      <li class="page-item <?= $i === $page ? 'active' : '' ?>"><a class="page-link" href="?page=<?= $i ?>"><?= $i ?></a></li>
    <?php } ?>
  </ul>
</nav>


<?php require_once __DIR__ . "/templates/footer.php"; ?>