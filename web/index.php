<?php
header('X-Robots-Tag: index, follow, max-image-preview:large');
require_once __DIR__.'/includes/config.php';
$showcaseDb=connectDB();
$showcaseStats=$showcaseDb->query('SELECT COUNT(*) reports FROM reports')->fetch_assoc();
$showcaseStats['accounts']=(int)$showcaseDb->query('SELECT COUNT(*) accounts FROM users WHERE deleted_at IS NULL')->fetch_assoc()['accounts'];
$showcaseStats['public']=count(portfolio_public_report_ids());$showcaseDb->close();
$pageTitle = "Главная";
include_once __DIR__.'/includes/public-header.php';
?>

<!-- Hero Section -->
<section class="hero-section">
    <div class="hero-background">
        <div class="hero-shapes">
            <div class="shape shape-1"></div>
            <div class="shape shape-2"></div>
            <div class="shape shape-3"></div>
        </div>
    </div>
    
    <div class="container position-relative">
        <div class="row">
            <div class="col-lg-10 mx-auto text-center">
                <!-- Верхний бейдж -->
                <div class="hero-badge-top">
                    <span class="hero-badge-icon">
                        <i class="fas fa-shield-alt"></i>
                    </span>
                    <span class="hero-badge-text">Реквизиты и история проверок</span>
                </div>
                
                <!-- Заголовок -->
                <h1 class="hero-title">
                    Проверка контрагентов <br>
                    <span class="hero-title-gradient">для безопасности вашего бизнеса</span>
                </h1>
                
                <!-- Подзаголовок -->
                <p class="hero-subtitle">
                    Сверьте открытые реквизиты компаний и изучите примеры отчётов.<br>
                    История запросов помогает вернуться к нужной проверке.
                </p>
                
                <!-- Ценовой блок с иконками преимуществ -->
                <div class="hero-features" style="justify-content: center;">
                    <div class="hero-feature-item">
                        <div class="hero-feature-icon">
                            <i class="fas fa-bolt"></i>
                        </div>
                        <div class="hero-feature-text">
                            <strong>2 примера</strong>
                            <span>без входа</span>
                        </div>
                    </div>
                    <div class="hero-feature-item">
                        <div class="hero-feature-icon">
                            <i class="fas fa-tasks"></i>
                        </div>
                        <div class="hero-feature-text">
                            <strong>5 разделов</strong>
                            <span>в каждом отчёте</span>
                        </div>
                    </div>
                    <div class="hero-feature-item hero-feature-price">
                        <div class="hero-feature-icon">
                            <i class="fas fa-tag"></i>
                        </div>
                        <div class="hero-feature-text">
                            <strong>Без оплаты</strong>
                            <span>просмотр примеров</span>
                        </div>
                    </div>
                </div>
                
                <!-- Поисковая форма -->
                <div class="hero-search-wrapper">
                    <form id="search-form" action="<?php echo BASE_URL; ?>search.php" method="get">
                        <div class="hero-search-box">
                            <div class="hero-search-icon">
                                <i class="fas fa-search"></i>
                            </div>
                            <input 
                                type="text" 
                                id="search-query" aria-label="Компания или реквизиты" 
                                name="q" 
                                class="hero-search-input" 
                                placeholder="Введите ИНН, ОГРН или сайт компании..." 
                                autocomplete="off"
                                required
                            >
                            <button type="button" class="hero-search-clear" id="clear-search" aria-label="Очистить поиск" style="display: none;">
                                <i class="fas fa-times"></i>
                            </button>
                            <button type="submit" class="hero-search-button" aria-label="Найти отчёт">
                                <span class="hero-search-button-text">Найти</span>
                                <i class="fas fa-arrow-right"></i>
                            </button>
                        </div>
                        
                        <!-- Опции поиска -->
                        <div class="hero-search-options">
                            <label class="hero-search-option">
                                <input type="radio" name="search_type" value="inn" checked>
                                <span class="hero-search-option-icon"><i class="fas fa-id-card"></i></span>
                                <span class="hero-search-option-text">ИНН/ОГРН</span>
                            </label>
                            <label class="hero-search-option">
                                <input type="radio" name="search_type" value="website">
                                <span class="hero-search-option-icon"><i class="fas fa-globe"></i></span>
                                <span class="hero-search-option-text">Сайт компании</span>
                            </label>
                        </div>
                    </form>
                    
                    <!-- Примеры поиска -->
                    <div class="hero-search-examples">
                        <span class="hero-search-examples-label">Примеры:</span>
                        <a href="/search.php?q=7707083893" class="hero-search-example" data-query="7707083893">7707083893</a>
                        <a href="/search.php?q=sberbank.ru" class="hero-search-example" data-query="sberbank.ru">sberbank.ru</a>
                        <a href="/search.php?q=yandex.ru" class="hero-search-example" data-query="yandex.ru">yandex.ru</a>
                    </div>
                </div>
                
                <!-- Доверие / Социальное доказательство -->
                <div class="hero-trust">
                    <div class="hero-trust-item">
                        <i class="fas fa-star"></i>
                        <span>Публичные примеры: <strong>2</strong></span>
                    </div>
                    <div class="hero-trust-item">
                        <i class="fas fa-clock"></i>
                        <span>Кабинеты: <strong>клиент и администратор</strong></span>
                    </div>
                    <div class="hero-trust-item">
                        <i class="fas fa-shield-alt"></i>
                        <span>Ссылки на открытые источники</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<style>
