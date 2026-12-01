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

    if(!empty($data->category_id)){
        $category_id = $data->category_id;
        $search_keyword = $data->search_keyword;

        if($search_keyword != ""){
            $sql = "SELECT * FROM product WHERE category_id='$category_id' AND product_name LIKE '%$search_keyword%' ORDER BY product_name ASC";
        } else{
            $sql = "SELECT * FROM product WHERE category_id='$category_id' ORDER BY product_name ASC";
        }
        $result = $conn->query($sql);
        if($result->num_rows > 0){
            $i = 0;
            while($row = $result->fetch_assoc()){
                $shop_login_id = $row["login_id"];

                $sql1 = "SELECT shop.login_id FROM shop JOIN login ON shop.login_id = login.login_id WHERE shop.login_id='$shop_login_id'";
                $result1 = $conn->query($sql1);
                if($result1->num_rows > 0){
                    $output['responseData'][$i] = getProduct($conn,$row,$user_id);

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