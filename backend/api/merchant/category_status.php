<?php
    include("importer.php");

    if(!empty($data->category_id) && !empty($data->user_id)){
        $category_id = $data->category_id;
        $status = $data->status;
        $user_id = $data->user_id;

        $sql = "SELECT * FROM category WHERE category_id='$category_id' AND login_id='$user_id'";
        $result = $conn->query($sql);
        if($result->num_rows > 0){
            $sql = "UPDATE category SET category_status='$status' WHERE category_id='$category_id'";
            if($conn->query($sql) === TRUE){
                http_response_code(200);
                $output['status'] = true;
                $output['message'] = 'Status updated';
            }
        } else{
            http_response_code(404);
            $output['status'] = false;
            $output['message'] = 'No category found';
        }
    } else{
        http_response_code(400);
        $output['status'] = false;
        $output['message'] = 'Bad Request';
    }
    echo json_encode($output);
?>