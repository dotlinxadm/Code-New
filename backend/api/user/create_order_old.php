<?php
    include("import.php");
    date_default_timezone_set("Asia/Dubai");
    $today = date('Y-m-d');
    $nowtime = date("H:i:s");

    if(!empty($header['authorization'])){
		$token = $header['authorization'];

		$responceData = checkAndGenerateToken($conn,$token);

		if($responceData['status']){
			$user_id = $responceData['user_id'];
			$responceToken = $responceData['token'];

			header('authorization: ' . $responceToken);

            if(!empty($data->hash_id) && !empty($data->payment_method)){
                $hash_id = $data->hash_id;
                $payment_method = $data->payment_method;
                $no_contact_delivery = $data->no_contact_delivery;
                $instructions = $data->instructions;
                $os = $data->from;
                $delivery_balance = $data->delivery_balance;
                $cooking_instructions = $data->cooking_instructions;

                if($payment_method != 1){
                    $order_status = 1;
                    $payment_status = 1;
                } else{
                    $order_status = 2;
                    $payment_status = 2;
                }

                if(!$delivery_balance){
                    $delivery_balance = 0;
                }

                if($os == 0){
                    $order_from = 'I';
                } else{
                    if($os == 1){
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

                    $sql = "SELECT * FROM cart_history WHERE user_id='$user_id' AND cart_history_id='$hash_id'";
                    $result = $conn->query($sql);
                    if($result->num_rows){
                        $row = $result->fetch_assoc();

                        $rawData = $row['cart_data'];
                        $processedData = json_decode($rawData);

                        $productArray = $processedData->products;
                        $comboArray = $processedData->combos;
                        $shop_id = $processedData->shop_id;
                        $user_address_id = $processedData->address_id;
                        $delivery_type = $processedData->delivery_type;
                        $product_total = $processedData->product_total;
                        $addon_total = $processedData->addon_total;
                        $total_amount = $processedData->order_total;
                        $offer_id = $processedData->coupon_id;
                        $offer_amount = $processedData->coupon_discount;
                        $delivery_charge = $processedData->delivery_charge;
                        $packing_charge = $processedData->packing_charge;
                        $tax_amount = $processedData->tax_amount;
                        $tip_amount = $processedData->tip_amount;
                        $peak_charge = $processedData->peak_charge;
                        $surge_charge = $processedData->surge_charge;
                        $wallet_status = $processedData->wallet_status;
                        $wallet_amount = $processedData->wallet_amount;
                        $select_offer = $processedData->select_offer;
                        $user_current_latitude = $processedData->user_latitude;
                        $user_current_longitude = $processedData->user_longitude;
                        $tomorrow_timeslot_id = $processedData->tomorrow_timeslot_id;

                        $tomorrowTimeslot = '';
                        if($tomorrow_timeslot_id){
                            $sql7 = "SELECT * FROM tommorrow_timeslot WHERE timeslot_id='$tomorrow_timeslot_id'";
                            $result7 = $conn->query($sql7);
                            $row7 = $result7->fetch_assoc();
                            if($result7->num_rows > 0){
                                $tomorrowTimeslot = date("h:i A",strtotime($row7['intime'])).'-'.date("h:i A",strtotime($row7['outtime']));
                            }
                        }

                        $offer_for_shop = 0;
                        $offer_coupon_code='';
                        if($select_offer == 1){
                            $sql6 = "UPDATE user_scratch_list SET status='1' WHERE user_id='$user_id' AND scratch_cards_id='$offer_id'";
                            $conn->query($sql6);
                        }else{
                            $select_offer = 0;
                            $offername = "SELECT * FROM offer WHERE offer_id='$offer_id'";
                            $result_offername = $conn->query($offername);
                            if($result_offername->num_rows){
                                $offer_name = $result_offername->fetch_assoc();
        
                                $offer_coupon_code = $offer_name['offer_coupon_code'];
                                $offer_for_shop = $offer_name['for_shop'];
                            }
                        }

                        if($wallet_status == ""){
                            $wallet_status = 0;
                        }

                        if($wallet_amount == ""){
                            $wallet_amount = 0;
                        }

                        if(!$tip_amount){
                            $tip_amount = 0;
                        }

                        if(!$user_address_id){
                            $user_address_id = 0;
                        }

                        if(!$delivery_charge){
                            $delivery_charge = 0;
                        }

                        if(!$peak_charge){
                            $peak_charge = 0;
                        }

                        if(!$surge_charge){
                            $surge_charge = 0;
                        }

                        $total_amount = $total_amount - $wallet_amount;

                        $sql2 = "SELECT * FROM login WHERE login_id='$shop_id'";
                        $result2 = $conn->query($sql2);
                        $row2 = $result2->fetch_assoc();

                        $shop_name = $row2['login_name'];
                        $shop_fcm_key = $row2['fcm_key'];

                        $name = strtoupper(substr($shop_name,0,2));

                        $sql = "SELECT * FROM orders ORDER BY order_id DESC LIMIT 1";
                        $result = $conn->query($sql);
                        $row = $result->fetch_assoc();

                        $existingOrderId = $row['order_id'] + 1;

                        $order_string = 'SP'.$order_from.date('dmy').$existingOrderId;

                        $sql = "SELECT * FROM shop WHERE login_id='$shop_id'";
                        $result = $conn->query($sql);
                        $row = $result->fetch_assoc();

                        $preparation_time = $row['preparation_time'];
                        $city_id = $row['city_id'];
                        $area_id = $row['area_id'];

                        if(!$addon_total){
                            $addon_total = 0;
                        }

                        if(!$offer_id){
                            $offer_id = 0;
                        }

                        if(!$offer_amount){
                            $offer_amount = 0;
                        }

                        $user_address_details = $user_latitude = $user_longitude = '';

                        if(!$delivery_type){
                            $sql = "SELECT * FROM user_address WHERE user_address_id='$user_address_id'";
                            $result = $conn->query($sql);
                            $row = $result->fetch_assoc();

                            $user_address_details = $row['user_address_details'].' '.$row['user_address_landmark'];
                            $user_latitude = $row['user_address_latitude'];
                            $user_longitude = $row['user_address_longitude'];
                            $user_alternate_number = $row['user_alternate_number'];
                        }

                        $order_date = date('Y-m-d');
                        $order_time = date('H:i:s');

                        $sql = "INSERT INTO orders (order_string,user_id,shop_id,city_id,area_id,user_address_id,user_address_details,user_latitude,user_longitude,order_date,order_time,delivery_type,total_amount,product_total,addon_total,delivery_charge,packing_charge,tax_amount,tip_amount,delivery_balance,offer_id,offer_code,offer_amount,order_status,payment_status,payment_method,no_contact_delivery,instructions,os,hash,peak_charge,preparation_time,delivery_boy_tips,wallet_amount,wallet_status,cooking_instructions,select_offer,surge_charge,offer_for_shop,user_current_latitude,user_current_longitude,user_alternate_number,tomorrow_timeslot_id,tomorrow_timeslot) VALUES ('$order_string','$user_id','$shop_id','$city_id','$area_id','$user_address_id','$user_address_details','$user_latitude','$user_longitude','$order_date','$order_time','$delivery_type','$total_amount','$product_total','$addon_total','$delivery_charge','$packing_charge','$tax_amount','$tip_amount','$delivery_balance','$offer_id','$offer_coupon_code','$offer_amount','$order_status','$payment_status','$payment_method','$no_contact_delivery','$instructions','$os','$rawData','$peak_charge','$preparation_time','$tip_amount','$wallet_amount','$wallet_status','$cooking_instructions','$select_offer','$surge_charge','$offer_for_shop','$user_current_latitude','$user_current_longitude','$user_alternate_number','$tomorrow_timeslot_id','$tomorrowTimeslot')";
                        if($conn->query($sql) === TRUE){
                            $check = 1;
                            $sql = "SELECT * FROM orders WHERE order_string='$order_string'";
                            $result = $conn->query($sql);
                            $row = $result->fetch_assoc();

                            $order_id = $row['order_id'];

                            $variation_purchasing_amount = 0;
                            if(count($productArray)){
                                for($i=0;$i<count($productArray);$i++){
                                    $product_id = $productArray[$i]->id;
                                    $variation_id = $productArray[$i]->variation_id;
                                    $quantity = $productArray[$i]->quantity;
                                    $addonArray = $productArray[$i]->selected_addons;

                                    $sql = "SELECT * FROM product WHERE product_id='$product_id'";
                                    $result = $conn->query($sql);
                                    $row = $result->fetch_assoc();

                                    $product_name = mysqli_real_escape_string($conn,$row['product_name']);

                                    $sql = "SELECT * FROM product_variation WHERE product_variation_id='$variation_id'";
                                    $result = $conn->query($sql);
                                    $row = $result->fetch_assoc();

                                    $product_variation_unit_id = $row['product_variation_unit_id'];

                                    $sql1 = "SELECT * FROM unit WHERE unit_id='$product_variation_unit_id'";
                                    $result1 = $conn->query($sql1);
                                    $row1 = $result1->fetch_assoc();

                                    $product_variation_name = $row['product_variation_name'].' '.$row1['unit_name'];
                                    $product_price = $row['variation_selling_amt'];
                                    $purchasing_amount = $row['variation_purchasing_amount']*$quantity;
                                    $variation_purchasing_amount += $row['variation_purchasing_amount']*$quantity;

                                    $addon_id = $addon_name = $addon_price = '';
                                    if(count($addonArray)){
                                        for($j=0;$j<count($addonArray);$j++){
                                            $addon = $addonArray[$j]->addon_id;
                                            $addon_id .= $addon.',';

                                            $sql = "SELECT * FROM addon WHERE addon_id='$addon'";
                                            $result = $conn->query($sql);
                                            $row = $result->fetch_assoc();

                                            $addon_name .= $row['addon_name'].',';
                                            $addon_price .= $row['addon_price'].',';
                                        }

                                        $addon_id = rtrim($addon_id, ',');
                                        $addon_name = rtrim($addon_name, ',');
                                        $addon_price = rtrim($addon_price, ',');
                                    }

                                    $sql = "INSERT INTO order_detail (order_id,purchasing_amount,product_id,variation_id,name,product_variation_name,product_price,quantity,addon_id,addon_name,addon_price,order_date) VALUES ('$order_id','$purchasing_amount','$product_id','$variation_id','$product_name','$product_variation_name','$product_price','$quantity','$addon_id','$addon_name','$addon_price','$order_date')";
                                    if($conn->query($sql) !== TRUE){
                                        $check = 0;
                                    }
                                }
                            }

                            if(count($comboArray)){
                                for($i=0;$i<count($comboArray);$i++){
                                    $combo_id = $comboArray[$i]->combo_id;
                                    $quantity = $comboArray[$i]->quantity;

                                    $sql = "SELECT * FROM combos WHERE combo_id='$combo_id'";
                                    $result = $conn->query($sql);
                                    $row = $result->fetch_assoc();

                                    $combo_name = mysqli_real_escape_string($conn,$row['combo_name']);
                                    $combo_price = $row['combo_price'];

                                    $purchasing_amount = 0;

                                    $sql1 = "SELECT * FROM combo_products WHERE combo_id='$combo_id'";
                                    $result1 = $conn->query($sql1);
                                    while($row1 = $result1->fetch_assoc()){
                                        $combo_product_id = $row1['combo_product_id'];
                                        $combo_product_variation_id = $row1['variation_id'];

                                        $sql = "SELECT * FROM product_variation WHERE product_variation_id='$combo_product_variation_id' AND product_id='$combo_product_id'";
                                        $result = $conn->query($sql);
                                        $row = $result->fetch_assoc();

                                        $purchasing_amount += $row['variation_purchasing_amount']*$quantity;
                                        $variation_purchasing_amount += $row['variation_purchasing_amount']*$quantity;
                                    }

                                    // $sql = "INSERT INTO order_detail (order_id,combo_id,name,product_price,quantity) VALUES ('$order_id','$combo_id','$combo_name','$combo_price','$quantity')";
                                    $sql = "INSERT INTO order_detail (order_id,purchasing_amount,combo_id,name,product_price,quantity) VALUES ('$order_id','$purchasing_amount','$combo_id','$combo_name','$combo_price','$quantity')";
                                    if($conn->query($sql) !== TRUE){
                                        $check = 0;
                                    }
                                }
                            }

                            if($check){
                                $sql = "UPDATE orders SET product_purchase_total='$variation_purchasing_amount' WHERE order_string='$order_string'";
                                $conn->query($sql);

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
                            $output['q'] = $sql;
                        }
                    } else{
                        http_response_code(404);
                        $output['q'] = $sql;
                    }
                } else{
                    http_response_code(404);
                }
            } else{
                http_response_code(400);
            }
        } else{
            http_response_code(401);
            $output['status'] = false;
        }
    } else{
		http_response_code(401);
		$output['status'] = false;
	}

    if(count($output)){
        echo json_encode($output);
    }
?>