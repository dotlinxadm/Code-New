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
    $output = array();
    if(!empty($data->pickup_latitude) && !empty($data->pickup_longitude)){
        $user_id = $data->user_id;
        $pickup_latitude = $data->pickup_latitude;
        $pickup_longitude = $data->pickup_longitude;
        $trip_type = $data->trip_type; // 0 -> one time, 1 -> round trip
        $delivery_location_count = count($data->delivery_location);
        
        $sql = "SELECT * FROM app_control";
        $result = $conn->query($sql);
        $row = $result->fetch_assoc();

        $pick_delivery_charge = $row['pick_delivery_charge'];
        $upto_km = $row['upto_km'];
        $extra_charge = $row['extra_charge'];
        $task_amount = $row['task_amount'];

        $i = 0;
        foreach($data->delivery_location as $delivery_location){
            $location_id = $delivery_location->location_id;
            $latitude = $delivery_location->latitude;
            $longitude = $delivery_location->longitude;

            $distance = getDistance($latitude,$longitude,$pickup_latitude,$pickup_longitude);
        
            $map[$i++] = $distance;
        }
        asort($map);

        $i = $total_distance = $near_latitude = $near_longitude = 0;
        $tour = array();
        foreach($map as $index => $distance){
            $index = $index;
            $distance = $distance;

            $location_id = $data->delivery_location[$index]->location_id;
            $latitude = $data->delivery_location[$index]->latitude;
            $longitude = $data->delivery_location[$index]->longitude;

            if($i == 0){
                $distance = getDistance($latitude,$longitude,$pickup_latitude,$pickup_longitude);
                array_push($tour, $index);
                $near_latitude = $latitude;
                $near_longitude = $longitude;
            }else{
                $map2 = array();
                for ($j=0; $j < $delivery_location_count; $j++) { 
                    if(!in_array($j, $tour)){
                        $location_id = $data->delivery_location[$j]->location_id;
                        $latitude = $data->delivery_location[$j]->latitude;
                        $longitude = $data->delivery_location[$j]->longitude;

                        $distance2 = getDistance($latitude,$longitude,$near_latitude,$near_longitude);
                        $map2[$j] = $distance2;
                    }
                }
                asort($map2);
                foreach ($map2 as $key => $value) {
                    $near_latitude = $data->delivery_location[$key]->latitude;
                    $near_longitude = $data->delivery_location[$key]->longitude;
                    array_push($tour, $key);
                    break;
                }
            }
            $i++;
        }
        $tour_count = count($tour);
        $total_distance = $j = 0;
        for ($i=0; $i < $tour_count; $i++) { 
            $index = $tour[$i];

            $location_id = $data->delivery_location[$index]->location_id;
            $latitude = $data->delivery_location[$index]->latitude;
            $longitude = $data->delivery_location[$index]->longitude;

            if($i == 0){
                $distance = round(getDistance($latitude,$longitude,$pickup_latitude,$pickup_longitude), 2);
            }else{
                $distance = round(getDistance($latitude,$longitude,$near_latitude,$near_longitude), 2);
            }

            $total_distance += $distance;

            if($distance < $upto_km){
                $delivery_charge = $pick_delivery_charge;
            }else{
                $extra_km = $distance - $upto_km;
                $my_extra_charge = $extra_km * $extra_charge;
                $delivery_charge = $pick_delivery_charge + $my_extra_charge;
            }

            $output['responseData'][$i]['location_id'] = $location_id;
            $output['responseData'][$i]['distance'] = $distance;
            $output['responseData'][$i]['delivery_charge'] = $delivery_charge;

            $near_latitude = $latitude;
            $near_longitude = $longitude;
        }

        if($trip_type){
            $distance = round(getDistance($near_latitude,$near_longitude,$pickup_latitude,$pickup_longitude), 2);

            $total_distance += $distance;

            if($distance < $upto_km){
                $delivery_charge = $pick_delivery_charge;
            }else{
                $extra_km = $distance - $upto_km;
                $my_extra_charge = $extra_km * $extra_charge;
                $delivery_charge = $pick_delivery_charge + $my_extra_charge;

                $output['responseData'][$i]['location_id'] = $location_id;
                $output['responseData'][$i]['distance'] = $distance;
                $output['responseData'][$i]['delivery_charge'] = $delivery_charge;
            }
        }

        if($total_distance < $upto_km){
            $total_delivery_charge = $pick_delivery_charge;
        }else{
            $extra_km = $total_distance - $upto_km;
            $my_extra_charge = $extra_km * $extra_charge;
            $total_delivery_charge = $pick_delivery_charge + $my_extra_charge;
        }

        $output['total_distance'] = (int)$total_distance;
        $output['total_delivery_charge'] = (int)$total_delivery_charge;
        $output['total_task_charge'] = (int)$delivery_location_count * $task_amount;

    }
    echo json_encode($output);
?>