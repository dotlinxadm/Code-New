<?php
    include("import.php");

    if(!empty($header['authorization'])){
		$token = $header['authorization'];

		$responceData = checkAndGenerateToken($conn,$token);

		if($responceData['status']){
			$user_id = $responceData['user_id'];
			$responceToken = $responceData['token'];

			header('authorization: ' . $responceToken);
        }
    }

    if(!empty($data->preorder_shop_id)){
        $preorder_shop_id = $data->preorder_shop_id;

        $sql = "SELECT * FROM pre_orders_product WHERE preorder_shop_id='$preorder_shop_id'";
        $result = $conn->query($sql);
        if($conn->query($sql) > 0){
            $i = 0;
            while($row = $result->fetch_assoc()){
                $product_id = $row['product_id'];
                $pre_orders_product_id = $row['pre_orders_product_id'];

                $sql1 = "SELECT product.* FROM product JOIN category ON product.category_id = category.category_id WHERE product.product_id = '$product_id' AND product.tomorrow_delivery_status=0";
                $result1 = $conn->query($sql1);
                if($result1->num_rows){
                    $row1 = $result1->fetch_assoc();

                    $service_id = $row1['service_id'];
                    $product_status = $row1['product_status'];
                    $product_disable = $row1['product_disable'];

                    $sql3 = "SELECT * FROM service WHERE service_id='$service_id'";
                    $result3 = $conn->query($sql3);
                    $service_array = array();
                    $k = 0;
                    $row3 = $result3->fetch_assoc();

                    $service_array['service_id'] = (int)$service_id;
                    $service_array['service_name'] = $row3['service_name'];
                    $service_array['service_image'] = $row3['service_image'];

                    $sql2 ="SELECT * FROM preorder_product_variation WHERE pre_orders_product_id='$pre_orders_product_id'";
                    $result2 = $conn->query($sql2);
                    $variation_array = array();
                    $j = 0;
                    while($row2 = $result2->fetch_assoc()){
                        $variation_array[$j]['product_variation_id'] = (int)$row2['preorder_product_variation_id'];
                        $variation_array[$j]['product_variation_name'] = $row2['variation'];
                        $variation_array[$j]['product_price'] = (float)$row2['amount'];
                        $variation_array[$j]['product_variation_unit_name'] = "";
                        $j++;
                    }

                    $sql4 = "SELECT * FROM preorder_shop WHERE preorder_shop_id='$preorder_shop_id'";
                    $result4 = $conn->query($sql4);
                    $row4 = $result4->fetch_assoc();

                    $shop_id = $row4['shop_id'];
                    $pre_order_id = $row4['pre_order_id'];

                    $sql6 = "SELECT * FROM login WHERE login_id='$shop_id'";
                    $result6 = $conn->query($sql6);
                    $row6 = $result6->fetch_assoc();

                    if($row1['product_type'] == "Veg" || $row1['product_type'] == "veg"){
                        $product_type = 1;
                    }else{
                        $product_type = 0;
                    }

                    $output['responseData'][$i]['product_id'] = (int)$product_id;
                    $output['responseData'][$i]['product_name'] = $row1['product_name'];
                    $output['responseData'][$i]['product_image'] = $row1['product_image'];
                    $output['responseData'][$i]['product_type'] = (int)$product_type;
                    $output['responseData'][$i]['product_description'] = $row['description'];
                    $output['responseData'][$i]['shop_id'] = (int)$shop_id;
                    $output['responseData'][$i]['shop_name'] = $row6['login_name'];
                    $output['responseData'][$i]['pre_order_id'] = (int)$pre_order_id;
                    $output['responseData'][$i]['product_price'] = $variation_array;
                    $output['responseData'][$i]['service'] = $service_array;
                    $output['responseData'][$i]['product_status'] = $product_status;
                    $output['responseData'][$i]['product_disable'] = (int)$product_disable;

                    $i++;
                }
            }
            if($i){
                $output['status'] = true;
            } else{
                http_response_code(404);
                $output['status'] = false;
                $output['message'] = "No product found";
            }
        }else{
            http_response_code(404);
            $output['status'] = false;
            $output['message'] = "No product found";
        }
    } else{
        http_response_code(400);
        $output['status'] = false;
        $output['message'] = "Bad Request";
    }

    echo json_encode($output);
?>