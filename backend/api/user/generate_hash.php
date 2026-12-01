<?php
    include("import.php");
    date_default_timezone_set("Asia/Dubai");

    if(!empty($header['authorization'])){
		$token = $header['authorization'];

		$responceData = checkAndGenerateToken($conn,$token);

		if($responceData['status']){
			$user_id = $responceData['user_id'];
			$responceToken = $responceData['token'];

			header('authorization: ' . $responceToken);

            if(!empty($data->shop_id)){
                $login_id = $data->shop_id;
                $user_address_id = $data->address_id;
                $productArray = $data->products;
                $comboArray = $data->combos;
                $offer_id = $data->coupon_id;
                $coupon_amount = $data->coupon_discount;
                $tip_amount = $data->tip_amount;
                $product_total = $data->product_total;
                $order_total = $data->order_total;
                $delivery_type = $data->delivery_type;
                $peak_charge = $data->peak_charge;
                $surge_charge = $data->surge_charge;
                $wallet_status = $data->wallet_status;
                $wallet_amount = $data->wallet_amount;
                $coupon_type = $data->select_offer;
                $user_latitude = $data->user_latitude;
                $user_longitude = $data->user_longitude;

                $total = 0;

                $sql = "SELECT * FROM user WHERE user_id=$user_id AND user_login_status=1";
                $result = $conn->query($sql);
                if($result->num_rows > 0){
                    $sql = "SELECT * FROM shop WHERE login_id='$login_id' AND shop_status=1";
                    $result = $conn->query($sql);
                    if($result->num_rows){
                        $row = $result->fetch_assoc();

                        $calculatedProductPackingCharge = 0;

                        $product_packing_check = $row['product_packing_check'];

                        if(!$product_packing_check){
                            $calculatedProductPackingCharge = $row['packing_charge'];
                        }

                        $city_id = $row['city_id'];
                        $area_id = $row['area_id'];
                        $tax = $row['tax'];

                        $shop_latitude = $row['latitude'];
                        $shop_longitude = $row['longitude'];
                        // $delivery_charge = $row['delivery_charge'];
                        // $increment = $row['increment'];
                        // $minimum_distance = $row['minimum_distance'];
                        $serviceable_range = $row['serviceable_range'];

                        $sql2 = "SELECT * FROM city WHERE city_id = $city_id AND city_status=1";
                        $result2 = $conn->query($sql2);
                        if($result2->num_rows){
                            $sql2 = "SELECT * FROM area WHERE login_id = $area_id AND area_status=1";
                            $result2 = $conn->query($sql2);
                            if($result2->num_rows){
                                $areaTable = $result2->fetch_assoc();
        
                                $delivery_charge = $areaTable['delivery_charge'];
                                $increment = $areaTable['increment'];
                                $minimum_distance = $areaTable['minimum_distance'];
        
                                if(getShopTiming($conn,$login_id)['shop_status']){
                                    $productChecker = $comboChecker = $offerChecker = 1;
                                    $productMsg = $comboMsg = '';
        
                                    if(count($productArray)){
                                        foreach($productArray AS $products){
                                            if($productChecker){
                                                $product_id = $products->id;
                                                $product_variation_id = $products->variation_id;
                                                $quantity = $products->quantity;
                                                $addonArray = $products->selected_addons;
        
                                                $sql = "SELECT * FROM product WHERE product_id='$product_id' AND product_status=1 AND login_id='$login_id' AND product_disable=0";
                                                $result = $conn->query($sql);
                                                if($result->num_rows){
                                                    $row = $result->fetch_assoc();
        
                                                    if($product_packing_check){
                                                        $calculatedProductPackingCharge += ($row['packing_charge'] * $quantity);
                                                    }
        
                                                    $sql = "SELECT * FROM product_variation WHERE product_variation_id='$product_variation_id' AND product_id='$product_id'";
                                                    $result = $conn->query($sql);
                                                    if($result->num_rows){
                                                        $row = $result->fetch_assoc();
        
                                                        $total += ($quantity * $row['variation_selling_amt']);
                                                        if(count($addonArray)){
                                                            foreach($addonArray AS $addons){
                                                                if($productChecker){
                                                                    $addon_id = $addons->addon_id;
        
                                                                    $sql = "SELECT * FROM product_addon WHERE addon_id='$addon_id' AND product_id='$product_id'";
                                                                    $result = $conn->query($sql);
                                                                    if($result->num_rows){
                                                                        $sql = "SELECT * FROM addon WHERE addon_id='$addon_id' AND addon_status=1";
                                                                        $result = $conn->query($sql);
                                                                        if($result->num_rows){
                                                                            $row = $result->fetch_assoc();
        
                                                                            $output['addon'] = ($quantity * $row['addon_price']);
                                                                            $total += ($quantity * $row['addon_price']);
                                                                        } else{
                                                                            $productChecker = 0;
                                                                            $productMsg = 'Addon not available';
                                                                        }
                                                                    } else{
                                                                        $productChecker = 0;
                                                                        $productMsg = 'Invalid Addon';
                                                                    }
                                                                }
                                                            }
                                                        }
                                                    } else{
                                                        $productChecker = 0;
                                                        $productMsg = 'Mismatch price';
                                                    }
                                                } else{
                                                    $productChecker = 0;
                                                    $productMsg = 'Product not available';
                                                }
                                            }
                                        }
                                    }
        
                                    if($productChecker){
                                        if(count($comboArray)){
                                            foreach($comboArray AS $combos){
                                                if($comboChecker){
                                                    $combo_id = $combos->combo_id;
                                                    $quantity = $combos->quantity;
        
                                                    $sql = "SELECT * FROM combos WHERE login_id='$login_id' AND combo_id='$combo_id' AND combo_status=1";
                                                    $result = $conn->query($sql);
                                                    if($result->num_rows){
                                                        $row = $result->fetch_assoc();
        
                                                        if($product_packing_check){
                                                            $calculatedProductPackingCharge += ($row['packing_charge'] * $quantity);
                                                        }
        
                                                        $total += ($row['combo_price'] * $quantity);
                                                    } else{
                                                        $comboChecker = 0;
                                                        $comboMsg = 'Combo not available';
                                                    }
                                                }
                                            }
                                        }
        
                                        if($total == $product_total){
                                            if($comboChecker){
                                                $coupon_amount_check = 0;
        
                                                $DistanceCheck = 0;
        
                                                if(!$delivery_type){
                                                    $sql = "SELECT * FROM user_address WHERE user_id='$user_id' AND user_address_id='$user_address_id'";
                                                    $result = $conn->query($sql);
                                                    if($result->num_rows){
                                                        $row = $result->fetch_assoc();
        
                                                        $latitude = $row['user_address_latitude'];
                                                        $longitude = $row['user_address_longitude'];
        
                                                        $sql = "SELECT * FROM app_control";
                                                        $result = $conn->query($sql);
                                                        $row = $result->fetch_assoc();
        
                                                        $maximum_distance = $row['maximum_distance'];
        
                                                        $distance = getDistance($latitude,$longitude,$shop_latitude,$shop_longitude);
        
                                                        if($distance <= $serviceable_range){
                                                            $DistanceCheck = 1;
                                                            if($distance <= $minimum_distance){
                                                                $delivery_charge = (int)$delivery_charge;
                                                            }else{
                                                                $extra_distance = $distance - $minimum_distance;
                                                                $delivery_charge = (int)round(($extra_distance * $increment) + $delivery_charge);
                                                            }
                                                            $output['delivery_charge'] = $delivery_charge;
                                                        } else{
                                                            http_response_code(404);
                                                            $output['message'] = 'Service not Available for this location';
                                                        }
                                                    } else{
                                                        http_response_code(403);
                                                        $output['message'] = 'User address not found';
                                                    }
                                                } else{
                                                    $DistanceCheck = 1;
                                                    $delivery_charge = 0;
                                                }
        
                                                if($offer_id){
                                                    if($coupon_type){
                                                        $sql = "SELECT * FROM user_scratch_list WHERE user_id=$user_id AND scratch_cards_id='$offer_id'";
                                                        $result = $conn->query($sql);
                                                        if($result->num_rows > 0){
                                                            $sql = "SELECT * FROM scratch_cards WHERE scratch_cards_id='$offer_id'";
                                                            $result = $conn->query($sql);
                                                            $row = $result->fetch_assoc();
        
                                                            if($total >= $row['min_amount']){
                                                                $coupon_amount_check = round($total * $row['percentage'] / 100, 2);
                                                                if($coupon_amount_check > $row['max_amount']){
                                                                    $coupon_amount_check = $row['max_amount'];
                                                                    $output['coupon_amount'] = $coupon_amount_check;
                                                                }
                                                            } else{
                                                                $offerChecker = 0;
                                                            }
                                                        } else{
                                                            $offerChecker = 0;
                                                        }
                                                    } else{
                                                        $sql = "SELECT * FROM offer WHERE offer_id='$offer_id'";
                                                        $result = $conn->query($sql);
                                                        if($result->num_rows > 0){
                                                            $row = $result->fetch_assoc();
        
                                                            if($row['delivery_charge_status']){
                                                                $coupon_amount_check = $delivery_charge;
                                                            } else{
                                                                if($total >= $row['minimum_order_amount']){
                                                                    if($row['flat_amount']){
                                                                        $coupon_amount_check = $row['flat_amount'];
                                                                        $output['cou_amo'] = $coupon_amount_check;
                                                                    } else{
                                                                        $coupon_amount_check = round($total * $row['percentage'] / 100, 2);
                                                                        if($coupon_amount_check > $row['maximum_discount_amount']){
                                                                            $coupon_amount_check = $row['maximum_discount_amount'];
                                                                            $output['coupon_amount'] = $coupon_amount_check;
                                                                        }
                                                                    }
                                                                } else{
                                                                    $offerChecker = 0;
                                                                }
                                                            }
                                                        } else{
                                                            $offerChecker = 0;
                                                        }
                                                    }
                                                }
        
                                                if($offerChecker){
                                                    $coupon_amount_check = round($coupon_amount_check);
                                                    if($coupon_amount == $coupon_amount_check){
                                                        $total = round(($total * $tax / 100) + $total) - $coupon_amount_check;
        
                                                        $sql2 = "SELECT * FROM peak_charge WHERE login_id = $area_id AND status = 1";
                                                        $result2 = $conn->query($sql2);
                                                        if($result2->num_rows){
                                                            $row2 = $result2->fetch_assoc();
        
                                                            $calculatedPeakCharge = $row2['charge'];
                                                        } else{
                                                            $calculatedPeakCharge = 0;
                                                        }
        
                                                        $sql2 = "SELECT * FROM surge_charge WHERE login_id = $area_id AND status = 1";
                                                        $result2 = $conn->query($sql2);
                                                        if($result2->num_rows){
                                                            $row2 = $result2->fetch_assoc();
        
                                                            $calculatedSurgeCharge = $row2['charge'];
                                                        } else{
                                                            $calculatedSurgeCharge = 0;
                                                        }
        
                                                        if($peak_charge == $calculatedPeakCharge){
                                                            if($surge_charge == $calculatedSurgeCharge){
                                                                if($DistanceCheck){
                                                                    $total += $delivery_charge + $calculatedProductPackingCharge + $tip_amount + $peak_charge + $surge_charge;
                                                                    if($total == $order_total){
                                                                        $sql = "INSERT INTO cart_history (user_id,cart_data) VALUES ('$user_id','$generatedData')";
                                                                        if($conn->query($sql) === TRUE){
                                                                            $sql = "SELECT * FROM cart_history WHERE user_id='$user_id' ORDER BY cart_history_id DESC LIMIT 1";
                                                                            $result = $conn->query($sql);
                                                                            if($result->num_rows){
                                                                                $row = $result->fetch_assoc();
                
                                                                                $output['hash_id'] = (int)$row['cart_history_id'];
                                                                            } else{
                                                                                $output['total_amount'] = $sql;
                                                                            }
                                                                        }
                                                                    } else{
                                                                        http_response_code(403);
                                                                        $output['message'] = 'Invalid Total';
                                                                        $output['tot'] = $total;
                                                                    }
                                                                }
                                                            } else{
                                                                http_response_code(403);
                                                                $output['message'] = 'Invalid surge charge';
                                                                $output['calculated_surge_charge'] = $calculatedSurgeCharge;
                                                                $output['surge_charge'] = $surge_charge;
                                                            }
                                                        } else{
                                                            http_response_code(403);
                                                            $output['message'] = 'Invalid peak charge';
                                                            $output['calculated_peak_charge'] = $calculatedPeakCharge;
                                                            $output['peak_charge'] = $peak_charge;
                                                        }
                                                    } else{
                                                        http_response_code(403);
                                                        $output['d'] = $coupon_amount_check;
                                                        $output['message'] = 'Invalid Coupon Amount';
                                                    }
                                                } else{
                                                    http_response_code(403);
                                                    $output['message'] = 'Invalid Coupon';
                                                }
                                            } else{
                                                http_response_code(403);
                                                $output['message'] = $comboMsg;
                                            }
                                        } else{
                                            http_response_code(404);
                                            $output['message'] = 'Invalid Product total';
                                            $output['product_total'] = $total;
                                        }
                                    } else{
                                        http_response_code(403);
                                        $output['message'] = $productMsg;
                                    }
                                } else{
                                    http_response_code(403);
                                    $output['message'] = 'Shop turned off';
                                }
                            } else{
                                http_response_code(403);
                                $output['message'] = 'Service not available right now to this location';
                            }
                        } else{
                            http_response_code(403);
                            $output['message'] = 'Service not available right now to this location';
                        }
                    } else{
                        http_response_code(403);
                        $output['message'] = 'Shop turned off';
                    }
                } else{
                    http_response_code(403);
                    $output['message'] = 'User not found';
                }
            } else{
                http_response_code(400);
                $output['message'] = 'Bad request';
            }
        } else{
            http_response_code(401);
            $output['message'] = 'Invalid authentication';
        }
    } else{
        http_response_code(401);
        $output['message'] = 'Authentication missing';
    }

    echo json_encode($output);
?>