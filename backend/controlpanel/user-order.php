<?php
    include('include/connection.php');
    // include('include/order-popup.php');
    // include('include/connect-order-popup.php');

    $pageName = 'Users';
    $userActivation = 'active';
    $userToggle = 'true';

    $id = $_REQUEST['id'];

    $sql = "SELECT * FROM user WHERE user_id='$id'";
    $result = $conn->query($sql);
    $userTable = $result->fetch_assoc();

    $sql1 = "SELECT * FROM orders WHERE ((order_type=0 AND delivery_type=0 AND order_status=9) OR (order_type=0 AND delivery_type=2 AND order_status=9) OR (order_type=0 AND delivery_type=1 AND order_status=5)) AND user_id='$id'";
    $result1 = $conn->query($sql1);
    $sheptoDelOrders = $result1->num_rows;

    $sql1 = "SELECT * FROM orders WHERE ((order_type=0 AND delivery_type=0 AND order_status=0) OR (order_type=0 AND delivery_type=2 AND order_status=0) OR (order_type=0 AND delivery_type=1 AND order_status=0)) AND user_id='$id'";
    $result1 = $conn->query($sql1);
    $sheptoCanOrders = $result1->num_rows;

    $sql1 = "SELECT * FROM orders WHERE order_type=1 AND delivery_type=0 AND order_status=9 AND user_id='$id'";
    $result1 = $conn->query($sql1);
    $connectDelOrders = $result1->num_rows;

    $sql1 = "SELECT * FROM orders WHERE order_type=1 AND delivery_type=0 AND order_status=0 AND user_id='$id'";
    $result1 = $conn->query($sql1);
    $connectCanOrders = $result1->num_rows;

    $sql1 = "SELECT * FROM batch_orders WHERE user_id='$id'AND status=6";
    $result1 = $conn->query($sql1);
    $batchDelOrders = $result1->num_rows;

    $sql1 = "SELECT * FROM batch_orders WHERE user_id='$id'AND status=0";
    $result1 = $conn->query($sql1);
    $batchCanOrders = $result1->num_rows;
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1, shrink-to-fit=no">
    <title><?php echo $userTable['user_name'] ?>'s Orders | Moving Bazaar</title>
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

                <div class="row layout-top-spacing">
                    <div id="tabsWithIcons" class="col-lg-12 col-12 layout-spacing">
                        <div class="statbox widget box box-shadow">
                            <div class="widget-header">
                                <div class="row">
                                    <div class="col-xl-12 col-md-12 col-sm-12 col-12">
                                        <h4><?php echo $userTable['user_name'] ?>'s Details</h4>
                                    </div>
                                </div>
                            </div>
                            <div class="widget-content widget-content-area animated-underline-content">
                                <form action="">
                                    <div class="row ml-2 mt-2">
                                        <div class="col-sm-6">
                                            <label>Name :</label> <span style="color:black"><?php echo $userTable['user_name'] ?></span>
                                        </div>
                                        <div class="col-sm-6">
                                            <label>Phone Number :</label> <span style="color:black"><?php echo $userTable['user_phone_number'] ?></span>
                                        </div>
                                        <div class="col-sm-6 mt-2">
                                            <label>Alternate Phone Number :</label> <span style="color:black"><?php echo $userTable['user_alternate_phone_number'] ?></span>
                                        </div>
                                        <div class="col-sm-6 mt-2">
                                            <label>User Email :</label> <span style="color:black"><?php echo $userTable['user_email'] ?></span>
                                        </div>
                                        <div class="col-sm-6 mt-2">
                                            <label>Moving Bazaar Delivered Orders :</label> <span style="color:black"><?php echo $sheptoDelOrders ?></span>
                                        </div>
                                        <div class="col-sm-6 mt-2">
                                            <label>Moving Bazaar Cancelled Orders :</label> <span style="color:black"><?php echo $sheptoCanOrders ?></span>
                                        </div>
                                        <!-- <div class="col-sm-6 mt-2">
                                            <label>Connect Delivered Orders :</label> <span style="color:black"><?php echo $connectDelOrders ?></span>
                                        </div>
                                        <div class="col-sm-6 mt-2">
                                            <label>Connect Cancelled Orders :</label> <span style="color:black"><?php echo $connectCanOrders ?></span>
                                        </div>
                                        <div class="col-sm-6 mt-2">
                                            <label>Batch Delivered Orders :</label> <span style="color:black"><?php echo $batchDelOrders ?></span>
                                        </div>
                                        <div class="col-sm-6 mt-2">
                                            <label>Batch Cancelled Orders :</label> <span style="color:black"><?php echo $batchCanOrders ?></span>
                                        </div> -->
                                    </div>
                                </form>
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
                                        <h4><?php echo $userTable['user_name'] ?>'s Moving Bazaar Orders</h4>
                                    </div>
                                </div>
                            </div>
                            <div class="widget-content widget-content-area">
                                <table id="zero-config" class="table dt-table-hover" style="width:100%">
                                    <thead>
                                        <tr>
                                            <th>#</th>
                                            <th>Status</th>
                                            <th>Order Id</th>
                                            <th>Order Type</th>
                                            <th>Payment Type</th>
                                            <th>Date / Time</th>
                                            <th>Total Amount</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php
                                            $sql = "SELECT * FROM orders WHERE order_type=0 AND user_id='$id' ORDER BY order_id DESC";
                                            $result = $conn->query($sql);
                                            if($result->num_rows > 0){
                                                $count = 1;
                                                while($row = $result->fetch_assoc()){
                                                    $user_id = $row['user_id'];
                                                    $payment_method = $row['payment_method'];

                                                    if(($row['order_type'] == 0 && $row['delivery_type'] == 0) || ($row['order_type'] == 0 && $row['delivery_type'] == 2)){
                                                        switch ($row['order_status']) {
                                                            case 0:
                                                                $status = 'Cancelled';
                                                                $bg_class = 'badge-dark';
                                                                break;
                                                            case 1:
                                                                $status = 'On Hold';
                                                                $bg_class = 'badge-warning';
                                                                break;
                                                            case 2:
                                                                $status = 'Placed';
                                                                $bg_class = 'badge-success';
                                                                break;
                                                            case 3:
                                                                $status = 'Accepted';
                                                                $bg_class = 'badge-secondary';
                                                                break;
                                                            case 4:
                                                                $status = 'Delivery partner assigned';
                                                                break;
                                                            case 5:
                                                                $status = 'Ready';
                                                                $bg_class = 'badge-primary';
                                                                break;
                                                            case 6:
                                                                $status = 'Pickup shop reached';
                                                                $bg_class = 'badge-info';
                                                                break;
                                                            case 7:
                                                                $status = 'Pickedup';
                                                                $bg_class = 'badge-info';
                                                                break;
                                                            case 8:
                                                                $status = 'Delivery Location Reached';
                                                                $bg_class = 'badge-info';
                                                                break;
                                                            case 9:
                                                                $status = 'Delivered';
                                                                $bg_class = 'badge-info';
                                                                break;
                                                        }
                                                    } else if($row['order_type'] == 0 && $row['delivery_type'] == 1){
                                                        switch ($row['order_status']) {
                                                            case 0:
                                                                $status = 'Cancelled';
                                                                $bg_class = 'badge-dark';
                                                                break;
                                                            case 1:
                                                                $status = 'On Hold';
                                                                $bg_class = 'badge-warning';
                                                                break;
                                                            case 2:
                                                                $status = 'Placed';
                                                                $bg_class = 'badge-success';
                                                                break;
                                                            case 3:
                                                                $status = 'Accepted';
                                                                $bg_class = 'badge-secondary';
                                                                break;
                                                            case 4:
                                                                $status = 'Ready';
                                                                $bg_class = 'badge-primary';
                                                                break;
                                                            case 5:
                                                                $status = 'Delivered';
                                                                $bg_class = 'badge-info';
                                                                break;
                                                        }
                                                    }
                                                    if($row['delivery_type'] == 0){
                                                        $delivery_type = "Normal";
                                                    } elseif($row['delivery_type'] == 1){
                                                        $delivery_type = "Self Pickup";
                                                    } else{
                                                        $delivery_type = "Pre Order";
                                                    }
                                                    
                                                    $sql1 = "SELECT * FROM payment_mode WHERE payment_mode_id='$payment_method'";
                                                    $result1 = $conn->query($sql1);
                                                    $row1 = $result1->fetch_assoc();
                                        ?>
                                                    <tr>
                                                        <td><?php echo $count++ ?></td>
                                                        <td><span class="badge <?php echo $bg_class ?>"><?php echo $status ?></span></td>
                                                        <td><a href="view-orders.php?id=<?php echo $row['order_string'];?>"><?php echo $row['order_string'] ?></a></td>
                                                        <td><?php echo $delivery_type ?></td>
                                                        <td><?php echo $row1['payment_mode_name'] ?></td>
                                                        <td><?php echo date('d-m-Y', strtotime($row['order_date'])).' / '.date('h:i:s A', strtotime($row['order_time']));?></td>
                                                        <td><?php echo $row['total_amount'];?></td>
                                                    </tr>
                                        <?php
                                                }
                                            }
                                        ?>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- <div class="row mt-2">
                    <div class="col-sm-12">
                        <div class="statbox widget box box-shadow">
                            <div class="widget-header">
                                <div class="row">
                                    <div class="col-xl-10 col-md-10 col-sm-10 col-10">
                                        <h4><?php echo $userTable['user_name'] ?>'s Connect Orders</h4>
                                    </div>
                                </div>
                            </div>
                            <div class="widget-content widget-content-area">
                                <table id="zero-config1" class="table dt-table-hover" style="width:100%">
                                    <thead>
                                        <tr>
                                            <th>#</th>
                                            <th>Status</th>
                                            <th>Order Id</th>
                                            <th>Order Type</th>
                                            <th>Payment Type</th>
                                            <th>Date / Time</th>
                                            <th>Total Amount</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php
                                            $sql = "SELECT * FROM orders WHERE order_type=1 AND user_id='$id' ORDER BY order_id DESC";
                                            $result = $conn->query($sql);
                                            if($result->num_rows > 0){
                                                $count = 1;
                                                while($row = $result->fetch_assoc()){
                                                    $user_id = $row['user_id'];
                                                    $payment_method = $row['payment_method'];

                                                    switch ($row['order_status']) {
                                                        case 0:
                                                            $status = 'Cancelled';
                                                            $bg_class = 'badge-dark';
                                                            break;
                                                        case 1:
                                                            $status = 'On Hold';
                                                            $bg_class = 'badge-warning';
                                                            break;
                                                        case 2:
                                                            $status = 'Placed';
                                                            $bg_class = 'badge-success';
                                                            break;
                                                        case 3:
                                                            $status = 'Accepted';
                                                            $bg_class = 'badge-secondary';
                                                            break;
                                                        case 4:
                                                            $status = 'Delivery partner assigned';
                                                            break;
                                                        case 5:
                                                            $status = 'Ready';
                                                            $bg_class = 'badge-primary';
                                                            break;
                                                        case 6:
                                                            $status = 'Pickup shop reached';
                                                            $bg_class = 'badge-info';
                                                            break;
                                                        case 7:
                                                            $status = 'Pickedup';
                                                            $bg_class = 'badge-info';
                                                            break;
                                                        case 8:
                                                            $status = 'Delivery Location Reached';
                                                            $bg_class = 'badge-info';
                                                            break;
                                                        case 9:
                                                            $status = 'Delivered';
                                                            $bg_class = 'badge-info';
                                                            break;
                                                    }
                                                    if($row['delivery_type'] == 0){
                                                        $delivery_type = "Connect";
                                                    }
                                                    
                                                    $sql1 = "SELECT * FROM payment_mode WHERE payment_mode_id='$payment_method'";
                                                    $result1 = $conn->query($sql1);
                                                    $row1 = $result1->fetch_assoc();
                                        ?>
                                                    <tr>
                                                        <td><?php echo $count++ ?></td>
                                                        <td><span class="badge <?php echo $bg_class ?>"><?php echo $status ?></span></td>
                                                        <td><a href="view-orders.php?id=<?php echo $row['order_string'];?>"><?php echo $row['order_string'] ?></a></td>
                                                        <td><?php echo $delivery_type ?></td>
                                                        <td><?php echo $row1['payment_mode_name'] ?></td>
                                                        <td><?php echo date('d-m-Y', strtotime($row['order_date'])).' / '.date('h:i:s A', strtotime($row['order_time']));?></td>
                                                        <td><?php echo $row['total_amount'];?></td>
                                                    </tr>
                                        <?php
                                                }
                                            }
                                        ?>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="row mt-2">
                    <div class="col-sm-12">
                        <div class="statbox widget box box-shadow">
                            <div class="widget-header">
                                <div class="row">
                                    <div class="col-xl-10 col-md-10 col-sm-10 col-10">
                                        <h4><?php echo $userTable['user_name'] ?>'s Batch Orders</h4>
                                    </div>
                                </div>
                            </div>
                            <div class="widget-content widget-content-area">
                                <table id="zero-config2" class="table dt-table-hover" style="width:100%">
                                    <thead>
                                        <tr>
                                            <th>#</th>
                                            <th>Status</th>
                                            <th>Order Id</th>
                                            <th>Trip Type</th>
                                            <th>Payment Type</th>
                                            <th>Date / Time</th>
                                            <th>Total Amount</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php
                                            $sql = "SELECT * FROM batch_orders WHERE user_id='$id' ORDER BY batch_orders_id DESC";
                                            $result = $conn->query($sql);
                                            if($result->num_rows > 0){
                                                $count = 1;
                                                while($row = $result->fetch_assoc()){
                                                    $user_id = $row['user_id'];
                                                    $payment_method = $row['payment_method'];

                                                    switch ($row['status']) {
                                                        case 0:
                                                            $status = 'Cancelled';
                                                            $bg_class = 'badge-dark';
                                                            break;
                                                        case 1:
                                                            $status = 'On Hold';
                                                            $bg_class = 'badge-warning';
                                                            break;
                                                        case 2:
                                                            $status = 'Accepted';
                                                            $bg_class = 'badge-secondary';
                                                            break;
                                                        case 3:
                                                            $status = 'Delivery partner assigned';
                                                            break;
                                                        case 4:
                                                            $status = 'Pickup location reached';
                                                            $bg_class = 'badge-info';
                                                            break;
                                                        case 5:
                                                            $status = 'Pickedup';
                                                            $bg_class = 'badge-info';
                                                            break;
                                                        case 6:
                                                            $status = 'Delivered';
                                                            $bg_class = 'badge-info';
                                                            break;
                                                    }
                                                    if($row['trip_type'] == 0){
                                                        $trip_type = "One Time Trip";
                                                    } else{
                                                        $trip_type = "Round Trip";
                                                    }
                                                    
                                                    $sql1 = "SELECT * FROM payment_mode WHERE payment_mode_id='$payment_method'";
                                                    $result1 = $conn->query($sql1);
                                                    $row1 = $result1->fetch_assoc();
                                        ?>
                                                    <tr>
                                                        <td><?php echo $count++ ?></td>
                                                        <td><span class="badge <?php echo $bg_class ?>"><?php echo $status ?></span></td>
                                                        <td><a href="batch-order-detials.php?id=<?php echo $row['batch_orders_id'];?>"><?php echo $row['batch_order_string'] ?></a></td>
                                                        <td><?php echo $trip_type ?></td>
                                                        <td><?php echo $row1['payment_mode_name'] ?></td>
                                                        <td><?php echo date('d-m-Y', strtotime($row['date'])).' / '.date('h:i:s A', strtotime($row['time']));?></td>
                                                        <td><?php echo $row['total_amount'];?></td>
                                                    </tr>
                                        <?php
                                                }
                                            }
                                        ?>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div> -->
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
            "lengthMenu": [100, 300, 500, 1000],
            "pageLength": 100 
        });

        $('#zero-config1').DataTable({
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
            "lengthMenu": [100, 300, 500, 1000],
            "pageLength": 100 
        });

        $('#zero-config2').DataTable({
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
            "lengthMenu": [100, 300, 500, 1000],
            "pageLength": 100 
        });
    </script>
</body>
</html>