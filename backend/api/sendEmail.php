<?php
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require_once __DIR__ . '/message_logger.php';
require_once __DIR__ . '/order_notification_config.php';

if (file_exists(__DIR__ . '/phpMailer/vendor/autoload.php')) {
    require_once __DIR__ . '/phpMailer/vendor/autoload.php';
}

function sendEmail($fromMail, $fromMailPassword, $email, $subject, $body) {
    global $conn;

    $mail = new PHPMailer(true);
    try {
        $config = getOrderNotificationConfig();
        $smtp = $config['smtp'] ?? [];
        $smtpUser = $smtp['username'] ?? $fromMail;
        $smtpPass = $smtp['password'] ?? $fromMailPassword;
        $fromEmail = $smtp['from_email'] ?? $smtpUser;
        $provider = $smtp['provider'] ?? 'smtp';

        // Enable debugging (logs will go to PHP error_log)
        $mail->SMTPDebug = !empty($smtp['debug']) ? 2 : 0;
        $mail->Debugoutput = 'error_log';

        // Server settings
        $mail->isSMTP();
        $mail->Host = $smtp['host'] ?? 'smtp.zoho.com';
        $mail->SMTPAuth = $smtp['auth'] ?? true;
        $mail->Username = $smtpUser;
        $mail->Password = $smtpPass;
        $mail->SMTPSecure = $smtp['secure'] ?? 'ssl';
        $mail->Port = $smtp['port'] ?? 465;

        // Recipients
        $mail->setFrom($fromEmail, $smtp['from_name'] ?? 'Moving Bazaar');
        $mail->addAddress($email);

        // Content
        $mail->isHTML(true);
        $mail->Subject = $subject;
        $mail->Body = $body;

        $mail->send();
        logOutboundMessage($conn ?? null, [
            'channel' => 'email',
            'message_type' => 'email',
            'recipient_type' => 'email',
            'recipient' => $email,
            'subject' => $subject,
            'message_body' => $body,
            'status' => 'sent',
            'provider' => $provider,
            'source' => $_SERVER['SCRIPT_NAME'] ?? null,
        ]);
        logEmailSendToFile($email, $subject, 'sent', null, $provider);
        return true;
    } catch (Exception $e) {
        error_log("Email failed: {$mail->ErrorInfo}");
        logOutboundMessage($conn ?? null, [
            'channel' => 'email',
            'message_type' => 'email',
            'recipient_type' => 'email',
            'recipient' => $email,
            'subject' => $subject,
            'message_body' => $body,
            'status' => 'failed',
            'provider' => $provider,
            'provider_response' => $mail->ErrorInfo,
            'source' => $_SERVER['SCRIPT_NAME'] ?? null,
        ]);
        logEmailSendToFile($email, $subject, 'failed', $mail->ErrorInfo, $provider);
        return false;
    }
}

if (!function_exists('logEmailSendToFile')) {
    function logEmailSendToFile($email, $subject, $status, $error = null, $provider = null) {
        $logLine = json_encode([
            'timestamp' => date('c'),
            'recipient' => $email,
            'subject' => $subject,
            'status' => $status,
            'provider' => $provider,
            'error' => $error,
            'source' => $_SERVER['SCRIPT_NAME'] ?? null,
        ], JSON_UNESCAPED_SLASHES) . PHP_EOL;

        file_put_contents(__DIR__ . '/email_send.log', $logLine, FILE_APPEND);
    }
}
?>
