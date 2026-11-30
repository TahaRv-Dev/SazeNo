<?php
require_once __DIR__.'/config.php';
require_once __DIR__.'/functions.php';
require_once __DIR__.'/site.php';
?>


<!DOCTYPE html>
<html lang="fa" dir="rtl">

<head>

<meta charset="UTF-8">

<meta name="viewport"
content="width=device-width, initial-scale=1.0">

<title><?= e(setting('site_title')) ?></title>

<meta
name="description"
content="<?= e(setting('meta_description')) ?>">

<meta
property="og:title"
content="<?= e(setting('site_title')) ?>">

<meta
property="og:description"
content="<?= e(setting('meta_description')) ?>">

<meta
property="og:type"
content="website">

<meta
property="og:url"
content="<?= SITE_URL . $_SERVER['REQUEST_URI'] ?>">

<link
rel="canonical"
href="<?= SITE_URL . $_SERVER['REQUEST_URI'] ?>">

<script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>

<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>

<link rel="stylesheet"
href="<?= SITE_URL ?>/assets/css/custom.css">

</head>

<body class="bg-white text-gray-800">

<header class="border-b bg-white sticky top-0 z-50">

<div class="container-custom">

<div class="flex items-center justify-between h-20">

<a href="<?= SITE_URL ?>"
class="text-2xl font-bold">

سازه نو

</a>

<nav class="hidden lg:flex items-center gap-8">

<a href="#" class="hover:text-blue-600 transition hover:opacity-85 active:scale-95">
خانه
</a>

<a href="#services"
class="hover:text-blue-600 transition hover:opacity-85 active:scale-95">
خدمات
</a>

<a href="#portfolio"
class="hover:text-blue-600 transition hover:opacity-85 active:scale-95">
نمونه کارها
</a>

<a href="#articles"
class="hover:text-blue-600 transition hover:opacity-85 active:scale-95">
مقالات
</a>

<a href="#about"
class="hover:text-blue-600 transition hover:opacity-85 active:scale-95">
درباره ما
</a>

<a href="#consultation"
class="hover:text-blue-600 transition hover:opacity-85 active:scale-95">
تماس با ما
</a>

</nav>

<div class="hidden lg:flex gap-3">

<a href="#"
class="px-5 py-2 border rounded-lg transition hover:opacity-85 active:scale-95">

ورود / عضویت

</a>

<a href="#consultation"
class="btn btn-primary transition hover:opacity-85 active:scale-95">

درخواست مشاوره

</a>

</div>

<button
id="mobileMenuBtn"
class="lg:hidden text-3xl">

☰

</button>

</div>

</div>

<div
id="mobileMenu"
class="hidden lg:hidden border-t">

<div class="p-5 flex flex-col gap-4">

<a href="#">خانه</a>

<a href="#services">خدمات</a>

<a href="#portfolio">نمونه کارها</a>

<a href="#articles">مقالات</a>

<a href="#about">درباره ما</a>

<a href="#consultation">تماس با ما</a>

<a href="#"
class="border rounded-lg py-2 text-center">

ورود / عضویت

</a>

<a href="#"
class="btn btn-primary">

درخواست مشاوره

</a>

</div>

</div>

</header>