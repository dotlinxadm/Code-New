<?php
    include("importer.php");

    if(!empty($data->mobile_number)){
        $mobile_number = $data->mobile_number;

        $sql = "SELECT * FROM login WHERE login_phone_number='$mobile_number' AND control=2";
        $result = $conn->query($sql);
        if($result->num_rows > 0){
            $row = $result->fetch_assoc();

            http_response_code(200);
            $output['status'] = true;
            $output['message'] = 'Ok';
            $output['user_id'] = (int)$row['login_id'];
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