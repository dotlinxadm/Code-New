<?php
include("import.php");
date_default_timezone_set("Asia/Dubai");

$output = [];

if (!empty($header['authorization'])) {
    $token = $header['authorization'];

    $responceData = checkAndGenerateToken($conn, $token);

    if ($responceData['status']) {
        $user_id = $responceData['user_id'];
        $responceToken = $responceData['token'];

        header('authorization: ' . $responceToken);

        if (!empty($data->order_string) && !empty($data->amount) && !empty($data->customer_name)) {
            $order_string = $data->order_string ?? '';
            $amount = $data->amount ?? 0;
            $customer_name = $data->customer_name ?? '';
            $from = $data->from ?? 0;
            $currency = "AED";

            // fetch Telr credentials
            $sql = "SELECT telr_auth_key, telr_store_id, telr_test_mode FROM app_control";
            $result = $conn->query($sql);
            $row = $result->fetch_assoc();

            $store_id = $row["telr_store_id"];
            $auth_key = $row["telr_auth_key"];
            $test_mode = $row["telr_test_mode"];
            $telr_url = 'https://secure.telr.com/gateway/order.json'; // test or live

            // build the JSON payload
            $payload = [
                "method" => "create",
                "store" => intval($store_id),
                "authkey" => $auth_key,
                "order" => [
                    "cartid" => $order_string,
                    "test" => (int)$test_mode, //0 - Live, 1 - Test
                    "amount" => number_format((float)$amount, 2, '.', ''),
                    "currency" => $currency,
                    "description" => "Order Payment for $order_string"
                ],
                "customer" => [
                    "name" => $customer_name
                ],
                "return" => [
                    // 'url' => 'https://admin-mb.ftslab.in/api/user/payment_return.php',
                    "authorised" => $from == 2 ? "$WEBSITE_BASE_URL/payment-redirect" : "$BASE_URL/api/user/payment_return.php",
                    "declined" => $from == 2 ? "$WEBSITE_BASE_URL/payment-redirect" : "$BASE_URL/api/user/payment_return.php",
                    "cancelled" => $from == 2 ? "$WEBSITE_BASE_URL/payment-redirect" : "$BASE_URL/api/user/payment_return.php"
                ]
            ];

            $payload_json = json_encode($payload);
            $ch = curl_init($telr_url);
            curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
            curl_setopt($ch, CURLOPT_POST, true);
            curl_setopt($ch, CURLOPT_POSTFIELDS, $payload_json);
            curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false); // Important for local testing
            curl_setopt($ch, CURLOPT_HTTPHEADER, [
                'Content-Type: application/json',
                'Accept: application/json'
            ]);
            $response = curl_exec($ch);
            $curl_error = curl_error($ch);
            curl_close($ch);


            $response_data = json_decode($response, true);

            if (isset($response_data['order']['url'])) {
                $telr_order_ref = $response_data['order']['ref'];

                $sql = "UPDATE orders SET telr_order_ref='$telr_order_ref' WHERE order_string='$order_string'";
                $conn->query($sql);

                http_response_code(200);
                $output['status'] = true;
                // $output['res'] = $response_data;
                $output['payment_ref'] = $response_data['order']['ref'];
                $output['payment_url'] = $response_data['order']['url'];
            } else {
                http_response_code(200); // Return 200 so frontend can handle status: false gracefully
                $output['status'] = false;
                $output['message'] = "Failed to create payment: " . ($response_data['error']['message'] ?? 'Unknown Error');
                $output['res'] = $response_data;
                $output['curl_error'] = $curl_error; // Uses the variable stored before curl_close
            }
        } else {
            http_response_code(400);
            $output['status'] = false;
            $output['message'] = "Missing required fields";
        }
    } else {
        http_response_code(401);
        $output['status'] = false;
        $output['message'] = "Invalid or expired token";
    }
} else {
    http_response_code(401);
    $output['status'] = false;
    $output['message'] = "Authorization header missing";
}

header("Content-Type: application/json");
echo json_encode($output);
?>
