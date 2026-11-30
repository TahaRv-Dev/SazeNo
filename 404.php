<?php

http_response_code(404);

require_once 'includes/header.php';
?>

<div class="container mx-auto px-4 py-24 text-center">

    <h1 class="text-6xl font-black mb-6">
        404
    </h1>

    <p class="text-gray-600 mb-8">
        صفحه مورد نظر پیدا نشد.
    </p>

    <a
        href="<?= SITE_URL ?>"
        class="bg-blue-600 text-white px-6 py-3 rounded-xl">

        بازگشت به صفحه اصلی

    </a>

</div>

<?php require_once 'includes/footer.php'; ?>