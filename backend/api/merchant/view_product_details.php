<?php
    include("importer.php");

    if(!empty($data->product_id)){
        $product_id = $data->product_id;
        $user_id = $data->user_id;

        $sql = "SELECT * FROM product WHERE product_id='$product_id' AND login_id='$user_id' ORDER BY product_name ASC";
        $result = $conn->query($sql);
        if($result->num_rows > 0){
            $row = $result->fetch_assoc();

            $output['responseData'] = getProduct($conn,$row);

            http_response_code(200);
            $output['status'] = true;
           
        } else{
            http_response_code(404);
            $output['status'] = false;
        }
    } else{
        http_response_code(400);
        $output['status'] = false;
    }

    if(count($output)){
        echo json_encode($output);
    }
?>