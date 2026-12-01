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

    if(!empty($data->shop_id)){
        $shop_id = $data->shop_id;
        $delivery_type = $data->delivery_type;
        $latitude = $data->latitude;
        $longitude = $data->longitude;
        $productList = $data->products;
        $comboList = $data->combos;

        $sql3 = "SELECT wallet FROM user WHERE user_id='$user_id'";
        $result3 = $conn->query($sql3);
        $row3 = $result3->fetch_assoc();
        
        $sql = "SELECT * FROM shop WHERE login_id='$shop_id'";
        $result = $conn->query($sql);
        if($result->num_rows > 0){
            $row = $result->fetch_assoc();

            $packing_charge = 0;

            if($row['product_packing_check']){
                foreach($productList as $singleProduct){
                    $productId = $singleProduct->product_id;
                    $quantity = $singleProduct->quantity;

                    $sql1 = "SELECT * FROM product WHERE product_id = $productId";
                    $result1 = $conn->query($sql1);
                    $row1 = $result1->fetch_assoc();

                    $packing_charge += ($row1['packing_charge'] * $quantity);
                }
                foreach($comboList as $singleCombo){
                    $comboId = $singleCombo->combo_id;
                    $quantity = $singleCombo->quantity;

                    $sql1 = "SELECT * FROM combos WHERE combo_id = $comboId";
                    $result1 = $conn->query($sql1);
                    $row1 = $result1->fetch_assoc();

                    $packing_charge += ($row1['packing_charge'] * $quantity);
                }
            } else{
                $packing_charge = $row['packing_charge'];
            }
            $tax = $row['tax'];

            $shop_latitude = $row['latitude'];
            $shop_longitude = $row['longitude'];
            // $delivery_charge = $row['delivery_charge'];
            // $increment = $row['increment'];
            // $minimum_distance = $row['minimum_distance'];
            $serviceable_range = $row['serviceable_range'];
            $minimum_order = $row['minimum_order'];
            $city_id = $row['city_id'];
            $area_id = $row['area_id'];

            $sql2 = "SELECT * FROM area WHERE login_id = $area_id";
            $result2 = $conn->query($sql2);
            $areaTable = $result2->fetch_assoc();

            $delivery_charge = $areaTable['delivery_charge'];
            $increment = $areaTable['increment'];
            $minimum_distance = $areaTable['minimum_distance'];

            $sql1 = "SELECT * FROM app_control";
            $result1 = $conn->query($sql1);
            $row1 = $result1->fetch_assoc();

            $maximum_distance = $row1['maximum_distance'];

            $sql2 = "SELECT * FROM peak_charge WHERE login_id = $area_id AND status = 1";
            $result2 = $conn->query($sql2);
            $row2 = $result2->fetch_assoc();

            $peakCharge = $row2['charge'];
            $peakChargeComment = $row2['comment'];

            $sql2 = "SELECT * FROM surge_charge WHERE login_id = $area_id AND status = 1";
            $result2 = $conn->query($sql2);
            $row2 = $result2->fetch_assoc();

            $surgeCharge = $row2['charge'];
            $surgeChargeComment = $row2['comment'];

            if($delivery_type){
                $output['tax'] = (int)$tax;
                $output['minimum_order'] = (int)$minimum_order;
                $output['packing_charge'] = (int)$packing_charge;
                $output['peak_charge'] = (int)$peakCharge;
                $output['peak_commend'] = $peakChargeComment;
                $output['surge_charge'] = (int)$surgeCharge;
                $output['surge_commend'] = $surgeChargeComment;
                $output['status'] = true;
            } else{
                $distance = getDistance($latitude,$longitude,$shop_latitude,$shop_longitude);

                if($distance <= $serviceable_range){
                    if($distance <= $minimum_distance){
                        $output['delivery_charge'] = (int)$delivery_charge;
                    } else{
                        $extra_distance = $distance - $minimum_distance;
                        $delivery_charge = round(($extra_distance * $increment) + $delivery_charge);
                        $output['delivery_charge'] = (int)$delivery_charge;
                    }
                    $output['tax'] = (int)$tax;
                    $output['minimum_order'] = (int)$minimum_order;
                    $output['packing_charge'] = (int)$packing_charge;
                    $output['peak_charge'] = (int)$peakCharge;
                    $output['peak_commend'] = $peakChargeComment;
                    $output['surge_charge'] = (int)$surgeCharge;
                    $output['surge_commend'] = $surgeChargeComment;
                    $output['wallet_amount'] = $row3['wallet'];

                    $output['status'] = true;
                } else{
                    http_response_code(403);
                    $output['status'] = false;
                    $output['distance'] = $distance;
                    $output['allowed_distance'] = $serviceable_range;
                }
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