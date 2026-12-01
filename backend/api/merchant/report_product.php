<?php
    include("importer.php");

    if(!empty($data->from_date) && !empty($data->to_date) && !empty($data->user_id)){
        $from_date = date('Y-m-d', strtotime($data->from_date));
        $to_date = date('Y-m-d', strtotime($data->to_date));
        $user_id = $data->user_id;

        $sql = "SELECT * FROM product WHERE login_id='$user_id'";
        $result = $conn->query($sql);
        if($result->num_rows > 0){
            $i = 0;
            while($row = $result->fetch_assoc()){
                $product_id = $row['product_id'];
                $product_quantity = 0;

                $sql1 = "SELECT * FROM order_detail WHERE product_id='$product_id' AND order_date BETWEEN '$from_date' AND '$to_date'";
                $result1 = $conn->query($sql1);
                while($row1 = $result1->fetch_assoc())
                {
                    $product_quantity += $row1['quantity'];
                }
                if($product_quantity > 0){
                    $output['responseData'][$i]['product_id'] = (int)$row['product_id'];
                    $output['responseData'][$i]['product_name'] = $row['product_name'];
                    $output['responseData'][$i]['product_quantity'] = (int)$product_quantity;
    
                    $i++;
                }
            }
            if($i){
                http_response_code(200);
                $output['status'] = true;
                $output['message'] = 'Ok';
            } else{
                http_response_code(404);
                $output['status'] = false;
                $output['message'] = 'No product found';
            }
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