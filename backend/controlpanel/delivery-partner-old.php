<?php
    include('include/connection.php');
    // ini_set("display_errors","on");

    $pageName = 'Delivery Partner';
    $deliveryPartnerActivation = 'active';
    $deliveryPartnerToggle = 'true';

    // $sql4 = "SELECT * FROM admin_access_users WHERE login_id='$login_id'";
    // $result4 = $conn->query($sql4);
    // $totalCount = $result4->num_rows;
    // $accessUserArray = [];
    // if($totalCount || $control_id == 0){
    //     while($accessUserTable = $result4->fetch_assoc()){
    //         array_push($accessUserArray, $accessUserTable['admin_access_id']);
    //     }
    // }

	if ((!in_array("50", $accessUserArray)) && $control_id != 0){
        header("Location: dashboard.php?err=No access to view rider");
    }

    $ser_id = $c_id = $area_id = '';

    if(!empty($_REQUEST['service_id'])){
        $ser_id = $_REQUEST['service_id'];
    }
    if(!empty($_REQUEST['city_id'])){
        $c_id = $_REQUEST['city_id'];
    }
    if(!empty($_REQUEST['area_id'])){
        $area_id = $_REQUEST['area_id'];
    }

    if($c_id == ""){
        if($login_city_id != "0"){
            $c_id = $login_city_id;
        }
    }

    if($c_id != ''){
        $sql = "SELECT * FROM city WHERE city_id='$c_id'";
        $result = $conn->query($sql);
        $city = $result->fetch_assoc();
    }

    if($area_id != ''){
        $sql = "SELECT * FROM area WHERE login_id='$area_id'";
        $result = $conn->query($sql);
        $area = $result->fetch_assoc();
    }

    if(isset($_POST['delete'])){
        $login_id = $_POST['delivery_partner_id'];
        // $service_id = $_POST['service_id'];

        $sql="DELETE FROM login WHERE login_id='$login_id'";
        if($conn->query($sql) === TRUE){
            $sql="DELETE FROM delivery_partner WHERE login_id='$login_id'";
            if($conn->query($sql) === TRUE){
                header("Location: delivery-partner.php?msg=Delivery partner deleted!");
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
    <title>Delivery Partner | Moving Bazaar</title>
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
    <link href="assets/css/elements/breadcrumb.css" rel="stylesheet" type="text/css" />
    <link rel="stylesheet" type="text/css" href="assets/css/forms/switches.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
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
                        <nav class="breadcrumb-two mt-4 mb-4" aria-label="breadcrumb">
                            <ol class="breadcrumb">
                                <?php
                                    if($c_id != ''){
                                ?>
                                        <li class="breadcrumb-item"><a href="city.php">City</a></li>
                                        <?php
                                            if($area_id != ''){
                                        ?>
                                                <li class="breadcrumb-item"><a href="view-city.php?city_id=<?php echo $city['city_id'] ?>"><?php echo $city['city_name'] ?></a></li>
                                                <li class="breadcrumb-item active" aria-current="page"><a href="javascript:void(0);"><?php echo $area['area_name'] ?></a></li>
                                        <?php
                                            } else{
                                        ?>
                                                <li class="breadcrumb-item"><a href="city-service.php?city_id=<?php echo $city['city_id'] ?>"><?php echo $city['city_name'] ?></a></li>
                                                <li class="breadcrumb-item active" aria-current="page"><a href="javascript:void(0);"><?php echo $service['service_name'] ?></a></li>
                                        <?php
                                            }
                                        ?>
                                        <li class="breadcrumb-item" aria-current="page"><a href="javascript:void(0);">Delivery Partner Details</a></li>
                                <?php
                                    }
                                ?>
                            </ol>
                        </nav>
                    </div>
                </div>
                <div class="row">
                    <div class="col-sm-12">
                        <div class="statbox widget box box-shadow">
                            <div class="widget-header">
                                <div class="row">
                                    <div class="col-xl-10 col-md-10 col-sm-10 col-10">
                                        <h4>All Delivery Partners</h4>
                                    </div>
                                </div>
                            </div>
                            <div class="widget-content widget-content-area">
                                <table id="zero-config" class="table dt-table-hover" style="width:100%">
                                    <thead>
                                        <tr>
                                            <th>#</th>
                                            <th>Name</th>
                                            <?php
                                                if($c_id ==""){
                                                    ?>
                                                        <th>City</th>
                                                    <?php
                                                }
                                            ?>
                                            <th>Mobile</th>
                                            <th>Online Status</th>
                                            <?php
                                                if ((in_array("64", $accessUserArray)) || $control_id == 0){
                                            ?>
                                                    <th>Cash In Hand</th>
                                            <?php
                                                }
                                            ?>
                                            <?php
                                                if ((in_array("63", $accessUserArray)) || $control_id == 0){
                                            ?>
                                                    <th>Zone</th>
                                            <?php
                                                }
                                            ?>
                                            <?php
                                                if ((in_array("61", $accessUserArray)) || $control_id == 0){
                                            ?>
                                                    <th class="no-content">Status</th>
                                            <?php
                                                }
                                            ?>
                                            <?php
                                                if ((in_array("62", $accessUserArray)) || $control_id == 0){
                                            ?>
                                                    <th class="no-content">Zone Close</th>
                                            <?php
                                                }
                                            ?>
                                            <?php
                                               if (in_array("59", $accessUserArray) || in_array("60", $accessUserArray) || $control_id == 0){
                                            ?>
                                                    <th class="no-content">Actions</th>
                                            <?php
                                                }
                                            ?>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php
                                            if(!$area_id){
                                                $sql1 = "SELECT * FROM login WHERE control='3'";
                                            } else{
                                                $sql1 = "SELECT * FROM login WHERE control='3' AND area_id=$area_id";
                                            }
                                            $result1 = $conn->query($sql1);
                                            $count = 1;
                                            while($row1 = $result1->fetch_assoc())
                                            {
                                                $city_id = $row1['city_id'];
                                                $deli_area_id = $row1['area_id'];
                                                $login_id = $row1['login_id'];
                                                $status = $zone_close = "";

                                                $sql2 = "SELECT * FROM city WHERE city_id='$city_id'";
                                                $result2 = $conn->query($sql2);
                                                $row2= $result2->fetch_assoc();

                                                $sql3 = "SELECT * FROM delivery_partner WHERE login_id='$login_id'";
                                                $result3 = $conn->query($sql3);
                                                $row3= $result3->fetch_assoc();

                                                if($row3['delivery_partner_online_status'] == 0){
                                                    $online_status = "btn-warning";
                                                }else{
                                                    $online_status = "btn-success";
                                                }

                                                // if($row3['delivery_partner_online_status'] == 0){
                                                //     $online_status = "Offline";
                                                // }else{
                                                //     $online_status = "Online";
                                                // }

                                                if($row3['delivery_partner_status'] == 1){
                                                    $status = 'checked';
                                                }

                                                if($row3['zone_close'] == 1){
                                                    $zone_close = 'checked';
                                                }

                                                $sql4 = "SELECT SUM(amount) AS pay FROM delivery_partner_payment WHERE delivery_partner_id='$login_id'";
                                                $result4 = $conn->query($sql4);
                                                $row4 = $result4->fetch_assoc();

                                                $total_amt = $row4['pay'];

                                                if($total_amt == ""){
                                                    $total_amt = 0;
                                                }
                                                
                                                ?>
                                                    <tr>
                                                        <td><?php echo $count++;?></td>
                                                        <td><a href="delivery-partner-details.php?id=<?php echo $login_id ?>"><?php echo $row3['delivery_partner_name'];?></a></td>
                                                        <?php
                                                            if($c_id == ""){
                                                                ?>
                                                                    <td><?php echo $row2['city_name'];?></td>
                                                                <?php
                                                            }
                                                        ?>
                                                        <td><?php echo $row1['login_phone_number'];?></td>
                                                        <td><button class="btn <?php echo $online_status ?>"></button></td>
                                                        <?php
                                                            if ((in_array("64", $accessUserArray)) || $control_id == 0){
                                                        ?>
                                                                <td><a class="btn btn-primary" style="width: 100px" href="pay.php?id=<?php echo $login_id;?>&page=delivery-partner"><?php echo $row3['wallet'];?></a></td>
                                                        <?php
                                                            }
                                                        ?>
                                                        <?php
                                                            if ((in_array("63", $accessUserArray)) || $control_id == 0){
                                                        ?>
                                                                <td class="no-content">
                                                                    <select name="area" id="area" class="form-control" onchange="deliverPartnerArea(this.value,<?php echo $login_id ?>)" style="width: 200px">
                                                                        <option selected value disabled>Select Area</option>
                                                                        <?php
                                                                            $sql5 = "SELECT area.login_id,area.area_name FROM area JOIN login ON area.login_id=login.login_id AND login.city_id='$city_id'";
                                                                            $result5 = $conn->query($sql5);
                                                                            while($row5 = $result5->fetch_assoc()){
                                                                                $selected_area = '';
                                                                                $area_id = $row5['login_id'];

                                                                                if($area_id == $deli_area_id){
                                                                                    $selected_area = "selected";
                                                                                }
                                                                                ?>
                                                                                    <option value="<?php echo $row5['login_id'];?>" <?php echo $selected_area ?>><?php echo $row5['area_name'];?></option>
                                                                                <?php
                                                                            }
                                                                        ?>
                                                                    </select>
                                                                </td>
                                                        <?php
                                                            }
                                                        ?>
                                                        <?php
                                                            if ((in_array("61", $accessUserArray)) || $control_id == 0){
                                                        ?>
                                                                <td class="no-content">
                                                                    <label class="switch s-icons s-outline s-outline-success mr-2" style="margin-bottom: 0px !important">
                                                                        <input type="checkbox" <?php echo $status ?> id="status<?php echo $row3['login_id'] ?>" onclick="return deliverypartnerStatus(<?php echo $row3['login_id'] ?>)">
                                                                        <span class="slider round"></span>
                                                                    </label>
                                                                </td>
                                                        <?php
                                                            }
                                                        ?>
                                                        <?php
                                                            if ((in_array("62", $accessUserArray)) || $control_id == 0){
                                                        ?>
                                                                <td class="no-content">
                                                                    <label class="switch s-icons s-outline s-outline-success mr-2" style="margin-bottom: 0px !important">
                                                                        <input type="checkbox" <?php echo $zone_close ?> id="zone_close<?php echo $row3['login_id'] ?>" onclick="return deliveryPartnerZoneCloseStatus(<?php echo $row3['login_id'] ?>)">
                                                                        <span class="slider round"></span>
                                                                    </label>
                                                                </td>
                                                        <?php
                                                            }
                                                        ?>
                                                        <?php
                                                            if (in_array("59", $accessUserArray) || in_array("60", $accessUserArray) || $control_id == 0){
                                                        ?>
                                                                <td class="no-content">
                                                                    <ul class="table-controls">
                                                                        <?php
                                                                            if ((in_array("59", $accessUserArray)) || $control_id == 0){
                                                                        ?>
                                                                                <li>
                                                                                    <a href="edit-delivery-partner.php?id=<?php echo $login_id; ?> " class=""><svg style="width: 28px;height: 28px" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-edit-2 p-1 br-6 mb-1">
                                                                                        <path d="M17 3a2.828 2.828 0 1 1 4 4L7.5 20.5 2 22l1.5-5.5L17 3z"></path>
                                                                                        </svg>
                                                                                    </a>
                                                                                </li>
                                                                        <?php
                                                                            }
                                                                        ?>
                                                                        <?php
                                                                            if ((in_array("60", $accessUserArray)) || $control_id == 0){
                                                                        ?>
                                                                                <li>
                                                                                    <a data-toggle="modal" data-target="#dlvryPartnerDeleteModal<?php echo $login_id ?>" class=""> <svg style="width: 28px;height: 28px" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-trash p-1 br-6 mb-1">
                                                                                        <polyline points="3 6 5 6 21 6"></polyline>
                                                                                        <path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"></path>
                                                                                    </svg></a>
                                                                                    <form method="post">
                                                                                        <div class="modal fade" id="dlvryPartnerDeleteModal<?php echo $login_id ?>" tabindex="-1" role="dialog" aria-labelledby="dlvryPartnerDeleteLabel<?php echo $login_id ?>" aria-hidden="true">
                                                                                            <div class="modal-dialog modal-dialog-centered" role="document">
                                                                                                <div class="modal-content">
                                                                                                    <div class="modal-header">
                                                                                                        <h5 class="modal-title" id="dlvryPartnerDeleteLabel<?php echo $login_id ?>">Delete Delivery Partner</h5>
                                                                                                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                                                                                            <svg aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-x"><line x1="18" y1="6" x2="6" y2="18"></line><line x1="6" y1="6" x2="18" y2="18"></line></svg>
                                                                                                        </button>
                                                                                                    </div>
                                                                                                    <div class="modal-body">
                                                                                                        <p class="text-center">Are you sure to delete <?php echo $row3['delivery_partner_name'] ?>!</p>
                                                                                                        <input type="hidden" name="delivery_partner_id" value="<?php echo $login_id ?>">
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
                                                                        if($row3['delivery_partner_online_status'] == 1){
                                                                    ?>
                                                                            <li>
                                                                                <a target="_blank" href="map-delivery-partner.php?id=<?php echo $login_id;?>"><svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-map-pin"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"></path><circle cx="12" cy="10" r="3"></circle></svg></a>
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
            "lengthMenu": [20, 30, 50, 100],
            "pageLength": 20
        });

        function deliverPartnerArea(area_id, delivery_partner_id) {
            $.ajax({
                type: "POST",
                url: "ajax/AssignDeliverypartnerArea.php",
                data: { 'area_id': area_id, 'delivery_partner_id': delivery_partner_id },
                success: function (data) {
                    let responce = JSON.parse(data)
                    if (responce.status == 'success') {
                        Snackbar.show({
                            text: responce.message,
                            pos: 'bottom-right',
                            actionText: 'Success',
                            actionTextColor: '#A1D433',
                            duration: 5000
                        })
                        return true
                    } else {
                        Snackbar.show({
                            text: responce.message,
                            pos: 'bottom-right',
                            actionText: 'Error',
                            actionTextColor: '#8dbf42',
                            duration: 5000
                        })
                    }
                }
            })
        }
    </script>
</body>
</html>