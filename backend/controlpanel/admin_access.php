<?php
    include('include/connection.php');
    // ini_set("display_errors", "on");
    $pageName = 'Admin Access';
    $adminAccessActivation = 'active';
    $adminAccessToggle = 'true';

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
    <title>Admin Access | Moving Bazaar</title>
    <link rel="icon" type="image/x-icon" href="assets/img/favicon.png"/>

    <link href="https://fonts.googleapis.com/css?family=Nunito:400, 600,700" rel="stylesheet">
	<link href="bootstrap/css/bootstrap.min.css" rel="stylesheet" type="text/css" />
	<link href="assets/css/plugins.css" rel="stylesheet" type="text/css" />
	<link href="assets/css/manual.css" rel="stylesheet" type="text/css" />
	<link href="assets/css/elements/avatar.css" rel="stylesheet" type="text/css" />
	<link href="plugins/notification/snackbar/snackbar.min.css" rel="stylesheet" type="text/css" />

	<link rel="stylesheet" type="text/css" href="assets/css/tables/table-basic.css" />

	<link rel="stylesheet" type="text/css" href="assets/css/forms/theme-checkbox-radio.css">
	<link rel="stylesheet" type="text/css" href="plugins/table/datatable/datatables.css">
    <link rel="stylesheet" type="text/css" href="plugins/table/datatable/dt-global_style.css">

	<link rel="stylesheet" type="text/css" href="plugins/table/datatable/datatables.css">
    <link rel="stylesheet" type="text/css" href="plugins/table/datatable/custom_dt_html5.css">
    <link rel="stylesheet" type="text/css" href="plugins/table/datatable/dt-global_style.css">
	
	<link href="assets/css/components/custom-modal.css" rel="stylesheet" type="text/css" />
	<link rel="stylesheet" href="plugins/font-icons/fontawesome/css/regular.css">
	<link rel="stylesheet" href="plugins/font-icons/fontawesome/css/fontawesome.css">
	<link href="assets/css/elements/breadcrumb.css" rel="stylesheet" type="text/css" />
	<link rel="stylesheet" type="text/css" href="assets/css/forms/switches.css">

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
                <div class="row">
                    <div class="col-sm-12">
                        <div class="statbox widget box box-shadow">
                            <div class="widget-header">
                                <div class="row">
                                    <div class="col-xl-10 col-md-10 col-sm-10 col-10">
                                        <h4>Admin Access</h4>
                                    </div>
                                    <div class="col-xl-2 col-md-2 col-sm-2 col-2">
                                        <a class="btn btn-primary" href="admin_access_login_based.php">Login Based Access</a>
                                    </div>
                                </div>
                            </div>
                            <div class="widget-content widget-content-area">
                                <table id="zero-config" class="table dt-table-hover" style="width:100%">
                                    <thead>
                                        <tr>
                                            <th class="text-center">#</th>
                                            <th>Access Name</th>
                                            <th class="text-center">City</th>
                                            <th class="text-center">Area</th>
                                            <th class="text-center">Shop</th>
                                            <th class="text-center">Shop Management</th>
                                            <th class="text-center">Order Management</th>
                                            <th class="text-center">Delivery Management</th>
                                            <!-- <th class="text-center">Director Panel</th> -->
                                            <th class="text-center">Account Management</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php
                                            if($control_id == 0){
                                                $sql = "SELECT * FROM admin_access WHERE status=1 AND id!=6 AND id!=11 AND id!=15 AND id!=25 AND id!=26 AND id!=27 AND id!=28 AND id!=56 AND id!=57 AND id!=71 AND id!=153 AND id!=155 AND id!=156 AND id!=157 AND id!=158 AND id!=159 AND id!=160 AND id!=161 AND id!=162 AND id!=163 AND id!=164 AND id!=165 AND id!=166 AND id!=174 AND id!=175 AND id!=191 AND id!=70 AND id!=76 AND id!=86 AND id!=138 AND id!=182 AND id!=189 AND id!=192";
                                            }
                                            $result = $conn->query($sql);
                                            $count = 1;
                                            while($row = $result->fetch_assoc()){
                                                $id = $row['id'];

                                                $city_access = $area_access = $shop_access = $shop_management_access = $order_management_access = $delivery_management_access = $director_panel_access = $account_management_access = "";

                                                $sql1 = "SELECT * FROM admin_access_users WHERE admin_access_id='$id' AND control=1";
                                                $result1 = $conn->query($sql1);
                                                if($result1->num_rows){
                                                    $city_access = 'checked';
                                                }

                                                $sql1 = "SELECT * FROM admin_access_users WHERE admin_access_id='$id' AND control=5";
                                                $result1 = $conn->query($sql1);
                                                if($result1->num_rows){
                                                    $area_access = 'checked';
                                                }

                                                $sql1 = "SELECT * FROM admin_access_users WHERE admin_access_id='$id' AND control=2";
                                                $result1 = $conn->query($sql1);
                                                if($result1->num_rows){
                                                    $shop_access = 'checked';
                                                }

                                                $sql1 = "SELECT * FROM admin_access_users WHERE admin_access_id='$id' AND control=6";
                                                $result1 = $conn->query($sql1);
                                                if($result1->num_rows){
                                                    $shop_management_access = 'checked';
                                                }

                                                $sql1 = "SELECT * FROM admin_access_users WHERE admin_access_id='$id' AND control=7";
                                                $result1 = $conn->query($sql1);
                                                if($result1->num_rows){
                                                    $order_management_access = 'checked';
                                                }

                                                $sql1 = "SELECT * FROM admin_access_users WHERE admin_access_id='$id' AND control=8";
                                                $result1 = $conn->query($sql1);
                                                if($result1->num_rows){
                                                    $delivery_management_access = 'checked';
                                                }

                                                $sql1 = "SELECT * FROM admin_access_users WHERE admin_access_id='$id' AND control=9";
                                                $result1 = $conn->query($sql1);
                                                if($result1->num_rows){
                                                    $director_panel_access = 'checked';
                                                }

                                                $sql1 = "SELECT * FROM admin_access_users WHERE admin_access_id='$id' AND control=10";
                                                $result1 = $conn->query($sql1);
                                                if($result1->num_rows){
                                                    $account_management_access = 'checked';
                                                }
                                        ?>
                                            <tr>
                                                <td class="text-center"><?php echo $count++ ?></td>
                                                <td><?php echo $row['access_name'] ?></td>
                                                <td class="text-center no-content">
                                                    <label class="switch s-icons s-outline s-outline-success mr-2" style="margin-bottom: 0px !important">
                                                        <input type="checkbox" <?php echo $city_access ?> id="adminAccess<?php echo $row['id'] ?>" onclick="return adminAccess(this, 1, <?php echo $row['id'] ?>, '<?php echo $row['access_name'] ?>')">
                                                        <span class="slider round"></span>
                                                    </label>
                                                </td>
                                                <td class="text-center no-content">
                                                    <label class="switch s-icons s-outline s-outline-success mr-2" style="margin-bottom: 0px !important">
                                                        <input type="checkbox" <?php echo $area_access ?> id="adminAccess<?php echo $row['id'] ?>" onclick="return adminAccess(this, 5, <?php echo $row['id'] ?>, '<?php echo $row['access_name'] ?>')">
                                                        <span class="slider round"></span>
                                                    </label>
                                                </td>
                                                <td class="text-center no-content">
                                                    <label class="switch s-icons s-outline s-outline-success mr-2" style="margin-bottom: 0px !important">
                                                        <input type="checkbox" <?php echo $shop_access ?> id="adminAccess<?php echo $row['id'] ?>" onclick="return adminAccess(this, 2, <?php echo $row['id'] ?>, '<?php echo $row['access_name'] ?>')">
                                                        <span class="slider round"></span>
                                                    </label>
                                                </td>
                                                <td class="text-center no-content">
                                                    <label class="switch s-icons s-outline s-outline-success mr-2" style="margin-bottom: 0px !important">
                                                        <input type="checkbox" <?php echo $shop_management_access ?> id="adminAccess<?php echo $row['id'] ?>" onclick="return adminAccess(this, 6, <?php echo $row['id'] ?>, '<?php echo $row['access_name'] ?>')">
                                                        <span class="slider round"></span>
                                                    </label>
                                                </td>
                                                <td class="text-center no-content">
                                                    <label class="switch s-icons s-outline s-outline-success mr-2" style="margin-bottom: 0px !important">
                                                        <input type="checkbox" <?php echo $order_management_access ?> id="adminAccess<?php echo $row['id'] ?>" onclick="return adminAccess(this, 7, <?php echo $row['id'] ?>, '<?php echo $row['access_name'] ?>')">
                                                        <span class="slider round"></span>
                                                    </label>
                                                </td>
                                                <td class="text-center no-content">
                                                    <label class="switch s-icons s-outline s-outline-success mr-2" style="margin-bottom: 0px !important">
                                                        <input type="checkbox" <?php echo $delivery_management_access ?> id="adminAccess<?php echo $row['id'] ?>" onclick="return adminAccess(this, 8, <?php echo $row['id'] ?>, '<?php echo $row['access_name'] ?>')">
                                                        <span class="slider round"></span>
                                                    </label>
                                                </td>
                                                <!-- <td class="text-center no-content">
                                                    <label class="switch s-icons s-outline s-outline-success mr-2" style="margin-bottom: 0px !important">
                                                        <input type="checkbox" <?php echo $director_panel_access ?> id="adminAccess<?php echo $row['id'] ?>" onclick="return adminAccess(this, 9, <?php echo $row['id'] ?>, '<?php echo $row['access_name'] ?>')">
                                                        <span class="slider round"></span>
                                                    </label>
                                                </td> -->
                                                <td class="text-center no-content">
                                                    <label class="switch s-icons s-outline s-outline-success mr-2" style="margin-bottom: 0px !important">
                                                        <input type="checkbox" <?php echo $account_management_access ?> id="adminAccess<?php echo $row['id'] ?>" onclick="return adminAccess(this, 10, <?php echo $row['id'] ?>, '<?php echo $row['access_name'] ?>')">
                                                        <span class="slider round"></span>
                                                    </label>
                                                </td>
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