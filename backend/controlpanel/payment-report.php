<?php
    include('include/connection.php');

    $pageName = 'Payment Report';
    $paymentreportActivation = 'active';
    $paymentreportToggle = 'true';

    // $sql4 = "SELECT * FROM admin_access_users WHERE login_id='$login_id' AND admin_access_id=177";
    // $result4 = $conn->query($sql4);
    // $totalCount = $result4->num_rows;
    // $accessUserArray = [];
    // if($totalCount || $control_id == 0){
    //     while($accessUserTable = $result4->fetch_assoc()){
    //         array_push($accessUserArray, $accessUserTable['admin_access_id']);
    //     }
    // }

	if ((!in_array("177", $accessUserArray)) && $control_id != 0){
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

    if(isset($_POST['search']))
    {
        $date = $_POST['date'];

        header("Location: payment-report.php?date=$date");
    }
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1, shrink-to-fit=no">
    <title>Payment Report | Moving Bazaar</title>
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
                                            <select id="date" class="form-control" onchange="boss(this.value)">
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
                                    <div class="col-xl-10 col-md-10 col-sm-10 col-10">
                                        <h4>All Orders <?php echo $monthName ?></h4>
                                    </div>
                                </div>
                            </div>
                            <div class="widget-content widget-content-area">
                                <div class="widget-content widget-content-area br-6">
                                    <div class="table-responsive mb-4 mt-4">
                                        <table id="html5-extension" class="table table-hover non-hover" style="width:100%">
                                            <thead>
                                                <tr>
                                                    <th>#</th>
                                                    <th>Restaurant</th>
                                                    <th>City</th>
                                                    <th>Total Order</th>
                                                    <th>Total Order Amount ₹</th>
                                                    <th>Restaurant Product Amount ₹</th>
                                                    <th>Restaurant Packing Charge ₹</th>
                                                    <th>Restaurant Addon Amount ₹</th>
                                                    <th>Restaurant GST ₹</th>
                                                    <th>Restaurant Coupon ₹</th>
                                                    <th>Total Restaurant Charges ₹</th>
                                                    <th>Moving Bazaar Product Amount ₹</th>
                                                    <th>Moving Bazaar Delivery Charge ₹</th>
                                                    <th>Moving Bazaar Packing Charge ₹</th>
                                                    <th>Moving Bazaar GST ₹</th>
                                                    <th>Moving Bazaar Peak Charge ₹</th>
                                                    <th>Moving Bazaar Coupon ₹</th>
                                                    <th>Total For Moving Bazaar ₹</th>
                                                    <th>Total Tip Amount For DP ₹</th>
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
                                                    $result = $conn->query($sql);
                                                    $count = 1;
                                                    while($row = $result->fetch_assoc()){

                                                        $login_id = $row['login_id'];
                                                        $city_id = $row['city_id'];
                                                        $shop_name = $row['login_name'];

                                                        $sql5 = "SELECT packing_check,tax_check FROM shop WHERE login_id='$login_id'";
                                                        $result5 = $conn->query($sql5);
                                                        $shopTable = $result5->fetch_assoc();

                                                        $packing_check = $shopTable['packing_check'];
                                                        $tax_check = $shopTable['tax_check'];

                                                        $sql2 = "SELECT city_name FROM city WHERE city_id='$city_id'";
                                                        $result2 = $conn->query($sql2);
                                                        $row2 = $result2->fetch_assoc();

                                                        $sql3 = "SELECT * FROM orders WHERE (shop_id='$login_id' AND delivery_type='1' AND order_status='5') OR (shop_id='$login_id' AND order_status='9') AND order_date BETWEEN '$start' AND '$date'";
                                                        $result3 = $conn->query($sql3);
                                                        $total_orders = $result3->num_rows;

                                                        if($total_orders)
                                                        {
                                                            $total_amount = $product_total = $packing_charge_amount = $tax_charge_amount = $res_addon_amount = 0;
                                                            $offer_amount = $product_purchase_total = $shepto_packing_charge = $restaurant_packing_amount = $delivery_charge = $shepto_peak_charge = 0;
                                                            $restaurant_other_amount = $shepto_tax_amount = $restaurant_tax_amount = $shepto_other_amount = $restaurant_coupon_charge = $shepto_coupon_charge = 0;
                                                            while($ordersTable = $result3->fetch_assoc()){

                                                                $order_id = $ordersTable['order_id'];
                                                                $offer_id = $ordersTable['offer_id'];
                                                                $offer_amount = $ordersTable['offer_amount'];

                                                                $total_amount += $ordersTable['total_amount'];
                                                                $res_addon_amount += $ordersTable['addon_total'];
                                                                $tip_amount += $ordersTable['tip_amount'];
                                                                $restaurant_product_total += $ordersTable['product_purchase_total'];
                                                                $shepto_product_price = $ordersTable['product_total'] - $ordersTable['product_purchase_total'];
                                                                $shepto_delivery_charge += $ordersTable['delivery_charge'];
                                                                $shepto_peak_charge += $ordersTable['peak_charge'];

                                                                if($packing_check){
                                                                    $shepto_packing_charge += $ordersTable['packing_charge'];
                                                                }else{
                                                                    $restaurant_packing_charge += $ordersTable['packing_charge'];
                                                                }
    
                                                                if($tax_check){
                                                                    $shepto_tax_amount += $ordersTable['tax_amount'];
                                                                }else {
                                                                    $restaurant_tax_amount += $ordersTable['tax_amount'];
                                                                }

                                                                if($offer_id){
                                                                    $sql21 = "SELECT for_shop FROM offer WHERE offer_id=$offer_id";
                                                                    $result21 = $conn->query($sql21);
                                                                    $offerTable = $result21->fetch_assoc();

                                                                    if($offerTable['for_shop']){
                                                                        $restaurant_coupon_charge += $offer_amount;
                                                                    } else{
                                                                        $shepto_coupon_charge += $offer_amount;
                                                                    }
                                                                }
                                                            }
                                                            // echo$tax_check;
                                                            // echo$sql5;
                                                            $overallRestaurantAmount = ($restaurant_product_total+$restaurant_packing_charge+$restaurant_tax_amount) - $restaurant_coupon_charge;
                                                            $overallSheptoAmount = ($shepto_product_price+$shepto_packing_amount+$shepto_tax_amount+$delivery_charge+$shepto_peak_charge) - $shepto_coupon_charge;
                                                            ?>
                                                            <tr>
                                                                <td class="text-center"><?php echo $count++;?></td>
                                                                <td class="text-center"><a style="font-weight: bold" href="shop-report.php?login_id=<?php echo $login_id;?>&fdate=<?php echo $start ?>&tdate=<?php echo $date ?>"><?php echo $shop_name ?></a></td>
                                                                <td class="text-center"><?php echo $row2['city_name'];?></td>
                                                                <td class="text-center"><?php echo $total_orders;?></td>
                                                                <td class="text-center"><?php echo $total_amount;?></td>
                                                                <td class="text-center"><?php echo $restaurant_product_total ?></td>
                                                                <td class="text-center"><?php echo $restaurant_packing_amount ?></td>
                                                                <td class="text-center"><?php echo $res_addon_amount ?></td>
                                                                <td class="text-center"><?php echo $restaurant_tax_amount ?></td>
                                                                <td class="text-center"><?php echo $restaurant_coupon_charge ?></td>
                                                                <td class="text-center"><?php echo $overallRestaurantAmount ?></td>
                                                                <td class="text-center"><?php echo $shepto_product_price ?></td>
                                                                <td class="text-center"><?php echo $shepto_delivery_charge ?></td>
                                                                <td class="text-center"><?php echo $shepto_packing_charge ?></td>
                                                                <td class="text-center"><?php echo $shepto_tax_amount ?></td>
                                                                <td class="text-center"><?php echo $shepto_peak_charge ?></td>
                                                                <td class="text-center"><?php echo $shepto_coupon_charge ?></td>
                                                                <td class="text-center"><?php echo $overallSheptoAmount ?></td>
                                                                <td class="text-center"><?php echo $tip_amount ?></td>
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
    <!-- BEGIN PAGE LEVEL CUSTOM SCRIPTS -->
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
                location.replace("payment-report.php?control="+val);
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
                    location.replace("payment-report.php?fdate="+fdate+"&tdate="+tdate);
                }
            }
        }
    </script>
</body>
</html>