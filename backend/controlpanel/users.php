<?php
    include('include/connection.php');
    include('../api/password.php');

    $pageName = 'Users';
    $userActivation = 'active';
    $userToggle = 'true';

    $con = $_REQUEST['con'];

    if(isset($_POST['search']))
	{
		$con = $_POST['email'];
		header("Location: users.php?con=$con");
	}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1, shrink-to-fit=no">
    <title>Users | Moving Bazaar</title>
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
    <link rel="stylesheet" type="text/css" href="plugins/table/datatable/custom_dt_html5.css">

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
                                        <h4>All Users</h4>
                                    </div>
                                </div>
                            </div>
                            <div class="widget-content widget-content-area">
                            <div class="table-responsive mb-4 mt-4">
                            <table id="html5-extension" class="table table-hover non-hover" style="width:100%">
                                    <thead>
                                        <tr>
                                            <th>#</th>
                                            <th>User Name</th>
                                            <th>Phone Number</th>
                                            <th>Registration Date</th>
                                            <th>Wallet Amount</th>
                                            <th>Moving Bazaar Delivered Orders</th>
                                            <th>Moving Bazaar Cancelled Orders</th>
                                            <!-- <th>Connect Delivered Orders</th>
                                            <th>Connect Cancelled Orders</th> -->
                                            <th>Batch Delivered Orders</th>
                                            <th>Batch Cancelled Orders</th>
                                            <?php
                                                if($control_id == 0){
                                            ?>
                                                <th>Login Status</th>
                                            <?php
                                                }
                                            ?>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php
                                            if($con == ""){
                                                $sql = "SELECT * FROM user ORDER BY user_registration_date DESC";
                                            } else{
                                                $sql = "SELECT * FROM user WHERE user_name LIKE '%$con%' OR user_email LIKE '%$con%' OR user_phone_number LIKE '%$con%'";
                                            }
                                            $result = $conn->query($sql);
                                            $count = 1;
                                            while($row = $result->fetch_assoc()){
                                                $user_id = $row['user_id'] ;

                                                $status = '';

                                                if($row['user_login_status'] == 1){
                                                    $status = 'checked';
                                                }

                                                $sheptoDel = $sheptoCan = $connectDel = $connectCan = $batchDel = $batchCan =0;
                                                $sql1 = "SELECT * FROM orders WHERE user_id='$user_id'";
                                                $result1 = $conn->query($sql1);
                                                while($row1 = $result1->fetch_assoc()){
                                                    if($row1['order_type'] == 0 && $row1['delivery_type'] == 0){
                                                        if($row1['order_status'] == 9){
                                                            $sheptoDel++;
                                                        } else{
                                                            if($row1['order_status'] == 0){
                                                                $sheptoCan++;
                                                            }
                                                        }
                                                    }

                                                    if($row1['order_type'] == 0 && $row1['delivery_type'] == 1){
                                                        if($row1['order_status'] == 5){
                                                            $sheptoDel++;
                                                        } else{
                                                            if($row1['order_status'] == 0){
                                                                $sheptoCan++;
                                                            }
                                                        }
                                                    }

                                                    if($row1['order_type'] == 0 && $row1['delivery_type'] == 2){
                                                        if($row1['order_status'] == 9){
                                                            $sheptoDel++;
                                                        } else{
                                                            if($row1['order_status'] == 0){
                                                                $sheptoCan++;
                                                            }
                                                        }
                                                    }

                                                    if($row1['order_type'] == 1 && $row1['delivery_type'] == 0){
                                                        if($row1['order_status'] == 9){
                                                            $connectDel++;
                                                        } else{
                                                            if($row1['order_status'] == 0){
                                                                $connectCan++;
                                                            }
                                                        }
                                                    }
                                                }

                                                $sql2 = "SELECT * FROM batch_orders WHERE user_id='$user_id'";
                                                $result2 = $conn->query($sql2);
                                                while($row2 = $result2->fetch_assoc()){
                                                    if($row2['status'] == 6){
                                                        $batchDel++;
                                                    } else{
                                                        if($row2['status'] == 0){
                                                            $batchCan++;
                                                        }
                                                    }
                                                }
                                        ?>
                                                <tr>
                                                    <td><?php echo $count++ ?></td>
                                                    <td><?php echo $row['user_name'] ?></td>
                                                    <td class="text-center"><a href="user-order.php?id=<?php echo $user_id?>"><?php echo $row['user_phone_number'] ?></a></td>
                                                    <td><?php echo $row['user_registration_date'] ?></td>
                                                    <td><a href="user-wallet-history.php?id=<?php echo $row['user_id'];?>"><?php echo $row['wallet'] ?></a></td>
                                                    <td><a href="userDeliveredOrders.php?id=<?php echo $user_id ?>"><?php echo $sheptoDel ?></a></td>
                                                    <td><?php echo $sheptoCan ?></td>
                                                    <!-- <td><?php echo $connectDel ?></td>
                                                    <td><?php echo $connectCan ?></td> -->
                                                    <td><?php echo $batchDel ?></td>
                                                    <td><?php echo $batchCan ?></td>
                                                    <?php
                                                        if($control_id == 0){
                                                    ?>
                                                        <td class="no-content">
                                                            <label class="switch s-icons s-outline s-outline-success mr-2" style="margin-bottom: 0px !important">
                                                                <input type="checkbox" <?php echo $status ?> id="status<?php echo $user_id ?>" onclick="return userloginStatus(<?php echo $user_id ?>)">
                                                                <span class="slider round"></span>
                                                            </label>
                                                        </td>
                                                    <?php
                                                        }
                                                    ?>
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
</body>
</html>