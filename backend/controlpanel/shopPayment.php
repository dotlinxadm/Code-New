<?php
    include('include/connection.php');

    $pageName = 'Payment Report';

    $shopPayment = 'active';
    $shopPaymentToggle = 'true';

    if ((!in_array("183", $accessUserArray)) && $control_id != 0){
        header("Location: dashboard.php?err=No access to view that page");
    }

    $fdate = $tdate = date('Y-m-d');

    if(!empty($_REQUEST["fdate"])){
        $fdate = $_REQUEST["fdate"];
    }

    if(!empty($_REQUEST["tdate"])){
        $tdate = $_REQUEST["tdate"];
    }

    $sql = "SELECT * FROM shop WHERE login_id='$login_id'";
    $result = $conn->query($sql);
    $shop = $result->fetch_assoc();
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
                                                    <th class="text-center">#</th>
                                                    <th class="text-center">Order ID</th>
                                                    <th class="text-center">Date</th>
                                                    <th class="text-center">Product Amount <br> ₹ </th>
                                                    <th class="text-center">Packing Charge <br> ₹ </th>
                                                    <th class="text-center">Tax <br> ₹ </th>
                                                    <th class="text-center">Addon Amount <br> ₹ </th>
                                                    <!-- <th class="text-center">Coupon Discount <br> ₹ </th> -->
                                                    <!-- <th class="text-center">Total <br> ₹ </th> -->
                                                </tr>
                                            </thead>
                                            <tbody>
												<?php
													$count = 1;
													$sql = "SELECT
																order_id,
																order_string,
																order_date,
																packing_charge,
																tax_amount,
																product_purchase_total,
																offer_id,
																offer_amount,
                                                                addon_total
															FROM
																orders
															WHERE
																shop_id = $login_id
																	AND
																order_date BETWEEN '$fdate' AND '$tdate'
																	AND
																order_status = 9
													";
													$result = $conn->query($sql);
													while($row = $result->fetch_assoc()){
														$pack = $tax = $coupon = 0;

														if($shop['packing_check']){
															$pack = $row['packing_charge'];
														}

														if($shop['tax_check']){
															$tax = $row['tax_amount'];
														}

														if($offer_id){
															$sql1 = "SELECT * FROM offer WHERE offer_id=$offer_id";
															$result1 = $conn->query($sql1);
															$offerTable = $result1->fetch_assoc();

															if($offerTable['for_shop']){
																$coupon = $row['offer_amount'];
															}
														}
												?>
														<tr>
															<td class="text-center"><?php echo $count++ ?></td>
															<td class="text-center"><?php echo $row['order_string'] ?></td>
															<td class="text-center"><?php echo date('d-m-Y', strtotime($row['order_date'])) ?></td>
															<td class="text-center"><?php echo number_format($row['product_purchase_total'], 2) ?></td>
															<td class="text-center"><?php echo number_format($pack, 2) ?></td>
															<td class="text-center"><?php echo number_format($tax, 2) ?></td>
															<td class="text-center"><?php echo number_format($row['addon_total'], 2) ?></td>
															<!-- <td class="text-center"><?php echo number_format($coupon, 2) ?></td> -->
															<!-- <td class="text-center"><?php echo number_format($row['product_purchase_total'] + $pack + $tax - $coupon, 2) ?></td> -->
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
            "lengthMenu": [7, 10, 20, 50],
            "pageLength": 7 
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
                    location.replace("shopPayment.php?fdate="+fdate+"&tdate="+tdate);
                }
            }
        }
    </script>
</body>
</html>