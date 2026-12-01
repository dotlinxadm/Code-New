<?php
    include("importer.php");

    if(!empty($data->user_id) && !empty($data->order_id)){
        $user_id = $data->user_id;
        $order_id = $data->order_id;
      
        $sql = "SELECT * FROM other_orders WHERE delivery_partner_id='$user_id' AND order_id='$order_id'";
        $result = $conn->query($sql);
        if($result->num_rows){
            $row = $result->fetch_assoc();

            $delivery_partner_id = $row['delivery_partner_id'];
            $order_user_id = $row['user_id'];

            $sql5 = "SELECT * FROM user WHERE user_id='$order_user_id'";
            $result5 = $conn->query($sql5);
            $row5 = $result5->fetch_assoc();

            $user_name = '';
            if($row5['user_name'] == NULL){
                $user_name = 'user';
            } else{
                $user_name = $row5['user_name'];
            }

            $output['responseData']['order_id'] = (int)$order_id;
            $output['responseData']['order_string'] = $row['order_string'];
            $output['responseData']['order_date'] = date('d-m-Y', strtotime($row['order_date']));
            $output['responseData']['order_time'] = date('h:i A', strtotime($row['order_time']));
            $output['responseData']['order_time_1'] = strtotime($row['order_time']);
            $output['responseData']['order_status'] = (int)$row['order_status'];

            $output['responseData']['delivery_type'] = (int)$row['delivery_type'];
            $output['responseData']['total_amount'] = (int)$row['total_amount'];
            $output['responseData']['product_total'] = (int)$row['product_total'];
            $output['responseData']['delivery_charge'] = (int)$row['delivery_charge'];
            $output['responseData']['packing_charge'] = (int)$row['packing_charge'];
            $output['responseData']['peak_charge'] = (int)$row['peak_charge'];
            $output['responseData']['surge_charge'] = (int)$row['surge_charge'];
            $output['responseData']['payment_msg'] = $row['payment_msg'];

            $output['responseData']['pickup_location']['address'] = $row['pickup_address_details'];
            $output['responseData']['pickup_location']['latitude'] = (float)$row['pickup_latitude'];
            $output['responseData']['pickup_location']['longitude'] = (float)$row['pickup_longitude'];

            $output['responseData']['delivery_location']['address'] = $row['delivery_address_details'];
            $output['responseData']['delivery_location']['latitude'] = (float)$row['delivery_latitude'];
            $output['responseData']['delivery_location']['longitude'] = (float)$row['delivery_longitude'];

            $output['responseData']['user']['user_id'] = $order_user_id;
            $output['responseData']['user']['user_name'] = $user_name;
            $output['responseData']['user']['user_phone_number'] = $row5['user_phone_number'];

            $sql1 = "SELECT * FROM other_order_detail WHERE order_id='$order_id'";
            $result1 = $conn->query($sql1);
            if($result1->num_rows){
                $i = 0;
                while($row1 = $result1->fetch_assoc()){
                    $output['responseData']['product'][$i]['product_name'] = $row1['name'];
                    $output['responseData']['product'][$i]['product_price'] = (int)$row1['product_price'];
                    $output['responseData']['product'][$i]['quantity'] = (int)$row1['quantity'];

                    $i++;
                }
            } else{
                $output['responseData']['product'] = [];
            }

            $sql1 = "SELECT login_name,login_phone_number FROM login WHERE login_id='$delivery_partner_id'";
            $result1 = $conn->query($sql1);
            $row1 = $result1->fetch_assoc();

            $delivery_partner_name = $row1['login_name'];
            $delivery_partner_phone_number = $row1['login_phone_number'];

            $sql1 = "SELECT delivery_partner_id,delivery_partner_image,delivery_partner_latitude,delivery_partner_longitude FROM delivery_partner WHERE login_id='$delivery_partner_id'";
            $result1 = $conn->query($sql1);
            $row1 = $result1->fetch_assoc();

            $delivery_partner_image = $row1['delivery_partner_image'];
            if($row1['delivery_partner_image']){
                $delivery_partner_image = '';
            }

            $output['responseData']['delivery_partner']['delivery_partner_id'] = (int)$delivery_partner_id;
            $output['responseData']['delivery_partner']['name'] = $delivery_partner_name;
            $output['responseData']['delivery_partner']['phone'] = $delivery_partner_phone_number;
            $output['responseData']['delivery_partner']['delivery_partner_image'] = $delivery_partner_image;
            $output['responseData']['delivery_partner']['latitude'] = (float)$row1['delivery_partner_latitude'];
            $output['responseData']['delivery_partner']['longitude'] = (float)$row1['delivery_partner_longitude'];
            $output['status'] = true;   
        } else{
            http_response_code(404);
            $output['status'] = 'fail';
        }
    } else{
        http_response_code(400);
        $output['status'] = 'fail';
    }

    if(count($output)){
        echo json_encode($output);
    }
?>