<?php
    include("importer.php");

    if(!empty($data->product_id)){
        $product_id = $data->product_id;
        $status = $data->status;

        $sql = "SELECT * FROM product WHERE product_id='$product_id'";
        $result = $conn->query($sql);
        if($result->num_rows > 0){
            $sql = "UPDATE product SET product_disable='$status' WHERE product_id='$product_id'";
            if($conn->query($sql) === TRUE){
                http_response_code(200);
                $output['status'] = true;
                $output['message'] = 'Status updated';
            }
        } else{
            http_response_code(404);
            $output['status'] = false;
            $output['message'] = 'No product found';
        }
    } else{
        http_response_code(400);
        $output['status'] = false;
        $output['message'] = 'Bad Request';
    }
    echo json_encode($output);
?>