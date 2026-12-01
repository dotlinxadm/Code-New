<?php
    include("../../controlpanel/include/connection.php");
    header('Content-Type: application/json');
    include("../distance_calculator.php");

    $out = array();

    $sql2 = "SELECT * FROM login WHERE control='2'";
    $result2 = $conn->query($sql2);
    $i = $service_status = 0;
    while($row2 = $result2->fetch_assoc()){
        $login_id = $row2['login_id'];

        $sql = "SELECT * FROM shop WHERE login_id='$login_id' AND service_id=1";
        $result = $conn->query($sql);
        if($result->num_rows > 0){
            $row = $result->fetch_assoc();

            $area_id = $row['area_id'];
            $shop_latitude = $row['latitude'];
            $shop_longitude = $row['longitude'];

            $km = round(getDistance($shop_latitude,$shop_longitude,'11.029550690460868','76.94184746593237'),2);

            if($km <= $row['serviceable_range']){
                echo $row['city_id'];
            } else{
                $out['g'][$i]['login'] = $login_id;
                $out['g'][$i]['km'] = $km;
                $i++;
            }
        }

    }

    // echo json_encode($out);
?>