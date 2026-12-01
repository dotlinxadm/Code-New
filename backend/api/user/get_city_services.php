<?php
    include("import.php");
    // ini_set('display_errors', 'on');
    date_default_timezone_set("Asia/Dubai");
    $currentTime = strtotime(date('h:i A'));

    if(!empty($header['authorization'])){
		$token = $header['authorization'];

		$responceData = checkAndGenerateToken($conn,$token);

		if($responceData['status']){
			$user_id = $responceData['user_id'];
			$responceToken = $responceData['token'];

			header('authorization: ' . $responceToken);
        }
    }

    if(!empty($data->latitude) && !empty($data->longitude)){
        $latitude = $data->latitude;
        $longitude = $data->longitude;
        $device = $data->device;
        $version_code = $data->version_code;
        $version_name = $data->version_name;

        if($user_id){
            $sql = "UPDATE user SET device='$device',version_code='$version_code',version_name='$version_name' WHERE user_id='$user_id'";
            $conn->query($sql);
        }

        $banner = $service = $top_picks = array();
        $deal_of_the_day = NULL;

        $city_id = getNearbyCity($conn,$latitude,$longitude);

        // Services
        $sql = "SELECT * FROM service";
        $result = $conn->query($sql);
        $i = 0;
        while($row = $result->fetch_assoc()){
            $service_id = $row['service_id'];

            $sql1 = "SELECT * FROM service_status WHERE city_id='$city_id' AND service_id='$service_id'";
            $result1 = $conn->query($sql1);
            if($result1->num_rows == 0){
                $service[$i]['service_id'] = (int)$row['service_id'];
                $service[$i]['service_name'] = $row['service_name'];
                $service[$i]['service_image'] = $row['service_image'];
                $i++;
            }
        }

        $output['responseData']['service'] = $service;
        $output['status'] = true;
    } else{
        http_response_code(400);
        $output['status'] = false;
    }

    echo json_encode($output);
?>