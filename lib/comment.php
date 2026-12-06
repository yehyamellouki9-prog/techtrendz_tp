<?php

function getCommentsByArticle(PDO $pdo, int $article_id):array
{
    $query = $pdo->prepare("SELECT comments.*, users.first_name, users.last_name FROM comments
                            INNER JOIN users ON users.id = comments.user_id
                            WHERE article_id = :article_id ORDER BY comments.id DESC");
    $query->bindValue(":article_id", $article_id, PDO::PARAM_INT);
    $query->execute();
    return $query->fetchAll(PDO::FETCH_ASSOC);
}

function addComment(PDO $pdo, int $article_id, int $user_id, string $content):bool
{
    $query = $pdo->prepare("INSERT INTO comments (article_id, user_id, content)
                            VALUES (:article_id, :user_id, :content)");
    $query->bindValue(":article_id", $article_id, PDO::PARAM_INT);
    $query->bindValue(":user_id", $user_id, PDO::PARAM_INT);
    $query->bindValue(":content", $content, PDO::PARAM_STR);
    return $query->execute();
}
