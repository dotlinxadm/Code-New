<?php
	include('include/connection.php');
	include('../api/distance_calculator.php');
	include("../api/onesignalUser.php");
	date_default_timezone_set("Asia/Dubai");

	$order_id = $_REQUEST['id'];
	$time = date("H:i:s");

	$sql = "SELECT * FROM orders WHERE order_id='$order_id'";
	$result = $conn->query($sql);
	$row = $result->fetch_assoc();

	$shop_id = $row['shop_id'];
	if($row['order_type']){
		$pickup_location_latitude = $row['pickup_location_latitude'];
		$pickup_location_longitude = $row['pickup_location_longitude'];
	} else{
		$sql1 = "SELECT * FROM shop WHERE login_id='$shop_id'";
		$result1 = $conn->query($sql1);
		$row1 = $result1->fetch_assoc();

		$pickup_location_latitude = $row1['latitude'];
		$pickup_location_longitude = $row1['longitude'];
	}
	$city_id = $row['city_id'];
	$order_status = $row['order_status'];
	$user_id = $row['user_id'];
	$area_id = $row['area_id'];

	$sql1 = "SELECT * FROM delivery_partner WHERE city_id='$city_id' AND delivery_partner_online_status=1 AND delivery_partner_status=1";
	$result1 = $conn->query($sql1);
	$near_delivery_partners = array();
	$i = 0;
	while($row1 = $result1->fetch_assoc()){
		$latitude = $row1['delivery_partner_latitude'];
		$longitude = $row1['delivery_partner_longitude'];

		if($row1['zone_close']){
			if($area_id == $row1['area_id'] ){
				$km = round(getDistance($pickup_location_latitude,$pickup_location_longitude,$latitude,$longitude),2);

				$near_delivery_partners[$row1['delivery_partner_id']] = (int)$km;
			}
		} else{
			$km = round(getDistance($pickup_location_latitude,$pickup_location_longitude,$latitude,$longitude),2);

			$near_delivery_partners[$row1['delivery_partner_id']] = (int)$km;
		}

		$i++;
	}
	asort($near_delivery_partners);
	$i = 0;
	$nearby_delivery_partners='';
	foreach ($near_delivery_partners as $delivery_partner_id => $value) {
		if($i < 5){
			$nearby_delivery_partners.= $delivery_partner_id.',';
		}
		$i++;
	}

	$sql3 = "UPDATE orders SET delivery_notification_count=0,nearby_delivery_partners='$nearby_delivery_partners' WHERE order_id='$order_id'";
	if($conn->query($sql3)==TRUE){

		$sql = "UPDATE orders SET order_status='3',accepted_time='$time' WHERE order_id='$order_id'";
		if($conn->query($sql)==TRUE){

			$sql5 = "SELECT * FROM login WHERE login_id='$user_id'";
			$result5 = $conn->query($sql5);
			$row5 = $result5->fetch_assoc();

			$user_name = $row5['login_name'];
			$fcm_key = $row5['fcm_key'];

			$title = 'Hi '.$user_name;
            $res = sendnotificationToUser($user_id, $title, "Your order has been accepted", '', $order_id, '3', '', 1);

			header("Location: new-orders.php?msg=Order Accepted");
		}
	}
?>