<?php
    include("importer.php");

    if(!empty($data->user_id)){
        $user_id = $data->user_id;

        $sql = "SELECT * FROM login WHERE login_id='$user_id'";
        $result = $conn->query($sql);
        if($result->num_rows > 0){

            $sql1 = "UPDATE login SET fcm_key='' WHERE login_id='$user_id'";
            if($conn->query($sql1) === TRUE){
                http_response_code(200);
                $output['status'] = true;
                $output['message'] = 'Ok';
            } else{
                http_response_code(500);
                $output['status'] = false;
                $output['message'] = 'Internal Server Error';
            }
        } else{
            http_response_code(404);
            $output['status'] = false;
            $output['message'] = 'No login found';
        }
    } else{
        http_response_code(400);
        $output['status'] = false;
        $output['message'] = 'Bad Request';
    }
    echo json_encode($output);
?>