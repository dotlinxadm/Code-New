<?php
    include('include/connection.php');
    // ini_set("display_errors", "on");
    $pageName = 'Login Based Admin Access';
    $adminAccessActivation = 'active';
    $adminAccessToggle = 'true';

    $loginControlId = "";
    if(!empty($_REQUEST['login_control_id'])){
        $loginControlId = $_REQUEST['login_control_id'];
    }

    $controlName = $cityControl = $shopControl = $areaControl = $shopManagementControl = $orderManagementControl = $deliveryManagementControl = $accountManagementControl = '';
    switch ($loginControlId) {
        case '1':
            $cityControl = 'selected';
            $controlName = 'City';
            break;
        case '2':
            $shopControl = 'selected';
            $controlName = 'Shop';
            break;
        case '5':
            $areaControl = 'selected';
            $controlName = 'Area';
            break;
        case '6':
            $shopManagementControl = 'selected';
            $controlName = 'Shop Management';
            break;
        case '7':
            $orderManagementControl = 'selected';
            $controlName = 'Order Management';
            break;
        case '8':
            $deliveryManagementControl = 'selected';
            $controlName = 'Delivery Management';
            break;
        case '10':
            $accountManagementControl = 'selected';
            $controlName = 'Account Management';
            break;
    }
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1, shrink-to-fit=no">
    <title>Login Based Admin Access | Moving Bazaar</title>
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
                                        <h4>Login Based Admin Access</h4>
                                    </div>
                                </div>
                            </div>
                            <div class="widget-content widget-content-area">
                                <div class="row m-2">
                                    <div class="col-sm-10">
                                        <select class="form-control" name="loginControl" id="loginControl">
                                            <option selected disabled>Select Admin</option>
                                            <option <?php echo $cityControl ?> value="1">City</option>
                                            <option <?php echo $areaControl ?> value="5">Area</option>
                                            <option <?php echo $shopControl ?> value="2">Shop</option>
                                            <option <?php echo $shopManagementControl ?> value="6">Shop Management</option>
                                            <option <?php echo $orderManagementControl ?> value="7">Order Management</option>
                                            <option <?php echo $deliveryManagementControl ?> value="8">Delivery Management</option>
                                            <option <?php echo $accountManagementControl ?> value="10">Account Management</option>
                                        </select>
                                    </div>
                                    <div class="col-sm-2 mt-1">
                                        <input class="btn btn-primary" type="submit" value="Search" onclick="login_control_search()">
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
                                        <h4>Admin Access - <?php echo $controlName ?></h4>
                                    </div>
                                </div>
                            </div>
                            <div class="widget-content widget-content-area">
                                <table id="zero-config" class="table dt-table-hover" style="width:100%">
                                    <thead>
                                        <tr>
                                            <th class="text-center">#</th>
                                            <th class="text-center">Name</th>
                                            <!-- <th class="text-center">Username</th> -->
                                            <th class="text-center">Action</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php
                                            if($loginControlId){
                                                switch ($loginControlId) {
                                                    case '1': // City
                                                        $sql = "SELECT 
                                                                    login.login_id,city.city_name AS name
                                                                FROM 
                                                                    login 
                                                                JOIN 
                                                                    city
                                                                ON 
                                                                    login.city_id = city.city_id 
                                                                WHERE 
                                                                    login.control='$loginControlId'";
                                                        break;
                                                    case '2': // Shop
                                                        $sql = "SELECT 
                                                                    login.login_id,login.login_name AS name
                                                                FROM 
                                                                    login 
                                                                JOIN 
                                                                    shop
                                                                ON 
                                                                    login.login_id = shop.login_id 
                                                                WHERE 
                                                                    login.control='$loginControlId'
                                                                ORDER BY
                                                                    shop.shop_id 
                                                                DESC";
                                                        break;
                                                    case '5': // Area
                                                        $sql = "SELECT 
                                                                    login.login_id,area.area_name AS name
                                                                FROM 
                                                                    login 
                                                                JOIN 
                                                                    area
                                                                ON 
                                                                    login.login_id = area.login_id 
                                                                WHERE 
                                                                    login.control='$loginControlId'";
                                                        break;
                                                    case '6': // Shop Management
                                                    case '7': // Order Management
                                                    case '8': // Delivery Management
                                                    case '10': // Account Management
                                                        $sql = "SELECT login_id, username AS name FROM login WHERE control='$loginControlId'";
                                                        break;
                                                }
                                                $result = $conn->query($sql);
                                                $count = 1;
                                                while($row = $result->fetch_assoc()){
                                        ?>
                                                <tr>
                                                    <td class="text-center"><?php echo $count++ ?></td>
                                                    <td class="text-center"><?php echo $row['name'] ?></td>
                                                    <!-- <td class="text-center"><?php echo $row['username'] ?></td> -->
                                                    <td class="text-center">
                                                        <a href="adminAccessLoginBased.php?id=<?php echo $row['login_id'] ?>&loginControlId=<?php echo $loginControlId ?>&name=<?php echo $row['name'] ?>" class="btn btn-primary">Access</a>
                                                    </td>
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
        function login_control_search(){
            var loginControl = document.getElementById('loginControl').value;

            if(loginControl == ""){
                $("#loginControl").css("border", "1px solid red");
            } else{
                location.replace("admin_access_login_based.php?login_control_id="+loginControl);
            }
        }
    </script>
</body>
</html>