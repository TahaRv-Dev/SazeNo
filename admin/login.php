<?php

require_once __DIR__ . '/includes/bootstrap.php';

if(isset($_SESSION['admin_id'])){
    header("Location: dashboard.php");
    exit;
}
?>

<!DOCTYPE html>
<html dir="rtl">

<head>

<meta charset="UTF-8">

<title>ورود مدیریت</title>

<link rel="stylesheet"
href="<?= SITE_URL ?>/assets/css/custom.css">

<script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>

</head>

<body
class="bg-slate-100 min-h-screen flex items-center justify-center">

<div
class="bg-white p-10 rounded-3xl w-full max-w-md">

<h1
class="text-3xl font-black mb-8 text-center">

ورود مدیریت

</h1>

<form method="POST"
action="auth/login-action.php">

<input
type="hidden"
name="csrf_token"
value="<?= csrf_token() ?>">

<input
type="text"
name="email"
placeholder="ایمیل"
class="w-full border p-4 rounded-xl mb-4">

<input
type="password"
name="password"
placeholder="رمز عبور"
class="w-full border p-4 rounded-xl mb-4">

<button
class="w-full bg-blue-600 text-white p-4 rounded-xl">

ورود

</button>

</form>

</div>

</body>
</html>