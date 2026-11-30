<?php

require_once 'includes/bootstrap.php';
require_once 'includes/header.php';

$id = (int)($_GET['id'] ?? 0);

$stmt = $pdo->prepare("
SELECT *
FROM articles
WHERE id=?
LIMIT 1
");

$stmt->execute([$id]);

$article = $stmt->fetch(PDO::FETCH_ASSOC);

if(!$article){
    die('Article Not Found');
}

if($_SERVER['REQUEST_METHOD']==='POST'){

    $title = trim($_POST['title']);
    $slug = trim($_POST['slug']);
    $excerpt = trim($_POST['excerpt']);
    $content = trim($_POST['content']);

    $imageName = $article['image'];

    if(!empty($_FILES['image']['name'])){

        if(!empty($article['image'])){

            $oldFile =
            ROOT_PATH .
            '/uploads/articles/' .
            $article['image'];

            if(file_exists($oldFile)){
                unlink($oldFile);
            }

        }

        $allowedExtensions = [
            'jpg',
            'jpeg',
            'png',
            'webp'
        ];

        $ext = strtolower(
            pathinfo(
                $_FILES['image']['name'],
                PATHINFO_EXTENSION
            )
        );

        if(
            !in_array(
                $ext,
                $allowedExtensions
            )
        ){
            die('فرمت تصویر مجاز نیست');
        }

        $ext = pathinfo(
            $_FILES['image']['name'],
            PATHINFO_EXTENSION
        );

        $imageName =
        time().'_'.rand(1000,9999).'.'.$ext;

        if(
            $_FILES['image']['size']
            > 2 * 1024 * 1024
        ){
            die('حداکثر حجم فایل 2MB است');
        }

        $finfo = finfo_open(
            FILEINFO_MIME_TYPE
        );

        $mime = finfo_file(
            $finfo,
            $_FILES['image']['tmp_name']
        );

        finfo_close($finfo);

        $allowedMime = [
            'image/jpeg',
            'image/png',
            'image/webp'
        ];

        if(
            !in_array(
                $mime,
                $allowedMime
            )
        ){
            die('فایل معتبر نیست');
        }

        move_uploaded_file(
            $_FILES['image']['tmp_name'],
            ROOT_PATH .
            '/uploads/articles/' .
            $imageName
        );

    }

    $stmt = $pdo->prepare("
    UPDATE articles
    SET
        title=?,
        slug=?,
        excerpt=?,
        content=?,
        image=?
    WHERE id=?
    ");

    $stmt->execute([
        $title,
        $slug,
        $excerpt,
        $content,
        $imageName,
        $id
    ]);

    header('Location: articles.php');
    exit;
}

?>

<div class="flex">

<?php require 'includes/sidebar.php'; ?>

<main class="mr-72 flex-1 p-6 lg:p-10">

<?php require 'includes/topbar.php'; ?>

<div class="bg-white rounded-3xl p-6 mt-8">

<h2 class="text-2xl font-black mb-6">

ویرایش مقاله

</h2>

<form
method="POST"
enctype="multipart/form-data">

<input
name="title"
value="<?= e($article['title']) ?>"
class="w-full border p-3 mb-4 rounded-xl">

<input
name="slug"
value="<?= e($article['slug']) ?>"
class="w-full border p-3 mb-4 rounded-xl">

<textarea
name="excerpt"
class="w-full border p-3 mb-4 rounded-xl"><?= e($article['excerpt']) ?></textarea>

<textarea
name="content"
rows="10"
class="w-full border p-3 mb-4 rounded-xl"><?= e($article['content']) ?></textarea>

<?php if(!empty($article['image'])): ?>

<img
src="<?= SITE_URL ?>/uploads/articles/<?= $article['image'] ?>"
class="w-32 h-32 object-cover rounded-xl mb-4">

<?php endif; ?>

<input
type="file"
name="image"
class="w-full border p-3 mb-4 rounded-xl">

<button
class="bg-blue-600 text-white px-5 py-2 rounded-xl">

ذخیره تغییرات

</button>

</form>

</div>

</main>

</div>

<?php require 'includes/footer.php'; ?>