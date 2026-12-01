<?php
    include('include/connection.php');
    $today = date("Y-m-d");

    if($control_id == 8)
        header("Location: report-dashboard.php");

    if($control_id == 9)
        header("Location: director-order.php");
    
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
    <link rel="stylesheet" type="text/css" href="assets/css/forms/switches.css">

    <link rel="stylesheet" type="text/css" href="plugins/table/datatable/datatables.css">
    <link rel="stylesheet" type="text/css" href="assets/css/forms/theme-checkbox-radio.css">
    <link rel="stylesheet" type="text/css" href="plugins/table/datatable/dt-global_style.css">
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

          <h3 style="text-align: center;padding-top: 50px;min-height: 400px;">Welcome To "Moving Bazaar Online Delivery"</h3>

            <div class="layout-px-spacing">
                <div class="row">
                <?php include('include/notification.php') ?>
              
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
    <!-- <script>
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
    </script> -->
    <!-- BEGIN PAGE LEVEL PLUGINS/CUSTOM SCRIPTS -->
    <!-- <script>
        var d_1options1 = {
            chart: {
            height: 350,
            type: 'line',
            toolbar: {
                show: false,
            }
            },
            plotOptions: {
            bar: {
                horizontal: false,
                columnWidth: '55%',
                // endingShape: 'rounded'  
            },
            },
            legend: {
            offsetX: 0,
            offsetY: -10,
            },
            // colors: ['#f67062', '#517281'],
            colors: ['#61b6cd', '#805dca'],
            // colors: ['#ffbb44', '#5c1ac3'],
            
            series: [{
            name: 'Total Sale Amount',
            type: 'column',
            data: <?php echo $month_sales_amount;?>
            }, {
            name: 'Total Cancel Amount',
            type: 'line',
            data: <?php echo $month_cancel_amount;?>
            }],
            // stroke: {
            //   width: [0, 4]
            // },

            stroke: {
            show: true,
            curve: 'smooth',
            width: [0, 4],
            lineCap: 'square'
            },
            // title: {
            //   text: 'Traffic Sources'
            // },
            // labels: ['01 Jan 2001', '02 Jan 2001', '03 Jan 2001', '04 Jan 2001', '05 Jan 2001', '06 Jan 2001', '07 Jan 2001', '08 Jan 2001', '09 Jan 2001', '10 Jan 2001', '11 Jan 2001', '12 Jan 2001'],
            xaxis: {
            // type: 'datetime'
            categories: <?php echo $month_name;?>
            },
            yaxis: [{
            title: {
                text: 'Total Sales Amount',
            },
        
            }, {
            opposite: true,
            title: {
                text: 'Total Cancel Amount'
            }
            }],

            responsive: [{
            breakpoint: 576,
            options: {
                yaxis: [{
                title: {
                    text: undefined,
                },
            
                }, {
                opposite: true,
                title: {
                    text: undefined
                }
                }],
            },
            }]        
        }

        var d_1C_3 = new ApexCharts(
            document.querySelector("#uniqueVisits"),
            d_1options1
        );
        d_1C_3.render();
    </script> -->
</body>
</html>