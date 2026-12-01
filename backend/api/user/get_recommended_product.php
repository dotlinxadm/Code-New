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
        $shop_id = $data->shop_id;

        $sql = "SELECT * FROM product WHERE login_id='$shop_id' AND product_recommended=1 AND product_status='1' AND tomorrow_delivery_status=0 ORDER BY product_name ASC";
        $result = $conn->query($sql);
        if($result->num_rows > 0){
            $i = 0;
            while($row = $result->fetch_assoc()){
                $cat_id = $row['category_id'];

                $sql1 = "SELECT * FROM category WHERE category_id='$cat_id'";
                $result1 = $conn->query($sql1);
                if($result1->num_rows){
                    $output['responseData'][$i] = getProduct($conn,$row);
                    $i++;
                }
            }

            if($i > 0){
                http_response_code(200);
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