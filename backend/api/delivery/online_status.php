<?php
    include("importer.php");

    if(!empty($data->user_id)){
        $user_id = $data->user_id;
        $status = $data->status;
        $latitude = $data->latitude;
        $longitude = $data->longitude;

        $sql = "SELECT * FROM delivery_partner WHERE login_id='$user_id'";
        $result = $conn->query($sql);
        if($result->num_rows > 0){
            $sql = "UPDATE delivery_partner SET delivery_partner_online_status='$status' WHERE login_id='$user_id'";
            if($conn->query($sql) === TRUE){

                $sql = "INSERT INTO online_status_history (delivery_partner_id,status,latitude,longitude,date,time) VALUES ('$user_id','$status','$longitude','$longitude','$today','$nowTime')";
                if($conn->query($sql)==TRUE)
                {
                    http_response_code(200);
                    $output['status'] = 'success';
                    $output['message'] = 'Ok';    
                }
            }
        } else{
            http_response_code(403);
            $output['status'] = 'fail';
            $output['message'] = 'User not registered';
        }
    } else{
        http_response_code(400);
        $output['status'] = 'fail';
        $output['message'] = 'Bad Request';
    }

    echo json_encode($output);
?>