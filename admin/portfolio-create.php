<?php

require_once 'includes/bootstrap.php';
require_once 'includes/header.php';

if($_SERVER['REQUEST_METHOD'] == 'POST'){

    $title = $_POST['title'];
    $description = $_POST['description'];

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
    '../uploads/portfolio/'.$imageName
    );

    }

    $stmt = $pdo->prepare("
INSERT INTO portfolio
(title,description,image)
VALUES(?,?,?)
");

$stmt->execute([
$title,
$description,
$imageName
]);

header("Location: portfolio.php");
exit;
}

?>

<form method="POST" enctype="multipart/form-data">

<input name="title" class="w-full border p-3 mb-4 rounded-xl" placeholder="عنوان">

<textarea name="description" class="w-full border p-3 mb-4 rounded-xl" placeholder="توضیح"></textarea>

<input type="file" name="image" class="w-full border p-3 mb-4 rounded-xl">

<button class="bg-blue-600 text-white px-5 py-2 rounded-xl">
ثبت
</button>

</form>