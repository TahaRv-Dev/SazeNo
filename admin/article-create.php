<?php

require_once 'includes/bootstrap.php';
require_once 'includes/header.php';

if($_SERVER['REQUEST_METHOD'] == 'POST'){

$title = $_POST['title'];
$slug = $_POST['slug'];
$excerpt = $_POST['excerpt'];
$content = $_POST['content'];

$imageName = null;

if(!empty($_FILES['image']['name'])){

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

$ext = pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION);

$imageName = time().'_'.rand(1000,9999).'.'.$ext;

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
    ROOT_PATH . '/uploads/articles/' . $imageName
);

}

$stmt = $pdo->prepare("
INSERT INTO articles
(title,slug,excerpt,content,image)
VALUES(?,?,?,?,?)
");

$stmt->execute([
$title,
$slug,
$excerpt,
$content,
$imageName
]);

header("Location: articles.php");
exit;
}

?>

<form method="POST" enctype="multipart/form-data">

<input name="title"
class="w-full border p-3 mb-4 rounded-xl" 
placeholder="عنوان">

<input name="slug"
class="w-full border p-3 mb-4 rounded-xl"
placeholder="لینک (slug) مثل: construction-marketing">

<textarea name="excerpt"
class="w-full border p-3 mb-4 rounded-xl"
placeholder="خلاصه مقاله"></textarea>

<textarea name="content"
class="w-full border p-3 mb-4 rounded-xl"
placeholder="متن کامل"></textarea>

<input type="file" name="image"
class="w-full border p-3 mb-4 rounded-xl">

<button class="bg-blue-600 text-white px-5 py-2 rounded-xl">
ثبت
</button>

</form>