<?php
    include("import.php");
    date_default_timezone_set("Asia/Dubai");

    if(!empty($header['authorization'])){
		$token = $header['authorization'];

		$responceData = checkAndGenerateToken($conn,$token);

		if($responceData['status']){
			$user_id = $responceData['user_id'];
			$responceToken = $responceData['token'];

			header('authorization: ' . $responceToken);
        }
    }

    $today = date('Y-m-d');
    if(!empty($data->coupon_code)){
        $coupon_code = $data->coupon_code;
        $shop_id = $data->shop_id;

        $sql = "SELECT * FROM shop WHERE login_id='$shop_id'";
        $result = $conn->query($sql);
        $row = $result->fetch_assoc();

        $shop_city_id = $row['city_id'];

        $sql1 = "SELECT * FROM orders WHERE user_id='$user_id' AND order_status!=0";
        $result1 = $conn->query($sql1);
        if($result1->num_rows == 0){
            $sql = "SELECT * FROM offer WHERE offer_status=1 AND offer_coupon_code='$coupon_code' AND (validity >= '$today' OR validity IS NULL)";
        } else{
            $sql = "SELECT * FROM offer WHERE offer_status=1 AND first_order_status=0 AND offer_coupon_code='$coupon_code' AND (validity >= '$today' OR validity IS NULL)";
        }

        $result = $conn->query($sql);
        if($result->num_rows > 0){
            $row = $result->fetch_assoc();

            $offer_id = $row['offer_id'];
            $order_limit = $row['order_limit'];

            $sql1 = "SELECT * FROM orders WHERE user_id = $user_id AND offer_id = $offer_id AND order_status = 9";
            $result1 = $conn->query($sql1);
            if($result1->num_rows < $order_limit){

                $sql1 = "SELECT * FROM offer_details WHERE offer_id='$offer_id' AND city_id='$shop_city_id'";
                $result1 = $conn->query($sql1);
                $per = $i = 0;
                while($row1 = $result1->fetch_assoc()){
                    $login_id = $row1['login_id']; 
    
                    if($login_id == 0){
                        $per = 1;
                    } else{
                        if($shop_id == $login_id){
                            $per = 1;
                        }
                    }
                }
                if($per){
                    $output['responseData']= getCoupon($conn,$row);
                } else{
                    http_response_code(404);
                    $output['status'] = false;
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

    echo json_encode($output);
?>