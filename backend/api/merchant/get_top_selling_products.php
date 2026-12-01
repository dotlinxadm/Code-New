<?php
    include("importer.php");

    if(!empty($data->user_id)){
        $user_id = $data->user_id;

        $sql = "SELECT * FROM product WHERE login_id='$user_id'";
        $result = $conn->query($sql);
        if($result->num_rows > 0){
            $productArray = array();
            while($row = $result->fetch_assoc()){
                $product_id = $row['product_id'];
                $order_count = 0;

                $sql1 = "SELECT * FROM order_detail WHERE product_id='$product_id' GROUP BY order_id";
                $result1 = $conn->query($sql1);
                while($row1 = $result1->fetch_assoc())
                {
                    $order_id = $row1['order_id'];
                    $sql2 = "SELECT * FROM orders WHERE order_id='$order_id' AND order_status>5";
                    $result2 = $conn->query($sql2);

                    $order_count++;
                }

                if($order_count){
                    $productArray[$product_id] = $order_count;
                }
            }

            arsort($productArray);
            $i = 0;

            foreach($productArray AS $product_id => $order_count){
                if($i < 5){
                    $sql3 = "SELECT * FROM product WHERE product_id='$product_id'";
                    $result3 = $conn->query($sql3);
                    $row3 = $result3->fetch_assoc();

                    $category_id = $row3['category_id'];

                    $sql4 = "SELECT * FROM category WHERE category_id='$category_id'";
                    $result4 = $conn->query($sql4);
                    $row4 = $result4->fetch_assoc();

                    $output['responseData'][$i]['product_id'] = (int)$row3['product_id'];
                    $output['responseData'][$i]['category_id'] = (int)$category_id;
                    $output['responseData'][$i]['category_name'] = $row4['category_name'];
                    $output['responseData'][$i]['product_name'] = $row3['product_name'];
                    $output['responseData'][$i]['product_recommended'] = (int)$row3['product_recommended'];
                    $output['responseData'][$i]['product_percentage'] = (int)$row3['percentage'];
                    $output['responseData'][$i]['order_count'] = (int)$order_count;
                }
                $i++;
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