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

    if(!empty($data->combo_id)){
        $combo_id = $data->combo_id;
        $product_id = $data->product_id;

        $sql = "SELECT * FROM combos WHERE combo_id='$combo_id' AND combo_status=1";
        $result = $conn->query($sql);
        if($result->num_rows > 0){
            $row = $result->fetch_assoc();

            if($product_id){
                $output['responseData'] = getCombo($conn,$row,$product_id);
            } else{
                $output['responseData'] = getCombo($conn,$row);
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