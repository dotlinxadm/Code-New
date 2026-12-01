<?php
    include('include/connection.php');
    include('../api/password.php');
    date_default_timezone_set("Asia/Dubai");
    $date = date('Y-m-d');
	$time = date('H:i:s');

    $pageName = 'City';
    $cityActivation = 'active';
    $cityToggle = 'true';

    // $sql4 = "SELECT * FROM admin_access_users WHERE login_id='$login_id'";
    // $result4 = $conn->query($sql4);
    // $totalCount = $result4->num_rows;
    // $accessUserArray = [];
    // if($totalCount || $control_id == 0){
    //     while($accessUserTable = $result4->fetch_assoc()){
    //         array_push($accessUserArray, $accessUserTable['admin_access_id']);
    //     }
    // }

    if ((!in_array("47", $accessUserArray)) && $control_id != 0){
        header("Location: dashboard.php?err=No access to view city");
    }

    if(isset($_POST['add'])){
        $name = $_POST['name'];
        $latitude = $_POST['latitude'];
        $longitude = $_POST['longitude'];
        $peack = $_POST['Peack'];
        $peack_cmd = mysqli_real_escape_string($conn,$_POST['Peack_cmd']);

        $admin_name = $_POST['admin_name'];
        $user_name = $_POST['user_name'];
        $admin_phone = $_POST['admin_phone'];
        $password = $_POST['password'];
        $cod_payment_limit = $_POST['cod_payment_limit'];
        $out_of_service_msg = mysqli_real_escape_string($conn,$_POST['out_of_service_msg']);
        $address = mysqli_real_escape_string($conn,$_POST['address']);

        $responce = json_decode(generatePass($conn,$password));

        if($responce->status){
            $decrypted = $responce->password;
            $cipher = $responce->cipher;

            $sql = "INSERT INTO city (city_name,city_latitude,city_longitude,peack_charge,peack_commend,cod_payment_limit,out_of_service_msg) VALUES ('$name','$latitude','$longitude','$peack','$peack_cmd','$cod_payment_limit','$out_of_service_msg')";
            if($conn->query($sql) === TRUE){
                $inserted_id = $conn->insert_id;
                $sql1 = "INSERT INTO login (login_name,username,password,cipher,login_phone_number,address,control,city_id) VALUES ('$admin_name','$user_name','$decrypted','$cipher','$admin_phone','$address','1','$inserted_id')";
                if($conn->query($sql1) === TRUE){
                    $inserted_login_id = $conn->insert_id;

                    $sql2 = "INSERT INTO admin_access_users (admin_access_id,login_id,control,control_name) VALUES (1, $inserted_login_id, 1, 'City'),(4, $inserted_login_id, 1, 'City'),(8, $inserted_login_id, 1, 'City'),(13, $inserted_login_id, 1, 'City'),(14, $inserted_login_id, 1, 'City'),(16, $inserted_login_id, 1, 'City'),(17, $inserted_login_id, 1, 'City'),(18, $inserted_login_id, 1, 'City'),(19, $inserted_login_id, 1, 'City'),(20, $inserted_login_id, 1, 'City'),(21, $inserted_login_id, 1, 'City'),(22, $inserted_login_id, 1, 'City'),(23, $inserted_login_id, 1, 'City'),(24, $inserted_login_id, 1, 'City'),(28, $inserted_login_id, 1, 'City'),(29, $inserted_login_id, 1, 'City'),(30, $inserted_login_id, 1, 'City'),(31, $inserted_login_id, 1, 'City'),(32, $inserted_login_id, 1, 'City'),(33, $inserted_login_id, 1, 'City'),(34, $inserted_login_id, 1, 'City'),(35, $inserted_login_id, 1, 'City'),(36, $inserted_login_id, 1, 'City'),(37, $inserted_login_id, 1, 'City'),(38, $inserted_login_id, 1, 'City'),(39, $inserted_login_id, 1, 'City'),(40, $inserted_login_id, 1, 'City'),(41, $inserted_login_id, 1, 'City'),(42, $inserted_login_id, 1, 'City'),(43, $inserted_login_id, 1, 'City'),(44, $inserted_login_id, 1, 'City'),(45, $inserted_login_id, 1, 'City'),(46, $inserted_login_id, 1, 'City'),(48, $inserted_login_id, 1, 'City'),(64, $inserted_login_id, 1, 'City'),(63, $inserted_login_id, 1, 'City'),(55, $inserted_login_id, 1, 'City'),(51, $inserted_login_id, 1, 'City'),(69, $inserted_login_id, 1, 'City'),(65, $inserted_login_id, 1, 'City'),(112, $inserted_login_id, 1, 'City'),(49, $inserted_login_id, 1, 'City'),(139, $inserted_login_id, 1, 'City'),(50, $inserted_login_id, 1, 'City'),(148, $inserted_login_id, 1, 'City'),(149, $inserted_login_id, 1, 'City'),(150, $inserted_login_id, 1, 'City'),(151, $inserted_login_id, 1, 'City'),(152, $inserted_login_id, 1, 'City'),(153, $inserted_login_id, 1, 'City'),(5, $inserted_login_id, 1, 'City'),(2, $inserted_login_id, 1, 'City'),(62, $inserted_login_id, 1, 'City'),(61, $inserted_login_id, 1, 'City'),(59, $inserted_login_id, 1, 'City'),(60, $inserted_login_id, 1, 'City'),(134, $inserted_login_id, 1, 'City'),(154, $inserted_login_id, 1, 'City'),(161, $inserted_login_id, 1, 'City'),(162, $inserted_login_id, 1, 'City'),(163, $inserted_login_id, 1, 'City'),(164, $inserted_login_id, 1, 'City'),(165, $inserted_login_id, 1, 'City'),(167, $inserted_login_id, 1, 'City'),(169, $inserted_login_id, 1, 'City'),(170, $inserted_login_id, 1, 'City'),(171, $inserted_login_id, 1, 'City'),(172, $inserted_login_id, 1, 'City'),(173, $inserted_login_id, 1, 'City'),(176, $inserted_login_id, 1, 'City'),(177, $inserted_login_id, 1, 'City'),(178, $inserted_login_id, 1, 'City'),(179, $inserted_login_id, 1, 'City'),(180, $inserted_login_id, 1, 'City'),(135, $inserted_login_id, 1, 'City'),(136, $inserted_login_id, 1, 'City'),(137, $inserted_login_id, 1, 'City'),(95, $inserted_login_id, 1, 'City'),(3, $inserted_login_id, 1, 'City')";
                    $conn->query($sql2);

                    $sql3 = "INSERT INTO updated_by (updated_by,date,time,comment,description,control) VALUES ('$name city added by $control_name', '$date', '$time', 'City', 'Add City', '$control_id')";
                    $conn->query($sql3);

                    header('Location: city.php?msg=City added!');
                }else{
                    header("Location: city.php?msg=$sql1!");
                }
            }else{
                header("Location: city.php?msg=$sql!");
            }
        }
    }
    if(isset($_POST['edit'])){
        $city_id = $_POST['city_id'];
        $name = $_POST['name'];
        $latitude = $_POST['latitude'];
        $longitude = $_POST['longitude'];

        $admin_name = $_POST['admin_name'];
        $user_name = $_POST['user_name'];
        $admin_phone = $_POST['admin_phone'];
        $cod_payment_limit = $_POST['cod_payment_limit'];
        $out_of_service_msg = mysqli_real_escape_string($conn,$_POST['out_of_service_msg']);
        $address = mysqli_real_escape_string($conn,$_POST['address']);
        $login_id = $_POST['login_id'];

        $sql = "UPDATE city SET city_name='$name',city_latitude='$latitude',city_longitude='$longitude',cod_payment_limit='$cod_payment_limit',out_of_service_msg='$out_of_service_msg' WHERE city_id='$city_id'";
        if($conn->query($sql) === TRUE){
            $sql1 = "UPDATE login SET login_name='$admin_name',username='$user_name',login_phone_number='$admin_phone',address='$address' WHERE login_id='$login_id'";
            if($conn->query($sql1)==TRUE){
                $sql3 = "INSERT INTO updated_by (updated_by,date,time,comment,description,control) VALUES ('$name city edited by $control_name', '$date', '$time', 'City', 'Edit City', '$control_id')";
                $conn->query($sql3);

                header('Location: city.php?msg=City updated!');
            }
        }
    }
    if(isset($_POST['delete'])){
        $city_id = $_POST['city_id'];

        $sql = "SELECT * FROM city WHERE city_id='$city_id'";
        $result = $conn->query($sql);
        $row = $result->fetch_assoc();

        $city_name = $row['city_name'];

        $sql3 = "INSERT INTO updated_by (updated_by,date,time,comment,description,control) VALUES ('$name city deleted by $control_name', '$date', '$time', 'City', 'Edit City', '$control_id')";
        $conn->query($sql3);

        $sql = "DELETE FROM city WHERE city_id='$city_id'";
        if($conn->query($sql) === TRUE){
            header('Location: city.php?msg=City deleted!');
        }
    }
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1, shrink-to-fit=no">
    <title>City | Moving Bazaar</title>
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
    <link href="plugins/apex/apexcharts.css" rel="stylesheet" type="text/css">
    <link href="assets/css/dashboard/dash_1.css" rel="stylesheet" type="text/css" />
    <link href="assets/css/elements/miscellaneous.css" rel="stylesheet" type="text/css" />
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
                    <div class="col-sm-12">
                        <div class="row mb-4">
                            <div class="col-xl-9 col-md-9 col-sm-9 col-9">
                                <nav class="breadcrumb-two mt-4 mb-4" aria-label="breadcrumb">
                                    <ol class="breadcrumb">
                                        <li class="breadcrumb-item active" aria-current="page"><a>City</a></li>
                                        <li class="breadcrumb-item"><a>City List</a></li>
                                    </ol>
                                </nav>
                            </div>
                            <?php
                                if ((in_array("9", $accessUserArray)) || $control_id == 0){
                            ?>
                                    <div class="col-xl-3 col-md-3 col-sm-3 col-3">
                                        <a class="btn btn-primary float-right mt-4 mb-4" data-toggle="modal" data-target="#cityModal">Add New City</a>
                                        <form method="post">
                                            <div class="modal fade" id="cityModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
                                                <div class="modal-dialog modal-dialog-centered modal-lg" role="document">
                                                    <div class="modal-content">
                                                        <div class="modal-header">
                                                            <h5 class="modal-title" id="exampleModalLabel">Add City</h5>
                                                            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                                                <svg aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-x"><line x1="18" y1="6" x2="6" y2="18"></line><line x1="6" y1="6" x2="18" y2="18"></line></svg>
                                                            </button>
                                                        </div>
                                                        <div class="modal-body">
                                                            <div class="row">
                                                                <div class="col-sm-6">
                                                                    <label for="name" class="col-form-label">City Name</label>
                                                                    <input type="text" name="name" id="name" class="form-control" placeholder="City Name" autocomplete="off" required>
                                                                </div>
                                                                <div class="col-sm-6">
                                                                    <label for="cod_payment_limit" class="col-form-label">COD Limit</label>
                                                                    <input type="number" name="cod_payment_limit" id="cod_payment_limit" class="form-control" placeholder="COD Limit" autocomplete="off" required>
                                                                </div>
                                                            </div>
                                                            <div class="row mb-3">
                                                                <div class="col-sm-6">
                                                                    <label for="latitude" class="col-form-label">Latitude</label>
                                                                    <input type="text" name="latitude" id="latitude" class="form-control" placeholder="Latitude" autocomplete="off" required>
                                                                </div>
                                                                <div class="col-sm-6">
                                                                    <label for="longitude" class="col-form-label">Longitude</label>
                                                                    <input type="text" name="longitude" id="longitude" class="form-control" placeholder="Longitude" autocomplete="off" required>
                                                                </div>
                                                            </div>
                                                            <div class="row mb-3">
                                                                <div class="col-sm-6">
                                                                    <label for="latitude" class="col-form-label">Peak Charge</label>
                                                                    <input type="number" name="Peack" id="peack" class="form-control" placeholder="Peak Charge" autocomplete="off" required>
                                                                </div>
                                                                <div class="col-sm-6">
                                                                    <label for="longitude" class="col-form-label">Comment</label>
                                                                    <input type="text" name="Peack_cmd" id="peack_cmd" class="form-control" placeholder="Peak Charge Comment" autocomplete="off" required>
                                                                </div>
                                                            </div>
                                                            <div class="row">
                                                                <div class="col-sm-6">
                                                                    <label for="name" class="col-form-label">Admin Name</label>
                                                                    <input type="text" name="admin_name" id="name" class="form-control" placeholder="Admin Name" autocomplete="off" required>
                                                                </div>
                                                                <div class="col-sm-6">
                                                                    <label for="name" class="col-form-label">User Name</label>
                                                                    <input type="text" name="user_name" id="user_name" class="form-control" placeholder="User Name" autocomplete="off" onkeyup="checkUsername(this.value)" required>
                                                                    <p id="ErrorMes" class="ErrorMes"></p>
                                                                </div>
                                                                <div class="col-sm-6">
                                                                    <label for="name" class="col-form-label">Password</label>
                                                                    <input type="password" name="password" id="password" class="form-control" placeholder="Password" autocomplete="off" required>
                                                                </div>
                                                                <div class="col-sm-6">
                                                                    <label for="name" class="col-form-label">Re Password</label>
                                                                    <input type="password" name="re_password" id="re_password" class="form-control" placeholder="Re Password" autocomplete="off" required>
                                                                    <p id="PasswordError" class="ErrorMes"></p>
                                                                </div>
                                                                <div class="col-sm-6">
                                                                    <label for="name" class="col-form-label">Phone Number</label>
                                                                    <input type="tel" name="admin_phone" id="phone" class="form-control" placeholder="Phone Number" autocomplete="off" onkeyup="checkPhone(this.value,'')" required>
                                                                    <p id="PhoneErrorMes" class="ErrorMes"></p>
                                                                </div>
                                                                <div class="col-sm-6">
                                                                    <label for="name" class="col-form-label">Address</label>
                                                                    <textarea name="address" id="address" class="form-control" placeholder="Address" required></textarea>
                                                                </div>
                                                            </div>
                                                            <div class="row mb-3">
                                                                <div class="col-sm-6">
                                                                    <label for="out_of_service_msg" class="col-form-label">Out Of Service Msg</label>
                                                                    <input type="text" name="out_of_service_msg" id="out_of_service_msg" class="form-control" placeholder="Out Of Service Msg" autocomplete="off" required>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div class="modal-footer">
                                                            <button class="btn" data-dismiss="modal"><i class="flaticon-cancel-12"></i> Discard</button>
                                                            <button type="submit" name="add" class="btn btn-primary">Add</button>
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
                        <div class="row h-100">
                            <?php
                                if($control_id == 6){
                                    $sql = "SELECT * FROM city WHERE city_id='$login_city_id'";
                                } else{
                                    $sql = "SELECT * FROM city ORDER BY city_name ASC";
                                }
                                $result = $conn->query($sql);
                                $i = 0;
                                while($row = $result->fetch_assoc()){
                                    $city_id = $row['city_id'];
                                    $status = '';
                                    if($row['city_status'] == 1){
                                        $status = 'Checked';
                                    }
                                    $area = $service = 0;

                                    $sql1 = "SELECT * FROM login WHERE city_id='$city_id' AND control='1'";
                                    $result1 = $conn->query($sql1);
                                    $loginTable = $result1->fetch_assoc();

                                    $sql1 = "SELECT * FROM login WHERE city_id='$city_id'";
                                    $result1 = $conn->query($sql1);
                                    while($row1 = $result1->fetch_assoc()){
                                        if($row1['control'] == 5){
                                            $area++;
                                        }
                                    }

                                    $sql1 = "SELECT * FROM service ORDER BY service_name ASC";
                                    $result1 = $conn->query($sql1);
                                    while($row1 = $result1->fetch_assoc()){
                                        $service_id = $row1['service_id'];

                                        $sql2 = "SELECT * FROM service_status WHERE city_id='$city_id' AND service_id='$service_id'";
                                        $result2 = $conn->query($sql2);
                                        if($result2->num_rows == 0){
                                            $service++;
                                        }
                                    }

                                    $today = date('Y-m-d');
                                    $weekStart = date('Y-m-d', strtotime('-6 days'));

                                    $sql1 = "SELECT sum(total_amount) AS total_amount FROM orders WHERE city_id='$city_id' AND order_status=9 AND payment_status=1 AND order_date BETWEEN '$weekStart' AND '$today'";
                                    $result1 = $conn->query($sql1);
                                    $row1 = $result1->fetch_assoc();
                            ?>
                                    <div class="col-sm-4 mt-2">
                                        <div class="statbox widget box box-shadow">
                                            <div class="widget-header">
                                                <div class="row">
                                                    <div class="col-sm-10">
                                                        <h4>
                                                            <a href="view-city.php?city_id=<?php echo $city_id ?>"><?php echo $row['city_name'] ?></a>
                                                            <?php  
                                                                if($control_id == 8){
                                                            ?>
                                                                    <a target="_blank" href="map-city-delivery-partner.php?id=<?php echo $city_id;?>">
                                                                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-map-pin"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"></path><circle cx="12" cy="10" r="3"></circle></svg>
                                                                    </a>
                                                            <?php
                                                                }
                                                            ?>

                                                            <?php
                                                                if ((in_array("10", $accessUserArray)) || $control_id == 0){
                                                            ?>
                                                                <a data-toggle="modal" data-target="#cityModal<?php echo $row['city_id'] ?>">
                                                                    <svg style="width: 28px;height: 28px" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-edit-2 p-1 br-6 mb-1">
                                                                        <path d="M17 3a2.828 2.828 0 1 1 4 4L7.5 20.5 2 22l1.5-5.5L17 3z"></path>
                                                                    </svg>
                                                                </a>
                                                                <form method="post">
                                                                    <div class="modal fade" id="cityModal<?php echo $row['city_id'] ?>" tabindex="-1" role="dialog" aria-labelledby="cityLabel<?php echo $row['city_id'] ?>" aria-hidden="true">
                                                                        <div class="modal-dialog modal-dialog-centered modal-lg" role="document">
                                                                            <div class="modal-content">
                                                                                <div class="modal-header">
                                                                                    <h5 class="modal-title" id="cityLabel<?php echo $row['city_id'] ?>">Edit City</h5>
                                                                                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                                                                        <svg aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-x"><line x1="18" y1="6" x2="6" y2="18"></line><line x1="6" y1="6" x2="18" y2="18"></line></svg>
                                                                                    </button>
                                                                                </div>
                                                                                <div class="modal-body">
                                                                                    <div class="row">
                                                                                        <div class="col-sm-6">
                                                                                            <label for="name" class="col-form-label">City Name</label>
                                                                                            <input type="text" name="name" id="name<?php echo $row['city_id'] ?>" class="form-control" placeholder="City Name" autocomplete="off" value="<?php echo $row['city_name'] ?>">
                                                                                            <input type="hidden" name="city_id" value="<?php echo $row['city_id'] ?>">
                                                                                            <input type="hidden" name="login_id" value="<?php echo $loginTable['login_id'] ?>">
                                                                                        </div>
                                                                                        <div class="col-sm-6">
                                                                                            <label for="cod_payment_limit" class="col-form-label">COD Limit</label>
                                                                                            <input type="number" name="cod_payment_limit" id="cod_payment_limit" class="form-control" placeholder="COD Limit" autocomplete="off" value="<?php echo $row['cod_payment_limit'] ?>" required>
                                                                                        </div>
                                                                                    </div>
                                                                                    <div class="row mb-3">
                                                                                        <div class="col-sm-6">
                                                                                            <label for="latitude" class="col-form-label">Latitude</label>
                                                                                            <input type="text" name="latitude" id="latitude<?php echo $row['city_id'] ?>" class="form-control" placeholder="Latitude" autocomplete="off" value="<?php echo $row['city_latitude'] ?>" onkeypress="return IsAlphaNumeric(event);">
                                                                                        </div>
                                                                                        <div class="col-sm-6">
                                                                                            <label for="longitude" class="col-form-label">Longitude</label>
                                                                                            <input type="text" name="longitude" id="longitude<?php echo $row['city_id'] ?>" class="form-control" placeholder="Longitude" autocomplete="off" value="<?php echo $row['city_longitude'] ?>" onkeypress="return IsAlphaNumeric(event);">
                                                                                        </div>
                                                                                    </div>
                                                                                    <div class="row">
                                                                                        <div class="col-sm-6">
                                                                                            <label for="name" class="col-form-label">Admin Name</label>
                                                                                            <input type="text" name="admin_name" id="name<?php echo $row['city_id'];?>" class="form-control" placeholder="Admin Name" autocomplete="off" value="<?php echo $loginTable['login_name'];?>">
                                                                                        </div>
                                                                                        <div class="col-sm-6">
                                                                                            <label for="name" class="col-form-label">User Name</label>
                                                                                            <input type="text" name="user_name" id="user_name<?php echo $row['city_id'];?>" class="form-control" placeholder="User Name" autocomplete="off" onkeyup="checkUsername(this.value, <?php echo $loginTable['login_id'];?>)" value="<?php echo $loginTable['username'];?>"> 
                                                                                            <p id="ErrorMes<?php echo $loginTable['login_id'];?>" class="ErrorMes"></p>
                                                                                        </div>
                                                                                        <div class="col-sm-6">
                                                                                            <label for="name" class="col-form-label">Phone Number</label>
                                                                                            <input type="text" name="admin_phone" id="phone<?php echo $row['city_id'];?>" class="form-control" placeholder="Phone Number" autocomplete="off" onkeyup="checkPhone(this.value, <?php echo $loginTable['login_id'];?>)" value="<?php echo $loginTable['login_phone_number'];?>" onkeypress="return IsAlphaNumeric(event);">
                                                                                            <p id="PhoneErrorMes<?php echo $loginTable['login_id'];?>" class="ErrorMes"></p>
                                                                                        </div>
                                                                                        <div class="col-sm-6">
                                                                                            <label for="name" class="col-form-label">Address</label>
                                                                                            <textarea name="address" id="address<?php echo $row['city_id'];?>" class="form-control" placeholder="Address"><?php echo $loginTable['address'];?></textarea>
                                                                                        </div>
                                                                                    </div>
                                                                                    <div class="row mb-3">
                                                                                        <div class="col-sm-6">
                                                                                            <label for="out_of_service_msg" class="col-form-label">Out Of Service Msg</label>
                                                                                            <input type="text" name="out_of_service_msg" id="out_of_service_msg<?php echo $row['city_id'];?>" class="form-control" placeholder="Out Of Service Msg" autocomplete="off" value="<?php echo $row['out_of_service_msg'];?>" required>
                                                                                        </div>
                                                                                    </div>
                                                                                </div>
                                                                                <div class="modal-footer">
                                                                                    <button class="btn" data-dismiss="modal"><i class="flaticon-cancel-12"></i> Discard</button>
                                                                                    <button type="submit" name="edit" class="btn btn-primary" onclick="return cityCheck(<?php echo $row['city_id'] ?>)">Save</button>
                                                                                </div>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                </form>
                                                            <?php
                                                                }
                                                            ?>
                                                        </h4>
                                                    </div>
                                                    <?php
                                                        if ((in_array("12", $accessUserArray)) || $control_id == 0){
                                                    ?>
                                                        <div class="col-sm-2" style="margin-top: 10px;">
                                                            <label class="switch s-icons s-outline s-outline-success mt-3 mb-3 ml-2 float-right" style="margin-bottom: 0px !important">
                                                                <input type="checkbox" <?php echo $status ?> id="status<?php echo $city_id ?>" onclick="return cityStatus(<?php echo $city_id ?>)">
                                                                <span class="slider round"></span>
                                                            </label>
                                                        </div>
                                                    <?php
                                                        }
                                                    ?>
                                                </div>
                                            </div>
                                            <div class="widget widget-one">
                                                <div class="row">
                                                    <?php
                                                        if ((in_array("48", $accessUserArray)) || $control_id == 0){
                                                    ?>
                                                            <div class="col-sm-6 text-center">
                                                                <a href="view-city.php?city_id=<?php echo $city_id ?>" class="btn btn-primary mt-3 mb-3 ml-2" style="padding: 5px !important">
                                                                    Zones <span class="badge badge-light ml-2"><?php echo $area ?></span>
                                                                </a>
                                                            </div>
                                                    <?php
                                                        }
                                                    ?>
                                                    <?php
                                                        if ((in_array("51", $accessUserArray)) || $control_id == 0){
                                                    ?>
                                                            <div class="col-sm-6 text-center">
                                                                <a href="city-service.php?city_id=<?php echo $city_id ?>" class="btn btn-primary mt-3 mb-3 ml-2" style="padding: 5px !important">
                                                                    Services <span class="badge badge-light ml-2"><?php echo $service ?></span>
                                                                </a>
                                                            </div>
                                                    <?php
                                                        }
                                                    ?>
                                                </div>
                                                <?php
                                                    if ((in_array("56", $accessUserArray)) || $control_id == 0){
                                                ?>
                                                        <!-- <div class="w-chart">
                                                            <div class="w-chart-section total-visits-content" style="width: 100%">
                                                                <div class="w-detail">
                                                                    <p class="w-title">Total Sales</p>
                                                                    <p class="w-stats">₹ <?php echo number_format($row1['total_amount'], 2) ?></p>
                                                                </div>
                                                                <div class="w-chart-render-one">
                                                                    <div id="<?php echo $city_id ?>" class="totalSales"></div>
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
    <!-- <script src="assets/js/dashboard/dash_1.js"></script> -->
    <script>
        function IsAlphaNumeric(e){
            var specialKeys = new Array();
            specialKeys.push(8);  //Backspace
            specialKeys.push(9);  //Tab
            specialKeys.push(36); //Home
            specialKeys.push(35); //End
            specialKeys.push(37); //Left
            specialKeys.push(39); //Right
            specialKeys.push(46); //Delete

            var keyCode = e.keyCode == 0 ? e.charCode : e.keyCode;
            var ret = ((keyCode >= 48 && keyCode <= 57) || (keyCode == 32 || keyCode == 43) || (specialKeys.indexOf(e.keyCode) != -1 && e.charCode != e.keyCode));
            return ret;
        }
    </script>
</body>
</html>