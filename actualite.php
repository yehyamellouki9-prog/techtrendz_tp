<?php
require_once __DIR__ . "/lib/config.php";
require_once __DIR__ . "/lib/session.php";
require_once __DIR__ . "/lib/pdo.php";
require_once __DIR__ . "/lib/article.php";
require_once __DIR__ . "/lib/comment.php";

$errors = [];
$messages = [];
$article = false;

$id = filter_input(INPUT_GET, "id", FILTER_VALIDATE_INT);
if ($id) {
    $article = getArticleById($pdo, $id);
}

if (!$article) {
    http_response_code(404);
} elseif (isset($_POST["addComment"]) && isset($_SESSION["user"])) {
    $content = trim($_POST["content"] ?? "");
    if (!checkCsrf()) {
        $errors[] = "Formulaire expiré, veuillez réessayer";
    } elseif ($content === "" || strlen($content) > 2000) {
        $errors[] = "Le commentaire doit contenir entre 1 et 2000 caractères";
    } elseif (addComment($pdo, $id, (int)$_SESSION["user"]["id"], $content)) {
        // Redirection pour éviter un double envoi en rafraîchissant la page
        header("Location: actualite.php?id=" . $id . "#commentaires");
        exit();
    } else {
        $errors[] = "Le commentaire n'a pas été enregistré";
    }
}

require_once __DIR__ . "/templates/header.php";
?>

<?php if (!$article) { ?>
    <h1>Article introuvable</h1>
    <p><a href="actualites.php">Retour aux actualités</a></p>
<?php } else { ?>
    <div class="row flex-lg-row-reverse align-items-center g-5 py-5">
        <div class="col-10 col-sm-8 col-lg-6">
            <img src="<?= htmlspecialchars(getArticleImagePath($article["image"])) ?>" class="d-block mx-lg-auto img-fluid" alt="<?= htmlspecialchars($article["title"]) ?>" width="700" height="500" loading="lazy">
        </div>
        <div class="col-lg-6">
            <h1 class="display-5 fw-bold text-body-emphasis lh-1 mb-3"><?= htmlspecialchars($article["title"]) ?></h1>
            <p class="lead"><?= nl2br(htmlspecialchars($article["content"])) ?></p>
        </div>
    </div>

    <section id="commentaires">
        <h2>Commentaires</h2>
        <?php foreach ($messages as $message) { ?>
        <div class="alert alert-success" role="alert"><?= htmlspecialchars($message) ?></div>
    <?php } ?>
    <?php foreach ($errors as $error) { ?>
        <div class="alert alert-danger" role="alert"><?= htmlspecialchars($error) ?></div>
    <?php } ?>

        <?php if (isset($_SESSION["user"])) { ?>
            <form method="POST" class="mb-4">
                <?= csrfField() ?>
                <label for="content" class="form-label">Votre commentaire</label>
                <textarea class="form-control mb-2" id="content" name="content" rows="3" maxlength="2000" required></textarea>
                <input type="submit" name="addComment" class="btn btn-primary" value="Publier">
            </form>
        <?php } else { ?>
            <p><a href="login.php">Connectez-vous</a> pour ajouter un commentaire.</p>
        <?php } ?>

        <?php $comments = getCommentsByArticle($pdo, $article["id"]); ?>
        <?php if (!$comments) { ?>
            <p>Aucun commentaire pour le moment.</p>
        <?php } ?>
        <?php foreach ($comments as $comment) { ?>
            <div class="card mb-2">
                <div class="card-body">
                    <h6 class="card-subtitle mb-2 text-body-secondary">
                        <?= htmlspecialchars($comment["first_name"] . " " . $comment["last_name"]) ?>
                        - <?= date("d/m/Y H:i", strtotime($comment["created_at"])) ?>
                    </h6>
                    <p class="card-text"><?= nl2br(htmlspecialchars($comment["content"])) ?></p>
                </div>
            </div>
        <?php } ?>
    </section>
<?php } ?>

<?php require_once __DIR__ . "/templates/footer.php"; ?>
