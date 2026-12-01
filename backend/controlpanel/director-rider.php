<?php
    include('include/connection.php');

    $pageName = 'Riders';
    $riderActivation = 'active';
    $riderToggle = 'true';

    $area_id = 0;

    $area_name = "";

    if(!empty($_REQUEST['zone'])){
        $area_id = mysqli_real_escape_string($conn, $_REQUEST['zone']);
    }

    $output = $deliveryPartner = array();

    $city_id = 1;

    $sql = "SELECT
                delivery_partner.login_id,
                delivery_partner.delivery_partner_name,
                delivery_partner.delivery_partner_latitude,
                delivery_partner.delivery_partner_longitude,
                delivery_partner.delivery_partner_online_status,
                (
                    SELECT
                        area.area_name
                    FROM
                        area
                    ORDER BY
                    (
                        3959
                            *
                        acos(
                            cos(
                                radians(area.area_latitude)
                            )
                                *
                            cos(
                                radians(delivery_partner.delivery_partner_latitude)
                            )
                                *
                            cos(
                                radians(delivery_partner.delivery_partner_longitude)
                                    -
                                radians(area.area_longitude)
                            )
                                +
                            sin(
                                radians(area.area_latitude)
                            )
                                *
                            sin(
                                radians(delivery_partner.delivery_partner_latitude)
                            )
                        )
                    ) ASC
                    LIMIT 1
                ) AS area_name,
                (
                    SELECT
                        area.login_id
                    FROM
                        area
                    ORDER BY
                    (
                        3959
                            *
                        acos(
                            cos(
                                radians(area.area_latitude)
                            )
                                *
                            cos(
                                radians(delivery_partner.delivery_partner_latitude)
                            )
                                *
                            cos(
                                radians(delivery_partner.delivery_partner_longitude)
                                    -
                                radians(area.area_longitude)
                            )
                                +
                            sin(
                                radians(area.area_latitude)
                            )
                                *
                            sin(
                                radians(delivery_partner.delivery_partner_latitude)
                            )
                        )
                    ) ASC
                    LIMIT 1
                ) AS area_login_id
            FROM
                delivery_partner
            WHERE
                delivery_partner.city_id=$city_id
                    AND
                delivery_partner.delivery_partner_latitude != ''
                    AND
                delivery_partner.delivery_partner_latitude IS NOT NULL
    ";

    $availabilityCount = 0;

    $outputA = array();

    $result = $conn->query($sql);
    while($row = $result->fetch_assoc()){
        $newArray = array();

        $newArray['id'] = $row['login_id'];
        $newArray['name'] = $row['delivery_partner_name'];
        $newArray['latitude'] = floatval($row['delivery_partner_latitude']);
        $newArray['longitude'] = floatval($row['delivery_partner_longitude']);
        $newArray['area_name'] = $row['area_name'];

        if($area_id){
            if($row['area_login_id'] == $area_id){
                if($row['delivery_partner_online_status']){
                    $newArray['availability'] = true;
                    $availabilityCount++;
                } else{
                    $newArray['availability'] = false;
                }

                $area_name = $row['area_name'];

                array_push($deliveryPartner, $newArray);
            }
        } else{
            if($row['delivery_partner_online_status']){
                $newArray['availability'] = true;
                $availabilityCount++;
            } else{
                $newArray['availability'] = false;
            }

            array_push($deliveryPartner, $newArray);
        }
    }

    $output['total'] = count($deliveryPartner);
    $output['deliveryPartner'] = $deliveryPartner;
    $output['availabilityCount'] = $availabilityCount;

    if(count($deliveryPartner)){
        $output['status'] = true;
    } else{
        $output['status'] = false;
    }

    $pageTitle = "All Zone Riders";

    if($area_id){
        $pageTitle = ucfirst(strtolower($area_name)) . " Zone Riders";
    }
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1, shrink-to-fit=no">
    <title>Riders | Moving Bazaar</title>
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
    <link href="plugins/leaflet/leaflet.css" rel="stylesheet" type="text/css" />

    <style>
        .hide{
            display: none;
        }
        .all-center{
            display: flex;
            justify-content: center;
            align-items: center;
        }
    </style>
