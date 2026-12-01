<?php
    include('include/connection.php');
    include("../api/onesignalUser.php");
    date_default_timezone_set("Asia/Dubai"); 

    $time = date("H:i:s");
    
    $order_id = $_REQUEST['id'];
    $page = $_REQUEST['page'];

    $sql = "SELECT * FROM orders WHERE order_id='$order_id'";
    $result = $conn->query($sql);
    $row = $result->fetch_assoc();

    $user_id = $row['user_id'];

    $sql5 = "SELECT * FROM login WHERE login_id='$user_id'";
    $result5 = $conn->query($sql5);
    $row5 = $result5->fetch_assoc();

    $user_name = $row5['login_name'];
    $fcm_key = $row5['fcm_key'];

    $title = 'Hi '.$user_name;
    $res = sendnotificationToUser($user_id, $title, "Your order has been pickedup", '', $order_id, '7', '', 1);

    $sql = "UPDATE orders SET order_status='7',pickup_time='$time' WHERE order_id='$order_id'";
    if($conn->query($sql)==TRUE){
        header("Location: $page.php?msg=Order Pickedup");
    }
?>