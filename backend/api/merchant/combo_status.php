<?php
    include("importer.php");

    if(!empty($data->combo_id)){
        $combo_id = $data->combo_id;
        $status = $data->status;

        $sql = "SELECT * FROM combos WHERE combo_id='$combo_id'";
        $result = $conn->query($sql);
        if($result->num_rows > 0){
            $sql = "UPDATE combos SET combo_status='$status' WHERE combo_id='$combo_id'";
            if($conn->query($sql) === TRUE){
                http_response_code(200);
                $output['status'] = true;
                $output['message'] = 'Status updated';
            }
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