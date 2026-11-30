<?php

require_once 'includes/bootstrap.php';

$id = (int)($_GET['id'] ?? 0);

$stmt = $pdo->prepare("
SELECT *
FROM articles
WHERE id=?
LIMIT 1
");

$stmt->execute([$id]);

$article = $stmt->fetch(PDO::FETCH_ASSOC);

if($article){

    if(!empty($article['image'])){

        $imagePath =
        ROOT_PATH .
        '/uploads/articles/' .
        $article['image'];

        if(file_exists($imagePath)){
            unlink($imagePath);
        }

    }

    $stmt = $pdo->prepare("
    DELETE FROM articles
    WHERE id=?
    ");

    $stmt->execute([$id]);

}

header('Location: articles.php');
exit;

?>