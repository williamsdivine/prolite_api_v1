<?php
use MongoDB\BSON\ObjectId;
use MongoDB\BSON\UTCDateTime;

class User {
    private $collection;

    public function __construct($db) {
       $this->collection = $GLOBALS['db']->users;   
 }

    public function findByEmail($email) {
        return $this->collection->findOne(['email' => $email]);
    }

    public function create($fullname, $email, $password_hash) {
        $result = $this->collection->insertOne([
            'fullname' => $fullname,
            'email' => $email,
            'password_hash' => $password_hash,
            'is_verified' => false,
            'created_at' => new UTCDateTime()
        ]);
        return (string)$result->getInsertedId();
    }

    public function setVerified($userId) {
        return $this->collection->updateOne(
            ['_id' => new ObjectId($userId)],
            ['$set' => ['is_verified' => true]]
        );
    }
}
