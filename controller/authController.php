<?php
require_once __DIR__ . '/../models/User.php';
require_once __DIR__ . '/../models/Otp.php';
require_once __DIR__ . '/../helpers/Mailer.php';

use MongoDB\BSON\UTCDateTime;

class authController {
    private $db;
    private $cfg;
    private $userModel;
    private $otpModel;

    public function __construct($db) {
        $this->db = $db;
        $this->cfg = require __DIR__ . '/../config/config.php';

          $this->userModel = new User($this->db);
          $this->otpModel = new Otp($this->db);
}

     //Register User 
    public function register($fullname, $email, $password) {
        $existing = $this->userModel->findByEmail($email);
        if ($existing) {
            return ['success' => false, 'message' => 'Email already exists'];
        }

        $password_hash = password_hash($password, PASSWORD_BCRYPT);
        $userId = $this->userModel->create($fullname, $email, $password_hash);

        // Generate OTP
        $otp_code = rand(100000, 999999);
        $code_hash = password_hash($otp_code, PASSWORD_BCRYPT);
        $expires_at = new UTCDateTime((time() + $this->cfg['otp_ttl_seconds']) * 1000);

        $this->otpModel->create($userId, $code_hash, 'email_verification', $expires_at);

        // Send OTP via Mailer
        $mailer = new Mailer($this->cfg['smtp']);
        $mailer->send($email, "Verify Your Account", "Your OTP is: $otp_code");

        return ['success' => true, 'message' => 'User registered. OTP sent to email.'];
    }

    //Verify OTP
    public function verifyOtp($email, $otp_code) {
        $user = $this->userModel->findByEmail($email);
        if (!$user) {
            return ['success' => false, 'message' => 'User not found'];
        }

        $otps = $this->otpModel->getActiveForUser((string)$user->_id, 'email_verification');

        foreach ($otps as $otp) {
            if (password_verify($otp_code, $otp->code_hash)) {
                $this->otpModel->markUsed($otp->_id);
                $this->userModel->setVerified((string)$user->_id);
                return ['success' => true, 'message' => 'OTP verified. Account activated.'];
            }
        }

        return ['success' => false, 'message' => 'Invalid or expired OTP'];
    }

    // Login
    public function login($email, $password) {
        $user = $this->userModel->findByEmail($email);
        if (!$user) {
            return ['success' => false, 'message' => 'User not found'];
        }

        if (!$user->is_verified) {
            return ['success' => false, 'message' => 'Please verify your email before logging in'];
        }

        if (!password_verify($password, $user->password_hash)) {
            return ['success' => false, 'message' => 'Invalid password'];
        }

        return ['success' => true, 'message' => 'Login successful'];
    }

    // Logout 
    public function logout() {
        return ['success' => true, 'message' => 'Logout successful (client clears session)'];
    }
}
