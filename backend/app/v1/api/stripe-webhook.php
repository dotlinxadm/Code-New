<?php
// Stripe Webhook Handler
// Register this URL in your Stripe Dashboard → Developers → Webhooks
// Listen for: checkout.session.completed, payment_intent.payment_failed

include("../../../controlpanel/include/connection.php");
date_default_timezone_set("Asia/Dubai");

function logStripeWebhook(string $event, array $data): void
{
    $log_line = "[" . date('Y-m-d H:i:s') . "] Event: $event | " . json_encode($data) . "\n";
    file_put_contents(__DIR__ . '/stripe_webhook.log', $log_line, FILE_APPEND);
}

// Read raw POST body (must be done before any output)
$payload    = file_get_contents('php://input');
$sig_header = $_SERVER['HTTP_STRIPE_SIGNATURE'] ?? '';

// Fetch webhook secret from app_control
$sql    = "SELECT stripe_webhook_secret FROM app_control";
$result = $conn->query($sql);
$row    = $result->fetch_assoc();
$webhook_secret = $row['stripe_webhook_secret'] ?? '';

// Verify Stripe signature if webhook secret is configured
if (!empty($webhook_secret)) {
    $timestamp = null;
    $signatures = [];

    foreach (explode(',', $sig_header) as $part) {
        $part = trim($part);
        if (strpos($part, 't=') === 0) {
            $timestamp = substr($part, 2);
        } elseif (strpos($part, 'v1=') === 0) {
            $signatures[] = substr($part, 3);
        }
    }

    if ($timestamp === null || empty($signatures)) {
        http_response_code(400);
        logStripeWebhook('invalid_signature', ['reason' => 'Missing t= or v1= in Stripe-Signature header']);
        exit('Invalid signature header');
    }

    $signed_payload  = $timestamp . '.' . $payload;
    $expected_sig    = hash_hmac('sha256', $signed_payload, $webhook_secret);

    $valid = false;
    foreach ($signatures as $sig) {
        if (hash_equals($expected_sig, $sig)) {
            $valid = true;
            break;
        }
    }

    if (!$valid) {
        http_response_code(400);
        logStripeWebhook('invalid_signature', ['reason' => 'Signature mismatch']);
        exit('Signature mismatch');
    }

    // Reject events older than 5 minutes (replay attack protection)
    if (abs(time() - (int)$timestamp) > 300) {
        http_response_code(400);
        logStripeWebhook('expired_event', ['timestamp' => $timestamp]);
        exit('Timestamp too old');
    }
}

$event_data = json_decode($payload, true);
if (!$event_data) {
    http_response_code(400);
    logStripeWebhook('invalid_payload', ['raw' => substr($payload, 0, 500)]);
    exit('Invalid JSON payload');
}

$event_type = $event_data['type'] ?? '';
logStripeWebhook($event_type, $event_data['data']['object'] ?? []);

switch ($event_type) {

    case 'checkout.session.completed':
        $session        = $event_data['data']['object'];
        $session_id     = $conn->real_escape_string($session['id'] ?? '');
        $payment_status = $session['payment_status'] ?? '';

        if ($payment_status === 'paid' && $session_id) {
            // Look up the order
            $sql    = "SELECT order_id, user_id, order_string FROM orders WHERE stripe_session_id='$session_id' AND order_status=1";
            $result = $conn->query($sql);
            $row    = $result->fetch_assoc();

            if ($row) {
                $user_id      = $row['user_id'];
                $order_string = $row['order_string'];

                // Mark order as confirmed + paid
                $conn->query("UPDATE orders SET order_status=2, payment_status=2 WHERE stripe_session_id='$session_id'");

                // Clear cart
                $conn->query("DELETE FROM cart WHERE user_id='$user_id'");

                logStripeWebhook('order_marked_paid', ['order_string' => $order_string, 'session_id' => $session_id]);
            } else {
                logStripeWebhook('order_not_found_or_already_paid', ['session_id' => $session_id]);
            }
        }
        break;

    case 'payment_intent.payment_failed':
        $intent     = $event_data['data']['object'];
        $error_msg  = $intent['last_payment_error']['message'] ?? 'Unknown error';
        logStripeWebhook('payment_failed', ['intent_id' => $intent['id'] ?? '', 'error' => $error_msg]);
        break;

    default:
        logStripeWebhook('unhandled_event', ['type' => $event_type]);
        break;
}

http_response_code(200);
echo json_encode(['received' => true]);
?>
