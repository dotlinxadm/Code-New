<?php
    include("import.php");

    $today = date("Y-m-d");
    $user_id = '';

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
        $sql1 = "SELECT * FROM user_scratch_list WHERE user_id='$user_id'";
        $result1 = $conn->query($sql1);
        $i = 0;
        if($result1->num_rows > 0){
            while ($row1 = $result1->fetch_assoc()) {
                $scratch_id = $row1['scratch_cards_id'];

                $sql = "SELECT * FROM scratch_cards WHERE scratch_cards_id='$scratch_id'";
                $result = $conn->query($sql);
                if($result->num_rows > 0){
                    while($row = $result->fetch_assoc()){

                        $available_status = 0;

                        if($row1['status'] == 1){
                            $available_status = 1;
                        }else{
                            if($today > $row['exp_date']){
                                $available_status = 2;
                            }
                        }
            
                        $output['responseData'][$i]['scratch_cards_id'] = (int)$row['scratch_cards_id'];
                        $output['responseData'][$i]['code'] = $row['code'];
                        $output['responseData'][$i]['exp_date'] = $row['exp_date'];
                        $output['responseData'][$i]['percentage'] = (int)$row['percentage'];
                        $output['responseData'][$i]['min_amount'] = (int)$row['min_amount'];
                        $output['responseData'][$i]['img'] = $row['img'];
                        $output['responseData'][$i]['max_amount'] = (int)$row['max_amount'];
                        $output['responseData'][$i]['status'] = $available_status;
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