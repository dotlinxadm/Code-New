<?php
    include('include/connection.php');
    include("../api/onesignalUser.php");
    date_default_timezone_set("Asia/Dubai");

    if ((!in_array("6", $accessUserArray)) && $control_id != 0){
        header("Location: dashboard.php?err=No access to that page");
    }

    $today = date('Y-m-d');
    $nowtime = date("H:i:s");

    $pageName = 'Edit Order';
    $allorderActivation = 'active';
    $allorderToggle = 'true';

    $order_string = $_REQUEST['id'];

    $sql = "SELECT * FROM orders WHERE order_string='$order_string'";
    $result = $conn->query($sql);
    $row = $result->fetch_assoc();

    $shop_id = $row['shop_id'];
    $user_id = $row['user_id'];
    $order_id = $row['order_id'];
    $overall_total_amount = $row['total_amount'];
    $order_date = $row['order_date'];
    $order_status = $row['order_status'];
    $to_pay = $row['to_pay'];
    
    if($result->num_rows == 0){
        header("Location: all-orders.php");
    }

    switch ($row['order_status']) {
        case '0':
            $order_status = 'Cancelled';
            break;

        case '1':
            $order_status = 'Pending';
            break;
            
        case '2':
            $order_status = 'Placed';
            break;

        case '3':
            $order_status = 'Accepted';
            break;

        case '4':
            $order_status = 'Delivery Partner Assigned';
            break;

        case '5':
            $order_status = 'Ready';
            break;

        case '6':
            $order_status = 'PickUp Shop Reached';
            break;

        case '7':
            $order_status = 'Picked Up';
            break;

        case '8':
            $order_status = 'Delivery Location Reached';
            break;

        case '9':
            $order_status = 'Delivered';
            break;
    }
    // $shop_id = $row['shop_id'];
    // $user_id = $row['user_id'];
    // $order_id = $row['order_id'];

    $sql1 = "SELECT * FROM login WHERE login_id='$shop_id'";
    $result1 = $conn->query($sql1);
    $row1 = $result1->fetch_assoc();

    $my_shop_id = $shop_id;

    $sql2 = "SELECT * FROM user WHERE user_id='$user_id'";
    $result2 = $conn->query($sql2);
    $row2 = $result2->fetch_assoc();
    $user_name = $row2['user_name'];
    $fcm_key = $row2['user_fcm_token'];

