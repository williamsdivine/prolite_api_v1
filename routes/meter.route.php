<?php
require_once __DIR__ . '/../controllers/MeterController.php';

$meterController = new MeterController($db);

// Example routes
if ($route === 'add-meter' && $method === 'POST') {
    $data = get_json_input();
    echo json_encode($meterController->addMeter($data['user_id'], $data['meter_number'], $data['type'], $data['address'] ?? null, $data['phone'] ?? null));
}

if ($route === 'get-balance' && $method === 'GET') {
    $userId = $_GET['user_id'];
    echo json_encode($meterController->getBalance($userId));
}

if ($route === 'pay-bill' && $method === 'POST') {
    $data = get_json_input();
    echo json_encode($meterController->payBill($data['user_id'], $data['amount']));
}

if ($route === 'buy-prepaid' && $method === 'POST') {
    $data = get_json_input();
    echo json_encode($meterController->buyPrepaid($data['user_id'], $data['amount']));
}
