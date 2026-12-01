<?php
    include("importer.php");

    if(!empty($data->user_id)){
        $user_id = $data->user_id;
        $password = $data->password;

        $sql = "SELECT * FROM login WHERE login_id='$user_id'";
        $result = $conn->query($sql);
        if($result->num_rows > 0){

            $passwordResponce = json_decode(generatePass($conn,$password));

            $NewPass = $passwordResponce->password;
            $cipher = $passwordResponce->cipher;

            $sql = "UPDATE login SET password='$NewPass',cipher='$cipher' WHERE login_id='$user_id'";
            if($conn->query($sql) === TRUE){
                http_response_code(200);
                $output['status'] = "success";
            } else{
                http_response_code(500);
                $output['status'] = "Server Error";
            }
        } else{
            http_response_code(403);
            $output['status'] = "fail";
        }
    } else{
        http_response_code(400);
        $output['status'] = "Bad request";
    }

    echo json_encode($output);
?>