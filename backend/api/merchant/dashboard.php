<?php
    include("importer.php");

    if(!empty($data->user_id)){
        $user_id = $data->user_id;

        $sql = "SELECT * FROM orders WHERE shop_id='$user_id'";
        $result = $conn->query($sql);
        if($result->num_rows > 0){

            $sql1 = "SELECT * FROM orders WHERE shop_id='$user_id' AND order_status=2";
            $result1 = $conn->query($sql1);
            $new_order = $result1->num_rows;

            $sql2 = "SELECT * FROM orders WHERE shop_id='$user_id' AND order_status!=0 AND order_status!=1";
            $result2 = $conn->query($sql2);
            $total_orders = $result2->num_rows;

            $sql3 = "SELECT SUM(rating_value) AS totalRating, COUNT(*) AS totalCount FROM order_rating WHERE shop_id='$user_id'";
            $result3 = $conn->query($sql3);
            $ratingTable = $result3->fetch_assoc();

            $orderRating = 3.8;
            if($ratingTable['totalRating'] && $ratingTable['totalCount']){
                $orderRating = (float)round(($ratingTable['totalRating'] / $ratingTable['totalCount']), 2);
    
                if($orderRating == 0){
                    $orderRating = 3.8;
                }
            }

            while($row2 = $result2->fetch_assoc()){
                $total_sales += $row2['product_purchase_total'];
            }

            http_response_code(200);
            $output['responseData']['new_orders'] = (int)$new_order;
            $output['responseData']['total_orders'] = (int)$total_orders;
            $output['responseData']['total_sales'] = (int)$total_sales;
            $output['responseData']['rating'] = (float)$orderRating;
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