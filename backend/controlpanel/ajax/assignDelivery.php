<?php
    include('../include/connection.php');
    include('../../api/fcm.php');
    ini_set('display_errors','off');
    date_default_timezone_set("Asia/Dubai");

    $time = date("H:i:s");

    if(isset($_POST['order_id'])){
        $order_id = $_POST['order_id'];
        $delivery_partner_id = $_POST['delivery_partner_id'];

        $sql = "UPDATE orders SET delivery_partner_id='$delivery_partner_id',rider_assigned_time='$time' WHERE order_id='$order_id'";
        if($conn->query($sql) === TRUE){
            $sql = "SELECT * FROM orders WHERE order_id='$order_id'";
            $result = $conn->query($sql);
            $row = $result->fetch_assoc();

            $order_string = $row['order_string'];

            $sql = "SELECT * FROM delivery_partner WHERE delivery_partner_id='$delivery_partner_id'";
            $result = $conn->query($sql);
            $row = $result->fetch_assoc();

            $delivery_partner_name = ucfirst($row['delivery_partner_name']);
            $delivery_partner_fcm = $row['delivery_partner_fcm'];

            $notificationData['title'] = 'Hi '.$delivery_partner_name;
            $notificationData['body'] = 'New order has been assigned.';
            $notificationData['image'] = 'http://senthilmuruganhotel.com/dashboard/assets/img/Processing.png';
            $notificationData['type'] = 0;
            $notificationData['order_id'] = $order_id;

            $responce = json_decode(send_fcm($conn,$delivery_partner_fcm,$notificationData));
            if($responce->success == 1){
                echo $delivery_partner_name.' has been assigned to '.$order_string.'.';
            } else{
                echo $delivery_partner_name.' has been assigned to '.$order_string.'. Notification failed.';
            }
        }
    }
?>