<?php
require_once __DIR__ . "/../lib/config.php";
require_once __DIR__ . "/../lib/session.php";
adminOnly();

require_once __DIR__ . "/../lib/pdo.php";
require_once __DIR__ . "/../lib/tools.php";
require_once __DIR__ . "/../lib/article.php";
require_once __DIR__ . "/templates/header.php";

$article = false;
$errors = [];
$messages = [];
$id = filter_input(INPUT_POST, "id", FILTER_VALIDATE_INT);
if ($id && checkCsrf()) {
    $article = getArticleById($pdo, $id);
}
if ($article) {
    if (deleteArticle($pdo, $id)) {
        deleteArticleImage($article["image"]);
        $messages[] = "L'article a bien été supprimé";
    } else {
        $errors[] = "Une erreur s'est produite lors de la suppression";
    }
} else {
    $errors[] = "L'article n'existe pas";
}
?>
<div class="row text-center my-5">
    <h1>Supression article</h1>
    <?php foreach ($messages as $message) { ?>
        <div class="alert alert-success" role="alert">
            <?= $message; ?>
        </div>
    <?php } ?>
    <?php foreach ($errors as $error) { ?>
        <div class="alert alert-danger" role="alert">
            <?= $error; ?>
        </div>
    <?php } ?>
    <p><a href="articles.php">Retour à la liste</a></p>
</div>

<?php
require_once('templates/footer.php');
