<?php
    include("importer.php");

    if(!empty($data->prep_time) && !empty($data->order_id)){
        $prep_time = $data->prep_time;
        $order_id = $data->order_id;

        $sql = "SELECT * FROM orders WHERE order_id='$order_id'";
        $result = $conn->query($sql);
        if($result->num_rows > 0){
            $row = $result->fetch_assoc();
            $preparation_time = $row['preparation_time'];
            $elapsed_time = $row['elapsed_time'];

            $elapsed_time += $prep_time;

            $sql = "UPDATE orders SET preparation_time='$prep_time',elapsed_time='$elapsed_time' WHERE order_id='$order_id'";
            if($conn->query($sql) === TRUE){
                http_response_code(200);
                $output['status'] = true;
                $output['message'] = 'Extra Time successfully Updated';
            }
        } else{
            http_response_code(404);
            $output['status'] = false;
            $output['message'] = 'No order found';
        }
    } else{
        http_response_code(400);
        $output['status'] = false;
        $output['message'] = 'Bad Request';
    }
    echo json_encode($output);
?>