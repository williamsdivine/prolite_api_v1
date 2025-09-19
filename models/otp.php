<?php
use MongoDB\BSON\ObjectId;

class Otp {
    private $collection;

    public function __construct($db) {
       $this->collection = $GLOBALS['db']->otps;   
 }

    public function create($userId, $code_hash, $purpose, $expires_at) {
        return $this->collection->insertOne([
            'user_id' => new ObjectId($userId),
            'code_hash' => $code_hash,
            'purpose' => $purpose,
            'expires_at' => $expires_at,
            'is_used' => false,
            'created_at' => new MongoDB\BSON\UTCDateTime()
        ]);
    }

    public function getActiveForUser($userId, $purpose) {
        $now = new MongoDB\BSON\UTCDateTime();
        return $this->collection->find([
            'user_id' => new ObjectId($userId),
            'purpose' => $purpose,
            'is_used' => false,
            'expires_at' => ['$gte' => $now]
        ]);
    }

    public function markUsed($otpId) {
        return $this->collection->updateOne(
            ['_id' => new ObjectId($otpId)],
            ['$set' => ['is_used' => true]]
        );
    }
}
