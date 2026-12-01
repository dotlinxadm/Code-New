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

    if(!empty($data->shop_id)){
        $login_id = $data->shop_id;

        $sql = "SELECT * FROM shop WHERE login_id='$login_id' AND deactivate_status=0";
        $result = $conn->query($sql);
        if($result->num_rows > 0){
            $sql = "SELECT * FROM combos WHERE login_id='$login_id' AND combo_status=1";
            $result = $conn->query($sql);
            if($result->num_rows > 0){
                $i = 0;
                while($row = $result->fetch_assoc()){
                    $output['responseData'][$i] = getCombo($conn,$row);

                    $i++;
                }
                $output['status'] = true;
            } else{
                http_response_code(404);
                $output['status'] = false;
            }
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