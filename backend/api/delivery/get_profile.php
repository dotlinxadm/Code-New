<?php
    include("importer.php");

    if(!empty($data->user_id)){
        $user_id = $data->user_id;

        $sql = "SELECT * FROM delivery_partner WHERE login_id='$user_id'";
        $result = $conn->query($sql);
        if($result->num_rows > 0){
            $row = $result->fetch_assoc();

            $sql1 = "SELECT * FROM login WHERE login_id='$user_id'";
            $result1 = $conn->query($sql1);
            $row1 = $result1->fetch_assoc();
            
            $output['responseData']['user_id'] = $user_id;
            $output['responseData']['referral_name'] = $row['referral_name'];
            $output['responseData']['referral_mobile'] = $row['referral_mobile'];
            $output['responseData']['referral_address'] = $row['referral_address'];
            $output['responseData']['permanent_address'] = $row['permanent_address'];
            $output['responseData']['driving_license'] = $row['driving_license'];
            $output['responseData']['name'] = $row1['login_name'];
            $output['responseData']['phone'] = $row1['login_phone_number'];
            $output['responseData']['latitude'] = $row['delivery_partner_latitude'];
            $output['responseData']['longitude'] = $row['delivery_partner_longitude'];
            $output['responseData']['image'] = 'https://shepto.techboys.tech/controlpanel/'.$row['delivery_partner_image'];
            $output['responseData']['address'] = $row['delivery_partner_address'];
            $output['responseData']['alternate_mobile'] = $row['delivery_partner_alternate_mobile'];
            $output['responseData']['blood_group'] = $row['delivery_partner_blood_group'];
            $output['responseData']['date_of_birth'] = $row['delivery_partner_date_of_birth'];
            $output['responseData']['email'] = $row['delivery_partner_email'];
            $output['responseData']['gender'] = $row['delivery_partner_gender'];
            $output['responseData']['vehicle_name'] = $row['delivery_partner_vehicle_name'];
            $output['responseData']['delivery_partner_status'] = (int)$row['delivery_partner_status'];
            $output['responseData']['vehicle_number'] = $row['delivery_partner_vehicle_number'];
            $output['responseData']['online_status'] = (int)$row['delivery_partner_online_status'];
            $output['status'] = 'success';
            $output['message'] = 'Ok';
        } else{
            http_response_code(403);
            $output['status'] = 'fail';
            $output['message'] = 'User not registered';
        }
    } else{
        http_response_code(400);
        $output['status'] = 'fail';
        $output['message'] = 'Bad Request';
    }

    echo json_encode($output);
?>