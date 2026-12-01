<?php
    include('include/connection.php');
    include('../api/password.php');

    $pageName = 'Delivery Partner';
    $deliveryPartnerActivation = 'active';
    $deliveryPartnerToggle = 'true';

    if ((!in_array("59", $accessUserArray)) && $control_id != 0){
        header("Location: dashboard.php?err=No access to that page");
    }

    $delivery_partner_id = $_REQUEST['id'];

    $sql1 = "SELECT * FROM delivery_partner WHERE login_id='$delivery_partner_id'";
    $result1 = $conn->query($sql1);
    $row1 = $result1->fetch_assoc();

    if(isset($_POST['add']))
    {
        $name = $_POST['name'];
        $email = $_POST['email'];
        $gender = $_POST['gender'];
        $dob = $_POST['dob'];
        $phone = $_POST['phone'];
        $gb = $_POST['gb'];
        $bike_name = $_POST['bike_name'];
        $vehicle_number = $_POST['vehicle_number'];
        $address = mysqli_real_escape_string($conn, $_POST['address']);

        $sql = "UPDATE delivery_partner SET delivery_partner_name='$name',delivery_partner_email='$email',delivery_partner_gender='$gender',delivery_partner_date_of_birth='$dob',delivery_partner_alternate_mobile='$phone',delivery_partner_blood_group='$gb',delivery_partner_vehicle_name='$bike_name',delivery_partner_vehicle_number='$vehicle_number',delivery_partner_address='$address' WHERE login_id='$delivery_partner_id'";
        if($conn->query($sql)===TRUE)
        {
            header("Location: delivery-partner.php?msg=Updated!");
        }else{
            header("Location: delivery-partner.php?msg=$sql");
        }
    }
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1, shrink-to-fit=no">
    <title>Edit Delivery Partner | Moving Bazaar</title>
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
                                        <h4>Edit Delivery Partner <?php echo $city_name;?></h4>
                                    </div>
                                    <div class="col-xl-2 col-md-2 col-sm-2 col-2">
                                        <h4 style="float: right"><?php echo $service_name;?></h4>
                                    </div>
                                </div>
                            </div>
                            <div class="widget-content widget-content-area">
                                <form method="post" class="p-4">
                                    <div class="row">
                                        <div class="col-sm-6">
                                            <label for="name">Name</label>
                                            <input type="text" name="name" id="name" class="form-control" placeholder="Delivery Partner Name" autocomplete="off" value="<?php echo $row1['delivery_partner_name'];?>">
                                        </div>
                                        <div class="col-sm-6">
                                            <label for="email">E-Mail</label>
                                            <input type="text" name="email" id="email" class="form-control" placeholder="Delivery Partner Email" autocomplete="off" value="<?php echo $row1['delivery_partner_email'];?>">
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="col-sm-6">
                                            <label for="gender">Gender</label>
                                            <select name="gender" id="gender" class="form-control">
                                                <option selected value disabled>Select Gender</option>
                                                <?php
                                                    if($row1['delivery_partner_gender'] == "Male")
                                                    {
                                                        $male = "selected";
                                                    }else{
                                                        $female = "selected";
                                                    }
                                                ?>
                                                <option value="Male" <?php echo $male;?>>Male</option>
                                                <option value="Female" <?php echo $female;?>>Female</option>
                                            </select>
                                        </div>
                                        <div class="col-sm-6">
                                            <label for="dob">Date of birth</label>
                                            <input type="date" name="dob" id="dob" class="form-control" placeholder="Date of birth" autocomplete="off" value="<?php echo $row1['delivery_partner_date_of_birth'];?>">
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="col-sm-6">
                                            <label for="phone">Phone Number</label>
                                            <input type="text" name="phone" id="phone" class="form-control" placeholder="Phone Number" autocomplete="off" value="<?php echo $row1['delivery_partner_alternate_mobile'];?>" onkeypress="return IsAlphaNumeric(event);">
                                        </div>
                                        <div class="col-sm-6">
                                            <label for="bg">Blood Group</label>
                                            <input type="text" name="gb" id="bg" class="form-control" placeholder="Blood Group" autocomplete="off" value="<?php echo $row1['delivery_partner_blood_group'];?>">
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="col-sm-6">
                                            <label for="bike_name">Manufactuer Name</label>
                                            <input type="text" name="bike_name" id="bike_name" class="form-control" placeholder="Manufacturer Name" autocomplete="off" value="<?php echo $row1['delivery_partner_vehicle_name'];?>">
                                        </div>
                                        <div class="col-sm-6">
                                            <label for="vehicle">Vehicle Number</label>
                                            <input type="text" name="vehicle_number" id="vehicle_number" class="form-control" placeholder="Vehicle Number" autocomplete="off" value="<?php echo $row1['delivery_partner_vehicle_number'];?>">
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="col-sm-12">
                                            <label for="address">Address</label>
                                            <textarea name="address" id="address" class="form-control" placeholder="Address" autocomplete="off"><?php echo $row1['delivery_partner_address'];?></textarea>
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="col-sm-12 text-center">
                                            <label id="Error" style="color: red"></label>
                                        </div>
                                        <div class="col-sm-12">
                                            <input type="submit" name="add" value="Update" class="btn btn-primary float-right">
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
    <script src="plugins/bootstrap-select/bootstrap-select.min.js"></script>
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