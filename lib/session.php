<?php

session_set_cookie_params([
    'lifetime' => 3600,
    'path' => '/',
    'httponly' => true
]);

session_start();



// Jeton CSRF : empêche un autre site de soumettre nos formulaires
function csrfToken():string {
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

function csrfField():string {
    return '<input type="hidden" name="csrf_token" value="' . csrfToken() . '">';
}

function checkCsrf():bool {
    return isset($_POST['csrf_token']) && is_string($_POST['csrf_token'])
        && hash_equals(csrfToken(), $_POST['csrf_token']);
}

function adminOnly() {
    if (!isset($_SESSION['user']) || $_SESSION['user']['role'] != 'admin') {
        // Rediriger vers la page de connexion
        header("Location: ../login.php");
        exit();
    }
}