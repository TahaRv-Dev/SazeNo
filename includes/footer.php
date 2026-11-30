<footer
id="contact"
class="bg-slate-900 text-white py-20">

    <div class="container-custom">

        <div
        class="grid md:grid-cols-2 lg:grid-cols-4 gap-10">

            <div>

                <h3 class="text-2xl font-black">

                    سازه نو

                </h3>

                <p class="mt-6 text-gray-400 leading-8">

                    راهکارهای تخصصی تبلیغات،
                    توسعه و بهینه سازی پروژه های ساختمانی.

                </p>

            </div>

            <div>

                <h4 class="font-bold mb-5">

                    دسترسی سریع

                </h4>

                <ul class="space-y-3 text-gray-400">

                    <li>خانه</li>
                    <li>خدمات</li>
                    <li>نمونه کارها</li>
                    <li>مقالات</li>

                </ul>

            </div>

            <div>

                <h4 class="font-bold mb-5">

                    تماس با ما

                </h4>

                <ul class="space-y-3 text-gray-400">

                    <li><?= e(setting('phone')) ?></li>

                    <li><?= e(setting('email')) ?></li>

                </ul>

            </div>

            <div>

                <h4 class="font-bold mb-5">

                    شبکه های اجتماعی

                </h4>

                <ul class="space-y-3 text-gray-400">

                    <li>Instagram</li>

                    <li>Telegram</li>

                    <li>Linkedin</li>

                </ul>

            </div>

        </div>

        <div
        class="border-t border-slate-700 mt-16 pt-8 text-center text-gray-500">

           <?= e(setting('footer_text')) ?>

        </div>

    </div>

</footer>

<script src="<?= SITE_URL ?>/assets/js/app.js"></script>

</body>
</html>