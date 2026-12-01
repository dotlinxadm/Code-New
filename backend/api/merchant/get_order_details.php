<?php
    include("importer.php");
    date_default_timezone_set("Asia/Dubai");
    if(!empty($data->user_id)){
        $user_id = $data->user_id;
        $type = $data->type; // 0 - today, 1 - all days
        $order_type = $data->order_type;

        $today = date('y-m-d');

        $sql1 = "SELECT * FROM shop WHERE login_id='$user_id'";
        $result1 = $conn->query($sql1);
        if($result1->num_rows > 0){
            if(!$type){
                if(!$order_type){
                    $sql = "SELECT * FROM orders WHERE shop_id='$user_id' AND order_date='$today' AND order_status>7 ORDER BY order_id DESC";
                } else{
                    $sql = "SELECT * FROM orders WHERE shop_id='$user_id' AND order_date='$today' AND order_status>1 AND order_status<7  AND payment_status='1' ORDER BY order_id DESC";
                }
            }else{
                if(!$order_type){
                    $sql = "SELECT * FROM orders WHERE shop_id='$user_id' AND order_status > 7 ORDER BY order_id DESC";
                } else{
                    $sql = "SELECT * FROM orders WHERE shop_id='$user_id' AND order_status>1 AND order_status<7  AND payment_status='1' ORDER BY order_id DESC";
                }
            }
            $result = $conn->query($sql);
            if($result->num_rows > 0){
                $i = 0;
                while($row = $result->fetch_assoc()){

                    $order_id = $row['order_id'];
                    
                    $output['responseData'][$i]['order_id'] = (int)$row['order_id'];
                    $output['responseData'][$i]['order_string'] = $row['order_string'];
                    $output['responseData'][$i]['delivery_type'] = (int)$row['delivery_type'];
                    $output['responseData'][$i]['order_type'] = (int)$row['order_type'];

                    $output['responseData'][$i]['ready_status'] = (int)$row['ready_status'];

                    $output['responseData'][$i]['order_status'] = (int)$row['order_status'];
                    $output['responseData'][$i]['total_amount'] = (int)$row['product_purchase_total'];
                    $output['responseData'][$i]['booking_date'] = date('d-m-Y', strtotime($row['order_date']));
                    $output['responseData'][$i]['booking_time'] = strtotime($row['order_date'] . ' ' . $row['order_time']);
                    $output['responseData'][$i]['preparation_time'] = $row['preparation_time'];
                    $output['responseData'][$i]['cooking_instructions'] = $row['cooking_instructions'];
                    $output['responseData'][$i]['elapsed_time'] = $row['elapsed_time'];
                    $output['responseData'][$i]['addon_total'] = $row['addon_total'];
                    $output['responseData'][$i]['order_cancel_time'] = (int)20;
                    if($row['accepted_time']){
                        $output['responseData'][$i]['accepted_time'] = strtotime($row['accepted_time']);
                    }else{
                        $output['responseData'][$i]['accepted_time'] = NULL;
                    }

                    $sql3 = "SELECT * FROM order_rating WHERE order_id='$order_id'";
                    $result3 = $conn->query($sql3);
                    if($result3->num_rows){
                        $ratingTable = $result3->fetch_assoc();

                        $orderRating = (float)round($ratingTable['rating_value'], 2);

                        if($orderRating == 0){
                            $orderRating = 3.8;
                        }

                        $output['responseData'][$i]['rating'] = (float)$orderRating;
                        $output['responseData'][$i]['comment'] = $ratingTable['comment'];
                    } else{
                        $output['responseData'][$i]['rating'] = 0;
                        $output['responseData'][$i]['comment'] = "";
                    }

                    $i++;
                }
                http_response_code(200);
                $output['status'] = true;
                $output['message'] = 'Ok';
            } else{
                http_response_code(404);
                $output['status'] = false;
                $output['message'] = 'No orders found';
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