<?php
    include('include/connection.php');
    include("../api/fcm.php");
    include('../api/distance_calculator.php');
    include('../api/nearby_contents.php');
    date_default_timezone_set("Asia/Dubai");

    $pageName = 'Create Connect & Batch Orders';
    $createConnectOrderActivation = 'active';
    $createConnectOrderToggle = 'true';

	// if ((!in_array("175", $accessUserArray)) && $control_id != 0){
        header("Location: dashboard.php?err=No access to view that page");
    // }

    $date = date('Y-m-d');
    $time = date('H:i:s');

    function pickDeliveryCharge($conn, $latitude, $longitude, $pickup_latitude, $pickup_longitude) {

        $km = round(getDistance($pickup_latitude,$pickup_longitude,$latitude,$longitude),2);

        $city_id = getNearbyCity($conn,$latitude,$longitude);

        $sql = "SELECT * FROM app_control";
        $result = $conn->query($sql);
        $row = $result->fetch_assoc();

        $sql1 = "SELECT * FROM city WHERE city_id='$city_id'";
        $result1 = $conn->query($sql1);
        $row1 = $result1->fetch_assoc();

        if($city_id){
            $pick_delivery_charge = $row['pick_delivery_charge'];
            $upto_km = $row['upto_km'];
            $extra_charge = $row['extra_charge'];
            $maximum_distance = $row['maximum_distance'];
    
            if($km < $maximum_distance)
            {
                if($km < $upto_km)
                {
                    $amount = $pick_delivery_charge;
                }else{
                    $extra_km = ceil($km - $upto_km);
                    $extra_delivery_charge  = $extra_charge * $extra_km;
                    $amount = $pick_delivery_charge + $extra_delivery_charge;
                }
                
                $peak_charge = (int)$row1['peack_charge'] + 1;

                $output['amount'] = (int)$amount;
                $output['peak_charge'] = (int)$peak_charge;
                $output['peak_commend'] = $row1['peack_commend'];
                $output['status'] = true;
                $output['meassage'] = "available";

            }else{
                $output['status'] = false;
                $output['meassage'] = "Not in area";
            }
        } else{
            $output['status'] = false;
            $output['meassage'] = "Not in area";
        }

        return $output;
    }

    function batchDeliveryCharge($conn, $pickup_latitude, $pickup_longitude, $trip_type, $delivery_location) {

        $delivery_location_count = count($delivery_location['batch_drop_address']);

        $sql = "SELECT * FROM app_control";
        $result = $conn->query($sql);
        $row = $result->fetch_assoc();

        $pick_delivery_charge = $row['pick_delivery_charge'];
        $upto_km = $row['upto_km'];
        $extra_charge = $row['extra_charge'];
        $task_amount = $row['task_amount'];

        $i = 0;
        for ($i=0; $i < $delivery_location_count; $i++) {
            $latitude = $delivery_location['batch_drop_latitude'][$i];
            $longitude = $delivery_location['batch_drop_longitude'][$i];

            $distance = getDistance($latitude,$longitude,$pickup_latitude,$pickup_longitude);

            $map[$i++] = $distance;
        }

        asort($map);

        $i = $total_distance = $near_latitude = $near_longitude = 0;
        $tour = array();
        foreach($map as $index => $distance){
            $index = $index;
            $distance = $distance;

            $latitude = $delivery_location['batch_drop_latitude'][$index];
            $longitude = $delivery_location['batch_drop_longitude'][$index];

            if($i == 0){
                $distance = getDistance($latitude,$longitude,$pickup_latitude,$pickup_longitude);
                array_push($tour, $index);
                $near_latitude = $latitude;
                $near_longitude = $longitude;
            }else{
                $map2 = array();
                for ($j=0; $j < $delivery_location_count; $j++) { 
                    if(!in_array($j, $tour)){
                        $latitude = $delivery_location['batch_drop_latitude'][$j];
                        $longitude = $delivery_location['batch_drop_longitude'][$j];

                        $distance2 = getDistance($latitude,$longitude,$near_latitude,$near_longitude);
                        $map2[$j] = $distance2;
                    }
                }
                asort($map2);
                foreach ($map2 as $key => $value) {
                    $near_latitude = $delivery_location['batch_drop_latitude'][$j];
                    $near_longitude = $delivery_location['batch_drop_longitude'][$j];

                    array_push($tour, $key);
                    break;
                }
            }
            $i++;
        }
        $tour_count = count($tour);
        $total_distance = $j = 0;
        for ($i=0; $i < $tour_count; $i++) { 
            $index = $tour[$i];

            $latitude = $delivery_location['batch_drop_latitude'][$index];
            $longitude = $delivery_location['batch_drop_longitude'][$index];

            if($i == 0){
                $distance = round(getDistance($latitude,$longitude,$pickup_latitude,$pickup_longitude), 2);
            }else{
                $distance = round(getDistance($latitude,$longitude,$near_latitude,$near_longitude), 2);
            }

            $total_distance += $distance;

            if($distance < $upto_km){
                $delivery_charge = $pick_delivery_charge;
            }else{
                $extra_km = $distance - $upto_km;
                $my_extra_charge = $extra_km * $extra_charge;
                $delivery_charge = $pick_delivery_charge + $my_extra_charge;
            }

            $output['responseData'][$i]['location_id'] = $location_id;
            $output['responseData'][$i]['distance'] = $distance;
            $output['responseData'][$i]['delivery_charge'] = round($delivery_charge);

            $near_latitude = $latitude;
            $near_longitude = $longitude;
        }

        if($trip_type){
            $distance = round(getDistance($near_latitude,$near_longitude,$pickup_latitude,$pickup_longitude), 2);

            $total_distance += $distance;

            if($distance < $upto_km){
                $delivery_charge = $pick_delivery_charge;
            }else{
                $extra_km = $distance - $upto_km;
                $my_extra_charge = $extra_km * $extra_charge;
                $delivery_charge = $pick_delivery_charge + $my_extra_charge;

                $output['responseData'][$i]['location_id'] = $location_id;
                $output['responseData'][$i]['distance'] = $distance;
                $output['responseData'][$i]['delivery_charge'] = round($delivery_charge);
            }
        }

        if($total_distance < $upto_km){
            $total_delivery_charge = $pick_delivery_charge;
        }else{
            $extra_km = $total_distance - $upto_km;
            $my_extra_charge = $extra_km * $extra_charge;
            $total_delivery_charge = $pick_delivery_charge + $my_extra_charge;
        }

        $output['total_distance'] = (int)$total_distance;
        $output['total_delivery_charge'] = (int)$total_delivery_charge;
        $output['total_task_charge'] = (int)$delivery_location_count * $task_amount;

        return $output;
    }

    if(isset($_POST['create'])){
        $category_id = $_POST['service_type'];
        $delivery_type = $_POST['delivery_type'];
        $pickup_location_id = $_POST['pickup_address'];
        $pickup_location_mobile_number = $_POST['pickup_mobile_number'];
        $delivery_location_id = 0;
        $delivery_location_mobile_number = $_POST['drop_mobile_number'];
        $items = $_POST['items'];
        $payment_mode = $_POST['payment_mode'];
        $bill_value = $_POST['bill_value'];
        $order_description = $_POST['order_description'];
        $bill_number = $_POST['bill_number'];
        $shop_name = $_POST['shop_name'];

        $from = 3;
        $order_from = 'D';

        $sql1 = "SELECT * FROM user_address WHERE user_address_id='$pickup_location_id'";
        $result1 = $conn->query($sql1);
        $addressTable1 = $result1->fetch_assoc();

        $user_id = $addressTable1['user_id'];
        $pickup_location_name = $addressTable1['user_address_name'];
        $pickup_location_latitude = $addressTable1['user_address_latitude'];
        $pickup_location_longitude = $addressTable1['user_address_longitude'];
        $pickup_location_address = $addressTable1['user_address_details'];

        if($delivery_type == 0){
            $delivery_location_name = '';
            $delivery_location_latitude = $_POST['drop_latitude'];
            $delivery_location_longitude = $_POST['drop_longitude'];
            $delivery_location_address = $_POST['drop_address'];
    
            $getDeliveryCharge = pickDeliveryCharge($conn, $delivery_location_latitude, $delivery_location_longitude, $pickup_location_latitude, $pickup_location_longitude);
    
            if($getDeliveryCharge['status']){
                $delivery_charge = $getDeliveryCharge['amount'];
                $peak_charge = $getDeliveryCharge['peak_charge'];

                $total_amount = $delivery_charge + $peak_charge;

                if(!$delivery_charge){
                    $delivery_charge = 0;
                }

                if(!$peak_charge){
                    $peak_charge = 0;
                }

                $city_id = $area_id = 0;
                $sql2 = "SELECT * FROM login WHERE control='2'";
                $result2 = $conn->query($sql2);
                $i = $service_status = 0;
                while($row2 = $result2->fetch_assoc()){
                    $login_id = $row2['login_id'];

                    $sql1 = "SELECT * FROM shop WHERE login_id='$login_id' AND service_id=1";
                    $result1 = $conn->query($sql1);
                    if($result1->num_rows > 0){
                        $row1 = $result1->fetch_assoc();

                        $area_id = $row1['area_id'];
                        $shop_latitude = $row1['latitude'];
                        $shop_longitude = $row1['longitude'];

                        $km = round(getDistance($shop_latitude,$shop_longitude,$delivery_location_latitude,$delivery_location_longitude),2);

                        if($km <= $row1['serviceable_range']){
                            $city_id = $row1['city_id'];
                            $area_id = $row1['area_id'];
                            break;
                        }
                    }
                }

                $sql = "SELECT * FROM orders ORDER BY order_id DESC LIMIT 1";
                $result = $conn->query($sql);
                $row = $result->fetch_assoc();

                $extra = $row['order_id'] + 1;

                $orderId = 'SPC'.$order_from.date('dmy').$extra;

                $sql = "INSERT INTO orders (order_string,user_id,city_id,area_id,user_address_id,user_address_details,delivery_location_name,delivery_location_mobile_number,user_latitude,user_longitude,order_date,order_time,order_type,delivery_type,total_amount,delivery_charge,order_status,payment_status,payment_method,os,pickup_location_name,pickup_location_mobile_number,pickup_location_latitude,pickup_location_longitude,pickup_location_address,dpickup_location_id,items,category_id,peak_charge,connect_paid_or_not,connect_bill_value,connect_order_description,connect_bill_number,connect_shop_name) VALUES ('$orderId','$user_id','$city_id','$area_id','$delivery_location_id','$delivery_location_address','$delivery_location_name','$delivery_location_mobile_number','$delivery_location_latitude','$delivery_location_longitude','$date','$time','1','$delivery_type','$total_amount','$delivery_charge','1','1','1','$from','$pickup_location_name','$pickup_location_mobile_number','$pickup_location_latitude','$pickup_location_longitude','$pickup_location_address','$pickup_location_id','$items','$category_id','$peak_charge','$payment_mode','$bill_value','$order_description','$bill_number','$shop_name')";
                if($conn->query($sql)==TRUE){
                    header("Location: create-connect-batch-order.php?msg=Connect Order Created");
                }

            } else{
                header("Location: create-connect-batch-order.php?msg=Not in area");
            }
        } else{
            $trip_type = $_POST['trip_type'];

            $delivery_location_ids['batch_drop_address'] = $_POST['batch_drop_address'];
            $delivery_location_ids['batch_drop_latitude'] = $_POST['batch_drop_latitude'];
            $delivery_location_ids['batch_drop_longitude'] = $_POST['batch_drop_longitude'];

            $batch_drop_mobile_number = $_POST['batch_drop_mobile_number'];
            $batch_items = $_POST['batch_items'];

            $getDeliveryCharge = batchDeliveryCharge($conn, $pickup_location_latitude, $pickup_location_longitude, $trip_type, $delivery_location_ids);

            $total_distance = $getDeliveryCharge['total_distance'];
            $total_delivery_charge = $getDeliveryCharge['total_delivery_charge'];
            $total_task_charge = $getDeliveryCharge['total_task_charge'];

            $delivery_charge = $total_amount = $total_delivery_charge + $total_task_charge;

            $sql = "SELECT batch_orders_id FROM batch_orders ORDER BY batch_orders_id DESC LIMIT 1";
            $result = $conn->query($sql);
            $row = $result->fetch_assoc();

            $batch_order_id = $row['batch_orders_id'];

            $order_string = "SPBATCH".$order_from.$batch_order_id;

            $sql = "INSERT INTO batch_orders (batch_order_string,user_id,delivery_type,category_id,froms,payment_method,delivery_charge,total_amount,pickup_location_id,pickup_location_name,pickup_location_address,pickup_mobile_number,pickup_location_latitude,pickup_location_longitude,date,time,status,trip_type,paid_or_not,bill_value,order_description,bill_number,shop_name) VALUES ('$order_string','$user_id','$delivery_type','$category_id','$from','1','$delivery_charge','$total_amount','$pickup_location_id','$pickup_location_name','$pickup_location_address','$pickup_location_mobile_number','$pickup_location_latitude','$pickup_location_longitude','$date','$time','1','$trip_type','$payment_mode','$bill_value','$order_description','$bill_number','$shop_name')";
            if($conn->query($sql)==TRUE){

                $batch_order_id = $conn->insert_id;

                for ($i=0; $i < count($delivery_location_ids['batch_drop_address']); $i++) { 
                    $delivery_location_id = $delivery_location_ids[$i];
                    $delivery_location_mobile_number = $batch_drop_mobile_number[$i];
                    $item = $batch_items[$i];

            
                    $delivery_location_name = '';
                    $delivery_location_address = $delivery_location_ids['batch_drop_address'][$i];
                    $delivery_location_latitude = $delivery_location_ids['batch_drop_latitude'][$i];
                    $delivery_location_longitude = $delivery_location_ids['batch_drop_longitude'][$i];

                    $sql = "INSERT INTO batch_task (batch_orders_id,item,delivery_location_id,delivery_location_name,delivery_location_address,delivery_location_mobile_number,delivery_location_latitude,delivery_location_longitude) VALUES ('$batch_order_id','$item','$delivery_location_id','$delivery_location_name','$delivery_location_address','$delivery_location_mobile_number','$delivery_location_latitude','$delivery_location_longitude')";
                    $conn->query($sql);
                }
                header("Location: create-connect-batch-order.php?msg=Batch Order Created");
            } else {
                header("Location: create-connect-batch-order.php?msg=Failed");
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
    <title>Create Connect & Batch Orders | Moving Bazaar</title>
    <link rel="icon" type="image/x-icon" href="assets/img/favicon.png"/>
    <!-- <meta http-equiv="refresh" content="20"> -->
    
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
    <link rel="stylesheet" type="text/css" href="assets/css/forms/switches.css">

    <style>
        ul{
            list-style-type: none;
        }

        input::-webkit-outer-spin-button,
        input::-webkit-inner-spin-button {
            -webkit-appearance: none;
            margin: 0;
        }

  
        /* input[type=number] {
            -moz-appearance: textfield;
        } */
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
                                <form action="add_user_address.php" method="post">
                                    <div class="row">
                                        <div class="col-xl-11 col-md-11 col-sm-11 col-11">
                                            <h4>Create Connect & Batch Orders</h4>
                                        </div>
                                        <div class="col-xl-1 col-md-1 col-sm-1 col-1">
                                            <input class="btn btn-primary mt-2" type="submit" name="add_address" id="add_address" value="Add Address">
                                        </div>
                                    </div>
                                </form>
                            </div>
                            <div class="widget-content widget-content-area">

                                <form class="p-4" method="post" enctype="multipart/form-data">
                                    <div class="row">
                                        <div class="col-sm-12">
                                            <label for="user_mobile_number">Enter mobile number</label>
                                            <input type="text" class="form-control" name="user_mobile_number" id="user_mobile_number" placeholder="Enter mobile number" onchange="checkMobileNumber(this.value)" required>
                                        </div>
                                    </div>
                                    <div class="row mt-3">
                                        <div class="col-sm-6">
                                            <label for="service_type">Choose service type</label>
                                            <select class="form-control" name="service_type" id="service_type" required>
                                                <option selected value disabled>Select service</option>
                                                <?php
                                                    $sql = "SELECT * FROM pickn_category";
                                                    $result = $conn->query($sql);
                                                    while($row = $result->fetch_assoc()){
                                                ?>
                                                        <option value="<?php echo $row['pickn_category_id'] ?>"><?php echo $row['pickn_category_name'] ?></option>
                                                <?php
                                                    }
                                                ?>
                                            </select>
                                        </div>
                                        <div class="col-sm-6">
                                            <label for="pickup_address">Choose pickup address</label>
                                            <select class="form-control" name="pickup_address" id="pickup_address" required>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="row mt-3">
                                        <div class="col-sm-12">
                                            <label for="shop_name">Shop name</label>
                                            <input type="text" class="form-control" name="shop_name" id="shop_name" placeholder="Shop name">
                                        </div>
                                    </div>
                                    <div class="row mt-2">
                                        <div class="col-sm-6">
                                            <label for="pickup_mobile_number">Enter pickup mobile number</label>
                                            <input type="number" class="form-control" name="pickup_mobile_number" id="pickup_mobile_number" placeholder="Enter pickup mobile number" required>
                                        </div>
                                        <div class="col-sm-6">
                                            <p style="color:#888ea8; font-size:15px; letter-spacing: 1px">Choose type</p>

                                            <div class="row" style="margin-top: 22px !important">
                                                <div class="col-sm-6">
                                                    <input type="radio" id="single_order" name="delivery_type" value="0" onchange="deliveryType(this.value)">
                                                    <label for="single_order">Single Order</label><br>
                                                </div>
                                                <div class="col-sm-6">
                                                    <input type="radio" id="batch_order" name="delivery_type" value="1" onchange="deliveryType(this.value)">
                                                    <label for="batch_order">Batch Order</label><br>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="row mt-2" id="singleOrderId" style="display:none;">
                                        <div class="col-sm-4">
                                            <label for="drop_address">Enter drop address</label>
                                            <input type="text" class="form-control" name="drop_address" id="drop_address" placeholder="Enter drop address">
                                        </div>
                                        <div class="col-sm-4">
                                            <label for="drop_latitude">Enter latitude</label>
                                            <input type="text" class="form-control" name="drop_latitude" id="drop_latitude" placeholder="Enter latitude">
                                        </div>
                                        <div class="col-sm-4">
                                            <label for="drop_longitude">Enter longitude</label>
                                            <input type="text" class="form-control" name="drop_longitude" id="drop_longitude" placeholder="Enter longitude">
                                        </div>
                                        <div class="col-sm-6">
                                            <label for="drop_mobile_number">Enter drop mobile number</label>
                                            <input type="number" class="form-control" name="drop_mobile_number" id="drop_mobile_number" placeholder="Enter drop mobile number">
                                        </div>
                                        <div class="col-sm-6">
                                            <label for="items">Add task details</label>
                                            <input type="text" class="form-control" name="items" id="items" placeholder="Add task details">
                                        </div>
                                    </div>
                                    <div class="form-group" id="duplicate" style="display:none;">
                                        <div class="row mt-2">
                                            <div class="col-sm-6 mt-2">
                                                <p style="color:#888ea8; font-size:15px; letter-spacing: 1px">Choose Trip type</p>

                                                <div class="row" style="margin-top: 22px !important">
                                                    <div class="col-sm-6">
                                                        <input type="radio" id="one_time_trip" name="trip_type" value="0">
                                                        <label for="one_time_trip">One Time Trip</label><br>
                                                    </div>
                                                    <div class="col-sm-6">
                                                        <input type="radio" id="round_trip" name="trip_type" value="1">
                                                        <label for="round_trip">Round Trip</label><br>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="row mt-2" style="width: 100%">
                                            <div class="col-sm-4">
                                                <input type="text" class="form-control" name="batch_drop_address[]" id="batch_drop_address" placeholder="Enter drop address">
                                            </div>
                                            <div class="col-sm-4">
                                                <input type="text" class="form-control" name="batch_drop_latitude[]" id="batch_drop_latitude" placeholder="Enter latitude">
                                            </div>
                                            <div class="col-sm-4">
                                                <input type="text" class="form-control" name="batch_drop_longitude[]" id="batch_drop_longitude" placeholder="Enter longitude">
                                            </div>
                                        </div>
                                        <div class="row mt-2">
                                            <div class="col-sm-6">
                                                <input type="number" class="form-control" name="batch_drop_mobile_number[]" id="batch_drop_mobile_number" placeholder="Enter drop mobile number">
                                            </div>
                                            <div class="col-sm-5">
                                                <input type="text" class="form-control" name="batch_items[]" id="batch_items" placeholder="Add task details">
                                            </div>
                                            <div class="col-sm-1" style="padding-left: 0px !important">
                                                <button type="button" style="margin-top: 5px;" name="add" id="add" class="btn btn-success">+</button>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="row mt-2 mt-4">
                                        <div class="col-sm-3">
                                            <label for="payment_mode">Payment mode</label>
                                            <select class="form-control" name="payment_mode" id="payment_mode" required>
                                                <option selected value disabled>Select payment mode</option>
                                                <option value="Unpaid">Unpaid</option>
                                                <option value="Paid">Paid</option>
                                            </select>
                                        </div>
                                        <div class="col-sm-3">
                                            <label for="bill_value">Enter bill value</label>
                                            <input type="text" class="form-control" name="bill_value" id="bill_value" placeholder="Enter bill value">
                                        </div>
                                        <div class="col-sm-3">
                                            <label for="order_description">Enter order description</label>
                                            <input type="text" class="form-control" name="order_description" id="order_description" placeholder="Enter order description">
                                        </div>
                                        <div class="col-sm-3">
                                            <label for="bill_number">Enter bill number</label>
                                            <input type="text" class="form-control" name="bill_number" id="bill_number" placeholder="Enter bill number">
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="col-sm-12">
                                            <input type="submit" value="Create" name="create" class="btn btn-success mt-4" style="float:right">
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
    <script src="assets/js/batchOrder.js"></script>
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
    <script>
        $('#zero-config').DataTable({
            "dom": "<'dt--top-section'<'row'<'col-12 col-sm-6 d-flex justify-content-sm-start justify-content-center'l><'col-12 col-sm-6 d-flex justify-content-sm-end justify-content-center mt-sm-0 mt-3'f>>>" +
        "<'table-responsive'tr>" +
        "<'dt--bottom-section d-sm-flex justify-content-sm-between text-center'<'dt--pages-count  mb-sm-0 mb-3'i><'dt--pagination'p>>",
            "oLanguage": {
                "oPaginate": { "sPrevious": '<svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-arrow-left"><line x1="19" y1="12" x2="5" y2="12"></line><polyline points="12 19 5 12 12 5"></polyline></svg>', "sNext": '<svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-arrow-right"><line x1="5" y1="12" x2="19" y2="12"></line><polyline points="12 5 19 12 12 19"></polyline></svg>' },
                "sInfo": "Showing _END_ of _MAX_ records",
                "sSearch": '<svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-search"><circle cx="11" cy="11" r="8"></circle><line x1="21" y1="21" x2="16.65" y2="16.65"></line></svg>',
                "sSearchPlaceholder": "Search...",
               "sLengthMenu": "Results :  _MENU_",
            },
            "stripeClasses": [],
            "lengthMenu": [20, 30, 50, 100],
            "pageLength": 20
        });

        function deliveryType(value){
            if(parseInt(value)){
                document.getElementById('singleOrderId').style.display = "none";
                document.getElementById('duplicate').style.display = "block";
            } else{
                document.getElementById('singleOrderId').style.display = "flex";
                document.getElementById('duplicate').style.display = "none";
            }
        }
    </script>
</body>
</html>