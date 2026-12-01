<?php
    include('../../include/connection.php');
    date_default_timezone_set("Asia/Dubai");

	$output = array();

    header("content-type: appication/json");

    if(isset($_POST['products'])){
        $pickupAddress = $_POST["pickupAddress"];
		$deliveryAddress = $_POST["deliveryAddress"];
		$products = $_POST["products"];
		$city_id = $_POST["city_id"];
		$delivery_charge = $_POST["delivery_charge"];
		$packing_charge = $_POST["packing_charge"];
		$peak_charge = $_POST["peak_charge"];
		$surge_charge = $_POST["surge_charge"];
		$product_total = $_POST["product_total"];
		$total_amount = $_POST["total_amount"];
		$payment_method = $_POST["payment_method"];

        if($payment_method == 1){
            $message = 'Cash On Delivery';
        } else{
            $message = 'Online Delivery';
        }


        $delivery_type = 0;
        $order_status = 2;
        $payment_status = 1;
        $os = 3;
        $order_from = 'D';

        $user_id = $deliveryAddress['user_id'];

        $pickup_address_id = $pickupAddress['user_address_id'];
        $pickup_address_details = $pickupAddress['user_address_details'];
        $pickup_latitude = $pickupAddress['user_address_latitude'];
        $pickup_longitude = $pickupAddress['user_address_longitude'];

        $delivery_address_id = $deliveryAddress['user_address_id'];
        $delivery_address_details = $deliveryAddress['user_address_details'];
        $delivery_latitude = $deliveryAddress['user_address_latitude'];
        $delivery_longitude = $deliveryAddress['user_address_longitude'];

        $order_date = date('Y-m-d');
        $order_time = date('H:i:s');

        $sql = "SELECT order_id FROM other_orders ORDER BY order_id DESC LIMIT 1";
        $result = $conn->query($sql);
        $row = $result->fetch_assoc();

        $existingOrderId = $row['order_id'] + 1;

        $order_string = 'SPO'.$order_from.date('dmy').$existingOrderId;

        $calculated_product_total = 0;
        for($i=0;$i<count($products);$i++){
            $productPrice = $products[$i]['product_price'];
            $quantity = $products[$i]['quantity'];

            $calculated_product_total += ($productPrice * $quantity);
        }

        if($product_total == $calculated_product_total){
            $calculated_total_amount = $product_total + $delivery_charge + $packing_charge + $peak_charge + $surge_charge;

            if($total_amount == $calculated_total_amount){
                $sql = "INSERT INTO other_orders (order_string,user_id,city_id,pickup_address_details,pickup_latitude,pickup_longitude,delivery_address_details,delivery_latitude,delivery_longitude,order_date,order_time,delivery_type,total_amount,product_total,delivery_charge,packing_charge,order_status,payment_status,payment_method,os,peak_charge,surge_charge,payment_msg) VALUES ('$order_string','$user_id','$city_id','$pickup_address_details','$pickup_latitude','$pickup_longitude','$delivery_address_details','$delivery_latitude','$delivery_longitude','$order_date','$order_time','$delivery_type','$total_amount','$product_total','$delivery_charge','$packing_charge','$order_status','$payment_status','$payment_method','$os','$peak_charge','$surge_charge','$message')";
                if($conn->query($sql) === TRUE){
                    $order_id = $conn->insert_id;
        
                    $check = 1;
                    if(count($products)){
                        for($i=0;$i<count($products);$i++){
                            $product_name = mysqli_real_escape_string($conn, $products[$i]['product_name']);
                            $quantity = $products[$i]['quantity'];
                            $product_price = $products[$i]['product_price'];
        
                            $sql = "INSERT INTO other_order_detail (order_id,name,product_price,quantity,order_date) VALUES ('$order_id','$product_name','$product_price','$quantity','$order_date')";
                            if($conn->query($sql) !== TRUE){
                                $check = 0;
                            }
                        }
                    }

                    if($check){
                        $output['status'] = true;
                        $output['order_id'] = (int)$order_id;
                        $output['order_string'] = $order_string;
                    } else{
                        $sql = "DELETE FROM other_orders WHERE order_id='$order_id'";
                        if($conn->query($sql) === TRUE){
                            $sql = "DELETE FROM other_order_detail WHERE order_id='$order_id'";
                            if($conn->query($sql) === TRUE){
                                $output['status'] = false;
                                $output['message'] = "Something went wrong! Order Deleted!";
                            } else{
                                $output['status'] = false;
                                $output['message'] = "Something went wrong!";
                            }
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