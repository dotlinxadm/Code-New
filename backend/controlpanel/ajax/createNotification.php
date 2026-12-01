<?php
    include('../include/connection.php');

    $out = array();

    if(!empty($_POST['notification_title']) && !empty($_POST['notification_type'])){
        $notification_title = $_POST['notification_title'];
        $notification_image = $_POST['notification_image'];
        $message = $_POST['message'];
        $notification_type = $_POST['notification_type'];
        $promotion_type = $_POST['promotion_type'];
        $type = $_POST['type'];
        $linkUrl = $_POST['linkUrl'];
        $city_id = $_POST['city_id'];

        $shop_id = $_POST['shop_id'] ? $_POST['shop_id'] : 0;
        $combo = $_POST['combo'] ? $_POST['combo'] : 0;
        $category = $_POST['category'] ? $_POST['category'] : 0;
        $coupon_id = $_POST['coupon_id'] ? $_POST['coupon_id'] : 0;

        $sql = "INSERT INTO notification (title,image,message,notification_type,promotion_type,shop_id,category_id,combo_id,coupon_id,linkUrl,type,city_id) VALUES ('$notification_title','$notification_image','$message','$notification_type','$promotion_type','$shop_id','$category','$combo','$coupon_id','$linkUrl','$type','$city_id')";
        if($conn->query($sql) === TRUE){
            $sql = "SELECT * FROM notification ORDER BY notification_id DESC LIMIT 1";
            $result = $conn->query($sql);
            $row = $result->fetch_assoc();

            $notification_id = $row['notification_id'];

            $out['status'] = true;
            $out['notification_id'] = $notification_id;
        } else{
            $out['status'] = false;
            $out['qi'] = $sql;
        }
    }

    echo json_encode($out);
?>