<?php
    include('include/connection.php');
    include('../api/password.php');
    date_default_timezone_set("Asia/Dubai");
    $date = date('Y-m-d');
	$time = date('H:i:s');

    $pageName = 'Control';
    $controlActivation = 'active';
    $controlToggle = 'true';

    if ((!in_array("14", $accessUserArray)) && $control_id != 0){
        header("Location: dashboard.php?err=No access to that page");
    }

    $login_id = $_REQUEST['area_id'];
    $city_id = $_REQUEST['city_id'];

    $sql = "SELECT * FROM login WHERE login_id='$login_id'";
    $result = $conn->query($sql);
    $loginTable = $result->fetch_assoc();

    $sql = "SELECT * FROM area WHERE login_id='$login_id'";
    $result = $conn->query($sql);
    $areaTable = $result->fetch_assoc();

    if(isset($_POST['add'])){
        $name = $_POST['name'];
        $username = $_POST['username'];
        $controller_name = $_POST['controller_name'];
        $controller_phone = $_POST['controller_phone'];
        $controller_address = $_POST['controller_address'];
        $radius = $_POST['radius'];
        $latitude = $_POST['latitude'];
        $longitude = $_POST['longitude'];
        $delivery_charge = $_POST['delivery_charge'];
        $minimum_distance = $_POST['minimum_distance'];
        $increment = $_POST['increment'];

        $sql = "UPDATE login SET login_name='$controller_name',username='$username',login_phone_number='$controller_phone',address='$controller_address' WHERE login_id='$login_id'";
        if($conn->query($sql)==TRUE){
            $sql = "UPDATE area SET area_name='$name',control_radius='$radius',area_latitude='$latitude',area_longitude='$longitude',delivery_charge='$delivery_charge',minimum_distance='$minimum_distance',increment='$increment' WHERE login_id='$login_id'";
            if($conn->query($sql)==TRUE){
                $sql3 = "INSERT INTO updated_by (updated_by,date,time,comment,description,control) VALUES ('$name area edited by $control_name', '$date', '$time', 'Area', 'Edit Area', '$control_id')";
                $conn->query($sql3);

                header("Location: view-city.php?city_id=$city_id&msg=Zone Updated!");
            }else{
                header("Location: edit-area.php?msg=Zone Updation Failed!");
            }
        }else{
            header("Location: edit-area.php?msg=Zone Updation Failed!");
        }
    }
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1, shrink-to-fit=no">
    <title>Edit Area | Moving Bazaar</title>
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
    <link rel="stylesheet" type="text/css" href="plugins/bootstrap-select/bootstrap-select.min.css">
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
                                        <h4>Edit Area</h4>
                                    </div>
                                </div>
                            </div>
                            <div class="widget-content widget-content-area">
                                <form method="post" class="p-4">

                                    <div class="row">
                                        <div class="col-sm-6">
                                            <label for="name" class="col-form-label">Zone Name</label>
                                            <input type="text" name="name" id="name" class="form-control" placeholder="Zone Name" autocomplete="off" value="<?php echo $areaTable['area_name'] ?>" required>
                                        </div>
                                        <div class="col-sm-6">
                                            <label for="name" class="col-form-label">Controller Name</label>
                                            <input type="text" name="controller_name" id="controller_name" class="form-control" placeholder="Controller Name" autocomplete="off" value="<?php echo $loginTable['login_name'] ?>" required>
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="col-sm-6">
                                            <label for="name" class="col-form-label">Controller Phone Number</label>
                                            <input type="text" name="controller_phone" id="controller_phone" class="form-control" placeholder="Phone Number" autocomplete="off" value="<?php echo $loginTable['login_phone_number'] ?>" required>
                                        </div>
                                        <div class="col-sm-6">
                                            <label for="name" class="col-form-label">Controller Address</label>
                                            <input type="text" name="controller_address" id="controller_address" class="form-control" placeholder="Address" autocomplete="off" value="<?php echo $loginTable['address'] ?>" required>
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="col-sm-6">
                                            <label for="name" class="col-form-label">Control Radius (in KM)</label>
                                            <input type="number" min="0.01" step="0.01" name="radius" id="radius" class="form-control" placeholder="Radius" autocomplete="off" value="<?php echo $areaTable['control_radius'] ?>" required>
                                        </div>
                                        <div class="col-sm-6">
                                            <label for="name" class="col-form-label">User Name</label>
                                            <input type="text" name="username" id="username" class="form-control" placeholder="Username" autocomplete="off" value="<?php echo $loginTable['username'] ?>" onkeyup="checkUsername(this.value)">
                                        </div>
                                    </div>
                                    <div class="row mb-3">
                                        <div class="col-sm-6">
                                            <label for="latitude" class="col-form-label">Latitude</label>
                                            <input type="text" name="latitude" id="latitude" class="form-control" placeholder="Latitude" autocomplete="off" value="<?php echo $areaTable['area_latitude'] ?>" required>
                                        </div>
                                        <div class="col-sm-6">
                                            <label for="longitude" class="col-form-label">Longitude</label>
                                            <input type="text" name="longitude" id="longitude" class="form-control" placeholder="Longitude" autocomplete="off" value="<?php echo $areaTable['area_longitude'] ?>" required>
                                        </div>
                                    </div>
                                    <div class="row mb-3">
                                        <div class="col-sm-4">
                                            <label for="delivery_charge" class="col-form-label">Delivery Charge</label>
                                            <input type="text" name="delivery_charge" id="delivery_charge" class="form-control" placeholder="Delivery Charge" autocomplete="off" value="<?php echo $areaTable['delivery_charge'] ?>" required>
                                        </div>
                                        <div class="col-sm-4">
                                            <label for="minimum_distance" class="col-form-label">Minimum Delivery Charge Distance</label>
                                            <input type="text" name="minimum_distance" id="minimum_distance" class="form-control" placeholder="Minimum Distance" value="<?php echo $areaTable['minimum_distance'] ?>" autocomplete="off">
                                        </div>
                                        <div class="col-sm-4">
                                            <label for="increment" class="col-form-label">Increment Per KM</label>
                                            <input type="text" name="increment" id="increment" class="form-control" placeholder="Increment" autocomplete="off" value="<?php echo $areaTable['increment'] ?>">
                                        </div>
                                    </div>
                                    <p class="text-center" id="ErrorMes" syle="color: red"></p>

                                    <div class="row">
                                        <div class="col-sm-12 text-center">
                                            <label id="Error" style="color: red"></label>
                                        </div>
                                        <div class="col-sm-12">
                                            <input type="submit" name="add" value="Add" class="btn btn-primary float-right">
                                        </div>
                                    </div>
                                </form>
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
    <script src="assets/js/custom.js"></script>
    <script src="assets/js/elements/custom-search.js"></script>
    <script src="plugins/notification/snackbar/snackbar.min.js"></script>
    <script src="assets/js/components/notification/custom-snackbar.js"></script>
    <script src="plugins/table/datatable/datatables.js"></script>
    <script src="plugins/bootstrap-select/bootstrap-select.min.js"></script>
    <script>
        $(document).ready(function() {
            App.init();
        });
    </script>
</body>
</html>