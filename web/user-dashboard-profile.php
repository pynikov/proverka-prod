<?php
require_once __DIR__.'/includes/config.php';
// Этот файл подключается из user-dashboard.php
if (!isset($user)) {
    die('Access denied');
}
?>

<div class="content-card">
    <h4 class="mb-4"><i class="fas fa-user-edit me-2 text-primary"></i>Настройки профиля</h4>
    
    <!-- Обновление email -->
    <div class="mb-5">
        <h5 class="mb-3">Основная информация</h5>
        <form method="POST" action="?tab=profile">
            <input type="hidden" name="action" value="update_profile">
            
            <div class="mb-3">
                <label for="email" class="form-label">Электронная почта</label>
                <input type="email" 
                       class="form-control" 
                       id="email" 
                       name="email" 
                       value="<?php echo htmlspecialchars($user['email']); ?>" 
                       required>
                <div class="form-text">Адрес для связи по вопросам отчётов</div>
            </div>
            
            <div class="mb-3">
                <label class="form-label">Роль</label>
                <input type="text" 
                       class="form-control" 
                       value="Пользователь" 
                       disabled>
            </div>
            
            <div class="mb-3">
                <label class="form-label">Статус аккаунта</label>
                <div>
                    <?php if ($user['status'] === 'active'): ?>
                        <span class="badge bg-success">
                            <i class="fas fa-check-circle me-1"></i>Активен
                        </span>
                    <?php else: ?>
                        <span class="badge bg-danger">
                            <i class="fas fa-ban me-1"></i>Заблокирован
                        </span>
                    <?php endif; ?>
                </div>
            </div>
            
            <div class="mb-3">
                <label class="form-label">Дата регистрации</label>
                <input type="text" 
                       class="form-control" 
                       value="<?php echo date('d.m.Y H:i', strtotime($user['created_at'])); ?>" 
                       disabled>
            </div>
            
            <div class="mb-3">
                <label class="form-label">Последний вход</label>
                <input type="text" 
                       class="form-control" 
                       value="<?php echo $user['last_login'] ? date('d.m.Y H:i', strtotime($user['last_login'])) : 'Никогда'; ?>" 
                       disabled>
            </div>
            
            <button type="submit" class="btn btn-primary">
                <i class="fas fa-save me-2"></i>Сохранить изменения
            </button>
        </form>
    </div>
    
    <hr class="my-5">
    
    <!-- Смена пароля -->
    <div class="mb-5">
        <h5 class="mb-3">Изменить пароль</h5>
        <form method="POST" action="?tab=profile">
            <input type="hidden" name="action" value="change_password">
            
            <div class="mb-3">
                <label for="current_password" class="form-label">Текущий пароль</label>
                <input type="password" 
                       class="form-control" 
                       id="current_password" 
                       name="current_password" 
                       required>
            </div>
            
            <div class="mb-3">
                <label for="new_password" class="form-label">Новый пароль</label>
                <input type="password" 
                       class="form-control" 
                       id="new_password" 
                       name="new_password" 
                       minlength="6" 
                       required>
                <div class="form-text">Минимум 6 символов</div>
            </div>
            
            <div class="mb-3">
                <label for="confirm_password" class="form-label">Подтвердите новый пароль</label>
                <input type="password" 
                       class="form-control" 
                       id="confirm_password" 
                       name="confirm_password" 
                       minlength="6" 
                       required>
            </div>
            
            <button type="submit" class="btn btn-warning">
                <i class="fas fa-key me-2"></i>Изменить пароль
            </button>
        </form>
    </div>
    
    <hr class="my-5">
    
    <!-- Удаление профиля -->
    <div class="danger-zone">
        <h5 class="mb-3 text-danger"><i class="fas fa-exclamation-triangle me-2"></i>Опасная зона</h5>
        <div class="alert alert-danger">
            <strong>Внимание!</strong> Удаление профиля является необратимым действием. Ваши отчеты останутся в системе, но доступ к ним будет утерян.
        </div>
        
        <button type="button" class="btn btn-danger" data-bs-toggle="modal" data-bs-target="#deleteAccountModal">
            <i class="fas fa-trash me-2"></i>Удалить профиль
        </button>
    </div>
</div>

<!-- Модальное окно подтверждения удаления -->
<div class="modal fade" id="deleteAccountModal" tabindex="-1" aria-labelledby="deleteAccountModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-danger text-white">
                <h5 class="modal-title" id="deleteAccountModalLabel">
                    <i class="fas fa-exclamation-triangle me-2"></i>Подтверждение удаления
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Закрыть"></button>
            </div>
            <form method="POST" action="?tab=profile">
                <div class="modal-body">
                    <input type="hidden" name="action" value="delete_account">
                    
                    <p class="mb-3">Вы уверены, что хотите <strong>безвозвратно удалить</strong> свой профиль?</p>
                    
                    <div class="alert alert-warning">
                        <ul class="mb-0">
                            <li>Доступ к вашему аккаунту будет утерян</li>
                            <li>Отчеты останутся в системе, но вы не сможете их просматривать</li>
                            <li>Это действие нельзя отменить</li>
                        </ul>
                    </div>
                    
                    <div class="form-check mb-3">
                        <input class="form-check-input" 
                               type="checkbox" 
                               id="confirm_delete" 
                               name="confirm_delete" 
                               required>
                        <label class="form-check-label" for="confirm_delete">
                            Я понимаю последствия и хочу удалить профиль
                        </label>
                    </div>
                    
                    <div class="mb-3">
                        <label for="delete_password" class="form-label">Введите пароль для подтверждения:</label>
                        <input type="password" 
                               class="form-control" 
                               id="delete_password" 
                               name="delete_password" 
                               required>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                        <i class="fas fa-times me-2"></i>Отмена
                    </button>
                    <button type="submit" class="btn btn-danger">
                        <i class="fas fa-trash me-2"></i>Удалить профиль
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
