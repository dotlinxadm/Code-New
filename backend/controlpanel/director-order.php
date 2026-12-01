<?php
    include('include/connection.php');

    $pageName = 'Orders';
    $orderActivation = 'active';
    $orderToggle = 'true';

    $area_id = 0;
    $city_id = 2;

    $today = $filterDate = date('Y-m-d');
    $yesterday = date('Y-m-d', strtotime('-1 day'));

    $lastMonthStartDate = date('Y-m-01', strtotime('last month'));
    $lastMonthEndDate = date('Y-m-t', strtotime('last month'));

    $thisMonthStartDate = date('Y-m-01');
    $thisMonthEndDate = $today;

    if(!empty($_REQUEST['zone'])){
        $area_id = mysqli_real_escape_string($conn, $_REQUEST['zone']);
    }

    if(!empty($_REQUEST['date'])){
        $filterDate = mysqli_real_escape_string($conn, $_REQUEST['date']);
    }

    $pageTitle = "All Zone Orders on " . date('d-m-Y', strtotime($filterDate));

    if($area_id){
        $sql = "SELECT * FROM area WHERE login_id=$area_id";
        $result = $conn->query($sql);
        $row = $result->fetch_assoc();

        $pageTitle = ucfirst(strtolower($row['area_name'])) . " Zone Orders on " . date('d-m-Y', strtotime($filterDate));
    }

    $totalOrders = 0;
    $output = $orders = array();

    $sql = "SELECT
                orders.*,
                area.area_name
            FROM
                orders
                    JOIN
                        area
                            ON
                                area.login_id = orders.area_id
            WHERE
                orders.city_id=$city_id
                    AND
                orders.order_date='$filterDate'
                    AND
                    (
                        (
                            orders.order_type = 0
                                AND
                            orders.delivery_type = 1
                                AND
                            orders.order_status = 5
                        )
                            OR
                        (
                            orders.order_type = 0
                                AND
                            (
                                orders.delivery_type = 0
                                    OR
                                orders.delivery_type = 2
                            )
                                AND
                            orders.order_status = 9
                        )
                            OR
                        (
                            orders.order_type = 1
                                AND
                            orders.delivery_type = 0
                                AND
                            orders.order_status = 9
                        )
                    )
    ";
    $result = $conn->query($sql);
    while($row = $result->fetch_assoc()){
        $newOrder = array();

        $newOrder['id'] = $row['order_id'];
        $newOrder['string'] = $row['order_string'];
        $newOrder['areaName'] = $row['area_name'];

        if($area_id){
            if($row['area_id'] == $area_id){
                $totalOrders++;
                array_push($orders, $newOrder);
            }
        } else{
            $totalOrders++;
            array_push($orders, $newOrder);
        }
    }

    $areaListSingleFilter = array();
    $singleAreaCounter = array();
    $areaListMonthFilter = array();

    $sql = "SELECT 
                area.area_name,
                COUNT(orders.order_id) AS total_orders,
                orders.order_date
            FROM
                area
                    JOIN
                orders
                    ON
                        orders.area_id = area.login_id
                            AND
                        orders.city_id = $city_id
                            AND
                        (
                            orders.order_date='$yesterday'
                                OR
                            orders.order_date='$today'
                        )
                            AND
                            (
                                (
                                    orders.order_type = 0
                                        AND
                                    orders.delivery_type = 1
                                        AND
                                    orders.order_status = 5
                                )
                                    OR
                                (
                                    orders.order_type = 0
                                        AND
                                    (
                                        orders.delivery_type = 0
                                            OR
                                        orders.delivery_type = 2
                                    )
                                        AND
                                    orders.order_status = 9
                                )
                                    OR
                                (
                                    orders.order_type = 1
                                        AND
                                    orders.delivery_type = 0
                                        AND
                                    orders.order_status = 9
                                )
                            )
            GROUP BY orders.order_date,area.area_name
    ";
    $result = $conn->query($sql);
    while($row = $result->fetch_assoc()){
        $areaName = $row['area_name'];
        $orderCount = $row['total_orders'];
        $orderDate = $row['order_date'];

        if(!in_array($areaName, $areaListSingleFilter)){
            array_push($areaListSingleFilter, $areaName);
        }

        if($orderDate == $today){
            $singleAreaCounter[$areaName]['today'] = $orderCount;
        } else{
            $singleAreaCounter[$areaName]['yesterday'] = $orderCount;
        }
    }

    // Last month
    $sql = "SELECT 
                area.area_name,
                COUNT(orders.order_id) AS total_orders
            FROM
                area
                    JOIN
                orders
                    ON
                        orders.area_id = area.login_id
                            AND
                        orders.city_id = $city_id
                            AND
                        (
                            orders.order_date BETWEEN '$lastMonthStartDate' AND '$lastMonthEndDate'
                        )
                            AND
                        (
                            (
                                orders.order_type = 0
                                    AND
                                orders.delivery_type = 1
                                    AND
                                orders.order_status = 5
                            )
                                OR
                            (
                                orders.order_type = 0
                                    AND
                                (
                                    orders.delivery_type = 0
                                        OR
                                    orders.delivery_type = 2
                                )
                                    AND
                                orders.order_status = 9
                            )
                                OR
                            (
                                orders.order_type = 1
                                    AND
                                orders.delivery_type = 0
                                    AND
                                orders.order_status = 9
                            )
                        )
            GROUP BY area.area_name
    ";

    $result = $conn->query($sql);
    while($row = $result->fetch_assoc()){
        $areaName = $row['area_name'];
        $orderCount = $row['total_orders'];

        $areaListMonthFilter[$areaName]['lastMonth'] = $orderCount;
    }

    // This month
    $sql = "SELECT 
                area.area_name,
                COUNT(orders.order_id) AS total_orders
            FROM
                area
                    JOIN
                orders
                    ON
                        orders.area_id = area.login_id
                            AND
                        orders.city_id = $city_id
                            AND
                        (
                            orders.order_date BETWEEN '$thisMonthStartDate' AND '$thisMonthEndDate'
                        )
                            AND
                        (
                            (
                                orders.order_type = 0
                                    AND
                                orders.delivery_type = 1
                                    AND
                                orders.order_status = 5
                            )
                                OR
                            (
                                orders.order_type = 0
                                    AND
                                (
                                    orders.delivery_type = 0
                                        OR
                                    orders.delivery_type = 2
                                )
                                    AND
                                orders.order_status = 9
                            )
                                OR
                            (
                                orders.order_type = 1
                                    AND
                                orders.delivery_type = 0
                                    AND
                                orders.order_status = 9
                            )
                        )
            GROUP BY area.area_name
    ";

    $result = $conn->query($sql);
    while($row = $result->fetch_assoc()){
        $areaName = $row['area_name'];
        $orderCount = $row['total_orders'];

        $areaListMonthFilter[$areaName]['thisMonth'] = $orderCount;
    }

    $output['singleFilterAreaList'] = $areaListSingleFilter;
    $output['singleAreaCounter'] = $singleAreaCounter;
    $output['areaListMonthFilter'] = $areaListMonthFilter;
    $output['totalOrders'] = $totalOrders;
    $output['orders'] = $orders;
    if($totalOrders){
        $output['status'] = true;
    } else{
        $output['status'] = false;
    }
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1, shrink-to-fit=no">
    <title>Orders | Moving Bazaar</title>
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
    <div class="main-container" id="container">
        <div class="overlay"></div>
        <div class="cs-overlay"></div>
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
                    <div class="col-sm-10">
                        <div class="statbox widget box box-shadow">
                            <div class="widget-content widget-content-area">
                                <div class="row m-3">
                                    <div class="col-sm-11">
                                        <h4 class="p-0 m-0">Total Delivered Orders</h4>
                                    </div>
                                    <div class="col-sm-1">
                                        <h4 class="p-0 m-0 counterElement"><?php echo $output['totalOrders'] ?></h4>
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
                                        <div class="row">
                                            <div class="col-sm-6">
                                                <input type="date" id="date" value="<?php echo $filterDate ?>" class="form-control" onchange="areaFilterWithDate('director-order.php')" onkeyup="areaFilterWithDate('director-order.php')">
                                            </div>
                                            <div class="col-sm-6">
                                                <select id="zone" class="form-control" onchange="areaFilterWithDate('director-order.php')">
                                                    <?php
                                                        $sql = "SELECT login.login_id,area.area_name FROM login JOIN area ON area.login_id=login.login_id WHERE login.control=5 AND login.city_id=$city_id ORDER BY area.area_name ASC";
                                                        $result = $conn->query($sql);
                                                        if($result->num_rows){
                                                    ?>
                                                            <option selected disabled value>Select Zone</option>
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
                    </div>
                </div>
                <?php
                    if($output['status']){
                ?>
                        <div class="row mt-3">
                            <div class="col-sm-12">
                                <h4>Zone wise Orders</h4>
                                <div id="zoneWiseOrders" style="max-width: 100%;width: 100%"></div>
                            </div>
                        </div>
                <?php
                    }
                ?>
                <div class="row mt-3">
                    <div class="col-sm-6">
                        <h4>Yesterday / Today Orders</h4>
                        <div id="dayWiseOrders" style="max-width: 100%;width: 100%"></div>
                    </div>
                    <div class="col-sm-6">
                        <h4>Past month / This month Orders</h4>
                        <div id="monthWiseOrders" style="max-width: 100%;width: 100%"></div>
                    </div>
                </div>
                <p class="hide" id="orderContents"><?php echo json_encode($output) ?></p>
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

    <script src="plugins/apex/apexcharts.min.js"></script>
    <script>
        window.addEventListener("load", ()=> {
            directorOrder()
        })
    </script>
</body>
</html>