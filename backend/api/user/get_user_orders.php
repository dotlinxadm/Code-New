<?php
include("import.php");
ini_set('display_errors', 'on');

if (!empty($header['authorization'])) {
    $token = $header['authorization'];

    $responceData = checkAndGenerateToken($conn, $token);

    if ($responceData['status']) {
        $user_id = $responceData['user_id'];
        $responceToken = $responceData['token'];

        header('authorization: ' . $responceToken);

        $sql = "SELECT * FROM user WHERE user_id='$user_id'";
        $result = $conn->query($sql);
        if ($result->num_rows) {
            $sql = "SELECT order_id,order_string,order_date,order_time,order_status,total_amount,payment_method FROM orders WHERE order_status != 1 AND user_id='$user_id' ORDER BY order_id DESC";
            $result = $conn->query($sql);
            if ($result->num_rows) {
                $i = $j = 0;
                while ($row = $result->fetch_assoc()) {
                    $payment_mode_id = $row['payment_method'];
                    $order_status = $row['order_status'];

                    $sql1 = "SELECT * FROM payment_mode WHERE payment_mode_id='$payment_mode_id'";
                    $result1 = $conn->query($sql1);
                    $row1 = $result1->fetch_assoc();

                    $payment_mode_name = $row1['payment_mode_name'];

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
                    $output['responseData'][$i]['order_id'] = (int)$row['order_id'];
                    $output['responseData'][$i]['order_string'] = $row['order_string'];
                    $output['responseData'][$i]['order_date'] = date('d-m-Y', strtotime($row['order_date']));
                    $output['responseData'][$i]['order_time'] = date('h:i A', strtotime($row['order_time']));
                    $output['responseData'][$i]['order_status'] = $order_status_type;
                    $output['responseData'][$i]['total_amount'] = $row['total_amount'];
                    $output['responseData'][$i]['payment_mode'] = $payment_mode_name;

                    $i++;
                }
                if (!count($output)) {
                    http_response_code(404);
                    $output['status'] = false;
                } else {
                    $output['status'] = true;
                }
            } else {
                http_response_code(404);
                $output['status'] = false;
            }
        } else {
            http_response_code(403);
            $output['status'] = false;
        }
    } else {
        http_response_code(401);
        $output['status'] = false;
    }
} else {
    http_response_code(401);
    $output['status'] = false;
}

// var_dump($output);
echo json_encode($output);
