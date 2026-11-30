<?php

require_once 'includes/bootstrap.php';
require_once 'includes/header.php';

$id = (int)($_GET['id'] ?? 0);

$stmt = $pdo->prepare("
SELECT *
FROM services
WHERE id=?
LIMIT 1
");

$stmt->execute([$id]);

$service = $stmt->fetch(PDO::FETCH_ASSOC);

if(!$service){
    die('Service Not Found');
}

if($_SERVER['REQUEST_METHOD']==='POST'){

    $title = trim($_POST['title']);
    $description = trim($_POST['description']);
    $icon = trim($_POST['icon']);

    $stmt = $pdo->prepare("
    UPDATE services
    SET
        title=?,
        description=?,
        icon=?
    WHERE id=?
    ");

    $stmt->execute([
        $title,
        $description,
        $icon,
        $id
    ]);

    header('Location: services.php');
    exit;
}

?>

<div class="flex">

<?php require 'includes/sidebar.php'; ?>

<main class="mr-72 flex-1 p-6 lg:p-10">

<?php require 'includes/topbar.php'; ?>

<div class="bg-white p-6 rounded-3xl mt-8">

<h2 class="text-2xl font-black mb-6">

ویرایش خدمت

</h2>

<form method="POST">

<input
name="title"
value="<?= e($service['title']) ?>"
class="w-full border p-3 mb-4 rounded-xl">

<textarea
name="description"
class="w-full border p-3 mb-4 rounded-xl"><?= e($service['description']) ?></textarea>

<input
name="icon"
value="<?= e($service['icon']) ?>"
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