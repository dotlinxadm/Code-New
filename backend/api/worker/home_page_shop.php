<?php
    function getShopHomePage($conn,$login_id,$user_id = 0,$km = 0,$from = 'app'){
        date_default_timezone_set("Asia/Dubai");
        $out = array();
        $currentTime = strtotime(date('h:i A'));

        $out['shop_id'] = (int)$login_id;

        $sql = "SELECT login_name,login_phone_number FROM login WHERE login_id='$login_id'";
        $result = $conn->query($sql);
        $row = $result->fetch_assoc();
        
        $out['shop_name'] = $row['login_name'];
        $out['mobile_number'] = $row['login_phone_number'];

        $sql = "SELECT city_id,area_id,service_id,self_pickup_status,shop_status,open_time,close_time,shop_image,shop_location,banner_image,shop_address,shop_description,top_brand,license,for_two,preparation_time,self_pickup_status,shop_no_delivery_charge_status,tax,exclusive,minimum_order,packing_charge,max_preparation_time FROM shop WHERE login_id='$login_id'";
        $result = $conn->query($sql);
        $row = $result->fetch_assoc();

        $city_id = $row['city_id'];
        $area_id = $row['area_id'];
        $service_id = $row['service_id'];

        $self_pickup_status = $row['self_pickup_status'];
        $shop_no_delivery_charge_status = $row['shop_no_delivery_charge_status'];
        $shop_status = $row['shop_status'];
        $openTime = strtotime($row['open_time'] ?? '');
        $closeTime = strtotime($row['close_time'] ?? '');

        // $sql1 = "SELECT * FROM product WHERE login_id='$login_id' AND product_type='Non Veg'";
        // $result1 = $conn->query($sql1);
        // if($result1->num_rows > 0){
        //     $out['is_veg'] = 0;
        // } else{
        //     $out['is_veg'] = 1;
        // }

        $sql2 = "SELECT * FROM service WHERE service_id='$service_id'";
        $result2 = $conn->query($sql2);
        $serviceTable = $result2->fetch_assoc();

        $out['shop_image'] = $row['shop_image'];
        // $out['shop_location'] = $row['shop_location'];
        // $out['shop_banner'] = $row['banner_image'];
        $out['shop_address'] = $row['shop_address'];
        // $out['shop_description'] = $row['shop_description'];
        $out['shop_city_id'] = $city_id;
        $out['shop_area_id'] = $area_id;
        $out['service_id'] = $service_id;
        $out['service_name'] = $serviceTable['service_name'];
        $out['shop_status'] = $shop_status;
        $out['shop_no_delivery_charge_status'] = $shop_no_delivery_charge_status;
        // $out['shop_brand'] = (int)$row['top_brand'];
        // $out['shop_license'] = (int)$row['license'];
        // $out['shop_for_two'] = (int)$row['for_two'];
        // $out['shop_preparation_time'] = (int)$row['preparation_time'];
        // $out['self_pickup_status'] = (int)$row['self_pickup_status'];
        // $out['shop_distance'] = round($km).' Km';
        // $out['shop_tax'] = $row['tax'];
        // $out['shop_exclusive'] = (int)$row['exclusive'];
        // $out['shop_minimum_order'] = $row['minimum_order'];
        // $out['shop_packing_charge'] = $row['packing_charge'];
        // $out['maximum_preparation'] = $row['max_preparation_time'];
        // $out['shop_rating'] = 0;
        // $out['shop_recommended'] = getShopRecommendedHomePage($conn,$login_id);
        // $out['shop_recommended'] = 0;
        // $out['shop_combo'] = getShopComboHomePage($conn,$login_id);
        // $out['shop_combo'] = 0;
        // if($from == 'app'){
        //     $out['shop_coupon'] = getShopCouponHomePage($conn,$login_id,$city_id,$user_id);
        //     // $out['shop_coupon'] = [];
    
        //     if($shop_status == 1){
        //         if(($openTime <= $currentTime) && ($closeTime >= $currentTime)){
        //             $out['shop_status'] = 1;
        //             $out['shop_message'] = 'Available';
        //         } else{
        //             $out['shop_status'] = 0;
        //             $out['shop_message'] = 'Shop opens at '.date('h:i A', $openTime);
        //         }
        //     } else{
        //         if($openTime <= $currentTime){
        //             $out['shop_status'] = 0;
        //             $out['shop_message'] = 'Shop opens tomorrow at '.date('h:i A', $openTime);
        //         } else{
        //             $out['shop_status'] = 0;
        //             $out['shop_message'] = 'Shop opens at '.date('h:i A', $openTime);
        //         }
        //     }
        // }

        // if($out['shop_status']){
            return $out;
        // }
    }

    function getShopCouponHomePage($conn,$login_id,$city_id,$user_id){
        date_default_timezone_set("Asia/Dubai");
        $today = date('Y-m-d');
        $out = array();
        $order_count = 0;

        if($user_id){
            $sql1 = "SELECT order_id FROM orders WHERE user_id='$user_id' AND order_status>1";
            $result1 = $conn->query($sql1);
            $order_count = $result1->num_rows;
        }

        $i = 0;

        $sql = "SELECT * FROM offer_details WHERE login_id='$login_id' OR login_id=0";
        $result = $conn->query($sql);
        while($row = $result->fetch_assoc()){
            if($row['city_id'] == $city_id){
                $offer_id = $row['offer_id'];
                $check = 0;

                if($user_id){
                    $sql1 = "SELECT * FROM orders WHERE user_id='$user_id' AND order_status>1";
                    $result1 = $conn->query($sql1);
                    if($result1->num_rows == 0){
                        $sql1 = "SELECT * FROM offer WHERE offer_inapp_status=1 AND offer_status=1 AND (validity >= '$today' OR validity IS NULL) AND offer_id='$offer_id'";
                    } else{
                        $sql1 = "SELECT * FROM offer WHERE offer_inapp_status=1 AND offer_status=1 AND (validity >= '$today' OR validity IS NULL) AND first_order_status=0 AND offer_id='$offer_id'";
                    }
                } else{
                    $sql1 = "SELECT * FROM offer WHERE offer_inapp_status=1 AND offer_status=1 AND (validity >= '$today' OR validity IS NULL) AND offer_id='$offer_id'";
                }
                $result1 = $conn->query($sql1);
                if($result1->num_rows){
                    $row1 = $result1->fetch_assoc();
    
                    if($row1['first_order_limit']){
                        if($row1['first_order_limit'] >= $order_count){
                            $check = 1;
                        }
                    } else{
                        $check = 1;
                    }
    
                    if($check){
                        $out[$i] = getCoupon($conn,$row1);
    
                        $i++;
                    }
                }
            }
        }
        
        return $out;
    }

    function getShopTimingHomePage($conn,$login_id){
        date_default_timezone_set("Asia/Dubai");
        $out = array();

        $sql = "SELECT open_time,close_time FROM shop WHERE login_id='$login_id'";
        $result = $conn->query($sql);
        $row = $result->fetch_assoc();

        $currentTime = strtotime(date('h:i A'));

        $openTime = strtotime($row['open_time']);
        $closeTime = strtotime($row['close_time']);

        if(($openTime <= $currentTime) && ($closeTime >= $currentTime)){
            $out['shop_status'] = TRUE;
        } else{
            $out['shop_status'] = FALSE;
        }

        return $out;
    }

    function getShopComboHomePage($conn,$login_id){
        $shop_combo = 0;

        $sql = "SELECT * FROM combos WHERE login_id='$login_id' AND combo_status=1";
        $result = $conn->query($sql);
        if($result->num_rows > 0){
            $shop_combo = 1;
        }

        return (int)$shop_combo;
    }

    function getShopRecommendedHomePage($conn,$login_id){
        $product_recommended = 0;

        $sql = "SELECT product.* FROM product JOIN category ON product.category_id = category.category_id WHERE product.login_id='$login_id' AND product_recommended=1 AND product_status=1";
        $result = $conn->query($sql);
        if($result->num_rows > 0){
            $product_recommended = 1;
        }

        return (int)$product_recommended;
    }

    function getTommorrowDeliveryStatus($conn,$login_id){
        $tomorrow_delivery_status = 0;

        $sql = "SELECT * FROM product WHERE login_id='$login_id' AND tomorrow_delivery_status=1 AND product_status=1";
        $result = $conn->query($sql);
        if($result->num_rows > 0){
            $tomorrow_delivery_status = 1;
        }

        return (int)$tomorrow_delivery_status;
    }

    function getShopRatingHomePage($conn,$login_id){
        $rating = 0;
        $count = 0;

        $sql = "SELECT rating_value FROM order_rating WHERE shop_id='$login_id'";
        $result = $conn->query($sql);
        if($result->num_rows > 0){
            while($row = $result->fetch_assoc()){
                $rating += $row['rating_value'];
                $count++;
            }
        }

        if($count){
            return (float)round($rating / $count, 2);
        } else{
            return 3.8;
        }
    }
?>