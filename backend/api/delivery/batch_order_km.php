<?php
    include("importer.php");
    $date = date('Y-m-d');
    $time = date('H:i:s');

    $output = array();
    if(!empty($data->latitude) && !empty($data->longitude)){
        $latitude = $data->latitude;
        $longitude = $data->longitude;
        $user_id = $data->user_id;
        $batch_orders_id = $data->batch_orders_id;

        // $sql = "SELECT delivery_partner_latitude,delivery_partner_longitude FROM batch_orders WHERE delivery_partner_id='$user_id' AND status=5";
        $sql = "SELECT delivery_partner_latitude,delivery_partner_longitude FROM batch_orders WHERE batch_orders_id='$batch_orders_id' AND status=5";
        $result = $conn->query($sql);
        if($result->num_rows){
            $row = $result->fetch_assoc();

            $delivery_partner_latitude = $row['delivery_partner_latitude'];
            $delivery_partner_longitude = $row['delivery_partner_longitude'];

            if(!$delivery_partner_latitude && !$delivery_partner_longitude){
                // $sql = "UPDATE batch_orders SET delivery_partner_latitude='$latitude',delivery_partner_longitude='$longitude' WHERE delivery_partner_id='$user_id' AND status=5";
                $sql = "UPDATE batch_orders SET delivery_partner_latitude='$latitude',delivery_partner_longitude='$longitude' WHERE batch_orders_id='$batch_orders_id' AND status=5";
                $conn->query($sql);
            } else{
                $km = getDistance($delivery_partner_latitude,$delivery_partner_longitude,$latitude,$longitude);

                // $sql = "UPDATE batch_orders SET delivery_partner_latitude='$latitude',delivery_partner_longitude='$longitude',total_km_travelled = total_km_travelled + $km WHERE delivery_partner_id='$user_id' AND status=5";
                $sql = "UPDATE batch_orders SET delivery_partner_latitude='$latitude',delivery_partner_longitude='$longitude',total_km_travelled = total_km_travelled + $km WHERE batch_orders_id='$batch_orders_id' AND status=5";
                $conn->query($sql);
            }
            http_response_code(200);
            $output['status'] = true;
        } else{
            http_response_code(404);
            $output['status'] = false;
        }
    } else{
        http_response_code(400);
        $output['status'] = false;
    }
    echo json_encode($output);
?>