<?php
    include("importer.php");

    if(!empty($data->user_id) && !empty($data->latitude) && !empty($data->longitude)){
        $user_id = $data->user_id;
        $latitude = $data->latitude;
        $longitude = $data->longitude;

        $sql = "SELECT * FROM delivery_partner WHERE login_id='$user_id'";
        $result = $conn->query($sql);
        if($result->num_rows > 0){
            $sql = "UPDATE delivery_partner SET delivery_partner_latitude='$latitude',delivery_partner_longitude='$longitude' WHERE login_id='$user_id'";
            if($conn->query($sql) === TRUE){
                http_response_code(200);
                $output['status'] = 'success';
                $output['message'] = 'Ok';
            }
        } else{
            http_response_code(403);
            $output['status'] = 'fail';
            $output['message'] = 'Invalid user id';
        }
    } else{
        http_response_code(400);
        $output['status'] = 'fail';
        $output['message'] = 'Bad Request';
    }

    echo json_encode($output);
?>