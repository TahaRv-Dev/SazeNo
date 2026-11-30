<?php
require_once 'includes/header.php';
require_once 'includes/services.php';
require_once 'includes/portfolio.php';
require_once 'includes/testimonials.php';
require_once 'includes/articles.php';
?>

<section
class="section-padding overflow-hidden">

<div
class="container-custom">

<div
class="grid lg:grid-cols-2 gap-12 items-center">

<div>

<span
class="inline-block bg-blue-100 text-blue-700 px-4 py-2 rounded-full mb-6">

راهکارهای نوین ساخت و ساز

</span>

<h1
class="text-4xl lg:text-6xl font-black leading-tight">

راهکارهای تخصصی تبلیغات،
بهینه سازی مالی و توسعه پروژه های ساخت و ساز

</h1>

<p
class="text-gray-600 mt-6 leading-8">

ما با تجربه چندین ساله در حوزه ساخت و ساز،
مدیریت هزینه، تبلیغات و توسعه کسب و کار،
در کنار شما هستیم تا پروژه های سودآورتر
و موفق تری ایجاد کنید.

</p>

<div class="flex gap-4 mt-8">

<a href="#services"
class="btn btn-primary transition hover:opacity-85 active:scale-95">

مشاهده خدمات

</a>

<a href="#consultation"
class="border px-6 py-3 rounded-xl transition hover:opacity-85 active:scale-95">

درخواست مشاوره

</a>

</div>

<div
class="grid grid-cols-3 gap-5 mt-12">

<div>

<h3 class="font-black text-3xl">

250+

</h3>

<p class="text-gray-500">

پروژه

</p>

</div>

<div>

<h3 class="font-black text-3xl">

50+

</h3>

<p class="text-gray-500">

برند

</p>

</div>

<div>

<h3 class="font-black text-3xl">

10+

</h3>

<p class="text-gray-500">

سال تجربه

</p>

</div>

</div>

</div>

<div>

<div
class="aspect-video bg-gray-200 rounded-3xl flex items-center justify-center text-gray-500">

VIDEO PLACEHOLDER

</div>

</div>

</div>

</div>

</section>

<section class="py-12 bg-slate-50">

    <div class="container-custom">

        <div class="grid grid-cols-2 lg:grid-cols-4 gap-8 text-center">

            <div>
                <h3 class="text-4xl font-black transition hover:scale-110 active:scale-105">250+</h3>
                <p class="text-gray-500 mt-2">پروژه موفق</p>
            </div>

            <div>
                <h3 class="text-4xl font-black transition hover:scale-110 active:scale-105">50+</h3>
                <p class="text-gray-500 mt-2">مشتری فعال</p>
            </div>

            <div>
                <h3 class="text-4xl font-black transition hover:scale-110 active:scale-105">10+</h3>
                <p class="text-gray-500 mt-2">سال تجربه</p>
            </div>

            <div>
                <h3 class="text-4xl font-black transition hover:scale-110 active:scale-105">95%</h3>
                <p class="text-gray-500 mt-2">رضایت مشتریان</p>
            </div>

        </div>

    </div>

</section>

<section id="about" class="section-padding">

    <div class="container-custom">

        <div class="grid lg:grid-cols-2 gap-16 items-center">

            <div>

                <span class="text-blue-600 font-bold">

                    درباره ما

                </span>

                <h2 class="text-4xl font-black mt-4">

                    ما فقط مشاور نیستیم،
                    شریک رشد پروژه شما هستیم

                </h2>

                <p class="text-gray-600 mt-6 leading-8">

                    مجموعه سازه نو با تمرکز بر تبلیغات تخصصی،
                    تحلیل مالی، کنترل هزینه و توسعه پروژه‌های
                    ساختمانی فعالیت می‌کند.

                    هدف ما افزایش سودآوری و کاهش ریسک پروژه‌ها
                    از طریق تصمیم‌گیری مبتنی بر داده است.

                </p>

                <div class="mt-8 transition hover:scale-105 active:scale-95">

                    <a href="#"
                    class="btn btn-primary">

                        بیشتر بدانید

                    </a>

                </div>

            </div>

            <div>

                <div
                class="aspect-[4/3] bg-gray-200 rounded-3xl flex items-center justify-center">

                    ORGANIZATION IMAGE

                </div>

            </div>

        </div>

    </div>

