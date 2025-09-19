<?php
use MongoDB\BSON\UTCDateTime;
use MongoDB\BSON\ObjectId;

class Transaction {
    private $collection;

    public function __construct($db) {
        $this->collection = $db->transactions;
    }

    public function create($userId, $meterNumber, $type, $amount, $token = null) {
        $doc = [
            'user_id' => new ObjectId($userId),
            'meter_number' => $meterNumber,
            'type' => $type,
            'amount' => $amount,
            'token' => $token,
            'created_at' => new UTCDateTime()
        ];
        $this->collection->insertOne($doc);
    }

    public function findByUserId($userId) {
        return $this->collection->find(['user_id' => new ObjectId($userId)]);
    }
}
