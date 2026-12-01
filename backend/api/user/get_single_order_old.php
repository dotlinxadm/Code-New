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

    if(!empty($data->order_id)){
        $order_id = $data->order_id;

        $sql = "SELECT * FROM user WHERE user_id='$user_id'";
        $result = $conn->query($sql);
        if($result->num_rows){
            $row = $result->fetch_assoc();

            $user_name = $row['user_name'];
            $user_phone_number = $row['user_phone_number'];

            $sql = "SELECT * FROM orders WHERE user_id='$user_id' AND order_id='$order_id'";
            $result = $conn->query($sql);
            if($result->num_rows){
                $row = $result->fetch_assoc();

                $shop_id = $row['shop_id'];
                $offer_id = $row['offer_id'];
                $payment_mode_id = $row['payment_method'];
                $category_id = $row['category_id'];
                $delivery_partner_id = $row['delivery_partner_id'];
                $tomorrow_timeslot_id = $row['tomorrow_timeslot_id'];
                $tomorrowTimeslot = $row['tomorrow_timeslot'];

                // $tomorrowTimeslot = '';
                // $sql7 = "SELECT * FROM tommorrow_timeslot WHERE timeslot_id='$tomorrow_timeslot_id'";
                // $result7 = $conn->query($sql7);
                // $row7 = $result7->fetch_assoc();
                // if($result7->num_rows > 0){
                //     $tomorrowTimeslot = date("h:i A",strtotime($row7['intime'])).'-'.date("h:i A",strtotime($row7['outtime']));
                // }

                $sql4 = "SELECT * FROM pickn_category WHERE pickn_category_id='$category_id'";
                $result4 = $conn->query($sql4);
                $row4 = $result4->fetch_assoc();

                $output['responseData']['order_id'] = $order_id;
                $output['responseData']['order_string'] = $row['order_string'];
                $output['responseData']['order_string'] = $row['order_string'];
                $output['responseData']['cod_status'] = $row['cod_status'];
                $output['responseData']['order_date'] = date('d-m-Y', strtotime($row['order_date']));
                $output['responseData']['order_time'] = strtotime($row['order_time'].' '.$row['order_date']);
                $output['responseData']['order_cancel_time'] = (int)20;
                if($row['accepted_time']){
                    $output['responseData']['accepted_time'] = strtotime($row['accepted_time']);
                }else{
                    $output['responseData']['accepted_time'] = NULL;
                }
                $output['responseData']['order_status'] = (int)$row['order_status'];
                $output['responseData']['payment_status'] = (int)$row['payment_status'];
                $output['responseData']['delivery_type'] = (int)$row['delivery_type'];
                $output['responseData']['total_amount'] = (int)($row['total_amount']);
                $output['responseData']['product_total'] = (int)$row['product_total'];
                $output['responseData']['addon_total'] = (int)$row['addon_total'];
                $output['responseData']['delivery_charge'] = (int)$row['delivery_charge'];
                $output['responseData']['packing_charge'] = (int)$row['packing_charge'];
                $output['responseData']['wallet_amount'] = (int)$row['wallet_amount'];
                $output['responseData']['tax_amount'] = (int)$row['tax_amount'];
                $output['responseData']['peak_charge'] = (int)$row['peak_charge'];
                $output['responseData']['tip_amount'] = (int)$row['tip_amount'];
                $output['responseData']['no_contact_delivery'] = (int)$row['no_contact_delivery'];
                $output['responseData']['elapsed_time'] = (int)$row['elapsed_time'];
                $output['responseData']['instructions'] = $row['instructions'];
                $output['responseData']['order_type'] = $row['order_type'];
                $output['responseData']['items'] = $row['items'];
                $output['responseData']['image'] = $row['image'];
                $output['responseData']['category_name'] = $row4['pickn_category_name'];
                $output['responseData']['cooking_instructions'] = $row['cooking_instructions'];
                $output['responseData']['change_amount'] = $row['delivery_balance'];
                $output['responseData']['tomorrow_timeslot'] = $tomorrowTimeslot;

                if($row['order_type'] == 1)
                {
                    $output['responseData']['delivery_location']['name'] = $row['delivery_location_name'];
                    $output['responseData']['delivery_location']['mobile_number'] = $row['delivery_location_mobile_number'];
                    $output['responseData']['delivery_location']['address'] = $row['user_address_details'];
                    $output['responseData']['delivery_location']['latitude'] = $row['user_latitude'];
                    $output['responseData']['delivery_location']['longitude'] = $row['user_longitude'];
                    $output['responseData']['delivery_location']['id'] = $row['user_address_id'];

                    $output['responseData']['pickup_location']['name'] = $row['pickup_location_name'];
                    $output['responseData']['pickup_location']['mobile_number'] = $row['pickup_location_mobile_number'];
                    $output['responseData']['pickup_location']['address'] = $row['pickup_location_address'];
                    $output['responseData']['pickup_location']['latitude'] = $row['pickup_location_latitude'];
                    $output['responseData']['pickup_location']['longitude'] = $row['pickup_location_longitude'];
                    $output['responseData']['pickup_location']['id'] = $row['dpickup_location_id'];
                }else{
                    $output['responseData']['delivery_location'] = null;
                    $output['responseData']['pickup_location'] = null;
                }

                $sql1 = "SELECT * FROM payment_mode WHERE payment_mode_id='$payment_mode_id'";
                $result1 = $conn->query($sql1);
                $row1 = $result1->fetch_assoc();

                $output['responseData']['payment_mode']['payment_mode_id'] = (int)$payment_mode_id;
                $output['responseData']['payment_mode']['payment_mode_name'] = $row1['payment_mode_name'];

                if($offer_id){
                    $sql1 = "SELECT * FROM offer WHERE offer_id='$offer_id'";
                    $result1 = $conn->query($sql1);
                    if($result1->num_rows){
                        $row1 = $result1->fetch_assoc();

                        $output['responseData']['offer']['offer_id'] = (int)$offer_id;
                        $output['responseData']['offer']['offer_coupon_code'] = $row1['offer_coupon_code'];
                        $output['responseData']['offer']['offer_amount'] = (int)$row['offer_amount'];
                    } else{
                        $output['responseData']['offer'] = NULL;
                    }
                } else{
                    $output['responseData']['offer'] = NULL;
                }

                $output['responseData']['user']['user_address_id'] = (int)$row['user_address_id'];
                $output['responseData']['user']['user_address_details'] = $row['user_address_details'];
                $output['responseData']['user']['user_name'] = $user_name;
                $output['responseData']['user']['user_phone_number'] = $user_phone_number;
                $output['responseData']['user']['user_latitude'] = (float)$row['user_latitude'];
                $output['responseData']['user']['user_longitude'] = (float)$row['user_longitude'];

                if($shop_id){
                    $sql1 = "SELECT * FROM login WHERE login_id='$shop_id'";
                    $result1 = $conn->query($sql1);
                    $row1 = $result1->fetch_assoc();

                    $shop_name = $row1['login_name'];

                    $sql1 = "SELECT * FROM shop WHERE login_id='$shop_id'";
                    $result1 = $conn->query($sql1);
                    $row1 = $result1->fetch_assoc();

                    $output['responseData']['shop']['shop_address_id'] = (int)$shop_id;
                    $output['responseData']['shop']['shop_name'] = $shop_name;
                    $output['responseData']['shop']['shop_description'] = $row1['shop_description'];
                    $output['responseData']['shop']['shop_address'] = $row1['shop_address'];
                    $output['responseData']['shop']['latitude'] = (float)$row1['latitude'];
                    $output['responseData']['shop']['longitude'] = (float)$row1['longitude'];
                    $output['responseData']['shop']['preparation_time'] = (int)$row['preparation_time'];
                }

                $sql1 = "SELECT * FROM order_detail WHERE order_id='$order_id' AND product_id!=0";
                $result1 = $conn->query($sql1);
                if($result1->num_rows){
                    $i = 0;
                    while($row1 = $result1->fetch_assoc()){
                        $addon = array();
                        $output['responseData']['product'][$i]['product_id'] = (int)$row1['product_id'];
                        $output['responseData']['product'][$i]['product_name'] = $row1['name']. ' ('. $row1['product_variation_name'] .')';
                        $output['responseData']['product'][$i]['product_variation_name'] = $row1['product_variation_name'];
                        $output['responseData']['product'][$i]['product_price'] = (int)$row1['product_price'];
                        $output['responseData']['product'][$i]['quantity'] = (int)$row1['quantity'];

                        $addon_name = explode(',', $row1['addon_name']);
                        $addon_price = explode(',', $row1['addon_price']);
                        $addon_id = explode(',', $row1['addon_id']);
                        $addon_count = count($addon_price);
                        $j = 0;
                        if($row1['addon_id']){
                            for ($k=0; $k < $addon_count; $k++) { 
                                $addon_total_price += $row1['addon_price'];
                                if($addon_id[$k] == ""){ continue; }
                                $addon[$j]['addon_id'] = (int)$addon_id[$k];
                                $addon[$j]['addon_name'] = $addon_name[$k];
                                $addon[$j]['addon_price'] = (int)$addon_price[$k];
    
                                $j++;
                            }
                        }
                        $output['responseData']['product'][$i]['addon'] = $addon; 
                        
                        $i++;
                    }
                } else{
                    $output['responseData']['product'] = [];
                }

                $sql1 = "SELECT * FROM order_detail WHERE order_id='$order_id' AND combo_id!=0";
                $result1 = $conn->query($sql1);
                if($result1->num_rows){
                    $i = 0;
                    while($row1 = $result1->fetch_assoc()){
                        $combo_id = $row1['combo_id'];
                        $products = array();
    
                        $sql2 = "SELECT * FROM combo_products WHERE combo_id='$combo_id'";
                        $result2 = $conn->query($sql2);
                        $j = 0;
                        while($row2 = $result2->fetch_assoc()){
                            $currentProduct = $row2['combo_product_id'];
    
                            $sql3 = "SELECT * FROM product WHERE product_id='$currentProduct'";
                            $result3 = $conn->query($sql3);
                            $row3 = $result3->fetch_assoc();
    
                            $products[$j]['name'] = $row3['product_name'];
    
                            $j++;
                        }
    
                        $output['responseData']['combo'][$i]['combo_id'] = (int)$row1['combo_id'];
                        $output['responseData']['combo'][$i]['combo_name'] = $row1['name'];
                        $output['responseData']['combo'][$i]['combo_price'] = (int)$row1['product_price'];
                        $output['responseData']['combo'][$i]['quantity'] = (int)$row1['quantity'];
                        $output['responseData']['combo'][$i]['product'] = $products;
                    }
                } else{
                    $output['responseData']['combo'] = [];
                }

                if($delivery_partner_id){
                    $sql1 = "SELECT * FROM login WHERE login_id='$delivery_partner_id'";
                    $result1 = $conn->query($sql1);
                    $row1 = $result1->fetch_assoc();

                    $delivery_partner_name = $row1['login_name'];
                    $delivery_partner_phone_number = $row1['login_phone_number'];

                    $sql1 = "SELECT * FROM delivery_partner WHERE login_id='$delivery_partner_id'";
                    $result1 = $conn->query($sql1);
                    $row1 = $result1->fetch_assoc();

                    $delivery_partner_image = $row1['delivery_partner_image'];

                    $sql2 = "SELECT * FROM delivery_partner_rating WHERE delivery_partner_id = $delivery_partner_id";
                    $result2 = $conn->query($sql2);
                    $totalRating = $result2->fetch_assoc();

                    $sql2 = "SELECT * FROM delivery_partner_rating WHERE delivery_partner_id = $delivery_partner_id AND order_id = $order_id";
                    $result2 = $conn->query($sql2);
                    $orderRating = $result2->fetch_assoc();
                } else{
                    $row1['delivery_partner_id'] = 0;
                    $delivery_partner_name = '';
                    $delivery_partner_phone_number = '';
                    $delivery_partner_image = '';
                    $row1['delivery_partner_latitude'] = 0;
                    $row1['delivery_partner_longitude'] = 0;
                    $totalRating = 0;
                    $orderRating = 0;
                }

                $output['responseData']['delivery_partner']['delivery_partner_id'] = (int)$row1['delivery_partner_id'];
                $output['responseData']['delivery_partner']['name'] = $delivery_partner_name;
                $output['responseData']['delivery_partner']['phone'] = $delivery_partner_phone_number;
                $output['responseData']['delivery_partner']['delivery_partner_image'] = $delivery_partner_image;
                $output['responseData']['delivery_partner']['latitude'] = (float)$row1['delivery_partner_latitude'];
                $output['responseData']['delivery_partner']['longitude'] = (float)$row1['delivery_partner_longitude'];
                $output['responseData']['delivery_partner']['review_count'] = $totalRating;
                $output['responseData']['delivery_partner']['delivery_rating'] = $orderRating;
                $output['status'] = true;
                
            } else{
                http_response_code(404);
                $output['status'] = false;
            }
        } else{
            http_response_code(403);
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