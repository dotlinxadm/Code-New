<?php
    date_default_timezone_set("Asia/Dubai");

    function getProduct($conn,$row,$user_id = 0){
        $out = array();
        $product_type = 1;

        $product_id = $row['product_id'];
        $service_id = $row['service_id'];
        $login_id = $row['login_id'];
        $product_disable = $row['product_disable'];

        $combo_status = 0;

        // $sql1= "SELECT * FROM combo_products WHERE combo_products_id='$product_id'";
        // $result1 = $conn->query($sql1);
        // if($result1->num_rows){
        //     $combo_status = 1;
        // }

        $sql1 = "SELECT * FROM login WHERE login_id='$login_id'";
        $result1 = $conn->query($sql1);
        $row1 = $result1->fetch_assoc();

        $sql12 = "SELECT shop_image FROM shop WHERE login_id='$login_id'";
        $result12 = $conn->query($sql12);
        $row12 = $result12->fetch_assoc();

        if($row['product_type'] == "Non Veg" || $row['product_type'] == "Non - Veg"){
            $product_type = 0;
        }

        $out['product_id'] = (int)$product_id;
        $out['product_name'] = $row['product_name'];
        $out['product_image'] = $row['product_image'];
        // $out['product_type'] = (int)$product_type;
        // $out['product_description'] = $row['product_description'];
        // $out['product_recommended'] = (int)$row['product_recommended'];
        $out['service'] = getService($conn,$service_id);
        $out['category'] = getCategory($conn,$row['category_id']);
        $out['shop_id'] = (int)$row['login_id'];
        $out['shop_name'] = $row1['login_name'];
        $out['shop_image'] = $row12['shop_image'];
        $out['city_id'] = (int)$row1['city_id'];
        $out['product_price'] = getProductVariation($conn,$product_id,$user_id);
        // $out['product_addon'] = getProductAddon($conn,$product_id);
        // $out['product_disable'] = (int)$product_disable;

        if($row['product_status'] == 1){
            // $timingCheck = getProductTiming($conn,$product_id);

            // $out['product_status'] = $timingCheck['status'];
            // $out['product_message'] = $timingCheck['message'];
            $out['product_status'] = 1;
            $out['product_message'] = "Available";
        } else{
            $out['product_status'] = 0;
            $out['product_message'] = 'Out of Stock';
        }

        return $out;
    }

    function getProductVariation($conn,$product_id,$user_id){
        $out = array();

        $sql = "SELECT * FROM product_variation WHERE product_id='$product_id'";
        $result = $conn->query($sql);
        $i = 0;
        while($row = $result->fetch_assoc()){
            $unit_id = $row['product_variation_unit_id'];
            $product_variation_id = $row['product_variation_id'];

            $out[$i]['product_variation_id'] = (int)$row['product_variation_id'];
            $out[$i]['product_variation_name'] = $row['product_variation_name'];

            $sql1 = "SELECT * FROM unit WHERE unit_id='$unit_id'";
            $result1 = $conn->query($sql1);
            if($result1->num_rows){
                $row1 = $result1->fetch_assoc();

                $out[$i]['product_variation_unit_name'] = $row1['unit_name'];
            } else{
                $out[$i]['product_variation_unit_name'] = '';
            }
            $sql10 = "SELECT * FROM cart WHERE user_id='$user_id' AND product_id='$product_id' AND variation_id='$product_variation_id'";
            $result10 = $conn->query($sql10);
            if($result10->num_rows){
                $row10 = $result10->fetch_assoc();

                $out[$i]['qty'] = $row10['qty'];
            } else{
                $out[$i]['qty'] = '0';
            }

            $out[$i]['purchasing_amount'] = $row['variation_purchasing_amount'];
            $out[$i]['availability'] = (int)$row['availability'];
            // $out[$i]['product_price'] = $row['variation_selling_amt'];

            $i++;
        }

        return $out;
    }

    function getProductAddon($conn,$product_id){
        $out = array();

        $sql = "SELECT * FROM product_addon WHERE product_id='$product_id'";
        $result = $conn->query($sql);
        $i = 0;
        while($row = $result->fetch_assoc()){
            $addon_id = $row['addon_id'];

            $sql1 = "SELECT * FROM addon WHERE addon_id='$addon_id' AND addon_status=1";
            $result1 = $conn->query($sql1);
            if($result1->num_rows){
                $row1 = $result1->fetch_assoc();

                $out[$i]['addon_id'] = (int)$row1['addon_id'];
                $out[$i]['addon_name'] = $row1['addon_name'];
                $out[$i]['addon_price'] = (int)$row1['addon_price'];

                $i++;
            }
        }

        return $out;
    }

    function getProductTiming($conn,$product_id){
        $out = $timingArray = $inarray = $outarray = array();
        $nowTime = strtotime(date('H:i:s'));

        $sql = "SELECT * FROM product_timing WHERE product_id='$product_id'";
        $result = $conn->query($sql);
        $i = 0;
        while($row = $result->fetch_assoc()){
            $timing_id = $row['timing_id'];

            $sql1 = "SELECT * FROM timing WHERE timing_id='$timing_id'";
            $result1 = $conn->query($sql1);
            $row1 = $result1->fetch_assoc();

            $timingArray[$timing_id] = $row1['intime'];
        }

        asort($timingArray);

        foreach($timingArray as $timing_id => $intime){
            $sql = "SELECT * FROM timing WHERE timing_id='$timing_id'";
            $result = $conn->query($sql);
            $row = $result->fetch_assoc();

            array_push($inarray,$row["intime"]);
            array_push($outarray,$row["outtime"]);
        }

        $incount = count($inarray);

        $temp = $incount - 1;

        $available = $finder = 0;

        for($t=0;$t<$incount;$t++){
            $inTime = strtotime($inarray[$t]);
            $outTime = strtotime($outarray[$t]);

            $ta = $t + 1;

            $time1 = $nowTime - $inTime;
            $time2 = $outTime - $nowTime;

            if(($time1 >= 0) && ($time2 >= 0)){
                $available = 1;
            } else{
                if($available != 1 && $finder == 0){
                    if($t == $temp){
                        $finder = $incount;
                    } else{
                        $inTime = strtotime($outarray[$t]);
                        $outTime = strtotime($inarray[$ta]);

                        $time1 = $nowTime - $inTime;
                        $time2 = $outTime - $nowTime;

                        if(($time1 >= 0) && ($time2 >= 0)){
                            $finder = $ta;
                        }
                    }
                }
            }
        }

        if($available != 1){
            if($finder == $incount){
                $date2 = strtotime($inarray['0']);

                $time1 = $date2 - $nowTime;

                if($time1 >= 0){
                    $msg = "Available After ".date('h:i A', strtotime($inarray['0']));
                } else{
                    $msg = "Available After Tomorrow ".date('h:i A', strtotime($inarray['0']));
                }
            } else{
                $msg = "Available After ".date('h:i A', strtotime($inarray[$finder]));
            }
        } else{
            $msg = "Available";
        }

        $out['status'] = $available;
        $out['message'] = $msg;

        return $out;
    }
?>