<?php
require_once __DIR__ . "/../lib/config.php";
require_once __DIR__ . "/../lib/session.php";
adminOnly();

require_once __DIR__ . "/../lib/pdo.php";
require_once __DIR__ . "/../lib/tools.php";
require_once __DIR__ . "/../lib/article.php";
require_once __DIR__ . "/../lib/category.php";
require_once __DIR__ . "/templates/header.php";


$errors = [];
$messages = [];
$article = [
    'title' => '',
    'content' => '',
    'category_id' => ''
];

$categories = getCategories($pdo);

$id = null;
if (isset($_GET['id'])) {
    //requête pour récupérer les données de l'article en cas de modification
    $id = (int)$_GET['id'];
    $article = getArticleById($pdo, $id);
    if ($article === false) {
        $errors[] = "L'article n'existe pas";
    }
    $pageTitle = "Formulaire modification article";
} else {
    $pageTitle = "Formulaire ajout article";
}

if (isset($_POST['saveArticle']) && $article !== false) {
    $title = trim($_POST['title'] ?? '');
    $content = trim($_POST['content'] ?? '');
    $category_id = (int)($_POST['category_id'] ?? 0);
    // Image actuelle lue en base (on ne fait pas confiance au formulaire)
    $oldImage = $article['image'] ?? null;
    $fileName = $oldImage;
    $upload = null;

    if (!checkCsrf()) {
        $errors[] = 'Formulaire expiré, veuillez réessayer';
    }
    if ($title === '' || mb_strlen($title) > 255) {
        $errors[] = 'Le titre est obligatoire (255 caractères maximum)';
    }
    if ($content === '') {
        $errors[] = 'Le contenu est obligatoire';
    }
    if (!in_array($category_id, array_map('intval', array_column($categories, 'id')), true)) {
        $errors[] = "La catégorie n'est pas valide";
    }

    $fileError = $_FILES['file']['error'] ?? UPLOAD_ERR_NO_FILE;
    if ($fileError === UPLOAD_ERR_OK) {
        $checkImage = getimagesize($_FILES['file']['tmp_name']);
        $extensions = [IMAGETYPE_JPEG => 'jpg', IMAGETYPE_PNG => 'png', IMAGETYPE_GIF => 'gif', IMAGETYPE_WEBP => 'webp'];
        if ($checkImage !== false && isset($extensions[$checkImage[2]])) {
            // L'extension dépend du contenu réel du fichier, pas du nom envoyé
            $upload = uniqid() . '-' . slugify(pathinfo($_FILES['file']['name'], PATHINFO_FILENAME)) . '.' . $extensions[$checkImage[2]];
        } else {
            $errors[] = 'Le fichier doit être une image (jpg, png, gif ou webp)';
        }
    } elseif ($fileError !== UPLOAD_ERR_NO_FILE) {
        $errors[] = "Le fichier n'a pas été uploadé (fichier trop volumineux ?)";
    }

    if (!$errors) {
        if ($upload !== null) {
            if (move_uploaded_file($_FILES['file']['tmp_name'], dirname(__DIR__) . _ARTICLES_IMAGES_FOLDER_ . $upload)) {
                $fileName = $upload;
            } else {
                $errors[] = "Le fichier n'a pas été uploadé";
            }
        } elseif (isset($_POST['delete_image'])) {
            $fileName = null;
        }
    }

    /* On stocke les données envoyées pour les réafficher dans les champs
       en cas d'erreur */
    $article = [
        'title' => $title,
        'content' => $content,
        'category_id' => $category_id,
        'image' => $errors ? $oldImage : $fileName
    ];

    if (!$errors) {
        if (saveArticle($pdo, $title, $content, $fileName, $category_id, $id)) {
            // L'ancienne image n'est supprimée qu'après la sauvegarde
            if ($oldImage !== $fileName) {
                deleteArticleImage($oldImage);
            }
            $messages[] = "L'article a bien été sauvegardé";
            if ($id === null) {
                $article = ['title' => '', 'content' => '', 'category_id' => ''];
            }
        } else {
            $errors[] = "L'article n'a pas été sauvegardé";
        }
    }
}

?>
<h1><?= $pageTitle; ?></h1>

<?php foreach ($messages as $message) { ?>
    <div class="alert alert-success" role="alert">
        <?= htmlspecialchars($message) ?>
    </div>
<?php } ?>
<?php foreach ($errors as $error) { ?>
    <div class="alert alert-danger" role="alert">
        <?= htmlspecialchars($error) ?>
    </div>
<?php } ?>
<?php if ($article !== false) { ?>
    <form method="POST" enctype="multipart/form-data">
        <?= csrfField() ?>
        <div class="mb-3">
            <label for="title" class="form-label">Titre</label>
            <input type="text" class="form-control" id="title" name="title" value="<?= htmlspecialchars($article['title']) ?>">
        </div>
        <div class="mb-3">
            <label for="content" class="form-label">Contenu</label>
            <textarea class="form-control" id="content" name="content" rows="8"><?= htmlspecialchars($article['content']) ?></textarea>
        </div>
        <div class="mb-3">
            <label for="category" class="form-label">Catégorie</label>
            <select name="category_id" id="category" class="form-select">
                <?php foreach ($categories as $category) { ?>
                    <option value="<?= $category['id'] ?>" <?php if (isset($article['category_id']) && $article['category_id'] == $category['id']) { ?>selected="selected" <?php }; ?>><?= htmlspecialchars($category['name']) ?></option>
                <?php } ?>
            </select>
        </div>

        <?php if (isset($_GET['id']) && isset($article['image'])) { ?>
            <p>
                <img src="<?= htmlspecialchars(getArticleImagePath($article['image'])) ?>" alt="<?= htmlspecialchars($article['title']) ?>" width="100">
                <label for="delete_image">Supprimer l'image</label>
                <input type="checkbox" name="delete_image" id="delete_image">
            </p>
        <?php } ?>
        <p>
            <input type="file" name="file" id="file">
        </p>

        <input type="submit" name="saveArticle" class="btn btn-primary" value="Enregistrer">

    </form>

<?php } ?>



<?php require_once __DIR__ . "/templates/footer.php"; ?>