/* Hero Section Modern Styles */
.hero-section {
    position: relative;
    padding: 100px 0 120px;
    overflow: hidden;
    background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%);
}

.hero-background {
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    overflow: hidden;
}

.hero-shapes {
    position: relative;
    width: 100%;
    height: 100%;
}

.shape {
    position: absolute;
    border-radius: 50%;
    opacity: 0.1;
    animation: float 20s infinite ease-in-out;
}

.shape-1 {
    width: 400px;
    height: 400px;
    background: white;
    top: -100px;
    left: -100px;
    animation-delay: 0s;
}

.shape-2 {
    width: 300px;
    height: 300px;
    background: white;
    top: 50%;
    right: -50px;
    animation-delay: 5s;
}

.shape-3 {
    width: 500px;
    height: 500px;
    background: white;
    bottom: -200px;
    left: 50%;
    animation-delay: 10s;
}

@keyframes float {
    0%, 100% { transform: translateY(0) rotate(0deg); }
    50% { transform: translateY(-30px) rotate(5deg); }
}

/* Badge Top */
.hero-badge-top {
    display: inline-flex;
    align-items: center;
    gap: 10px;
    padding: 12px 24px;
    background: rgba(255, 255, 255, 0.2);
    backdrop-filter: blur(10px);
    border: 1px solid rgba(255, 255, 255, 0.3);
    border-radius: 50px;
    color: #123b57;
    font-size: 0.95em;
    font-weight: 500;
    margin-bottom: 30px;
    animation: slideDown 0.6s ease-out;
}

.hero-badge-icon {
    width: 32px;
    height: 32px;
    display: flex;
    align-items: center;
    justify-content: center;
    background: rgba(255, 255, 255, 0.3);
    border-radius: 50%;
    font-size: 16px;
}

