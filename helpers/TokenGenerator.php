<?php
class TokenGenerator {
    public static function generate() {
        return strtoupper(substr(md5(uniqid(rand(), true)), 0, 12));
    }
}
