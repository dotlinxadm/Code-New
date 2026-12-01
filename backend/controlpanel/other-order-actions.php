<?php
    include('include/connection.php');
    date_default_timezone_set("Asia/Dubai");

    $date = date('Y-m-d');
    $time = date("H:i:s");

    if(isset($_POST['accept'])){
        $order_id = $_POST['order_id'];
        $page = $_POST['page'];

        $sql = "SELECT user_id FROM other_orders WHERE order_id='$order_id'";
        $result = $conn->query($sql);
        $row = $result->fetch_assoc();

        $user_id = $row['user_id'];

        $sql5 = "SELECT * FROM user WHERE user_id='$user_id'";
        $result5 = $conn->query($sql5);
        $row5 = $result5->fetch_assoc();

        $user_name = $row5['user_name'];

        $title = 'Hi '.$user_name;

        $sql = "UPDATE other_orders SET order_status='3',accepted_time='$time' WHERE order_id='$order_id'";
        if($conn->query($sql)==TRUE){
            header("Location: $page.php?msg=Order Accepted");
        }
    }

    if(isset($_POST['pickup'])){
        $order_id = $_POST['order_id'];
        $page = $_POST['page'];

        $sql = "SELECT user_id FROM other_orders WHERE order_id='$order_id'";
        $result = $conn->query($sql);
        $row = $result->fetch_assoc();

        $user_id = $row['user_id'];

        $sql5 = "SELECT * FROM user WHERE user_id='$user_id'";
        $result5 = $conn->query($sql5);
        $row5 = $result5->fetch_assoc();

        $user_name = $row5['user_name'];

        $title = 'Hi '.$user_name;

        $sql = "UPDATE other_orders SET order_status='5',pickup_time='$time' WHERE order_id='$order_id'";
        if($conn->query($sql)==TRUE){
            header("Location: $page.php?msg=Order Pickedup");
        }
    }

    if(isset($_POST['deliver'])){
        $order_id = $_POST['order_id'];
        $page = $_POST['page'];

        $sql = "SELECT user_id FROM other_orders WHERE order_id='$order_id'";
        $result = $conn->query($sql);
        $row = $result->fetch_assoc();

        $user_id = $row['user_id'];

        $sql5 = "SELECT * FROM user WHERE user_id='$user_id'";
        $result5 = $conn->query($sql5);
        $row5 = $result5->fetch_assoc();

        $user_name = $row5['user_name'];

        $title = 'Hi '.$user_name;

        $sql = "UPDATE other_orders SET order_status='6',delivery_time='$time' WHERE order_id='$order_id'";
        if($conn->query($sql)==TRUE){
            header("Location: $page.php?msg=Order Delivered");
        }
    }

    if(isset($_POST['cancel'])){
        $order_id = $_POST['order_id'];
        $page = $_POST['page'];

        $sql = "SELECT user_id FROM other_orders WHERE order_id='$order_id'";
        $result = $conn->query($sql);
        $row = $result->fetch_assoc();

        $user_id = $row['user_id'];

        $sql5 = "SELECT * FROM user WHERE user_id='$user_id'";
        $result5 = $conn->query($sql5);
        $row5 = $result5->fetch_assoc();

        $user_name = $row5['user_name'];

        $title = 'Hi '.$user_name;

        $sql = "UPDATE other_orders SET order_status='0',cancelled_time='$time' WHERE order_id='$order_id'";
        if($conn->query($sql)==TRUE){
            header("Location: $page.php?msg=Order Cancelled");
        }
    }
?>