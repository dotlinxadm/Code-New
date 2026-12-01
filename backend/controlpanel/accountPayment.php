<?php
    include('include/connection.php');
    // ini_set("display_errors","on");

    $pageName = 'Payment Report';
    $accountPaymentActivation = 'active';
    $accountPaymentToggle = 'true';

    if ((!in_array("184", $accessUserArray)) && $control_id != 0){
        header("Location: dashboard.php?err=No access to view that page");
    }

    $shop = 0;
    $fdate = $tdate = date("Y-m-d");

    if(!empty($_REQUEST["shop"])){
        $shop = $_REQUEST["shop"];
    }
    if(!empty($_REQUEST["fdate"])){
        $fdate = $_REQUEST["fdate"];
    }
    if(!empty($_REQUEST["tdate"])){
        $tdate = $_REQUEST["tdate"];
    }

    if(isset($_POST['search'])){
        $fdate = $_POST['fdate'];
        $tdate = $_POST['tdate'];
        $shop = $_POST['shop'];

        header("Location: accountPayment.php?fdate=$fdate&tdate=$tdate&shop=$shop");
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
											<select name="shop" id="shop" class="form-control">
												<option value="0">All Shop</option>
												<?php
													$shop_name = '';

													$sql = "SELECT * FROM login WHERE control = 2 AND city_id=$login_city_id";
													$result = $conn->query($sql);
													while($row = $result->fetch_assoc()){
														$s = '';
														if($row['login_id'] == $shop){
															$s = 'selected';
															$shop_name = $row['login_name'];
														}
												?>
														<option <?php echo $s ?> value="<?php echo $row['login_id'] ?>"><?php echo $row['login_name'] ?></option>
												<?php
													}
												?>
											</select>
                                        </div>
                                        <div class="col-sm-4">
                                            <input type="date" name="fdate" class="form-control" value="<?php echo $fdate ?>">
                                        </div>
                                        <div class="col-sm-4">
                                            <input type="date" name="tdate" class="form-control" value="<?php echo $tdate ?>">
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="col-sm-11"></div>
                                        <div class="col-sm-1">
                                            <input type="submit" name="search" class="btn btn-success" value="Submit">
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
                                        <h4>All Orders</h4>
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
                                                    <th>Order Id</th>
                                                    <th>User Id</th>
                                                    <th>Shop Name</th>
                                                    <th>Customer Name</th>
                                                    <th>Purchase Price ₹</th>
                                                    <th>Quantity ₹</th>
                                                    <th>Sub Total ₹</th>
                                                    <th>Commission ₹</th>
                                                    <th>Delivery Charge ₹</th>
                                                    <th>Packing Charge ₹</th>
                                                    <!-- <th>Surge Charge ₹</th> -->
                                                    <th>Peak Charge ₹</th>
                                                    <th>Tax ₹</th>
                                                    <th>Tip Amount ₹</th>
                                                    <th>Addon Amount ₹</th>
                                                    <th>Offer Code</th>
                                                    <th>Offer Amount</th>
                                                    <th>Total Amount ₹</th>
                                                </tr>
                                            </thead>
											<tbody>
												<?php
													$count = 1;

                                                    if($shop == 0){
                                                        $sql = "SELECT * FROM orders WHERE order_type=0 AND order_date BETWEEN '$fdate' AND '$tdate' AND order_status = 9";
                                                    } else{
                                                        $sql = "SELECT * FROM orders WHERE shop_id = $shop AND order_date BETWEEN '$fdate' AND '$tdate' AND order_status = 9";
                                                    }
													$result = $conn->query($sql);
													while($row = $result->fetch_assoc()){
														$user_id = $row['user_id'];
														$order_id = $row['order_id'];
														$shop_id = $row['shop_id'];
														$offer_for_shop = $row['offer_for_shop'];

														$user_name = '';
														$quantity = 0;

														$sql1 = "SELECT * FROM user WHERE user_id = $user_id";
														$result1 = $conn->query($sql1);
														$row1 = $result1->fetch_assoc();

														$user_name = $row1['user_name'];

														$sql1 = "SELECT * FROM order_detail WHERE order_id = $order_id";
														$result1 = $conn->query($sql1);
														while($row1 = $result1->fetch_assoc()){
															$quantity += $row1['quantity'];
														}

                                                        $sql2 = "SELECT * FROM login WHERE login_id=$shop_id";
                                                        $result2 = $conn->query($sql2);
                                                        $row2 = $result2->fetch_assoc();

                                                        if($offer_for_shop){
                                                            $product_purchase_total = $row['product_purchase_total'] - $row['offer_amount'];
                                                        } else{
                                                            $product_purchase_total = $row['product_purchase_total'];
                                                        }
												?>
														<tr>
															<td class="text-center"><?php echo $count++ ?></td>
															<td class="text-center"><?php echo $row['order_string'] ?></td>
															<td class="text-center"><?php echo $user_id ?></td>
															<td class="text-center"><?php echo $row2['login_name'] ?></td>
															<td class="text-center"><?php echo $user_name ?></td>
															<td class="text-center"><?php echo number_format($product_purchase_total) ?></td>
															<td class="text-center"><?php echo $quantity ?></td>
															<td class="text-center"><?php echo number_format($row['product_total']) ?></td>
															<td class="text-center"><?php echo number_format($row['product_total'] - $row['product_purchase_total']) ?></td>
															<td class="text-center"><?php echo number_format($row['delivery_charge']) ?></td>
															<td class="text-center"><?php echo number_format($row['packing_charge']) ?></td>
															<!-- <td class="text-center">0</td> -->
															<td class="text-center"><?php echo number_format($row['peak_charge']) ?></td>
															<td class="text-center"><?php echo number_format($row['tax_amount']) ?></td>
															<td class="text-center"><?php echo number_format($row['tip_amount']) ?></td>
															<td class="text-center"><?php echo number_format($row['addon_total']) ?></td>
															<td class="text-center"><?php echo $row['offer_code'] ?></td>
															<td class="text-center"><?php echo number_format($row['offer_amount']) ?></td>
															<td class="text-center"><?php echo number_format($row['total_amount']) ?></td>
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
    </script>
</body>
</html>