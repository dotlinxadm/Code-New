<?php
    include('include/connection.php');

    $pageName = 'Rating Report';
    $ratingReportActivation = 'active';
    $ratingReportToggle = 'true';

    // $sql4 = "SELECT * FROM admin_access_users WHERE login_id='$login_id' AND admin_access_id=181";
    // $result4 = $conn->query($sql4);
    // $totalCount = $result4->num_rows;
    // $accessUserArray = [];
    // if($totalCount || $control_id == 0){
    //     while($accessUserTable = $result4->fetch_assoc()){
    //         array_push($accessUserArray, $accessUserTable['admin_access_id']);
    //     }
    // }

	if ((!in_array("181", $accessUserArray)) && $control_id != 0){
        header("Location: dashboard.php?err=No access to view that page");
    }

    $today = date("Y-m-d");

    $control = 0;
	$fdate = $tdate = date("Y-m-d");

	$monthName = "Rating Report";

    if(!empty($_REQUEST["control"])){
        $control = $_REQUEST["control"];
		$monthName .= " - " . $control;
    }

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
    <title>Rating Report | Moving Bazaar</title>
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
                                            <select id="control" class="form-control">
                                                <option value disabled Selected>Select Filter</option>
                                                <?php
                                                    $a1 = $a2 = $a3 = $a4 = $a5 = "";
                                                    if($control == 1.0)
                                                    {
                                                        $a1 = "selected";
                                                    }
                                                    if($control == 2.0)
                                                    {
                                                        $a2 = "selected";
                                                    }
                                                    if($control == 3.0)
                                                    {
                                                        $a3 = "selected";
                                                    }
                                                    if($control == 4.0)
                                                    {
                                                        $a4 = "selected";
                                                    }
                                                    if($control == 5.0)
                                                    {
                                                        $a5 = "selected";
                                                    }
                                                ?>
                                                <option <?php echo $a1 ?> value="1.0">1.0</option>
                                                <option <?php echo $a2 ?> value="2.0">2.0</option>
                                                <option <?php echo $a3 ?> value="3.0">3.0</option>
                                                <option <?php echo $a4 ?> value="4.0">4.0</option>
                                                <option <?php echo $a5 ?> value="5.0">5.0</option>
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
                                    <div class="col-xl-7 col-md-7 col-sm-7 col-7">
                                        <h4><?php echo $monthName ?></h4>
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
                                                    <th>Rating</th>
                                                    <th>Comment</th>
                                                    <th>Merchant</th>
                                                    <th>City</th>
                                                    <th>User Name</th>
                                                    <th>Mobile Number</th>
                                                    <th>Address</th>
                                                    <th>Total Amount</th>
                                                    <th>Delivery Mode</th>
                                                    <th>Order Date</th>
                                                    <th>Registered Date</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <?php
                                                    if($control_id == 0){
                                                        $sql = "SELECT user_id,order_id,shop_id,city_id,payment_method,order_string,user_address_details,total_amount,order_date FROM orders WHERE (((order_type = 0 AND (delivery_type = 0 OR delivery_type = 2)) AND order_status = 9) OR (order_type = 0 AND delivery_type = 1 AND order_status = 5)) AND order_date BETWEEN '$fdate' AND '$tdate'";
                                                    }else{
                                                        if($control_id == 1 || $control_id == 6 || $control_id == 7 || $control_id == 8 || $control_id == 10){
                                                            $sql = "SELECT user_id,order_id,shop_id,city_id,payment_method,order_string,user_address_details,total_amount,order_date FROM orders WHERE city_id='$login_city_id' AND (((order_type = 0 AND (delivery_type = 0 OR delivery_type = 2)) AND order_status = 9) OR (order_type = 0 AND delivery_type = 1 AND order_status = 5)) AND order_date BETWEEN '$fdate' AND '$tdate'";
                                                        }else{
                                                            if($control_id == 5){
                                                                $sql = "SELECT user_id,order_id,shop_id,city_id,payment_method,order_string,user_address_details,total_amount,order_date FROM orders WHERE area_id='$login_id' AND (((order_type = 0 AND (delivery_type = 0 OR delivery_type = 2)) AND order_status = 9) OR (order_type = 0 AND delivery_type = 1 AND order_status = 5)) AND order_date BETWEEN '$fdate' AND '$tdate'";
                                                            } else{
                                                                $sql = "SELECT user_id,order_id,shop_id,city_id,payment_method,order_string,user_address_details,total_amount,order_date FROM orders WHERE shop_id='$login_id' AND (((order_type = 0 AND (delivery_type = 0 OR delivery_type = 2)) AND order_status = 9) OR (order_type = 0 AND delivery_type = 1 AND order_status = 5)) AND order_date BETWEEN '$fdate' AND '$tdate'";
                                                            }
                                                        }
                                                    }
                                                    $result = $conn->query($sql);
                                                    $count = 1;
                                                    while($row = $result->fetch_assoc()){
														$user_id = $row['user_id'];
                                                        $order_id = $row['order_id'];
                                                        $shop_id = $row['shop_id'];
                                                        $city_id = $row['city_id'];
                                                        $payment_method_id = $row['payment_method'];

														if($control){
															$sql1 = "SELECT rating_value,comment FROM order_rating WHERE order_id = $order_id AND rating_value = '$control'";
														} else{
															$sql1 = "SELECT rating_value,comment FROM order_rating WHERE order_id = $order_id";
														}
														$result1 = $conn->query($sql1);
														if($result1->num_rows){
															$row1 = $result1->fetch_assoc();

															$rating_value = $row1['rating_value'];
															$rating_comment = $row1['comment'];

															$sql1 = "SELECT login_name FROM login WHERE login_id='$shop_id'";
															$result1 = $conn->query($sql1);
															$row1 = $result1->fetch_assoc();
	
															$sql2 = "SELECT payment_mode_name FROM payment_mode WHERE payment_mode_id='$payment_method_id'";
															$result2 = $conn->query($sql2);
															$row2 = $result2->fetch_assoc();
	
															$sql3 = "SELECT user_name,user_phone_number,user_registration_date FROM user WHERE user_id='$user_id'";
															$result3 = $conn->query($sql3);
															$row3 = $result3->fetch_assoc();
	
															$sql4 = "SELECT city_name FROM city WHERE city_id='$city_id'";
															$result4 = $conn->query($sql4);
															$row4 = $result4->fetch_assoc();
                                                ?>
															<tr>
																<td><?php echo $count++;?></td>
																<td><a style="font-weight: bold" href="view-orders.php?id=<?php echo $row['order_string'];?>"><?php echo $row['order_string'] ?></a></td>
																<td><?php echo $rating_value ?></td>
																<td><?php echo $rating_comment ?></td>
																<td><?php echo $row1['login_name'];?></td>
																<td><?php echo $row4['city_name'];?></td>
																<td><?php echo $row3['user_name'];?></td>
																<td><?php echo $row3['user_phone_number'];?></td>
																<td><?php echo $row['user_address_details'];?></td>
																<td><?php echo $row['total_amount'];?></td>
																<td><?php echo $row2['payment_mode_name'];?></td>
																<td><?php echo $row['order_date'];?></td>
																<td><?php echo date('d-m-Y', strtotime($row3['user_registration_date']));?></td>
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
        function search()
        {
            var fdate = document.getElementById('fdate').value;
            var tdate=document.getElementById('tdate').value;
            var control=document.getElementById('control').value;

            if(control){
                if(fdate == ""){
                    if(tdate == ""){
                        location.replace("ratingReport.php?control="+control);
                    } else{
                        $("#fdate").css("border", "1px solid red");
                    }
                } else{
                    if(tdate == ""){
                        $("#tdate").css("border", "1px solid red");
                    } else{
                        location.replace("ratingReport.php?control="+control+"&fdate="+fdate+"&tdate="+tdate);
                    }
                }
            } else{
                if(fdate == ""){
                    $("#fdate").css("border", "1px solid red");
                } else{
                    if(tdate == ""){
                        $("#tdate").css("border", "1px solid red");
                    } else{
                        location.replace("ratingReport.php?fdate="+fdate+"&tdate="+tdate);
                    }
                }
            }
        }
    </script>
</body>
</html>