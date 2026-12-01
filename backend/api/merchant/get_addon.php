<?php
    include("importer.php");

    if(!empty($data->user_id)){
        $user_id = $data->user_id;

        $sql = "SELECT * FROM addon WHERE login_id='$user_id'";
        $result = $conn->query($sql);
        if($result->num_rows > 0){
            $i = 0;
            while($row = $result->fetch_assoc()){
                $output['responseData'][$i]['id'] = (int)$row['addon_id'];
                $output['responseData'][$i]['addon_name'] = $row['addon_name'];
                $output['responseData'][$i]['addon_status'] = (int)$row['addon_status'];
                $output['responseData'][$i]['addon_price'] = (int)$row['addon_price'];

                $i++;
            }
            http_response_code(200);
            $output['status'] = true;
            $output['message'] = 'Ok';
        } else{
            http_response_code(404);
            $output['status'] = false;
            $output['message'] = 'No user_id found';
        }
    } else{
        http_response_code(400);
        $output['status'] = false;
        $output['message'] = 'Bad Request';
    }
    echo json_encode($output);
?>