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

        $nearby_shops = array();

        $sql = "SELECT l.*, s.* FROM login l 
                JOIN shop s ON l.login_id = s.login_id 
                JOIN city c ON s.city_id = c.city_id
                JOIN area a ON s.area_id = a.login_id
                WHERE l.control = 2 
                AND l.login_status = '1' 
                AND s.shop_status = 1 
                AND s.deactivate_status = 0
                AND c.city_status = 1
                AND a.area_status = 1
                AND (l.login_name LIKE '%$search_keyword%' OR s.shop_location LIKE '%$search_keyword%' OR s.shop_address LIKE '%$search_keyword%')"; 
        
        $result = $conn->query($sql);
        if($result->num_rows > 0){
            $i = 0;
            while($row = $result->fetch_assoc()){
                $login_id = $row['login_id'];
                $output['responseData'][$i] = getShop($conn, $login_id, $user_id, 0);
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