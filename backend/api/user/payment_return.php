<?php
include("import.php");
include_once __DIR__ . '/../order_notifications.php';

$orderRef = $_GET['OrderRef'] ?? $_GET['ref'] ?? $_GET['cartid'] ?? '';

// Log incoming return
$log_data = "[".date('Y-m-d H:i:s')."] GET: ".json_encode($_GET)." | OrderRef used: ".$orderRef."\n";
file_put_contents('/tmp/telr_return_log.txt', $log_data, FILE_APPEND);

if (!$orderRef) {
    http_response_code(400);
    echo json_encode([
        'status' => false,
        'message' => 'Missing OrderRef'
    ]);
    exit;
}

function verifyTelrOrder($orderRef, $conn)
{
    $sql = "SELECT telr_auth_key, telr_store_id, telr_test_mode FROM app_control";
    $result = $conn->query($sql);
    $row = $result->fetch_assoc();

    $store_id = $row["telr_store_id"];
    $auth_key = $row["telr_auth_key"];
    $test_mode = $row["telr_test_mode"];

    $payload = [
        "method" => "check",
        "store" => intval($store_id),
        "authkey" => $auth_key,
        "order" => [
            "ref" => $orderRef,
            "test" => (int)$test_mode
        ]
    ];

    $ch = curl_init("https://secure.telr.com/gateway/order.json");
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_POST, true);
    curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($payload));
    curl_setopt($ch, CURLOPT_HTTPHEADER, [
        'Content-Type: application/json',
        'Accept: application/json'
    ]);
    curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
    curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, 0);
    curl_setopt($ch, CURLOPT_TIMEOUT, 30);

    $response = curl_exec($ch);
    $curl_error = curl_error($ch);
    $http_code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);
    $response_data = json_decode($response, true);

    // Log verification
    $log_data = "[".date('Y-m-d H:i:s')."] Verify Response for $orderRef | HTTP: $http_code | Curl Error: ".$curl_error." | Payload: ".json_encode($payload)." | Response: ".$response."\n";
    file_put_contents('/tmp/telr_return_log.txt', $log_data, FILE_APPEND);

    return $response_data;
}

$response_data = verifyTelrOrder($orderRef, $conn);

if (isset($response_data['order']['status']['code'])) {
    $statusCode = (int)$response_data['order']['status']['code'];
    $statusText = $response_data['order']['status']['text'] ?? '';

    // Telr status codes: 2 = Authorised, 3 = Paid
    $responseStatus = false;
    if ($statusCode === 2 || $statusCode === 3) {
        $sql = "SELECT user_id, order_string, user_phone_number, total_amount FROM orders WHERE telr_order_ref='$orderRef'";
        $result = $conn->query($sql);
        $row = $result->fetch_assoc();

        $user_id = $row['user_id'];
        $order_string = $row['order_string'];
        $user_phone_number = $row['user_phone_number'] ?? '';
        $total_amount = $row['total_amount'] ?? null;

        $sql = "UPDATE orders SET order_status = 2 WHERE telr_order_ref='$orderRef'";
        $conn->query($sql);
        $responseStatus = true;

        $sql = "SELECT low_stock_alert_mail, low_stock_alert_mail_password, low_stock_alert_qty FROM app_control";
        $result = $conn->query($sql);
        $row = $result->fetch_assoc();

        $fromMail = $row["low_stock_alert_mail"];
        $fromMailPassword = $row["low_stock_alert_mail_password"];

        $shops = [];
        $sql5 = "SELECT * FROM cart WHERE user_id='$user_id'";
        $result5 = $conn->query($sql5);
        while ($row5 = $result5->fetch_assoc()) {
            $product_id = $row5['product_id'];
            $variation_id = $row5['variation_id'];
            $quantity = $row5['qty'];
            $shop_id = $row5['shop_id'];

            $sql = "SELECT product_name FROM product WHERE product_id='$product_id'";
            $result = $conn->query($sql);
            $row = $result->fetch_assoc();

            $product_name = $row['product_name'];

            $sql = "SELECT product_variation_unit_id, product_variation_name FROM product_variation WHERE product_variation_id='$variation_id'";
            $result = $conn->query($sql);
            $row = $result->fetch_assoc();

            $product_variation_unit_id = $row['product_variation_unit_id'];

            $sql1 = "SELECT unit_name FROM unit WHERE unit_id='$product_variation_unit_id'";
            $result1 = $conn->query($sql1);
            $row1 = $result1->fetch_assoc();

            $product_variation_name = $row['product_variation_name'] . ' ' . $row1['unit_name'];

            $shops[$shop_id][] = [
                'product_name' => $product_name." - ".$product_variation_name,
                'quantity' => $quantity
            ];
        }

        $output["order_notification_logs"] = logOrderPlacedNotifications(
            $conn,
            $order_string,
            $shops,
            $user_phone_number,
            $total_amount,
            'Telr payment'
        );

        $sql = "DELETE FROM cart WHERE user_id='$user_id'";
        $conn->query($sql);
    }
    $telr_status = $statusCode . ' - ' . $statusText;
    $sql = "UPDATE orders SET telr_status = '$telr_status' WHERE telr_order_ref='$orderRef'";
    $conn->query($sql);

    $output['status'] = $responseStatus;
    $output['message'] = $statusText;
    // $output['shops'] = $shops;
    // $output['res'] = $response_data;
} else {
    http_response_code(500);
    $output['status'] = false;
    $output['message'] = "Telr Error";
    $output['res'] = $response_data;
}
echo json_encode($output);
