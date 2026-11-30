<?php

require_once 'includes/bootstrap.php';
require_once 'includes/header.php';

$stmt = $pdo->query("
SELECT * 
FROM portfolio 
ORDER BY id DESC
");

$items = $stmt->fetchAll();

?>

<div class="flex">

<?php require 'includes/sidebar.php'; ?>

<main class="mr-72 flex-1 p-6 lg:p-10">

<?php require 'includes/topbar.php'; ?>

<div class="bg-white rounded-3xl p-6 mt-8">

<div class="flex justify-between items-center mb-6">

<h2 class="text-2xl font-black">

نمونه کارها

</h2>

<a href="portfolio-create.php"
class="bg-blue-600 text-white px-5 py-2 rounded-xl">

افزودن پروژه

</a>

</div>

<table class="w-full text-right">

<thead>

<tr class="border-t hover:bg-gray-50 transition">

<th class="p-3">تصویر</th>
<th class="p-3">عنوان</th>
<th class="p-3">توضیح</th>
<th class="p-3">عملیات</th>

</tr>

</thead>

<tbody>

<?php foreach($items as $item): ?>

<tr class="border-t hover:bg-gray-50 transition">

<td class="p-3">

<?php if(!empty($item['image'])): ?>

<img 
src="<?= SITE_URL ?>/uploads/portfolio/<?= $item['image'] ?>"
class="w-16 h-16 object-cover rounded-xl">

<?php else: ?>

-

<?php endif; ?>

</td>

<td class="p-3">
<?= e($item['title']) ?>
</td>

<td class="p-3">
<?= e($item['description']) ?>
</td>

<td class="p-3">

<a
href="portfolio-edit.php?id=<?= $item['id'] ?>"
class="text-blue-600">

ویرایش

</a>

|

<a
href="portfolio-delete.php?id=<?= $item['id'] ?>"
class="text-red-600"
onclick="return confirm('حذف شود؟')">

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