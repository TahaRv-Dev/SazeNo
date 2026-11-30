<?php

require_once 'includes/bootstrap.php';
require_once 'includes/header.php';

if($_SERVER['REQUEST_METHOD'] == 'POST'){

$title = $_POST['title'];
$description = $_POST['description'];
$icon = $_POST['icon'];

$stmt = $pdo->prepare("
INSERT INTO services
(title,description,icon)
VALUES(?,?,?)
");

$stmt->execute([
$title,
$description,
$icon
]);

header("Location: services.php");
exit;
}

?>

<div class="flex">

<?php require 'includes/sidebar.php'; ?>

<main class="mr-72 p-6 lg:p-10">

<?php require 'includes/topbar.php'; ?>

<div class="bg-white p-6 rounded-3xl mt-8">

<h2 class="text-2xl font-black mb-6">

افزودن خدمت

</h2>

<form method="POST">

<input name="title"
class="w-full border p-3 mb-4 rounded-xl"
placeholder="عنوان">

<textarea name="description"
class="w-full border p-3 mb-4 rounded-xl"
placeholder="توضیح"></textarea>

<input name="icon"
class="w-full border p-3 mb-4 rounded-xl"
placeholder="آیکن">

<button class="bg-blue-600 text-white px-5 py-2 rounded-xl">

ثبت

</button>

</form>

</div>

</main>

</div>

<?php require_once 'includes/footer.php'; ?>