<?php
    include("import.php");

    if(!empty($header['authorization'])){
		$token = $header['authorization'];

		$responceData = checkAndGenerateToken($conn,$token);

		if($responceData['status']){
			$user_id = $responceData['user_id'];
			$responceToken = $responceData['token'];

			header('authorization: ' . $responceToken);
        }
    }

    if(!empty($data->latitude) && !empty($data->longitude) && !empty($data->pickup_latitude) && !empty($data->pickup_longitude)){
        $latitude = $data->latitude;
        $longitude = $data->longitude;
        $pickup_latitude = $data->pickup_latitude;
        $pickup_longitude = $data->pickup_longitude;

        $km = round(getDistance($pickup_latitude,$pickup_longitude,$latitude,$longitude),2);

        $city_id = getNearbyCity($conn,$latitude,$longitude);

        $sql = "SELECT * FROM app_control";
        $result = $conn->query($sql);
        $row = $result->fetch_assoc();

        $sql1 = "SELECT * FROM city WHERE city_id='$city_id'";
        $result1 = $conn->query($sql1);
        $row1 = $result1->fetch_assoc();

        if($city_id){
            $pick_delivery_charge = $row['pick_delivery_charge'];
            $upto_km = $row['upto_km'];
            $extra_charge = $row['extra_charge'];
            $maximum_distance = $row['maximum_distance'];
    
            if($km < $maximum_distance){
                if($km < $upto_km){
                    $amount = $pick_delivery_charge;
                } else{
                    $extra_km = ceil($km - $upto_km);
                    $extra_delivery_charge  = $extra_charge * $extra_km;
                    $amount = $pick_delivery_charge + $extra_delivery_charge;
                }
                
                $peak_charge = (int)$row1['peack_charge'] + 1;

                $output['amount'] = (int)$amount;
                $output['peak_charge'] = (int)$peak_charge;
                $output['peak_commend'] = $row1['peack_commend'];
                $output['status'] = true;
                $output['meassage'] = "available";

            }else{
                $output['status'] = false;
                $output['meassage'] = "Not in area";
            }
        } else{
            $output['status'] = false;
            $output['meassage'] = "Not in area";
            $output['q'] = $city_id;
        }

    }
    echo json_encode($output);
?>