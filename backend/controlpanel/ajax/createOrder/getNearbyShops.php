<?php
    include('../../include/connection.php');
    include('../../../api/distance_calculator.php');
    include('../../../api/worker/home_page_shop.php');
    date_default_timezone_set("Asia/Dubai");

	$output = array();

    header("content-type: appication/json");

    if(isset($_POST['latitude']) && isset($_POST['longitude'])){
		$latitude = $_POST["latitude"];
		$longitude = $_POST["longitude"];
        $currentTime = strtotime(date('h:i A'));

        if(!empty($latitude) && !empty($longitude)){
            $nearby_shops = array();
    
            $sql = "SELECT login_id FROM login WHERE control='2' AND login_status='1'";
            $result = $conn->query($sql);
            if($result->num_rows > 0) {
                $i = 0;

                while($row = $result->fetch_assoc()){
                    $login_id = $row['login_id'];
    
                    $sql1 = "SELECT open_time,close_time,login_id,latitude,longitude,city_id,area_id,serviceable_range FROM shop WHERE login_id='$login_id' AND service_id=1 AND shop_status = 1 AND deactivate_status=0";
                    $result1 = $conn->query($sql1);
                    if($result1->num_rows > 0){
                        $row1 = $result1->fetch_assoc();
    
                        $openTime = strtotime($row1['open_time']);
                        $closeTime = strtotime($row1['close_time']);
    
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
    
                        if($area_status == 1 && $city_status == 1)
                        {
    
                            if(($openTime <= $currentTime) && ($closeTime >= $currentTime)){
                                $km = round(getDistance($shop_latitude,$shop_longitude,$latitude,$longitude),2);
    
                                if($km <= $row1['serviceable_range']){
                                    $nearby_shops[$login_id] = $km;
                                }
                            }
                        }
                    }
                }
    
                asort($nearby_shops);
    
                foreach ($nearby_shops as $login_id => $km) {
                    $output['shopsData'][$i] = getShopHomePage($conn,$login_id,0,$km,'controlpanel');
                    $i++;
                }

                
                if($i > 0){
                    $output['status'] = true;
                    $output['message'] = "Success";
                } else{
                    $output['status'] = false;
                    $output['message'] = "No nearby shop found";
                }
            }else{
                $output['status'] = false;
                $output['message'] = "No shop found";
            }
        } else{
            $output['status'] = false;
            $output['message'] = "Bad Request";
        }
	} else{
        $output['status'] = false;
        $output['message'] = "Lat, Long not send";
    }

	echo json_encode($output);
?>