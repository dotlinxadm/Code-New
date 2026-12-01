<?php
	include("import.php");

	if(!empty($data->latitude) && !empty($data->longitude)){
		$latitude = $data->latitude;
		$longitude = $data->longitude;

		$nearby_shops = array();

		$sql = "SELECT login_id FROM login WHERE control='2' AND login_status='1'";
		$result = $conn->query($sql);
		if($result->num_rows > 0){
			$i = 0;
			while($row = $result->fetch_assoc()){
				$login_id = $row['login_id'];

				$sql1 = "SELECT area_id,latitude,longitude,city_id,serviceable_range FROM shop WHERE login_id='$login_id' AND service_id=1 AND deal != '' AND deal IS NOT NULL";
				$result1 = $conn->query($sql1);
				if($result1->num_rows > 0){
					$row1 = $result1->fetch_assoc();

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
							$sql1 = "SELECT * FROM product WHERE login_id = $login_id AND deal_of_the_day = 1 AND product_status = 1";
							$result1 = $conn->query($sql1);
							if($result1->num_rows){
								$nearby_shops[$login_id] = $km;
							}
						}
					}
				}
			}

			asort($nearby_shops);

			foreach ($nearby_shops as $login_id => $km) {
				$sql = "SELECT deal FROM shop WHERE login_id = $login_id";
				$result = $conn->query($sql);
				$row = $result->fetch_assoc();

				$output['responseData'][$i]['shop_id'] = $login_id;
				$output['responseData'][$i]['banner'] = $row['deal'];

				$i++;
			}

			if($i > 0){
				$output['status'] = true;
			} else{
				http_response_code(404);
				$output['status'] = false;
			}
		}else{
			http_response_code(404);
			$output['status'] = false;
		}
	} else{
		http_response_code(400);
		$output['status'] = false;
	}

	echo json_encode($output);
?>