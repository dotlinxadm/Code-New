<?php
    include("importer.php");

    if(!empty($data->from_date) && !empty($data->to_date) && !empty($data->user_id)){
        $from_date = date('Y-m-d', strtotime($data->from_date));
        $to_date = date('Y-m-d', strtotime($data->to_date));
        $user_id = $data->user_id;

        $sql = "SELECT * FROM orders WHERE shop_id='$user_id' AND order_date BETWEEN '$from_date' AND '$to_date' AND order_status>5 AND payment_method='1'";
        $result = $conn->query($sql);
        $cod = $result->num_rows;

        $sql = "SELECT * FROM orders WHERE shop_id='$user_id' AND order_date BETWEEN '$from_date' AND '$to_date' AND order_status>5 AND payment_method='2'";
        $result = $conn->query($sql);
        $online = $result->num_rows;

        $sql = "SELECT * FROM orders WHERE shop_id='$user_id' AND order_date BETWEEN '$from_date' AND '$to_date' AND order_status>5";
        $result = $conn->query($sql);
        $balance_amt = 0;
        if($result->num_rows > 0){
            $i = 0;
            while($row = $result->fetch_assoc()){                
                $output['responseData'][$i]['order_id'] = (int)$row['order_id'];
                $output['responseData'][$i]['order_string'] = $row['order_string'];
                $output['responseData'][$i]['delivery_type'] = (int)$row['delivery_type'];
                $output['responseData'][$i]['order_status'] = (int)$row['order_status'];
                $output['responseData'][$i]['total_amount'] = (int)$row['product_total'];
                $output['responseData'][$i]['purchasing_amount'] = (int)$row['product_purchase_total'];
                $output['responseData'][$i]['booking_date'] = $row['order_date'];
                $output['responseData'][$i]['booking_time'] = $row['order_time'];
                // $balance_amt += $row['product_total'] + $row['packing_charge'];
                $balance_amt += $row['product_purchase_total'] + $row['packing_charge'];
                $i++;
            }
            if($i){
                http_response_code(200);
                $output['status'] = true;
                $output['message'] = 'Ok';
                $output['cod'] = $cod;
                $output['online'] = $online;
                $output['balance_amt'] = $balance_amt;
            } else{
                http_response_code(404);
                $output['status'] = false;
                $output['message'] = 'No order found';
            }
        } else{
            http_response_code(404);
            $output['status'] = false;
            $output['message'] = 'No order found';
        }
    } else{
        http_response_code(400);
        $output['status'] = false;
        $output['message'] = 'Bad Request';
    }
    echo json_encode($output);
?>