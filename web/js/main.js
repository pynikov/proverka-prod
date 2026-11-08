document.addEventListener('DOMContentLoaded', function() {
    // Функция копирования email в буфер обмена
    const supportBadge = document.getElementById('support-email-badge');
    if (supportBadge) {
        supportBadge.addEventListener('click', function() {
            const email = this.getAttribute('data-email');
            
            // Создаем временный элемент для копирования
            const tempInput = document.createElement('input');
            tempInput.value = email;
            document.body.appendChild(tempInput);
            tempInput.select();
            
            // Копируем текст
            document.execCommand('copy');
            document.body.removeChild(tempInput);
            
            // Показываем уведомление о копировании
            this.classList.add('copied');
            
            // Убираем класс через 2 секунды
            setTimeout(() => {
                this.classList.remove('copied');
            }, 2000);
        });
    }
    
    // Инициализация всплывающих подсказок
    var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
    var tooltipList = tooltipTriggerList.map(function (tooltipTriggerEl) {
        return new bootstrap.Tooltip(tooltipTriggerEl);
    });
    
    // Функционал поисковой строки
    const searchInput = document.getElementById('search-query');
    const searchClear = document.querySelector('.search-clear');
    const searchForm = document.getElementById('search-form');
    const searchTypeInn = document.getElementById('search-inn');
    const searchTypeWebsite = document.getElementById('search-website');
    
    if (searchInput && searchClear) {
        // Очистка поля поиска
        searchClear.addEventListener('click', function() {
            searchInput.value = '';
            searchInput.focus();
            this.style.display = 'none';
        });
        
        // Показать/скрыть кнопку очистки
        searchInput.addEventListener('input', function() {
            searchClear.style.display = this.value ? 'block' : 'none';
        });
    }
    
    if (searchForm && searchTypeInn && searchTypeWebsite) {
        // Изменение плейсхолдера в зависимости от типа поиска
        searchTypeInn.addEventListener('change', function() {
            if (this.checked) {
                searchInput.placeholder = 'Введите ИНН, ОГРН или ИП';
                
                // Валидация для цифр
                searchInput.pattern = '\\d+';
                searchInput.title = 'Введите только цифры';
            }
        });
        
        searchTypeWebsite.addEventListener('change', function() {
            if (this.checked) {
                searchInput.placeholder = 'Введите адрес сайта компании';
                
                // Убираем ограничение на цифры
                searchInput.removeAttribute('pattern');
                searchInput.removeAttribute('title');
            }
        });
        
        // Валидация формы перед отправкой
        searchForm.addEventListener('submit', function(e) {
            const query = searchInput.value.trim();
            
            if (!query) {
                e.preventDefault();
                return;
            }
            
            if (searchTypeInn.checked) {
                // Проверка, что введены только цифры для ИНН/ОГРН
                if (!/^\d+$/.test(query)) {
                    e.preventDefault();
                    alert('Пожалуйста, введите только цифры для поиска по ИНН/ОГРН');
                    return;
                }
            } else {
                // Базовая валидация URL
                if (!/^[a-zA-Z0-9]([a-zA-Z0-9\-\.]+)?\.([a-zA-Z]{2,})/.test(query) && 
                    !query.startsWith('http://') && 
                    !query.startsWith('https://')) {
                    
                    // Если пользователь ввел домен без http/https, добавляем https://
                    searchInput.value = 'https://' + query;
                }
            }
        });
    }

    // Плавная прокрутка для якорных ссылок
    document.querySelectorAll('a[href^="#"]').forEach(anchor => {
        anchor.addEventListener('click', function (e) {
            e.preventDefault();
            
            const targetId = this.getAttribute('href');
            if (targetId === '#') return;
            
            const targetElement = document.querySelector(targetId);
            if (targetElement) {
                window.scrollTo({
                    top: targetElement.offsetTop - 70,
                    behavior: 'smooth'
                });
            }
        });
    });

    // Respect motion preferences and keep useful content visible without animation.
    if (window.matchMedia('(prefers-reduced-motion: reduce)').matches || !('IntersectionObserver' in window)) {
        document.querySelectorAll('.counter').forEach(counter => { counter.textContent = counter.dataset.target; });
        document.querySelectorAll('.stat-box').forEach(box => box.classList.add('animated'));
        document.querySelectorAll('.step-box').forEach(box => box.classList.add('step-box-animated'));
        return;
    }

    // Улучшенный счетчик данных для проверки
    const counters = document.querySelectorAll('.counter');
    if (counters.length > 0) {
        const options = {
            threshold: 0.2,
            rootMargin: '0px 0px -100px 0px'
        };
        
        // Анимация для блоков статистики
        const statBoxes = document.querySelectorAll('.stat-box');
        if (statBoxes.length > 0) {
            const statBoxObserver = new IntersectionObserver((entries) => {
                entries.forEach((entry, index) => {
                    if (entry.isIntersecting) {
                        // Добавляем задержку для последовательной анимации
                        setTimeout(() => {
                            entry.target.classList.add('animated');
                        }, index * 150);
                        
                        statBoxObserver.unobserve(entry.target);
                    }
                });
            }, options);
            
            statBoxes.forEach(box => {
                statBoxObserver.observe(box);
            });
        }
        
        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    const counter = entry.target;
                    const target = parseInt(counter.getAttribute('data-target'));
                    let duration = 2000; // 2 секунды на анимацию
                    let startTime = null;
                    
                    function easeOutQuart(t) {
                        return 1 - Math.pow(1 - t, 4);
                    }
                    
                    function easeOutElastic(t) {
                        const c4 = (2 * Math.PI) / 3;
                        return t === 0 ? 0 : t === 1 ? 1 : Math.pow(2, -10 * t) * Math.sin((t * 10 - 0.75) * c4) + 1;
                    }
                    
                    function easeOutBounce(t) {
                        const n1 = 7.5625;
                        const d1 = 2.75;
                        
                        if (t < 1 / d1) {
                            return n1 * t * t;
                        } else if (t < 2 / d1) {
                            return n1 * (t -= 1.5 / d1) * t + 0.75;
                        } else if (t < 2.5 / d1) {
                            return n1 * (t -= 2.25 / d1) * t + 0.9375;
                        } else {
                            return n1 * (t -= 2.625 / d1) * t + 0.984375;
                        }
                    }
                    
                    function animate(timestamp) {
                        if (!startTime) startTime = timestamp;
                        const progress = Math.min((timestamp - startTime) / duration, 1);
                        
                        // Используем разные функции анимации для разных счетчиков
                        let easedProgress;
                        if (target === 89) {
                            // Специальная анимация для точности 89%
                            easedProgress = easeOutBounce(progress);
                            // Добавляем эффект "подпрыгивания" перед финальным значением
                            if (progress > 0.85 && progress < 0.95) {
                                easedProgress = Math.min(easedProgress * 1.05, 0.98);
                            }
                        } else if (target === 50) {
                            // Для источников данных используем эластичную анимацию
                            easedProgress = easeOutElastic(progress);
                        } else {
                            // Для остальных счетчиков используем плавную анимацию
                            easedProgress = easeOutQuart(progress);
                        }
                        
                        const currentValue = Math.floor(easedProgress * target);
                        counter.innerText = currentValue;
                        
                        if (progress < 1) {
                            requestAnimationFrame(animate);
                        } else {
                            counter.innerText = target;
                            
                            // Добавляем эффект подсветки после завершения счетчика
                            counter.parentElement.classList.add('counter-completed');
                            setTimeout(() => {
                                counter.parentElement.classList.remove('counter-completed');
                            }, 500);
                        }
                    }
                    
                    requestAnimationFrame(animate);
                    observer.unobserve(counter);
                }
            });
        }, options);
        
        counters.forEach(counter => {
            observer.observe(counter);
        });
    }
    
    // Анимация для шагов при прокрутке
    const stepBoxes = document.querySelectorAll('.step-box');
    if (stepBoxes.length > 0) {
        const stepOptions = {
            threshold: 0.2,
            rootMargin: '0px 0px -100px 0px'
        };
        
        const stepObserver = new IntersectionObserver((entries) => {
            entries.forEach((entry, index) => {
                if (entry.isIntersecting) {
                    // Добавляем задержку для последовательной анимации
                    setTimeout(() => {
                        entry.target.classList.add('step-box-animated');
                    }, index * 200);
                    
                    stepObserver.unobserve(entry.target);
                }
            });
        }, stepOptions);
        
        stepBoxes.forEach(box => {
            stepObserver.observe(box);
        });
    }
    
    // Анимация для блоков "Что вы получите в отчете"
    const featureBoxes = document.querySelectorAll('.feature-box');
    if (featureBoxes.length > 0) {
        // Добавляем класс для начального состояния (невидимые)
        featureBoxes.forEach(box => {
            box.style.opacity = '0';
            box.style.transform = 'translateY(30px)';
            box.style.transition = 'opacity 0.6s ease, transform 0.6s ease';
        });
        
        const featureOptions = {
            threshold: 0.15,
            rootMargin: '0px 0px -50px 0px'
        };
        
        const featureObserver = new IntersectionObserver((entries) => {
            entries.forEach((entry, index) => {
                if (entry.isIntersecting) {
                    // Добавляем задержку для последовательной анимации
                    setTimeout(() => {
                        entry.target.style.opacity = '1';
                        entry.target.style.transform = 'translateY(0)';
                    }, index * 100); // Меньшая задержка для более плавного эффекта
                    
                    featureObserver.unobserve(entry.target);
                }
            });
        }, featureOptions);
        
        featureBoxes.forEach(box => {
            featureObserver.observe(box);
        });
    }
});