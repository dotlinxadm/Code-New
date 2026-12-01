<?php
    include("import.php");
    $date = date('Y-m-d');
    $time = date('H:i:s');

    if(!empty($header['authorization'])){
		$token = $header['authorization'];

		$responceData = checkAndGenerateToken($conn,$token);

		if($responceData['status']){
			$user_id = $responceData['user_id'];
			$responceToken = $responceData['token'];

			header('authorization: ' . $responceToken);
        }

        $output = array();
        if(!empty($data->total_amount)){
            $delivery_type = $data->delivery_type;
            $categoryId = $data->category_id;
            $from = $data->from;
            $no_contact_delivery = $data->no_contact_delivery;
            $payment_method = $data->payment_method;
            $trip_type = $data->trip_type; // 0 -> one time, 1 -> round trip
            $delivery_tip = $data->delivery_tip;
            $peak_charges = $data->peak_charges;
            $delivery_charge = $data->delivery_charge;
            $total_amount = $data->total_amount;
            $wallet_status = $data->wallet_status;
            $wallet_amount = $data->wallet_amount;
            $delivery_instructions = $data->delivery_instructions;
            $pickup_location_id = $data->pickup_location->id;
            $pickup_location_name = $data->pickup_location->name;
            $pickup_location_address = $data->pickup_location->address;
            $pickup_location_mobile_number = $data->pickup_location->mobile_number;
            $pickup_location_latitude = $data->pickup_location->latitude;
            $pickup_location_longitude = $data->pickup_location->longitude;

            $pickup_location_longitude = $data->pickup_location->longitude;

            if($from == 0){
                $order_from = 'I';
            } else{
                if($from == 1){
                    $order_from = 'A';
                } else{
                    $order_from = 'W';
                }
            }

            $sql = "SELECT batch_orders_id FROM batch_orders ORDER BY batch_orders_id DESC LIMIT 1";
            $result = $conn->query($sql);
            $row = $result->fetch_assoc();

            $batch_order_id = $row['batch_orders_id'];

            $order_string = "THOBATCH".$order_from.$batch_order_id;

            $sql = "INSERT INTO batch_orders (batch_order_string,user_id,delivery_type,category_id,froms,no_contact_delivery,payment_method,delivery_tip,peak_charges,delivery_charge,total_amount,wallet_status,wallet_amount,delivery_instructions,pickup_location_id,pickup_location_name,pickup_location_address,pickup_mobile_number,pickup_location_latitude,pickup_location_longitude,date,time,status,trip_type) VALUES ('$order_string','$user_id','$delivery_type','$categoryId','$from','$no_contact_delivery','$payment_method','$delivery_tip','$peak_charges','$delivery_charge','$total_amount','$wallet_status','$wallet_amount','$delivery_instructions','$pickup_location_id','$pickup_location_name','$pickup_location_address','$pickup_location_mobile_number','$pickup_location_latitude','$pickup_location_longitude','$date','$time','1','$trip_type')";
            if($conn->query($sql)==TRUE){

                $batch_order_id = $conn->insert_id;

                foreach($data->batch as $batch){
                    $item = $batch->item;
                    $delivery_location_id = $batch->delivery_location->id;
                    $delivery_location_name = $batch->delivery_location->name;
                    $delivery_location_address = $batch->delivery_location->address;
                    $delivery_location_mobile_number = $batch->delivery_location->mobile_number;
                    $delivery_location_latitude = $batch->delivery_location->latitude;
                    $delivery_location_longitude = $batch->delivery_location->longitude;
        
                    $sql = "INSERT INTO batch_task (batch_orders_id,item,delivery_location_id,delivery_location_name,delivery_location_address,delivery_location_mobile_number,delivery_location_latitude,delivery_location_longitude) VALUES ('$batch_order_id','$item','$delivery_location_id','$delivery_location_name','$delivery_location_address','$delivery_location_mobile_number','$delivery_location_latitude','$delivery_location_longitude')";
                    $conn->query($sql);
                }
                http_response_code(200);
                $output['status'] = true;
                $output['batch_order_id'] = $batch_order_id;
                $output['batch_order_string'] = $order_string;
            }else{
                http_response_code(500);
                $output['status'] = $sql;
            }
        }else{
            http_response_code(400);
            $output['status'] = false;
            $output['message'] = "Bad Request";
        }
    } else{
        http_response_code(401);
        $output['status'] = false;
        $output['message'] = "Authorization missing";
    }
    echo json_encode($output);
?>