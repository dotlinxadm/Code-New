<?php
    include('include/connection.php');
    $today = date("Y-m-d");

    $pageName = 'Dashboard';
    $dashboardActivation = 'active';
    $dashboardToggle = 'true';

    $sql = "SELECT * FROM delivery_partner WHERE delivery_partner_status='1'";
    $result = $conn->query($sql);
    $total_delivery_partner = $active_delivery_partner = $inactive_delivery_partner = 0;
    while ($row = $result->fetch_assoc()) {
        $total_delivery_partner += 1;

        if($row['delivery_partner_online_status'] == 0){
            $inactive_delivery_partner += 1;
        }else{
            $active_delivery_partner += 1;
        }
    }

    $sql = "SELECT shop_status FROM shop";
    $result = $conn->query($sql);
    $total_shop = $active_shop = $inactive_shop = 0;
    while ($row = $result->fetch_assoc()) {
        $total_shop += 1;
        
        if($row['shop_status'] == 1){
            $active_shop +=1;
        }else{
            $inactive_shop +=1;
        }
    }

    $sql = "SELECT order_status,order_type,total_amount,payment_method FROM orders";
    $result = $conn->query($sql);
    $total_orders = $complete = $ongoing = $cancel = $movingbazaar = $connect = $shepto_cod = $shepto_online = $connect_cod = $connect_online = 0;
    while ($row = $result->fetch_assoc()) {
        $total_orders += 1;

        if($row['order_status'] == "9"){
            $complete += 1;
        }else{
            if($row['order_status'] == "0"){
                $cancel += 1;
            }else{
                $ongoing += 1;
            }
        }

        if($row['order_type'] == "0"){
            $movingbazaar += 1;

            if($row['payment_method'] == 1){
                $shepto_cod += $row['total_amount'];
            }else{
                $shepto_online += $row['total_amount'];
            }

        }else{
            $connect += 1;

            if($row['payment_method'] == 1){
                $connect_cod += $row['total_amount'];
            }else{
                $connect_online += $row['total_amount'];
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
    <title>Dashboard | Moving Bazaar</title>
    <link rel="icon" type="image/x-icon" href="assets/img/favicon.png"/>

    <link href="assets/css/loader.css" rel="stylesheet" type="text/css" />
    <script src="assets/js/loader.js"></script>
    <link href="https://fonts.googleapis.com/css?family=Nunito:400,600,700" rel="stylesheet">
    <link href="bootstrap/css/bootstrap.min.css" rel="stylesheet" type="text/css" />
    <link href="assets/css/plugins.css" rel="stylesheet" type="text/css" />
    <link href="assets/css/manual.css" rel="stylesheet" type="text/css" />
    
    <link href="assets/css/elements/avatar.css" rel="stylesheet" type="text/css" />
    <link href="plugins/apex/apexcharts.css" rel="stylesheet" type="text/css">
    <link href="plugins/notification/snackbar/snackbar.min.css" rel="stylesheet" type="text/css" />
    <link href="assets/css/dashboard/dash_1.css" rel="stylesheet" type="text/css" />
    <script type="text/javascript" src="https://www.gstatic.com/charts/loader.js"></script>
    <script src="https://cdn.amcharts.com/lib/4/core.js"></script>
    <script src="https://cdn.amcharts.com/lib/4/charts.js"></script>
    <script src="https://cdn.amcharts.com/lib/4/themes/animated.js"></script>
    <script src="https://cdn.anychart.com/releases/8.9.0/js/anychart-core.min.js"></script>
    <script src="https://cdn.anychart.com/releases/8.9.0/js/anychart-pyramid-funnel.min.js"></script>
    
    <link rel="stylesheet" type="text/css" href="assets/css/tables/table-basic.css"/>

    <link rel="stylesheet" type="text/css" href="plugins/table/datatable/datatables.css">
    <link rel="stylesheet" type="text/css" href="assets/css/forms/theme-checkbox-radio.css">
    <link rel="stylesheet" type="text/css" href="plugins/table/datatable/dt-global_style.css">
    <script>
        google.charts.load('current', {'packages':['corechart']});
        google.charts.setOnLoadCallback(drawChart);

        function drawChart() {
            var data = new google.visualization.DataTable();
            data.addColumn('string', 'Pizza');
            data.addColumn('number', 'Populartiy');
            data.addRows([

            ['Complete', <?php echo $complete;?>],
            ['Ongoing', <?php echo $ongoing;?>],
            ['Cancelled', <?php echo $cancel;?>],
            ['Moving Bazaar', <?php echo $movingbazaar;?>],
            ['Connect', <?php echo $connect;?>]
                
        ]);
        var options2 = {
            height: 400
            ,width: 1000,
            top: 0,
            is3D: true,
        };

        var chart = new google.visualization.PieChart(document.getElementById('chart_div'));
        chart.draw(data);
    }       
    </script>
    <style>
        .widget-card-four .w-content {
            margin-top: 20px !important;
        }
    </style>
</head>
<body>
    <!-- BEGIN LOADER -->
    <div id="load_screen"> <div class="loader"> <div class="loader-content">
        <div class="spinner-grow align-self-center"></div>
    </div></div></div>
    <!--  END LOADER -->

    <!--  BEGIN NAVBAR  -->
        <?php include('include/navbar.php') ?>
    <!--  END NAVBAR  -->

    <!--  BEGIN MAIN CONTAINER  -->
    <div class="main-container" id="container">

        <div class="overlay"></div>
        <div class="search-overlay"></div>

        <!--  BEGIN SIDEBAR  -->
            <?php include('include/sidebar.php') ?>
        <!--  END SIDEBAR  -->
        
        <!--  BEGIN CONTENT AREA  -->
        <div id="content" class="main-content">
            <div class="layout-px-spacing">
                <div class="row layout-top-spacing">
                <?php include('include/notification.php') ?>

                <div class="col-xl-6 col-lg-6 col-md-6 col-sm-12 col-12 layout-spacing">
                    <div class="widget widget-one">
                        <div class="widget-heading">
                            <h6 class="">Delivery Partner's</h6>

                            <!-- <div class="task-action">
                                <div class="dropdown">
                                    <a class="dropdown-toggle" href="#" role="button" id="pendingTask" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-more-horizontal"><circle cx="12" cy="12" r="1"></circle><circle cx="19" cy="12" r="1"></circle><circle cx="5" cy="12" r="1"></circle></svg>
                                    </a>

                                    <div class="dropdown-menu dropdown-menu-right" aria-labelledby="pendingTask" style="will-change: transform;">
                                        <a class="dropdown-item" href="javascript:void(0);">View</a>
                                        <a class="dropdown-item" href="javascript:void(0);">Download</a>
                                    </div>
                                </div>
                            </div> -->
                            
                        </div>
                        <div class="w-chart">
                            <div class="w-chart-section total-visits-content">
                                <div class="w-detail">
                                    <p class="w-title">DE'S</p>
                                    <p class="w-stats"><?php echo $total_delivery_partner;?></p>
                                </div>
                                <div class="w-chart-render-one">
                                    <div id="total-users"></div>
                                </div>
                            </div>

                            <div class="w-chart-section paid-visits-content">
                                <div class="w-detail">
                                    <p class="w-title">Live</p>
                                    <p class="w-stats"><?php echo $active_delivery_partner;?></p>
                                </div>
                                <div class="w-chart-render-one">
                                    <div id="total-users"></div>
                                </div>
                            </div>

                            <div class="w-chart-section total-visits-content">
                                <div class="w-detail">
                                    <p class="w-title">Off</p>
                                    <p class="w-stats"><?php echo $inactive_delivery_partner;?></p>
                                </div>
                                <div class="w-chart-render-one">
                                    <div id="total-users"></div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-xl-6 col-lg-6 col-md-6 col-sm-12 col-12 layout-spacing">
                    <div class="widget widget-one">
                        <div class="widget-heading">
                            <h6 class="">Shop</h6>
                        </div>
                        <div class="w-chart">
                            <div class="w-chart-section total-visits-content">
                                <div class="w-detail">
                                    <p class="w-title">Total Shop</p>
                                    <p class="w-stats"><?php echo $total_shop;?></p>
                                </div>
                                <div class="w-chart-render-one">
                                    <div id="total-users"></div>
                                </div>
                            </div>

                            <div class="w-chart-section paid-visits-content">
                                <div class="w-detail">
                                    <p class="w-title">Live</p>
                                    <p class="w-stats"><?php echo $active_shop;?></p>
                                </div>
                                <div class="w-chart-render-one">
                                    <div id="total-users"></div>
                                </div>
                            </div>

                            <div class="w-chart-section total-visits-content">
                                <div class="w-detail">
                                    <p class="w-title">Closed</p>
                                    <p class="w-stats"><?php echo $inactive_shop;?></p>
                                </div>
                                <div class="w-chart-render-one">
                                    <div id="total-users"></div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-xl-6 col-lg-6 col-md-6 col-sm-12 col-12 layout-spacing">
                    <div class="widget widget-one">
                        <div class="widget-heading">
                            <h6 class="">Orders</h6>
                        </div>
                        <div class="w-chart">
                            <div class="w-chart-section total-visits-content" style="width: 100%">
                                <div class="w-detail">
                                    <p class="w-title">Total Orders</p>
                                    <p class="w-stats"><?php echo $total_orders;?></p>
                                </div>
                                <div class="w-chart-render-one">
                                    <div id="total-users"></div>
                                </div>
                            </div>
                        </div>
                        <div class="w-chart mt-3">
                            <div class="w-chart-section total-visits-content">
                                <div class="w-detail">
                                    <p class="w-title">Complete</p>
                                    <p class="w-stats"><?php echo $complete;?></p>
                                </div>
                                <div class="w-chart-render-one">
                                    <div id="total-users"></div>
                                </div>
                            </div>

                            <div class="w-chart-section paid-visits-content">
                                <div class="w-detail">
                                    <p class="w-title">On Going</p>
                                    <p class="w-stats"><?php echo $ongoing;?></p>
                                </div>
                                <div class="w-chart-render-one">
                                    <div id="total-users"></div>
                                </div>
                            </div>

                            <div class="w-chart-section total-visits-content">
                                <div class="w-detail">
                                    <p class="w-title">Cancelled</p>
                                    <p class="w-stats"><?php echo $cancel;?></p>
                                </div>
                                <div class="w-chart-render-one">
                                    <div id="total-users"></div>
                                </div>
                            </div>
                        </div>
                        <div class="w-chart mt-3">
                            <div class="w-chart-section total-visits-content">
                                <div class="w-detail">
                                    <p class="w-title">Moving Bazaar</p>
                                    <p class="w-stats"><?php echo $movingbazaar;?></p>
                                </div>
                                <div class="w-chart-render-one">
                                    <div id="total-users"></div>
                                </div>
                            </div>

                            <!-- <div class="w-chart-section paid-visits-content">
                                <div class="w-detail">
                                    <p class="w-title">Connect</p>
                                    <p class="w-stats"><?php echo $connect;?></p>
                                </div>
                                <div class="w-chart-render-one">
                                    <div id="total-users"></div>
                                </div>
                            </div> -->

                        </div>
                    </div>
                </div>
                
                <!-- No need to uncomment -->

                <!-- <div class="col-xl-6 col-lg-6 col-md-6 col-sm-12 col-12 layout-spacing">
                    <div class="widget widget-card-four">
                        <div class="widget-content">
                            <div class="w-header">
                                <div class="w-info">
                                    <h6 class="value">Orders</h6>
                                </div>
                            </div>


                            <div class="w-content">

                                <div class="w-info" id="sales_report">
                                    <div class="row">
                                        <div class="col-sm-12">
                                            <center>
                                                <b style="margin-bottom: 10px;">No of order's <?php echo $total_orders;?></b>
                                            </center>                                            
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="col-sm-4">
                                            <b>Complete</b>
                                        </div>
                                        <div class="col-sm-4">
                                            <b>On Going</b>
                                        </div>
                                        <div class="col-sm-4">
                                            <b>Cancelled</b>
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="col-sm-4">
                                            <b><?php echo $complete;?></b>
                                        </div>
                                        <div class="col-sm-4">
                                            <b><?php echo $ongoing;?></b>
                                        </div>
                                        <div class="col-sm-4">
                                            <b><?php echo $cancel;?></b>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-sm-4">
                                    Moving Bazaar
                                </div>
                                <div class="col-sm-4">
                                    <?php echo $movingbazaar;?>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-sm-4">
                                    Connect
                                </div>
                                <div class="col-sm-4">
                                    <?php echo $connect;?>
                                </div>
                            </div>
                        </div>
                    </div>
                </div> -->

                <div class="col-md-6 mb-3">
                    <div class="widget widget-card-four">
                        <div class="widget-content">
                            <div class="w-header">
                                <div class="w-info">
                                    <h6 class="value">Orders</h6>
                                </div>
                            </div>
                            <div class="w-content">
                                <div class="w-info" id="sales_report" style="width: 100%">
                                    <table style="border: 1px solid black;padding: 10px;width: 100%">
                                        <thead style="border: 1px solid black;padding: 10px;">
                                            <tr style="border: 1px solid black;padding: 10px;">
                                                <td style="border: 1px solid black;padding: 10px;">Collection's</td>
                                                <td style="border: 1px solid black;padding: 10px;">COD</td>
                                                <td style="border: 1px solid black;padding: 10px;">Online</td>
                                            </tr>
                                        </thead>
                                        <tbody style="border: 1px solid black;padding: 10px;">
                                            
                                            <tr style="border: 1px solid black;padding: 10px;">
                                                <td style="border: 1px solid black;padding: 10px;">Moving Bazaar</td>
                                                <td style="border: 1px solid black;padding: 10px;"><?php echo $shepto_cod;?></td>
                                                <td style="border: 1px solid black;padding: 10px;"><?php echo $shepto_online;?></td>
                                            </tr>
                                            <!-- <tr style="border: 1px solid black;padding: 10px;">
                                                <td style="border: 1px solid black;padding: 10px;">Connect</td>     
                                                <td style="border: 1px solid black;padding: 10px;"><?php echo $connect_cod;?></td>
                                                <td style="border: 1px solid black;padding: 10px;"><?php echo $connect_online;?></td>                                     
                                            </tr> -->
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- No need to uncomment below div's -->

                <!-- <div class="col-md-6">
                    <div class="widget widget-card-four">
                        <div class="widget-content">
                            <div class="w-header">
                                <div class="w-info">
                                    <h6 class="value">Order Count</h6>
                                </div>
                            </div>
                            <div class="w-content">
                                <div class="w-info" id="sales_report">
                                    <div id="chart_div" style="width: 100%;height: 300px;"></div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-md-6 mt-3">
                    <div class="widget widget-card-four">
                        <div class="widget-content">
                            <div class="w-header">
                                <div class="w-info">
                                    <h6 class="value">Collection</h6>
                                </div>
                            </div>
                            <div class="w-content">
                                <div class="w-info" id="sales_report">
                                    <div id="chart_div2" style="width: 100% !important"></div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-xl-12 col-lg-12 col-md-12 col-sm-12 col-12 layout-spacing">
                    <div class="widget widget-card-four">
                        <div class="widget-content">
                            <div class="w-header">
                                <div class="w-info">
                                    <h6 class="value">Live Orders</h6>
                                </div>
                            </div>
                            <div class="w-content">
                                <div class="w-info" id="sales_report" style="width: 100%">
                                    <table id="zero-config" class="table dt-table-hover" style="width:100%">
                                        <thead>
                                            <tr>
                                                <td>Order ID</td>
                                                <td>DE Name</td>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php
                                                // $sql = "SELECT delivery_partner_id,order_string FROM orders WHERE order_status!='0' AND order_status!='9'";
                                                // $result = $conn->query($sql);
                                                // while ($row = $result->fetch_assoc()) {
                                                //     $delivery_partner_id = $row['delivery_partner_id'];

                                                //     $sql1 = "SELECT delivery_partner_name FROM delivery_partner WHERE login_id='$delivery_partner_id'";
                                                //     $result1 = $conn->query($sql1);
                                                //     $row1 = $result1->fetch_assoc();
                                                    ?>
                                                        <tr>
                                                            <td><?php echo $row['order_string'];?></td>
                                                            <td><?php echo $row1['delivery_partner_name'];?></td>
                                                        </tr>
                                                    <?php
                                                // }
                                            ?>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                </div> -->
            </div>
            <?php include('include/footer.php') ?>
        </div>
        <!--  END CONTENT AREA  -->


    </div>
    <!-- END MAIN CONTAINER -->

    <!-- BEGIN GLOBAL MANDATORY SCRIPTS -->
    <script src="assets/js/libs/jquery-3.1.1.min.js"></script>
    <script src="bootstrap/js/popper.min.js"></script>
    <script src="bootstrap/js/bootstrap.min.js"></script>
    <script src="plugins/perfect-scrollbar/perfect-scrollbar.min.js"></script>
    <script src="assets/js/app.js"></script>
    <script>
        $(document).ready(function() {
            App.init();
        });
    </script>
    <script src="assets/js/custom.js"></script>
    <!-- END GLOBAL MANDATORY SCRIPTS -->

    <!-- BEGIN PAGE LEVEL PLUGINS/CUSTOM SCRIPTS -->
    <script src="plugins/apex/apexcharts.min.js"></script>
    <!-- <script src="assets/js/dashboard/dash_1.js"></script> -->
    <script src="assets/js/elements/custom-search.js"></script>
    <script src="assets/js/manual.js"></script>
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
            "lengthMenu": [7, 10, 20, 50],
            "pageLength": 7 
        });
    </script>
    <!-- BEGIN PAGE LEVEL PLUGINS/CUSTOM SCRIPTS -->
    <script type="text/javascript">
        google.charts.load('current', {'packages':['bar']});
        google.charts.setOnLoadCallback(drawChart);
        
        function drawChart() {
        var data = google.visualization.arrayToDataTable([
            ['', 'Moving Bazaar', 'Connect'],
            ['COD', <?php echo $shepto_cod; ?>,<?php echo $connect_cod; ?>],
            ['Online', <?php echo $shepto_online; ?>,<?php echo $connect_online; ?>]
            
        ]);

        var options = {
            bars: 'vertical',
            vAxis: {format: 'decimal'},
            height: 400,
            colors: ['#3ED89B', '#FA638A']
        };

        var chart = new google.charts.Bar(document.getElementById('chart_div2'));

        chart.draw(data, google.charts.Bar.convertOptions(options));

        var btns = document.getElementById('btn-group');
            btns.onclick = function (e) {
                if (e.target.tagName === 'BUTTON') {
                    options.vAxis.format = e.target.id === 'none' ? '' : e.target.id;
                    chart.draw(data, google.charts.Bar.convertOptions(options));
                }
            }
        }

    </script>
</body>
</html>