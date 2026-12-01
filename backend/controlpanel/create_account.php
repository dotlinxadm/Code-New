<?php
    include('include/connection.php');
    include('../api/password.php');

    $pageName = 'Create Account';
    $createaccountActivation = 'active';
    $createaccountToggle = 'true';

    // $sql4 = "SELECT * FROM admin_access_users WHERE login_id='$login_id' AND (admin_access_id=78 OR admin_access_id=79 OR admin_access_id=80 OR admin_access_id=81 OR admin_access_id=82)";
    // $result4 = $conn->query($sql4);
    // $totalCount = $result4->num_rows;
    // $accessUserArray = [];
    // if($totalCount || $control_id == 0){
    //     while($accessUserTable = $result4->fetch_assoc()){
    //         array_push($accessUserArray, $accessUserTable['admin_access_id']);
    //     }
    // }

	if ((!in_array("78", $accessUserArray)) && $control_id != 0){
        header("Location: dashboard.php?err=No access to view that page");
    }

    if(isset($_POST['add'])){

        $username = $_POST['username'];
        $password = $_POST['password'];
        $city = $_POST['city'];
        $role = $_POST['role'];

        $responce = json_decode(generatePass($conn,$password));
        $decrypted = $responce->password;
        $cipher = $responce->cipher;

        $sql = "SELECT * FROM login WHERE username='$username'";
        $result = $conn->query($sql);
        if(!$result->num_rows){
            $sql = "INSERT INTO login (username,password,cipher,city_id,control,login_status) VALUES ('$username','$decrypted','$cipher','$city','$role',1)";
            if($conn->query($sql)==TRUE){
                $login_id = $conn->insert_id;
    
                switch ($role) {
                    case '6': // Shop Management
                        $sql2 = "INSERT INTO admin_access_users (admin_access_id,login_id,control,control_name) VALUES (9, $login_id, $role, 'Shop Management'),(10, $login_id, $role, 'Shop Management'),(12, $login_id, $role, 'Shop Management'),(13, $login_id, $role, 'Shop Management'),(14, $login_id, $role, 'Shop Management'),(16, $login_id, $role, 'Shop Management'),(17, $login_id, $role, 'Shop Management'),(18, $login_id, $role, 'Shop Management'),(19, $login_id, $role, 'Shop Management'),(20, $login_id, $role, 'Shop Management'),(21, $login_id, $role, 'Shop Management'),(22, $login_id, $role, 'Shop Management'),(23, $login_id, $role, 'Shop Management'),(24, $login_id, $role, 'Shop Management'),(28, $login_id, $role, 'Shop Management'),(29, $login_id, $role, 'Shop Management'),(30, $login_id, $role, 'Shop Management'),(31, $login_id, $role, 'Shop Management'),(32, $login_id, $role, 'Shop Management'),(33, $login_id, $role, 'Shop Management'),(34, $login_id, $role, 'Shop Management'),(35, $login_id, $role, 'Shop Management'),(36, $login_id, $role, 'Shop Management'),(37, $login_id, $role, 'Shop Management'),(38, $login_id, $role, 'Shop Management'),(39, $login_id, $role, 'Shop Management'),(40, $login_id, $role, 'Shop Management'),(41, $login_id, $role, 'Shop Management'),(42, $login_id, $role, 'Shop Management'),(43, $login_id, $role, 'Shop Management'),(44, $login_id, $role, 'Shop Management'),(45, $login_id, $role, 'Shop Management'),(46, $login_id, $role, 'Shop Management'),(47, $login_id, $role, 'Shop Management'),(48, $login_id, $role, 'Shop Management'),(49, $login_id, $role, 'Shop Management'),(51, $login_id, $role, 'Shop Management'),(55, $login_id, $role, 'Shop Management')";
                        break;
                    case '7': // Order Management
                        $sql2 = "INSERT INTO admin_access_users (admin_access_id,login_id,control,control_name) VALUES (1, $login_id, $role, 'Order Management'),(2, $login_id, $role, 'Order Management'),(3, $login_id, $role, 'Order Management'),(4, $login_id, $role, 'Order Management'),(5, $login_id, $role, 'Order Management'),(6, $login_id, $role, 'Order Management'),(7, $login_id, $role, 'Order Management'),(8, $login_id, $role, 'Order Management'),(147, $login_id, $role, 'Order Management'),(148, $login_id, $role, 'Order Management'),(149, $login_id, $role, 'Order Management'),(150, $login_id, $role, 'Order Management'),(151, $login_id, $role, 'Order Management'),(152, $login_id, $role, 'Order Management'),(167, $login_id, $role, 'Order Management'),(169, $login_id, $role, 'Order Management'),(170, $login_id, $role, 'Order Management'),(171, $login_id, $role, 'Order Management'),(172, $login_id, $role, 'Order Management'),(173, $login_id, $role, 'Order Management'),(175, $login_id, $role, 'Order Management')";
                        break;
                    case '8': // Delivery Management
                        $sql2 = "INSERT INTO admin_access_users (admin_access_id,login_id,control,control_name) VALUES (1, $login_id, $role, 'Delivery Management'),(2, $login_id, $role, 'Delivery Management'),(3, $login_id, $role, 'Delivery Management'),(4, $login_id, $role, 'Delivery Management'),(5, $login_id, $role, 'Delivery Management'),(8, $login_id, $role, 'Delivery Management'),(9, $login_id, $role, 'Delivery Management'),(10, $login_id, $role, 'Delivery Management'),(12, $login_id, $role, 'Delivery Management'),(13, $login_id, $role, 'Delivery Management'),(14, $login_id, $role, 'Delivery Management'),(16, $login_id, $role, 'Delivery Management'),(17, $login_id, $role, 'Delivery Management'),(18, $login_id, $role, 'Delivery Management'),(185, $login_id, $role, 'Delivery Management'),(47, $login_id, $role, 'Delivery Management'),(48, $login_id, $role, 'Delivery Management'),(51, $login_id, $role, 'Delivery Management'),(55, $login_id, $role, 'Delivery Management'),(147, $login_id, $role, 'Delivery Management'),(148, $login_id, $role, 'Delivery Management'),(149, $login_id, $role, 'Delivery Management'),(150, $login_id, $role, 'Delivery Management'),(151, $login_id, $role, 'Delivery Management'),(152, $login_id, $role, 'Delivery Management'),(167, $login_id, $role, 'Delivery Management'),(169, $login_id, $role, 'Delivery Management'),(170, $login_id, $role, 'Delivery Management'),(171, $login_id, $role, 'Delivery Management'),(172, $login_id, $role, 'Delivery Management'),(173, $login_id, $role, 'Delivery Management'),(175, $login_id, $role, 'Delivery Management'),(161, $login_id, $role, 'Delivery Management'),(162, $login_id, $role, 'Delivery Management'),(163, $login_id, $role, 'Delivery Management'),(164, $login_id, $role, 'Delivery Management'),(165, $login_id, $role, 'Delivery Management'),(180, $login_id, $role, 'Delivery Management'),(182, $login_id, $role, 'Delivery Management')";
                        break;
                    case '10': // Account Management
                        $sql2 = "INSERT INTO admin_access_users (admin_access_id,login_id,control,control_name) VALUES (1, $login_id, $role, 'Account Management'),(2, $login_id, $role, 'Account Management'),(3, $login_id, $role, 'Account Management'),(4, $login_id, $role, 'Account Management'),(5, $login_id, $role, 'Account Management'),(8, $login_id, $role, 'Account Management'),(147, $login_id, $role, 'Account Management'),(148, $login_id, $role, 'Account Management'),(149, $login_id, $role, 'Account Management'),(150, $login_id, $role, 'Account Management'),(151, $login_id, $role, 'Account Management'),(152, $login_id, $role, 'Account Management'),(167, $login_id, $role, 'Account Management'),(169, $login_id, $role, 'Account Management'),(170, $login_id, $role, 'Account Management'),(171, $login_id, $role, 'Account Management'),(172, $login_id, $role, 'Account Management'),(173, $login_id, $role, 'Account Management'),(94, $login_id, $role, 'Account Management')";
                        break;
                }
                $conn->query($sql2);
    
                header('Location: create_account.php?msg=Account added!');
            }else{
                header('Location: create_account.php?msg=Account added Failed!');
            }
        } else{
            header('Location: create_account.php?err=Username already exists!');
        }
    }

    if(isset($_POST['edit'])){

        $username = $_POST['username'];
        $role = $_POST['role'];
        $city = $_POST['city'];
        $id = $_POST['id'];

        $sql = "UPDATE login SET username='$username',city_id='$city',control='$role' WHERE login_id='$id'";
        if($conn->query($sql)==TRUE){
            header('Location: create_account.php?msg=Account updated!');
        }else{
            header('Location: create_account.php?msg=Account updation failed!');
        }
    }

    if(isset($_POST['delete'])){
        $id = $_POST['id'];

        $sql = "DELETE from login WHERE login_id='$id'";
        if($conn->query($sql)==TRUE){
            header('Location: create_account.php?msg=Account deleted!');
        }else{
            header('Location: create_account.php?msg=Account deletion failed!');
        }
    }
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1, shrink-to-fit=no">
    <title> Create Account | Moving Bazaar</title>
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
                                        <h4>Create Account</h4>
                                    </div>
                                    <?php
                                        if ((in_array("79", $accessUserArray)) || $control_id == 0){
                                    ?>
                                            <div class="col-xl-2 col-md-2 col-sm-2 col-2">
                                                <a class="btn btn-primary float-right mt-2" data-toggle="modal" data-target="#cityModal">Add New</a>
                                                <form method="post">
                                                    <div class="modal fade" id="cityModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
                                                        <div class="modal-dialog modal-dialog-centered modal-lg" role="document">
                                                            <div class="modal-content">
                                                                <div class="modal-header">
                                                                    <h5 class="modal-title" id="exampleModalLabel">Add Account</h5>
                                                                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                                                        <svg aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-x"><line x1="18" y1="6" x2="6" y2="18"></line><line x1="6" y1="6" x2="18" y2="18"></line></svg>
                                                                    </button>
                                                                </div>
                                                                <div class="modal-body">
                                                                    <div class="row">
                                                                        <div class="col-sm-6">
                                                                            <label for="username" class="col-form-label">Username</label>
                                                                            <input type="text" name="username" id="username" class="form-control" placeholder="Username" autocomplete="off" required>
                                                                        </div>
                                                                        <div class="col-sm-6">
                                                                            <label for="password" class="col-form-label">Password</label>
                                                                            <input type="password" name="password" id="password" class="form-control" placeholder="Password" autocomplete="off" required>
                                                                        </div>
                                                                        <div class="col-sm-6">
                                                                            <label for="city" class="col-form-label">City</label>
                                                                            <select class="form-control" name="city" id="city" required>
                                                                                <option selected value disabled>Select City</option>
                                                                                <?php
                                                                                    $sql = "SELECT * FROM city ORDER BY city_name ASC";
                                                                                    $result = $conn->query($sql);
                                                                                    while($row = $result->fetch_assoc()){
                                                                                ?>
                                                                                        <option value="<?php echo $row['city_id'] ?>"><?php echo $row['city_name'] ?></option>
                                                                                <?php
                                                                                    }
                                                                                ?>
                                                                            </select>
                                                                        </div>
                                                                        <div class="col-sm-6">
                                                                            <label for="name" class="col-form-label">Role</label>
                                                                            <select name="role" id="role" class="form-control" required>
                                                                                <option value="6">Shop Management</option>
                                                                                <option value="7">Order Management</option>
                                                                                <option value="8">Delivery Management</option>
                                                                                <option value="10">Account Management</option>
                                                                            </select>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                                <div class="modal-footer">
                                                                    <button class="btn" data-dismiss="modal"><i class="flaticon-cancel-12"></i> Discard</button>
                                                                    <input type="submit" name="add" class="btn btn-primary" value="Add" />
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
                            </div>
                            <div class="widget-content widget-content-area">
                                <table id="zero-config" class="table dt-table-hover" style="width:100%">
                                    <thead>
                                        <tr>
                                            <th>#</th>
                                            <th>Username</th>
                                            <th>City</th>
                                            <th>Control</th>
                                            <?php
                                                if (in_array("80", $accessUserArray) || in_array("81", $accessUserArray) || in_array("82", $accessUserArray) || $control_id == 0){
                                            ?>
                                                    <th class="no-content">Actions</th>
                                            <?php
                                                }
                                            ?>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php
                                            $sql = "SELECT * FROM login WHERE control=6 OR control=7 OR control=8 OR control=10";
                                            $result = $conn->query($sql);
                                            $i=1;
                                            while($row = $result->fetch_assoc()){
                                                $control = $row['control'];
                                                $city_id = $row['city_id'];

                                                $shop_selected = $order_selected = $delivery_selected = '';
                                                if($control == 6){
                                                    $shop_selected = 'selected';
                                                    $control_name = 'Shop Management';
                                                } else{
                                                    if($control == 7){
                                                        $order_selected = 'selected';
                                                        $control_name = 'Order Management';
                                                    } else{
                                                        if($control == 8){
                                                            $delivery_selected = 'selected';
                                                            $control_name = 'Delivery Management';
                                                        } else{
                                                            if($control == 10){
                                                                $account_selected = 'selected';
                                                                $control_name = 'Account Management';
                                                            }
                                                        }
                                                    }
                                                }

                                                $sql1 = "SELECT * FROM city WHERE city_id='$city_id'";
                                                $result1 = $conn->query($sql1);
                                                $row1 = $result1->fetch_assoc();
                                        ?>
                                                <tr>
                                                    <td><?php echo $i++ ?></td>
                                                    <td><?php echo $row['username'] ?></td>
                                                    <td><?php echo $row1['city_name'] ?></td>
                                                    <td><?php echo $control_name ?></td>
                                                    <?php
                                                        if (in_array("80", $accessUserArray) || in_array("81", $accessUserArray) || in_array("82", $accessUserArray) || $control_id == 0){
                                                    ?>
                                                            <td>
                                                                <ul class="table-controls">
                                                                    <?php
                                                                        if (in_array("80", $accessUserArray) || $control_id == 0){
                                                                    ?>
                                                                            <li>
                                                                                <a data-toggle="modal" data-target="#cityModal<?php echo $row['login_id'] ?>">
                                                                                    <svg style="width: 28px;height: 28px" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-edit-2 p-1 br-6 mb-1">
                                                                                        <path d="M17 3a2.828 2.828 0 1 1 4 4L7.5 20.5 2 22l1.5-5.5L17 3z"></path>
                                                                                    </svg>
                                                                                </a>
                                                                                <form method="post">
                                                                                    <div class="modal fade" id="cityModal<?php echo $row['login_id'] ?>" tabindex="-1" role="dialog" aria-labelledby="cityLabel<?php echo $row['login_id'] ?>" aria-hidden="true">
                                                                                        <div class="modal-dialog modal-dialog-centered modal-lg" role="document">
                                                                                            <div class="modal-content">
                                                                                                <div class="modal-header">
                                                                                                    <h5 class="modal-title" id="cityLabel<?php echo $row['login_id'] ?>">Edit Account</h5>
                                                                                                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                                                                                        <svg aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-x"><line x1="18" y1="6" x2="6" y2="18"></line><line x1="6" y1="6" x2="18" y2="18"></line></svg>
                                                                                                    </button>
                                                                                                </div>
                                                                                                <div class="modal-body">
                                                                                                    <div class="row">
                                                                                                        <div class="col-sm-6">
                                                                                                            <label for="name" class="col-form-label">Username</label>
                                                                                                            <input type="text" name="username" id="username<?php echo $row['login_id'] ?>" class="form-control" placeholder="Username" autocomplete="off" value="<?php echo $row['username'] ?>">
                                                                                                            <input type="hidden" name="id" value="<?php echo $row['login_id'] ?>">
                                                                                                        </div>
                                                                                                        <div class="col-sm-6">
                                                                                                            <label for="city" class="col-form-label">City</label>
                                                                                                            <select class="form-control" name="city" id="city" required>
                                                                                                                <option selected value disabled>Select City</option>
                                                                                                                <?php
                                                                                                                    $sql1 = "SELECT * FROM city ORDER BY city_name ASC";
                                                                                                                    $result1 = $conn->query($sql1);
                                                                                                                    while($row1 = $result1->fetch_assoc()){
                                                                                                                        $citySelected = '';
                                                                                                                        if($row['city_id'] == $row1['city_id']){
                                                                                                                            $citySelected = 'selected';
                                                                                                                        }
                                                                                                                ?>
                                                                                                                        <option value="<?php echo $row1['city_id'] ?>" <?php echo $citySelected ?>><?php echo $row1['city_name'] ?></option>
                                                                                                                <?php
                                                                                                                    }
                                                                                                                ?>
                                                                                                            </select>
                                                                                                        </div>
                                                                                                        <div class="col-sm-12">
                                                                                                            <label for="name" class="col-form-label">Select Role</label>
                                                                                                            <select name="role" id="role" class="form-control">
                                                                                                                <option <?php echo $shop_selected ?> value="6">Shop Management</option>
                                                                                                                <option <?php echo $order_selected ?> value="7">Order Management</option>
                                                                                                                <option <?php echo $delivery_selected ?> value="8">Delivery Management</option>
                                                                                                                <option <?php echo $account_selected ?> value="10">Account Management</option>
                                                                                                            </select>
                                                                                                        </div>
                                                                                                    </div>
                                                                                                </div>
                                                                                                <div class="modal-footer">
                                                                                                    <button class="btn" data-dismiss="modal"><i class="flaticon-cancel-12"></i> Discard</button>
                                                                                                    <button type="submit" name="edit" class="btn btn-primary">Save</button>
                                                                                                </div>
                                                                                            </div>
                                                                                        </div>
                                                                                    </div>
                                                                                </form>
                                                                            </li>
                                                                    <?php
                                                                        }
                                                                    ?>
                                                                    <?php
                                                                        if (in_array("81", $accessUserArray) || $control_id == 0){
                                                                    ?>
                                                                            <li>
                                                                                <a data-toggle="modal" data-target="#cityDeleteModal<?php echo $row['login_id'] ?>">
                                                                                    <svg style="width: 28px;height: 28px" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-trash p-1 br-6 mb-1">
                                                                                        <polyline points="3 6 5 6 21 6"></polyline>
                                                                                        <path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"></path>
                                                                                    </svg>
                                                                                </a>
                                                                                <form method="post">
                                                                                    <div class="modal fade" id="cityDeleteModal<?php echo $row['login_id'] ?>" tabindex="-1" role="dialog" aria-labelledby="cityDeleteLabel<?php echo $row['login_id'] ?>" aria-hidden="true">
                                                                                        <div class="modal-dialog modal-dialog-centered" role="document">
                                                                                            <div class="modal-content">
                                                                                                <div class="modal-header">
                                                                                                    <h5 class="modal-title" id="cityDeleteLabel<?php echo $row['login_id'] ?>">Delete Account</h5>
                                                                                                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                                                                                        <svg aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-x"><line x1="18" y1="6" x2="6" y2="18"></line><line x1="6" y1="6" x2="18" y2="18"></line></svg>
                                                                                                    </button>
                                                                                                </div>
                                                                                                <div class="modal-body">
                                                                                                    <p class="text-center">Are you sure to delete <?php echo $row['username'] ?> Account!</p>
                                                                                                    <input type="hidden" name="id" value="<?php echo $row['login_id'] ?>">
                                                                                                </div>
                                                                                                <div class="modal-footer">
                                                                                                    <button class="btn" data-dismiss="modal"><i class="flaticon-cancel-12"></i> Discard</button>
                                                                                                    <button type="submit" name="delete" class="btn btn-primary">Delete</button>
                                                                                                </div>
                                                                                            </div>
                                                                                        </div>
                                                                                    </div>
                                                                                </form>
                                                                            </li>
                                                                    <?php
                                                                        }
                                                                    ?>
                                                                    <?php
                                                                        if (in_array("82", $accessUserArray) || $control_id == 0){
                                                                    ?>
                                                                            <li>
                                                                                <a data-toggle="modal" data-target="#changepassword<?php echo $row['login_id'] ?>">
                                                                                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-unlock">
                                                                                        <rect x="3" y="11" width="18" height="11" rx="2" ry="2"></rect>
                                                                                        <path d="M7 11V7a5 5 0 0 1 9.9-1"></path>
                                                                                    </svg>
                                                                                </a>
                                                                                <div class="modal fade" id="changepassword<?php echo $row['login_id'] ?>" tabindex="-1" role="dialog" aria-labelledby="changepasswordLabel<?php echo $row['login_id'] ?>" aria-hidden="true">
                                                                                    <div class="modal-dialog modal-dialog-centered" role="document">
                                                                                        <div class="modal-content">
                                                                                            <div class="modal-header">
                                                                                                <h5 class="modal-title" id="changepasswordLabel<?php echo $row['login_id'] ?>">Change Password</h5>
                                                                                                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                                                                                    <svg aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-x">
                                                                                                        <line x1="18" y1="6" x2="6" y2="18"></line>
                                                                                                        <line x1="6" y1="6" x2="18" y2="18"></line>
                                                                                                    </svg>
                                                                                                </button>
                                                                                            </div>
                                                                                            <div class="modal-body">
                                                                                                <div class="row">
                                                                                                    <div class="col-sm-6">
                                                                                                        <label for="name" class="col-form-label">Password</label>
                                                                                                        <input type="password" name="password" id="password<?php echo $row['login_id']; ?>" class="form-control" placeholder="Password" autocomplete="off" onkeyup="check(<?php echo $row['login_id']; ?>)">
                                                                                                    </div>
                                                                                                    <div class="col-sm-6">
                                                                                                        <label for="name" class="col-form-label">Re Password</label>
                                                                                                        <input type="password" name="re_password" id="re_password<?php echo $row['login_id']; ?>" class="form-control" placeholder="Re Password" autocomplete="off" onkeyup="check(<?php echo $row['login_id']; ?>)">
                                                                                                        <span id='message<?php echo $row['login_id']; ?>'></span>
                                                                                                        <p id="PasswordError<?php echo $row['login_id']; ?>" class="ErrorMes"></p>
                                                                                                    </div>
                                                                                                </div>
                                                                                                <div class="row">
                                                                                                    <div class="col-sm-12">
                                                                                                        <p id="ErroMsg<?php echo $row['login_id']; ?>" class="ErrorMes text-center"></p>
                                                                                                    </div>
                                                                                                </div>
                                                                                            </div>
                                                                                            <div class="modal-footer">
                                                                                                <button class="btn" data-dismiss="modal"><i class="flaticon-cancel-12"></i> Discard</button>
                                                                                                <button name="changepassword" class="btn btn-primary" onclick="checkAccountPassword(<?php echo $row['login_id'] ?>)">Save</button>
                                                                                            </div>
                                                                                        </div>
                                                                                    </div>
                                                                                </div>
                                                                            </li>
                                                                    <?php
                                                                        }
                                                                    ?>
                                                                </ul>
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
            "lengthMenu": [7, 10, 20, 50],
            "pageLength": 7 
        });
    </script>
    <script>
        var check = function(id) {
            if (document.getElementById('password' + id).value == document.getElementById('re_password' + id).value) {
                document.getElementById('message' + id).style.color = 'green';
                document.getElementById('message' + id).innerHTML = 'Password Match';
            } else {
                document.getElementById('message' + id).style.color = 'red';
                document.getElementById('message' + id).innerHTML = 'Password Mismatch';
            }
        }
    </script>
</body>
</html>