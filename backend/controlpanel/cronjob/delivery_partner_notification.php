<?php
	// include('../include/connection.php');
	// include('../../api/distance_calculator.php');
	// include("../../api/fcm.php");
	// include("../../api/onesignalDelivery.php");
	// date_default_timezone_set("Asia/Dubai");

	// $sql = "SELECT * FROM orders WHERE delivery_notification_count!=5 AND order_status=3 AND delivery_partner_id=0";
	// $result = $conn->query($sql);
	// if($result->num_rows > 0){
	// 	while($row = $result->fetch_assoc()){

	// 		$order_id = $row['order_id'];
	// 		$partner_array = explode(',', $row['nearby_delivery_partners']);
	// 		$delivery_notification_count = $row['delivery_notification_count'];

	// 		$current_delivery_partner = $partner_array[$delivery_notification_count];

	// 		$sql2 = "SELECT * FROM delivery_partner WHERE delivery_partner_id='$current_delivery_partner'";
	// 		$result2 = $conn->query($sql2);
	// 		$row2 = $result2->fetch_assoc();

	// 		$login_id = $row2['login_id'];
	// 		$delivery_partner_online_status = $row2['delivery_partner_online_status'];

	// 		$sql3 = "SELECT * FROM login WHERE login_id='$login_id'";
	// 		$result3 = $conn->query($sql3);
	// 		$row3 = $result3->fetch_assoc();

	// 		$user_fcm_token = $row2['fcm_key'];
	// 		$delivery_partner_name = $row3['login_name'];

	// 		if($delivery_partner_online_status){
	// 			$title = 'Hi '.$delivery_partner_name;
	// 			$res = sendnotification($login_id,$title, 'New order has been placed','',$order_id, "3",'',0);
	// 		}

	// 		$sql3 = "UPDATE orders SET delivery_notification_count=delivery_notification_count + 1 WHERE order_id='$order_id'";
	// 		$conn->query($sql3);
	// 	}
	// }
?>