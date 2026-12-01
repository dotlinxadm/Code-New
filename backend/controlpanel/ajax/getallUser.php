<?php
    include('../include/connection.php');
    include('../../api/fcm.php');
    ini_set('display_errors','on');

    $usrs = array();
    $sql = "SELECT user_id,user_name,user_fcm_token,area_id FROM user";
    $result = $conn->query($sql);
    $i = 0;
    while($row = $result->fetch_assoc()){

        $area_id = $row['area_id'];

        $sql1 = "SELECT city_id FROM login WHERE login_id='$area_id'";
        $result1 = $conn->query($sql1);
        $row1 = $result1->fetch_assoc();

        $usrs['USERS'][$i]['user_id'] = $row['user_id'];
        $usrs['USERS'][$i]['user_name'] = $row['user_name'];
        $usrs['USERS'][$i]['user_fcm_token'] = $row['user_fcm_token'];
        $usrs['USERS'][$i]['area_id'] = $row['area_id'];
        $usrs['USERS'][$i]['city_id'] = $row1['city_id'];
        
        $i++;
    }

    $json = json_encode($usrs);
    echo $json;
?>