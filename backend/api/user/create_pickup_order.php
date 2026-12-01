<?php
    include("import.php");

    if(!empty($header['authorization'])){
		$token = $header['authorization'];

		$responceData = checkAndGenerateToken($conn,$token);

		if($responceData['status']){
			$user_id = $responceData['user_id'];
			$responceToken = $responceData['token'];

			header('authorization: ' . $responceToken);

            $date = date('Y-m-d');
            $time = date('H:i:s');

            $delivery_location = $data->delivery_location;
            $pickup_location = $data->pickup_location;

            $delivery_location_name = $delivery_location->name;
            $delivery_location_mobile_number = $delivery_location->mobile_number;
            $delivery_location_longitude = $delivery_location->longitude;
            $delivery_location_latitude = $delivery_location->latitude;
            $delivery_location_address = $delivery_location->address;
            $delivery_location_id = $delivery_location->id;

            $pickup_location_name = $pickup_location->name;
            $pickup_location_mobile_number = $pickup_location->mobile_number;
            $pickup_location_longitude = $pickup_location->longitude;
            $pickup_location_latitude = $pickup_location->latitude;
            $pickup_location_address = $pickup_location->address;
            $pickup_location_id = $pickup_location->id;

            $category_id = $data->category_id;
            $delivery_charge = $data->delivery_charge;
            $items = $data->items;
            $images = $data->images;
            $delivery_tip = $data->delivery_tip;
            $delivery_type = $data->delivery_type;
            $from = $data->from;
            $instructions = $data->instructions;
            $no_contact_delivery = $data->no_contact_delivery;
            $payment_method = $data->payment_method;
            $total_amount = $data->total_amount;
            $peak_charge = $data->peak_charges;
            $wallet_status = $data->wallet_status;
            $wallet_amount = $data->wallet_amount;
            
            if(!$delivery_tip){
                $delivery_tip = 0;
            }

            if(!$wallet_amount){
                $wallet_amount = 0;
            }

            if(!$wallet_status){
                $wallet_status = 0;
            }

            if(!$delivery_charge){
                $delivery_charge = 0;
            }

            if(!$peak_charge){
                $peak_charge = 0;
            }

            if($from == 0){
                $order_from = 'I';
            } else{
                if($from == 1){
                    $order_from = 'A';
                } else{
                    $order_from = 'W';
                }
            }

            $city_id = $area_id = 0;
            $sql2 = "SELECT * FROM login WHERE control='2'";
            $result2 = $conn->query($sql2);
            $i = $service_status = 0;
            while($row2 = $result2->fetch_assoc()){
                $login_id = $row2['login_id'];

                $sql1 = "SELECT * FROM shop WHERE login_id='$login_id' AND service_id=1";
                $result1 = $conn->query($sql1);
                if($result1->num_rows > 0){
                    $row1 = $result1->fetch_assoc();

                    $area_id = $row1['area_id'];
                    $shop_latitude = $row1['latitude'];
                    $shop_longitude = $row1['longitude'];

                    $km = round(getDistance($shop_latitude,$shop_longitude,$delivery_location_latitude,$delivery_location_longitude),2);

                    if($km <= $row1['serviceable_range']){
                        $city_id = $row1['city_id'];
                        $area_id = $row1['area_id'];
                        break;
                    }
                }
            }

            $sql = "SELECT * FROM orders ORDER BY order_id DESC LIMIT 1";
            $result = $conn->query($sql);
            $row = $result->fetch_assoc();

            $extra = $row['order_id'] + 1;

            $orderId = 'THOC'.$order_from.date('dmy').$extra;

            $sql = "INSERT INTO orders (order_string,user_id,city_id,area_id,user_address_id,user_address_details,delivery_location_name,delivery_location_mobile_number,user_latitude,user_longitude,order_date,order_time,order_type,delivery_type,total_amount,delivery_charge,tip_amount,order_status,payment_status,payment_method,instructions,os,pickup_location_name,pickup_location_mobile_number,pickup_location_latitude,pickup_location_longitude,pickup_location_address,dpickup_location_id,items,image,no_contact_delivery,category_id,wallet_amount,wallet_status,peak_charge) VALUES ('$orderId','$user_id','$city_id','$area_id','$delivery_location_id','$delivery_location_address','$delivery_location_name','$delivery_location_mobile_number','$delivery_location_latitude','$delivery_location_longitude','$date','$time','1','$delivery_type','$total_amount','$delivery_charge','$delivery_tip','1','1','$payment_method','$instructions','$from','$pickup_location_name','$pickup_location_mobile_number','$pickup_location_latitude','$pickup_location_longitude','$pickup_location_address','$pickup_location_id','$items','$images','$no_contact_delivery','$category_id','$wallet_amount','$wallet_status','$peak_charge')";
            if($conn->query($sql)==TRUE){

                $sql = "SELECT order_id FROM orders ORDER BY order_id DESC LIMIT 1";
                $result = $conn->query($sql);
                $row = $result->fetch_assoc();

                $order_id = $row['order_id'];

                $output['status'] = true;
                $output['order_id'] = (int)$row['order_id'];
                $output['order_string'] = $orderId;
            } else{
                http_response_code(500);
                $output['status'] = false;
                $output['query'] = $sql;
            }
        } else{
            http_response_code(401);
            $output['status'] = false;
        }
    } else{
		http_response_code(401);
		$output['status'] = false;
	}

    echo json_encode($output);
?>