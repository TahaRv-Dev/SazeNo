<?php

require_once 'includes/bootstrap.php';
require_once 'includes/header.php'; 

$stmt = $pdo->query("
SELECT *
FROM services
ORDER BY sort_order ASC, id DESC
");

$services = $stmt->fetchAll();

?>

<div class="flex">

<?php require 'includes/sidebar.php'; ?>

<main class="mr-72 flex-1 p-6 lg:p-10">

<?php require 'includes/topbar.php'; ?>

<div class="bg-white rounded-3xl p-6 mt-8">

<div class="flex justify-between items-center mb-6">

<h2 class="text-2xl font-black">

خدمات

</h2>

<a href="service-create.php"
class="bg-blue-600 text-white px-5 py-2 rounded-xl">

افزودن خدمت

</a>

</div>

<table class="w-full text-right">

<thead>

<tr class="border-t hover:bg-gray-50 transition">

<th class="p-3">عنوان</th>
<th class="p-3">توضیح</th>
<th class="p-3">عملیات</th>

</tr>

</thead>

<tbody>

<?php foreach($services as $s): ?>

<tr class="border-t hover:bg-gray-50 transition">

<td class="p-3"><?= e($s['title']) ?></td>

<td class="p-3"><?= e($s['description']) ?></td>

<td class="p-3">

<a class="text-blue-600"
href="service-edit.php?id=<?= $s['id'] ?>">

ویرایش

</a>

|

<a class="text-red-600"
href="service-delete.php?id=<?= $s['id'] ?>">

حذف

</a>

</td>

</tr>

<?php endforeach; ?>

</tbody>

</table>

</div>

</main>

</div>

<?php require_once 'includes/footer.php'; ?>