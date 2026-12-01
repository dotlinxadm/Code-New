<?php
    include("importer.php");

    if(!empty($data->user_id)){
        $user_id = $data->user_id;
        $order_id = $data->order_id;

        $sql = "SELECT * FROM delivery_partner WHERE login_id='$user_id'";
        $result = $conn->query($sql);
        if($result->num_rows > 0){
            $row = $result->fetch_assoc();
            $delivery_partner_latitude = $row['delivery_partner_latitude'];
            $delivery_partner_longitude = $row['delivery_partner_longitude'];

            $sql = "SELECT * FROM orders WHERE delivery_partner_id='$user_id' AND order_id='$order_id'";
            $result = $conn->query($sql);
            if($result->num_rows > 0){
                $row = $result->fetch_assoc();
                $user_latitude = $row['user_latitude'];
                $user_longitude = $row['user_longitude'];

                $km = getDistance($delivery_partner_latitude,$delivery_partner_longitude,$user_latitude,$user_longitude);

                if($km <= 100){
                    http_response_code(200);
                    $output['status'] = 'success';
                    $output['message'] = 'Ok';
                } else{
                    http_response_code(403);
                    $output['status'] = 'fail';
                    $output['message'] = 'Out of zone ';
                }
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