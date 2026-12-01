<?php
    include('include/connection.php');
    include('include/connect-order-popup.php');
    include("../api/fcm.php");
    include("../api/onesignalDelivery.php");
    date_default_timezone_set("Asia/Dubai");

    $pageName = 'Accept Orders';
    $acceptorderconnectActivation = 'active';
    $acceptorderconnectToggle = 'true';

	// if ((!in_array("170", $accessUserArray)) && $control_id != 0){
        header("Location: dashboard.php?err=No access to view that page");
    // }

    $time = date("H:i:s");

    if(isset($_POST['ready']))
    {
        $order_id = $_POST['order_id'];

        $sql = "SELECT * FROM orders WHERE order_id='$order_id'";
        $result = $conn->query($sql);
        $row = $result->fetch_assoc();

        $delivery_partner_id = $row['delivery_partner_id'];
        $order_string = $row['order_string'];
        $order_status = $row['order_status'];

        $sql1 = "SELECT * FROM delivery_partner WHERE login_id='$delivery_partner_id'";
        $result1 = $conn->query($sql1);
        $row1 = $result1->fetch_assoc();

        $user_fcm_token = $row1['fcm_key'];

        $sql1 = "SELECT * FROM login WHERE login_id='$delivery_partner_id'";
        $result1 = $conn->query($sql1);
        $row1 = $result1->fetch_assoc();

        $delivery_partner_name = $row1['login_name'];
        $title = 'Hi '.$delivery_partner_name;
        $res = sendReadyNotification($delivery_partner_id,$title, 'Your order has been ready to pickup','',$order_id, "5", '', 0);

        if($order_status == 6){
            $sql7 = "UPDATE orders SET ready_time='$time',ready_status='1' WHERE order_id='$order_id'";
        } else{
            $sql7 = "UPDATE orders SET order_status='5',ready_time='$time',ready_status='1' WHERE order_id='$order_id'";
        }
        if($conn->query($sql7)==TRUE){
            header("Location: accept-orders-connect.php?msg=updated!");
        }
    }

    if(isset($_POST['update']))
    {
        $delivery_boy_amount = $_POST['delivery_boy_amount'];
        $delivery_boy_tips = $_POST['delivery_boy_tips'];
        $order_id = $_POST['order_id'];

        $sql = "UPDATE orders SET delivery_boy_amount='$delivery_boy_amount',delivery_boy_tips='$delivery_boy_tips' WHERE order_id='$order_id'";
        if($conn->query($sql) == TRUE)
        {
            header("Location: accept-orders-connect.php?msg=Updated!");
        }
    }
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1, shrink-to-fit=no">
    <title>Accept Orders | Moving Bazaar</title>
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
    <link rel="stylesheet" type="text/css" href="assets/css/forms/switches.css">
    <link rel="stylesheet" href="https://pro.fontawesome.com/releases/v5.10.0/css/all.css" integrity="sha384-AYmEC3Yw5cVb3ZcuHtOA93w35dYTsvhLPVnYs9eStHfGJvOvKxVfELGroGkvsg+p" crossorigin="anonymous"/>

    <style>
        ul{
            list-style-type: none;
        }
        h5{
            margin-top: 10px;
            margin-left: 5px;
        }
        .table-bordered, .table-bordered th, .table-bordered td {
            border: 1px solid #f1f2f3 !important;
        }
        .table > tbody:before {display: none;}
        .table-popup th {text-align: right;}
        .table-popup tr {text-align: left;}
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
                                    <div class="col-xl-10 col-md-10 col-sm-10 col-10">
                                        <h4>All Accept Orders</h4>
                                    </div>
                                </div>
                            </div>
                            <div class="widget-content widget-content-area">
                                <table id="zero-config" class="table dt-table-hover" style="width:100%">
                                    <thead>
                                        <tr>
                                            <th>#</th>
                                            <?php
                                                if (in_array("8", $accessUserArray) || $control_id == 0){
                                            ?>
                                                    <th><center>Delivery Partner</center></th>
                                            <?php
                                                }
                                            ?>
                                            <th>Order Id</th> 
                                            <th>Preview</th>
                                            <?php
                                                if($control_id != 2){
                                                    ?>
                                                        <th>Shop Name</th>
                                                    <?php
                                                }
                                            ?>
                                            <th>City Name</th>
                                            <th>Area Name</th>
                                            <th>Date/Time</th>
                                            <th>User Name</th>
                                            <th>Phone Number</th>
                                            <th>Alt Phone Number</th>
                                            <th>Address</th>
                                            <th>Amount</th>
                                            <th>to_pay</th>
                                            <th>Order Type</th>
                                            <th>Payment Type</th>
                                            <th>Payment Mode</th>
                                            <!-- <th>Delivery Amount</th> -->
                                            <?php
                                               if (in_array("2", $accessUserArray) || in_array("3", $accessUserArray) || in_array("4", $accessUserArray) || in_array("5", $accessUserArray) || $control_id == 0){
                                            ?>
                                                    <th>Action</th>
                                            <?php
                                                }
                                            ?>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php
                                            if($control_id == 0){
                                                $sql = "SELECT * FROM orders WHERE (order_status='3' OR order_status='4' OR order_status='5' OR order_status='6') AND order_type='1' ORDER BY order_id DESC";
                                            }else{
                                                if($control_id == 1 || $control_id == 6 || $control_id == 7 || $control_id == 8 || $control_id == 10){
                                                    $sql = "SELECT * FROM orders WHERE (order_status='3' OR order_status='4' OR order_status='5' OR order_status='6') AND city_id='$login_city_id' AND order_type='1' ORDER BY order_id DESC";
                                                }else{
                                                    if($control_id == 5){
                                                        $sql = "SELECT * FROM orders WHERE (order_status='3' OR order_status='4' OR order_status='5' OR order_status='6') AND area_id='$login_id' AND order_type='1' ORDER BY order_id DESC";
                                                    }else{
                                                        $sql = "SELECT * FROM orders WHERE (order_status='3' OR order_status='4' OR order_status='5' OR order_status='6') AND shop_id='$login_id' AND order_type='1' ORDER BY order_id DESC";
                                                    }
                                                }
                                            }
                                            $result = $conn->query($sql);
                                            $count = 1;
                                            while($row = $result->fetch_assoc()){

                                                $shop_id = $row['shop_id'];
                                                $city_id = $row['city_id'];
                                                $area_id = $row['area_id'];
                                                $user_id = $row['user_id'];
                                                $order_type = $row['order_type'];
                                                $delivery_type = $row['delivery_type'];
                                                $payment_method = $row['payment_method'];
                                                $user_address_details = $row['user_address_details'];
                                                $order_status = $row['order_status'];
                                                $ready_status = $row['ready_status'];
                                                $delivery_type = $row['delivery_type'];

                                                if($delivery_type == 0)
                                                {
                                                    $delivery_type = "Normal";
                                                }else{
                                                    $delivery_type = "Self Pickup";
                                                }
                                                
                                                switch ($order_status) {
                                                    case '0':
                                                        $order_status_type = "Cancelled";
                                                        break;
                                                    case '1':
                                                        $order_status_type = "Pending";
                                                        break;
                                                    case '2':
                                                        $order_status_type = "Placed";
                                                        break;
                                                    case '3':
                                                        $order_status_type = "Accepted";
                                                        break;
                                                    case '4':
                                                        $order_status_type = "Delivery Partner Assigned";
                                                        break;
                                                    case '5':
                                                        $order_status_type = "Ready";
                                                        break;
                                                    case '6':
                                                        $order_status_type = "Picked Up";
                                                        break;
                                                    case '7':
                                                        $order_status_type = "Delivered";
                                                        break;
                                                }

                                                if($order_type == 1){
                                                    $order_type_name = "Pick and Delivery";
                                                }else{
                                                    if($delivery_type == 0){
                                                        $order_type_name = "Normal Order";
                                                    }else{
                                                        if($delivery_type == 1){
                                                            $order_type_name = "Self Pickup" ;
                                                        }else{
                                                            $order_type_name = "Pre Order";
                                                        }
                                                    }
                                                }

                                                $sql1 = "SELECT * FROM login WHERE login_id='$shop_id'";
                                                $result1 = $conn->query($sql1);
                                                $row1 = $result1->fetch_assoc();

                                                $hotel_name = $row1['login_name'];

                                                $sql2 = "SELECT * FROM area WHERE login_id='$area_id'";
                                                $result2 = $conn->query($sql2);
                                                $row2 = $result2->fetch_assoc();

                                                $sql3 = "SELECT * FROM user WHERE user_id='$user_id'";
                                                $result3 = $conn->query($sql3);
                                                $row3 = $result3->fetch_assoc();

                                                $user_name = $row3['user_name'];
                                                $user_phone_number = $row3['user_phone_number'];
                                                $user_alternate_phone_number = $row3['user_alternate_phone_number'];
                                                $user_email = $row3['user_email'];

                                                $sql4 = "SELECT * FROM payment_mode WHERE payment_mode_id='$payment_method'";
                                                $result4 = $conn->query($sql4);
                                                $row4 = $result4->fetch_assoc();

                                                $sql9 = "SELECT * FROM city WHERE city_id='$city_id'";
                                                $result9 = $conn->query($sql9);
                                                $row9 = $result9->fetch_assoc();
                                        ?>
                                            <tr>
                                                <td><?php echo $count++ ?></td>
                                                <?php
                                                    if (in_array("8", $accessUserArray) || $control_id == 0){
                                                ?>
                                                        <td>
                                                            <?php
                                                                if ((in_array("8", $accessUserArray)) || $control_id == 0){
                                                                    if($row['order_status']<= 5){
                                                            ?>
                                                                        <select name="delivery_partner" id="delivery_partner" class="form-control" onchange="setDeliveryPartner(this.value, <?php echo $row['order_id'];?>)">
                                                                            <option value="" selected value disabled>Select Delivery Partner</option>
                                                                            <?php
                                                                                $sql5 = "SELECT login_id,delivery_partner_name,area_id,zone_close FROM delivery_partner WHERE city_id='$city_id' AND delivery_partner_status=1 AND delivery_partner_online_status=1";
                                                                                $result5 = $conn->query($sql5);
                                                                                while($row5 = $result5->fetch_assoc()){
                                                                                    $selected_partner = "";
                                                                                    $delivery_boy_login_id = $row5['login_id'];
                                                                                    

                                                                                    if($row['delivery_partner_id'] == $row5['login_id']){
                                                                                        $selected_partner = "selected";
                                                                                    }

                                                                                    if($row5['zone_close'] == '1'){
                                                                                        if($area_id == $row5['area_id']){
                                                                                            ?>
                                                                                            <option value="<?php echo $row5['login_id'];?>" <?php echo $selected_partner;?>><?php echo $row5['delivery_partner_name'];?></option>
                                                                                        <?php 
                                                                                        } 
                                                                                    } else {
                                                                                        ?>
                                                                                        <option value="<?php echo $row5['login_id'];?>" <?php echo $selected_partner;?>><?php echo $row5['delivery_partner_name'];?></option>
                                                                                    <?php
                                                                                    }
                                                                                }
                                                                            ?>
                                                                        </select>
                                                            <?php
                                                                    } else{
                                                                        $delivery_partner_id = $row['delivery_partner_id'];
                                                                            
                                                                        $sql6 = "SELECT * FROM login WHERE login_id='$delivery_partner_id'";
                                                                        $result6 = $conn->query($sql6);
                                                                        $row6 = $result6->fetch_assoc();

                                                                        echo $row6['login_name'];
                                                                    }
                                                                }
                                                            ?>
                                                        </td>
                                                <?php
                                                    }
                                                ?>
                                                <td><a href="view-orders.php?id=<?php echo $row['order_string'];?>"><?php echo $row['order_string'] ?></a></td>
                                                <td class="text-center">
                                                    <?php orderPopup($conn, $row, $row3, $row4) ?>                                                        
                                                </td>
                                                <?php
                                                    if($control_id !=2){
                                                        ?>
                                                            <td><?php echo $hotel_name ?></td>
                                                        <?php
                                                    }
                                                ?>
                                                <td><?php echo $row9['city_name'] ?></td>
                                                <td><?php echo $row2['area_name'] ?></td>
                                                <td><?php echo date('d-m-Y', strtotime($row['order_date'])).' / '.date('h:i:s A', strtotime($row['order_time']));?></td>
                                                <td><?php echo $user_name;?></td>
                                                <td><?php echo $user_phone_number;?></td>
                                                <td><?php echo $row['user_alternate_number'];?></td>
                                                <td><?php echo $row['user_address_details'];?></td>
                                                <td><?php echo $row['total_amount'];?></td>
                                                <td><?php echo $row['to_pay'];?></td>
                                                <td><?php echo $order_type_name;?></td>
                                                <td><?php echo $row4['payment_mode_name'];?></td>
                                                <td><?php echo $row['connect_paid_or_not'];?></td>
                                                <!-- <td>
                                                    <ul class="table-controls">
                                                        <li>
                                                            <a class="btn btn-dark" data-toggle="modal" data-target="#cityModal<?php echo $row['order_id'] ?>">
                                                                Edit
                                                            </a>
                                                            <form method="post">
                                                                <div class="modal fade" id="cityModal<?php echo $row['order_id'] ?>" tabindex="-1" role="dialog" aria-labelledby="cityLabel<?php echo $row['order_id'] ?>" aria-hidden="true">
                                                                    <div class="modal-dialog modal-dialog-centered modal-lg" role="document">
                                                                        <div class="modal-content">
                                                                            <div class="modal-header">
                                                                                <h5 class="modal-title" id="cityLabel<?php echo $row['order_id'] ?>">Delivery Amount</h5>
                                                                                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                                                                    <svg aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-x"><line x1="18" y1="6" x2="6" y2="18"></line><line x1="6" y1="6" x2="18" y2="18"></line></svg>
                                                                                </button>
                                                                            </div>
                                                                            <div class="modal-body">
                                                                                <div class="row">
                                                                                    <div class="col-sm-12">
                                                                                        <label for="delivery_boy_amount" class="col-form-label">Delivery Amount - <?php echo $row['order_string'];?></label>
                                                                                        <input type="text" name="delivery_boy_amount" id="delivery_boy_amount<?php echo $row['order_id'] ?>" class="form-control" placeholder="Delivery Amount" autocomplete="off" value="<?php echo $row['delivery_boy_amount'] ?>">
                                                                                        <input type="hidden" name="order_id" value="<?php echo $row['order_id'] ?>">
                                                                                    </div>
                                                                                </div>
                                                                                <div class="row">
                                                                                    <div class="col-sm-12">
                                                                                        <label for="delivery_boy_tips" class="col-form-label">Tip Amount</label>
                                                                                        <input type="text" name="delivery_boy_tips" id="delivery_boy_tips<?php echo $row['order_id'] ?>" class="form-control" placeholder="Delivery Boy Tips Amount" autocomplete="off" value="<?php echo $row['delivery_boy_tips'] ?>">
                                                                                    </div>
                                                                                </div>
                                                                            </div>
                                                                            <div class="modal-footer">
                                                                                <button class="btn" data-dismiss="modal"><i class="flaticon-cancel-12"></i> Discard</button>
                                                                                <button type="submit" name="update" class="btn btn-primary">Save</button>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </form>
                                                        </li>
                                                    </ul>
                                                </td> -->
                                                <?php
                                                    if (in_array("2", $accessUserArray) || in_array("3", $accessUserArray) || in_array("4", $accessUserArray) || in_array("5", $accessUserArray) || $control_id == 0){
                                                ?>
                                                        <td>
                                                            <?php
                                                                if ((in_array("5", $accessUserArray)) || $control_id == 0){
                                                            ?>
                                                                    <a class="btn btn-success" href="delivered-status.php?id=<?php echo $row['order_id'];?>&page=accept-orders-connect">Delivered</a>
                                                            <?php
                                                                }
                                                            ?>
                                                            <?php
                                                                if ((in_array("2", $accessUserArray)) || $control_id == 0){
                                                            ?>
                                                                    <a class="btn btn-primary" href="pickup-status.php?id=<?php echo $row['order_id'];?>&page=accept-orders-connect">Pickup</a>
                                                            <?php
                                                                }
                                                            ?>
                                                            <?php
                                                                if ((in_array("3", $accessUserArray)) || $control_id == 0){
                                                            ?>
                                                                    <a data-toggle="modal" data-target="#cityDeleteModal<?php echo $row['order_id'] ?>">
                                                                        <input type="submit" value="Cancel" class="btn btn-danger mt-2">
                                                                    </a>
                                                                    <form action="razorpay_refund.php" method="post">
                                                                        <div class="modal fade" id="cityDeleteModal<?php echo $row['order_id'] ?>" tabindex="-1" role="dialog" aria-labelledby="cityDeleteLabel<?php echo $row['order_id'] ?>" aria-hidden="true">
                                                                            <div class="modal-dialog modal-dialog-centered" role="document">
                                                                                <div class="modal-content">
                                                                                    <div class="modal-header">
                                                                                        <h5 class="modal-title" id="cityDeleteLabel<?php echo $row['order_id'] ?>">Cancel Order</h5>
                                                                                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                                                                            <svg aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-x"><line x1="18" y1="6" x2="6" y2="18"></line><line x1="6" y1="6" x2="18" y2="18"></line></svg>
                                                                                        </button>
                                                                                    </div>
                                                                                    <div class="modal-body">
                                                                                        <p class="text-center">Are you sure to delete <?php echo $row['order_string'] ?>!</p>
                                                                                        <input type="hidden" name="order_id" value="<?php echo $row['order_id'] ?>">
                                                                                        <input type="hidden" name="page" value="pending-orders-connect">
                                                                                        <input type="text" name="cancel_reason" class="form-control" placeholder="Cancel Reason" required>
                                                                                    </div>
                                                                                    <div class="modal-footer">
                                                                                        <button class="btn" data-dismiss="modal"><i class="flaticon-cancel-12"></i> Discard</button>
                                                                                        <?php
                                                                                            // if($payment_method == 1 || $payment_method == 3 || $payment_method == 4){
                                                                                        ?>
                                                                                                <input type="submit" value="Cancel" class="btn btn-danger" name="cancel">
                                                                                        <?php
                                                                                            // } else if($payment_method == 2 || $payment_method == 5 || $payment_method == 6){
                                                                                        ?>
                                                                                                <!-- <input type="submit" value="Refund To Razorpay" class="btn btn-danger" name="razorpay_refund">
                                                                                                <input type="submit" value="Refund To Wallet" class="btn btn-danger" name="wallet_refund"> -->
                                                                                        <?php
                                                                                            // }
                                                                                        ?>
                                                                                    </div>
                                                                                </div>
                                                                            </div>
                                                                        </div>
                                                                    </form>
                                                            <?php
                                                                }
                                                            ?>
                                                            <?php
                                                                if ((in_array("4", $accessUserArray)) || $control_id == 0){
                                                                    if($row['order_status'] == 3){
                                                                        echo "Delivery partner not assigned!";
                                                                    }else{
                                                                        // if($row['order_status'] == 4){
                                                                        if($ready_status == 0){
                                                            ?>
                                                                            <form method="post">
                                                                                <input type="hidden" name="order_id" value="<?php echo $row['order_id'];?>">
                                                                                <input type="submit" value="READY" name="ready" class="btn btn-success">
                                                                            </form>
                                                            <?php
                                                                        } else{
                                                                            if($row['order_status'] == 5){
                                                                                echo "Notification Sent";
                                                                            }
                                                                        }
                                                                    }
                                                                }
                                                            ?>
                                                        </td>
                                                <?php
                                                    }
                                                ?>
                                            </tr>
                                        <?php
                                            }
                                        ?>
                                    </tbody>
                                </table>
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
    </script>
</body>
</html>