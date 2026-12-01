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

    $sql = "SELECT * FROM city WHERE city_status=1";
    $result = $conn->query($sql);
    if($result->num_rows > 0){
        $i = 0;
        while($row = $result->fetch_assoc()){
            $city_id = $row['city_id'];

            $output['responseData'][$i] = getCity($conn,$city_id);

            $i++;
        }

        http_response_code(200);
        $output['status'] = true;
    } else{
        http_response_code(404);
        $output['status'] = false;
    }

    echo json_encode($output);
?>