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

    $time = date("H:i:s");

    if(!empty($data->shop_id))
    {
        $shop_id = $data->shop_id;
        
        $sql = "SELECT * FROM product WHERE product_status='1' AND login_id='$shop_id' AND deal_of_the_day='1' AND product_status='1' AND tomorrow_delivery_status=0 ORDER BY product_name ASC";
        $result = $conn->query($sql);
        if($result->num_rows > 0){
            $i = 0;
            while($row = $result->fetch_assoc()){
                $output['responseData'][$i] = getProduct($conn,$row);
                $i++;
            }
            http_response_code(200);
            $output['status'] = true;
            $output['message'] = 'Ok';
        } else{
            http_response_code(404);
            $output['status'] = false;
            $output['message'] = 'No products found';
        }
    }else{
        http_response_code(404);
        $output['status'] = false;
        $output['message'] = 'bad request';
    }

    echo json_encode($output);
?>