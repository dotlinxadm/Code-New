<?php
    include('include/connection.php');
    date_default_timezone_set("Asia/Dubai");
    $date = date('Y-m-d');
	$time = date('H:i:s');

    $pageName = 'All Preorders';
    $preorderActivation = 'active';
    $preorderToggle = 'true';

	// if ((!in_array("139", $accessUserArray)) && $control_id != 0){
        header("Location: dashboard.php?err=No access to view that page");
    // }

    $login_id = $cat_id = '';

    if(!empty($_REQUEST['login_id'])){
        $login_id = $_REQUEST['login_id'];
    }
    if(!empty($_REQUEST['cat_id'])){
        $cat_id = $_REQUEST['cat_id'];
    }

    $sql = "SELECT * FROM login WHERE login_id='$login_id'";
    $result = $conn->query($sql);
    $shop = $result->fetch_assoc();

    if(isset($_POST['delete'])){
        $pre_order_id = $_POST['pre_order_id'];
        $pre_order_name = $_POST['pre_order_name'];

        $sql4 = "DELETE FROM pre_orders WHERE pre_order_id='$pre_order_id'";    
        if($conn->query($sql4)==TRUE){
            $sql = "DELETE FROM pre_order_delivery_date WHERE pre_order_id='$pre_order_id'";
            if($conn->query($sql)==TRUE){
                $sql = "DELETE FROM pre_order_delivery_time WHERE pre_order_id='$pre_order_id'";
                if($conn->query($sql)==TRUE){
                    $sql3 = "INSERT INTO updated_by (updated_by,date,time,comment,description,control) VALUES ('$pre_order_name preorder deleted by $control_name', '$date', '$time', 'Preorder', 'Delete Preorder', '$control_id')";
                    $conn->query($sql3);
                    header("Location: all-preorder.php?login_id=$login_id&msg=Preorder Deleted!");
                }
            }else{
                header("Location: all-preorder.php?login_id=$login_id&msg=Preorder Deleted!");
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
    <title>All Preorder | Moving Bazaar</title>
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

    <style>
        ul{
            list-style-type: none;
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
                <div class="row">
                    <div class="col-sm-12">
                        <div class="statbox widget box box-shadow">
                            <div class="widget-header">
                                <div class="row">
                                    <div class="col-xl-10 col-md-10 col-sm-10 col-10">
                                        <h4>All Preorder</h4>
                                    </div>
                                    <?php
                                        if ((in_array("140", $accessUserArray)) || $control_id == 0){
                                    ?>
                                            <div class="col-xl-2 col-md-2 col-sm-2 col-2">
                                                <a href="pre-order.php?login_id=<?php echo $login_id ?>" class="btn btn-primary float-right mt-2">Add New</a>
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
                                            <th>Pre Order Name</th>
                                            <?php
                                                if($control_id == 0){
                                                    ?>
                                                        <th>City</th>
                                                    <?php
                                                }
                                            ?>
                                            <th>Service</th>
                                            <th>Banner</th>
                                            <th>Booking Start Date</th>
                                            <th>Booking End Date</th>
                                            <!-- <th>Delivery Start Time</th>
                                            <th>Delivery End Time</th> -->
                                            <th>Delivery Time</th>
                                            <th>Delivery Dates</th>
                                            <?php
                                                if ((in_array("143", $accessUserArray)) || $control_id == 0){
                                            ?>
                                                    <th>Status</th>
                                            <?php
                                                }
                                            ?>
                                            <?php
                                                if (in_array("141", $accessUserArray) || in_array("142", $accessUserArray) || $control_id == 0){
                                            ?>
                                                    <th class="no-content">Actions</th>
                                            <?php
                                                }
                                            ?>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php
                                        if($control_id == 0){
                                            $sql = "SELECT * FROM pre_orders";
                                        }else{
                                            $sql = "SELECT * FROM pre_orders WHERE city_id='$login_city_id'";
                                        }
                                            $result = $conn->query($sql);
                                            $count = 1;
                                            while($row = $result->fetch_assoc()){
                                                $pre_order_id = $row['pre_order_id'];
                                                $city_id = $row['city_id'];
                                                $service_id = $row['service_id'];
                                                $status = '';

                                                if($row['pre_order_status'] == 1){
                                                    $status = 'checked';
                                                }

                                                $sql1 = "SELECT * FROM city WHERE city_id='$city_id'";
                                                $result1 = $conn->query($sql1);
                                                $row1 = $result1->fetch_assoc();

                                                $sql2 = "SELECT * FROM service WHERE service_id='$service_id'";
                                                $result2 = $conn->query($sql2);
                                                $row2 = $result2->fetch_assoc();
                                        ?>
                                                <tr>
                                                    <td><?php echo $count++ ?></td>
                                                    <td><a href="preorder-shop.php?pre_order_id=<?php echo $row['pre_order_id'] ?>&service_id=<?php echo $row['service_id'];?>" style="color: red"><?php echo $row['pre_order_name'] ?></a></td>
                                                    <?php
                                                        if($control_id == 0){
                                                            ?>
                                                                <td><?php echo $row1['city_name'] ?></td>
                                                            <?php
                                                        }
                                                    ?>
                                                    <td><?php echo $row2['service_name'] ?></td>
                                                    <td><img src="<?php echo $row['banner_image'] ?>" style="width: 150px"></td>
                                                    <td><?php echo date('d-m-Y', strtotime($row['booking_start_date']));?></td>
                                                    <td><?php echo date('d-m-Y', strtotime($row['booking_end_date']));?></td>
                                                    <!-- <td><?php echo date('h:i:s A', strtotime($row['delivery_start_time']));?></td>
                                                    <td><?php echo date('h:i:s A', strtotime($row['delivery_end_time']));?></td> -->
                                                    <td>
                                                        <?php
                                                            $sql5 = "SELECT * FROM pre_order_delivery_time WHERE pre_order_id='$pre_order_id'";
                                                            $result5 = $conn->query($sql5);
                                                            while($row5 = $result5->fetch_assoc())
                                                            {
                                                                echo date('h:i A', strtotime($row5['start_time'])).' - '.date('h:i A', strtotime($row5['end_time'])).'<br>';
                                                            }
                                                        ?>
                                                    </td>
                                                    <td>
                                                        <?php
                                                            $sql5 = "SELECT * FROM pre_order_delivery_date WHERE pre_order_id='$pre_order_id'";
                                                            $result5 = $conn->query($sql5);
                                                            while($row5 = $result5->fetch_assoc())
                                                            {
                                                                echo date('d-m-Y', strtotime($row5['date'])).'<br>';
                                                            }
                                                        ?>
                                                    </td>
                                                    <?php
                                                        if ((in_array("143", $accessUserArray)) || $control_id == 0){
                                                    ?>
                                                            <td class="no-content">
                                                                <label class="switch s-icons s-outline s-outline-success mr-2" style="margin-bottom: 0px !important">
                                                                    <input type="checkbox" <?php echo $status ?> id="status<?php echo $pre_order_id ?>" onclick="return preorderStatus(<?php echo $pre_order_id ?>)">
                                                                    <span class="slider round"></span>
                                                                </label>
                                                            </td>
                                                    <?php
                                                        }
                                                    ?>
                                                    <?php
                                                        if (in_array("141", $accessUserArray) || in_array("142", $accessUserArray) || $control_id == 0){
                                                    ?>
                                                            <td>
                                                                <?php
                                                                    if ((in_array("141", $accessUserArray)) || $control_id == 0){
                                                                ?>
                                                                        <a class="btn btn-dark" href="edit-preorder.php?pre_order_id=<?php echo $row['pre_order_id'];?>&login_id=<?php echo $login_id;?>">
                                                                            Edit
                                                                        </a>
                                                                <?php
                                                                    }
                                                                ?>
                                                                <?php
                                                                    if ((in_array("142", $accessUserArray)) || $control_id == 0){
                                                                ?>
                                                                        <a class="btn btn-danger" data-toggle="modal" data-target="#cityDeleteModal<?php echo $row['pre_order_id'] ?>">
                                                                            Delete
                                                                        </a>
                                                                        <form method="post">
                                                                            <div class="modal fade" id="cityDeleteModal<?php echo $row['pre_order_id'] ?>" tabindex="-1" role="dialog" aria-labelledby="cityDeleteLabel<?php echo $row['pre_order_id'] ?>" aria-hidden="true">
                                                                                <div class="modal-dialog modal-dialog-centered" role="document">
                                                                                    <div class="modal-content">
                                                                                        <div class="modal-header">
                                                                                            <h5 class="modal-title" id="cityDeleteLabel<?php echo $row['pre_order_id'] ?>">Delete Product</h5>
                                                                                            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                                                                                <svg aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-x"><line x1="18" y1="6" x2="6" y2="18"></line><line x1="6" y1="6" x2="18" y2="18"></line></svg>
                                                                                            </button>
                                                                                        </div>
                                                                                        <div class="modal-body">
                                                                                            <p class="text-center">Are you sure to delete <?php echo $row['pre_order_name'] ?>!</p>
                                                                                            <input type="hidden" name="pre_order_id" value="<?php echo $row['pre_order_id'] ?>">
                                                                                            <input type="hidden" name="pre_order_name" value="<?php echo $row['pre_order_name'] ?>">
                                                                                        </div>
                                                                                        <div class="modal-footer">
                                                                                            <button class="btn" data-dismiss="modal"><i class="flaticon-cancel-12"></i> Discard</button>
                                                                                            <button type="submit" name="delete" class="btn btn-primary">Delete</button>
                                                                                        </div>
                                                                                    </div>
                                                                                </div>
                                                                            </div>
                                                                        </form>
                                                                <?php
                                                                    }
                                                                ?>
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
</body>
</html>