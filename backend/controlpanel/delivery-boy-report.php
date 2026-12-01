<?php
    include('include/connection.php');
    // ini_set("display_errors", "on");

    $pageName = 'Delivery Boy Report';
    $deliveryboyActivation = 'active';
    $deliveryboyreportToggle = 'true';

	if ((!in_array("180", $accessUserArray)) && $control_id != 0){
        header("Location: dashboard.php?err=No access to view that page");
    }

    $area_id = 0;
    $today = $fdate = $tdate = date("Y-m-d");

    if(!empty($_REQUEST["area"])){
        $area_id = $_REQUEST["area"];
    }

    if(!empty($_REQUEST["fdate"])){
        $fdate = $_REQUEST["fdate"];
    }

    if(!empty($_REQUEST["tdate"])){
        $tdate = $_REQUEST["tdate"];
    }

    if(isset($_POST['search'])){
        $date = $_POST['date'];

        header("Location: delivery-boy-report.php?date=$date");
    }
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1, shrink-to-fit=no">
    <title>Delivery Partner Report | Moving Bazaar</title>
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
    <link rel="stylesheet" type="text/css" href="assets/css/forms/switches.css">

    <link rel="stylesheet" type="text/css" href="plugins/table/datatable/datatables.css">
    <link rel="stylesheet" type="text/css" href="plugins/table/datatable/custom_dt_html5.css">
    <link rel="stylesheet" type="text/css" href="plugins/table/datatable/dt-global_style.css">

    <style>
        ul{
            list-style-type: none;
        }
        .widget-content-area{
            padding: 20px;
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
                <div class="row mb-3">
                    <div class="col-sm-12">
                        <div class="statbox widget box box-shadow">
                            <div class="widget-header">
                                <div class="row">
                                    <div class="col-xl-10 col-md-10 col-sm-10 col-10">
                                        <h4>Filter</h4>
                                    </div>
                                </div>
                            </div>
                            <div class="widget-content widget-content-area">
                                <form method="post">
                                    <div class="row mb-3">
                                        <div class="col-sm-4">
                                            <select style="height: 45px" id="area" class="form-control">
                                                <option value disabled Selected>Select Filter</option>
                                                <?php
                                                    $sql = "SELECT login_id,area_name FROM area";
                                                    $result = $conn->query($sql);
                                                    while($row = $result->fetch_assoc()){
                                                        $area_login_id = $row['login_id'];

                                                        $s = "";
                                                        if($area_login_id == $area_id){
                                                            $s = "selected";
                                                        }
                                                ?>
                                                        <option <?php echo $s ?> value="<?php echo $area_login_id ?>"><?php echo $row['area_name'] ?></option>
                                                <?php
                                                    }
                                                ?>
                                            </select>
                                        </div>
                                        <div class="col-sm-4">
                                            <input type="date" name="date" id="fdate" class="form-control" value="<?php echo $fdate ?>">
                                        </div>
                                        <div class="col-sm-4">
                                            <input type="date" name="date" id="tdate" class="form-control" value="<?php echo $tdate ?>">
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="col-sm-10"></div>
                                        <div class="col-sm-2">
                                            <input type="button" class="btn btn-success" style="width: 100%" value="Submit" onclick="search()">
                                        </div>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="col-sm-12">
                        <div class="statbox widget box box-shadow">
                            <div class="widget-header">
                                <div class="row">
                                    <div class="col-xl-9 col-md-9 col-sm-9 col-9">
                                        <h4>All Orders <?php echo $monthName ?></h4>
                                    </div>
                                    <div class="col-xl-3 col-md-3 col-sm-3 col-3">
                                        <?php
                                            // $sql2 = "SELECT SUM(total_amount) AS over_all_amount,SUM(shop_distance) AS shop_distance,SUM(delivery_distance) AS delivery_distance FROM orders WHERE order_date BETWEEN '$fdate' AND '$tdate'";
                                            // $result2 = $conn->query($sql2);
                                            // $row2 = $result2->fetch_assoc();

                                            // $total_petrol_allowance = round(($row2['shop_distance'] + $row2['delivery_distance']) * 2);
                                        ?>
                                        <!-- <h4>Total Petrol Allowance <?php echo $total_petrol_allowance ?></h4> -->
                                    </div>
                                </div>
                            </div>
                            <div class="widget-content widget-content-area">
                                <div class="widget-content widget-content-area br-6">
                                    <div class="table-responsive mb-4 mt-4">
                                        <table id="html5-extension" class="table table-hover non-hover" style="width:100%">
                                            <thead>
                                                <tr>
                                                    <th>#</th>
                                                    <th>DE's Name</th>
                                                    <th>DE's Vehicle No</th>
                                                    <th>Login Time</th>
                                                    <th>Log In Time Per Day</th>
                                                    <th>City</th>
                                                    <th>Total Order</th>
                                                    <th>Pending  Pay</th>
                                                    <th>Total  Amount</th>
                                                    <!-- <th>KM Distance</th>
                                                    <th>Petrol Allowance</th> -->
                                                    <th>Tips Amount</th>
                                                    <th>Log Out Time Per Day</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <?php
                                                    function AddPlayTime($times) {
                                                        $minutes = 0; //declare minutes either it gives Notice: Undefined variable
                                                        // loop throught all the times
                                                        foreach ($times as $time) {
                                                            list($hour, $minute) = explode(':', $time);
                                                            $minutes += $hour * 60;
                                                            $minutes += $minute;
                                                        }
                                                    
                                                        $hours = floor($minutes / 60);
                                                        $minutes -= $hours * 60;
                                                    
                                                        // returns the time already formatted
                                                        return sprintf('%02d:%02d', $hours, $minutes);
                                                    }
                                                    if($area_id){
                                                        $sql = "SELECT city_id,login_id,delivery_partner_vehicle_number,wallet FROM delivery_partner WHERE area_id = $area_id ORDER BY delivery_partner_name ASC";
                                                    } else{
                                                        $sql = "SELECT city_id,login_id,delivery_partner_vehicle_number,wallet FROM delivery_partner ORDER BY delivery_partner_name ASC";
                                                    }
                                                    $result = $conn->query($sql);
                                                    $count = 1;
                                                    while ($row = $result->fetch_assoc()) {
                                                        $city_id = $row['city_id'];
                                                        $delivery_partner_id = $row['login_id'];

                                                        $sql1 = "SELECT login_name FROM login WHERE login_id='$delivery_partner_id'";
                                                        $result1 = $conn->query($sql1);
                                                        if($result1->num_rows){
                                                            $row1 = $result1->fetch_assoc();

                                                            $name = $row1['login_name'];

                                                            $sql1 = "SELECT city_name FROM city WHERE city_id='$city_id'";
                                                            $result1 = $conn->query($sql1);
                                                            $row1 = $result1->fetch_assoc();

                                                            $sql5 = "SELECT COUNT(*) AS total_login_count FROM online_status_history WHERE delivery_partner_id='$delivery_partner_id' AND status=1 AND date='$today'";
                                                            $result5 = $conn->query($sql5);
                                                            $row5 = $result5->fetch_assoc();

                                                            $sql6 = "SELECT COUNT(*) AS total_logout_count FROM online_status_history WHERE delivery_partner_id='$delivery_partner_id' AND status=0 AND date='$today'";
                                                            $result6 = $conn->query($sql6);
                                                            $row6 = $result6->fetch_assoc();

                                                            $sql2 = "SELECT order_id FROM orders WHERE delivery_partner_id='$delivery_partner_id' AND order_date BETWEEN '$fdate' AND '$tdate'";
                                                            $result2 = $conn->query($sql2);
                                                            if($result2->num_rows){
                                                                $total_orders = $result2->num_rows;

                                                                $sql2 = "SELECT SUM(total_amount) AS over_all_amount,SUM(shop_distance) AS shop_distance,SUM(delivery_distance) AS delivery_distance,SUM(tip_amount) AS tip_amount FROM orders WHERE delivery_partner_id='$delivery_partner_id' AND order_date BETWEEN '$fdate' AND '$tdate'";
                                                                $result2 = $conn->query($sql2);
                                                                $row2 = $result2->fetch_assoc();

                                                                $pastTiming=$presentTime='';
                                                                $totalMinutes =$decTime3= 0;
                                                                $time_array = array();
                                                                $in_time_array = $out_time_array = array();
                                                                $sql7 = "SELECT * FROM online_status_history WHERE date='$today' AND delivery_partner_id='$delivery_partner_id' ORDER BY online_status_history_id ASC";
                                                                $result7 = $conn->query($sql7);
                                                                if($result7->num_rows > 0){
                                                                    while($row7=$result7->fetch_assoc()){
                                                                        if($row7['status'] == '1'){
                                                                            $pastTiming = $row7['time'];
                                                                        }else{
                                                                            if($pastTiming){
                                                                                $presentTime=$row7['time'];

                                                                                $pastTimeing= date('h:i A',strtotime($pastTiming));
                                                                                $presentTimeing= date('h:i A',strtotime($presentTime));

                                                                                $hours = $minutes = '';

                                                                                $timeArr = explode(':', $pastTiming);
                                                                                $decTime = ($timeArr[0]*60) + ($timeArr[1]) + ($timeArr[2]/60);

                                                                                $timeArr1 = explode(':', $presentTime);
                                                                                $decTime1 = ($timeArr1[0]*60) + ($timeArr1[1]) + ($timeArr1[2]/60);

                                                                                $decTime2 = abs($decTime-$decTime1);
                                                                                $hours = floor($decTime2 / 60);
                                                                                $minutes = floor($decTime2 % 60);

                                                                                $finalTime = "$hours:$minutes";

                                                                                array_push($time_array,$finalTime);
                                                                                array_push($in_time_array,$pastTimeing);
                                                                                array_push($out_time_array,$presentTimeing);

                                                                                $pastTiming=$presentTime='';
                                                                            }
                                                                        }
                                                                    }
                                                                    if($time_array){
                                                                        $firstTime = $in_time_array[0];
                                                                        $lastTime = end($out_time_array);
                                                                        $addedTime = AddPlayTime($time_array);
                                                                        $totalTime = $firstTime.' - '.$lastTime.' ( '.$addedTime.' )';
                                                                    } else{
                                                                        $totalTime = 'N/A';
                                                                    }
                                                                } else{
                                                                    $totalTime = 'N/A';
                                                                }
                                                ?>
                                                                <tr>
                                                                    <td><?php echo $count++;?></td>
                                                                    <td>
                                                                        <a 
                                                                            href="delivery-boy-order-report.php?login_id=<?php echo $delivery_partner_id ?>&fdate=<?php echo $fdate ?>&tdate=<?php echo $tdate ?>"
                                                                        >
                                                                            <?php echo $name ?>
                                                                        </a>
                                                                    </td>
                                                                    <td><?php echo $row['delivery_partner_vehicle_number'] ?></td>
                                                                    <td><a href="deliveryPartnerOnlineStatusHistory.php?id=<?php echo $delivery_partner_id ?>&fdate=<?php echo $fdate ?>&tdate=<?php echo $tdate ?>"><?php echo $totalTime ?></a></td>
                                                                    <td><a href="deliveryPartnerOnlineStatusHistory.php?id=<?php echo $delivery_partner_id ?>&fdate=<?php echo $fdate ?>&tdate=<?php echo $tdate ?>"><?php echo $row5['total_login_count'] ?></a></td>
                                                                    <td><?php echo $row1['city_name'] ?></td>
                                                                    <td><?php echo $total_orders ?></td>
                                                                    <td><?php echo $row['wallet'] ?></td>
                                                                    <td><?php echo $row2['over_all_amount'] ?></td>
                                                                    <!-- <td><?php echo round($row2['shop_distance'] + $row2['delivery_distance']) ?></td>
                                                                    <td>₹ <?php echo round(($row2['shop_distance'] + $row2['delivery_distance']) * 2) ?></td> -->
                                                                    <td>₹ <?php echo $row2['tip_amount'] ?></td>
                                                                    <td><a href="deliveryPartnerOnlineStatusHistory.php?id=<?php echo $delivery_partner_id ?>&fdate=<?php echo $fdate ?>&tdate=<?php echo $tdate ?>"><?php echo $row6['total_logout_count'] ?></a></td>
                                                                </tr>
                                                <?php
                                                            }
                                                        }
                                                    }
                                                ?>
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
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
    <!-- BEGIN PAGE LEVEL CUSTOM SCRIPTS -->
    <script src="plugins/table/datatable/datatables.js"></script>
    <!-- NOTE TO Use Copy CSV Excel PDF Print Options You Must Include These Files  -->
    <script src="plugins/table/datatable/button-ext/dataTables.buttons.min.js"></script>
    <script src="plugins/table/datatable/button-ext/jszip.min.js"></script>    
    <script src="plugins/table/datatable/button-ext/buttons.html5.min.js"></script>
    <script src="plugins/table/datatable/button-ext/buttons.print.min.js"></script>
    <script>
        $('#html5-extension').DataTable( {
            dom: '<"row"<"col-md-12"<"row"<"col-md-6"B><"col-md-6"f> > ><"col-md-12"rt> <"col-md-12"<"row"<"col-md-5"i><"col-md-7"p>>> >',
            buttons: {
                buttons: [
                    { extend: 'csv', className: 'btn' },
                    { extend: 'excel', className: 'btn' }
                ]
            },
            "oLanguage": {
                "oPaginate": { "sPrevious": '<svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-arrow-left"><line x1="19" y1="12" x2="5" y2="12"></line><polyline points="12 19 5 12 12 5"></polyline></svg>', "sNext": '<svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-arrow-right"><line x1="5" y1="12" x2="19" y2="12"></line><polyline points="12 5 19 12 12 19"></polyline></svg>' },
                "sInfo": "Showing _END_ of _MAX_ records",
                "sSearch": '<svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-search"><circle cx="11" cy="11" r="8"></circle><line x1="21" y1="21" x2="16.65" y2="16.65"></line></svg>',
                "sSearchPlaceholder": "Search...",
               "sLengthMenu": "Results :  _MENU_",
            },
            "stripeClasses": [],
            "lengthMenu": [100, 30, 50, 100],
            "pageLength": 100
        } );
    </script>
    <script>
        function search()
        {
            var fdate = document.getElementById('fdate').value;
            var tdate=document.getElementById('tdate').value;
            var area=document.getElementById('area').value;

            if(area){
                if(fdate == ""){
                    if(tdate == ""){
                        location.replace("delivery-boy-report.php?area="+area);
                    } else{
                        $("#fdate").css("border", "1px solid red");
                    }
                } else{
                    if(tdate == ""){
                        $("#tdate").css("border", "1px solid red");
                    } else{
                        location.replace("delivery-boy-report.php?area="+area+"&fdate="+fdate+"&tdate="+tdate);
                    }
                }
            } else{
                if(fdate == ""){
                    $("#fdate").css("border", "1px solid red");
                } else{
                    if(tdate == ""){
                        $("#tdate").css("border", "1px solid red");
                    } else{
                        location.replace("delivery-boy-report.php?fdate="+fdate+"&tdate="+tdate);
                    }
                }
            }
        }
    </script>
</body>
</html>