<?php
    function getCity($conn,$city_id){
        $out = array();

        $sql = "SELECT * FROM city WHERE city_id='$city_id'";
        $result = $conn->query($sql);
        $row = $result->fetch_assoc();

        $out['city_id'] = (int)$row['city_id'];
        $out['city_name'] = $row['city_name'];
        $out['delivery_charge'] = $row['delivery_charge'];
        $out['single_shop_delivery_charge'] = $row['single_shop_delivery_charge'];
        // $out['city_status'] = (int)$row['city_status'];
        // $out['city_latitude'] = (float)$row['city_latitude'];
        // $out['city_longitude'] = (float)$row['city_longitude'];

        return $out;
    }
?>