<?php
    include("import.php");
    date_default_timezone_set("Asia/Dubai");
    $date = date("Y-m-d");

    if(!empty($header['authorization'])){
		$token = $header['authorization'];

		$responceData = checkAndGenerateToken($conn,$token);

		if($responceData['status']){
			$user_id = $responceData['user_id'];
			$responceToken = $responceData['token'];

			header('authorization: ' . $responceToken);
        }
    }

    if(!empty($data->latitude) && !empty($data->longitude)){
        $latitude = $data->latitude;
        $longitude = $data->longitude;

        $preOrderArray = array();

        $sql = "SELECT * FROM pre_orders WHERE '$date' BETWEEN booking_start_date AND booking_end_date AND pre_order_status = 1";
        $result = $conn->query($sql);
        if($result->num_rows > 0){
            $i = $preOrderCheck = 0;
            while($row = $result->fetch_assoc()){

                $city_id = $row['city_id'];
                $pre_order_id = $row['pre_order_id'];

                $sql4 ="SELECT * FROM preorder_shop WHERE pre_order_id='$pre_order_id'";
                $result4 = $conn->query($sql4);
                if($result4->num_rows > 0){
                    while($row4 = $result4->fetch_assoc()){
                        $login_id = $row4['shop_id'];

                        $sql1 = "SELECT open_time,close_time,login_id,latitude,longitude,city_id,area_id,serviceable_range FROM shop WHERE login_id='$login_id' AND deactivate_status=0";
                        $result1 = $conn->query($sql1);
                        if($result1->num_rows > 0){
                            $shopTable = $result1->fetch_assoc();

                            $shop_latitude = $shopTable['latitude'];
                            $shop_longitude = $shopTable['longitude'];

                            $city_id = $shopTable['city_id'];
                            $area_id = $shopTable['area_id'];

                            $sql5 = "SELECT city_status FROM city WHERE city_id='$city_id'";
                            $result5 = $conn->query($sql5);
                            $row5 = $result5->fetch_assoc();

                            $city_status = $row5['city_status'];

                            $sql5 = "SELECT area_status FROM area WHERE login_id='$area_id'";
                            $result5 = $conn->query($sql5);
                            $row5 = $result5->fetch_assoc();

                            $area_status = $row5['area_status'];

                            if($area_status == 1 && $city_status == 1) {

                                $km = round(getDistance($shop_latitude,$shop_longitude,$latitude,$longitude),2);

                                if($km <= $shopTable['serviceable_range']){

                                    if ((!in_array("$pre_order_id", $preOrderArray))){
                                        array_push($preOrderArray, $pre_order_id);

                                        $sql3 = "SELECT * FROM pre_order_delivery_date WHERE pre_order_id='$pre_order_id'";
                                        $result3 = $conn->query($sql3);
                                        $delivery_date = array();
                                        $j = 0;
                                        while($row3 = $result3->fetch_assoc()){
                                            $delivery_date[$j]['delivery_date_id'] = (int)$row3['delivery_date_id'];
                                            $delivery_date[$j]['date'] = $row3['date'];
                                            $j++;
                                        }

                                        $sql3 = "SELECT * FROM pre_order_delivery_time WHERE pre_order_id='$pre_order_id'";
                                        $result3 = $conn->query($sql3);
                                        $delivery_time = array();
                                        $j = 0;
                                        while($row3 = $result3->fetch_assoc()){
                                            $delivery_time[$j]['pre_order_delivery_time_id'] = (int)$row3['pre_order_delivery_time_id'];
                                            $delivery_time[$j]['start_time'] = date('h:i A', strtotime($row3['start_time']));
                                            $delivery_time[$j]['end_time'] = date('h:i A', strtotime($row3['end_time']));
                                            $j++;
                                        }

                                        $output['responseData'][$i]['preorder_id'] = (int)$row['pre_order_id'];
                                        $output['responseData'][$i]['city_id'] = (int)$row['city_id'];
                                        $output['responseData'][$i]['booking_start_date'] = $row['booking_start_date'];
                                        $output['responseData'][$i]['booking_end_date'] = $row['booking_end_date'];
                                        $output['responseData'][$i]['banner_image'] = $row['banner_image'];
                                        $output['responseData'][$i]['service_id'] = (int)$row['service_id'];
                                        $output['responseData'][$i]['delivery_date'] = $delivery_date;
                                        $output['responseData'][$i]['delivery_time'] = $delivery_time;

                                        $output['status'] = true;
                                        $output['message'] = "Order found";
                                        $i++;
                                    }
                                }
                            }
                        }
                    }
                }
            }

            if($i){
                $output['status'] = true;    
            } else{
                http_response_code(404);
                $output['status'] = false;
                $output['message'] = "No order found";
            }
        } else{
            http_response_code(404);
            $output['status'] = false;
            $output['message'] = "No order found";
        }
    } else{
        http_response_code(400);
        $output['status'] = false;
        $output['message'] = "Bad Request";
    }

    echo json_encode($output);
?>
    