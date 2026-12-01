<?php
    include('include/connection.php');
    include('../api/password.php');

    $pageName = 'Offers';
    $userDatabase = 'active';
    $userDatabaseToggle = 'true';

    $address_id = $_REQUEST['address_id'];

    $sql = "SELECT user_address.*, user.user_name FROM user_address JOIN user ON user.user_id = user_address.user_id WHERE user_address.user_address_id='$address_id'";
    $result = $conn->query($sql);
    $row = $result->fetch_assoc();

    $user_address_name = $row['user_address_name'];
    $userName = $row['user_name'];

    $apikey = getenv('GOOGLE_MAPS_API_KEY') ?: '';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1, shrink-to-fit=no">
    <title><?php echo $userName ?>'s <?php echo $user_address_name ?> Location | Moving Bazaar</title>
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

    <style>
        #map{
            height: 400px;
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
                <div class="col-lg-12 m-b30">
                    <div class="widget-box">
                        <div class="card-header">
                            <h3> <?php echo $userName ?>'s <?php echo $user_address_name ?> Location</h3>
                        </div>
                        <div class="widget-inner">
                            <div class="row">
                                <div class="col-sm-12">
                                    <div id="map"></div>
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
    <!-- <script src="plugins/notification/snackbar/snackbar.min.js"></script>
    <script src="assets/js/components/notification/custom-snackbar.js"></script> -->
    <script src="plugins/apex/apexcharts.min.js"></script>
    <script>
	function initMap() 
	{
        <?php
            $i = 0;
            $sql3 = "SELECT * FROM user_address WHERE user_address_id='$address_id'";
            $result3 = $conn->query($sql3);
            while($row3= $result3->fetch_assoc()){
        ?>
                var del<?php echo $i ?> = {
                    lat: <?php echo $row3["user_address_latitude"] ?>,
                    lng: <?php echo $row3["user_address_longitude"] ?>
                };
        <?php
                $i++;
            }
        ?>
            var map = new google.maps.Map(
            document.getElementById('map'), {
                zoom: 18,
                center: del0
            });
        <?php
            $i = 0;
            $sql3 = "SELECT * FROM user_address WHERE user_address_id='$address_id'";
            $result3 = $conn->query($sql3);
            while($row3= $result3->fetch_assoc()){
        ?>
                var marker<?php echo $i ?> = new google.maps.Marker({
                    position: del<?php echo $i ?>,	
                    icon: "Images/map_vehicle.png",
                    label: "<?php echo $row3["user_address_name"] ?>",
                    map: map
                });
        <?php
                $i++;
            }
        ?>
    }
</script>
<script async defer src="https://maps.googleapis.com/maps/api/js?key=<?php echo $apikey ?>&callback=initMap"></script>

</body>
</html>