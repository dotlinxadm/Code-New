<?php
    include('include/connection.php');
    date_default_timezone_set("Asia/Dubai");

    $pageName = 'All Orders';
    $allorderActivation = 'active';
    $allorderToggle = 'true';

   if ($control_id != 0 && $control_id != 3){
        header("Location: dashboard.php?err=No access to view that page");
    }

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
    <title>All Orders | Moving Bazaar</title>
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
    <link rel="stylesheet" type="text/css" href="plugins/table/datatable/custom_dt_html5.css">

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
                            <div class="widget-content widget-content-area p-2">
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
                                        <h4>All Orders</h4>
                                    </div>
                                </div>
                            </div>
                            <div class="widget-content widget-content-area">
                                <table id="zero-config" class="table dt-table-hover" style="width:100%">
                                    <thead>
                                        <tr>
                                            <th>#</th>
                                            <th>Order Status</th>
                                            <?php
                                            if ($control_id == 0) {
                                            ?>
                                                <th>
                                                    <center>Delivery Partner</center>
                                                </th>
                                            <?php
                                            }
                                            ?>
                                            <th>Order Id</th>
                                            <th>Date/Time</th>
                                            <th>User Name</th>
                                            <th>Phone Number</th>
                                            <th>Alt Phone Number</th>
                                            <th>Address</th>
                                            <th>City</th>
                                            <th>Amount</th>
                                            <th>Payment Type</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php
                                            if($control_id == 0){
                                                $sql = "SELECT * FROM orders WHERE order_status !=1 AND order_date BETWEEN '$fdate' AND '$tdate' ORDER BY order_id DESC";
                                            }else if($control_id == 2){
                                                $sql = "SELECT * FROM orders WHERE shop_id='$login_id' AND order_status !=1 AND order_date BETWEEN '$fdate' AND '$tdate' ORDER BY order_id DESC";
                                            }else if($control_id == 3){
                                                $sql = "SELECT * FROM orders WHERE delivery_partner_id='$login_id' AND order_status !=1 AND order_date BETWEEN '$fdate' AND '$tdate' ORDER BY order_id DESC";
                                            }
                                            $result = $conn->query($sql);
                                            $count = 1;
                                            while($row = $result->fetch_assoc()){
                                                $user_id = $row['user_id'];
                                                $city_id = $row['city_id'];
                                                $delivery_partner_id = $row['delivery_partner_id'];
                                                $payment_method = $row['payment_method'];
                                                $user_address_details = $row['user_address_details'];
                                                $order_status = $row['order_status'];
                                                $user_name = $row['user_name'];
                                                $user_phone_number = $row['user_phone_number'];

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
                                                        $order_status_type = "Delivery Partner Assigned";
                                                        $bg_class = 'badge-warning';
                                                        break;
                                                    case '4':
                                                        $order_status_type = "Shipped";
                                                        $bg_class = 'badge-secondary';
                                                        break;
                                                    case '5':
                                                        $order_status_type = "Out For Delivery";
                                                        $bg_class = 'badge-info';
                                                        break;
                                                    case '6':
                                                        $order_status_type = "Delivered";
                                                        $bg_class = 'badge-success';
                                                        break;
                                                }

                                                $sql4 = "SELECT * FROM payment_mode WHERE payment_mode_id='$payment_method'";
                                                $result4 = $conn->query($sql4);
                                                $row4 = $result4->fetch_assoc();

                                                $riderName = '-';
                                                if($delivery_partner_id){
                                                    $sql6 = "SELECT * FROM login WHERE login_id='$delivery_partner_id'";
                                                    $result6 = $conn->query($sql6);
                                                    $row6 = $result6->fetch_assoc();

                                                    $riderName = $row6['login_name'];
                                                }

                                                $sql9 = "SELECT * FROM city WHERE city_id='$city_id'";
                                                $result9 = $conn->query($sql9);
                                                $row9 = $result9->fetch_assoc();
                                        ?>
                                            <tr>
                                                <td><?php echo $count++ ?></td>
                                                <td><span class="badge <?php echo $bg_class ?>"><?php echo $order_status_type ?></span></td>
                                                <?php
                                                    if ($control_id == 0){
                                                ?>
                                                        <td>
                                                            <center>
                                                                <?php echo $riderName; ?>
                                                            </center>
                                                        </td>
                                                <?php
                                                    }
                                                ?>
                                                <td><a href="view-orders.php?id=<?php echo $row['order_string'];?>"><?php echo $row['order_string'] ?></a></td>
                                                <td><?php echo date('d-m-Y', strtotime($row['order_date'])).' / '.date('h:i:s A', strtotime($row['order_time']));?></td>
                                                <td><?php echo $user_name;?></td>
                                                <td><?php echo $user_phone_number;?></td>
                                                <td><?php echo $row['user_alternate_number'];?></td>
                                                <td><?php echo $row['user_address_details'];?></td>
                                                <td><?php echo $row9['city_name'];?></td>
                                                <td><?php echo $row['total_amount'];?></td>
                                                <td><?php echo $row4['payment_mode_name'] ?></td>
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
    <script>
        $('#zero-config').DataTable({
            "dom": "<'dt--top-section'<'row'<'col-12 col-sm-6 d-flex justify-content-sm-start justify-content-center'lB><'col-12 col-sm-6 d-flex justify-content-sm-end justify-content-center mt-sm-0 mt-3'f>>>" +
        "<'table-responsive'tr>" +
        "<'dt--bottom-section d-sm-flex justify-content-sm-between text-center'<'dt--pages-count  mb-sm-0 mb-3'i><'dt--pagination'p>>",
            "buttons": [
                {
                    extend: 'excel',
                    text: 'Export Excel',
                    className: 'btn btn-success btn-sm ml-2',
                    title: 'All Orders',
                    filename: function () {
                        var f = $('#fdate').val(), t = $('#tdate').val();
                        return (f && t) ? 'All Orders ' + f + ' to ' + t : 'All Orders';
                    },
                    exportOptions: { columns: ':not(.no-export)' }
                }
            ],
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
                    location.replace("all-orders.php?fdate="+fdate+"&tdate="+tdate);
                }
            }
        }
    </script>
</body>
</html>