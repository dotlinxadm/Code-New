<?php
    include("importer.php");

    if(!empty($data->mobile_number)){
        $mobile = $data->mobile_number;

        $sql = "SELECT * FROM login WHERE login_phone_number='$mobile' AND control='3'";
        $result = $conn->query($sql);
        if($result->num_rows > 0){
            $row = $result->fetch_assoc();

            $login_id = $row['login_id'];

            $sql = "SELECT * FROM delivery_partner WHERE login_id='$login_id'";
            $result = $conn->query($sql);
            $row = $result->fetch_assoc();

            if($row['delivery_partner_status'] == 1){
                http_response_code(200);
                $output['user_id'] = (int)$login_id;
                $output['status'] = 'success';
                $output['message'] = 'Ok';
            } else{
                http_response_code(403);
                $output['status'] = 'fail';
                $output['message'] = 'Administer permission required';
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