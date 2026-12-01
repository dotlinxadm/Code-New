<?php
    include('../include/connection.php');
    include('../../api/fcm.php');
    ini_set('display_errors','off');

    $out = array();

    if(!empty($_POST['notification_id']) && !empty($_POST['user_fcm_token'])){
        $sql = "SELECT fcm_key FROM app_control";
        $result = $conn->query($sql);
        $row = $result->fetch_assoc();

        $serverKey = $row['fcm_key'];

        $user_id = $_POST['user_id'];
        $user_fcm_token = $_POST['user_fcm_token'];
        $user_name = $_POST['user_name'];
        $notification_id = $_POST['notification_id'];

        $sql = "SELECT * FROM notification WHERE notification_id='$notification_id'";
        $result = $conn->query($sql);
        $row = $result->fetch_assoc();

        $notification_title = $row['title'];
        $notification_image = $row['image'];
        $message = $row['message'];
        $shop_id = $row['shop_id'];
        $category = $row['category_id'];
        $combo = $row['combo_id'];
        $coupon_id = $row['coupon_id'];
        $linkUrl = $row['linkUrl'];
        $type = $row['type'];

        $notificationData['title'] = $notification_title;
        $notificationData['body'] = $message;
        $notificationData['type'] = $type;
        $notificationData['shop_id'] = $shop_id;
        $notificationData['coupon_id'] = $coupon_id;
        $notificationData['combo_id'] = $combo;
        $notificationData['linkURL'] = $linkUrl;

        $responce = json_decode(send_fcm($conn,$user_fcm_token,$notificationData));

        if($responce->success){
            $out['status'] = true;
        } else{
            $out['status'] = false;
            $out['message'] = $responce->results[0]->error;
        }
    } else{
        $out['status'] = false;
    }

    echo json_encode($out);
?>

