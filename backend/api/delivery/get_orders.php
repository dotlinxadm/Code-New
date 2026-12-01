<?php
    include("importer.php");

    if(!empty($data->user_id)){
        $user_id = $data->user_id;

        $sql = "SELECT * FROM delivery_partner WHERE delivery_partner_id='$user_id'";
        $result = $conn->query($sql);
        if($result->num_rows > 0){
            $sql = "SELECT * FROM app_control WHERE app_control_id='1'";
            $result = $conn->query($sql);
            $row = $result->fetch_assoc();

            $app_latitude = $row['app_latitude'];
            $app_longitude = $row['app_longitude'];
            $sql = "SELECT * FROM orders WHERE delivery_partner_id='$user_id' AND order_status!='0' AND order_status!='5'";
            $result = $conn->query($sql);
            if($result->num_rows > 0){
                $i = 0;
                while($row = $result->fetch_assoc()){
                    $user_latitude = $row['user_latitude'];
                    $user_longitude = $row['user_longitude'];

                    $output['responseData'][$i]['order_id'] = $row['order_id'];
                    $output['responseData'][$i]['order_string'] = $row['order_string'];
                    $output['responseData'][$i]['total_amount'] = $row['total_amount'];
                    $output['responseData'][$i]['addon_total'] = $row['addon_total'];
                    $output['responseData'][$i]['payment_type'] = $row['payment_type'];

                    $output['responseData'][$i]['ready_status'] = (int)$row['ready_status'];
                    
                    $output['responseData'][$i]['order_status'] = (int)$row['order_status'];
                    $output['responseData'][$i]['booking_time'] = date('H:i:s', strtotime($row['booking_time']));
                    $output['responseData'][$i]['distance'] = round(getDistance($app_latitude,$app_longitude,$user_latitude,$user_longitude),2).' KM';

                    $i++;
                }

                http_response_code(200);
                $output['status'] = 'success';
                $output['message'] = 'Ok';
            } else{
                http_response_code(404);
                $output['status'] = 'fail';
                $output['message'] = 'No orders found';
            }
        } else{
            http_response_code(403);
            $output['status'] = 'fail';
            $output['message'] = 'User not registered';
        }
    } else{
        http_response_code(400);
        $output['status'] = 'fail';
        $output['message'] = 'Bad Request';
    }

    echo json_encode($output);
?>