/**
 * Admin Panel JavaScript
 */

document.addEventListener('DOMContentLoaded', function() {
    // Инициализация тултипов
    const tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
    tooltipTriggerList.map(function (tooltipTriggerEl) {
        return new bootstrap.Tooltip(tooltipTriggerEl);
    });

    // Инициализация поповеров
    const popoverTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="popover"]'));
    popoverTriggerList.map(function (popoverTriggerEl) {
        return new bootstrap.Popover(popoverTriggerEl);
    });

    // Обработчик для мобильного меню
    const sidebarToggle = document.getElementById('sidebarToggle');
    if (sidebarToggle) {
        sidebarToggle.addEventListener('click', function() {
            document.body.classList.toggle('sidebar-collapsed');
        });
    }

    // Анимация для карточек дашборда
    const dashboardCards = document.querySelectorAll('.dashboard-card');
    if (dashboardCards.length > 0) {
        dashboardCards.forEach((card, index) => {
            setTimeout(() => {
                card.classList.add('animated');
            }, 100 * index);
        });
    }

    // Обработчик для кнопок действий в таблицах
    const actionButtons = document.querySelectorAll('.btn-action');
    if (actionButtons.length > 0) {
        actionButtons.forEach(button => {
            button.addEventListener('click', function(e) {
                const action = this.dataset.action;
                const itemId = this.dataset.id;
                
                if (action === 'delete') {
                    if (confirm('Вы уверены, что хотите удалить этот элемент?')) {
                        console.log(`Удаление элемента с ID: ${itemId}`);
                        // Здесь будет AJAX запрос на удаление
                    }
                } else if (action === 'edit') {
                    console.log(`Редактирование элемента с ID: ${itemId}`);
                    // Здесь будет код для редактирования
                }
            });
        });
    }

    // Обработчик для поиска в админке
    const adminSearch = document.querySelector('.admin-search input');
    if (adminSearch) {
        adminSearch.addEventListener('keyup', function(e) {
            if (e.key === 'Enter') {
                const searchQuery = this.value.trim();
                if (searchQuery) {
                    console.log(`Поиск по запросу: ${searchQuery}`);
                    // Здесь будет код для поиска
                }
            }
        });
    }

    // Обработчик для уведомлений
    const notificationIcon = document.querySelector('.admin-notification-icon');
    if (notificationIcon) {
        notificationIcon.addEventListener('click', function(e) {
            e.preventDefault();
            console.log('Открытие панели уведомлений');
            // Здесь будет код для отображения уведомлений
        });
    }

    // Функция для обновления времени на странице
    function updateTime() {
        const timeElement = document.getElementById('currentTime');
        if (timeElement) {
            const now = new Date();
            const hours = now.getHours().toString().padStart(2, '0');
            const minutes = now.getMinutes().toString().padStart(2, '0');
            timeElement.textContent = `${hours}:${minutes}`;
        }
    }

    // Обновление времени каждую минуту
    updateTime();
    setInterval(updateTime, 60000);
});