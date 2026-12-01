<?php
    include('../../include/connection.php');
    include('../../../api/distance_calculator.php');

	$output = array();

    header("content-type: appication/json");

    if(isset($_POST['shop_id']) && isset($_POST['latitude']) && isset($_POST['longitude'])){
		$shop_id = $_POST["shop_id"];
		$latitude = $_POST["latitude"];
		$longitude = $_POST["longitude"];
		$productList = $_POST["products"];

        $sql = "SELECT product_packing_check,packing_charge,tax,latitude,longitude,delivery_charge,increment,minimum_distance,serviceable_range,minimum_order,city_id,area_id FROM shop WHERE login_id='$shop_id'";
        $result = $conn->query($sql);
        if($result->num_rows > 0){
            $row = $result->fetch_assoc();

            $packing_charge = 0;

            if($row['product_packing_check']){
                for($i=0;$i<count($productList);$i++){
                    $productId = $productList[$i]['product_id'];
                    $quantity = $productList[$i]['quantity'];

                    $sql1 = "SELECT packing_charge FROM product WHERE product_id = $productId";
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

            $sql2 = "SELECT delivery_charge,increment,minimum_distance FROM area WHERE login_id = $area_id";
            $result2 = $conn->query($sql2);
            $areaTable = $result2->fetch_assoc();

            $delivery_charge = $areaTable['delivery_charge'];
            $increment = $areaTable['increment'];
            $minimum_distance = $areaTable['minimum_distance'];

            $sql1 = "SELECT maximum_distance FROM app_control";
            $result1 = $conn->query($sql1);
            $row1 = $result1->fetch_assoc();

            $maximum_distance = $row1['maximum_distance'];

            $sql2 = "SELECT charge,comment FROM peak_charge WHERE login_id = $area_id AND status = 1";
            $result2 = $conn->query($sql2);
            $row2 = $result2->fetch_assoc();

            $peakCharge = $row2['charge'];
            $peakChargeComment = $row2['comment'];

            $sql2 = "SELECT charge,comment FROM surge_charge WHERE login_id = $area_id AND status = 1";
            $result2 = $conn->query($sql2);
            $row2 = $result2->fetch_assoc();

            $surgeCharge = $row2['charge'];
            $surgeChargeComment = $row2['comment'];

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

                $output['status'] = true;
                $output['message'] = 'Success';
            } else{
                $output['status'] = false;
                $output['distance'] = $distance;
                $output['allowed_distance'] = $serviceable_range;
            }
        } else{
            $output['status'] = false;
            $output['message'] = 'Shop not found';
        }
	} else{
        $output['status'] = false;
        $output['message'] = 'Bad Request';
    }

	echo json_encode($output);
?>