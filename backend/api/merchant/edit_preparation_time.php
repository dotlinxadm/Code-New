<?php
    include("importer.php");

    if(!empty($data->prep_time) && !empty($data->user_id)){
        $prep_time = $data->prep_time;
        $user_id = $data->user_id;

        $sql = "SELECT * FROM shop WHERE login_id='$user_id'";
        $result = $conn->query($sql);
        if($result->num_rows > 0){
            $sql = "UPDATE shop SET preparation_time='$prep_time' WHERE login_id='$user_id'";
            if($conn->query($sql) === TRUE){
                http_response_code(200);
                $output['status'] = true;
                $output['message'] = 'Preparation Time successfully Updated';
            }
        } else{
            http_response_code(404);
            $output['status'] = false;
            $output['message'] = 'No user_id found';
        }
    } else{
        http_response_code(400);
        $output['status'] = false;
        $output['message'] = 'Bad Request';
    }
    echo json_encode($output);
?>