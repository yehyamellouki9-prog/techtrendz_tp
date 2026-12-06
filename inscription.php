<?php
require_once 'lib/config.php';
require_once 'lib/session.php';
require_once 'lib/tools.php';
require_once 'lib/pdo.php';
require_once 'lib/user.php';

require_once 'templates/header.php';

$errors = [];
$messages = [];
if (isset($_POST['addUser'])) {
    $first_name = trim($_POST['first_name'] ?? '');
    $last_name = trim($_POST['last_name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    if (!checkCsrf()) {
        $errors[] = 'Formulaire expiré, veuillez réessayer';
    }
    if ($first_name === '' || $last_name === '') {
        $errors[] = 'Le prénom et le nom sont obligatoires';
    }
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = "L'adresse e-mail n'est pas valide";
    } elseif (getUserByEmail($pdo, $email)) {
        $errors[] = 'Un compte existe déjà avec cette adresse e-mail';
    }
    if (strlen($password) < 8) {
        $errors[] = 'Le mot de passe doit contenir au moins 8 caractères';
    }

    if (!$errors) {
        if (addUser($pdo, $first_name, $last_name, $email, $password)) {
            $messages[] = 'Merci pour votre inscription';
        } else {
            $errors[] = "Une erreur s'est produite lors de votre inscription";
        }
    }
}

?>
    <h1>Inscription</h1>


    <?php foreach ($messages as $message) { ?>
        <div class="alert alert-success" role="alert"><?= htmlspecialchars($message) ?></div>
    <?php } ?>
    <?php foreach ($errors as $error) { ?>
        <div class="alert alert-danger" role="alert"><?= htmlspecialchars($error) ?></div>
    <?php } ?>

    <form method="POST">
        <?= csrfField() ?>
        <div class="mb-3">
            <label for="first_name" class="form-label">Prénom</label>
            <input type="text" class="form-control" id="first_name" name="first_name" value="<?= $errors ? htmlspecialchars($_POST['first_name'] ?? '') : '' ?>" required>
        </div>
        <div class="mb-3">
            <label for="last_name" class="form-label">Nom</label>
            <input type="text" class="form-control" id="last_name" name="last_name" value="<?= $errors ? htmlspecialchars($_POST['last_name'] ?? '') : '' ?>" required>
        </div>
        <div class="mb-3">
            <label for="email" class="form-label">Email</label>
            <input type="email" class="form-control" id="email" name="email" value="<?= $errors ? htmlspecialchars($_POST['email'] ?? '') : '' ?>" required>
        </div>
        <div class="mb-3">
            <label for="password" class="form-label">Mot de passe</label>
            <input type="password" class="form-control" id="password" name="password" minlength="8" required>
        </div>

        <input type="submit" name="addUser" class="btn btn-primary" value="Enregistrer">

    </form>

    <?php
require_once 'templates/footer.php';
?>