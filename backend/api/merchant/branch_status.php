<?php
    include("importer.php");
    date_default_timezone_set("Asia/Dubai");
	$date = date('Y-m-d');
	$time = date('H:i:s');

    if(!empty($data->user_id)){
        $status = $data->status;
        $login = $data->user_id;

        $sql1 = "SELECT * FROM shop WHERE login_id='$login'";
        $result1 = $conn->query($sql1);
        if($result1->num_rows > 0){
            $sql = "UPDATE shop SET shop_status='$status' WHERE login_id='$login'";
            if($conn->query($sql)==TRUE){
                $sql1 = "INSERT INTO shop_status_history (login_id,date,time,status) VALUES ('$login','$date','$time','$status')";
                $conn->query($sql1);
                http_response_code(200);
                $output['status'] = true;
                $output['message'] = 'Status updated';
            }else{
                http_response_code(403);
                $output['status'] = false;
                $output['message'] = 'Invalid Password';
            }
        }else{
            http_response_code(404);
            $output['status'] = false;
            $output['message'] = 'No user_id found';
        }
    }else{
        http_response_code(400);
        $output['status'] = false;
        $output['message'] = 'Bad Request';
    }
    echo json_encode($output);
?>