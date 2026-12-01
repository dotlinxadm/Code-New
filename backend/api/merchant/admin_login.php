<?php
    include("importer.php");

    if(!empty($data->device) && !empty($data->fcm_key) && !empty($data->password)){
        $device = $data->device;
        $password = $data->password;
        $username = $data->username;
        $fcm_key = $data->fcm_key;

        $sql = "SELECT * FROM login WHERE username = '$username' AND control = 2 AND login_status = 1";
        $result = $conn->query($sql);
        if($result->num_rows > 0){
            $row = $result->fetch_assoc();

            $responce = checkPass($conn,$row['password'],$row['cipher'],$password);
            
            if($responce){
                $login_id = $row['login_id'];

                $sql = "UPDATE login SET fcm_key='$fcm_key',device_name='$device' WHERE login_id='$login_id'";
                if($conn->query($sql) === TRUE){
                    http_response_code(200);
                    $output['user_id'] = (int)$row['login_id'];
                    $output['status'] = true;
                    $output['message'] = 'Ok';
                }
            } else{
                http_response_code(403);
                $output['status'] = false;
                $output['message'] = 'Invalid Password';    
            }
        } else{
            http_response_code(403);
            $output['status'] = false;
            $output['message'] = 'User name not registered';
        }
    } else{
        http_response_code(400);
        $output['status'] = false;
        $output['message'] = 'Bad Request';
    }

    echo json_encode($output);
?>