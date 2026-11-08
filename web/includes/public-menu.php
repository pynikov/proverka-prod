<nav class="navbar navbar-expand-lg navbar-light bg-light shadow-sm">
    <div class="container">
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarMain" aria-controls="navbarMain" aria-expanded="false" aria-label="Меню">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarMain">
            <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                <li class="nav-item mx-1">
                    <a class="nav-link <?php echo (basename($_SERVER['PHP_SELF']) == 'index.php') ? 'active fw-bold' : ''; ?> rounded-pill px-3" href="<?php echo BASE_URL; ?>">
                        <i class="fas fa-home me-1"></i> Главная
                    </a>
                </li>
                <li class="nav-item mx-1">
                    <a class="nav-link <?php echo (basename($_SERVER['PHP_SELF']) == 'services.php') ? 'active fw-bold' : ''; ?> rounded-pill px-3" href="<?php echo rtrim(BASE_URL,'/'); ?>/services.php">
                        <i class="fas fa-list-check me-1"></i> Услуги
                    </a>
                </li>
                <li class="nav-item mx-1">
                    <a class="nav-link <?php echo (basename($_SERVER['PHP_SELF']) == 'how-it-works.php') ? 'active fw-bold' : ''; ?> rounded-pill px-3" href="<?php echo rtrim(BASE_URL,'/'); ?>/how-it-works.php">
                        <i class="fas fa-gears me-1"></i> Как это работает
                    </a>
                </li>
                <li class="nav-item mx-1">
                    <a class="nav-link <?php echo (basename($_SERVER['PHP_SELF']) == 'search.php') ? 'active fw-bold' : ''; ?> rounded-pill px-3" href="/search.php">
                        <i class="fas fa-file-alt me-1"></i> Поиск отчётов
                    </a>
                </li>
                <li class="nav-item mx-1">
                    <a class="nav-link <?php echo (basename($_SERVER['PHP_SELF']) == 'faq.php') ? 'active fw-bold' : ''; ?> rounded-pill px-3" href="<?php echo rtrim(BASE_URL,'/'); ?>/faq.php">
                        <i class="fas fa-question-circle me-1"></i> Вопросы
                    </a>
                </li>
                <li class="nav-item mx-1">
                    <a class="nav-link <?php echo (basename($_SERVER['PHP_SELF']) == 'support.php') ? 'active fw-bold' : ''; ?> rounded-pill px-3" href="<?php echo rtrim(BASE_URL,'/'); ?>/support.php">
                        <i class="fas fa-headset me-1"></i> Обратная связь
                    </a>
                </li>
            </ul>
            <div class="d-flex">
                <?php if(isset($_SESSION['admin_logged_in']) && $_SESSION['admin_logged_in'] === true): ?>
                    <div class="dropdown">
                        <button class="btn btn-primary rounded-pill px-4 dropdown-toggle" type="button" id="userDropdown" data-bs-toggle="dropdown" aria-expanded="false">
                            <i class="fas fa-user-circle me-1"></i> <?php echo isset($_SESSION['user_email']) ? sanitize($_SESSION['user_email']) : 'Пользователь'; ?>
                        </button>
                        <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="userDropdown">
                            <?php if(isset($_SESSION['admin_role']) && $_SESSION['admin_role'] === 'admin'): ?>
                                <li><a class="dropdown-item" href="<?php echo rtrim(BASE_URL,'/'); ?>/admin-dashboard.php"><i class="fas fa-shield-alt me-2"></i>Панель администратора</a></li>
                            <?php else: ?>
                                <li><a class="dropdown-item" href="<?php echo rtrim(BASE_URL,'/'); ?>/user-dashboard.php"><i class="fas fa-user-circle me-2"></i>Личный кабинет</a></li>
                            <?php endif; ?>
                            <li><hr class="dropdown-divider"></li>
                            <li><a class="dropdown-item" href="<?php echo rtrim(BASE_URL,'/'); ?>/logout.php"><i class="fas fa-sign-out-alt me-2"></i>Выйти</a></li>
                        </ul>
                    </div>
                <?php else: ?>
                    <a href="<?php echo rtrim(BASE_URL,'/'); ?>/search.php" class="btn btn-success rounded-pill px-4 me-2">
                        <i class="fas fa-file-alt me-1" aria-hidden="true"></i> Примеры
                    </a>
                    <a href="<?php echo rtrim(BASE_URL,'/'); ?>/login.php" class="btn btn-outline-primary rounded-pill px-4">
                        <i class="fas fa-sign-in-alt me-1"></i> Войти
                    </a>
                <?php endif; ?>
            </div>
        </div>
    </div>
</nav>