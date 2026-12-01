<?php
    include("importer.php");

    if(!empty($data->user_id)){
        $user_id = $data->user_id;

        $sql = "SELECT * FROM shop WHERE login_id='$user_id'";
        $result = $conn->query($sql);
        if($result->num_rows > 0){
            $row = $result->fetch_assoc();
            
            http_response_code(200);
            $output['responseData']['gst'] = (int)$row['tax'];
            $output['responseData']['fssai'] = (int)$row['license'];
            $output['status'] = true;
            $output['message'] = 'Ok';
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