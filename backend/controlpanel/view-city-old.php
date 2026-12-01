<?php
    include('include/connection.php');
    include('../api/password.php');
    date_default_timezone_set("Asia/Dubai");
    $date = date('Y-m-d');
	$time = date('H:i:s');

    if($control_id == 1){
        $areaActivation = 'active';
        $areaToggle = 'true';
    } else {
        $cityActivation = 'active';
        $cityToggle = 'true';
    }

    if ((!in_array("48", $accessUserArray)) && $control_id != 0){
        header("Location: dashboard.php?err=No access to view zone");
    }

    if($control_id == 0 || $control_id == 6){
        $city_id = $_REQUEST['city_id'];
        $my_city_id = $_REQUEST['city_id'];
    }else{
        $city_id = $login_city_id;
        $my_city_id = $login_city_id;
    }

    $sql = "SELECT * FROM city WHERE city_id='$city_id'";
    $result = $conn->query($sql);
    $city = $result->fetch_assoc();

    $pageName = $city['city_name'].' Details';

    if(isset($_POST['add'])){
        $name = $_POST['name'];
        $username = $_POST['username'];
        $controller_name = $_POST['controller_name'];
        $controller_phone = $_POST['controller_phone'];
        $controller_address = $_POST['controller_address'];
        $radius = $_POST['radius'];
        $password = $_POST['password'];
        $latitude = $_POST['latitude'];
        $longitude = $_POST['longitude'];
        $delivery_charge = $_POST['delivery_charge'];
        $minimum_distance = $_POST['minimum_distance'];
        $increment = $_POST['increment'];

        $responce = json_decode(generatePass($conn,$password));

        if($responce->status){
            $decrypted = $responce->password;
            $cipher = $responce->cipher;

            $sql = "INSERT INTO login (login_name,username,password,cipher,login_phone_number,address,control,city_id) VALUES ('$controller_name','$username','$decrypted','$cipher','$controller_phone','$controller_address','5','$city_id')";
            if($conn->query($sql) === TRUE){
                $sql = "SELECT * FROM login ORDER BY login_id DESC LIMIT 1";
                $result = $conn->query($sql);
                $row = $result->fetch_assoc();

                $login_id = $row['login_id'];

                $sql2 = "INSERT INTO admin_access_users (admin_access_id,login_id,control,control_name) VALUES (1, $login_id, 5, 'Area'),(4, $login_id, 5, 'Area'),(8, $login_id, 5, 'Area'),(13, $login_id, 5, 'Area'),(14, $login_id, 5, 'Area'),(16, $login_id, 5, 'Area'),(17, $login_id, 5, 'Area'),(18, $login_id, 5, 'Area'),(19, $login_id, 5, 'Area'),(20, $login_id, 5, 'Area'),(21, $login_id, 5, 'Area'),(22, $login_id, 5, 'Area'),(23, $login_id, 5, 'Area'),(24, $login_id, 5, 'Area'),(28, $login_id, 5, 'Area'),(29, $login_id, 5, 'Area'),(30, $login_id, 5, 'Area'),(31, $login_id, 5, 'Area'),(32, $login_id, 5, 'Area'),(33, $login_id, 5, 'Area'),(34, $login_id, 5, 'Area'),(35, $login_id, 5, 'Area'),(36, $login_id, 5, 'Area'),(37, $login_id, 5, 'Area'),(38, $login_id, 5, 'Area'),(39, $login_id, 5, 'Area'),(40, $login_id, 5, 'Area'),(41, $login_id, 5, 'Area'),(42, $login_id, 5, 'Area'),(43, $login_id, 5, 'Area'),(44, $login_id, 5, 'Area'),(45, $login_id, 5, 'Area'),(46, $login_id, 5, 'Area'),(49, $login_id, 5, 'Area'),(139, $login_id, 5, 'Area'),(148, $login_id, 5, 'Area'),(149, $login_id, 5, 'Area'),(150, $login_id, 5, 'Area'),(151, $login_id, 5, 'Area'),(152, $login_id, 5, 'Area'),(153, $login_id, 5, 'Area'),(5, $login_id, 5, 'Area'),(2, $login_id, 5, 'Area'),(134, $login_id, 5, 'Area'),(154, $login_id, 5, 'Area'),(161, $login_id, 5, 'Area'),(162, $login_id, 5, 'Area'),(163, $login_id, 5, 'Area'),(164, $login_id, 5, 'Area'),(165, $login_id, 5, 'Area'),(167, $login_id, 5, 'Area'),(169, $login_id, 5, 'Area'),(170, $login_id, 5, 'Area'),(171, $login_id, 5, 'Area'),(172, $login_id, 5, 'Area'),(173, $login_id, 5, 'Area'),(176, $login_id, 5, 'Area'),(177, $login_id, 5, 'Area'),(178, $login_id, 5, 'Area'),(179, $login_id, 5, 'Area'),(180, $login_id, 5, 'Area'),(135, $login_id, 5, 'Area'),(136, $login_id, 5, 'Area'),(137, $login_id, 5, 'Area'),(3, $login_id, 5, 'Area'),(138, $login_id, 5, 'Area')";
                $conn->query($sql2);

                $sql3 = "INSERT INTO updated_by (updated_by,date,time,comment,description,control) VALUES ('$name area added by $control_name', '$date', '$time', 'Area', 'Add Area', '$control_id')";
                $conn->query($sql3);

                $sql = "INSERT INTO area (login_id,area_name,control_radius,area_latitude,area_longitude,delivery_charge,minimum_distance,increment) VALUES ('$login_id','$name','$radius','$latitude','$longitude','$delivery_charge','$minimum_distance','$increment')";
                if($conn->query($sql) === TRUE){
                    header("Location: view-city.php?city_id=$city_id&msg=Zone added!");
                }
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
    <title><?php echo $city['city_name'] ?> Details | Moving Bazaar</title>
    <link rel="icon" type="image/x-icon" href="assets/img/favicon.png"/>
    
    <link href="https://fonts.googleapis.com/css?family=Nunito:400,600,700" rel="stylesheet">
    <link href="bootstrap/css/bootstrap.min.css" rel="stylesheet" type="text/css" />
    <link href="assets/css/plugins.css" rel="stylesheet" type="text/css" />
    <link href="assets/css/manual.css" rel="stylesheet" type="text/css" />
    <link href="assets/css/elements/avatar.css" rel="stylesheet" type="text/css" />
    <link href="plugins/notification/snackbar/snackbar.min.css" rel="stylesheet" type="text/css" />
    <link href="assets/css/users/user-profile.css" rel="stylesheet" type="text/css" />
    <link href="assets/css/dashboard/dash_1.css" rel="stylesheet" type="text/css" />
    <link href="assets/css/elements/breadcrumb.css" rel="stylesheet" type="text/css" />
    <link rel="stylesheet" type="text/css" href="assets/css/forms/switches.css">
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
                    <div class="col-sm-9">
                        <nav class="breadcrumb-two mt-4 mb-4" aria-label="breadcrumb">
                            <ol class="breadcrumb">
                                <li class="breadcrumb-item"><a href="city.php">City</a></li>
                                <li class="breadcrumb-item active" aria-current="page"><a href="javascript:void(0);"><?php echo $city['city_name'] ?></a></li>
                                <li class="breadcrumb-item" aria-current="page"><a href="javascript:void(0);">City Details</a></li>
                            </ol>
                        </nav>
                    </div>
                    <?php
                        if ((in_array("13", $accessUserArray)) || $control_id == 0){
                    ?>
                            <div class="col-xl-3 col-md-3 col-sm-3 col-3">
                                <a class="btn btn-primary float-right mt-4 mb-4" data-toggle="modal" data-target="#cityModal">Add New Zone</a>
                                <form method="post">
                                    <div class="modal fade" id="cityModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
                                        <div class="modal-dialog modal-dialog-centered modal-lg" role="document">
                                            <div class="modal-content">
                                                <div class="modal-header">
                                                    <h5 class="modal-title" id="exampleModalLabel">Add Zone</h5>
                                                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                                        <svg aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-x"><line x1="18" y1="6" x2="6" y2="18"></line><line x1="6" y1="6" x2="18" y2="18"></line></svg>
                                                    </button>
                                                </div>
                                                <div class="modal-body">
                                                    <div class="row">
                                                        <div class="col-sm-6">
                                                            <label for="name" class="col-form-label">Zone Name</label>
                                                            <input type="text" name="name" id="name" class="form-control" placeholder="Zone Name" autocomplete="off">
                                                        </div>
                                                        <div class="col-sm-6">
                                                            <label for="name" class="col-form-label">Controller Name</label>
                                                            <input type="text" name="controller_name" id="controller_name" class="form-control" placeholder="Controller Name" autocomplete="off">
                                                        </div>
                                                    </div>
                                                    <div class="row">
                                                        <div class="col-sm-6">
                                                            <label for="name" class="col-form-label">Controller Phone Number</label>
                                                            <input type="text" name="controller_phone" id="controller_phone" class="form-control" placeholder="Phone Number" autocomplete="off">
                                                        </div>
                                                        <div class="col-sm-6">
                                                            <label for="name" class="col-form-label">Controller Address</label>
                                                            <input type="text" name="controller_address" id="controller_address" class="form-control" placeholder="Address" autocomplete="off">
                                                        </div>
                                                    </div>
                                                    <div class="row">
                                                        <div class="col-sm-6">
                                                            <label for="name" class="col-form-label">Control Radius (in KM)</label>
                                                            <input type="number" min="0.01" step="0.01" name="radius" id="radius" class="form-control" placeholder="Radius" autocomplete="off">
                                                        </div>
                                                        <div class="col-sm-6">
                                                            <label for="name" class="col-form-label">User Name</label>
                                                            <input type="text" name="username" id="username" class="form-control" placeholder="Username" autocomplete="off" onkeyup="checkUsername(this.value)">
                                                        </div>
                                                    </div>
                                                    <div class="row">
                                                        <div class="col-sm-6">
                                                            <label for="password" class="col-form-label">Password</label>
                                                            <input type="password" name="password" id="password" class="form-control" placeholder="Password" autocomplete="off">
                                                        </div>
                                                        <div class="col-sm-6">
                                                            <label for="retype" class="col-form-label">Retype Password</label>
                                                            <input type="password" name="retype" id="retype" class="form-control" placeholder="Retype Password" autocomplete="off">
                                                        </div>
                                                    </div>
                                                    <div class="row mb-3">
                                                        <div class="col-sm-6">
                                                            <label for="latitude" class="col-form-label">Latitude</label>
                                                            <input type="text" name="latitude" id="latitude" class="form-control" placeholder="Latitude" autocomplete="off">
                                                        </div>
                                                        <div class="col-sm-6">
                                                            <label for="longitude" class="col-form-label">Longitude</label>
                                                            <input type="text" name="longitude" id="longitude" class="form-control" placeholder="Longitude" autocomplete="off">
                                                        </div>
                                                    </div>
                                                    <div class="row mb-3">
                                                        <div class="col-sm-6">
                                                            <label for="delivery_charge" class="col-form-label">Delivery Charge</label>
                                                            <input type="text" name="delivery_charge" id="delivery_charge" class="form-control" placeholder="Delivery Charge" autocomplete="off">
                                                        </div>
                                                        <div class="col-sm-6">
                                                            <label for="minimum_distance" class="col-form-label">Minimum Delivery Charge Distance</label>
                                                            <input type="text" name="minimum_distance" id="minimum_distance" class="form-control" placeholder="Minimum Distance" autocomplete="off">
                                                        </div>
                                                        <div class="col-sm-12">
                                                            <label for="increment" class="col-form-label">Increment Per KM</label>
                                                            <input type="text" name="increment" id="increment" class="form-control" placeholder="Increment" autocomplete="off">
                                                        </div>
                                                    </div>
                                                    <p class="text-center" id="ErrorMes" syle="color: red"></p>
                                                </div>
                                                <div class="modal-footer">
                                                    <button class="btn" data-dismiss="modal"><i class="flaticon-cancel-12"></i> Discard</button>
                                                    <button type="submit" name="add" class="btn btn-primary" onclick="return areaCheck(event)">Add</button>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </form>
                            </div>
                    <?php
                        }
                    ?>
                </div>
                <div class="row">
                    <?php
                        $sql = "SELECT * FROM login WHERE city_id='$my_city_id' AND control='5'";
                        $result = $conn->query($sql);
                        while($row = $result->fetch_assoc()){
                            $login_id = $row['login_id'];
                            $checked = "";

                            $available['shop'] = $available['delivery'] = $nonAvailable['shop'] = $nonAvailable['delivery'] = 0;

                            $sql1 = "SELECT COUNT(*) AS total,shop_status FROM shop WHERE area_id = $login_id GROUP BY shop_status";
                            $result1 = $conn->query($sql1);
                            while($row1 = $result1->fetch_assoc()){
                                if($row1['shop_status']){
                                    $available['shop'] = $row1['total'];
                                } else{
                                    $nonAvailable['shop'] = $row1['total'];
                                }
                            }

                            $sql1 = "SELECT COUNT(*) AS total,delivery_partner_online_status FROM delivery_partner WHERE area_id = $login_id GROUP BY delivery_partner_online_status";
                            $result1 = $conn->query($sql1);
                            while($row1 = $result1->fetch_assoc()){
                                if($row1['delivery_partner_online_status']){
                                    $available['delivery'] = $row1['total'];
                                } else{
                                    $nonAvailable['delivery'] = $row1['total'];
                                }
                            }

                            $today = date('Y-m-d');
                            $weekStart = date('Y-m-d', strtotime('-6 days'));

                            // $sql1 = "SELECT sum(total_amount) AS total_amount FROM orders WHERE area_id='$login_id' AND order_status=9 AND payment_status=1 AND order_date BETWEEN '$weekStart' AND '$today'";
                            // $result1 = $conn->query($sql1);
                            // $row1 = $result1->fetch_assoc();

                            // $total = $row1['total_amount'];

                            $sql1 = "SELECT * FROM area WHERE login_id='$login_id'";
                            $result1 = $conn->query($sql1);
                            $row1 = $result1->fetch_assoc();

                            if($row1['area_status'] == 1)
                            {
                                $checked = "checked";
                            }
                    ?>
                            <div class="col-sm-4 mt-2">
                                <div class="statbox widget box box-shadow">
                                    <div class="widget-header">
                                        <div class="row">
                                            <div class="col-sm-10">
                                                <h4>
                                                    <?php echo $row1['area_name'] ?>
                                                    <?php
                                                        if ((in_array("14", $accessUserArray)) || $control_id == 0){
                                                    ?>
                                                            <a title="Edit" href="edit-area.php?area_id=<?php echo $login_id ?>&city_id=<?php echo $my_city_id ?>">
                                                                <svg style="width: 20px;height: 20px" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-edit-2"><path d="M17 3a2.828 2.828 0 1 1 4 4L7.5 20.5 2 22l1.5-5.5L17 3z"></path></svg>
                                                            </a>
                                                    <?php
                                                        }
                                                    ?>
                                                    <a title="Map" href="map-city.php?id=<?php echo $login_id ?>">
                                                        <svg style="width: 20px;height: 20px" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-map-pin"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"></path><circle cx="12" cy="10" r="3"></circle></svg>
                                                    </a>
                                                    <?php
                                                        if ((in_array("17", $accessUserArray)) || $control_id == 0){
                                                    ?>
                                                            <a title="Peak Charge" href="zone-peak.php?id=<?php echo $login_id ?>">
                                                                <svg style="width: 20px;height: 20px" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-trending-up"><polyline points="23 6 13.5 15.5 8.5 10.5 1 18"></polyline><polyline points="17 6 23 6 23 12"></polyline></svg>
                                                            </a>
                                                    <?php
                                                        }
                                                    ?>
                                                    <?php
                                                        if ((in_array("18", $accessUserArray)) || $control_id == 0){
                                                    ?>
                                                            <a title="Surge Charge" href="zone-surge.php?id=<?php echo $login_id ?>">
                                                                <svg style="width: 20px;height: 20px" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-cloud-lightning"><path d="M19 16.9A5 5 0 0 0 18 7h-1.26a8 8 0 1 0-11.62 9"></path><polyline points="13 11 9 17 15 17 11 23"></polyline></svg>
                                                            </a>
                                                    <?php
                                                        }
                                                    ?>
                                                </h4>
                                            </div>
                                            <?php
                                                if ((in_array("16", $accessUserArray)) || $control_id == 0){
                                            ?>
                                                    <div class="col-sm-2">
                                                        <label class="switch s-icons s-outline s-outline-success mt-3 mb-3 ml-2 float-right" style="margin-bottom: 0px !important">
                                                            <input type="checkbox" <?php echo $status ?> id="status<?php echo $row1['area_id'] ?>" <?php echo $checked;?> onclick="return areaStatus(<?php echo $row1['area_id'] ?>)">
                                                            <span class="slider round"></span>
                                                        </label>
                                                    </div>
                                            <?php
                                                }
                                            ?>
                                        </div>
                                    </div>
                                    <div class="widget widget-one">
                                        <div class="row mb-3" style="justify-content: space-around">
                                            <?php
                                                if ((in_array("49", $accessUserArray)) || $control_id == 0){
                                            ?>
                                                    <div>
                                                        <a href="shop.php?city_id=<?php echo $my_city_id ?>&area_id=<?php echo $login_id ?>" class="btn btn-primary mb-3 mx-3">
                                                            Shops <span class="badge badge-light ml-2"><?php echo $available['shop'] + $nonAvailable['shop'] ?></span>
                                                        </a>
                                                        <div style="display: flex; justify-content: space-around">
                                                            <a href="shop.php?city_id=<?php echo $my_city_id ?>&area_id=<?php echo $login_id ?>&status=1" class="btn btn-success px-3"><?php echo $available['shop'] ?></a>
                                                            <a href="shop.php?city_id=<?php echo $my_city_id ?>&area_id=<?php echo $login_id ?>&status=0" class="btn btn-danger px-3"><?php echo $nonAvailable['shop'] ?></a>
                                                        </div>
                                                    </div>
                                            <?php
                                                }
                                            ?>
                                            <?php
                                                if ((in_array("50", $accessUserArray)) || $control_id == 0){
                                            ?>
                                                    <div>
                                                        <a href="delivery-partner.php?city_id=<?php echo $my_city_id ?>&area_id=<?php echo $login_id ?>" class="btn btn-primary mx-3 mb-3">
                                                            Del. Boys <span class="badge badge-light ml-2"><?php echo $available['delivery'] + $nonAvailable['delivery'] ?></span>
                                                        </a>
                                                        <div style="display: flex; justify-content: space-around">
                                                            <a class="btn btn-success px-3"><?php echo $available['delivery'] ?></a>
                                                            <a class="btn btn-danger px-3"><?php echo $nonAvailable['delivery'] ?></a>
                                                        </div>
                                                    </div>
                                            <?php
                                                }
                                            ?>
                                        </div>
                                        <?php
                                            if ((in_array("57", $accessUserArray)) || $control_id == 0){
                                        ?>
                                                <!-- <div class="w-chart">
                                                    <div class="w-chart-section total-visits-content" style="width: 100%">
                                                        <div class="w-detail">
                                                            <p class="w-title">Total Sales</p>
                                                            <p class="w-stats">₹ <?php echo number_format($total, 2) ?></p>
                                                        </div>
                                                        <div class="w-chart-render-one">
                                                            <div id="<?php echo $login_id ?>" class="totalSalesArea"></div>
                                                        </div>
                                                    </div>
                                                </div> -->
                                        <?php
                                            }
                                        ?>
                                    </div>
                                </div>
                            </div>
                    <?php
                        }
                    ?>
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
    <script src="assets/js/map.js"></script>
    <script>
        $(document).ready(function() {
            App.init();
        });
    </script>
    <script src="assets/js/custom.js"></script>
    <script src="assets/js/elements/custom-search.js"></script>
    <script src="plugins/notification/snackbar/snackbar.min.js"></script>
    <script src="assets/js/components/notification/custom-snackbar.js"></script>
    <script src="plugins/apex/apexcharts.min.js"></script>
</body>
</html>