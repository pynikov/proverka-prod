<?php
require_once __DIR__.'/../includes/config.php';
require_once __DIR__.'/../includes/config.php';

header('Content-Type: application/json');

$report_id = $_GET['id'] ?? '';

if (empty($report_id)) {
    echo json_encode(['error' => 'Report ID not provided']);
    exit();
}

$conn = connectDB();

$stmt = $conn->prepare("SELECT status, error_message, result_1, result_2, result_3, result_4, result_5 FROM reports WHERE report_id = ?");
$stmt->bind_param("s", $report_id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    $stmt->close();
    $conn->close();
    echo json_encode(['error' => 'Report not found']);
    exit();
}

$report = $result->fetch_assoc();
$stmt->close();
$conn->close();

// Считаем количество выполненных промтов
$current_step = 0;
for ($i = 1; $i <= 5; $i++) {
    if (!empty($report["result_$i"])) {
        $current_step = $i;
    }
}

echo json_encode([
    'status' => $report['status'],
    'current_step' => $current_step,
    'error' => $report['error_message']
]);
