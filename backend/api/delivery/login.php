<?php
    include("importer.php");

    if(!empty($data->mobile_number) && !empty($data->fcm_token) && !empty($data->password)){
        $phone = $data->mobile_number;
        $password = $data->password;
        $fcm = $data->fcm_token;

        $sql = "SELECT * FROM login WHERE login_phone_number='$phone' AND control='3'";
        $result = $conn->query($sql);
        if($result->num_rows > 0){
            $row = $result->fetch_assoc();
            if(checkPass($conn,$row['password'],$row['cipher'],$password)){
                $login_id = $row['login_id'];

                $sql = "UPDATE delivery_partner SET fcm_key='$fcm' WHERE login_id='$login_id'";
                if($conn->query($sql) === TRUE){
                    http_response_code(200);
                    $output['delivery_boy_id'] = (int)$row['login_id'];
                    $output['status'] = 'success';
                    $output['message'] = 'Ok';
                }
            } else{
                http_response_code(403);
                $output['status'] = 'fail';
                $output['message'] = 'Invalid Password';    
            }
        } else{
            http_response_code(403);
            $output['status'] = 'fail';
            $output['message'] = 'Mobile number not registered';
        }
    } else{
        http_response_code(400);
        $output['status'] = 'fail';
        $output['message'] = 'Bad Request';
    }

    echo json_encode($output);
?>