</section>

<section
id="services"
class="section-padding bg-slate-50">

    <div class="container-custom">

        <div class="text-center mb-16">

            <span
            class="text-blue-600 font-bold">

                خدمات ما

            </span>

            <h2
            class="text-4xl font-black mt-4">

                خدمات تخصصی مجموعه

            </h2>

        </div>

        <div
        class="grid md:grid-cols-2 lg:grid-cols-3 gap-8">

            <?php foreach($services as $service): ?>

                <div
                class="service-card card p-6 lg:p-10 shadow-sm">

                    <div
                    class="text-4xl mb-5">

                        <?= e($service['icon']) ?>

                    </div>

                    <h3
                    class="font-bold text-xl">

                        <?= e($service['title']) ?>

                    </h3>

                    <p
                    class="text-gray-600 mt-4">

                        <?= e($service['description']) ?>

                    </p>

                </div>

            <?php endforeach; ?>

        </div>

    </div>

</section>

<section class="section-padding">

    <div class="container-custom">

        <div class="text-center mb-16">

            <span class="text-blue-600 font-bold">
                چرا ما؟
            </span>

            <h2 class="text-4xl font-black mt-4">
                چرا سازه نو را انتخاب کنید؟
            </h2>

        </div>

        <div class="grid md:grid-cols-2 lg:grid-cols-4 gap-8">

            <div class="p-6 lg:p-10 border rounded-3xl">
                <div class="text-5xl mb-4">⚡</div>
                <h3 class="font-bold text-xl mb-3">
                    سرعت اجرا
                </h3>
                <p class="text-gray-600">
                    تصمیم‌گیری سریع و اجرای حرفه‌ای پروژه‌ها.
                </p>
            </div>

            <div class="p-6 lg:p-10 border rounded-3xl">
                <div class="text-5xl mb-4">🎯</div>
                <h3 class="font-bold text-xl mb-3">
                    تخصص بالا
                </h3>
                <p class="text-gray-600">
                    تجربه عملی در پروژه‌های ساختمانی.
                </p>
            </div>

            <div class="p-6 lg:p-10 border rounded-3xl">
                <div class="text-5xl mb-4">📊</div>
                <h3 class="font-bold text-xl mb-3">
                    تحلیل داده محور
                </h3>
                <p class="text-gray-600">
                    تصمیمات بر اساس آمار و داده واقعی.
                </p>
            </div>

            <div class="p-6 lg:p-10 border rounded-3xl">
                <div class="text-5xl mb-4">🤝</div>
                <h3 class="font-bold text-xl mb-3">
                    پشتیبانی مستمر
                </h3>
                <p class="text-gray-600">
                    همراهی تا پایان مسیر رشد پروژه.
                </p>
            </div>

        </div>

    </div>

</section>

<section class="py-20 bg-slate-50">

    <div class="container-custom">

        <div class="text-center mb-12">

            <h2 class="text-3xl font-black">

                مشتریان ما

            </h2>

        </div>

        <div
        class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-6 gap-6">

            <div class="card h-28 flex items-center justify-center transition hover:scale-110 active:scale-105">
                LOGO
            </div>

            <div class="card h-28 flex items-center justify-center transition hover:scale-110 active:scale-105">
                LOGO
            </div>

            <div class="card h-28 flex items-center justify-center transition hover:scale-110 active:scale-105">
                LOGO
            </div>

            <div class="card h-28 flex items-center justify-center transition hover:scale-110 active:scale-105">
                LOGO
            </div>

            <div class="card h-28 flex items-center justify-center transition hover:scale-110 active:scale-105">
                LOGO
            </div>

            <div class="card h-28 flex items-center justify-center transition hover:scale-110 active:scale-105">
                LOGO
            </div>

        </div>

    </div>

