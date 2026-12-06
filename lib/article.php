<?php

function getArticleById(PDO $pdo, int $id):array|bool
{
    $query = $pdo->prepare("SELECT * FROM articles WHERE id = :id");
    $query->bindValue(":id", $id, PDO::PARAM_INT);
    $query->execute();
    return $query->fetch(PDO::FETCH_ASSOC);
}

function getArticles(PDO $pdo, ?int $limit = null, ?int $page = null, ?int $category_id = null):array
{
    $sql = "SELECT * FROM articles";
    if ($category_id !== null) {
        $sql .= " WHERE category_id = :category_id";
    }
    $sql .= " ORDER BY id DESC";
    if ($limit !== null) {
        $sql .= " LIMIT :offset, :limit";
    }

    $query = $pdo->prepare($sql);
    if ($category_id !== null) {
        $query->bindValue(":category_id", $category_id, PDO::PARAM_INT);
    }
    if ($limit !== null) {
        $offset = (max(1, $page ?? 1) - 1) * $limit;
        $query->bindValue(":offset", $offset, PDO::PARAM_INT);
        $query->bindValue(":limit", $limit, PDO::PARAM_INT);
    }
    $query->execute();
    return $query->fetchAll(PDO::FETCH_ASSOC);
}

function getTotalArticles(PDO $pdo, ?int $category_id = null):int
{
    $sql = "SELECT COUNT(*) AS total FROM articles";
    if ($category_id !== null) {
        $sql .= " WHERE category_id = :category_id";
    }
    $query = $pdo->prepare($sql);
    if ($category_id !== null) {
        $query->bindValue(":category_id", $category_id, PDO::PARAM_INT);
    }
    $query->execute();
    $result = $query->fetch(PDO::FETCH_ASSOC);
    return (int)$result["total"];
}

function saveArticle(PDO $pdo, string $title, string $content, ?string $image, int $category_id, ?int $id = null):bool
{
    if ($id === null) {
        $query = $pdo->prepare("INSERT INTO articles (title, content, image, category_id)
                                VALUES (:title, :content, :image, :category_id)");
    } else {
        $query = $pdo->prepare("UPDATE articles SET title = :title, content = :content,
                                image = :image, category_id = :category_id WHERE id = :id");
        $query->bindValue(":id", $id, PDO::PARAM_INT);
    }

    $query->bindValue(":title", $title, PDO::PARAM_STR);
    $query->bindValue(":content", $content, PDO::PARAM_STR);
    $query->bindValue(":image", $image, $image === null ? PDO::PARAM_NULL : PDO::PARAM_STR);
    $query->bindValue(":category_id", $category_id, PDO::PARAM_INT);

    return $query->execute();
}

function deleteArticle(PDO $pdo, int $id):bool
{
    $query = $pdo->prepare("DELETE FROM articles WHERE id = :id");
    $query->bindValue(":id", $id, PDO::PARAM_INT);
    $query->execute();
    return $query->rowCount() > 0;
}

function getArticleImagePath(?string $image):string
{
    if (empty($image)) {
        return _ASSETS_IMAGES_FOLDER_ . "default-article.jpg";
    }
    return _ARTICLES_IMAGES_FOLDER_ . $image;
}

// Supprime le fichier image d'un article, s'il existe
function deleteArticleImage(?string $image):void
{
    if (!empty($image)) {
        $file = dirname(__DIR__) . _ARTICLES_IMAGES_FOLDER_ . basename($image);
        if (is_file($file)) {
            unlink($file);
        }
    }
}
