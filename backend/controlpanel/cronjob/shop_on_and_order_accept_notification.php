<?php
	// include('../include/connection.php');
	// include('../../api/distance_calculator.php');
	// include("../../api/fcm.php");
    // include("../../api/onesignalManager.php");
	// date_default_timezone_set("Asia/Dubai");
    // $currentTime = strtotime(date('h:i A'));
    // $today = date('Y-m-d');

    // // $sql1 = "SELECT * FROM shop WHERE login_id!=4 AND service_id=1 AND shop_status = 0";
    // $sql1 = "SELECT * FROM shop WHERE service_id=1 AND shop_status = 0 AND shop_on_notification = 0";
    // $result1 = $conn->query($sql1);
    // if($result1->num_rows > 0){
    //     while($row1 = $result1->fetch_assoc()){
    //         $openTime = strtotime($row1['open_time']);
    //         $closeTime = strtotime($row1['close_time']);
    //         $shop_status = $row1['shop_status'];
    //         $branch_id = $row1['login_id'];
    
    //         $area_id = $row1['area_id'];
    //         $shop_latitude = $row1['latitude'];
    //         $shop_longitude = $row1['longitude'];
    
    //         $city_id = $row1['city_id'];
    //         $area_id = $row1['area_id'];
    
    //         $sql2 = "SELECT login_name FROM login WHERE login_id='$branch_id'";
    //         $result2 = $conn->query($sql2);
    //         $row2 = $result2->fetch_assoc();
    
    //         $branch_name = $row2['login_name'];
    
    //         $msg = "Hi ".$branch_name;
    
    //         $sql4 = "SELECT city_status FROM city WHERE city_id='$city_id'";
    //         $result4 = $conn->query($sql4);
    //         $row4 = $result4->fetch_assoc();
    
    //         $city_status = $row4['city_status'];
    
    //         $sql4 = "SELECT area_status FROM area WHERE login_id='$area_id'";
    //         $result4 = $conn->query($sql4);
    //         $row4 = $result4->fetch_assoc();
    
    //         $area_status = $row4['area_status'];
    
    //         if($area_status == 1 && $city_status == 1){
    //             if(($currentTime > $openTime) && ($closeTime >= $currentTime)){
    //                 $res = sendnotificationToManager($branch_id, $msg, "Time to on the shop!", '', 0, 0, '', 1);

    //                 $sql5 = "UPDATE shop SET shop_on_notification=1 WHERE login_id='$branch_id'";
    //                 $conn->query($sql5);
    //             }
    //         }
    //     }
    // }

    // // $sql1 = "SELECT * FROM orders WHERE shop_id!=4 AND order_status='2' AND order_type='0' AND delivery_type!='2' AND payment_status='1' AND order_date='$today' AND order_accept_shop_notification=0 GROUP BY shop_id";
    // $sql1 = "SELECT * FROM orders WHERE order_status='2' AND order_type='0' AND delivery_type!='2' AND payment_status='1' AND order_date='$today' AND order_accept_shop_notification=0 GROUP BY shop_id";
    // $result1 = $conn->query($sql1);
    // if($result1->num_rows > 0){
    //     while($row1 = $result1->fetch_assoc()){
    //         $branch_id = $row1['shop_id'];
    //         $order_time = $row1['order_time'];
    //         $order_id = $row1['order_id'];
    //         $order_status = $row1['order_status'];
    
    //         $orderTime = strtotime(date('H:i', strtotime($order_time)));
    //         $notifyTime = strtotime(date('H:i', strtotime($order_time) + (2*60)));
    
    //         if($currentTime > $notifyTime){
    //             $sql2 = "SELECT login_name FROM login WHERE login_id='$branch_id'";
    //             $result2 = $conn->query($sql2);
    //             $row2 = $result2->fetch_assoc();
        
    //             $branch_name = $row2['login_name'];
        
    //             $msg = "Hi ".$branch_name;
        
    //             $sql3 = "UPDATE orders SET order_accept_shop_notification=1 WHERE order_id='$order_id'";
    //             if($conn->query($sql3) === TRUE){
    //                 $res = sendnotificationToManager($branch_id, $msg, "Please, accept the new order!", '', $order_id, $order_status, '', 0);
    //             }
    //         }
    //     }
    // }
?>