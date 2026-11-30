<?php

require_once 'includes/bootstrap.php';
require_once 'includes/header.php';

$page = max(1, (int)($_GET['page'] ?? 1));

$perPage = 10;

$offset = ($page - 1) * $perPage;

$search = trim($_GET['search'] ?? '');

if($search){

    $countStmt = $pdo->prepare("
    SELECT COUNT(*)
    FROM articles
    WHERE title LIKE ?
       OR slug LIKE ?
       OR excerpt LIKE ?
    ");

    $term = "%{$search}%";

    $countStmt->execute([
        $term,
        $term,
        $term
    ]);

}else{

    $countStmt = $pdo->query("
    SELECT COUNT(*)
    FROM articles
    ");

}

$totalRecords = $countStmt->fetchColumn();

$totalPages = ceil(
    $totalRecords / $perPage
);


if($search){

    $stmt = $pdo->prepare("
    SELECT *
    FROM articles
    WHERE title LIKE ?
       OR slug LIKE ?
       OR excerpt LIKE ?
    ORDER BY id DESC
    LIMIT $perPage
    OFFSET $offset
    ");

    $term = "%{$search}%";

    $stmt->execute([
        $term,
        $term,
        $term
    ]);

}else{

    $stmt = $pdo->query("
    SELECT *
    FROM articles
    ORDER BY id DESC
    LIMIT $perPage
    OFFSET $offset
    ");

}

$articles = $stmt->fetchAll(PDO::FETCH_ASSOC);

?>

<div class="flex">

<?php require 'includes/sidebar.php'; ?>

<main class="mr-72 flex-1 p-6 lg:p-10">

<?php require 'includes/topbar.php'; ?>

<div class="bg-white rounded-3xl p-6 mt-8">

<div class="flex justify-between items-center mb-6">

<form method="GET" class="flex gap-2">

<input
type="text"
name="search"
value="<?= e($search) ?>"
placeholder="جستجوی مقاله..."
class="border rounded-xl px-4 py-2">

<button
class="bg-blue-600 text-white px-6 lg:px-10 rounded-xl">

جستجو

</button>

<a
href="articles.php"
class="bg-gray-200 px-6 lg:px-10 rounded-xl">

پاک کردن

</a>

</form>

<h2 class="text-2xl font-black">

مقالات

</h2>

<a href="article-create.php"
class="bg-blue-600 text-white px-5 py-2 rounded-xl">

مقاله جدید

</a>

</div>

<table class="w-full text-right">

<thead>

<tr class="border-t hover:bg-gray-50 transition">

<th class="p-3">تصویر</th>
<th class="p-3">عنوان</th>
<th class="p-3">slug</th>
<th class="p-3">عملیات</th>

</tr>

</thead>

<tbody>

<?php foreach($articles as $a): ?>

<tr class="border-t hover:bg-gray-50 transition">

<td class="p-3">

<?php if(!empty($a['image'])): ?>

<img 
src="<?= SITE_URL ?>/uploads/articles/<?= $a['image'] ?>"
class="w-16 h-16 object-cover rounded-xl">

<?php else: ?>

-

<?php endif; ?>

</td>

<td class="p-3">
<?= e($a['title']) ?>
</td>

<td class="p-3 text-gray-500">
<?= e($a['slug']) ?>
</td>

<td class="p-3">

<a
href="article-edit.php?id=<?= $a['id'] ?>"
class="text-blue-600">

ویرایش

</a>

|

<a
href="article-delete.php?id=<?= $a['id'] ?>"
class="text-red-600"
onclick="return confirm('حذف شود؟')">

حذف

</a>    

</td>

</tr>

<?php endforeach; ?>

</tbody>

</table>


    <?php if($totalPages > 1): ?>

    <div class="flex gap-2 justify-center mt-8">

    <?php for($i=1;$i<=$totalPages;$i++): ?>

    <a
    href="?page=<?= $i ?>&search=<?= urlencode($search) ?>"
    class="px-4 py-2 rounded-xl border <?= $i == $page ? 'bg-blue-600 text-white' : '' ?>">

    <?= $i ?>

    </a>

    <?php endfor; ?>

    </div>

    <?php endif; ?>


</div>

</main>

</div>

<?php require_once 'includes/footer.php'; ?>