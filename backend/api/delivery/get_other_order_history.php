<?php
    include("importer.php");

    if(!empty($data->user_id)){
        $user_id = $data->user_id;
      
        $sql = "SELECT * FROM other_orders WHERE delivery_partner_id='$user_id' AND order_status=6";
        $result = $conn->query($sql);
        if($result->num_rows){
            $i = 0;
            while($row = $result->fetch_assoc()){

                $order_id = $row['order_id'];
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

                $output['responseData'][$i]['order_id'] = (int)$order_id;
                $output['responseData'][$i]['order_string'] = $row['order_string'];
                $output['responseData'][$i]['order_date'] = date('d-m-Y', strtotime($row['order_date']));
                $output['responseData'][$i]['order_time'] = date('h:i A', strtotime($row['order_time']));
                $output['responseData'][$i]['order_time_1'] = strtotime($row['order_time']);
                $output['responseData'][$i]['order_status'] = (int)$row['order_status'];

                $output['responseData'][$i]['delivery_type'] = (int)$row['delivery_type'];
                $output['responseData'][$i]['total_amount'] = (int)$row['total_amount'];
                $output['responseData'][$i]['product_total'] = (int)$row['product_total'];
                $output['responseData'][$i]['delivery_charge'] = (int)$row['delivery_charge'];
                $output['responseData'][$i]['packing_charge'] = (int)$row['packing_charge'];
                $output['responseData'][$i]['peak_charge'] = (int)$row['peak_charge'];
                $output['responseData'][$i]['surge_charge'] = (int)$row['surge_charge'];
                $output['responseData'][$i]['payment_msg'] = $row['payment_msg'];

                $output['responseData'][$i]['pickup_location']['address'] = $row['pickup_address_details'];
                $output['responseData'][$i]['pickup_location']['latitude'] = (float)$row['pickup_latitude'];
                $output['responseData'][$i]['pickup_location']['longitude'] = (float)$row['pickup_longitude'];

                $output['responseData'][$i]['delivery_location']['address'] = $row['delivery_address_details'];
                $output['responseData'][$i]['delivery_location']['latitude'] = (float)$row['delivery_latitude'];
                $output['responseData'][$i]['delivery_location']['longitude'] = (float)$row['delivery_longitude'];

                $output['responseData'][$i]['user']['user_id'] = $order_user_id;
                $output['responseData'][$i]['user']['user_name'] = $user_name;
                $output['responseData'][$i]['user']['user_phone_number'] = $row5['user_phone_number'];

                $sql1 = "SELECT * FROM other_order_detail WHERE order_id='$order_id'";
                $result1 = $conn->query($sql1);
                if($result1->num_rows){
                    $j = 0;
                    while($row1 = $result1->fetch_assoc()){
                        $output['responseData'][$i]['product'][$j]['product_name'] = $row1['name'];
                        $output['responseData'][$i]['product'][$j]['product_price'] = (int)$row1['product_price'];
                        $output['responseData'][$i]['product'][$j]['quantity'] = (int)$row1['quantity'];

                        $j++;
                    }
                } else{
                    $output['responseData'][$i]['product'] = [];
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

                $output['responseData'][$i]['delivery_partner']['delivery_partner_id'] = (int)$delivery_partner_id;
                $output['responseData'][$i]['delivery_partner']['name'] = $delivery_partner_name;
                $output['responseData'][$i]['delivery_partner']['phone'] = $delivery_partner_phone_number;
                $output['responseData'][$i]['delivery_partner']['delivery_partner_image'] = $delivery_partner_image;
                $output['responseData'][$i]['delivery_partner']['latitude'] = (float)$row1['delivery_partner_latitude'];
                $output['responseData'][$i]['delivery_partner']['longitude'] = (float)$row1['delivery_partner_longitude'];
                
                $i++;
            }   
            $output['status'] = 'success';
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