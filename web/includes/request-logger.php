<?php
/**
 * Функция для логирования запросов пользователей
 */

function logRequest($conn,$request_type,$requested_inn=null,$additional_data=[]){return;}

/**
 * Получение читаемого имени типа запроса
 */
function getRequestTypeName($type) {
    $types = [
        'search' => 'Поиск контрагента',
        'report_create' => 'Создание отчета',
        'report_view' => 'Просмотр отчета',
        'payment_init' => 'Инициация оплаты',
        'payment_success' => 'Успешная оплата',
        'payment_fail' => 'Неуспешная оплата',
        'login' => 'Авторизация',
        'register' => 'Регистрация',
        'ticket_create' => 'Создание тикета',
        'api_request' => 'API запрос'
    ];
    
    return $types[$type] ?? $type;
}
?>
