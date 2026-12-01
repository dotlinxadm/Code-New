<?php
    include("importer.php");

    if(!empty($data->order_id) && !empty($data->payment_status)){
        $order_id = $data->order_id;
        $payment_status = $data->payment_status;

        $sql = "SELECT order_id FROM orders WHERE order_id='$order_id'";
        $result = $conn->query($sql);
        if($result->num_rows > 0){
            $sql = "UPDATE orders SET payment_method='$payment_status',cod_status='1' WHERE order_id='$order_id'";
            if($conn->query($sql)){
                http_response_code(200);
                $output['status'] = 'success';
                $output['message'] = 'Ok';
            }else{
                http_response_code(500);
                $output['status'] = 'fail';
                $output['message'] = $sql;
            }

        }else{
            http_response_code(404);
            $output['status'] = 'fail';
            $output['message'] = 'Order not found';
        }        
    } else{
        http_response_code(400);
        $output['status'] = 'fail';
        $output['message'] = 'Bad Request';
    }

    echo json_encode($output);
?>