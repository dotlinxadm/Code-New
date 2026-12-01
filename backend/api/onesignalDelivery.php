<?php
    function sendnotification($to, $title, $msg, $img, $order_id, $order_status, $linkURL, $type){
        $to = (string)$to;

        $content = array(
            "en" => $msg
        );

        $headings = array(
            "en" => $title
        );
        
        $ios_img = array(
            "id1" => $img
        );

        $fields = array(
            'app_id' => '',
            "headings" => $headings,
            'include_external_user_ids' => array($to),
            "channel_for_external_user_ids" => "push",
            'contents' => $content,
            'android_sound' =>'notification',
            "big_picture" => $img,
            'large_icon' => "https://shepto.techboys.tech/controlpanel/assets/img/favicon.png",
            'content_available' => true,
            "ios_attachments" => $ios_img,
            "priority" => 10,
            "data" => (object)array("order_id"=> $order_id,"order_status"=>$order_status, "linkURL"=> $linkURL, "type"=>$type),
            "notification" => (object)array("order_id"=> $order_id,"order_status"=>$order_status, "linkURL"=> $linkURL, "type"=>$type)
        );

        $headers = array(
            'Authorization: Basic ',
            'Content-Type: application/json; charset=utf-8'
        );

        $ch = curl_init();

        curl_setopt($ch, CURLOPT_URL, 'https://onesignal.com/api/v1/notifications');
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
        curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($fields));

        $result = curl_exec($ch);
        curl_close($ch);

        return $result;
    }

    function sendReadyNotification($to, $title, $msg, $img, $order_id, $order_status, $linkURL, $type){
        $to = (string)$to;

        $content = array(
            "en" => $msg
        );

        $headings = array(
            "en" => $title
        );
        
        $ios_img = array(
            "id1" => $img
        );

        $fields = array(
            'app_id' => '',
            "headings" => $headings,
            'include_external_user_ids' => array($to),
            "channel_for_external_user_ids" => "push",
            'contents' => $content,
            'android_sound' =>'notification',
            "big_picture" => $img,
            'large_icon' => "https://shepto.techboys.tech/controlpanel/assets/img/favicon.png",
            'content_available' => true,
            "ios_attachments" => $ios_img,
            "priority" => 10,
            "data" => (object)array("order_id"=> $order_id,"order_status"=>$order_status, "linkURL"=> $linkURL, "type"=>$type),
            "notification" => (object)array("order_id"=> $order_id,"order_status"=>$order_status, "linkURL"=> $linkURL, "type"=>$type)
        );

        $headers = array(
            'Authorization: Basic ',
            'Content-Type: application/json; charset=utf-8'
        );

        $ch = curl_init();

        curl_setopt($ch, CURLOPT_URL, 'https://onesignal.com/api/v1/notifications');
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
        curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($fields));

        $result = curl_exec($ch);
        curl_close($ch);

        return $result;
    }

?>