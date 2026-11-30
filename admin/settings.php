<?php

require_once 'includes/bootstrap.php';
require_once 'includes/header.php';

if($_SERVER['REQUEST_METHOD']==='POST'){

    foreach($_POST as $key=>$value){

        $stmt = $pdo->prepare("
        UPDATE settings
        SET setting_value=?
        WHERE setting_key=?
        ");

        $stmt->execute([
            $value,
            $key
        ]);
    }

    header('Location: settings.php?saved=1');
    exit;
}

$settingLabels = [

    'site_title'       => 'عنوان سایت',

    'phone'            => 'شماره موبایل',

    'email'            => 'ایمیل',

    'address'          => 'آدرس',

    'footer_text'      => 'متن فوتر',

    'meta_description' => 'توضیحات متا سئو',

];

$stmt = $pdo->query("
SELECT *
FROM settings
ORDER BY id
");

$settings = $stmt->fetchAll();

?>

<div class="flex">

<?php require 'includes/sidebar.php'; ?>

<main class="mr-72 flex-1 p-6 lg:p-10">

<?php require 'includes/topbar.php'; ?>

<div class="bg-white p-6 rounded-3xl mt-8">

<h2 class="text-2xl font-black mb-6">

تنظیمات سایت

</h2>

<form method="POST">

<?php foreach($settings as $s): ?>

<label class="block mb-2">

<?= e(
    $settingLabels[$s['setting_key']]
    ?? $s['setting_key']
) ?>

</label>

<input
name="<?= e($s['setting_key']) ?>"
value="<?= e($s['setting_value']) ?>"
class="w-full border p-3 mb-4 rounded-xl">

<?php endforeach; ?>

<button
class="bg-blue-600 text-white px-5 py-2 rounded-xl">

ذخیره تنظیمات

</button>

</form>

</div>

</main>

</div>

<?php require 'includes/footer.php'; ?>