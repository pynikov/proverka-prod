<footer class="bg-dark text-white py-5">
        <div class="container">
            <div class="row">
                <div class="col-md-4 mb-4 mb-md-0">
                    <h5 class="mb-3">О сервисе</h5>
                    <p>Реквизиты компаний, отчёты и история запросов в одном сервисе.</p>
                    
                </div>
                <div class="col-md-4 mb-4 mb-md-0">
                    <h5 class="mb-3">Контакты</h5>
                    <p><i class="fas fa-map-marker-alt me-2"></i> г. Москва</p>
                    <p><i class="fas fa-headset me-2" aria-hidden="true"></i> Помощь с отчётами и оплатой</p>
                    <p><a href="/support.php" class="text-white"><i class="fas fa-comments me-2" aria-hidden="true"></i> Написать в поддержку</a></p>
                </div>
                <div class="col-md-4">
                    <h5 class="mb-3">Полезные ссылки</h5>
                    <div class="d-flex">
                        <a href="/support.php" class="text-white me-3 fs-4" aria-label="Поддержка" title="Поддержка"><i class="fas fa-comments" aria-hidden="true"></i></a>
                        <a href="/search.php" class="text-white me-3 fs-4" aria-label="Примеры отчётов" title="Примеры отчётов"><i class="fas fa-file-alt" aria-hidden="true"></i></a>
                        <a href="/faq.php" class="text-white fs-4" aria-label="Вопросы и ответы" title="Вопросы и ответы"><i class="fas fa-question-circle" aria-hidden="true"></i></a>
                    </div>
                    <div class="mt-4">
                        <h5 class="mb-3">История оплат</h5>
                        <div class="d-flex">
                            <i class="fab fa-cc-visa me-2 fs-3"></i>
                            <i class="fab fa-cc-mastercard me-2 fs-3"></i>
                            <i class="fas fa-wallet fs-3"></i>
                        </div>
                    </div>
                </div>
            </div>
            <hr class="my-4">
            <div class="row">
                <div class="col-md-6 mb-3 mb-md-0">
                    <p class="mb-0">&copy; <?php echo date('Y'); ?> Информационный сервис проверки контрагентов. Все права защищены.</p>
                </div>
                <div class="col-md-6 text-md-end">
                    <a href="<?php echo rtrim(BASE_URL,'/'); ?>/page.php?slug=demo-data" class="text-white text-decoration-none me-3">Данные демоверсии</a>
                    <a href="<?php echo rtrim(BASE_URL,'/'); ?>/page.php?slug=about" class="text-white text-decoration-none">О возможностях сервиса</a>
                </div>
            </div>
        </div>
    </footer>

    
    <script src="<?php echo rtrim(BASE_URL,'/'); ?>/js/main.js"></script>
<?php require_once __DIR__.'/wdsr-attribution.php'; echo wdsr_attribution_html(); ?>
</body>
</html>