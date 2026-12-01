<?php
    include("importer.php");

    if(!empty($data->user_id)){
        $user_id = $data->user_id;

        $sql = "SELECT * FROM combos WHERE login_id='$user_id'";
        $result = $conn->query($sql);
        if($result->num_rows > 0){
            $i = 0;
            while($row = $result->fetch_assoc()){
                $combo_id = $row['combo_id'];

                $output['responseData'][$i]['combo_id'] = (int)$row['combo_id'];
                $output['responseData'][$i]['combo_name'] = $row['combo_name'];
                $output['responseData'][$i]['combo_image'] = $row['combo_image'];
                $output['responseData'][$i]['combo_price'] = (int)$row['combo_price'];
                $output['responseData'][$i]['combo_status'] = (int)$row['combo_status'];
                $output['responseData'][$i]['combo_products'] = $combo_products;

                $i++;
            }
            http_response_code(200);
            $output['status'] = true;
            $output['message'] = 'Ok';
        } else{
            http_response_code(404);
            $output['status'] = false;
            $output['message'] = 'No combos found';
        }
    } else{
        http_response_code(400);
        $output['status'] = false;
        $output['message'] = 'Bad Request';
    }
    echo json_encode($output);
?>