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

    if(!empty($data->latitude) && !empty($data->longitude) && !empty($data->total_amount)){
        $latitude = $data->latitude;
        $longitude = $data->longitude;
        $total_amount = $data->total_amount;

        $city_id = getNearbyCity($conn,$latitude,$longitude);

        $sql = "SELECT * FROM payment_mode";
        $result = $conn->query($sql);
        if($result->num_rows > 0){
            $i = 0;
            while($row = $result->fetch_assoc()){
                $output['responseData'][$i] = $row;

                $output['responseData'][$i]['payment_mode_id'] = (int)$output['responseData'][$i]['payment_mode_id'];

                $sql1 = "SELECT * FROM city WHERE city_id='$city_id'";
                $result1 = $conn->query($sql1);
                $row1 = $result1->fetch_assoc();

                $cod_payment_limit = $row1['cod_payment_limit'];

                if($total_amount > $cod_payment_limit){
                    if($row['payment_mode_id'] == 1 || $row['payment_mode_id'] == 4) {
                        $output['responseData'][$i]['payment_mode_status'] = (int)0;
                    } else{
                        $output['responseData'][$i]['payment_mode_status'] = (int)$output['responseData'][$i]['payment_mode_status'];    
                    }
                } else{
                    $output['responseData'][$i]['payment_mode_status'] = (int)$output['responseData'][$i]['payment_mode_status'];
                }
                $output['responseData'][$i]['payment_description'] = $output['responseData'][$i]['payment_description'];

                $i++;
            }
            $output['status'] = true;
        } else{
            http_response_code(404);
            $output['status'] = false;
        }
    } else{
        http_response_code(400);
        $output['status'] = false;
    }

    if(count($output)){
        echo json_encode($output);
    }
?>