</section>

<section
id="portfolio"
class="section-padding">

    <div class="container-custom">

        <div class="text-center mb-16">

            <span class="text-blue-600 font-bold">
                نمونه کارها
            </span>

            <h2 class="text-4xl font-black mt-4">
                پروژه های انجام شده
            </h2>

        </div>

        <div
        class="grid md:grid-cols-2 lg:grid-cols-3 gap-8">

            <?php foreach($portfolioItems as $item): ?>

                <div
                class="border rounded-3xl overflow-hidden transition hover:scale-105 active:scale-95">

                    <div
                    class="aspect-video bg-gray-200 flex items-center justify-center">

                        PROJECT IMAGE

                    </div>

                    <div class="p-6">

                        <h3
                        class="font-bold text-xl">

                            <?= e($item['title']) ?>

                        </h3>

                        <p
                        class="text-gray-600 mt-3">

                            <?= e($item['description']) ?>

                        </p>

                    </div>

                </div>

            <?php endforeach; ?>

        </div>

    </div>

</section>

<section class="section-padding bg-slate-50">

    <div class="container-custom">

        <div class="text-center mb-16">

            <h2 class="text-4xl font-black">

                فرآیند همکاری

            </h2>

        </div>

        <div class="grid md:grid-cols-4 gap-8">

            <div class="text-center">

                <div class="btn btn-primary">

                    01

                </div>

                <h3 class="mt-6 font-bold transition hover:scale-110 active:scale-105">
                    مشاوره
                </h3>

            </div>

            <div class="text-center">

                <div
                class="btn btn-primary">

                    02

                </div>

                <h3 class="mt-6 font-bold transition hover:scale-110 active:scale-105">
                    تحلیل
                </h3>

            </div>

            <div class="text-center">

                <div
                class="btn btn-primary">

                    03

                </div>

                <h3 class="mt-6 font-bold transition hover:scale-110 active:scale-105">
                    اجرا
                </h3>

            </div>

            <div class="text-center">

                <div
                class="btn btn-primary">

                    04

                </div>

                <h3 class="mt-6 font-bold transition hover:scale-110 active:scale-105">
                    پشتیبانی
                </h3>

            </div>

        </div>

    </div>

</section>

<section class="section-padding">

    <div class="container-custom">

        <div class="text-center mb-16">

            <h2 class="text-4xl font-black">

                نظرات مشتریان

            </h2>

        </div>

        <div
        class="grid md:grid-cols-3 gap-8">

            <?php foreach($testimonials as $testimonial): ?>

                <div
                class="border card p-6 lg:p-10 transition hover:scale-105 active:scale-95">

                    <p
                    class="text-gray-600 leading-8">

                        <?= e($testimonial['comment']) ?>

                    </p>

                    <div class="mt-6">

                        <h4 class="font-bold">

                            <?= e($testimonial['fullname']) ?>

                        </h4>

                        <span
                        class="text-gray-500">

                            <?= e($testimonial['position_name']) ?>

                        </span>

                    </div>

                </div>

            <?php endforeach; ?>

        </div>

    </div>

</section>

<section class="pb-20">

    <div class="container-custom">

        <div
        class="btn btn-primary bg-opacity-50">

            <h2 class="text-4xl font-black">

                آماده شروع همکاری هستید؟

            </h2>

            <p class="mt-6 opacity-90">

                برای دریافت مشاوره رایگان با ما در ارتباط باشید.

            </p>

            <a href="#contact"
            class="inline-block mt-8 card text-blue-600 px-8 py-4 font-bold transition hover:scale-110 active:scale-105">

                درخواست جلسه

            </a>

        </div>

    </div>

</section>

