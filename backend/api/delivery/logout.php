<?php
    include("importer.php");

    if(!empty($data->user_id)){
        $user_id = $data->user_id;

        $sql = "SELECT * FROM login WHERE login_id='$user_id'";
        $result = $conn->query($sql);
        if($result->num_rows > 0){
            $sql = "UPDATE delivery_partner SET delivery_partner_online_status='0' WHERE delivery_partner_id='$user_id'";
            $conn->query($sql);

            http_response_code(200);
            $output['user_id'] = (int)$user_id;
            $output['status'] = 'success';
            $output['message'] = 'Ok';
        } else{
            http_response_code(403);
            $output['status'] = 'fail';
            $output['message'] = 'not registered';
        }
    } else{
        http_response_code(400);
        $output['status'] = 'fail';
        $output['message'] = 'Bad Request';
    }

    echo json_encode($output);
?>