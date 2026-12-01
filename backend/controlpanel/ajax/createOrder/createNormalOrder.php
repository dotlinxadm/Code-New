<?php
    include('../../include/connection.php');
    date_default_timezone_set("Asia/Dubai");

	$output = array();

    header("content-type: appication/json");

    if(isset($_POST['products'])){
		$products = $_POST["products"];
		$shop = $_POST["shop"];
		$charges = $_POST["charges"];
		$deliveryAddress = $_POST["deliveryAddress"];
		$total_amount = $_POST["total_amount"];
		$product_total = $_POST["product_total"];
		$payment_method = $_POST["payment_method"];

        if($payment_method == 1){
            $message = 'Cash On Delivery';
        } else{
            $message = 'Online Delivery';
        }

        $offer_id = 0;
        $offer_coupon_code = '';
        $offer_amount = 0;
        $delivery_type = 0;
        $order_status = 2;
        $payment_status = 1;
        $os = 3;
        $order_from = 'D';
        $tax_amount = 0;
        $tax = $charges['tax'];
        $delivery_charge = (int)$charges['delivery_charge'];
        $packing_charge = (int)$charges['packing_charge'];
        $peak_charge = (int)$charges['peak_charge'];
        $surge_charge = (int)$charges['surge_charge'];
        $shop_id = $shop['shop_id'];
        $city_id = $shop['shop_city_id'];
        $area_id = $shop['shop_area_id'];
        $preparation_time = $shop['shop_preparation_time'];
        $user_id = $deliveryAddress['user_id'];
        $user_address_id = $deliveryAddress['user_address_id'];
        $user_address_details = $deliveryAddress['user_address_details'];
        $user_latitude = $deliveryAddress['user_address_latitude'];
        $user_longitude = $deliveryAddress['user_address_longitude'];

        $order_date = date('Y-m-d');
        $order_time = date('H:i:s');

        $sql = "SELECT order_id FROM orders ORDER BY order_id DESC LIMIT 1";
        $result = $conn->query($sql);
        $row = $result->fetch_assoc();

        $existingOrderId = $row['order_id'] + 1;

        $order_string = 'SP'.$order_from.date('dmy').$existingOrderId;

        $calculated_product_total = 0;
        for($i=0;$i<count($products);$i++){
            $productPrice = $products[$i]['product_price']['product_price'];
            $quantity = $products[$i]['quantity'];

            $calculated_product_total += ($productPrice * $quantity);
        }

        if($product_total == $calculated_product_total){
            $tax_amount = round(($product_total * $tax) / 100);
            $calculated_total_amount = $product_total + $tax_amount + $delivery_charge + $packing_charge + $peak_charge + $surge_charge;
    
            if($total_amount == $calculated_total_amount){
                $pack = $tax = $coupon = 0;
        
                $sql = "SELECT packing_check,tax_check FROM shop WHERE login_id='$shop_id'";
                $result = $conn->query($sql);
                $shop = $result->fetch_assoc();
        
                if(!$shop['packing_check']){
                    $pack = $packing_charge;
                }
        
                if(!$shop['tax_check']){
                    $tax = $tax_amount;
                }
        
                if($offer_id){
                    $sql1 = "SELECT * FROM offer WHERE offer_id=$offer_id";
                    $result1 = $conn->query($sql1);
                    if($result1->num_rows){
                        $offerTable = $result1->fetch_assoc();
        
                        if($offerTable['for_shop']){
                            $coupon = $offer_amount;
                        }
                    }
                }
        
                $sql = "INSERT INTO orders (order_string,user_id,shop_id,city_id,area_id,user_address_id,user_address_details,user_latitude,user_longitude,order_date,order_time,delivery_type,total_amount,product_total,delivery_charge,packing_charge,tax_amount,offer_id,offer_code,offer_amount,order_status,payment_status,payment_method,os,peak_charge,preparation_time,surge_charge,failed_msg,super_admin_notification) VALUES ('$order_string','$user_id','$shop_id','$city_id','$area_id','$user_address_id','$user_address_details','$user_latitude','$user_longitude','$order_date','$order_time','$delivery_type','$total_amount','$product_total','$delivery_charge','$packing_charge','$tax_amount','$offer_id','$offer_coupon_code','$offer_amount','$order_status','$payment_status','$payment_method','$os','$peak_charge','$preparation_time','$surge_charge','$message','1')";
                if($conn->query($sql) === TRUE){
                    $order_id = $conn->insert_id;
        
                    $check = 1;
                    $variation_purchasing_amount = 0;
                    if(count($products)){
                        for($i=0;$i<count($products);$i++){
                            $product_id = $products[$i]['product_id'];
                            $product_name = mysqli_real_escape_string($conn, $products[$i]['product_name']);
                            $variation_id = $products[$i]['product_price']['product_variation_id'];
                            $quantity = $products[$i]['quantity'];
                            $pro_var_purchasing_amount = $products[$i]['product_price']['purchasing_amount'];
                            $pro_var_selling_amount = $products[$i]['product_price']['product_price'];
        
                            $product_variation_name = $products[$i]['product_price']['product_variation_name'].' '.$products[$i]['product_price']['product_variation_unit_name'];
                            $product_price = $pro_var_selling_amount;
                            $purchasing_amount = $pro_var_purchasing_amount * $quantity;
                            $variation_purchasing_amount += $pro_var_purchasing_amount * $quantity;
        
                            $sql = "INSERT INTO order_detail (order_id,purchasing_amount,product_id,variation_id,name,product_variation_name,product_price,quantity,order_date) VALUES ('$order_id','$purchasing_amount','$product_id','$variation_id','$product_name','$product_variation_name','$product_price','$quantity','$order_date')";
                            if($conn->query($sql) !== TRUE){
                                $check = 0;
                            }
                        }
                    }
        
                    if($check){
                        $shopWallet = $variation_purchasing_amount + $pack + $tax - $coupon;
        
                        $sql = "UPDATE orders SET product_purchase_total='$variation_purchasing_amount',overall_earn='$shopWallet' WHERE order_id='$order_id'";
                        $conn->query($sql);
        
                        $output['status'] = true;
                        $output['order_id'] = (int)$order_id;
                        $output['order_string'] = $order_string;
                    } else{
                        $sql = "DELETE FROM orders WHERE order_id='$order_id'";
                        if($conn->query($sql) === TRUE){
                            $output['status'] = false;
                            $output['message'] = "Something went wrong! Order Deleted!";
                        } else{
                            $output['status'] = false;
                            $output['message'] = "Something went wrong!";
                        }
                    }
                } else{
                    $output['status'] = false;
                    $output['q'] = $sql;
                }
            } else{
                $output['status'] = false;
                $output['message'] = 'Total amount mismatch';
            }
        } else{
            $output['status'] = false;
            $output['message'] = 'Product total mismatch';
        }
	} else{
        $output['status'] = false;
        $output['message'] = 'Bad Request';
    }

	echo json_encode($output);
?>