<section class="section-padding bg-slate-50">

    <div class="container-custom max-w-4xl">

        <div class="text-center mb-16">

            <h2 class="text-4xl font-black">

                سوالات متداول

            </h2>

        </div>

        <div class="space-y-4">

            <div class="faq-item card border transition hover:scale-105 active:scale-95">

                <button
                class="faq-btn w-full p-6 text-right font-bold">

                    هزینه خدمات چگونه محاسبه می‌شود؟

                </button>

                <div class="faq-content hidden px-6 pb-6 text-gray-600">

                    هزینه بر اساس نوع پروژه و حجم خدمات تعیین می‌شود.

                </div>

            </div>

            <div class="faq-item card border transition hover:scale-105 active:scale-95">

                <button
                class="faq-btn w-full p-6 text-right font-bold">

                    مدت زمان همکاری چقدر است؟

                </button>

                <div class="faq-content hidden px-6 pb-6 text-gray-600">

                    بسته به نوع پروژه متغیر خواهد بود.

                </div>

            </div>

            <div class="faq-item card border transition hover:scale-105 active:scale-95">

                <button
                class="faq-btn w-full p-6 text-right font-bold">

                    آیا مشاوره اولیه رایگان است؟

                </button>

                <div class="faq-content hidden px-6 pb-6 text-gray-600">

                    بله، جلسه اولیه رایگان برگزار می‌شود.

                </div>

            </div>

        </div>

    </div>

</section>

<section
id="articles"
class="section-padding">

    <div class="container-custom">

        <div class="text-center mb-16">

            <h2 class="text-4xl font-black">

                مقالات

            </h2>

        </div>

        <div
        class="grid md:grid-cols-3 gap-8">

            <?php foreach($articles as $article): ?>

                <article
                class="border rounded-3xl overflow-hidden transition hover:scale-105 active:scale-95">

                    <div
                    class="aspect-video bg-gray-200">
                    </div>

                    <div class="p-6">

                        <h3
                        class="font-bold text-xl">

                            <?= e($article['title']) ?>

                        </h3>

                        <p
                        class="text-gray-600 mt-3">

                            <?= e($article['excerpt']) ?>

                        </p>

                    </div>

                </article>

            <?php endforeach; ?>

        </div>

    </div>

</section>

<section class="section-padding bg-slate-50">

    <div class="container-custom">

        <div class="text-center mb-16">

            <h2 class="text-4xl font-black">

                مجوزها و گواهی ها

            </h2>

        </div>

        <div
        class="grid grid-cols-2 md:grid-cols-4 gap-8 transition hover:scale-105">

            <div class="card h-40 flex items-center justify-center transition active:scale-110">
                نماد
            </div>

            <div class="card h-40 flex items-center justify-center transition active:scale-110">
                مجوز
            </div>

            <div class="card h-40 flex items-center justify-center transition active:scale-110">
                گواهی
            </div>

            <div class="card h-40 flex items-center justify-center transition active:scale-110">
                استاندارد
            </div>

        </div>

    </div>

</section>

<section
id="consultation"
class="section-padding">

    <div class="container-custom">

        <div class="max-w-3xl mx-auto">

            <div
            class="card border card p-10">

                <h2
                class="text-4xl font-black text-center mb-10">

                    درخواست مشاوره

                </h2>

                <form id="consultationForm">

                    <div class="grid md:grid-cols-2 gap-5">

                        <input
                        type="text"
                        name="fullname"
                        placeholder="نام و نام خانوادگی"
                        class="border rounded-xl p-4 transition active:scale-105">

                        <input
                        type="text"
                        name="phone"
                        placeholder="شماره تماس"
                        class="border rounded-xl p-4 transition active:scale-105">

                    </div>

                    <textarea
                    name="message"
                    rows="5"
                    placeholder="توضیحات"
                    class="border rounded-xl p-4 w-full mt-5 transition active:scale-105"></textarea>

                    <button
                    type="submit"
                    class="btn btn-primary transition hover:scale-105 active:scale-100">

                        ثبت درخواست

                    </button>

                </form>

                <div
                id="consultationResult"
                class="mt-5">
                </div>

            </div>

        </div>

    </div>

</section>

<?php
require_once 'includes/footer.php';
?>