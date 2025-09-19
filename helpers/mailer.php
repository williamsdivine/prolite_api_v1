<?php
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require_once __DIR__ . '/../vendor/autoload.php';

class Mailer {
    private $smtp;

    public function __construct($smtpConfig) {
        $this->smtp = $smtpConfig;
    }

    /**
     * Send an email
     * @param string $to_email Recipient email
     * @param string $subject Email subject
     * @param string $body HTML body content
     * @param string|null $to_name Recipient name
     * @return bool|string True on success, or error message
     */
    public function send($to_email, $subject, $body, $to_name = null) {
        $mail = new PHPMailer(true);

        try {
            // SMTP settings
            $mail->isSMTP();
            $mail->Host       = $this->smtp['host'];
            $mail->SMTPAuth   = true;
            $mail->Username   = $this->smtp['username'];
            $mail->Password   = $this->smtp['password'];
            $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
            $mail->Port       = $this->smtp['port'];

            // Sender & recipient
            $mail->setFrom($this->smtp['from_email'], $this->smtp['from_name']);
            $mail->addAddress($to_email, $to_name ?? '');

            // Email content
            $mail->isHTML(true);
            $mail->Subject = $subject;
            $mail->Body    = $body;

            $mail->send();
            return true;
        } catch (Exception $e) {
            return "Mailer Error: " . $mail->ErrorInfo;
        }
    }

    /**
     * Shortcut for sending OTP emails
     */
    public function sendOtp($to_email, $to_name, $otp_code, $ttl_seconds) {
        $subject = "Your OTP Code";
        $body = "<p>Hello {$to_name},</p>
                 <p>Your OTP code is: <strong>{$otp_code}</strong></p>
                 <p>This code will expire in " . ($ttl_seconds / 60) . " minutes.</p>";

        return $this->send($to_email, $subject, $body, $to_name);
    }
}
