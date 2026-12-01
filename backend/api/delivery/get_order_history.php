<?php
 error_reporting (E_ALL ^ E_NOTICE);?>
<?php
    include("importer.php");

    if(!empty($data->user_id)){
        $user_id = $data->user_id;
        $type = $data->type;
        $order_type = $data->order_type;

        if($order_type == 0){
            $order_status = "order_status='9'";
        } else{
            $order_status = "(order_status!='0' AND order_status !='9')";
        }

        $sql = "SELECT * FROM delivery_partner WHERE login_id='$user_id'";
        $result = $conn->query($sql);
        if($result->num_rows > 0){
            // $sql = "SELECT * FROM app_control WHERE app_control_id='1'";
            // $result = $conn->query($sql);
            // $row = $result->fetch_assoc();

            // $app_latitude = $row['app_latitude'];
            // $app_longitude = $row['app_longitude'];
            if($type == 0){
                $sql = "SELECT * FROM orders WHERE delivery_partner_id='$user_id' AND $order_status AND order_date='$today'";
            } else{
                $sql = "SELECT * FROM orders WHERE delivery_partner_id='$user_id' AND $order_status";
            }
            $result = $conn->query($sql);
            if($result->num_rows > 0){
                $i = 0;
                while($row = $result->fetch_assoc()){
                    $user_latitude = $row['user_latitude'];
                    $user_longitude = $row['user_longitude'];
                    $user_id = $row['user_id'];
                    $shop_id = $row['shop_id'];

                    $sql6 = "SELECT login_name,login_phone_number FROM login WHERE login_id='$shop_id'";
                    $result6 = $conn->query($sql6);
                    $row6 = $result6->fetch_assoc();

                    $sql7 = "SELECT shop_address,latitude,longitude FROM shop WHERE login_id='$shop_id'";
                    $result7 = $conn->query($sql7);
                    $row7 = $result7->fetch_assoc();

                    $sql5 = "SELECT * FROM user WHERE user_id='$user_id'";
                    $result5 = $conn->query($sql5);
                    $row5 = $result5->fetch_assoc();

                    $output['responseData'][$i]['order_id'] = (int)$row['order_id'];
                    $output['responseData'][$i]['order_string'] = $row['order_string'];
                    $output['responseData'][$i]['total_amount'] = (int)$row['total_amount'];
                    $output['responseData'][$i]['delivery_balance'] = (int)$row['delivery_balance'];
                    $output['responseData'][$i]['payment_type'] = (int)$row['payment_method'];
                    $output['responseData'][$i]['order_type'] = (int)$row['order_type'];
                    $output['responseData'][$i]['delivery_type'] = (int)$row['delivery_type'];
                    $output['responseData'][$i]['order_status'] = (int)$row['order_status'];
                    $output['responseData'][$i]['return_status'] = (int)$row['return_status'];
                    $output['responseData'][$i]['instructions'] = $row['instructions'];
                    $output['responseData'][$i]['no_contact_delivery'] = $row['no_contact_delivery'];
                    $output['responseData'][$i]['delivery_boy_amount'] = $row['delivery_boy_amount'];
                    $output['responseData'][$i]['delivery_boy_tips'] = $row['delivery_boy_tips'];
                    $output['responseData'][$i]['addon_total'] = $row['addon_total'];
                    $output['responseData'][$i]['order_date'] = date('d-m-Y', strtotime($row['order_date']));
                    $output['responseData'][$i]['booking_time'] = date('H:i:s', strtotime($row['order_time']));
                    if($row['accepted_time']){
                        $output['responseData'][$i]['accepted_time'] = strtotime($row['accepted_time']);
                    } else{
                        $output['responseData'][$i]['accepted_time'] = 0;
                    }
                    $output['responseData'][$i]['preparation_time'] = $row['preparation_time'];
                    // $output['responseData'][$i]['distance'] = round(getDistance($app_latitude,$app_longitude,$user_latitude,$user_longitude),2).' KM';
                    $output['responseData'][$i]['distance'] = '';


                    $output['responseData'][$i]['user']['user_address_id'] = (int)$row['user_address_id'];
                    $output['responseData'][$i]['user']['user_address_details'] = $row['user_address_details'];
                    $output['responseData'][$i]['user']['user_latitude'] = (float)$row['user_latitude'];
                    $output['responseData'][$i]['user']['user_longitude'] = (float)$row['user_longitude'];
                    $output['responseData'][$i]['user']['user_name'] = $row5['user_name'];
                    $output['responseData'][$i]['user']['user_phone_number'] = $row5['user_phone_number'];

                    if($row['order_type']){
                        $output['responseData'][$i]['delivery_location']['id'] = (int)$row['user_address_id'];
                        $output['responseData'][$i]['delivery_location']['name'] = $row['delivery_location_name'];
                        $output['responseData'][$i]['delivery_location']['address'] = $row['user_address_details'];
                        $output['responseData'][$i]['delivery_location']['latitude'] = (float)$row['user_latitude'];
                        $output['responseData'][$i]['delivery_location']['longitude'] = (float)$row['user_longitude'];
                        $output['responseData'][$i]['delivery_location']['mobile_number'] = $row['delivery_location_mobile_number'];

                        $output['responseData'][$i]['pickup_location']['id'] = (int)$row['dpickup_location_id'];
                        $output['responseData'][$i]['pickup_location']['name'] = $row['pickup_location_name'];
                        $output['responseData'][$i]['pickup_location']['address'] = $row['pickup_location_address'];
                        $output['responseData'][$i]['pickup_location']['latitude'] = (float)$row['pickup_location_latitude'];
                        $output['responseData'][$i]['pickup_location']['longitude'] = (float)$row['pickup_location_longitude'];
                        $output['responseData'][$i]['pickup_location']['mobile_number'] = $row['pickup_location_mobile_number'];
                    } else{
                        $output['responseData'][$i]['delivery_location'] = null;
                        $output['responseData'][$i]['pickup_location']['name'] = $row6['login_name'];
                        $output['responseData'][$i]['pickup_location']['mobile_number'] = $row6['login_phone_number'];
                        $output['responseData'][$i]['pickup_location']['address'] = $row7['shop_address'];
                        $output['responseData'][$i]['pickup_location']['latitude'] = (float)$row7['latitude'];
                        $output['responseData'][$i]['pickup_location']['longitude'] = (float)$row7['longitude'];
                    }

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
