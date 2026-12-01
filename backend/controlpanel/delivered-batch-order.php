<?php
    include('include/connection.php');
    include("../api/onesignalUser.php");
    include('../api/distance_calculator.php');
    date_default_timezone_set("Asia/Dubai");

    $pageName = 'Delivered Batch Orders';
    $deliverbatchorderActivation = 'active';
    $deliverbatchorderToggle = 'true';

	if ((!in_array("164", $accessUserArray)) && $control_id != 0){
        header("Location: dashboard.php?err=No access to view that page");
    }

    $time = date("H:i:s");

    $fdate = $tdate = date('Y-m-d');

    if(!empty($_REQUEST["fdate"])){
        $fdate = $_REQUEST["fdate"];
    }

    if(!empty($_REQUEST["tdate"])){
        $tdate = $_REQUEST["tdate"];
    }

    // if(isset($_POST['deliver'])){
    //     $batch_orders_id = $_POST['batch_orders_id'];

    //     $sql = "SELECT * FROM batch_orders WHERE batch_orders_id='$batch_orders_id'";
    //     $result = $conn->query($sql);
    //     $row = $result->fetch_assoc();

    //     $user_id = $row['user_id'];

    //     $sql = "UPDATE batch_orders SET status='6',delivered_time='$time' WHERE batch_orders_id='$batch_orders_id'";
    //     if($conn->query($sql)==TRUE){

    //         $sql5 = "SELECT * FROM user WHERE user_id='$user_id'";
    //         $result5 = $conn->query($sql5);
    //         $row5 = $result5->fetch_assoc();

    //         $user_name = $row5['user_name'];

    //         $title = 'Hi '.$user_name;
    //         $res = sendnotificationToUser($user_id, $title, "Your order has been delivered", '', $batch_orders_id, '6', '', 1);

    //         header("Location: accept-batch-order.php?msg=Order Delivered");
    //     }
    // }
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1, shrink-to-fit=no">
    <title>Delivered Batch Orders | Moving Bazaar</title>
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
                <div class="row mb-3">
                    <div class="col-sm-12">
                        <div class="statbox widget box box-shadow">
                            <div class="widget-header">
                                <div class="row">
                                    <div class="col-xl-10 col-md-10 col-sm-10 col-10">
                                        <h4>Filter</h4>
                                    </div>
                                </div>
                            </div>
                            <div class="widget-content widget-content-area">
								<div class="row mb-3">
									<div class="col-sm-6">
										<input type="date" name="date" id="fdate" class="form-control" value="<?php echo $fdate ?>">
									</div>
									<div class="col-sm-6">
										<input type="date" name="date" id="tdate" class="form-control" value="<?php echo $tdate ?>">
									</div>
								</div>
								<div class="row">
									<div class="col-sm-10"></div>
									<div class="col-sm-2">
										<input type="button" class="btn btn-success" style="width: 100%" value="Submit" onclick="search()">
									</div>
								</div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="col-sm-12">
                        <div class="statbox widget box box-shadow">
                            <div class="widget-header">
                                <div class="row">
                                    <div class="col-xl-10 col-md-10 col-sm-10 col-10">
                                        <h4>Accept Batch Orders</h4>
                                    </div>
                                </div>
                            </div>
                            <div class="widget-content widget-content-area">
                                <table id="zero-config" class="table dt-table-hover" style="width:100%">
                                    <thead>
                                        <tr>
                                            <th>#</th>
                                            <th>Order Id</th>
                                            <th>Delivery Partner</th>
                                            <th>User Name</th>
                                            <th>Category</th>
                                            <th>Payment Method</th>
                                            <th>Delivery Tip</th>
                                            <th>Peak Charges</th>
                                            <th>Delivery Charges</th>
                                            <th>Total Amount</th>
                                            <th>Wallet Amount</th>
                                            <th>Delivery Instructions</th>
                                            <th>Pickup Location</th>
                                            <th>Date/Time</th>
                                            <!-- <th>Action</th> -->
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php
                                            $sql = "SELECT * FROM batch_orders WHERE status='6' AND date BETWEEN '$fdate' AND '$tdate'";
                                            $result = $conn->query($sql);
                                            $count = 1;
                                            while ($row = $result->fetch_assoc()) {
                                                $user_id = $row['user_id'];
                                                $category_id = $row['category_id'];
                                                $payment_method = $row['payment_method'];
                                                $delivery_partner_id = $row['delivery_partner_id'];

                                                $sql1 = "SELECT user_name FROM user WHERE user_id='$user_id'";
                                                $result1 = $conn->query($sql1);
                                                $row1 = $result1->fetch_assoc();

                                                $sql2 = "SELECT pickn_category_name FROM pickn_category WHERE pickn_category_id='$category_id'";
                                                $result2 = $conn->query($sql2);
                                                $row2 = $result2->fetch_assoc();

                                                $sql3 = "SELECT payment_mode_name FROM payment_mode WHERE payment_mode_id='$payment_method'";
                                                $result3 = $conn->query($sql3);
                                                $row3 = $result3->fetch_assoc();

                                                $sql4 = "SELECT delivery_partner_name FROM delivery_partner WHERE login_id='$delivery_partner_id'";
                                                $result4 = $conn->query($sql4);
                                                $row4 = $result4->fetch_assoc();

                                                $sql5 = "SELECT * FROM batch_task WHERE batch_orders_id='$batch_orders_id'";
                                                $result5 = $conn->query($sql);
                                                $total = $result5->num_rows;

                                                $sql6 = "SELECT * FROM batch_task WHERE batch_orders_id='$batch_orders_id' AND status=3";
                                                $result6 = $conn->query($sql6);
                                                $total1 = $result6->num_rows;

                                                ?>
                                                    <tr>
                                                        <td><?php echo $count++ ?></td>
                                                        <td><a href="batch-order-detials.php?id=<?php echo $row['batch_orders_id'];?>"><?php echo $row['batch_order_string'] ?></a></td>
                                                        <td><?php echo $row4['delivery_partner_name'];?></td>
                                                        <td><?php echo $row1['user_name'];?></td>
                                                        <td><?php echo $row2['pickn_category_name'];?></td>
                                                        <td><?php echo $row3['payment_mode_name'];?></td>
                                                        <td><?php echo $row['delivery_tip'] ?></td>
                                                        <td><?php echo $row['peak_charges'] ?></td>
                                                        <td><?php echo $row['delivery_charge'] ?></td>
                                                        <td><?php echo $row['total_amount'] ?></td>
                                                        <td><?php echo $row['wallet_amount'] ?></td>
                                                        <td><?php echo $row['delivery_instructions'] ?></td>
                                                        <td><?php echo $row['pickup_location_name'] ?></td>
                                                        <td><?php echo date('d-m-Y', strtotime($row['date'])).' / '.date('h:i:s A', strtotime($row['time']));?></td>
                                                        <!-- <td>
                                                            <form method="post">
                                                                <input type="hidden" name="batch_orders_id" value="<?php echo $row['batch_orders_id'];?>">
                                                                <input type="submit" value="PICKUP" name="pickup" class="btn btn-success">
                                                                <?php
                                                                    if($total = $total1){
                                                                ?>
                                                                        <input type="submit" value="DELIVERED" name="deliver" class="btn btn-primary">
                                                                <?php
                                                                    }
                                                                ?>
                                                            </form>
                                                        </td> -->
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
        function search(){
            var fdate = document.getElementById('fdate').value;
            var tdate=document.getElementById('tdate').value;

            if(fdate == ""){
                $("#fdate").css("border", "1px solid red");
            } else{
                if(tdate == ""){
                    $("#tdate").css("border", "1px solid red");
                } else{
                    location.replace("delivered-batch-order.php?fdate="+fdate+"&tdate="+tdate);
                }
            }
        }
    </script>
</body>
</html>