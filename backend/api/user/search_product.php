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

    if(!empty($data->search_keyword)){
        $search_keyword = $conn->real_escape_string(trim($data->search_keyword));

        $sql = "
            SELECT p.*
            FROM product p
            JOIN shop s ON p.login_id = s.login_id 
            JOIN login l ON p.login_id = l.login_id
            WHERE p.product_status = '1'
            AND s.deactivate_status = 0
            AND s.shop_status = 1
            AND l.login_status = 1
            AND p.product_name LIKE '%$search_keyword%'
            ORDER BY p.product_name ASC
            LIMIT 50
        ";
        $result = $conn->query($sql);
        if($result->num_rows > 0){
            $i = 0;
            while($row = $result->fetch_assoc()){
                $output['responseData'][$i] = getProduct($conn,$row,$user_id);

                $i++;
            }

            if($i > 0){
                http_response_code(200);
                $output['status'] = true;
            } else{
                http_response_code(200);
                $output['status'] = false;
                $output['responseData'] = [];
            }
        } else{
            http_response_code(200);
            $output['status'] = false;
            $output['responseData'] = [];
        }
    } else{
        http_response_code(400);
        $output['status'] = false;
    }

    if(count($output)){
        echo json_encode($output);
    }
?>