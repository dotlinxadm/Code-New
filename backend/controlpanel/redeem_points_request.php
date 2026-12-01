<?php
    include('include/connection.php');

    $pageName = 'Redeem Request';
    $redeemPointsRequestActivation = 'active';
    $redeemPointsRequestToggle = 'true';

    // $sql4 = "SELECT * FROM admin_access_users WHERE login_id='$login_id' AND (admin_access_id=76 OR admin_access_id=77)";
    // $result4 = $conn->query($sql4);
    // $totalCount = $result4->num_rows;
    // $accessUserArray = [];
    // if($totalCount || $control_id == 0){
    //     while($accessUserTable = $result4->fetch_assoc()){
    //         array_push($accessUserArray, $accessUserTable['admin_access_id']);
    //     }
    // }

	if ((!in_array("76", $accessUserArray)) && $control_id != 0){
        header("Location: dashboard.php?err=No access to view that page");
    }

    $sql1 = "SELECT minimum_amount_to_convert_redeem_points,redeem_points FROM app_control";
    $result1 = $conn->query($sql1);
    $row1 = $result1->fetch_assoc();

    if(isset($_POST['acceptRequest'])){
        $redeem_request_id = $_POST['redeem_request_id'];

        $sql = "SELECT redeem_offer_name,user_id FROM redeem_points_request WHERE id='$redeem_request_id'";
        $result = $conn->query($sql);
        $requestTable = $result->fetch_assoc();

        $user_id = $requestTable['user_id'];
        $redeemName = $requestTable['redeem_offer_name'];

        $sql = "UPDATE redeem_points_request SET status='2' WHERE id='$redeem_request_id'";
        if($conn->query($sql) === TRUE){
            $sql1 = "UPDATE redeem_points_request_log SET status='2' WHERE redeem_offer_name='$redeemName' AND user_id='$user_id'";
            if($conn->query($sql1) === TRUE){
                $sql2 = "UPDATE user SET user_redeem_points=0 WHERE user_id='$user_id'";
                if($conn->query($sql2) === TRUE){
                    header("Location: redeem_points_request.php?msg=Accepted!");
                }
            }
        }
    }

    // if(isset($_POST['cancelRequest'])){
    //     $redeem_request_id = $_POST['redeem_request_id'];

    //     $sql = "SELECT redeem_offer_name,user_id FROM redeem_points_request WHERE id='$redeem_request_id'";
    //     $result = $conn->query($sql);
    //     $requestTable = $result->fetch_assoc();

    //     $user_id = $requestTable['user_id'];
    //     $redeemName = $requestTable['redeem_offer_name'];

    //     $sql = "UPDATE redeem_points_request SET status='0' WHERE id='$redeem_request_id'";
    //     if($conn->query($sql) === TRUE){
    //         $sql1 = "UPDATE redeem_points_request_log SET status='0' WHERE redeem_offer_name='$redeemName' AND user_id='$user_id'";
    //         if($conn->query($sql1) === TRUE){
    //             $sql2 = "UPDATE user SET user_redeem_points=0 WHERE user_id='$user_id'";
    //             if($conn->query($sql2) === TRUE){
    //                 header("Location: redeem_points_request.php?msg=Cancelled!");
    //             }
    //         }
    //     }
    // }
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1, shrink-to-fit=no">
    <title>Redeem Request | Moving Bazaar</title>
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
                                        <h4>Redeem Requests</h4>
                                    </div>
                                    <div class="col-xl-2 col-md-2 col-sm-2 col-2">
                                        <a class="btn btn-primary" href="redeem_points_request_log.php">All Redeem Offer Requests</a>
                                    </div>
                                </div>
                            </div>
                            <div class="widget-content widget-content-area">
                                <table id="zero-config" class="table dt-table-hover" style="width:100%">
                                    <thead>
                                        <tr>
                                            <th>#</th>
                                            <th>Date</th>
                                            <th>Username</th>
                                            <th>Phone Number</th>
                                            <th>Redeem Points</th>
                                            <?php
                                                if ((in_array("77", $accessUserArray)) || $control_id == 0){
                                            ?>
                                                    <th class="no-content">Actions</th>
                                            <?php
                                                }
                                            ?>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php
                                            $sql = "SELECT * FROM redeem_points_request";
                                            $result = $conn->query($sql);
                                            $count = 1;
                                            while($row = $result->fetch_assoc()){
                                                $redeem_request_id = $row['id'];
                                                $user_id = $row['user_id'];

                                                $sql1 = "SELECT user_name,user_phone_number FROM user WHERE user_id='$user_id'";
                                                $result1 = $conn->query($sql1);
                                                $row1 = $result1->fetch_assoc();
                                        ?>
                                                <tr>
                                                    <td><?php echo $count++ ?></td>
                                                    <td><?php echo date('d-m-Y',strtotime($row['date']));?></td>
                                                    <td><?php echo $row1['user_name'];?></td>
                                                    <td><?php echo $row1['user_phone_number'];?></td>
                                                    <td><?php echo $row['redeem_points'];?></td>
                                                    <?php
                                                        if ((in_array("77", $accessUserArray)) || $control_id == 0){
                                                    ?>
                                                            <td>
                                                                <ul class="table-controls">
                                                                    <?php
                                                                        if($row['status'] == 1){
                                                                    ?>
                                                                            <li>
                                                                                <a data-toggle="modal" data-target="#cityModal<?php echo $redeem_request_id ?>" class="btn btn-success">Accept</a>
                                                                                <form method="post">
                                                                                    <div class="modal fade" id="cityModal<?php echo $redeem_request_id ?>" tabindex="-1" role="dialog" aria-labelledby="cityLabel<?php echo $redeem_request_id ?>" aria-hidden="true">
                                                                                        <div class="modal-dialog modal-dialog-centered modal-lg" role="document">
                                                                                            <div class="modal-content">
                                                                                                <div class="modal-header">
                                                                                                    <h5 class="modal-title" id="cityLabel<?php echo $redeem_request_id ?>">Accept Request</h5>
                                                                                                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                                                                                        <svg aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-x"><line x1="18" y1="6" x2="6" y2="18"></line><line x1="6" y1="6" x2="18" y2="18"></line></svg>
                                                                                                    </button>
                                                                                                </div>
                                                                                                <div class="modal-body">
                                                                                                    <p class="text-center">Are you sure to accept this redeem request!</p>
                                                                                                    <input type="hidden" name="redeem_request_id" value="<?php echo $redeem_request_id ?>">
                                                                                                </div>
                                                                                                <div class="modal-footer">
                                                                                                    <button class="btn" data-dismiss="modal"><i class="flaticon-cancel-12"></i> Discard</button>
                                                                                                    <button type="submit" name="acceptRequest" class="btn btn-success">Accept</button>
                                                                                                </div>
                                                                                            </div>
                                                                                        </div>
                                                                                    </div>
                                                                                </form>
                                                                            </li>
                                                                    <?php
                                                                        } else if($row['status'] == 2){
                                                                    ?>
                                                                            <li>
                                                                                <p style="color: #23a523">Accepted</p>
                                                                            </li>
                                                                    <?php
                                                                        }
                                                                    ?>
                                                                    <!-- <li>
                                                                        <a data-toggle="modal" data-target="#cityDeleteModal<?php echo $redeem_request_id ?>" class="btn btn-danger">Cancel</a>
                                                                        <form method="post">
                                                                            <div class="modal fade" id="cityDeleteModal<?php echo $redeem_request_id ?>" tabindex="-1" role="dialog" aria-labelledby="cityDeleteLabel<?php echo $redeem_request_id ?>" aria-hidden="true">
                                                                                <div class="modal-dialog modal-dialog-centered" role="document">
                                                                                    <div class="modal-content">
                                                                                        <div class="modal-header">
                                                                                            <h5 class="modal-title" id="cityDeleteLabel<?php echo $redeem_request_id ?>">Cancel Request</h5>
                                                                                            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                                                                                <svg aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-x"><line x1="18" y1="6" x2="6" y2="18"></line><line x1="6" y1="6" x2="18" y2="18"></line></svg>
                                                                                            </button>
                                                                                        </div>
                                                                                        <div class="modal-body">
                                                                                            <p class="text-center">Are you sure to cancel this redeem Requesr!</p>
                                                                                            <input type="hidden" name="redeem_request_id" value="<?php echo $redeem_request_id ?>">
                                                                                        </div>
                                                                                        <div class="modal-footer">
                                                                                            <button class="btn" data-dismiss="modal"><i class="flaticon-cancel-12"></i> Discard</button>
                                                                                            <button type="submit" name="cancelRequest" class="btn btn-danger">Delete</button>
                                                                                        </div>
                                                                                    </div>
                                                                                </div>
                                                                            </div>
                                                                        </form>
                                                                    </li> -->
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
</body>
</html>