if(isset($_POST['update'])){
	$orderid = $_POST['orderid'];

	$sql6 = "DELETE FROM order_detail WHERE order_id='$order_id'";
	if($conn->query($sql6)==TRUE){

		$product_count = count($_POST['product_name']);

		$update_recipe_total_amount = $update_overall_total_amount = 0;
		for ($i=0; $i < $product_count; $i++) {
            $total_addon_price = 0;
			$product_id = $_POST['product_name'][$i];
			$variation_id = $_POST['variation'][$i];
			$product_quantity = $_POST['product_quantity'][$i];
			// $variation_id = $_POST['variation_id'][$i];
			$total_amount = $_POST['total_amount'][$i];

			$product_addon_count = count($_POST['product_addon']);

			$sql4 = "SELECT * FROM product WHERE product_id='$product_id'";
			$result4 = $conn->query($sql4);
			$row4 = $result4->fetch_assoc();

			$product_name = $row4['product_name'];
			$product_image = $row4['product_image'];
			$cate = $row4['category_id'];

			$sql5 = "SELECT * FROM product_variation WHERE product_variation_id='$variation_id'";
			$result5 = $conn->query($sql5);
			$row5 = $result5->fetch_assoc();

			$product_amount = $row5['variation_selling_amt'];
			$weight = $row5['product_variation_name'];

            $product_variation_unit_id = $row5['product_variation_unit_id'];

            $sql12 = "SELECT * FROM unit WHERE unit_id='$product_variation_unit_id'";
            $result12 = $conn->query($sql12);
            $row12 = $result12->fetch_assoc();

            $unit_name = $row12['unit_name'];
            $my_addon_ids = $my_addon_price = $my_addon_names = "";
            $product_addon_amount = 0;

            $my_addon_counts = count($_POST['product_addon'][$i]);
            for ($k=0; $k < $my_addon_counts; $k++) {

                $product_addon_id = $_POST['product_addon'][$i][$k];

                $sql14 = "SELECT * FROM addon WHERE addon_id='$product_addon_id'";
                $result14 = $conn->query($sql14);
                $row14 = $result14->fetch_assoc();

                $product_addon_amount = $row14['addon_price'] * $product_quantity;

                $total_addon_price += $product_addon_amount;
                $my_addon_ids .= $product_addon_id.',';
                $my_addon_names .= $row14['addon_name'].',';
                $my_addon_price .= $row14['addon_price'].',';
            }

            $new_weight = $weight.' '.$unit_name;
			$product_total = $product_amount * $product_quantity;
            $product_total += $total_addon_price;
			$update_recipe_total_amount += $product_total;

			$sql7 = "INSERT INTO order_detail (order_id,product_id,variation_id,name,product_variation_name,product_price,quantity,order_date,addon_id,addon_name,addon_price) VALUES ('$order_id','$product_id','$variation_id','$product_name','$new_weight','$product_amount','$product_quantity','$order_date','$my_addon_ids','$my_addon_names','$my_addon_price')";
			if($conn->query($sql7)==TRUE)
			{
				header("Location: edit-orders.php?id=$order_string&msg=Updated!");
			}
		}
		$update_overall_total_amount += $update_recipe_total_amount + $row['delivery_charge'] + $row['packing_charge'] + $row['tax_amount'] + $row['tip_amount'] + $row['peak_charge'] - $row['offer_amount'];

		$sql9 = "UPDATE orders SET total_amount='$update_overall_total_amount',product_total='$update_recipe_total_amount' WHERE order_id='$order_id'";
		if($conn->query($sql9)==TRUE)
		{
			if($update_overall_total_amount < $overall_total_amount)
			{
				$sql8 = "SELECT * FROM user WHERE user_id='$user_id'";
				$result8 = $conn->query($sql8);
				$row8 = $result8->fetch_assoc();
	
				$wallet = $row8['wallet'];
	
				$added_wallet_amount = $overall_total_amount - $update_overall_total_amount;
				$wallet += $added_wallet_amount;
				
				$sql10 = "UPDATE user SET wallet='$wallet' WHERE user_id='$user_id'";
				if($conn->query($sql10)==TRUE){
                    $title = 'Hi '.$user_name;
                    $res = sendnotificationToUser($user_id, $title, "$.$added_wallet_amount has been credited to your Wallet!", '', $order_id, '1', '', 1);
                    
                    $sql12 = "INSERT INTO wallet_history (user_id,amount,order_id,commend,date,time,type) VALUES ('$user_id','$added_wallet_amount','$order_id','Amount Credited for Product Unavailability!','$today','$nowtime',1)";
                    if($conn->query($sql12)==TRUE){
					    $sql11 = "UPDATE orders SET to_pay='0' WHERE order_id='$order_id'";
                        if($conn->query($sql11)==TRUE){
                            header("location: edit-orders.php?id=$order_string&msg=Updated!");
                        }
                    }
				}else{
					header("Location: edit-orders.php?id=$order_string&msg=failed!");
				}
			}else{
				$balance_amt = ($update_overall_total_amount - $overall_total_amount);
				$balance_amt += $to_pay;
                $title = 'Hi '.$user_name;
                $res = sendnotificationToUser($user_id, $title, "As you requested, New Item(s) has been added to Your bucket: - Your updated total would be $.$update_overall_total_amount!", '', $order_id, '1', '', 1);

				$sql11 = "UPDATE orders SET to_pay='$balance_amt' WHERE order_id='$order_id'";
				if($conn->query($sql11)==TRUE){
					header("location: edit-orders.php?id=$order_string&msg=updated!");
				}
			}
		}else{
			header("location: edit-orders.php?id=$order_string&msg=failed!");
		}
	}
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1, shrink-to-fit=no">
    <title>Order | Moving Bazaar</title>
    <link rel="icon" type="image/x-icon" href="assets/img/favicon.png"/>
    
    <link href="https://fonts.googleapis.com/css?family=Nunito:400,600,700" rel="stylesheet">
    <link href="bootstrap/css/bootstrap.min.css" rel="stylesheet" type="text/css" />
    <link href="assets/css/plugins.css" rel="stylesheet" type="text/css" />
    <link href="assets/css/manual.css" rel="stylesheet" type="text/css" />
    <link href="assets/css/elements/avatar.css" rel="stylesheet" type="text/css" />
    <link href="plugins/notification/snackbar/snackbar.min.css" rel="stylesheet" type="text/css" />

    <link rel="stylesheet" type="text/css" href="assets/css/tables/table-basic.css"/>

    <link rel="stylesheet" type="text/css" href="plugins/table/datatable/datatables.css">
    <link rel="stylesheet" type="text/css" href="assets/css/forms/theme-checkbox-radio.css">
    <link rel="stylesheet" type="text/css" href="plugins/table/datatable/dt-global_style.css">

    <link href="assets/css/components/custom-modal.css" rel="stylesheet" type="text/css" />
    <link rel="stylesheet" href="plugins/font-icons/fontawesome/css/regular.css">
    <link rel="stylesheet" href="plugins/font-icons/fontawesome/css/fontawesome.css">
    <link rel="stylesheet" type="text/css" href="plugins/bootstrap-select/bootstrap-select.min.css">
    <style>
        .table > tbody > tr > td, .table > tbody > tr > th, .table > tfoot > tr > td, .table > tfoot > tr > th, .table > thead > tr > td, .table > thead > tr > th {
            padding: 10px;
        }
    </style>
</head>
<body class="sidebar-noneoverflow">
    <?php include('include/navbar.php') ?>
    <div class="main-container" id="container">
        <div class="overlay"></div>
        <div class="cs-overlay"></div>
        <div class="search-overlay"></div>

        <?php include('include/sidebar.php') ?>

        <div id="content" class="main-content">
            <div class="layout-px-spacing">
            <?php include('include/notification.php') ?>
                <div class="row">
                    <div class="col-sm-12">
                        <div class="statbox widget box box-shadow">
                            <div class="widget-header">
                                <div class="row">
                                    <div class="col-xl-4 col-md-4 col-sm-4 col-4">
                                        <h4>Order Id: <?php echo $order_string;?></h4>
                                    </div>
                                    <div class="col-xl-4 col-md-4 col-sm-4 col-4">
                                        <h4><center><?php echo $row1['login_name'];?></center></h4>
                                    </div>
                                </div>
                            </div>
                            <div class="widget-content widget-content-area">
                                <form method="post" class="p-4">
                                    <div class="m-b30">
                                        <div class="row">
                                            <div class="col-sm-12">
                                                <h3>Customer Details</h3>
                                            </div>
                                        </div>
                                        <div class="row mb-3">
                                            <div class="col-sm-2">
                                                <label class="col-form-label">Name</label>
                                            </div>
                                            <div class="col-sm-4">
                                                <input type="text" name="name" class="form-control" value="<?php echo $row2['user_name'];?>" readonly>
                                            </div>
                                            <div class="col-sm-2">
                                                <label class="col-form-label">Mobile</label>
                                            </div>
                                            <div class="col-sm-4">
                                                <input type="text" name="phone" class="form-control" value="<?php echo $row2['user_phone_number'];?>" readonly>
                                            </div>
                                        </div>
                                        <div class="row mb-3">
                                            <div class="col-sm-2">
                                                <label class="col-form-label">Mail</label>
                                            </div>
                                            <div class="col-sm-4">
                                                <input type="email" name="mail" class="form-control" value="<?php echo $row2['user_email'];?>" readonly>
                                            </div>
                                        </div>
                                        <div class="row mb-3">
                                            <div class="col-sm-2">
                                                <label class="col-form-label">Address</label>
                                            </div>
                                            <div class="col-sm-4">
                                                <textarea name="address" rows="4" style="width: 100%" readonly><?php echo $row['user_address_details'];?></textarea>
                                            </div>
                                            <div class="col-sm-2">
                                                <label class="col-form-label">Location Name</label>
                                            </div>
                                            <div class="col-sm-4">
                                                <input type="text" name="landmark" class="form-control" value="<?php echo $row['delivery_location_name'];?>" readonly>
                                            </div>
                                        </div>
                                        <div class="row">
                                            <div class="col-sm-12">
                                                <h3>Order Details</h3>
                                            </div>
                                        </div>
                                        <div class="row">
                                            <div class="col-sm-2">
                                                <label class="col-form-label">Booking Date / Time</label>
                                            </div>
                                            <div class="col-sm-4">
                                                <input type="text" name="order_date" class="form-control" value="<?php echo date('d-m-Y', strtotime($row['order_date'])).''.date('h:i A', strtotime($row['order_time']));?>" readonly>
                                            </div>
                                            <div class="col-sm-2">
                                                <label class="col-form-label">Pre Order Delivery Time</label>
                                            </div>
                                            <div class="col-sm-4">
                                                <input type="text" name="preorder_delivery_time" class="form-control" value="<?php echo $row['time_slot'];?>" readonly>
                                            </div>
                                        </div>
                                        <div class="row mb-3">
                                            <div class="col-sm-2">
                                                <label class="col-form-label">Order Status</label>
                                            </div>
                                            <div class="col-sm-4">
                                                <input type="text" name="order_status" class="form-control" value="<?php echo $order_status;?>" readonly>
                                            </div>
                                            <div class="col-sm-2">
                                                <label class="col-form-label">Delivery Type</label>
                                            </div>
                                            <div class="col-sm-4">
                                                <input type="text" name="delivery_type" class="form-control" value="<?php echo $row['order_type'];?>" readonly>
                                            </div>
                                        </div>
                                        <div class="row mb-3">
                                            <div class="col-sm-2">
                                                <label class="col-form-label">Peak Charge</label>
                                            </div>
                                            <div class="col-sm-4">
                                                <input type="text" name="peak_charge" class="form-control" value="<?php echo $row['peak_charge'];?>" readonly>
                                            </div>
                                            <div class="col-sm-2">
                                                <label class="col-form-label">Delivery cash Changes</label>
                                            </div>
                                            <div class="col-sm-4">
                                                <input type="text" name="delivery_cash_changes" class="form-control" value="<?php echo $row['delivery_balance'];?>" readonly>
                                            </div>
                                        </div>
                                        <div class="row mb-3">
                                            <div class="col-sm-2">
                                                <label class="col-form-label">Delivery Charge</label>
                                            </div>
                                            <div class="col-sm-4">
                                                <input type="text" name="delivery_charge" class="form-control" value="<?php echo $row['delivery_charge'];?>" readonly>
                                            </div>
                                            <div class="col-sm-2">
                                                <label class="col-form-label">Packing Charge</label>
                                            </div>
                                            <div class="col-sm-4">
                                                <input type="text" name="packing_charge" class="form-control" value="<?php echo $row['packing_charge'];?>" readonly>
                                            </div>
                                        </div>
                                        <div class="row mb-3">
                                            <div class="col-sm-2">
                                                <label class="col-form-label">Sub Total</label>
                                            </div>
                                            <div class="col-sm-4">
                                                <input type="text" name="sub_total" class="form-control" value="<?php echo $row['product_total'];?>" readonly>
                                            </div>
                                            <div class="col-sm-2">
                                                <label class="col-form-label">Grand Total</label>
                                            </div>
                                            <div class="col-sm-4">
                                                <input type="text" name="grand_total" class="form-control" value="<?php echo $row['total_amount'];?>" readonly>
                                            </div>
                                        </div>
                                        <div class="row mb-3">
                                            <div class="col-sm-2">
                                                <label class="col-form-label">Ready Time</label>
                                            </div>
                                            <div class="col-sm-2">
                                                <input type="text" name="ready_time" class="form-control" value="<?php if($row['ready_time'] !=""){ echo date('h:i A', strtotime($row['ready_time'])); }?>" readonly>
                                            </div>
                                            <div class="col-sm-2">
                                                <label class="col-form-label">PickUp Time</label>
                                            </div>
                                            <div class="col-sm-2">
                                                <input type="text" name="pickup_time" class="form-control" value="<?php if($row['pickup_time'] !=""){ echo date('h:i A', strtotime($row['pickup_time'])); }?>" readonly>
                                            </div>
                                            <div class="col-sm-2">
                                                <label class="col-form-label">Delivery Time</label>
                                            </div>
                                            <div class="col-sm-2">
                                                <input type="text" name="delivery_time" class="form-control" value="<?php if($row['delivery_time'] !=""){ echo date('h:i A', strtotime($row['delivery_time'])); }?>" readonly>
                                            </div>
                                        </div>
                                        <div class="row mb-3">
                                            <div class="col-sm-2">
                                                <label class="col-form-label">Delivery Balance</label>
                                            </div>
                                            <div class="col-sm-2">
                                                <input type="text" name="delivery_balance" class="form-control" value="<?php echo $row['delivery_balance'];?>" readonly>
                                            </div>
                                            <div class="col-sm-2">
                                                <label class="col-form-label">To Pay</label>
                                            </div>
                                            <div class="col-sm-2">
                                                <input type="text" name="to_pay" class="form-control" value="<?php echo $row['to_pay'];?>" readonly>
                                            </div>
                                        </div>
                                        <div class="row">
                                            <div class="col-sm-12">
                                                <h3>Product Details</h3>
                                            </div>
                                        </div>
                                        <?php
                                            $sql13 = "SELECT * FROM order_detail WHERE order_id='$order_id'";
                                            $result13 = $conn->query($sql13);
                                            $count = 0;
                                            while ($row13 = $result13->fetch_assoc()) {
                                                $my_addon_id = $addon_name = $addon_price = $addon_count = "";
                                                $orderid = $row13['orderid'];
                                                $recipe_name = $row13['name'];
                                                $product_id = $row13['product_id'];
                                                $recipe_price = $row13['product_price'];
                                                $no_quantity = $row13['quantity'];
                                                $variation = $row13['product_variation_name'];
                                                $variation_id = $row13['variation_id'];
                                                $total = $no_quantity * $recipe_price;
                                                $total1 = number_format($total,2);

                                                $variation_name = explode(' ',$variation);
                                                $variation_name = $variation_name[0];

                                                $addon_name = explode(',', $row13['addon_name']);
                                                $addon_price = explode(',', $row13['addon_price']);
                                                $my_addon_id = explode(',', $row13['addon_id']);
                                                $addon_count = count($addon_price);

                                                $sql3 = "SELECT * FROM product_variation WHERE product_variation_name='$variation_name' AND product_id='$product_id'";
                                                $result3 = $conn->query($sql3);
                                                $row3 = $result3->fetch_assoc();

                                                $product_variation_id = $row3['product_variation_id'];

                                                if($count == 0)
                                                {
                                        ?>
                                                <div id="duplicate">
                                        <?php
                                                }else{
                                        ?>
                                                <div id="duplicate<?php echo $count;?>" style="margin-top: 20px">
                                        <?php
                                                }
                                        ?>
                                                    <div class="form-group row">
                                                        <div class="col-sm-3">
                                                            <select name="product_name[]" id="product_name" class="form-control" onchange="get_variation(this.value,<?php echo $count;?>)">
                                                                <option selected value disabled>Select Product</option>
                                                                <?php 
                                                                    $sql1 = "SELECT * FROM product WHERE product_status='1' AND login_id='$my_shop_id' ORDER BY product_name ASC";
                                                                    $result1 = $conn->query($sql1);
                                                                    while ($row1 = $result1->fetch_assoc()) {
                                                                        $selected_product = "";
                                                                        if($row1['product_id'] == $product_id)
                                                                        {
                                                                            $selected_product = "selected";
                                                                        }
                                                                        ?>
                                                                            <option value="<?php echo $row1['product_id'];?>" <?php echo $selected_product;?>><?php echo $row1['product_name'];?></option>
                                                                        <?php
                                                                    }
                                                                ?>
                                                            </select>
                                                        </div>

                                                        <div class="col-sm-2">
                                                            <select name="variation[]" id="variation<?php echo $count;?>" class="form-control" onchange="get_price(this.value, <?php echo $count;?>)">
                                                                <option selected value disabled>Select Variation</option>
                                                                <?php
                                                                    $sql2 = "SELECT * FROM product_variation WHERE product_id='$product_id'";
                                                                    $result2 = $conn->query($sql2);
                                                                    while($row2 = $result2->fetch_assoc()){
                                                                        $selected_price = "";
                                                                        $VariationUnitId = $row2['product_variation_unit_id'];

                                                                        $sql12 = "SELECT * FROM unit WHERE unit_id='$VariationUnitId'";
                                                                        $result12 = $conn->query($sql12);
                                                                        $row12 = $result12->fetch_assoc();

                                                                        $unitName = $row12['unit_name'];

                                                                        if($row2['product_variation_id'] == $variation_id)
                                                                        {
                                                                            $selected_price = "selected";
                                                                        }
                                                                        ?>
                                                                            <option value="<?php echo $row2['product_variation_id'];?>" <?php echo $selected_price;?>><?php echo $row2['product_variation_name'].' '.$unitName;?></option>
                                                                        <?php
                                                                    }
                                                                ?>
                                                            </select>
                                                        </div>
                                                        <div class="col-sm-2">
                                                            <input type="number" name="product_quantity[]" class="form-control" id="quantity<?php echo $count;?>" value="<?php echo $no_quantity; ?>" onchange="get_total(this.value, <?php echo $count;?>)">
                                                        </div>
                                                        <div class="col-sm-2" id="price<?php echo $count;?>">
                                                            <input type="text" class="form-control" id="product_amt<?php echo $count;?>"  value="<?php echo $recipe_price; ?>" disabled>
                                                            <!-- <input type="hidden" name="variation_id[]" class="form-control" id="variation_id<?php echo $count;?>"  value="<?php echo $product_variation_id; ?>"> -->
                                                        </div>
                                                        <div class="col-sm-2">
                                                            <input type="text" name="total_amount[]" class="form-control" id="total<?php echo $count;?>" disabled value="<?php echo $total1; ?>">
                                                        </div>
                                                    </div>
                                                    <div class="form-group row m-t2">
                                                        <div class="col-sm-11">
                                                            <select name="product_addon[<?php echo $count;?>][]" id="addon<?php echo $count;?>" class="form-control selectpicker" multiple data-live-search="true" title="Select Addon" data-selected-text-format="count" displayName="addons">
                                                                <?php
                                                                    $sql5 = "SELECT * FROM addon WHERE login_id='$my_shop_id'";
                                                                    $result5 = $conn->query($sql5);
                                                                    $my_addon = "";
                                                                    while($row5 = $result5->fetch_assoc())
                                                                    {
                                                                        $selected_addon = "";
                                                                        $addon_id = $row5['addon_id'];

                                                                        if(in_array($addon_id, $my_addon_id))
                                                                        {
                                                                            $selected_addon = "selected";
                                                                        }

                                                                        $sql6 = "SELECT * FROM addon WHERE addon_id='$addon_id' AND login_id='$my_shop_id'";
                                                                        $result6 = $conn->query($sql6);
                                                                        $row6 = $result6->fetch_assoc();
                                                                        ?>
                                                                            <option value="<?php echo $row6['addon_id'];?>" <?php echo $selected_addon;?>><?php echo $row6['addon_name'];?></option>
                                                                        <?php
                                                                    }
                                                                ?>
                                                            </select>
                                                        </div>
                                                        <div class="col-sm-1">
                                                            <?php
                                                                if($count == 0){
                                                                    ?>
                                                                        <button type="button" name="add" id="add" class="btn btn-success">+</button>
                                                                    <?php
                                                                }
                                                                else
                                                                {
                                                                    ?>
                                                                        <button type="button" name="remove" class="btn btn-danger btn_remove" id="<?php echo $count;?>">X</button>
                                                                    <?php
                                                                }
                                                            ?>
                                                        </div>
                                                    </div>
                                                </div>
                                            
                                        <?php
                                            $count++;
                                            }
                                        ?>
                                    </div>
                                   
                                    <div class="" >
                                        <div class="">
                                            <div class="row" style="border-top: 1px solid rgba(0,0,0,0.05);padding: 20px;">
                                                <div class="col-sm-11">
                                                </div>
                                                <!-- <div class="col-sm-1">
                                                    <a class="btn btn-light" href="javascript:window.history.back();">Back</a>
                                                </div> -->
                                                <!-- <input class="btn btn-primary" type="submit" name="update" value="Save" /> -->
                                                <div class="col-sm-1">
                                                    <a title="Save" class="btn btn-secondary" data-toggle="modal" data-target="#updateModel<?php echo $product_id ?>">
                                                        Save
                                                    </a>
                                                    <div class="modal fade" id="updateModel<?php echo $product_id ?>" tabindex="-1" role="dialog" aria-labelledby="updateLabel<?php echo $product_id ?>" aria-hidden="true">
                                                        <div class="modal-dialog modal-dialog-centered" role="document">
                                                            <div class="modal-content">
                                                                <div class="modal-header">
                                                                    <h5 class="modal-title" id="updateLabel<?php echo $product_id ?>">Proceed</h5>
                                                                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                                                        <svg aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-x">
                                                                            <line x1="18" y1="6" x2="6" y2="18"></line>
                                                                            <line x1="6" y1="6" x2="18" y2="18"></line>
                                                                        </svg>
                                                                    </button>
                                                                </div>
                                                                <div class="modal-body">
                                                                    <p class="text-center"><span style="color:#D2042D;font-weight:900"> ARE YOU SURE TO UPDATE?</span></p>
                                                                </div>
                                                                <div class="modal-footer">
                                                                    <form method="post">
                                                                        <button class="btn" data-dismiss="modal"><i class="flaticon-cancel-12"></i> No</button>
                                                                        <input type="submit" name="update" class="btn btn-primary" value="Yes">
                                                                    </form>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
								    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <?php include('include/footer.php') ?>
        </div>
    </div>

    <script src="assets/js/libs/jquery-3.1.1.min.js"></script>
    <script src="bootstrap/js/popper.min.js"></script>
    <script src="bootstrap/js/bootstrap.min.js"></script>
    <script src="plugins/perfect-scrollbar/perfect-scrollbar.min.js"></script>
    <script src="assets/js/app.js"></script>
    <script src="assets/js/manual.js"></script>
    <script>
        $(document).ready(function() {
            App.init();
        });
    </script>
    <script src="assets/js/custom.js"></script>
    <script src="assets/js/elements/custom-search.js"></script>
    <script src="plugins/notification/snackbar/snackbar.min.js"></script>
    <script src="assets/js/components/notification/custom-snackbar.js"></script>
    <script src="plugins/table/datatable/datatables.js"></script>
    <script src="plugins/bootstrap-select/bootstrap-select.min.js"></script>

    <script>
    var i = <?php echo $count?>;
	$('#add').click(function(){
		i++;
		$('#duplicate').append(
			'<div id="duplicate'+i+'" class="m-t20 m-b20 mt-3 mb-3"><div class="row"><div class="col-sm-3"><select name="product_name[]" id="product_name" class="form-control" onchange="get_variation(this.value, '+i+')"><option selected value disabled>Select Product</option><?php $sql1 = "SELECT * FROM product WHERE product_status='1' AND login_id='$my_shop_id' ORDER BY product_name ASC";$result1 = $conn->query($sql1);while ($row1 = $result1->fetch_assoc()) {?><option value="<?php echo $row1['product_id'];?>"><?php echo $row1['product_name'];?></option><?php } ?></select></div><div class="col-sm-2"><select name="variation[]" id="variation'+i+'" class="form-control" onchange="get_price(this.value, '+i+')"><option selected value disabled>Select Variation</option></select></div><div class="col-sm-2"><input type="number" name="product_quantity[]" class="form-control" id="quantity'+i+'" value="1" onchange="get_total(this.value, '+i+')" required></div><div class="col-sm-2" id="price'+i+'"><input type="text" class="form-control" value="$ 0" disabled required></div><div class="col-sm-2"><input class="form-control" type="text" name="total_amount[]" id="total'+i+'" disabled value="$ 0" required></div></div><div class="row mt-3"><div class="col-sm-11"><select name="product_addon[][]" id="addon'+i+'" class="form-control" multiple title="Select Addon"><option selected value disabled>Select Addon</option><?php $sql5 = "SELECT * FROM product_addon WHERE product_id='$product_id' AND login_id='$my_shop_id'";$result5 = $conn->query($sql5);$my_addon = "";while($row5 = $result5->fetch_assoc()){ $addon_id = $row5['addon_id'];$sql6 = "SELECT * FROM addon WHERE addon_id='$addon_id' AND login_id='$my_shop_id'";$result6 = $conn->query($sql6);$row6 = $result6->fetch_assoc(); ?><option value="<?php echo $row6['addon_id'];?>"><?php echo $row6['addon_name'];?></option><?php } ?></select></div><div class="col-sm-1"><button type="button" name="remove" class="btn btn-danger btn_remove" id="'+i+'">X</button></div></div></div>'
		);
    });
	$(document).on('click', '.btn_remove', function(){  
		var button_id = $(this).attr("id");   
		$('#duplicate'+button_id+'').remove();  
	});
    </script>
    <script>
        function get_variation(product_id, id, shop_id)
        {
            let variation_id = "#variation"+id;
            let addon = "#addon"+id;
            $.ajax({
                type: "POST",
                url: "ajax/get_product_weight.php",
                data:'product_id='+product_id,
                beforeSend: function() 
                {
                    $(variation_id).addClass("loader");
                },
                success: function(data)
                {
                    $(variation_id).html(data);  
                    $(variation_id).removeClass("loader");

                    let product_amt = document.getElementById('product_amt'+id).value = 0;
                    let quantity = document.getElementById('quantity'+id).value = 1;
                    document.getElementById('total'+id).value = 0;

                    // $.ajax({
                    //     type: "POST",
                    //     url: "ajax/get_product_addon.php",
                    //     data:{'shop_id': shop_id},
                    //     beforeSend: function() 
                    //     {                            
                    //         $(addon).addClass("loader");
                    //     },
                    //     success: function(data)
                    //     {
                    //         console.log(data);
                    //         $(addon).html(data);  
                    //         $(addon).removeClass("loader");
                    //     }
                    // });
                }
            });
        }
        function get_price(variation_id, id) {
            let price = "#price"+id;
            $.ajax({
                type: "POST",
                url: "ajax/get_product_price.php",
                data:{'variation_id':variation_id, 'id': id},
                beforeSend: function() 
                {
                    $(price).addClass("loader");
                },
                success: function(data)
                {
                    $(price).html(data);  
                    $(price).removeClass("loader");

                    let product_amt = document.getElementById('product_amt'+id).value;
                    let quantity = document.getElementById('quantity'+id).value;
                    product_amt = parseInt(product_amt, 10)
                    quantity = parseInt(quantity, 10)
                    document.getElementById('total'+id).value = product_amt * quantity;
                }
            });
        }
        function get_total(qty, id) {
            let product_amt = document.getElementById('product_amt'+id).value;
            let quantity = document.getElementById('quantity'+id).value;
            product_amt = parseInt(product_amt, 10)
            quantity = parseInt(quantity, 10)
            document.getElementById('total'+id).value = product_amt * quantity;
        }
    </script>
</body>
</html>