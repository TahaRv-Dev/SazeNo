<?php

require_once 'includes/bootstrap.php';
require_once 'includes/header.php';

$servicesCount = $pdo->query("
SELECT COUNT(*) FROM services
")->fetchColumn();

$portfolioCount = $pdo->query("
SELECT COUNT(*) FROM portfolio
")->fetchColumn();

$articlesCount = $pdo->query("
SELECT COUNT(*) FROM articles
")->fetchColumn();

$consultationsCount = $pdo->query("
SELECT COUNT(*) FROM consultations
")->fetchColumn();

$newConsultations = $pdo->query("
SELECT COUNT(*)
FROM consultations
WHERE status='new'
")->fetchColumn();

?>

<div class="flex">

    <?php require 'includes/sidebar.php'; ?>

    <main class="mr-72 flex-1 p-6 lg:p-10">

        <?php require 'includes/topbar.php'; ?>

        <div class="grid md:grid-cols-4 gap-6 mt-8">

        <div class="card">

        <div class="text-gray-500 mb-2">
        خدمات
        </div>

        <div class="text-4xl font-black">
        <?= $servicesCount ?>
        </div>

        </div>

        <div class="card">

        <div class="text-gray-500 mb-2">
        نمونه کارها
        </div>

        <div class="text-4xl font-black">
        <?= $portfolioCount ?>
        </div>

        </div>

        <div class="card">

        <div class="text-gray-500 mb-2">
        مقالات
        </div>

        <div class="text-4xl font-black">
        <?= $articlesCount ?>
        </div>

        </div>

        <div class="card">

        <div class="text-gray-500 mb-2">
        درخواست ها
        </div>

        <div class="text-4xl font-black">
        <?= $consultationsCount ?>
        </div>

        </div>

        </div>

        <?php

            $stmt = $pdo->query("
            SELECT *
            FROM consultations
            ORDER BY id DESC
            LIMIT 5
            ");

            $latestConsultations =
            $stmt->fetchAll(PDO::FETCH_ASSOC);

        ?>

        <div class="bg-white rounded-3xl p-6 mt-8">

        <h2 class="text-xl font-black mb-4">

        آخرین درخواست ها

        </h2>
        
        <table class="w-full">

        <thead>

        <tr>

        <th class="text-right p-3">نام</th>
        <th class="text-right p-3">شماره</th>
        <th class="text-right p-3">وضعیت</th>

        </tr>

        </thead>

        <tbody>

        <?php foreach($latestConsultations as $c): ?>

        <tr class="border-t hover:bg-gray-50 transition">

        <td class="p-3">

        <?= e($c['fullname']) ?>

        </td>

        <td class="p-3">

        <?= e($c['phone']) ?>

        </td>

        <td class="p-3">

        <?= e($c['status']) ?>

        </td>

        </tr>

        <?php endforeach; ?>

        </tbody>

        </table>

        </div>
        
        <br>

        <div class="card">

            <div class="text-gray-500 mb-2">
            درخواست جدید
            </div>

            <div class="text-4xl font-black text-red-600">

            <?= $newConsultations ?>

            </div>

        </div>

    </main>

</div>


<?php

require_once 'includes/footer.php';

?>