@keyframes slideDown {
    from {
        opacity: 0;
        transform: translateY(-20px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

/* Title */
.hero-title {
    font-size: 3.5rem;
    font-weight: 800;
    color: #123b57;
    margin-bottom: 20px;
    line-height: 1.2;
    text-align: center;
    animation: fadeInUp 0.8s ease-out 0.2s both;
    text-shadow: none;
}

.hero-title-gradient {
    color: #123b57;
}

@keyframes fadeInUp {
    from {
        opacity: 0;
        transform: translateY(30px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

/* Subtitle */
.hero-subtitle {
    font-size: 1.25rem;
    color: #123b57;
    margin-bottom: 40px;
    line-height: 1.6;
    text-align: center;
    animation: fadeInUp 0.8s ease-out 0.4s both;
}

/* Features */
.hero-features {
    display: flex;
    justify-content: center;
    gap: 30px;
    flex-wrap: wrap;
    margin-bottom: 50px;
    animation: fadeInUp 0.8s ease-out 0.6s both;
}

.hero-feature-item {
    display: flex;
    align-items: center;
    gap: 15px;
    padding: 20px 30px;
    background: rgba(255, 255, 255, 0.15);
    backdrop-filter: blur(10px);
    border: 1px solid rgba(255, 255, 255, 0.25);
    border-radius: 16px;
    transition: all 0.3s;
}

.hero-feature-item:hover {
    background: rgba(255, 255, 255, 0.25);
    transform: translateY(-5px);
}

.hero-feature-price {
    background: rgba(255, 215, 0, 0.2);
    border-color: rgba(255, 215, 0, 0.4);
}

.hero-feature-price:hover {
    background: rgba(255, 215, 0, 0.3);
}

.hero-feature-icon {
    width: 50px;
    height: 50px;
    display: flex;
    align-items: center;
    justify-content: center;
    background: rgba(255, 255, 255, 0.3);
    border-radius: 12px;
    font-size: 24px;
    color: #123b57;
}

.hero-feature-text {
    display: flex;
    flex-direction: column;
    color: #123b57;
}

.hero-feature-text strong {
    font-size: 1.4rem;
    font-weight: 700;
}

.hero-feature-text span {
    font-size: 0.9rem;
    opacity: 1;
}

/* Search Wrapper */
.hero-search-wrapper {
    max-width: 800px;
    margin: 0 auto;
    animation: fadeInUp 0.8s ease-out 0.8s both;
}

.hero-search-box {
    display: flex;
    align-items: center;
    background: white;
    border-radius: 16px;
    padding: 8px;
    box-shadow: 0 20px 60px rgba(0, 0, 0, 0.3);
    transition: all 0.3s;
    position: relative;
}

.hero-search-box:hover,
.hero-search-box:focus-within {
    box-shadow: 0 25px 70px rgba(0, 0, 0, 0.4);
    transform: translateY(-2px);
}

.hero-search-icon {
    width: 50px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 20px;
    color: #4facfe;
}

.hero-search-input {
    flex: 1;
    border: none;
    outline: none;
    font-size: 1.1rem;
    padding: 16px 10px;
    background: transparent;
}

.hero-search-input::placeholder {
    color: #65758a;
}

.hero-search-clear {
    width: 40px;
    height: 40px;
    display: flex;
    align-items: center;
    justify-content: center;
    background: #f0f0f0;
    border: none;
    border-radius: 8px;
    color: #666;
    cursor: pointer;
    transition: all 0.3s;
    margin-right: 8px;
}

.hero-search-clear:hover {
    background: #e0e0e0;
    color: #333;
}

.hero-search-button {
    display: flex;
    align-items: center;
    gap: 10px;
    padding: 16px 32px;
    background: #174e9c;
    color: white;
    border: none;
    border-radius: 12px;
    font-size: 1.1rem;
    font-weight: 600;
    cursor: pointer;
    transition: all 0.3s;
    white-space: nowrap;
}

.hero-search-button:hover {
    transform: scale(1.05);
    box-shadow: 0 10px 25px rgba(79, 172, 254, 0.4);

    background: #123e7c;
}

/* Search Options */
.hero-search-options {
    display: flex;
    justify-content: center;
    gap: 15px;
    margin-top: 20px;
}

.hero-search-option {
    display: flex;
    align-items: center;
    gap: 8px;
    padding: 12px 24px;
    background: rgba(255, 255, 255, 0.2);
    backdrop-filter: blur(10px);
    border: 2px solid transparent;
    border-radius: 12px;
    color: #123b57;
    font-weight: 500;
    cursor: pointer;
    transition: all 0.3s;
}

.hero-search-option:hover {
    background: rgba(255, 255, 255, 0.3);
}

.hero-search-option input[type="radio"] {
    display: block;

    position: absolute;

    width: 1px;

    height: 1px;

    opacity: 0;
}

.hero-search-option input[type="radio"]:checked + .hero-search-option-icon + .hero-search-option-text {
    font-weight: 700;
}

.hero-search-option input[type="radio"]:checked ~ * {
    color: #123b57;
}

.hero-search-option:has(input[type="radio"]:checked) {
    background: rgba(255, 255, 255, 0.65);
    border-color: #174e9c;
}

.hero-search-option-icon {
    font-size: 18px;
}

/* Examples */
.hero-search-examples {
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 15px;
    margin-top: 20px;
    flex-wrap: wrap;
}

.hero-search-examples-label {
    color: #123b57;
    font-size: 0.95rem;
}

.hero-search-example {
    padding: 6px 16px;
    background: rgba(255, 255, 255, 0.15);
    border: 1px solid rgba(255, 255, 255, 0.25);
    border-radius: 20px;
    color: #123b57;
    text-decoration: none;
    font-size: 0.9rem;
    transition: all 0.3s;
}

.hero-search-example:hover {
    background: rgba(255, 255, 255, 0.3);
    color: #123b57;
    transform: scale(1.05);
}

/* Trust */
.hero-trust {
    display: flex;
    justify-content: center;
    gap: 40px;
    margin-top: 50px;
    flex-wrap: wrap;
}

.hero-trust-item {
    display: flex;
    align-items: center;
    gap: 10px;
    color: #123b57;
    font-size: 0.95rem;
}

.hero-trust-item i {
    font-size: 20px;
}

.hero-trust-item strong {
    color: #123b57;
    font-weight: 700;
}

/* Responsive */
@media (max-width: 768px) {
    .hero-title {
        font-size: 2.2rem;
    }
    
    .hero-subtitle {
        font-size: 1.1rem;
    }
    
    .hero-features {
        gap: 15px;
    }
    
    .hero-feature-item {
        padding: 15px 20px;
    }
    
    .hero-search-button-text {
        display: none;
    }
    
    .hero-trust {
        gap: 20px;
    }
    
    .hero-trust-item {
        font-size: 0.85rem;
    }
}
.hero-search-option:focus-within,.hero-search-button:focus-visible,.hero-search-example:focus-visible,.hero-search-clear:focus-visible{outline:3px solid #123b57;outline-offset:3px}
@media(prefers-reduced-motion:reduce){.hero-section *{animation:none!important;transition:none!important;scroll-behavior:auto!important}}
</style>

<script nonce="<?=sanitize($GLOBALS['portfolio_nonce'])?>">
// Изменение placeholder при переключении типа поиска
document.querySelectorAll('input[name="search_type"]').forEach(radio => {
    radio.addEventListener('change', function() {
        const searchInput = document.getElementById('search-query');
        if (this.value === 'inn') {
            searchInput.placeholder = 'Введите ИНН или ОГРН...';
        } else if (this.value === 'website') {
            searchInput.placeholder = 'Введите сайт компании (например, yandex.ru)...';
        }
    });
});

// Очистка поиска
document.getElementById('search-query').addEventListener('input', function() {
    const clearBtn = document.getElementById('clear-search');
    if (this.value.length > 0) {
        clearBtn.style.display = 'flex';
    } else {
        clearBtn.style.display = 'none';
    }
});

document.getElementById('clear-search').addEventListener('click', function() {
    document.getElementById('search-query').value = '';
    this.style.display = 'none';
    document.getElementById('search-query').focus();
});

// Примеры поиска
document.querySelectorAll('.hero-search-example').forEach(example => {
    example.addEventListener('click', function(e) {
        e.preventDefault();
        const query = this.getAttribute('data-query');
        document.getElementById('search-query').value = query;
        document.getElementById('clear-search').style.display = 'flex';
        
        // Автоматически выбираем нужный тип поиска
        if (query.match(/^\d+$/)) {
            // Если только цифры - выбираем ИНН
            document.querySelector('input[name="search_type"][value="inn"]').checked = true;
            document.getElementById('search-query').placeholder = 'Введите ИНН или ОГРН...';
        } else {
            // Иначе - сайт
            document.querySelector('input[name="search_type"][value="website"]').checked = true;
            document.getElementById('search-query').placeholder = 'Введите сайт компании (например, yandex.ru)...';
        }
    });
});
</script>

<!-- Features Section -->
<section class="py-4 features-section">
    <div class="container">
        <div class="row text-center mb-5">
            <div class="col-lg-8 mx-auto">
                <div class="section-header-wrapper">
                    <h2 class="section-title-special">Направления проверки контрагента</h2>
                    <div class="section-subtitle-badge">
                        <span class="badge-icon"><i class="fas fa-shield-alt"></i></span>
                        <span class="badge-text">На что обратить внимание при сверке документов</span>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="row">
            <div class="col-md-4 mb-3">
                <div class="feature-box">
                    <div class="feature-icon">
                        <i class="fas fa-id-card"></i>
                    </div>
                    <h3 class="h5">Идентификация и статусы</h3>
                    <p>Полные регистрационные данные, ОГРН/ИНН, статус в реестре, адреса, контакты и банковские реквизиты.</p>
                </div>
            </div>
            
            <div class="col-md-4 mb-3">
                <div class="feature-box">
                    <div class="feature-icon">
                        <i class="fas fa-users"></i>
                    </div>
                    <h3 class="h5">Владельцы и структура</h3>
                    <p>Учредители, бенефициары, руководители, история смены руководства, связанные компании и аффилированные лица.</p>
                </div>
            </div>
            
            <div class="col-md-4 mb-3">
                <div class="feature-box">
                    <div class="feature-icon">
                        <i class="fas fa-briefcase"></i>
                    </div>
                    <h3 class="h5">Вид деятельности</h3>
                    <p>Основной и дополнительные ОКВЭД, география деятельности, ключевые контрагенты и партнерства.</p>
                </div>
            </div>
            
            <div class="col-md-4 mb-3">
                <div class="feature-box">
                    <div class="feature-icon">
                        <i class="fas fa-chart-line"></i>
                    </div>
                    <h3 class="h5">Финансы и отчетность</h3>
                    <p>Выручка, прибыль, активы, обязательства, динамика показателей, платежная дисциплина и кредитный рейтинг.</p>
                </div>
            </div>
            
            <div class="col-md-4 mb-3">
                <div class="feature-box">
                    <div class="feature-icon">
                        <i class="fas fa-gavel"></i>
                    </div>
                    <h3 class="h5">Судебные споры</h3>
                    <p>Арбитражные дела, исполнительные производства, банкротство, антимонопольные дела и штрафы.</p>
                </div>
            </div>
            
            <div class="col-md-4 mb-3">
                <div class="feature-box">
                    <div class="feature-icon">
                        <i class="fas fa-file-invoice-dollar"></i>
                    </div>
                    <h3 class="h5">Налоги и режим</h3>
                    <p>Налоговый режим (ОСН/УСН/ЕНВД/патент), задолженности по налогам, НДС-статус, упоминания в перечнях.</p>
                </div>
            </div>
            
            <div class="col-md-4 mb-3">
                <div class="feature-box">
                    <div class="feature-icon">
                        <i class="fas fa-certificate"></i>
                    </div>
                    <h3 class="h5">Лицензии и сертификация</h3>
                    <p>Лицензии, допуски, аттестаты, сертификаты, соответствие лицензий услугам, истёкшие лицензии.</p>
                </div>
            </div>
            
            <div class="col-md-4 mb-3">
                <div class="feature-box">
                    <div class="feature-icon">
                        <i class="fas fa-file-contract"></i>
                    </div>
                    <h3 class="h5">Госзакупки и госконтракты</h3>
                    <p>Участие в закупках, исполнение контрактов, зависимость от одного заказчика, процент расторжений.</p>
                </div>
            </div>
            
            <div class="col-md-4 mb-3">
                <div class="feature-box">
                    <div class="feature-icon">
                        <i class="fas fa-building"></i>
                    </div>
                    <h3 class="h5">Имущество и обременения</h3>
                    <p>Недвижимость, транспорт, залоги, обременения, лизинг, оценка имущественного положения.</p>
                </div>
            </div>
            
            <div class="col-md-4 mb-3">
                <div class="feature-box">
                    <div class="feature-icon">
                        <i class="fas fa-trademark"></i>
                    </div>
                    <h3 class="h5">Интеллектуальная собственность</h3>
                    <p>Товарные знаки, патенты, программное обеспечение, доменные имена, история владения.</p>
                </div>
            </div>
            
            <div class="col-md-4 mb-3">
                <div class="feature-box">
                    <div class="feature-icon">
                        <i class="fas fa-globe"></i>
                    </div>
                    <h3 class="h5">Цифровой след</h3>
                    <p>Сайты, SSL, CMS, возраст домена, прозрачность реквизитов, веб-архив, трафик, SEO-метрики.</p>
                </div>
            </div>
            
            <div class="col-md-4 mb-3">
                <div class="feature-box">
                    <div class="feature-icon">
                        <i class="fas fa-newspaper"></i>
                    </div>
                    <h3 class="h5">Репутация и медиа</h3>
                    <p>Публикации в СМИ, профильные форумы, официальные заявления, опровержения, негативные упоминания.</p>
                </div>
            </div>
            
            <div class="col-md-4 mb-3">
                <div class="feature-box">
                    <div class="feature-icon">
                        <i class="fas fa-comments"></i>
                    </div>
                    <h3 class="h5">Отзывы клиентов</h3>
                    <p>Отзывы на маркетплейсах и в каталогах, тональность и темы жалоб, ответы компании, скорость реакции.</p>
                </div>
            </div>
            
            <div class="col-md-4 mb-3">
                <div class="feature-box">
                    <div class="feature-icon">
                        <i class="fas fa-user-tie"></i>
                    </div>
                    <h3 class="h5">Команда и найм</h3>
                    <p>Вакансии, динамика численности персонала, отзывы сотрудников, ФОТ, текучесть кадров.</p>
                </div>
            </div>
            
            <div class="col-md-4 mb-3">
                <div class="feature-box">
                    <div class="feature-icon">
                        <i class="fas fa-ban"></i>
                    </div>
                    <h3 class="h5">Санкции, ПЭП, списки</h3>
                    <p>Санкционные списки, публичные должностные лица, экспортный контроль, рынки с повышенным риском.</p>
                </div>
            </div>
            
            <div class="col-md-4 mb-3">
                <div class="feature-box">
                    <div class="feature-icon">
                        <i class="fas fa-check-circle"></i>
                    </div>
                    <h3 class="h5">Деловые требования</h3>
                    <p>Сертификаты ISO, экологические разрешения, нарушения, регуляторные штрафы, системные нарушения.</p>
                </div>
            </div>
            
            <div class="col-md-4 mb-3">
                <div class="feature-box">
                    <div class="feature-icon">
                        <i class="fas fa-shield-alt"></i>
                    </div>
                    <h3 class="h5">Безопасность и киберриски</h3>
                    <p>Утечки данных, фишинговые двойники, бренд-сквоттинг, политики безопасности, уязвимости.</p>
                </div>
            </div>
            
            <div class="col-md-4 mb-3">
                <div class="feature-box">
                    <div class="feature-icon">
                        <i class="fas fa-file-signature"></i>
                    </div>
                    <h3 class="h5">Контрактная практика</h3>
                    <p>Публичные шаблоны договоров, условия оплаты, возвратов, штрафов, реквизиты юрлица в документах.</p>
                </div>
            </div>
            
            <div class="col-md-4 mb-3">
                <div class="feature-box">
                    <div class="feature-icon">
                        <i class="fas fa-bullhorn"></i>
                    </div>
                    <h3 class="h5">Маркетинг и продажи</h3>
                    <p>Ключевые обещания и гарантии, соответствие обещаний требованиям, показатели продвижения.</p>
                </div>
            </div>
            
            <div class="col-md-4 mb-3">
                <div class="feature-box">
                    <div class="feature-icon">
                        <i class="fas fa-chart-pie"></i>
                    </div>
                    <h3 class="h5">Рынок и конкуренты</h3>
                    <p>Размер рынка и сегмента, доля компании, ключевые конкуренты, сильные и слабые стороны.</p>
                </div>
            </div>
            
            <div class="col-md-4 mb-3">
                <div class="feature-box">
                    <div class="feature-icon">
                        <i class="fas fa-exclamation-triangle"></i>
                    </div>
                    <h3 class="h5">Оценка рисков</h3>
                    <p>Итоговая оценка надежности контрагента с выделением красных флагов и рекомендациями по безопасной работе.</p>
                </div>
            </div>
        </div>
        
        <div class="text-center mt-3 mb-2">
            <a href="#search-form" class="btn btn-primary btn-lg px-5 py-3">Посмотреть отчёты</a>
        </div>
    </div>
</section>


<!-- Stats Section -->
<section class="stats-section">
    <div class="container">
        <h2 class="section-title text-center">Наша статистика</h2>
        <p class="section-subtitle text-center">Готовые примеры и история, доступные в демоверсии</p>
        
        <div class="row justify-content-center mt-5">
            <div class="col-lg-10 mx-auto">
                <div class="row justify-content-center">
                    <div class="col-md-3 col-sm-6 mb-4">
                        <div class="stat-box">
                            <div class="stat-icon">
                                <i class="fas fa-tasks"></i>
                            </div>
                            <div class="stat-number counter" data-target="<?=(int)$showcaseStats['reports']?>"><?=(int)$showcaseStats['reports']?></div>
                            <div class="stat-text">сохранённых отчётов</div>
                        </div>
                    </div>
                    
                    <div class="col-md-3 col-sm-6 mb-4">
                        <div class="stat-box">
                            <div class="stat-icon">
                                <i class="fas fa-clock"></i>
                            </div>
                            <div class="stat-number counter" data-target="<?=(int)$showcaseStats['public']?>"><?=(int)$showcaseStats['public']?></div>
                            <div class="stat-text">публичных примера</div>
                        </div>
                    </div>
                    
                    <div class="col-md-3 col-sm-6 mb-4">
                        <div class="stat-box">
                            <div class="stat-icon">
                                <i class="fas fa-database"></i>
                            </div>
                            <div class="stat-number counter" data-target="5">5</div>
                            <div class="stat-text">разделов в отчёте</div>
                        </div>
                    </div>
                    
                    <div class="col-md-3 col-sm-6 mb-4">
                        <div class="stat-box highlight">
                            <div class="stat-icon">
                                <i class="fas fa-chart-pie"></i>
                            </div>
                            <div class="stat-number counter" data-target="<?=(int)$showcaseStats['accounts']?>"><?=(int)$showcaseStats['accounts']?></div>
                            
                            <div class="stat-text">учётных записей</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- How It Works Section -->
<section class="how-it-works-section">
    <div class="container">
        <div class="row text-center mb-5">
            <div class="col-lg-8 mx-auto">
                <h2 class="section-title">Как это работает</h2>
                <p class="section-subtitle">Найдите компанию, откройте отчёт и изучите документы</p>
            </div>
        </div>
        
        <div class="row">
            <div class="col-md-4 mb-4">
                <div class="step-box">
                    <div class="step-circle">
                        <span class="step-number">1</span>
                    </div>
                    <div class="step-content">
                        <h3 class="step-title">Найдите компанию</h3>
                        <p class="step-description">Введите название, ИНН, ОГРН или сайт компании. Для знакомства доступны публичные примеры Сбербанка и Яндекса.</p>
                    </div>
                </div>
            </div>
            
            <div class="col-md-4 mb-4">
                <div class="step-box">
                    <div class="step-circle">
                        <span class="step-number">2</span>
                    </div>
                    <div class="step-content">
                        <h3 class="step-title">Откройте отчёт</h3>
                        <p class="step-description">Посмотрите реквизиты, ссылки на источники и перечень документов для сверки.</p>
                    </div>
                </div>
            </div>
            
            <div class="col-md-4 mb-4">
                <div class="step-box">
                    <div class="step-circle">
                        <span class="step-number">3</span>
                    </div>
                    <div class="step-content">
                        <h3 class="step-title">Посмотрите историю</h3>
                        <p class="step-description">В кабинете клиента собраны отчёты, история расчётов и обращения в поддержку.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Our Mission Section -->
<section class="mission-section py-5">
    <div class="container">
        <div class="row text-center mb-5">
            <div class="col-lg-8 mx-auto">
                <div class="section-header-wrapper">
                    <h2 class="section-title-special">Наша миссия</h2>
                    <div class="section-subtitle-badge">
                        <span class="badge-icon"><i class="fas fa-shield-alt"></i></span>
                        <span class="badge-text">Понятная информация для деловых решений</span>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="row">
            <div class="col-lg-10 mx-auto">
                <div class="mission-content-modern">
                    <div class="mission-header">
                        <div class="mission-icon">
                            <i class="fas fa-network-wired"></i>
                        </div>
                    </div>
                    
                    <div class="mission-body">
                        <div class="mission-paragraph">
                            <div class="paragraph-icon"><i class="fas fa-database"></i></div>
                            <div class="paragraph-content">
                                <h3 class="paragraph-title">Работа с реквизитами</h3>
                                <p class="mission-text">
                                    В одном отчёте собраны название компании, ИНН, ОГРН и ссылки на открытые источники. Реквизиты удобно сопоставить с данными из счёта, договора или карточки поставщика.
                                </p>
                            </div>
                        </div>
                        
                        <div class="mission-paragraph">
                            <div class="paragraph-icon"><i class="fas fa-server"></i></div>
                            <div class="paragraph-content">
                                <h3 class="paragraph-title">История взаимодействий</h3>
                                <p class="mission-text">
                                    В кабинете сохранены отчёты, запросы и обращения в поддержку. Поиск помогает найти нужную компанию, а история — вернуться к предыдущей проверке.
                                </p>
                            </div>
                        </div>
                        
                        <div class="mission-paragraph">
                            <div class="paragraph-icon"><i class="fas fa-chart-line"></i></div>
                            <div class="paragraph-content">
                                <h3 class="paragraph-title">Понятная форма отчёта</h3>
                                <p class="mission-text">
                                    Пять разделов отчёта помогают последовательно разобрать реквизиты, контекст запроса, документы и дальнейшие действия. Ссылки на источники отделены от пояснений и перечня вопросов для сверки.
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="text-center mt-5">
                    <a href="#search-form" class="btn btn-primary btn-lg px-5 py-3">Посмотреть отчёты</a>
                </div>
            </div>
        </div>
    </div>
</section>



<script src="/assets/project-notice.js" defer></script>
<?php include_once __DIR__.'/includes/public-footer.php'; ?>