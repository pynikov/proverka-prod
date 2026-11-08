<?php
/**
 * Вспомогательный класс для работы с Robokassa
 */

class RobokassaHelper {
    private $merchant_login;
    private $password1;
    private $password2;
    private $test_mode;
    private $conn;
    
    public function __construct($conn) {
        $this->conn = $conn;
        $this->loadSettings();
    }
    
    /**
     * Загрузка настроек из базы данных
     */
    private function loadSettings() {
        $result = $this->conn->query("SELECT * FROM payment_settings WHERE id = 1");
        $settings = $result->fetch_assoc();
        
        if ($settings) {
            $this->merchant_login = $settings['merchant_login'];
            $this->password1 = $settings['password1'];
            $this->password2 = $settings['password2'];
            $this->test_mode = (bool)$settings['test_mode'];
        }
    }
    
    /**
     * Проверка, активна ли оплата
     */
    public function isActive() {
        $result = $this->conn->query("SELECT is_active FROM payment_settings WHERE id = 1");
        $settings = $result->fetch_assoc();
        return $settings ? (bool)$settings['is_active'] : false;
    }
    
    /**
     * Создание новой транзакции
     */
    public function createTransaction($amount, $description, $user_id = null, $email = null) {
        $invoice_id = $this->generateInvoiceId();
        
        $stmt = $this->conn->prepare("INSERT INTO payment_transactions (invoice_id, amount, user_id, email, description, status) VALUES (?, ?, ?, ?, ?, 'pending')");
        $stmt->bind_param("sdiss", $invoice_id, $amount, $user_id, $email, $description);
        
        if ($stmt->execute()) {
            return $invoice_id;
        }
        
        return false;
    }
    
    /**
     * Генерация уникального ID заказа
     */
    private function generateInvoiceId() {
        return 'INV' . date('YmdHis') . rand(1000, 9999);
    }
    
    /**
     * Генерация подписи для оплаты
     */
    private function generateSignature($amount, $invoice_id, $additional_params = []) {
        $signature_string = $this->merchant_login . ':' . $amount . ':' . $invoice_id . ':' . $this->password1;
        
        // Добавляем дополнительные параметры в алфавитном порядке
        if (!empty($additional_params)) {
            ksort($additional_params);
            foreach ($additional_params as $key => $value) {
                $signature_string .= ':' . $value;
            }
        }
        
        return md5($signature_string);
    }
    
    /**
     * Генерация URL для оплаты
     */
    public function getPaymentUrl($invoice_id, $amount, $description, $email = null, $additional_params = []) {
        $params = [
            'MerchantLogin' => $this->merchant_login,
            'OutSum' => number_format($amount, 2, '.', ''),
            'InvoiceID' => $invoice_id,
            'Description' => $description,
            'IsTest' => $this->test_mode ? 1 : 0,
        ];
        
        if ($email) {
            $params['Email'] = $email;
        }
        
        // Добавляем дополнительные параметры с префиксом Shp_
        $shp_params = [];
        foreach ($additional_params as $key => $value) {
            $shp_key = 'Shp_' . $key;
            $params[$shp_key] = $value;
            $shp_params[$shp_key] = $value;
        }
        
        // Генерируем подпись
        $signature_params = [];
        foreach ($shp_params as $key => $value) {
            $signature_params[$key] = $value;
        }
        
        $params['SignatureValue'] = $this->generateSignature($params['OutSum'], $invoice_id, $signature_params);
        
        // Формируем URL
        $base_url = $this->test_mode 
            ? 'https://auth.robokassa.ru/Merchant/Index.aspx'
            : 'https://auth.robokassa.ru/Merchant/Index.aspx';
        
        return $base_url . '?' . http_build_query($params);
    }
    
    /**
     * Проверка подписи при получении результата
     */
    public function verifyResultSignature($out_sum, $inv_id, $signature, $additional_params = []) {
        $signature_string = strtoupper($out_sum . ':' . $inv_id . ':' . $this->password2);
        
        // Добавляем дополнительные параметры в алфавитном порядке
        if (!empty($additional_params)) {
            ksort($additional_params);
            foreach ($additional_params as $key => $value) {
                $signature_string .= ':' . $value;
            }
        }
        
        $calculated_signature = strtoupper(md5($signature_string));
        
        return strtoupper($signature) === $calculated_signature;
    }
    
    /**
     * Получение транзакции по invoice_id
     */
    public function getTransaction($invoice_id) {
        $stmt = $this->conn->prepare("SELECT * FROM payment_transactions WHERE invoice_id = ?");
        $stmt->bind_param("s", $invoice_id);
        $stmt->execute();
        $result = $stmt->get_result();
        return $result->fetch_assoc();
    }
    
    /**
     * Обновление статуса транзакции
     */
    public function updateTransactionStatus($invoice_id, $status, $robokassa_invoice_id = null) {
        if ($robokassa_invoice_id) {
            $stmt = $this->conn->prepare("UPDATE payment_transactions SET status = ?, robokassa_invoice_id = ?, paid_at = NOW() WHERE invoice_id = ?");
            $stmt->bind_param("sss", $status, $robokassa_invoice_id, $invoice_id);
        } else {
            $stmt = $this->conn->prepare("UPDATE payment_transactions SET status = ? WHERE invoice_id = ?");
            $stmt->bind_param("ss", $status, $invoice_id);
        }
        
        return $stmt->execute();
    }
    
    /**
     * Получение настроек
     */
    public function getSettings() {
        $result = $this->conn->query("SELECT * FROM payment_settings WHERE id = 1");
        return $result->fetch_assoc();
    }
    
    /**
     * Проверка, настроена ли оплата
     */
    public function isConfigured() {
        return !empty($this->merchant_login) && !empty($this->password1) && !empty($this->password2);
    }
}
