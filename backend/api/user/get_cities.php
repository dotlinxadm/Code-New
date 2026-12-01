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

    $sql = "SELECT * FROM city ORDER BY city_name ASC";
    $result = $conn->query($sql);
    if($result->num_rows > 0){
        $i = 0;
        while($row = $result->fetch_assoc()){
            $output['responseData'][$i]['city_id'] = $row['city_id'];
            $output['responseData'][$i]['city_name'] = $row['city_name'];
            $output['responseData'][$i]['delivery_charge'] = $row['delivery_charge'];
            $output['responseData'][$i]['single_shop_delivery_charge'] = $row['single_shop_delivery_charge'];
            $i++;
        }
        http_response_code(200);
        $output['status'] = true;
    } else{
        http_response_code(404);
        $output['status'] = false;
    }

    if(count($output)){
        echo json_encode($output);
    }
?>