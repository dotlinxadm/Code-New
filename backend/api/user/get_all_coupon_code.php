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

            $today = date('Y-m-d');

            if(!empty($data->shop_id)){
                $shop_id = $data->shop_id;

                $sql = "SELECT * FROM shop WHERE login_id='$shop_id'";
                $result = $conn->query($sql);
                $row = $result->fetch_assoc();
        
                $city_id = $row['city_id'];

                $sql1 = "SELECT * FROM orders WHERE user_id='$user_id' AND order_status!=0";
                $result1 = $conn->query($sql1);
                if($result1->num_rows == 0){
                    $sql = "SELECT * FROM offer WHERE offer_inapp_status=1 AND offer_status=1 AND (validity >= '$today' OR validity IS NULL)";
                } else{
                    $sql = "SELECT * FROM offer WHERE offer_inapp_status=1 AND offer_status=1 AND first_order_status=0 AND (validity >= '$today' OR validity IS NULL)";
                }
                $result = $conn->query($sql);
                if($result->num_rows > 0){
                    $i = 0;
                    while($row = $result->fetch_assoc()){
                        $offer_id = $row['offer_id'];
                        $order_limit = $row['order_limit'];
                        $check = 1;

                        $sql1 = "SELECT * FROM orders WHERE user_id = $user_id AND offer_id = $offer_id AND order_status > 1";
                        $result1 = $conn->query($sql1);
                        if($result1->num_rows < $order_limit){
                            if($check){
                                if($row['offer_shop']){
                                    $sql1 = "SELECT * FROM offer_details WHERE login_id='$shop_id' AND offer_id='$offer_id'";
                                } else{
                                    $sql1 = "SELECT * FROM offer_details WHERE city_id='$city_id' AND offer_id='$offer_id'";
                                }
    
                                $result1 = $conn->query($sql1);
                                if($result1->num_rows > 0){
                                    $output['responseData'][$i]['coupon_id'] = (int)$row['offer_id'];
                                    $output['responseData'][$i]['coupon_code'] = $row['offer_coupon_code'];
                                    $output['responseData'][$i]['coupon_image'] = $row['image'];
                                    $output['responseData'][$i]['minimum_ordering_amount'] = (int)$row['minimum_order_amount'];
                                    $output['responseData'][$i]['percentage'] = (int)$row['percentage'];
                                    $output['responseData'][$i]['maximum_discount_amount'] = (int)$row['maximum_discount_amount'];
                                    $output['responseData'][$i]['flat_amount'] = (int)$row['flat_amount'];
                                    $output['responseData'][$i]['delivery_charge'] = (int)$row['delivery_charge_status'];
                                    $output['responseData'][$i]['terms'] = $row['terms'];
                                    if($row['delivery_charge_status']){
                                        $output['responseData'][$i]['offer_coupon_description'] = 'Free delivery on order of above ₹'.$row['minimum_order_amount'];
                                    } else{
                                        if($row['flat_amount'] == 0){
                                            $output['responseData'][$i]['offer_coupon_description'] = (int)$row['percentage'].'% off upto ₹'.$row['maximum_discount_amount'].' on order of above ₹'.$row['minimum_order_amount'];
                                        } else{
                                            $output['responseData'][$i]['offer_coupon_description'] = "₹".$row['flat_amount'].' off on order of above ₹'.$row['minimum_order_amount'];
                                        }
                                    }
    
                                    $i++;
                                }
                            }
                        }
                    }
        
                    if($i == 0){
                        http_response_code(404);
                        $output['status'] = false;
                        // $output['quer'] = $sql1;
                    }else{
                        http_response_code(200);
                        $output['status'] = true;
                    }
                } else{
                    http_response_code(404);
                    $output['status'] = false;
                }
            } else{
                http_response_code(400);
                $output['status'] = false;
            }
        } else{
            http_response_code(401);
            $output['message'] = 'Authentication failed';
        }
    } else{
        http_response_code(401);
        $output['message'] = 'Authentication missing';
    }

    echo json_encode($output);
?>