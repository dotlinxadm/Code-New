<?php
    include('include/connection.php');
    // include("../api/onesignalUser.php");
    date_default_timezone_set("Asia/Dubai");

    $time = date("H:i:s");
    $date = date('Y-m-d');
    $order_id = $_REQUEST['id'];
    $page = $_REQUEST['page'];

    $sql1 = "SELECT user_name FROM user WHERE user_id='$user_id'";
    $result1 = $conn->query($sql1);
    $row1 = $result1->fetch_assoc();

    $user_name = $row1['user_name'];

    // $title = 'Hi '.$user_name;
    // $res = sendnotificationToUser($user_id, $title, "Your order has been delivered", '', $order_id, 6, '', 1);

    $sql7 = "UPDATE orders SET order_status='6',delivery_date='$date',delivery_time='$time' WHERE order_id='$order_id'";
    if($conn->query($sql7)==TRUE){
        header("Location: $page.php?msg=updated!");
    }
?>