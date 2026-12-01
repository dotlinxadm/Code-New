<?php
    include('include/connection.php');

    $pageName = 'Delivered Orders';
    $deliverorderconnectActivation = 'active';
    $deliverorderconnectToggle = 'true';

	// if ((!in_array("172", $accessUserArray)) && $control_id != 0){
        header("Location: dashboard.php?err=No access to view that page");
    // }

    $fdate = $tdate = date('Y-m-d');

    if(!empty($_REQUEST["fdate"])){
        $fdate = $_REQUEST["fdate"];
    }

    if(!empty($_REQUEST["tdate"])){
        $tdate = $_REQUEST["tdate"];
    }
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1, shrink-to-fit=no">
    <title>Delivered Orders | Moving Bazaar</title>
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
                                        <h4>All Delivered Orders</h4>
                                    </div>
                                </div>
                            </div>
                            <div class="widget-content widget-content-area">
                                <table id="html5-extension" class="table dt-table-hover table-responsive" style="width:100%">
                                    <thead>
                                        <tr>
                                            <th>#</th>
                                            <th>Order Id</th>
                                            <?php
                                                if($control_id != 2){
                                                    ?>
                                                        <th>Shop Name</th>
                                                        <th>Shop Number</th>
                                                    <?php
                                                }
                                            ?>
                                            <th>Items</th>
                                            <th>DC</th>
                                            <th>Bill Value</th>
                                            <th>DE Name</th>
                                            <th>Pickup location</th>
                                            <th>Area Name</th>
                                            <th>Date/Time</th>
                                            <th>Drop Name</th>
                                            <th>Drop Number</th>
                                            <th>Drop Address</th>
                                            <th>Delivery Charge</th>
                                            <!-- <th>To Pay</th> -->
                                            <th>Order Type</th>
                                            <th>Payment Type</th>
                                            <th>Paid/Unpaid</th>
                                            <th>Pickup Time</th>
                                            <th>Delivered Time</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php
                                            if($control_id == 0){
                                                $sql = "SELECT * FROM orders WHERE order_status='9' AND order_type='1' AND order_date BETWEEN '$fdate' AND '$tdate' ORDER BY order_id DESC";
                                            }else{
                                                if($control_id == 1 || $control_id == 6 || $control_id == 7 || $control_id == 8 || $control_id == 10){
                                                    $sql = "SELECT * FROM orders WHERE order_status='9' AND city_id='$login_city_id' AND order_type='1' AND order_date BETWEEN '$fdate' AND '$tdate' ORDER BY order_id DESC";
                                                }else{
                                                    if($control_id == 5){
                                                        $sql = "SELECT * FROM orders WHERE order_status='9' AND area_id='$login_id' AND order_type='1' AND order_date BETWEEN '$fdate' AND '$tdate' ORDER BY order_id DESC";
                                                    }else{
                                                        $sql = "SELECT * FROM orders WHERE order_status='9' AND shop_id='$login_id' AND order_type='1' AND order_date BETWEEN '$fdate' AND '$tdate' ORDER BY order_id DESC";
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
                                                $delivery_partner_id = $row['delivery_partner_id'];

                                                $sql1 = "SELECT * FROM login WHERE login_id='$delivery_partner_id'";
                                                $result1 = $conn->query($sql1);
                                                $row1 = $result1->fetch_assoc();

                                                $delivery_partner_name = $row1['login_name'];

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
                                        ?>
                                            <tr>
                                                <td><?php echo $count++ ?></td>
                                                <td><a href="view-orders.php?id=<?php echo $row['order_string'];?>"><?php echo $row['order_string'] ?></a></td>
                                                <?php
                                                    if($control_id !=2){
                                                        ?>
                                                            <td><?php echo $row['connect_shop_name'] ?></td>
                                                            <td><?php echo $row['pickup_location_mobile_number'] ?></td>
                                                        <?php
                                                    }
                                                ?>
                                                <td><?php echo $row['items'] ?></td>
                                                <td><?php echo $row['total_amount'];?></td>
                                                <td><?php echo $row['connect_bill_value'];?></td>
                                                <td><?php echo $delivery_partner_name ?></td>
                                                <td><?php echo $row['pickup_location_address'] ?></td>
                                                <td><?php echo $row2['area_name'] ?></td>
                                                <td><?php echo date('d-m-Y', strtotime($row['order_date'])).' / '.date('h:i:s A', strtotime($row['order_time']));?></td>
                                                <td><?php echo $row3['user_name'];?></td>
                                                <td><?php echo $row3['user_phone_number'];?></td>
                                                <td><?php echo $row['user_address_details'];?></td>
                                                <td><?php echo $row['delivery_charge'];?></td>
                                                <!-- <td><?php echo $row['to_pay'];?></td> -->
                                                <td><?php echo $order_type_name;?></td>
                                                <td><?php echo $row4['payment_mode_name'];?></td>
                                                <td><?php echo $row['connect_paid_or_not'];?></td>
                                                <td><?php echo $row['pickup_time'];?></td>
                                                <td><?php echo $row['delivery_time'];?></td>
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
            "lengthMenu": [20, 30, 50, 100],
            "pageLength": 20,
        } );
        function search(){
            var fdate = document.getElementById('fdate').value;
            var tdate=document.getElementById('tdate').value;

            if(fdate == ""){
                $("#fdate").css("border", "1px solid red");
            } else{
                if(tdate == ""){
                    $("#tdate").css("border", "1px solid red");
                } else{
                    location.replace("deliver-orders-connect.php?fdate="+fdate+"&tdate="+tdate);
                }
            }
        }
    </script>
</body>
</html>