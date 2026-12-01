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

    if(!empty($data->product_id)){
        $product_id = $data->product_id;

        $sql = "SELECT * FROM product WHERE product_id='$product_id' AND product_status=1";
        $result = $conn->query($sql);
        if($result->num_rows > 0){
            $sql = "SELECT * FROM combo_products WHERE combo_product_id='$product_id'";
            $result = $conn->query($sql);
            if($result->num_rows > 0){
                $i = 0;
                while($row = $result->fetch_assoc()){
                    $combo_id = $row['combo_id'];

                    $sql1 = "SELECT * FROM combos WHERE login_id='$login_id' AND combo_status=1";
                    $result1 = $conn->query($sql1);
                    if($result->num_rows > 0){
                        $row1 = $result1->fetch_assoc();

                        $output['responseData'][$i] = getCombo($conn,$row1,$product_id);

                        $i++;
                    }
                }

                if($i == 0){
                    http_response_code(404);
                    $output['status'] = false;
                }else{
                    $output['status'] = true;
                }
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