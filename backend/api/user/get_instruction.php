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

    $sql = "SELECT * FROM instruction";
    $result = $conn->query($sql);
    if($result->num_rows){
        $i = 0;
        while($row = $result->fetch_assoc()){
            $output['responseData'][$i] = $row;
            $i++;
        }
        $output['status'] = true;
    } else{
        http_response_code(404);
        $output['status'] = false;
    }

    echo json_encode($output);
?>