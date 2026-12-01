<?php
    include("importer.php");

    if(!empty($data->mobile_number) && !empty($data->fcm_token) && !empty($data->password) && !empty($data->name) && !empty($data->email) && !empty($data->city_id)){
        $name = $data->name;
        $phone = $data->mobile_number;
        $password = $data->password;
        $city_id = $data->city_id;
        $fcm = $data->fcm_token;
        $email = $data->email;

        $sql = "SELECT * FROM login WHERE login_phone_number='$phone'";
        $result = $conn->query($sql);
        if($result->num_rows == 0){
            $date = date('Y-m-d');

            $passwordResponce = json_decode(generatePass($conn,$password));

            $NewPass = $passwordResponce->password;
            $cipher = $passwordResponce->cipher;

            $sql = "INSERT INTO login (login_name,password,cipher,login_phone_number,control,city_id) VALUES ('$name','$NewPass','$cipher','$phone','3','$city_id')";
            if($conn->query($sql) === TRUE){
                $sql = "SELECT * FROM login ORDER BY login_id DESC LIMIT 1";
                $result = $conn->query($sql);
                $row = $result->fetch_assoc();

                $login_id = $row['login_id'];

                $sql = "INSERT INTO delivery_partner (login_id,fcm_key,delivery_partner_email,city_id) VALUES ('$login_id','$fcm','$email','$city_id')";
                if($conn->query($sql)==TRUE){
                    http_response_code(200);
                    $output['status'] = 'success';
                    $output['message'] = 'User successfully SignedUp';
                    $output['login_id'] = (int)$login_id;
                }
            }
        } else{
            http_response_code(403);
            $output['status'] = 'fail';
            $output['message'] = 'Mobile number already registered';
        }
    } else{
        http_response_code(400);
        $output['status'] = 'fail';
        $output['message'] = 'Bad Request';
    }

    echo json_encode($output);
?>