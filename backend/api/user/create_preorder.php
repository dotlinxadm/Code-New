<?php
    include("import.php");

    if(!empty($header['authorization'])){
		$token = $header['authorization'];

		$responceData = checkAndGenerateToken($conn,$token);

		if($responceData['status']){
			$user_id = $responceData['user_id'];
			$responceToken = $responceData['token'];

			header('authorization: ' . $responceToken);

            if(!empty($data->payment_method)){
                $products = $data->products;
        
                $product_total = $data->product_total;
                $order_total = $data->order_total;
                $coupon_id = $data->coupon_id;
                $coupon_discount = $data->coupon_discount;
                $delivery_charge = $data->delivery_charge;
                $packing_charge = $data->packing_charge;
                $tax_amount = $data->tax_amount;
                $tip_amount = $data->tip_amount;
                $peak_charge = $data->peak_charge;
                $surge_charge = $data->surge_charge;
                $delivery_type = $data->delivery_type;
                $address_id = $data->address_id;
                $shop_id = $data->shop_id;
                $from = $data->from;
                $instructions = $data->instructions;
                $no_contact_delivery = $data->no_contact_delivery;
                $payment_method = $data->payment_method;
                $wallet_status = $data->wallet_status;
                $wallet_amount = $data->wallet_amount;
                $time_slot = $data->time_slot;
                $delivery_date = $data->delivery_date;
                $delivery_time = $data->delivery_time;
                $cooking_instructions = $data->cooking_instructions;
                $order_date = date('Y-m-d');
                $order_time = date('H:i:s');
                $check = 0;

                if(!$tip_amount){
                    $tip_amount = 0;
                }

                if(!$address_id){
                    $address_id = 0;
                }

                if(!$wallet_status){
                    $wallet_status = 0;
                }

                if(!$wallet_amount){
                    $wallet_amount = 0;
                }

                if(!$peak_charge){
                    $peak_charge = 0;
                }

                if(!$surge_charge){
                    $surge_charge = 0;
                }

                if($from == 0){
                    $order_from = 'I';
                } else{
                    if($from == 1){
                        $order_from = 'A';
                    } else{
                        $order_from = 'W';
                    }
                }
        
                $sql = "SELECT * FROM user WHERE user_id='$user_id'";
                $result = $conn->query($sql);
                if($result->num_rows){
                    $row = $result->fetch_assoc();
        
                    $user_fcm_token = $row['user_fcm_token'];
                    $user_name = $row['user_name'];
        
                    $sql = "SELECT * FROM orders ORDER BY order_id DESC LIMIT 1";
                    $result = $conn->query($sql);
                    $row = $result->fetch_assoc();
        
                    $existingOrderId = $row['order_id'] + 1;
        
                    $order_string = 'KKDP'.$order_from.date('dmy').$existingOrderId;
        
                    $sql = "SELECT * FROM shop WHERE login_id='$shop_id'";
                    $result = $conn->query($sql);
                    $row = $result->fetch_assoc();
        
                    $city_id = $row['city_id'];
                    $area_id = $row['area_id'];
        
                    $sql = "SELECT * FROM user_address WHERE user_address_id='$address_id'";
                    $result = $conn->query($sql);
                    $row = $result->fetch_assoc();
        
                    $user_address_details = $row['user_address_details'].' '.$row['user_address_landmark'];
                    $user_latitude = $row['user_address_latitude'];
                    $user_longitude = $row['user_address_longitude'];

                    $offer_for_shop = 0;
                    $offer_coupon_code = '';
                    if($coupon_id){
                        $sql = "SELECT * FROM offer WHERE offer_id='$coupon_id'";
                        $result = $conn->query($sql);
                        if($result->num_rows){
                            $offerTable = $result->fetch_assoc();
    
                            $offer_coupon_code = $offerTable['offer_coupon_code'];
                            $offer_for_shop = $offerTable['for_shop'];
                        }
                    }
        
                    $sql = "INSERT INTO orders (order_string,user_id,shop_id,city_id,area_id,user_address_id,user_address_details,user_latitude,user_longitude,order_date,order_time,delivery_type,total_amount,product_total,addon_total,delivery_charge,packing_charge,tax_amount,tip_amount,delivery_balance,offer_id,offer_amount,offer_code,order_status,payment_status,payment_method,no_contact_delivery,instructions,os,delivery_date,delivery_time,wallet_amount,wallet_status,cooking_instructions,offer_for_shop,peak_charge,surge_charge) VALUES ('$order_string','$user_id','$shop_id','$city_id','$area_id','$address_id','$user_address_details','$user_latitude','$user_longitude','$order_date','$order_time','2','$order_total','$product_total','0','$delivery_charge','$packing_charge','$tax_amount','$tip_amount','0','$coupon_id','$coupon_discount','$offer_coupon_code','1','1','$payment_method','$no_contact_delivery','$instructions','$from','$delivery_date','$delivery_time','$wallet_amount','$wallet_status','$cooking_instructions','$offer_for_shop','$peak_charge','$surge_charge')";
                    if($conn->query($sql) == TRUE){
                        $order_id = $conn->insert_id;

                        foreach ($products as $key) {
                            $product_id = $key->id;
                            $variation_id = $key->variation_id;
                            $quantity = $key->quantity;
        
                            $sql = "SELECT * FROM product WHERE product_id='$product_id'";
                            $result = $conn->query($sql);
                            $row = $result->fetch_assoc();
        
                            $product_name = mysqli_real_escape_string($conn,$row['product_name']);

                            $sql = "SELECT * FROM preorder_product_variation WHERE preorder_product_variation_id='$variation_id'";
                            $result = $conn->query($sql);
                            $row = $result->fetch_assoc();
        
                            $product_variation_name = $row['variation'];
                            $product_price = $row['amount'];
        
                            $sql1 = "INSERT INTO order_detail (order_id,product_id,variation_id,name,product_variation_name,product_price,quantity,order_date) VALUES ('$order_id','$product_id','$variation_id','$product_name','$product_variation_name','$product_price','$quantity','$order_date')";
                            if($conn->query($sql1)==TRUE){
                                $check = 1;
                            }
                        }
        
                        if($check){
                            $output['status'] = true;
                            $output['order_id'] = (int)$order_id;
                            $output['order_string'] = $order_string;
                        } else{
                            $sql = "DELETE FROM orders WHERE order_id='$order_id'";
                            if($conn->query($sql) === TRUE){
                                http_response_code(500);
                            } else{
                                http_response_code(500);
                            }
                        }
                    } else{
                        http_response_code(500);
                        $output['query'] = $sql;
                        $output['message'] = 'Internal server error';
                    }
                } else{
                    http_response_code(404);
                    $output['message'] = 'User not found';
                }
            } else{
                http_response_code(400);
                $output['message'] = 'Bad request';
            }
        } else{
            http_response_code(401);
            $output['status'] = false;
        }
    } else{
		http_response_code(401);
		$output['status'] = false;
	}

    echo json_encode($output);
?>