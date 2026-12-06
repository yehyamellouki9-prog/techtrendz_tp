<?php
require_once 'lib/config.php';
require_once 'lib/session.php';
require_once 'lib/pdo.php';
require_once 'lib/user.php';


$errors = [];
$messages = [];

// Si le formulaire a été soumis
if (isset($_POST['loginUser'])) {
    $user = false;
    if (checkCsrf()) {
        $user = verifyUserLoginPassword($pdo, trim($_POST['email'] ?? ''), $_POST['password'] ?? '');
    }

    if ($user) {
        // Nouvel identifiant de session pour éviter la fixation de session
        session_regenerate_id(true);
        unset($user['password']);
        $_SESSION['user'] = $user;
        header('Location: ' . ($user['role'] === 'admin' ? 'admin/index.php' : 'index.php'));
        exit();
    }
    $errors[] = 'Email ou mot de passe incorrect';
}

require_once 'templates/header.php';
?>
    <h1>Login</h1>

    <?php foreach ($messages as $message) { ?>
        <div class="alert alert-success" role="alert"><?= htmlspecialchars($message) ?></div>
    <?php } ?>
    <?php foreach ($errors as $error) { ?>
        <div class="alert alert-danger" role="alert"><?= htmlspecialchars($error) ?></div>
    <?php } ?>

    <form method="POST">
        <?= csrfField() ?>
        <div class="mb-3">
            <label for="email" class="form-label">Email</label>
            <input type="email" class="form-control" id="email" name="email">
        </div>
        <div class="mb-3">
            <label for="password" class="form-label">Mot de passe</label>
            <input type="password" class="form-control" id="password" name="password">
        </div>

        <input type="submit" name="loginUser" class="btn btn-primary" value="Se connecter">

    </form>

    <?php
require_once 'templates/footer.php';
?>