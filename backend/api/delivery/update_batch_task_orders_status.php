<?php
    include("importer.php");

    if(!empty($data->batch_order_id) && !empty($data->order_status) && !empty($data->order_id)){
        $batch_order_id = $data->batch_order_id;
        $batch_task_id = $data->order_id;
        $batch_task_status = $data->order_status;

        $sql = "SELECT * FROM batch_orders WHERE batch_orders_id='$batch_order_id'";
        $result = $conn->query($sql);
        if($result->num_rows){
            $sql = "SELECT * FROM batch_task WHERE batch_task_id='$batch_task_id'";
            $result = $conn->query($sql);
            if($result->num_rows){
                $sql = "UPDATE batch_task SET status='$batch_task_status' WHERE batch_task_id='$batch_task_id'";
                $conn->query($sql);

                http_response_code(200);
                $output['status'] = true;
            } else{
                http_response_code(404);
                $output['status'] = false;
            }
        } else{
            http_response_code(404);
            $output['status'] = false;
        }
    } else{
        http_response_code(400);
        $output['status'] = false;
    }

    echo json_encode($output);
?>