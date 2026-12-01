<?php
    include("importer.php");

    if(!empty($data->user_id)){
        $user_id = $data->user_id;

        $sql = "SELECT * FROM category WHERE login_id='$user_id'";
        $result = $conn->query($sql);
        if($result->num_rows > 0){
            $i = 0;
            while($row = $result->fetch_assoc()){
                $category_id = $row['category_id'];

                $sql1 = "SELECT * FROM product WHERE category_id='$category_id'";
                $result1 = $conn->query($sql1);
                $p_count = $result1->num_rows;
                
                $output['responseData'][$i]['category_id'] = (int)$row['category_id'];
                $output['responseData'][$i]['category_name'] = $row['category_name'];
                $output['responseData'][$i]['category_image'] = $row['category_image'];
                $output['responseData'][$i]['category_status'] = (int)$row['category_status'];
                $output['responseData'][$i]['p_count'] = (int)$p_count;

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