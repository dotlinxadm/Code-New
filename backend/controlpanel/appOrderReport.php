<?php
    include('include/connection.php');
    // ini_set("display_errors", "on");
    $pageName = 'App Order Orders';
    $appOrderReportActivation = 'active';
    $appOrderReportToggle = 'true';

	if ((!in_array("182", $accessUserArray)) && $control_id != 0){
        header("Location: dashboard.php?err=No access to view that page");
    }

    $fdate = $tdate = date('Y-m-d');

    if(!empty($_REQUEST["fdate"])){
        $fdate = $_REQUEST["fdate"];
    }

    if(!empty($_REQUEST["tdate"])){
        $tdate = $_REQUEST["tdate"];
    }

    $serviceID = 'ALL';
    if(!empty($_REQUEST["service"])){
        $serviceID = $_REQUEST["service"];
    }

    $allSelected= $connectSelected = "";
    if($serviceID == "ALL"){
        $allSelected = 'selected';
    } else{
        $connectSelected = 'selected';
    }
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1, shrink-to-fit=no">
    <title>App Orders Report | Moving Bazaar</title>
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

    <link rel="stylesheet" type="text/css" href="plugins/table/datatable/datatables.css">
    <link rel="stylesheet" type="text/css" href="plugins/table/datatable/custom_dt_html5.css">
    <link rel="stylesheet" type="text/css" href="plugins/table/datatable/dt-global_style.css">
    <style>
        ul{
            list-style-type: none;
        }
        .widget-content-area{
            padding: 20px;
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
                <div class="row mb-3 mt-3">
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
                                <?php
                                    if($control_id != 2){
                                ?>
                                    <div class="row mb-3">
                                        <div class="col-sm-4">
                                            <select name="service" id="service" class="form-control" autocomplete="off">
                                                <option <?php echo $allSelected ?> value="ALL">All</option>
                                                <!-- <option <?php echo $connectSelected ?> value="Connect">Connect</option> -->
                                                <?php
                                                    $sql2 = "SELECT * FROM service ORDER BY service_name ASC";
                                                    $result2 = $conn->query($sql2);
                                                    while ($row2 = $result2->fetch_assoc()) {
                                                        $serviceSelected = "";
                                                        if($row2['service_id'] == $serviceID){
                                                            $serviceSelected = 'selected';
                                                        }
                                                ?>
                                                        <option <?php echo $serviceSelected ?> value="<?php echo $row2['service_id'];?>"><?php echo $row2['service_name'];?></option>
                                                <?php
                                                    }
                                                ?>
                                            </select>
                                        </div>
                                        <div class="col-sm-4">
                                            <input type="date" name="date" id="fdate" class="form-control" value="<?php echo $fdate ?>">
                                        </div>
                                        <div class="col-sm-4">
                                            <input type="date" name="date" id="tdate" class="form-control" value="<?php echo $tdate ?>">
                                        </div>
                                    </div>
                                <?php
                                    } else{
                                ?>
                                        <div class="row mb-3">
                                            <input type="hidden" name="service" id="service" value="ALL">
                                            <div class="col-sm-6">
                                                <input type="date" name="date" id="fdate" class="form-control" value="<?php echo $fdate ?>">
                                            </div>
                                            <div class="col-sm-6">
                                                <input type="date" name="date" id="tdate" class="form-control" value="<?php echo $tdate ?>">
                                            </div>
                                        </div>
                                <?php
                                    }
                                ?>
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
                                        <h4>App Orders Report</h4>
                                    </div>
                                </div>
                            </div>
                            <div class="widget-content widget-content-area">
                                <div class="widget-content widget-content-area br-6">
                                    <div class="table-responsive mb-4 mt-4">
                                        <table id="html5-extension" class="table dt-table-hover" style="width:100%">
                                            <thead>
                                                <tr>
                                                    <th>#</th>
                                                    <th>Order Status</th>
                                                    <th>Cancelled By</th>
                                                    <th>Cancel Reason</th>
                                                    <th>Customer Name</th>
                                                    <?php
                                                        if($control_id != 2){
                                                            ?>
                                                                <th>Restaurant Name</th>
                                                            <?php
                                                        }
                                                    ?>
                                                    <th>DE Name</th>
                                                    <th>Zone</th>
                                                    <th>Date / Time</th>
                                                    <th>Order Id</th>
                                                    <th>Coupon Applied</th>
                                                    <th>Sub Total</th>
                                                    <th>Peak</th>
                                                    <th>DC</th>
                                                    <th>Tax</th>
                                                    <th>Surge</th>
                                                    <th>Tips</th>
                                                    <th>Offer Amount</th>
                                                    <th>Wallet Amount</th>
                                                    <th>Grand Total</th>
                                                    <th>Payment Type</th>
                                                    <th>Placed</th>
                                                    <th>Accepted</th>
                                                    <th>Rider Assigned</th>
                                                    <th>Ready Time</th>
                                                    <th>Shop Reached Time</th>
                                                    <th>Pickup Time</th>
                                                    <th>DL Reached</th>
                                                    <th>Deliver Time</th>
                                                    <th>Item Details</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <?php
                                                    if($control_id == 0 || $control_id == 8){
                                                        if($serviceID != "ALL" || $serviceID != 0){
                                                            $sql = "SELECT orders.* FROM orders JOIN shop ON orders.shop_id = shop.login_id WHERE shop.service_id='$serviceID' AND orders.order_date BETWEEN '$fdate' AND '$tdate' AND (orders.os != 3) AND orders.city_id != 1 ORDER BY orders.order_id DESC";
                                                        } else{
                                                            if($serviceID == "ALL"){
                                                                $sql = "SELECT * FROM orders WHERE order_date BETWEEN '$fdate' AND '$tdate' AND (os != 3) AND city_id != 1 ORDER BY order_id DESC";
                                                            } else{
                                                                $sql = "SELECT * FROM orders WHERE order_type=1 AND order_date BETWEEN '$fdate' AND '$tdate' AND (os != 3) AND city_id != 1 ORDER BY order_id DESC";
                                                            }
                                                        }
                                                    }else{
                                                        if($control_id == 1 || $control_id == 6 || $control_id == 7 || $control_id == 8 || $control_id == 10){
                                                            if($serviceID != "ALL" || $serviceID != 0){
                                                                $sql = "SELECT orders.* FROM orders JOIN shop ON orders.shop_id = shop.login_id WHERE shop.service_id='$serviceID' AND orders.city_id='$login_city_id' AND orders.order_date BETWEEN '$fdate' AND '$tdate' AND (orders.os != 3) AND orders.city_id != 1 ORDER BY orders.order_id DESC";
                                                            } else{
                                                                if($serviceID == "ALL"){
                                                                    $sql = "SELECT * FROM orders WHERE city_id='$login_city_id' AND order_date BETWEEN '$fdate' AND '$tdate' AND (os != 3) AND city_id != 1 ORDER BY order_id DESC";
                                                                } else{
                                                                    $sql = "SELECT * FROM orders WHERE city_id='$login_city_id' AND order_type=1 AND order_date BETWEEN '$fdate' AND '$tdate' AND (os != 3) AND city_id != 1 ORDER BY order_id DESC";
                                                                }
                                                            }
                                                        }else{
                                                            if($control_id == 5){
                                                                if($serviceID != "ALL" || $serviceID != 0){
                                                                    $sql = "SELECT orders.* FROM orders JOIN shop ON orders.shop_id = shop.login_id WHERE shop.service_id='$serviceID' AND orders.area_id='$login_id' AND orders.order_date BETWEEN '$fdate' AND '$tdate' AND (orders.os != 3) AND orders.city_id != 1 ORDER BY orders.order_id DESC";
                                                                } else{
                                                                    if($serviceID == "ALL"){
                                                                        $sql = "SELECT * FROM orders WHERE area_id='$login_id' AND order_date BETWEEN '$fdate' AND '$tdate' AND (os != 3) AND city_id != 1 ORDER BY order_id DESC";
                                                                    } else{
                                                                        $sql = "SELECT * FROM orders WHERE area_id='$login_id' AND order_type=1 AND order_date BETWEEN '$fdate' AND '$tdate' AND (os != 3) AND city_id != 1 ORDER BY order_id DESC";
                                                                    }
                                                                }
                                                            }else{
                                                                $sql = "SELECT * FROM orders WHERE shop_id='$login_id' AND order_date BETWEEN '$fdate' AND '$tdate' AND (os != 3) AND city_id != 1 ORDER BY order_id DESC";
                                                            }
                                                        }
                                                    }
                                                    $result = $conn->query($sql);
                                                    $count = 1;
                                                    while($row = $result->fetch_assoc()){
                                                        $shop_id = $row['shop_id'];
                                                        $area_id = $row['area_id'];
                                                        $user_id = $row['user_id'];
                                                        $order_id = $row['order_id'];
                                                        $order_type = $row['order_type'];
                                                        $delivery_type = $row['delivery_type'];
                                                        $payment_method = $row['payment_method'];
                                                        $order_status = $row['order_status'];
                                                        $delivery_partner_id = $row['delivery_partner_id'];
                                                        $wallet_amount = $row['wallet_amount'];

                                                        $bg_class = '';

                                                        switch ($order_status) {
                                                            case '0':
                                                                $order_status_type = "Cancelled";
                                                                $bg_class = 'badge-danger';
                                                                break;
                                                            case '1':
                                                                $order_status_type = "Pending";
                                                                $bg_class = 'badge-warning';
                                                                break;
                                                            case '2':
                                                                $order_status_type = "Placed";
                                                                $bg_class = 'badge-primary';
                                                                break;
                                                            case '3':
                                                                $order_status_type = "Accepted";
                                                                $bg_class = 'badge-secondary';
                                                                break;
                                                            case '4':
                                                                $order_status_type = "Delivery Partner Assigned";
                                                                $bg_class = 'badge-secondary';
                                                                break;
                                                            case '5':
                                                                $order_status_type = "Ready";
                                                                $bg_class = 'badge-secondary';
                                                                break;
                                                            case '6':
                                                                $order_status_type = "PickUp Shop Reached";
                                                                $bg_class = 'badge-info';
                                                                break;
                                                            case '7':
                                                                $order_status_type = "Picked Up";
                                                                $bg_class = 'badge-info';
                                                                break;
                                                            case '8':
                                                                $order_status_type = "Delivery Location Reached";
                                                                $bg_class = 'badge-info';
                                                                break;
                                                            case '9':
                                                                $order_status_type = "Delivered";
                                                                $bg_class = 'badge-success';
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

                                                                    switch ($order_status) {
                                                                        case '0':
                                                                            $order_status_type = "Cancelled";
                                                                            $bg_class = 'badge-danger';
                                                                            break;
                                                                        case '1':
                                                                            $order_status_type = "Pending";
                                                                            $bg_class = 'badge-warning';
                                                                            break;
                                                                        case '2':
                                                                            $order_status_type = "Placed";
                                                                            $bg_class = 'badge-primary';
                                                                            break;
                                                                        case '3':
                                                                            $order_status_type = "Accepted";
                                                                            $bg_class = 'badge-secondary';
                                                                            break;
                                                                        case '4':
                                                                            $order_status_type = "Ready";
                                                                            $bg_class = 'badge-info';
                                                                            break;
                                                                        case '5':
                                                                            $order_status_type = "Delivered";
                                                                            $bg_class = 'badge-success';
                                                                            break;
                                                                    }
                                                                }else{
                                                                    $order_type_name = "Pre Order";
                                                                }
                                                            }
                                                        }

                                                        $orderDetails = '';

                                                        $login_name = '';

                                                        $sql1 = "SELECT * FROM login WHERE login_id='$shop_id'";
                                                        $result1 = $conn->query($sql1);
                                                        if($result1->num_rows){
                                                            $row1 = $result1->fetch_assoc();

                                                            $login_name = $row1['login_name'];
                                                        }

                                                        $sql2 = "SELECT * FROM area WHERE login_id='$area_id'";
                                                        $result2 = $conn->query($sql2);
                                                        $row2 = $result2->fetch_assoc();

                                                        $sql3 = "SELECT * FROM user WHERE user_id='$user_id'";
                                                        $result3 = $conn->query($sql3);
                                                        $row3 = $result3->fetch_assoc();

                                                        $user_name = $row3['user_name'];

                                                        $sql4 = "SELECT * FROM payment_mode WHERE payment_mode_id='$payment_method'";
                                                        $result4 = $conn->query($sql4);
                                                        $row4 = $result4->fetch_assoc();

                                                        $sql5 = "SELECT * FROM delivery_partner WHERE login_id='$delivery_partner_id'";
                                                        $result5 = $conn->query($sql5);
                                                        if($result5->num_rows){
                                                            $row5 = $result5->fetch_assoc();

                                                            $delivery_partner_name = $row5['delivery_partner_name'];
                                                        } else{
                                                            $delivery_partner_name = 'N/A';
                                                        }

                                                        $sql6 = "SELECT * FROM order_detail WHERE order_id='$order_id'";
                                                        $result6 = $conn->query($sql6);
                                                        while($row6 = $result6->fetch_assoc()){
                                                            $productName = $row6['name'].' ('. $row6['product_variation_name'] .')';
                                                            $orderDetails .= $productName.', ';
                                                        }
                                                ?>
                                                    <tr>
                                                        <td><?php echo $count++ ?></td>
                                                        <td><span class="badge <?php echo $bg_class ?>"><?php echo $order_status_type ?></span></td>
                                                        <td>
                                                            <?php
                                                                if($row['order_status'] == 0){
                                                            ?>
                                                                    <?php echo $row['cancelled_by'];?>
                                                            <?php
                                                                } else{
                                                            ?>
                                                                    <span>N/A</span>
                                                            <?php
                                                                }
                                                            ?>
                                                        </td>
                                                        <td>
                                                            <?php
                                                                if($row['cancel_reason']){
                                                            ?>
                                                                    <?php echo $row['cancel_reason'];?>
                                                            <?php
                                                                } else{
                                                            ?>
                                                                    <span>N/A</span>
                                                            <?php
                                                                }
                                                            ?>
                                                        </td>
                                                        <td><?php echo $user_name ;?></td>
                                                        <?php
                                                            if($control_id != 2){
                                                                if($user_name == 'PORTAL'){
                                                        ?>
                                                                <td><?php echo $row3['shop_name']; ?></td>
                                                        <?php } else { ?>
                                                                <td><?php echo $login_name ?></td>
                                                        <?php
                                                            } }
                                                        ?>
                                                        <td><?php echo $delivery_partner_name ?></td>
                                                        <td><?php echo $row2['area_name'] ?></td>
                                                        <td><?php echo date('d-m-Y', strtotime($row['order_date'])).' / '.date('h:i:s A', strtotime($row['order_time']));?></td>
                                                        <td><a href="view-orders.php?id=<?php echo $row['order_string'];?>"><?php echo $row['order_string'] ?></a></td>
                                                        <td>
                                                            <?php
                                                                if($row['offer_code']){
                                                            ?>
                                                                    <?php echo $row['offer_code'];?>
                                                            <?php
                                                                } else{
                                                            ?>
                                                                    <span>N/A</span>
                                                            <?php
                                                                }
                                                            ?>
                                                        </td>
                                                        <td><?php echo $row['product_total'];?></td>
                                                        <td><?php echo $row['peak_charge'];?></td>
                                                        <td><?php echo $row['delivery_charge'];?></td>
                                                        <td><?php echo $row['tax_amount'];?></td>
                                                        <td><?php echo $row['surge_charge'];?></td>
                                                        <td><?php echo $row['tip_amount'];?></td>
                                                        <td><?php echo $row['offer_amount'];?></td>
                                                        <td><?php echo $row['wallet_amount'];?></td>
                                                        <td><?php echo $row['total_amount'];?></td>
                                                        <td><?php echo $row4['payment_mode_name'];?></td>
                                                        <?php
                                                            if($row['order_time']){
                                                        ?>
                                                                <td><?php echo date('h:i A', strtotime($row['order_time']));?></td>
                                                        <?php
                                                            } else{
                                                        ?>
                                                                <td></td>
                                                        <?php
                                                            }
                                                        ?>
                                                        <?php
                                                            if($row['accepted_time']){
                                                        ?>
                                                                <td><?php echo date('h:i A', strtotime($row['accepted_time']));?></td>
                                                        <?php
                                                            } else{
                                                        ?>
                                                                <td></td>
                                                        <?php
                                                            }
                                                        ?>
                                                        <?php
                                                            if($row['rider_assigned_time']){
                                                        ?>
                                                                <td><?php echo date('h:i A', strtotime($row['rider_assigned_time']));?></td>
                                                        <?php
                                                            } else{
                                                        ?>
                                                                <td></td>
                                                        <?php
                                                            }
                                                        ?>
                                                        <?php
                                                            if($row['ready_time']){
                                                        ?>
                                                                <td><?php echo date('h:i A', strtotime($row['ready_time']));?></td>
                                                        <?php
                                                            } else{
                                                        ?>
                                                                <td></td>
                                                        <?php
                                                            }
                                                        ?>
                                                        <?php
                                                            if($row['pickup_shop_reached_time']){
                                                        ?>
                                                                <td><?php echo date('h:i A', strtotime($row['pickup_shop_reached_time']));?></td>
                                                        <?php
                                                            } else{
                                                        ?>
                                                                <td></td>
                                                        <?php
                                                            }
                                                        ?>
                                                        <?php
                                                            if($row['pickup_time']){
                                                        ?>
                                                                <td><?php echo date('h:i A', strtotime($row['pickup_time']));?></td>
                                                        <?php
                                                            } else{
                                                        ?>
                                                                <td></td>
                                                        <?php
                                                            }
                                                        ?>
                                                        <?php
                                                            if($row['delivery_location_reached_time']){
                                                        ?>
                                                                <td><?php echo date('h:i A', strtotime($row['delivery_location_reached_time']));?></td>
                                                        <?php
                                                            } else{
                                                        ?>
                                                                <td></td>
                                                        <?php
                                                            }
                                                        ?>
                                                        <?php
                                                            if($row['delivery_time']){
                                                        ?>
                                                                <td><?php echo date('h:i A', strtotime($row['delivery_time']));?></td>
                                                        <?php
                                                            } else{
                                                        ?>
                                                                <td></td>
                                                        <?php
                                                            }
                                                        ?>
                                                        <td><?php echo $orderDetails;?></td>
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

    <!-- NOTE TO Use Copy CSV Excel PDF Print Options You Must Include These Files  -->
    <script src="plugins/table/datatable/button-ext/dataTables.buttons.min.js"></script>
    <script src="plugins/table/datatable/button-ext/jszip.min.js"></script>    
    <script src="plugins/table/datatable/button-ext/buttons.html5.min.js"></script>
    <script src="plugins/table/datatable/button-ext/buttons.print.min.js"></script>
    <script>
        $('#html5-extension').DataTable( {
            dom: '<"row"<"col-md-12"<"row"<"col-md-6"B><"col-md-6"f> > ><"col-md-12"rt> <"col-md-12"<"row"<"col-md-5"i><"col-md-7"p>>> >',
            buttons: {
                buttons: [
                    { extend: 'csv', className: 'btn' },
                    { extend: 'excel', className: 'btn' }
                ]
            },
            "oLanguage": {
                "oPaginate": { "sPrevious": '<svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-arrow-left"><line x1="19" y1="12" x2="5" y2="12"></line><polyline points="12 19 5 12 12 5"></polyline></svg>', "sNext": '<svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-arrow-right"><line x1="5" y1="12" x2="19" y2="12"></line><polyline points="12 5 19 12 12 19"></polyline></svg>' },
                "sInfo": "Showing _END_ of _MAX_ records",
                "sSearch": '<svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-search"><circle cx="11" cy="11" r="8"></circle><line x1="21" y1="21" x2="16.65" y2="16.65"></line></svg>',
                "sSearchPlaceholder": "Search...",
               "sLengthMenu": "Results :  _MENU_",
            },
            "stripeClasses": [],
            "lengthMenu": [100, 30, 50, 100],
            "pageLength": 100
        } );
    </script>
    <script>
        function search(){
            var fdate = document.getElementById('fdate').value;
            var tdate=document.getElementById('tdate').value;
            var service=document.getElementById('service').value;

            if(fdate == ""){
                $("#fdate").css("border", "1px solid red");
            } else{
                if(tdate == ""){
                    $("#tdate").css("border", "1px solid red");
                } else{
                    location.replace("appOrderReport.php?fdate="+fdate+"&tdate="+tdate+"&service="+service);
                }
            }
        }
    </script>
</body>
</html>