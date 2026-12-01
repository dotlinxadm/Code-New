<?php
    include("import.php");
    $today = date("Y-m-d");

    if(!empty($header['authorization'])){
		$token = $header['authorization'];

		$responceData = checkAndGenerateToken($conn,$token);

		if($responceData['status']){
			$user_id = $responceData['user_id'];
			$responceToken = $responceData['token'];

			header('authorization: ' . $responceToken);
        }
    }

    if($user_id != ""){
        $sql = "SELECT order_id FROM orders WHERE user_id='$user_id' AND order_status='9'";
        $result = $conn->query($sql);
        $num_of_orders = $result->num_rows;
        if($num_of_orders > 0){
            
            $sql = "SELECT * FROM scratch_cards WHERE status='1'";
            $result = $conn->query($sql);
            if($result->num_rows > 0){
                $i = 0;
                while($row = $result->fetch_assoc()){
        
                    $scratch_id = $row['scratch_cards_id'];
        
                    $sql1 = "SELECT * FROM user_scratch_list WHERE user_id='$user_id' AND scratch_cards_id='$scratch_id'";
                    $result1 = $conn->query($sql1);
                    if($result1->num_rows == 0){
                        $available_status = 1;

                        if($today > $row['exp_date']){
                            $available_status = 3;
                        }

                    }else{
                        $row1 = $result1->fetch_assoc();
    
                        $available_status = 0;
    
                        if($row1['status'] == 1){
                            $available_status = 2;
                        }else{
                            if($today > $row['exp_date']){
                                $available_status = 3;
                            }
                        }
                    }
    
                    $output['responseData'][$i]['scratch_cards_id'] = $row['scratch_cards_id'];
                    $output['responseData'][$i]['code'] = $row['code'];
                    $output['responseData'][$i]['exp_date'] = $row['exp_date'];
                    $output['responseData'][$i]['percentage'] = $row['percentage'];
                    $output['responseData'][$i]['img'] = $row['img'];
                    $output['responseData'][$i]['min_amount'] = $row['min_amount'];
                    $output['responseData'][$i]['max_amount'] = $row['max_amount'];
                    $output['responseData'][$i]['available_status'] = $available_status;
                    $i++;
                    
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
        }else{
            http_response_code(404);
            $output['status'] = false;
            $output['message'] = "No";
        }
    }else{
        http_response_code(400);
        $output['status'] = false;
        $output['message'] = "Bad Request";
    }
    
    
    if(count($output)){
        echo json_encode($output);
    }
?>