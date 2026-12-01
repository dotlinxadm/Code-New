<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);
include("import.php");
include_once __DIR__ . '/../order_notifications.php';

$session_id    = $_GET['stripe_session_id'] ?? '';
$stripe_status = $_GET['stripe_status'] ?? ''; // 'cancelled' when user cancels

$log_data = "[" . date('Y-m-d H:i:s') . "] GET: " . json_encode($_GET) . " | SessionId: " . $session_id . "\n";
file_put_contents('/tmp/stripe_return_log.txt', $log_data, FILE_APPEND);

if (!$session_id) {
    http_response_code(400);
    echo json_encode(['status' => false, 'message' => 'Missing stripe_session_id']);
    exit;
}

// If user explicitly cancelled, mark without hitting Stripe API
if ($stripe_status === 'cancelled') {
    echo json_encode(['status' => false, 'message' => 'Payment was cancelled']);
    exit;
}

// Fetch Stripe secret key
$sql    = "SELECT stripe_secret_key FROM app_control";
$result = $conn->query($sql);
$row    = $result->fetch_assoc();
$secret_key = $row['stripe_secret_key'] ?? '';

if (empty($secret_key)) {
    http_response_code(500);
    echo json_encode(['status' => false, 'message' => 'Stripe not configured']);
    exit;
}

// Retrieve session from Stripe API
$escaped_session_id = $conn->real_escape_string($session_id);

$ch = curl_init("https://api.stripe.com/v1/checkout/sessions/" . urlencode($session_id));
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_HTTPHEADER, [
    'Authorization: Bearer ' . $secret_key,
]);
curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
curl_setopt($ch, CURLOPT_TIMEOUT, 30);
$response   = curl_exec($ch);
$curl_error = curl_error($ch);
$http_code  = curl_getinfo($ch, CURLINFO_HTTP_CODE);
curl_close($ch);

$log_data = "[" . date('Y-m-d H:i:s') . "] Stripe Verify | SessionId: $session_id | HTTP: $http_code | CurlErr: $curl_error | Response: $response\n";
file_put_contents('/tmp/stripe_return_log.txt', $log_data, FILE_APPEND);

$response_data = json_decode($response, true);

if (isset($response_data['payment_status']) && $response_data['payment_status'] === 'paid') {

    // Look up the order
    $sql    = "SELECT user_id, order_string, user_phone_number, total_amount FROM orders WHERE stripe_session_id='$escaped_session_id'";
    $result = $conn->query($sql);
    $row    = $result->fetch_assoc();

    if (!$row) {
        echo json_encode(['status' => false, 'message' => 'Order not found for this session']);
        exit;
    }

    $user_id      = $row['user_id'];
    $order_string = $row['order_string'];
    $user_phone_number = $row['user_phone_number'] ?? '';
    $total_amount = $row['total_amount'] ?? null;

    // Mark order as confirmed + paid
    $conn->query("UPDATE orders SET order_status=2, payment_status=2 WHERE stripe_session_id='$escaped_session_id'");

    // Fetch mail credentials
    $sql    = "SELECT low_stock_alert_mail, low_stock_alert_mail_password FROM app_control";
    $result = $conn->query($sql);
    $row    = $result->fetch_assoc();

    $fromMail         = $row["low_stock_alert_mail"];
    $fromMailPassword = $row["low_stock_alert_mail_password"];

    // Build per-shop item list from cart
    $shops = [];
    $sql5  = "SELECT * FROM cart WHERE user_id='$user_id'";
    $result5 = $conn->query($sql5);
    while ($row5 = $result5->fetch_assoc()) {
        $product_id  = $row5['product_id'];
        $variation_id = $row5['variation_id'];
        $quantity    = $row5['qty'];
        $shop_id     = $row5['shop_id'];

        $res = $conn->query("SELECT product_name FROM product WHERE product_id='$product_id'");
        $p   = $res->fetch_assoc();
        $product_name = $p['product_name'] ?? '';

        $res2 = $conn->query("SELECT product_variation_name, product_variation_unit_id FROM product_variation WHERE product_variation_id='$variation_id'");
        $v    = $res2->fetch_assoc();

        $res3 = $conn->query("SELECT unit_name FROM unit WHERE unit_id='" . ($v['product_variation_unit_id'] ?? 0) . "'");
        $u    = $res3->fetch_assoc();

        $variation_label = ($v['product_variation_name'] ?? '') . ' ' . ($u['unit_name'] ?? '');

        $shops[$shop_id][] = [
            'product_name' => $product_name . " - " . $variation_label,
            'quantity'     => $quantity,
        ];
    }

    $orderNotificationLogs = logOrderPlacedNotifications(
        $conn,
        $order_string,
        $shops,
        $user_phone_number,
        $total_amount,
        'Stripe payment'
    );

    // Clear cart (after building the shop item list above)
    $conn->query("DELETE FROM cart WHERE user_id='$user_id'");

    echo json_encode([
        'status' => true,
        'message' => 'Payment successful',
        'order_notification_logs' => $orderNotificationLogs,
    ]);

} else {
    $payment_status = $response_data['payment_status'] ?? 'unknown';
    echo json_encode([
        'status'  => false,
        'message' => 'Payment not completed: ' . $payment_status,
    ]);
}
?>
