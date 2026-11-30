<?php

require_once 'includes/bootstrap.php';
require_once 'includes/header.php';

$stmt = $pdo->query("
SELECT *
FROM consultations
ORDER BY id DESC
");

$consultations = $stmt->fetchAll();

?>

<div class="flex">

<?php require 'includes/sidebar.php'; ?>

<main class="mr-72 flex-1 p-6 lg:p-10">

<?php require 'includes/topbar.php'; ?>

<div class="bg-white rounded-3xl p-6 mt-8">

<h2 class="text-2xl font-black mb-6">

درخواست‌های مشاوره

</h2>

<table class="w-full text-right">

<thead>

<tr class="border-t hover:bg-gray-50 transition">

<th class="p-3">نام</th>
<th class="p-3">شماره</th>
<th class="p-3">وضعیت</th>
<th class="p-3">عملیات</th>

</tr>

</thead>

<tbody>

<?php foreach($consultations as $c): ?>

<tr class="border-t hover:bg-gray-50 transition">

<td class="p-3"><?= e($c['fullname']) ?></td>

<td class="p-3"><?= e($c['phone']) ?></td>

<td class="p-3">

<?php if($c['status']=='new'): ?>

<span class="text-blue-600">جدید</span>

<?php elseif($c['status']=='reviewed'): ?>

<span class="text-yellow-600">بررسی شده</span>

<?php else: ?>

<span class="text-green-600">انجام شده</span>

<?php endif; ?>

</td>

<td class="p-3 space-x-2 space-x-reverse">

<a class="text-green-600"
href="consultation-status.php?id=<?= $c['id'] ?>&status=reviewed">
بررسی
</a>

<a class="text-blue-600"
href="consultation-status.php?id=<?= $c['id'] ?>&status=done">
انجام شد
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