</head>
<body class="sidebar-noneoverflow">
    <?php include('include/navbar.php') ?>
    <div class="main-container sidebar-closed sbar-open" id="container">
        <div class="overlay show"></div>
        <div class="search-overlay"></div>

        <?php include('include/sidebar.php') ?>

        <div id="content" class="main-content">
            <div class="layout-px-spacing">
                <div class="row mt-3 mb-3">
                    <div class="col-sm-12">
                        <h4 class="m-0 text-center"><?php echo $pageTitle ?></h4>
                    </div>
                </div>
                <div class="row">
                    <div class="col-sm-5">
                        <div class="statbox widget box box-shadow">
                            <div class="widget-content widget-content-area">
                                <div class="row m-3">
                                    <div class="col-sm-11">
                                        <h4 class="p-0 m-0">Total Riders</h4>
                                    </div>
                                    <div class="col-sm-1">
                                        <h4 class="p-0 m-0 counterElement"><?php echo $output['total'] ?></h4>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-sm-5">
                        <div class="statbox widget box box-shadow">
                            <div class="widget-content widget-content-area">
                                <div class="row m-3">
                                    <div class="col-sm-11">
                                        <h4 class="p-0 m-0">Available Riders</h4>
                                    </div>
                                    <div class="col-sm-1">
                                        <h4 class="p-0 m-0 counterElement"><?php echo $output['availabilityCount'] ?></h4>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-sm-2 all-center">
                        <button class="btn btn-primary" data-toggle="modal" data-target="#filterModal">Filter</button>
                        <div class="modal fade" id="filterModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
                            <div class="modal-dialog modal-dialog-centered modal-lg" role="document">
                                <div class="modal-content">
                                    <div class="modal-header">
                                        <h5 class="modal-title" id="exampleModalLabel">Filter</h5>
                                    </div>
                                    <div class="modal-body">
                                        <select class="form-control" onchange="areaFilter(this.value,'director-rider.php')">
                                            <?php
                                                $sql = "SELECT login.login_id,area.area_name FROM login JOIN area ON area.login_id=login.login_id WHERE login.control=5 AND login.city_id=$city_id ORDER BY area.area_name ASC";
                                                $result = $conn->query($sql);
                                                if($result->num_rows){
                                            ?>
                                                    <option selected disabled>Select Zone</option>
                                            <?php
                                                    while($row = $result->fetch_assoc()){
                                                        $s = '';

                                                        if($row['login_id'] == $area_id){
                                                            $s = 'selected';
                                                        }
                                            ?>
                                                        <option <?php echo $s ?> value="<?php echo $row['login_id'] ?>"><?php echo $row['area_name'] ?></option>
                                            <?php
                                                    }
                                                } else{
                                            ?>
                                                    <option selected disabled>No Zone Available</option>
                                            <?php
                                                }
                                            ?>
                                        </select>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <?php
                    if($output['status']){
                ?>
                        <!-- <div class="row mt-3">
                            <div class="col-sm-12">
                                <div id="map">
                                    <div id="basic-map" class="leaflet-map" style="height: 400px"></div>
                                </div>
                            </div>
                        </div> -->
                        <div class="row mt-3">
                            <div class="col-sm-12">
                                <h4>Zone wise Riders</h4>
                                <div id="zoneWiseRiders" style="max-width: 100%"></div>
                            </div>
                        </div>
                <?php
                    }
                ?>
                <p class="hide" id="riderContents"><?php echo json_encode($output) ?></p>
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
    <script src="assets/js/director.js"></script>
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
        window.addEventListener("load", ()=> {
            directorRider()
        })
    </script>

    <script src="assets/js/scrollspyNav.js"></script>
    <script src="plugins/leaflet/us-states.js"></script>
    <script src="plugins/leaflet/eu-countries.js"></script>
    <script src="plugins/leaflet/leaflet.js"></script>
    <script src="plugins/apex/apexcharts.min.js"></script>
    <!-- END PAGE LEVEL PLUGINS -->

    <!--  BEGIN CUSTOM SCRIPTS FILE  -->
    <!-- <script src="plugins/leaflet/leaflet_script.js"></script> -->
</body>
</html>