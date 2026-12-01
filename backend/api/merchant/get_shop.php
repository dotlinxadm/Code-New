<?php
    include("importer.php");

    if(!empty($data->user_id)){
        $login_id = $data->user_id;

        $sql = "SELECT * FROM login WHERE login_id='$login_id' AND control=2";
        $result = $conn->query($sql);
        if($result->num_rows > 0){
            $sql = "SELECT * FROM shop WHERE login_id='$login_id'";
            $result = $conn->query($sql);
            if($result->num_rows > 0){
                $row = $result->fetch_assoc();

                $shop_latitude = $row['latitude'];
                $shop_longitude = $row['longitude'];

                $km = round(getDistance($shop_latitude,$shop_longitude,$latitude,$longitude),2);

                $output['responseData'] = getShop($conn,$login_id,$user_id,$km);
                $output['status'] = true;

            } else{
                http_response_code(404);
                $output['status'] = false;
            }
        } else{
            http_response_code(404);
            $output['status'] = false;
        }
    } else{
        http_response_code(400);
        $output['status'] = false;
    }

    if(count($output)){
        echo json_encode($output);
    }
?>