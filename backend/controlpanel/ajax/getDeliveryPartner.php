<?php
    include('../include/connection.php');
    include('../../api/fcm.php');
    ini_set('display_errors','off');
    
    if(!empty($_POST['delivery_partner_id'])){
        $delivery_partner_id = $_POST['delivery_partner_id'];
        $status = 0;

        $sql = "SELECT * FROM delivery_partner WHERE delivery_partner_id='$delivery_partner_id'";
        $result = $conn->query($sql);
        $row = $result->fetch_assoc();

        $out['name'] =  ucfirst($row['delivery_partner_name'])."'s Location";
        $out['lat'] =  $row['delivery_partner_latitude'];
        $out['lon'] =  $row['delivery_partner_longitude'];

        echo json_encode($out);
    }
?>