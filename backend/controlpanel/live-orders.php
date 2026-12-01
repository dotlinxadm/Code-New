<?php
    include('include/connection.php');
    date_default_timezone_set("Asia/Dubai");

    $todayDate = date("Y-m-d");

    $pageName = 'Live Orders';
    $liveorderActivation = 'active';
    $liveorderToggle = 'true';

	if ((!in_array("147", $accessUserArray)) && $control_id != 0){
        header("Location: dashboard.php?err=No access to view that page");
    }
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1, shrink-to-fit=no">
    <title>Live Orders | Moving Bazaar</title>
    <link rel="icon" type="image/x-icon" href="assets/img/favicon.png"/>
    <meta http-equiv="refresh" content="60">
    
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

    <link rel="stylesheet" type="text/css" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.1.1/css/all.min.css">
    <style>
        ul{
            list-style-type: none;
        }
        .fas {color: green;}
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
                                        <h4>Live Orders</h4>
                                    </div>
                                </div>
                            </div>
                            <div class="widget-content widget-content-area">
                                <table id="zero-config" class="table dt-table-hover" style="width:100%">
                                    <thead>
                                        <tr>
                                            <th>#</th>
                                            <th>Order Id</th>
                                            <th>Rider Name</th>
                                            <th>Shop Name</th>
                                            <th>Shop Location</th>
                                            <th>Area Name</th>
                                            <th>Date/Time</th>
                                            <th>User Name</th>
                                            <th>Order Type</th>
                                            <th>Placed</th>
                                            <th>Accepted</th>
                                            <th>Rider Assigned</th>
                                            <th>Ready</th>
                                            <th>Shop Reached</th>
                                            <th>Pickedup</th>
                                            <th>DL Reached</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php
                                            if($control_id == 0){
                                                $sql = "SELECT * FROM orders WHERE ((order_type = 0 AND delivery_type = 0 AND (order_status != 0 AND order_status != 1 AND order_status != 9)) OR (order_type = 0 AND delivery_type = 1 AND (order_status = 2 OR order_status = 3 OR order_status = 4))) AND order_date='$todayDate' AND payment_status='1' ORDER BY order_id DESC";
                                            } else{
                                                if($control_id == 1 || $control_id == 6 || $control_id == 7 || $control_id == 8 || $control_id == 10){
                                                    $sql = "SELECT * FROM orders WHERE ((order_type = 0 AND delivery_type = 0 AND (order_status != 0 AND order_status != 1 AND order_status != 9)) OR (order_type = 0 AND delivery_type = 1 AND (order_status = 2 OR order_status = 3 OR order_status = 4))) AND order_date='$todayDate' AND payment_status='1' AND city_id='$login_city_id' ORDER BY order_id DESC";
                                                } else{
                                                    if($control_id == 5){
                                                        $sql = "SELECT * FROM orders WHERE ((order_type = 0 AND delivery_type = 0 AND (order_status != 0 AND order_status != 1 AND order_status != 9)) OR (order_type = 0 AND delivery_type = 1 AND (order_status = 2 OR order_status = 3 OR order_status = 4))) AND order_date='$todayDate' AND payment_status='1' AND area_id='$login_id' ORDER BY order_id DESC";
                                                    } else{
                                                        $sql = "SELECT * FROM orders WHERE ((order_type = 0 AND delivery_type = 0 AND (order_status != 0 AND order_status != 1 AND order_status != 9)) OR (order_type = 0 AND delivery_type = 1 AND (order_status = 2 OR order_status = 3 OR order_status = 4))) AND order_date='$todayDate' AND payment_status='1' AND shop_id='$login_id' ORDER BY order_id DESC";
                                                    }
                                                }
                                            }
                                            $result = $conn->query($sql);
                                            $count = 1;
                                            if($result->num_rows){
                                                while($row = $result->fetch_assoc()){

                                                $shop_id = $row['shop_id'];
                                                $area_id = $row['area_id'];
                                                $user_id = $row['user_id'];
                                                $order_type = $row['order_type'];
                                                $delivery_type = $row['delivery_type'];
                                                $delivery_partner_id = $row['delivery_partner_id'];
                                                $payment_method = $row['payment_method'];
                                                $order_status = $row['order_status'];

                                                $placed = $accepted = $delivery_partner_assigned = $ready = $shop_reached = $pickedup = $delivery_location_reached = "";

                                                if($order_type == 0 && $delivery_type == 0){
                                                    $order_type_name = "Normal Order";

                                                    switch ($order_status) {
                                                        case '2':
                                                            $placed = 'fas fa-star';
                                                            break;
                                                        case '3':
                                                            $placed = 'fas fa-star';
                                                            $accepted = 'fas fa-star';
                                                            break;
                                                        case '4':
                                                            $placed = 'fas fa-star';
                                                            $accepted = 'fas fa-star';
                                                            $delivery_partner_assigned = 'fas fa-star';
                                                            break;
                                                        case '5':
                                                            $placed = 'fas fa-star';
                                                            $accepted = 'fas fa-star';
                                                            $delivery_partner_assigned = 'fas fa-star';
                                                            $ready = 'fas fa-star';
                                                            break;
                                                        case '6':
                                                            $placed = 'fas fa-star';
                                                            $accepted = 'fas fa-star';
                                                            $delivery_partner_assigned = 'fas fa-star';
                                                            if($ready_status){
                                                                $ready = 'fas fa-star';
                                                            }
                                                            $shop_reached = 'fas fa-star';
                                                            break;
                                                        case '7':
                                                            $placed = 'fas fa-star';
                                                            $accepted = 'fas fa-star';
                                                            $delivery_partner_assigned = 'fas fa-star';
                                                            $ready = 'fas fa-star';
                                                            $shop_reached = 'fas fa-star';
                                                            $pickedup = 'fas fa-star';
                                                            break;
                                                        case '8':
                                                            $placed = 'fas fa-star';
                                                            $accepted = 'fas fa-star';
                                                            $delivery_partner_assigned = 'fas fa-star';
                                                            $ready = 'fas fa-star';
                                                            $shop_reached = 'fas fa-star';
                                                            $pickedup = 'fas fa-star';
                                                            $delivery_location_reached = 'fas fa-star';
                                                            break;
                                                    }
                                                }else{
                                                    if($order_type == 0 && $delivery_type == 1){
                                                        $order_type_name = "Self Pickup" ;

                                                        switch ($order_status) {
                                                            case '2':
                                                                $placed = 'fas fa-star';
                                                                break;
                                                            case '3':
                                                                $placed = 'fas fa-star';
                                                                $accepted = 'fas fa-star';
                                                                break;
                                                            case '4':
                                                                $placed = 'fas fa-star';
                                                                $accepted = 'fas fa-star';
                                                                $ready = 'fas fa-star';
                                                                break;
                                                        }
                                                    }
                                                }

                                                $sql1 = "SELECT 
                                                            login.*,
                                                            shop.shop_location 
                                                        FROM 
                                                            login 
                                                        JOIN
                                                            shop
                                                        ON
                                                            login.login_id = shop.login_id
                                                        WHERE 
                                                            login.login_id='$shop_id'";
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

                                                $sql5 = "SELECT * FROM delivery_partner WHERE login_id='$delivery_partner_id'";
                                                $result5 = $conn->query($sql5);
                                                $row5 = $result5->fetch_assoc();
                                        ?>
                                                <tr>
                                                    <td><?php echo $count++ ?></td>
                                                    <td><a href="view-orders.php?id=<?php echo $row['order_string'];?>"><?php echo $row['order_string'] ?></a></td>
                                                    <td><?php echo $row5['delivery_partner_name'] ?></td>
                                                    <td><?php echo $row1['login_name'] ?></td>
                                                    <td><?php echo $row1['shop_location'] ?></td>
                                                    <td><?php echo $row2['area_name'] ?></td>
                                                    <td><?php echo date('d-m-Y', strtotime($row['order_date'])).' / '.date('h:i:s A', strtotime($row['order_time']));?></td>
                                                    <td><?php echo $row3['user_name'];?></td>
                                                    <td><?php echo $order_type_name;?></td>
                                                    <td class="text-center">
                                                        <i class="<?php echo $placed ?>"></i>
                                                            <br>
                                                        <?php
                                                            if($row['order_time']){
                                                                echo date('h:i:s A', strtotime($row['order_time']));
                                                            }
                                                        ?>
                                                    </td>
                                                    <td class="text-center">
                                                        <i class="<?php echo $accepted ?>"></i>
                                                            <br>
                                                        <?php
                                                            if($row['accepted_time']){
                                                                echo date('h:i:s A', strtotime($row['accepted_time']));
                                                            }
                                                        ?>
                                                    </td>
                                                    <td class="text-center">
                                                        <i class="<?php echo $delivery_partner_assigned ?>"></i>
                                                            <br>
                                                        <?php
                                                            if($row['rider_assigned_time']){
                                                                echo date('h:i:s A', strtotime($row['rider_assigned_time']));
                                                            }
                                                        ?>
                                                    </td>
                                                    <td class="text-center">
                                                        <i class="<?php echo $ready ?>"></i>
                                                            <br>
                                                        <?php
                                                            if($row['ready_time']){
                                                                echo date('h:i:s A', strtotime($row['ready_time']));
                                                            }
                                                        ?>
                                                    </td>
                                                    <td class="text-center">
                                                        <i class="<?php echo $shop_reached ?>"></i>
                                                            <br>
                                                        <?php
                                                            if($row['pickup_shop_reached_time']){
                                                                echo date('h:i:s A', strtotime($row['pickup_shop_reached_time']));
                                                            }
                                                        ?>
                                                    </td>
                                                    <td class="text-center">
                                                        <i class="<?php echo $pickedup ?>"></i>
                                                            <br>
                                                        <?php
                                                            if($row['pickup_time']){
                                                                echo date('h:i:s A', strtotime($row['pickup_time']));
                                                            }
                                                        ?>
                                                    </td>
                                                    <td class="text-center">
                                                        <i class="<?php echo $delivery_location_reached ?>"></i>
                                                            <br>
                                                        <?php
                                                            if($row['delivery_location_reached_time']){
                                                                echo date('h:i:s A', strtotime($row['delivery_location_reached_time']));
                                                            }
                                                        ?>
                                                    </td>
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