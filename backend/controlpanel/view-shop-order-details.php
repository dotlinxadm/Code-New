<?php
    include('include/connection.php');

    $pageName = 'Shop Report';
    $shopreportActivation = 'active';
    $shopreportToggle = 'true';

    // $sql4 = "SELECT * FROM admin_access_users WHERE login_id='$login_id' AND admin_access_id=178";
    // $result4 = $conn->query($sql4);
    // $totalCount = $result4->num_rows;
    // $accessUserArray = [];
    // if($totalCount || $control_id == 0){
    //     while($accessUserTable = $result4->fetch_assoc()){
    //         array_push($accessUserArray, $accessUserTable['admin_access_id']);
    //     }
    // }

	if ((!in_array("178", $accessUserArray)) && $control_id != 0){
        header("Location: dashboard.php?err=No access to view that page");
    }

    $today = date("Y-m-d");

    $control = $fdate = $tdate = '';

    if(!empty($_REQUEST["control"])){
        $control = $_REQUEST["control"];
    }
    if(!empty($_REQUEST["fdate"])){
        $fdate = $_REQUEST["fdate"];
    }
    if(!empty($_REQUEST["tdate"])){
        $tdate = $_REQUEST["tdate"];
    }

    if($control == 1)
	{
		$date = date('Y-m-d');
        $start = date('Y-m-d');
        $monthName = "Today";
	}
	else
	{
		if($control == 2)
		{
			$monthName = "Past 7 Days";

			$start = date('Y-m-d', strtotime('-7 days'));
			$date = date('Y-m-d');
		}
		else
		{
			if($control == 3)
			{
				$monthName = "This Month";

				$start = date('Y-m-01');
				$date = date("Y-m-t");
			}
			else
			{
				if($control == 4)
				{
					$monthName = "Last Month";

					$start = date('Y-m-d', strtotime('first day of last month'));
					$date = date('Y-m-d', strtotime('last day of last month'));
				}
				else
				{
					$date = date('Y-m-d');
					$start = date('Y-m-d');
					$monthName = "Today";

					$control = 1;
				}
			}
		}
	}

	if($fdate != "" && $tdate != "")
	{
        $monthName = date('d-m-Y',strtotime($fdate))." - ".date('d-m-Y',strtotime($tdate));
		$date = $tdate;
		$start = $fdate;
	}

    $sql5 = "SELECT SUM(total_amount) AS overall_total FROM orders WHERE (((order_type = 0 AND (delivery_type = 0 OR delivery_type = 2)) AND order_status = 9) OR (order_type = 0 AND delivery_type = 1 AND order_status = 5)) AND order_date BETWEEN '$start' AND '$date' ORDER BY order_id DESC";
    $result5 = $conn->query($sql5);
    $row5 = $result5->fetch_assoc();

    $overall_total = $row5['overall_total'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1, shrink-to-fit=no">
    <title>Shop Report | Moving Bazaar</title>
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
    <link href="assets/css/elements/breadcrumb.css" rel="stylesheet" type="text/css" />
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
                <div class="row mb-3">
                    <div class="col-sm-12">
                        <div class="statbox widget box box-shadow">
                            <div class="widget-header">
                                <div class="row">
                                    <div class="col-xl-10 col-md-10 col-sm-10 col-10">
                                        <h4>Fillter</h4>
                                    </div>
                                </div>
                            </div>
                            <div class="widget-content widget-content-area">
                                <form method="post">
                                    <div class="row mb-3">
                                        <div class="col-sm-4">
                                            <select style="height: 40px" id="date" class="form-control" onchange="boss(this.value)">
                                                <option value disabled Selected>Select Filter</option>
                                                <?php
                                                    $a1 = $a2 = $a3 = $a4 = "";
                                                    if($control == 1)
                                                    {
                                                        $a1 = "selected";
                                                    }
                                                    if($control == 2)
                                                    {
                                                        $a2 = "selected";
                                                    }
                                                    if($control == 3)
                                                    {
                                                        $a3 = "selected";
                                                    }
                                                    if($control == 4)
                                                    {
                                                        $a4 = "selected";
                                                    }
                                                ?>
                                                <option <?php echo $a1 ?> value="1">Today</option>
                                                <option <?php echo $a2 ?> value="2">Past 7 Days</option>
                                                <option <?php echo $a3 ?> value="3">This Month</option>
                                                <option <?php echo $a4 ?> value="4">Last Month</option>
                                            </select>
                                        </div>
                                        <div class="col-sm-4">
                                            <input type="date" name="date" id="fdate" class="form-control" value="<?php echo $fdate ?>">
                                        </div>
                                        <div class="col-sm-4">
                                            <input type="date" name="date" id="tdate" class="form-control" value="<?php echo $tdate ?>">
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="col-sm-10"></div>
                                        <div class="col-sm-2">
                                            <input type="button" class="btn btn-success" style="width: 100%" value="Submit" onclick="search()">
                                        </div>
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
                                    <div class="col-xl-9 col-md-9 col-sm-9 col-9">
                                        <h4>Shop Report</h4>
                                    </div>
                                    <?php
                                        if($control_id == 0){
                                    ?>
                                            <div class="col-xl-3 col-md-3 col-sm-3 col-3">
                                                <h4>Total Collection: <?php echo $overall_total ?></h4>
                                            </div>
                                    <?php
                                        }
                                    ?>
                                </div>
                            </div>
                            <div class="widget-content widget-content-area">
                                <div class="widget-content widget-content-area br-6">
                                    <div class="table-responsive mb-4 mt-4">
                                        <table id="html5-extension" class="table dt-table-hover" style="width:100%">
                                            <thead>
                                                <tr>
                                                    <th>#</th>
                                                    <th>Shop Name</th>
                                                    <th>City</th>
                                                    <th>Total Orders</th>
                                                    <th>Total Amount</th>
                                                    <th>Cash On Delivery</th>
                                                    <th>Online Payment</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <?php
                                                    if($control_id == 0){
                                                        $sql = "SELECT login_id,city_id,login_name FROM login WHERE control='2'";
                                                    }else{
                                                        if($control_id == 1 || $control_id == 6 || $control_id == 7 || $control_id == 8 || $control_id == 10){
                                                            $sql = "SELECT login_id,city_id,login_name FROM login WHERE control='2' AND city_id='$login_city_id'";
                                                        }else{
                                                            if($control_id == 5){
                                                                $sql = "SELECT login_id,city_id,login_name FROM login WHERE control='2' AND area_id='$login_id'";
                                                            } else{
                                                                $sql = "SELECT login_id,city_id,login_name FROM login WHERE control='2' AND login_id='$login_id'";
                                                            }
                                                        }
                                                    }
                                                    $resuult = $conn->query($sql);
                                                    $count = 1;
                                                    while($row = $resuult->fetch_assoc())
                                                    {
                                                        $login_id = $row['login_id'];
                                                        $city_id = $row['city_id'];

                                                        $sql2 = "SELECT city_name FROM city WHERE city_id='$city_id'";
                                                        $result2 = $conn->query($sql2);
                                                        $row2 = $result2->fetch_assoc();

                                                        $sql5 = "SELECT total_amount,payment_method FROM orders WHERE shop_id='$login_id' AND order_status=9 AND order_date BETWEEN '$start' AND '$date' ORDER BY order_id DESC";
                                                        $result5 = $conn->query($sql5);
                                                        $total_orders = $result5->num_rows;
                                                        $total_amount = $total_cod_amount = $total_razorpay_amount = 0;
                                                        while($row5 = $result5->fetch_assoc()){
                                                            $total_amount += $row5['total_amount'];

                                                            if($row5['payment_method'] == 1){
                                                                $total_cod_amount += $row5['total_amount'];
                                                            } else{
                                                                if($row5['payment_method'] == 2){
                                                                    $total_razorpay_amount += $row5['total_amount'];
                                                                }   
                                                            }
                                                        }
                                                        if($total_orders){
                                                            ?>
                                                            <tr>
                                                                <td><?php echo $count++; ?></td>
                                                                <td><a style="font-weight: bold" href="shop-report.php?login_id=<?php echo $row['login_id'];?>&fdate=<?php echo $start ?>&tdate=<?php echo $date ?>"><?php echo $row['login_name'];?></a></td>
                                                                <td><?php echo $row2['city_name'];?></td>
                                                                <td><?php echo $total_orders ?></td>
                                                                <td><?php echo $total_amount ?></td>
                                                                <td><?php echo $total_cod_amount ?></td>
                                                                <td><?php echo $total_razorpay_amount ?></td>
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
        function boss(val)
        {
            if(val != "")
            {
                location.replace("view-shop-order-details.php?control="+val);
            }
        }
        function search()
        {
            var fdate = document.getElementById('fdate').value;
            var tdate=document.getElementById('tdate').value;

            if(fdate == "")
            {
                $("#fdate").css("border", "1px solid red");
            }
            else
            {
                if(tdate == "")
                {
                    $("#tdate").css("border", "1px solid red");
                }
                else
                {
                    location.replace("view-shop-order-details.php?fdate="+fdate+"&tdate="+tdate);
                }
            }
        }
    </script>
</body>
</html>