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

    $sql = "SELECT * FROM splash_banner WHERE splash_banner_status=1";
    $result = $conn->query($sql);
    if($result->num_rows > 0){
        $i = 0;
        while($row = $result->fetch_assoc()){
            $output['responseData'][$i] = $row;

            $output['responseData'][$i]['splash_banner_id'] = (int)$output['responseData'][$i]['splash_banner_id'];
            $output['responseData'][$i]['splash_banner_title'] = $output['responseData'][$i]['splash_banner_content'];
            $output['responseData'][$i]['splash_banner_content'] = $output['responseData'][$i]['splash_banner_desc'];
            $output['responseData'][$i]['splash_banner_status'] = (int)$output['responseData'][$i]['splash_banner_status'];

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