<?php
    include("importer.php");

    if(!empty($data->user_id)){
        $user_id = $data->user_id;

        $sql = "SELECT * FROM delivery_partner WHERE login_id='$user_id'";
        $result = $conn->query($sql);
        if($result->num_rows > 0){
            $sql = "SELECT * FROM other_orders WHERE delivery_partner_id='$user_id' AND order_status!='0' AND order_status!='6'";
            $result = $conn->query($sql);
            if($result->num_rows > 0){
                $i = 0;
                while($row = $result->fetch_assoc()){
                    $output['responseData'][$i]['order_id'] = $row['order_id'];
                    $output['responseData'][$i]['order_string'] = $row['order_string'];
                    $output['responseData'][$i]['total_amount'] = $row['total_amount'];
                    $output['responseData'][$i]['order_status'] = (int)$row['order_status'];
                    $output['responseData'][$i]['pickup_address_details'] = $row['pickup_address_details'];
                    $output['responseData'][$i]['pickup_latitude'] = $row['pickup_latitude'];
                    $output['responseData'][$i]['pickup_longitude'] = $row['pickup_longitude'];
                    $output['responseData'][$i]['delivery_address_details'] = $row['delivery_address_details'];
                    $output['responseData'][$i]['delivery_latitude'] = $row['delivery_latitude'];
                    $output['responseData'][$i]['delivery_longitude'] = $row['delivery_longitude'];
                    $output['responseData'][$i]['order_date'] = date('d-m-Y', strtotime($row['order_date']));
                    $output['responseData'][$i]['order_time'] = date('h:i A', strtotime($row['order_time']));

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