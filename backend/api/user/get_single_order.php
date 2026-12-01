<?php
include("import.php");

if (!empty($header['authorization'])) {
    $token = $header['authorization'];

    $responceData = checkAndGenerateToken($conn, $token);

    if ($responceData['status']) {
        $user_id = $responceData['user_id'];
        $responceToken = $responceData['token'];

        header('authorization: ' . $responceToken);
    }
}

if (!empty($data->order_id)) {
    $order_id = $data->order_id;

    $sql = "SELECT * FROM user WHERE user_id='$user_id'";
    $result = $conn->query($sql);
    if ($result->num_rows) {
        $row = $result->fetch_assoc();

        $user_name = $row['user_name'];
        $user_phone_number = $row['user_phone_number'];

        $sql = "SELECT * FROM orders WHERE user_id='$user_id' AND order_id='$order_id'";
        $result = $conn->query($sql);
        if ($result->num_rows) {
            $row = $result->fetch_assoc();

            $payment_mode_id = $row['payment_method'];
            $delivery_partner_id = $row['delivery_partner_id'];
            $order_status = $row['order_status'];

            switch ($order_status) {
                case '0':
                    $order_status_type = "Cancelled";
                    break;
                case '1':
                    $order_status_type = "Pending";
                    break;
                case '2':
                    $order_status_type = "Placed";
                    break;
                case '3':
                    $order_status_type = "Delivery Partner Assigned";
                    break;
                case '4':
                    $order_status_type = "Shipped";
                    break;
                case '5':
                    $order_status_type = "Out For Delivery";
                    break;
                case '6':
                    $order_status_type = "Delivered";
                    break;
            }
            $output['responseData']['order_id'] = $order_id;
            $output['responseData']['order_string'] = $row['order_string'];
            $output['responseData']['order_date'] = date('d-m-Y', strtotime($row['order_date']));
            $output['responseData']['order_time'] = date('h:i A', strtotime($row['order_time']));
            // $output['responseData']['order_time_utc'] = strtotime($row['order_time'].' '.$row['order_date']);
            $cancellableStatuses = [1, 2, 3, 4];
            $output['responseData']['can_cancel'] = in_array((int)$order_status, $cancellableStatuses, true);
            $output['responseData']['order_status'] = $order_status_type;
            $output['responseData']['total_amount'] = $row['total_amount'];
            $output['responseData']['product_total'] = $row['product_total'];
            $output['responseData']['delivery_charge'] = $row['delivery_charge'];

            $output['responseData']['delivery_location']['id'] = $row['user_address_id'];
            $output['responseData']['delivery_location']['name'] = $row['user_name'];
            $output['responseData']['delivery_location']['address'] = $row['user_address_details'];
            $output['responseData']['delivery_location']['user_phone_number'] = $row['user_phone_number'];
            $output['responseData']['delivery_location']['user_alternate_number'] = $row['user_alternate_number'];
            // $output['responseData']['delivery_location']['latitude'] = $row['user_latitude'];
            // $output['responseData']['delivery_location']['longitude'] = $row['user_longitude'];

            $sql1 = "SELECT * FROM payment_mode WHERE payment_mode_id='$payment_mode_id'";
            $result1 = $conn->query($sql1);
            $row1 = $result1->fetch_assoc();

            $output['responseData']['payment_mode']['payment_mode_id'] = (int)$payment_mode_id;
            $output['responseData']['payment_mode']['payment_mode_name'] = $row1['payment_mode_name'];

            $sql1 = "SELECT * FROM order_detail WHERE order_id='$order_id' AND product_id!=0";
            $result1 = $conn->query($sql1);
            if ($result1->num_rows) {
                $i = 0;
                while ($row1 = $result1->fetch_assoc()) {
                    $addon = array();
                    $output['responseData']['product'][$i]['shop_id'] = (int)$row1['shop_id'];
                    $output['responseData']['product'][$i]['shop_name'] = $row1['shop_name'];
                    $output['responseData']['product'][$i]['city_id'] = (int)$row1['city_id'];
                    $output['responseData']['product'][$i]['city_name'] = $row1['city_name'];
                    $output['responseData']['product'][$i]['product_id'] = (int)$row1['product_id'];
                    $output['responseData']['product'][$i]['product_name'] = $row1['name'];
                    $output['responseData']['product'][$i]['product_image'] = $row1['image'];
                    $output['responseData']['product'][$i]['product_variation_name'] = $row1['product_variation_name'];
                    $output['responseData']['product'][$i]['product_price'] = $row1['product_price'];
                    $output['responseData']['product'][$i]['quantity'] = (int)$row1['quantity'];

                    $i++;
                }
            } else {
                $output['responseData']['product'] = [];
            }

            if ($delivery_partner_id) {
                $sql1 = "SELECT * FROM login WHERE login_id='$delivery_partner_id'";
                $result1 = $conn->query($sql1);
                $row1 = $result1->fetch_assoc();

                $delivery_partner_name = $row1['login_name'];
                $delivery_partner_phone_number = $row1['login_phone_number'];

                $output['responseData']['delivery_partner']['delivery_partner_id'] = (int)$delivery_partner_id;
                $output['responseData']['delivery_partner']['name'] = $delivery_partner_name;
                $output['responseData']['delivery_partner']['phone'] = $delivery_partner_phone_number;
            }

            $output['status'] = true;
        } else {
            http_response_code(404);
            $output['status'] = false;
        }
    } else {
        http_response_code(403);
        $output['status'] = false;
    }
} else {
    http_response_code(400);
    $output['status'] = false;
}

if (count($output)) {
    echo json_encode($output);
}
