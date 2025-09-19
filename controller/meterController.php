<?php
require_once __DIR__ . '/../models/Meter.php';
require_once __DIR__ . '/../models/Transaction.php';
require_once __DIR__ . '/../helpers/TokenGenerator.php';

class MeterController {
    private $meterModel;
    private $transactionModel;

    public function __construct($db) {
        $this->meterModel = new Meter($db);
        $this->transactionModel = new Transaction($db);
    }

    // Add meter (prepaid or postpaid) 
    public function addMeter($userId, $meterNumber, $type, $address = null, $phone = null) {
        if ($type === 'postpaid' && (!$address || !$phone)) {
            return ['success' => false, 'message' => 'Address and phone are required for postpaid meters'];
        }

        $result = $this->meterModel->create($userId, $meterNumber, $type, $address, $phone);

        if ($result) {
            return ['success' => true, 'message' => 'Meter added successfully'];
        }
        return ['success' => false, 'message' => 'Failed to add meter'];
    }

    // Get meter info 
    public function getMeter($userId) {
        $meter = $this->meterModel->findByUserId($userId);
        if (!$meter) {
            return ['success' => false, 'message' => 'No meter found'];
        }
        return ['success' => true, 'meter' => $meter];
    }

    // Check postpaid balance 
    public function getBalance($userId) {
        $meter = $this->meterModel->findByUserId($userId);
        if (!$meter || $meter->type !== 'postpaid') {
            return ['success' => false, 'message' => 'No postpaid meter found'];
        }
        return ['success' => true, 'balance' => $meter->balance];
    }

    //Pay postpaid bill 
    public function payBill($userId, $amount) {
        $meter = $this->meterModel->findByUserId($userId);
        if (!$meter || $meter->type !== 'postpaid') {
            return ['success' => false, 'message' => 'No postpaid meter found'];
        }

        if ($amount <= 0) {
            return ['success' => false, 'message' => 'Invalid amount'];
        }

        // Reduce balance
        $newBalance = max(0, $meter->balance - $amount);
        $this->meterModel->updateBalance((string)$meter->_id, $newBalance);

        // Record transaction
        $this->transactionModel->create($userId, $meter->meter_number, 'postpaid', $amount, null);

        return ['success' => true, 'message' => 'Payment successful', 'new_balance' => $newBalance];
    }

    // Buy prepaid token
    public function buyPrepaid($userId, $amount) {
        $meter = $this->meterModel->findByUserId($userId);
        if (!$meter || $meter->type !== 'prepaid') {
            return ['success' => false, 'message' => 'No prepaid meter found'];
        }

        if ($amount <= 0) {
            return ['success' => false, 'message' => 'Invalid amount'];
        }

        // Generate token
        $token = TokenGenerator::generate();

        // Record transaction
        $this->transactionModel->create($userId, $meter->meter_number, 'prepaid', $amount, $token);

        return [
            'success' => true,
            'message' => 'Prepaid purchase successful',
            'token' => $token
        ];
    }
}
