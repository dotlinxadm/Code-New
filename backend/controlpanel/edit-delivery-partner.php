<?php
include('include/connection.php');
include('../api/password.php');

$pageName = 'Delivery Partner';
$deliveryPartnerActivation = 'active';
$deliveryPartnerToggle = 'true';

if ($control_id != 0) {
    header("Location: dashboard.php?err=No access to that page");
}

$delivery_partner_id = $_REQUEST['id'];

$sql1 = "SELECT * FROM delivery_partner WHERE login_id='$delivery_partner_id'";
$result1 = $conn->query($sql1);
$row1 = $result1->fetch_assoc();

$sql1 = "SELECT * FROM login WHERE login_id='$delivery_partner_id'";
$result1 = $conn->query($sql1);
$dpLoginDetails = $result1->fetch_assoc();

if (isset($_POST['add'])) {
    $name = $_POST['name'];
    $city_id = $_POST['city'];
    $area_id = $_POST['area'];
    $phone = $_POST['phone'];
    $address = $_POST['address'];
    $username = mysqli_real_escape_string($conn, $_POST['username']);
    $password = mysqli_real_escape_string($conn, $_POST['password']);

    $responce = json_decode(generatePass($conn, $password));

    if ($responce->status) {
        $decrypted = $responce->password;
        $cipher = $responce->cipher;

        $sql1 = "UPDATE login SET login_name='$name',username='$username',password='$decrypted',cipher='$cipher',login_phone_number='$phone',address='$address',city_id='$city_id',area_id='$area_id' WHERE login_id = '$delivery_partner_id'";
        if ($conn->query($sql1) === TRUE) {
            $inserted_login_id = $conn->insert_id;

            $sql2 = "UPDATE delivery_partner SET city_id='$city_id', area_id='$area_id', delivery_partner_name='$name', delivery_partner_address='$address' WHERE login_id = '$delivery_partner_id'";
            $conn->query($sql2);

            header('Location: delivery-partner.php?msg=Delivery Partner added!');
        } else {
            header("Location: delivery-partner.php?err=Failed!");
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
    <title>Edit Delivery Partner | Moving Bazaar</title>
    <link rel="icon" type="image/x-icon" href="assets/img/favicon.png" />

    <link href="https://fonts.googleapis.com/css?family=Nunito:400,600,700" rel="stylesheet">
    <link href="bootstrap/css/bootstrap.min.css" rel="stylesheet" type="text/css" />
    <link href="assets/css/plugins.css" rel="stylesheet" type="text/css" />
    <link href="assets/css/manual.css" rel="stylesheet" type="text/css" />
    <link href="assets/css/elements/avatar.css" rel="stylesheet" type="text/css" />
    <link href="plugins/notification/snackbar/snackbar.min.css" rel="stylesheet" type="text/css" />

    <link rel="stylesheet" type="text/css" href="assets/css/tables/table-basic.css" />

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
                                        <h4>Edit Delivery Partner <?php echo $city_name; ?></h4>
                                    </div>
                                    <div class="col-xl-2 col-md-2 col-sm-2 col-2">
                                        <h4 style="float: right"><?php echo $service_name; ?></h4>
                                    </div>
                                </div>
                            </div>
                            <div class="widget-content widget-content-area">
                                <form method="post" class="p-4">
                                    <div class="row">
                                        <div class="col-sm-6">
                                            <label for="name">Name</label>
                                            <input type="text" name="name" id="name" class="form-control" placeholder="Delivery Partner Name" autocomplete="off" value="<?php echo $row1['delivery_partner_name']; ?>">
                                        </div>
                                        <div class="col-sm-6">
                                            <label for="name" class="col-form-label">City</label>
                                            <select name="city" id="city" class="form-control" onchange="getArea(this.value)" required>
                                                <option selected disabled>Select City</option>
                                                <?php
                                                $sql = "SELECT * FROM city ORDER BY city_name ASC";
                                                $result = $conn->query($sql);
                                                while ($row = $result->fetch_assoc()) {
                                                    $selected_city = "";
                                                    if ($row['city_id'] == $row1['city_id']) {
                                                        $selected_city = "selected";
                                                    }
                                                ?>
                                                    <option value="<?php echo $row['city_id'] ?>" <?php echo $selected_city; ?>><?php echo $row['city_name'] ?></option>
                                                <?php
                                                }
                                                ?>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="col-sm-6">
                                            <label for="area">Zone</label>
                                            <select name="area" id="area" class="form-control" required>
                                                <option selected disabled>Select Zone</option>
                                                <?php
                                                $sql3 = "SELECT * FROM area";
                                                $result3 = $conn->query($sql3);
                                                while ($row3 = $result3->fetch_assoc()) {
                                                    $area_login_id = $row3['login_id'];
                                                    $selected_area = "";
                                                    $sql4 = "SELECT * FROM login WHERE login_id='$area_login_id'";
                                                    $result4 = $conn->query($sql4);
                                                    $row4 = $result4->fetch_assoc();

                                                    if ($row1['area_id'] == $area_login_id) {
                                                        $selected_area = "selected";
                                                    }

                                                ?>
                                                    <option value="<?php echo $area_login_id; ?>" <?php echo $selected_area; ?>><?php echo $row3['area_name']; ?></option>
                                                <?php
                                                }
                                                ?>
                                            </select>
                                        </div>
                                        <div class="col-sm-6">
                                            <label for="phone" class="col-form-label">Phone Number</label>
                                            <input type="text" name="phone" id="phone" class="form-control" placeholder="Phone Number" autocomplete="off" value="<?php echo $dpLoginDetails['login_phone_number']; ?>">
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="col-sm-6">
                                            <label for="name" class="col-form-label">User Name</label>
                                            <input type="text" name="username" id="username" class="form-control" placeholder="Username" autocomplete="off" value="<?php echo $dpLoginDetails['username']; ?>" onkeyup="checkUsername(this.value)">
                                            <p class="text-center" id="ErrorMes" syle="color: red"></p>
                                        </div>
                                        <div class="col-sm-6">
                                            <label for="password" class="col-form-label">Password</label>
                                            <input type="text" name="password" id="password" class="form-control" placeholder="Password" autocomplete="off" value="<?php echo decryptPass($conn, $dpLoginDetails['password'], $dpLoginDetails['cipher']); ?>">
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="col-sm-12">
                                            <label for="address">Address</label>
                                            <textarea name="address" id="address" class="form-control" placeholder="Address" autocomplete="off"><?php echo $row1['delivery_partner_address']; ?></textarea>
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
        function IsAlphaNumeric(e) {
            var specialKeys = new Array();
            specialKeys.push(8); //Backspace
            specialKeys.push(9); //Tab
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