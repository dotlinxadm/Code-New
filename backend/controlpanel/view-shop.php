<?php
include('include/connection.php');

$pageName = 'Shop Details';
$shopActivation = 'active';
$shopToggle = 'true';

if ($control_id != 0) {
    header("Location: dashboard.php?err=No access to view city");
}

$login_id = $_REQUEST['login_id'];

$sql = "SELECT * FROM login WHERE login_id='$login_id'";
$result = $conn->query($sql);
$login = $result->fetch_assoc();

$sql = "SELECT * FROM shop WHERE login_id='$login_id'";
$result = $conn->query($sql);
$shop = $result->fetch_assoc();

$area_id = $shop['area_id'];
$city_id = $shop['city_id'];
$latitude = $shop['latitude'];
$longitude = $shop['longitude'];

$sql = "SELECT * FROM city WHERE city_id='$city_id'";
$result = $conn->query($sql);
$city = $result->fetch_assoc();

$sql = "SELECT * FROM area WHERE login_id='$area_id'";
$result = $conn->query($sql);
$area = $result->fetch_assoc();

$sql = "SELECT * FROM category WHERE login_id='$login_id'";
$result = $conn->query($sql);
$category = $result->num_rows;

$product = 0;

$sql = "SELECT * FROM product WHERE login_id='$login_id'";
$result = $conn->query($sql);
while ($row = $result->fetch_assoc()) {
    $category_id = $row['category_id'];

    $sql1 = "SELECT * FROM category WHERE category_id=$category_id";
    $result1 = $conn->query($sql1);
    if ($result1->num_rows) {
        $product++;
    }
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1, shrink-to-fit=no">
    <title>Shop Details | Moving Bazaar</title>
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
                    <div class="col-sm-10">
                        <nav class="breadcrumb-two mt-4 mb-4" aria-label="breadcrumb">
                            <ol class="breadcrumb">
                                <li class="breadcrumb-item"><a href="city.php">City</a></li>
                                <li class="breadcrumb-item"><a href="view-city.php?city_id=<?php echo $city['city_id'] ?>"><?php echo $city['city_name'] ?></a></li>
                                <li class="breadcrumb-item"><a href="shop.php?city_id=<?php echo $city['city_id'] ?>&area_id=<?php echo $area['login_id'] ?>"><?php echo $area['area_name'] ?></a></li>
                                <li class="breadcrumb-item active" aria-current="page"><a href="javascript:void(0);"><?php echo $login['login_name'] ?></a></li>
                                <li class="breadcrumb-item" aria-current="page"><a href="javascript:void(0);"><?php echo $login['login_name'] ?> Details</a></li>
                            </ol>
                        </nav>
                    </div>
                </div>
                <div class="row">
                    <div class="col-sm-5">
                        <div class="user-profile layout-spacing">
                            <div class="widget-content widget-content-area">
                                <div class="d-flex justify-content-between">
                                    <h3 class="">Info</h3>
                                </div>
                                <div class="text-center user-info">
                                    <img src="<?php echo $shop['shop_image'] ?>" alt="avatar" style="width: 100px;">
                                    <p class=""><?php echo $login['login_name'] ?></p>
                                </div>
                                <div class="user-info-list">
                                    <div class="">
                                        <ul class="contacts-block list-unstyled p-2">
                                            <li class="contacts-block__item">
                                                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-map-pin" style="margin-right: 0px">
                                                    <path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"></path>
                                                    <circle cx="12" cy="10" r="3"></circle>
                                                </svg>
                                                <?php echo $shop['shop_address']; ?>
                                            </li>
                                            <li class="contacts-block__item">
                                                <a href="tel: <?php echo $login['login_phone_number'] ?>">
                                                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-phone">
                                                        <path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"></path>
                                                    </svg>
                                                    <?php echo $login['login_phone_number'] ?>
                                                </a>
                                            </li>
                                        </ul>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-sm-7">
                        <div class="row layout-top-spacing">
                            <div class="col-xl-3 col-lg-3 col-md-3 col-sm-6 col-6 layout-spacing">
                                <a href="category.php?login_id=<?php echo $login_id; ?>"">
                                    <div class=" widget widget-card-four">
                                    <div class="widget-content">
                                        <div class="w-header">
                                            <div class="w-info">
                                                <h6 class="value">Categories</h6>
                                            </div>
                                        </div>

                                        <div class="w-content">
                                            <div class="w-info">
                                                <p class="value"><?php echo $category; ?> <span></p>
                                            </div>
                                        </div>
                                    </div>
                            </div>
                            </a>
                        </div>

                        <div class="col-xl-3 col-lg-3 col-md-3 col-sm-6 col-6 layout-spacing">
                            <a href="product.php?login_id=<?php echo $login_id; ?>">
                                <div class="widget widget-card-four">
                                    <div class="widget-content">
                                        <div class="w-header">
                                            <div class="w-info">
                                                <h6 class="value">Products</h6>
                                            </div>
                                        </div>

                                        <div class="w-content">
                                            <div class="w-info">
                                                <p class="value"><?php echo $product ?><span></p>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </a>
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