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

    $sql = "SELECT * FROM pickn_category";
    $result = $conn->query($sql);
    if($result->num_rows > 0){
        $i = 0;
        while($row = $result->fetch_assoc()){
            $output['responseData'][$i] = $row;

            $output['responseData'][$i]['pickn_category_id'] = (int)$output['responseData'][$i]['pickn_category_id'];
            $output['responseData'][$i]['pickn_category_name'] = $output['responseData'][$i]['pickn_category_name'];

            $i++;
        }
        $output['status'] = true;
    } else{
        http_response_code(404);
        $output['status'] = false;
    }

    if(count($output)){
        echo json_encode($output);
    }
?>