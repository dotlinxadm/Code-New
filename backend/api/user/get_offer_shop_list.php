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

    if(!empty($data->latitude) && !empty($data->longitude)){
        $latitude = $data->latitude;
        $longitude = $data->longitude;

        $nearby_shops = array();

        $sql = "SELECT * FROM login WHERE control='2'";
        $result = $conn->query($sql);
        $i = 0;
        while($row = $result->fetch_assoc()){
            $login_id = $row['login_id'];
            $city_id = $row['city_id'];
            $per = 0;

            $sql1 = "SELECT * FROM shop WHERE login_id='$login_id' AND service_id=1 AND shop_status = 1 AND deactivate_status=0";
            $result1 = $conn->query($sql1);
            if($result1->num_rows > 0){
                $row1 = $result1->fetch_assoc();

                $area_id = $row1['area_id'];
                $shop_latitude = $row1['latitude'];
                $shop_longitude = $row1['longitude'];

                $city_id = $row1['city_id'];
                $area_id = $row1['area_id'];

                $sql4 = "SELECT city_status FROM city WHERE city_id='$city_id'";
                $result4 = $conn->query($sql4);
                $row4 = $result4->fetch_assoc();

                $city_status = $row4['city_status'];

                $sql4 = "SELECT area_status FROM area WHERE login_id='$area_id'";
                $result4 = $conn->query($sql4);
                $row4 = $result4->fetch_assoc();

                $area_status = $row4['area_status'];

                if($area_status == 1 && $city_status == 1){
                    $km = round(getDistance($shop_latitude,$shop_longitude,$latitude,$longitude),2);

                    if($km <= $row1['serviceable_range']){

                        $sql2 = "SELECT * FROM offer_details WHERE login_id='$login_id'";
                        $result2 = $conn->query($sql2);
                        if($result2->num_rows > 0){
                            $row2 = $result2->fetch_assoc();
                            $offer_id = $row2['offer_id'];

                            $sql3 = "SELECT * FROM offer WHERE offer_id='$offer_id'";
                            $result3 = $conn->query($sql3);
                            $row3 = $result3->fetch_assoc();

                            $first_order_limit = $row3['first_order_limit'];

                            if($first_order_limit == 0){
                                $per = 1;
                            } else{
                                $sql4 = "SELECT * FROM orders WHERE user_id='$user_id' AND order_status!='0' AND order_status!='1'";
                                $result4 = $conn->query($sql4);
                                $row4 = $result4->num_rows;

                                if($first_order_limit < $row4){
                                    $per = 1;
                                }
                            }

                            if($per == 1){
                                $nearby_shops[$login_id] = $km;
                            }

                        } else{
                            $sql2 = "SELECT * FROM offer_details WHERE city_id='$city_id' AND login_id='0'";
                            $result2 = $conn->query($sql2);
                            if($result2->num_rows > 0){
                                $row2 = $result2->fetch_assoc();
                                $offer_id = $row2['offer_id'];

                                $sql3 = "SELECT * FROM offer WHERE offer_id='$offer_id'";
                                $result3 = $conn->query($sql3);
                                $row3 = $result3->fetch_assoc();

                                $first_order_limit = $row3['first_order_limit'];

                                if($first_order_limit == 0){
                                    $per = 1;
                                } else{
                                    $sql4 = "SELECT * FROM orders WHERE user_id='$user_id' AND order_status!='0' AND order_status!='1'";
                                    $result4 = $conn->query($sql4);
                                    $row4 = $result4->num_rows;

                                    if($first_order_limit < $row4)
                                    {
                                        $per = 1;
                                    }
                                }

                                if($per == 1){
                                    $nearby_shops[$login_id] = $km;
                                }
                            }
                        }
                    }
                }
            }
        }

        asort($nearby_shops);

        foreach ($nearby_shops as $login_id => $km) {
            $output['responseData'][$i] = getShop($conn,$login_id,$user_id,$km);

            $i++;
        }

        if($i > 0){
            $output['status'] = true;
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