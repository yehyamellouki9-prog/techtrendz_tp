<?php

function addUser(PDO $pdo, string $first_name, string $last_name, string $email, string $password, $role = "user")
{
    $query = $pdo->prepare("INSERT INTO users (first_name, last_name, email, password, role)
                            VALUES (:first_name, :last_name, :email, :password, :role)");
    $query->bindValue(":first_name", $first_name, PDO::PARAM_STR);
    $query->bindValue(":last_name", $last_name, PDO::PARAM_STR);
    $query->bindValue(":email", $email, PDO::PARAM_STR);
    $query->bindValue(":password", password_hash($password, PASSWORD_DEFAULT), PDO::PARAM_STR);
    $query->bindValue(":role", $role, PDO::PARAM_STR);
    return $query->execute();
}

function getUserByEmail(PDO $pdo, string $email)
{
    $query = $pdo->prepare("SELECT * FROM users WHERE email = :email");
    $query->bindValue(":email", $email, PDO::PARAM_STR);
    $query->execute();
    return $query->fetch(PDO::FETCH_ASSOC);
}

function verifyUserLoginPassword(PDO $pdo, string $email, string $password)
{
    $user = getUserByEmail($pdo, $email);

    if ($user && password_verify($password, $user["password"])) {
        return $user;
    }
    return false;
}
