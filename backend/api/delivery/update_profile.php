<?php
    include("importer.php");

    if(!empty($data->user_id)){
        $user_id = $data->user_id;
        $delivery_partner_name = $data->name;
        $delivery_partner_address = $data->address;
        $delivery_partner_alternate_mobile = $data->alternatemobile;
        $delivery_partner_blood_group = $data->bloodgroup;
        $delivery_partner_date_of_birth = date('Y-m-d', strtotime($data->date_of_birth));
        $delivery_partner_email = $data->email;
        $delivery_partner_gender = $data->gender;
        $delivery_partner_vehicle_name = $data->vehicle_name;
        $delivery_partner_vehicle_number = $data->vehicle_number;

        $referral_name = $data->referral_name;
        $referral_mobile = $data->referral_mobile;
        $referral_address = $data->referral_address;
        $permanent_address = $data->permanent_address;
        $driving_license = $data->driving_license;

        $delivery_partner_address = mysqli_real_escape_string($conn, $delivery_partner_address);

        $sql = "SELECT * FROM login WHERE login_id='$user_id'";
        $result = $conn->query($sql);
        if($result->num_rows > 0){
            $row = $result->fetch_assoc();
            $sql = "UPDATE delivery_partner SET referral_name='$referral_name',referral_mobile='$referral_mobile',referral_address='$referral_address',permanent_address='$permanent_address',driving_license='$driving_license',delivery_partner_name='$delivery_partner_name',delivery_partner_address='$delivery_partner_address',delivery_partner_alternate_mobile='$delivery_partner_alternate_mobile',delivery_partner_blood_group='$delivery_partner_blood_group',delivery_partner_date_of_birth='$delivery_partner_date_of_birth',delivery_partner_email='$delivery_partner_email',delivery_partner_gender='$delivery_partner_gender',delivery_partner_vehicle_name='$delivery_partner_vehicle_name',delivery_partner_vehicle_number='$delivery_partner_vehicle_number' WHERE login_id='$user_id'";
            if($conn->query($sql) === TRUE){
                $sql1 = "UPDATE login SET login_name='$delivery_partner_name',address='$delivery_partner_address' WHERE login_id='$user_id'";
                if($conn->query($sql1) === TRUE){

                    $sql2 = "SELECT delivery_partner_status FROM delivery_partner WHERE login_id='$user_id'";
                    $result2 = $conn->query($sql2);
                    $row2 = $result2->fetch_assoc();

                    http_response_code(200);
                    $output['delivery_partner_status'] = $row2['delivery_partner_status'];
                    $output['status'] = 'success';
                    $output['message'] = 'Ok';
                }
            } else{
                http_response_code(500);
                $output['status'] = 'fail';
                $output['message'] = 'Internal Server Error';
                $output['query'] = $sql;
            }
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