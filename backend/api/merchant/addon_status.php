<?php
    include("importer.php");

    if(!empty($data->addon_id)){
        $addon_id = $data->addon_id;
        $status = $data->status;

        $sql = "SELECT * FROM addon WHERE addon_id='$addon_id'";
        $result = $conn->query($sql);
        if($result->num_rows > 0){
            $sql = "UPDATE addon SET addon_status='$status' WHERE addon_id='$addon_id'";
            if($conn->query($sql) === TRUE){
                http_response_code(200);
                $output['status'] = true;
                $output['message'] = 'Status updated';
            }
        } else{
            http_response_code(404);
            $output['status'] = false;
            $output['message'] = 'No addon found';
        }
    } else{
        http_response_code(400);
        $output['status'] = false;
        $output['message'] = 'Bad Request';
    }
    echo json_encode($output);
?>