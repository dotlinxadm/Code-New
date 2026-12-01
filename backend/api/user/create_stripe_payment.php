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
            $amount       = $data->amount ?? 0;
            $customer_name = $data->customer_name ?? '';
            $from         = $data->from ?? 0;
            $currency     = "aed"; // Stripe uses lowercase ISO currency codes

            // Fetch Stripe secret key from app_control
            $sql    = "SELECT stripe_secret_key FROM app_control";
            $result = $conn->query($sql);
            $row    = $result->fetch_assoc();
            $secret_key = $row['stripe_secret_key'] ?? '';

            if (empty($secret_key)) {
                http_response_code(500);
                $output['status']  = false;
                $output['message'] = "Stripe is not configured. Please add stripe_secret_key in app_control.";
                header("Content-Type: application/json");
                echo json_encode($output);
                exit;
            }

            // Stripe amounts are in smallest currency unit (fils for AED = 100 fils per AED)
            $amount_in_fils = (int) round((float)$amount * 100);

            // Return URLs — {CHECKOUT_SESSION_ID} is replaced by Stripe automatically
            if ($from == 2) {
                $success_url = "$WEBSITE_BASE_URL/payment-redirect?stripe_session_id={CHECKOUT_SESSION_ID}";
                $cancel_url  = "$WEBSITE_BASE_URL/payment-redirect?stripe_session_id={CHECKOUT_SESSION_ID}&stripe_status=cancelled";
            } else {
                $success_url = "$BASE_URL/api/user/stripe_payment_return.php?stripe_session_id={CHECKOUT_SESSION_ID}";
                $cancel_url  = "$BASE_URL/api/user/stripe_payment_return.php?stripe_session_id={CHECKOUT_SESSION_ID}&stripe_status=cancelled";
            }

            $params = http_build_query([
                'payment_method_types[0]'                             => 'card',
                'line_items[0][price_data][currency]'                 => $currency,
                'line_items[0][price_data][unit_amount]'              => $amount_in_fils,
                'line_items[0][price_data][product_data][name]'       => "Order " . $order_string,
                'line_items[0][price_data][product_data][description]' => "MovingBazaar order payment",
                'line_items[0][quantity]'                             => 1,
                'mode'                                                => 'payment',
                'client_reference_id'                                 => $order_string,
                'success_url'                                         => $success_url,
                'cancel_url'                                          => $cancel_url,
            ]);

            $ch = curl_init('https://api.stripe.com/v1/checkout/sessions');
            curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
            curl_setopt($ch, CURLOPT_POST, true);
            curl_setopt($ch, CURLOPT_POSTFIELDS, $params);
            curl_setopt($ch, CURLOPT_HTTPHEADER, [
                'Authorization: Bearer ' . $secret_key,
                'Content-Type: application/x-www-form-urlencoded',
            ]);
            curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
            curl_setopt($ch, CURLOPT_TIMEOUT, 30);
            $response   = curl_exec($ch);
            $curl_error = curl_error($ch);
            curl_close($ch);

            $response_data = json_decode($response, true);

            if (isset($response_data['url']) && isset($response_data['id'])) {
                $session_id_escaped    = $conn->real_escape_string($response_data['id']);
                $order_string_escaped  = $conn->real_escape_string($order_string);

                $conn->query("UPDATE orders SET stripe_session_id='$session_id_escaped' WHERE order_string='$order_string_escaped'");

                http_response_code(200);
                $output['status']      = true;
                $output['payment_url'] = $response_data['url'];
                $output['session_id']  = $response_data['id'];
            } else {
                http_response_code(200);
                $output['status']     = false;
                $output['message']    = $response_data['error']['message'] ?? 'Failed to create Stripe session';
                $output['curl_error'] = $curl_error;
            }
        } else {
            http_response_code(400);
            $output['status']  = false;
            $output['message'] = "Missing required fields";
        }
    } else {
        http_response_code(401);
        $output['status']  = false;
        $output['message'] = "Invalid or expired token";
    }
} else {
    http_response_code(401);
    $output['status']  = false;
    $output['message'] = "Authorization header missing";
}

header("Content-Type: application/json");
echo json_encode($output);
?>
