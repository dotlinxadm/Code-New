<?php
    include('include/connection.php');
    include("../api/onesignalUser.php");
    include('../api/distance_calculator.php');
    date_default_timezone_set("Asia/Dubai");

    $pageName = 'New Preorders';
    $neworderpreActivation = 'active';
    $neworderpreToggle = 'true';

    // if ((!in_array("154", $accessUserArray)) && $control_id != 0){
        header("Location: dashboard.php?err=No access to view that page");
    // }

    $time = date("H:i:s");

    if(isset($_POST['pickup'])){
        $order_id = $_POST['order_id'];

        $sql = "SELECT * FROM orders WHERE order_id='$order_id'";
        $result = $conn->query($sql);
        $row = $result->fetch_assoc();

        $user_id = $row['user_id'];

        $sql5 = "SELECT * FROM user WHERE user_id='$user_id'";
        $result5 = $conn->query($sql5);
        $row5 = $result5->fetch_assoc();

        $user_name = $row5['user_name'];
        $fcm_key = $row5['user_fcm_token'];

        $title = 'Hi '.$user_name;
        $res = sendnotificationToUser($user_id, $title, "Your order has been pickedup", '', $order_id, '7', '', 1);

        $sql = "UPDATE orders SET order_status='7',pickup_time='$time' WHERE order_id='$order_id'";
        if($conn->query($sql)==TRUE){
            header("Location: new-orders-preorder.php?msg=Order Pickedup");
        }
    }
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1, shrink-to-fit=no">
    <title>New Pre Orders | Moving Bazaar</title>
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

    <style>
        ul{
            list-style-type: none;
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
                                    <div class="col-xl-10 col-md-10 col-sm-10 col-10">
                                        <h4>New Pre Orders <?php echo $shop['login_name'] ?></h4>
                                    </div>
                                </div>
                            </div>
                            <div class="widget-content widget-content-area">
                                <table id="zero-config" class="table dt-table-hover" style="width:100%">
                                    <thead>
                                        <tr>
                                            <th>#</th>
                                            <th>Order Id</th>
                                            <?php
                                                if($control_id != 2){
                                                    ?>
                                                        <th>Shop Name</th>
                                                    <?php
                                                }
                                            ?>
                                            <th>Area Name</th>
                                            <th>Date/Time</th>
                                            <th>User Name</th>
                                            <th>Phone Number</th>
                                            <th>Address</th>
                                            <th>Amount</th>
                                            <th>Delivery Balance</th>
                                            <th>To Pay</th>
                                            <th>Order Type</th>
                                            <th>Payment Type</th>
                                            <?php
                                                if (in_array("1", $accessUserArray) || in_array("3", $accessUserArray) || $control_id == 0){
                                            ?>
                                                    <th>Action</th>
                                            <?php
                                                }
                                            ?>
                                            <?php
                                                // if (in_array("6", $accessUserArray) || $control_id == 0){
                                            ?>
                                                    <!-- <th>Edit</th> -->
                                            <?php
                                                // }
                                            ?>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php
                                            if($control_id == 0){
                                                $sql = "SELECT * FROM orders WHERE order_status='2' AND order_type=0 AND delivery_type=2 ORDER BY order_id DESC";
                                            }else{
                                                if($control_id == 1 || $control_id == 6 || $control_id == 7 || $control_id == 8 || $control_id == 10){
                                                    $sql = "SELECT * FROM orders WHERE order_status='2' AND city_id='$login_city_id' AND order_type=0 AND delivery_type=2 ORDER BY order_id DESC";
                                                }else{
                                                    if($control_id == 5){
                                                        $sql = "SELECT * FROM orders WHERE order_status='2' AND area_id='$login_id' AND order_type=0 AND delivery_type=2 ORDER BY order_id DESC";
                                                    }else{
                                                        $sql = "SELECT * FROM orders WHERE order_status='2' AND shop_id='$login_id' AND order_type=0 AND delivery_type=2 ORDER BY order_id DESC";
                                                    }
                                                }
                                            }
                                            $result = $conn->query($sql);
                                            $count = 1;
                                            while($row = $result->fetch_assoc()){

                                                $shop_id = $row['shop_id'];
                                                $area_id = $row['area_id'];
                                                $user_id = $row['user_id'];
                                                $order_type = $row['order_type'];
                                                $delivery_type = $row['delivery_type'];
                                                $payment_method = $row['payment_method'];
                                                $wallet_order = $row['wallet'];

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

                                                $sql2 = "SELECT * FROM area WHERE login_id='$area_id'";
                                                $result2 = $conn->query($sql2);
                                                $row2 = $result2->fetch_assoc();

                                                $sql3 = "SELECT * FROM user WHERE user_id='$user_id'";
                                                $result3 = $conn->query($sql3);
                                                $row3 = $result3->fetch_assoc();

                                                $sql4 = "SELECT * FROM payment_mode WHERE payment_mode_id='$payment_method'";
                                                $result4 = $conn->query($sql4);
                                                $row4 = $result4->fetch_assoc();

                                                $payment_mode_name = $row4['payment_mode_name'];

                                                if($payment_method == 2 && $wallet_order!=0){
                                                    $payment_mode_name = "Razorpay + Wallet";
                                                }

                                                if($payment_method == 1 && $wallet_order!=0){
                                                    $payment_mode_name = "COD + Wallet";
                                                }
                                        ?>
                                            <tr>
                                                <td><?php echo $count++ ?></td>
                                                <td><a href="view-orders.php?id=<?php echo $row['order_string'];?>"><?php echo $row['order_string'] ?></a></td>
                                                <?php
                                                    if($control_id !=2){
                                                        ?>
                                                            <td><?php echo $row1['login_name'] ?></td>
                                                        <?php
                                                    }
                                                ?>
                                                <td><?php echo $row2['area_name'] ?></td>
                                                <td><?php echo date('d-m-Y', strtotime($row['order_date'])).' / '.date('h:i:s A', strtotime($row['order_time']));?></td>
                                                <td><?php echo $row3['user_name'];?></td>
                                                <td><?php echo $row3['user_phone_number'];?></td>
                                                <td><?php echo $row['user_address_details'];?></td>
                                                <td><?php echo $row['total_amount'];?></td>
                                                <td><?php echo $row['delivery_balance'];?></td>
                                                <td><?php echo $row['to_pay'];?></td>
                                                <td><?php echo $order_type_name;?></td>
                                                <td><?php echo $payment_mode_name;?></td>
                                                <?php
                                                    if (in_array("1", $accessUserArray) || in_array("2", $accessUserArray) || in_array("3", $accessUserArray) || $control_id == 0){
                                                ?>
                                                        <td>
                                                            <form method="post">
                                                                <input type="hidden" name="order_id" value="<?php echo $row['order_id'];?>">
                                                                <?php
                                                                    if ((in_array("1", $accessUserArray)) || $control_id == 0){
                                                                ?>
                                                                        <a class="btn btn-success" href="accept-order.php?id=<?php echo $row['order_id'];?>&page=new-orders-preorder">Accept</a>
                                                                <?php
                                                                    }
                                                                ?>
                                                            </form>
                                                            <?php
                                                                if ((in_array("3", $accessUserArray)) || $control_id == 0){
                                                            ?>
                                                                    <a data-toggle="modal" data-target="#cityDeleteModal<?php echo $row['order_id'] ?>">
                                                                        <input type="submit" value="Cancel" class="btn btn-danger">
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
                                                                                        <input type="hidden" name="page" value="new-orders">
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
                                                        </td>
                                                <?php
                                                    }
                                                ?>
                                                <?php
                                                    // if (in_array("6", $accessUserArray) || $control_id == 0){
                                                ?>
                                                        <!-- <a class="btn btn-dark" href="edit-orders.php?id=<?php echo $row['order_string'];?>">Edit</a> -->
                                                <?php
                                                    // }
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
                "sInfo": "Showing page _PAGE_ of _PAGES_",
                "sSearch": '<svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-search"><circle cx="11" cy="11" r="8"></circle><line x1="21" y1="21" x2="16.65" y2="16.65"></line></svg>',
                "sSearchPlaceholder": "Search...",
               "sLengthMenu": "Results :  _MENU_",
            },
            "stripeClasses": [],
            "lengthMenu": [7, 10, 20, 50],
            "pageLength": 7 
        });
    </script>
</body>
</html>