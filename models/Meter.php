<?php
use MongoDB\BSON\UTCDateTime;
use MongoDB\BSON\ObjectId;

class Meter {
    private $collection;

    public function __construct($db) {
        $this->collection = $db->meters;
    }

    public function create($userId, $meterNumber, $type, $address = null, $phone = null) {
        $doc = [
            'user_id' => new ObjectId($userId),
            'meter_number' => $meterNumber,
            'type' => $type,
            'balance' => $type === 'postpaid' ? 5000 : 0, // default debt for postpaid
            'address' => $address,
            'phone' => $phone,
            'created_at' => new UTCDateTime()
        ];
        $result = $this->collection->insertOne($doc);
        return $result->getInsertedId();
    }

    public function findByUserId($userId) {
        return $this->collection->findOne(['user_id' => new ObjectId($userId)]);
    }

    public function updateBalance($meterId, $newBalance) {
        return $this->collection->updateOne(
            ['_id' => new ObjectId($meterId)],
            ['$set' => ['balance' => $newBalance]]
        );
    }
}
