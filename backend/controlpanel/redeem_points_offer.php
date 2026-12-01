<?php
    include('include/connection.php');
    date_default_timezone_set("Asia/Dubai");
    $date = date("Y-m-d");

    $pageName = 'Redeem Points Offer';
    $redeemPointsOfferActivation = 'active';
    $redeemPointsOfferToggle = 'true';

    // $sql4 = "SELECT * FROM admin_access_users WHERE login_id='$login_id'";
    // $result4 = $conn->query($sql4);
    // $totalCount = $result4->num_rows;
    // $accessUserArray = [];
    // if($totalCount || $control_id == 0){
    //     while($accessUserTable = $result4->fetch_assoc()){
    //         array_push($accessUserArray, $accessUserTable['admin_access_id']);
    //     }
    // }

	if ((!in_array("70", $accessUserArray)) && $control_id != 0){
        header("Location: dashboard.php?err=No access to view that page");
    }

    $sql1 = "SELECT minimum_amount_to_convert_redeem_points,redeem_points FROM app_control";
    $result1 = $conn->query($sql1);
    $row1 = $result1->fetch_assoc();

    if(isset($_POST['update'])){
        $minimum_amount_to_convert_redeem_points = $_POST['minimum_amount_to_convert_redeem_points'];
        $redeem_points = $_POST['redeem_points'];

        $sql = "UPDATE app_control SET minimum_amount_to_convert_redeem_points='$minimum_amount_to_convert_redeem_points',redeem_points='$redeem_points' WHERE app_control_id='1'";
        if($conn->query($sql) === TRUE){
            header("Location: redeem_points_offer.php?msg=Updated!");
        }
    }
    if(isset($_POST['add'])){
        $name = $_POST['name'];
        $image = $_POST['image'];
        $minimum_redeem_points = $_POST['minimum_redeem_points'];
        $start_date = $_POST['start_date'];
        $end_date = $_POST['end_date'];

        $sql = "INSERT INTO redeem_points_offer (name,image,minimum_redeem_points,start_date,end_date) VALUES ('$name','$image','$minimum_redeem_points','$start_date','$end_date')";
        if($conn->query($sql) === TRUE){
            header("Location: redeem_points_offer.php?msg=Redeem offer added!");
        }
    }
    if(isset($_POST['edit'])){
        $name = $_POST['name'];
        $image = $_POST['image'];
        $minimum_redeem_points = $_POST['minimum_redeem_points'];
        $start_date = $_POST['start_date'];
        $end_date = $_POST['end_date'];
        $redeem_offer_id = $_POST['redeem_offer_id'];

        $sql = "UPDATE redeem_points_offer SET name='$name',image='$image',minimum_redeem_points='$minimum_redeem_points',start_date='$start_date',end_date='$end_date' WHERE id='$redeem_offer_id'";
        if($conn->query($sql) === TRUE){
            header("Location: redeem_points_offer.php?msg=Redeem offer updated!");
        }
    }
    if(isset($_POST['delete'])){
        $redeem_offer_id = $_POST['redeem_offer_id'];

        $sql = "DELETE FROM redeem_points_offer WHERE id='$redeem_offer_id'";
        if($conn->query($sql) === TRUE){
            header("Location: redeem_points_offer.php?msg=Redeem offer deleted!");
        }
    }
    if(isset($_POST['clearUserRedeemPoints'])){
        $redeem_offer_id = $_POST['redeem_offer_id'];

        $sql = "TRUNCATE TABLE redeem_points_request";
        $conn->query($sql);

        $sql = "SELECT * FROM redeem_points_offer WHERE end_date <= '$date' AND id='$redeem_offer_id'";
        $result = $conn->query($sql);
        if($result->num_rows){
            $sql1 = "UPDATE user SET user_redeem_points=0";
            if($conn->query($sql1) === TRUE){
                header("Location: redeem_points_offer.php?msg=Redeem Points Cleared!");
            }
        } else{
            header("Location: redeem_points_offer.php?err=Not allowed to clear points before end date!");
        }
    }
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1, shrink-to-fit=no">
    <title>Redeem Points Offer | Moving Bazaar</title>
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
                                        <h4>Redeem Points(Ex: ₹ 100 = 10 Points)</h4>
                                    </div>
                                </div>
                            </div>
                            <?php
                                if ((in_array("75", $accessUserArray)) || $control_id == 0){
                            ?>
                                    <div class="widget-content widget-content-area">
                                        <form method="post" class="p-4">
                                            <div class="row">
                                                <div class="col-sm-6">
                                                    <label for="minimum_amount_to_convert_redeem_points" class="col-form-label">Minimum amount to convert redeem points (₹)</label>
                                                    <input type="text" name="minimum_amount_to_convert_redeem_points" id="minimum_amount_to_convert_redeem_points" value="<?php echo $row1['minimum_amount_to_convert_redeem_points'] ?>" class="form-control" placeholder="Minimum Amount (₹)" autocomplete="off" required>
                                                </div>
                                                <div class="col-sm-6">
                                                    <label for="redeem_points" class="col-form-label">Redeem points</label>
                                                    <input type="text" name="redeem_points" id="redeem_points" value="<?php echo $row1['redeem_points'] ?>" class="form-control" placeholder="Redeem Points" autocomplete="off" required>
                                                </div>
                                            </div>
                                            <div class="row">
                                                <div class="col-sm-12 text-center">
                                                    <label id="Error" style="color: red"></label>
                                                </div>
                                                <div class="col-sm-12">
                                                    <input type="submit" name="update" value="Update" class="btn btn-primary float-right">
                                                </div>
                                            </div>
                                        </form>
                                    </div>
                            <?php
                                }
                            ?>
                        </div>
                    </div>
                </div>
                <div class="row mt-2">
                    <div class="col-sm-12">
                        <div class="statbox widget box box-shadow">
                            <div class="widget-header">
                                <div class="row">
                                    <div class="col-xl-10 col-md-10 col-sm-10 col-10">
                                        <h4>All Redeem Offer</h4>
                                    </div>
                                    <?php
                                        if ((in_array("71", $accessUserArray)) || $control_id == 0){
                                    ?>
                                            <!-- <div class="col-xl-2 col-md-2 col-sm-2 col-2">
                                                <a class="btn btn-primary float-right mt-2" data-toggle="modal" data-target="#cityModal">Add New</a>
                                                <form method="post">
                                                    <div class="modal fade" id="cityModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
                                                        <div class="modal-dialog modal-dialog-centered modal-lg" role="document">
                                                            <div class="modal-content">
                                                                <div class="modal-header">
                                                                    <h5 class="modal-title" id="exampleModalLabel">Add Redeem Offer</h5>
                                                                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                                                        <svg aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-x"><line x1="18" y1="6" x2="6" y2="18"></line><line x1="6" y1="6" x2="18" y2="18"></line></svg>
                                                                    </button>
                                                                </div>
                                                                <div class="modal-body">
                                                                    <div class="row">
                                                                        <div class="col-sm-4">
                                                                            <label for="name" class="col-form-label">Name</label>
                                                                            <input type="text" name="name" id="name" class="form-control" placeholder="Name" autocomplete="off" required>
                                                                        </div>
                                                                        <div class="col-sm-4">
                                                                            <label for="image" class="col-form-label">Image</label>
                                                                            <input type="text" name="image" id="image" class="form-control" placeholder="Image" autocomplete="off" required>
                                                                        </div>
                                                                        <div class="col-sm-4">
                                                                            <label for="minimum_redeem_points" class="col-form-label">Min Redeem Points</label>
                                                                            <input type="number" name="minimum_redeem_points" id="minimum_redeem_points" class="form-control" placeholder="Min Redeem Points" autocomplete="off" required>
                                                                        </div>
                                                                    </div>
                                                                    <div class="row">
                                                                        <div class="col-sm-6">
                                                                            <label for="start_date" class="col-form-label">Start Date</label>
                                                                            <input type="date" name="start_date" id="start_date" class="form-control" placeholder="Start Date" autocomplete="off" required>
                                                                        </div>
                                                                        <div class="col-sm-6">
                                                                            <label for="end_date" class="col-form-label">End Date</label>
                                                                            <input type="date" name="end_date" id="end_date" class="form-control" placeholder="End Date" autocomplete="off" required>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                                <div class="modal-footer">
                                                                    <button class="btn" data-dismiss="modal"><i class="flaticon-cancel-12"></i> Discard</button>
                                                                    <button type="submit" name="add" class="btn btn-primary">Add</button>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </form>
                                            </div> -->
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
                                            <th>Name</th>
                                            <th>Image</th>
                                            <th>Min Redeem Points</th>
                                            <th>Start Date</th>
                                            <th>End Date</th>
                                            <?php
                                                if ((in_array("74", $accessUserArray)) || $control_id == 0){
                                            ?>
                                                    <th>Status</th>
                                            <?php
                                                }
                                            ?>
                                            <?php
                                                if ((in_array("72", $accessUserArray)) || $control_id == 0){
                                            ?>
                                                    <th>Actions</th>
                                            <?php
                                                }
                                            ?>
                                            <?php
                                                if ((in_array("73", $accessUserArray)) || $control_id == 0){
                                            ?>
                                                    <th>Clear User Redeem Points</th>
                                            <?php
                                                }
                                            ?>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php
                                            $sql = "SELECT * FROM redeem_points_offer";
                                            $result = $conn->query($sql);
                                            $count = 1;
                                            while($row = $result->fetch_assoc()){
                                                $redeem_offer_id = $row['id'];
                                                $status = '';

                                                if($row['status'] == "1")
                                                {
                                                    $status = "checked";
                                                }

                                        ?>
                                                <tr>
                                                    <td><?php echo $count++ ?></td>
                                                    <td><?php echo $row['name'];?></td>
                                                    <td><img src="<?php echo $row['image'];?>" alt="" style="height: 100px;width: 100px"></td>
                                                    <td><?php echo $row['minimum_redeem_points'];?></td>
                                                    <td><?php echo date('d-m-Y',strtotime($row['start_date']));?></td>
                                                    <td><?php echo date('d-m-Y',strtotime($row['end_date']));?></td>
                                                    <?php
                                                        if ((in_array("74", $accessUserArray)) || $control_id == 0){
                                                    ?>
                                                            <td class="no-content">
                                                                <label class="switch s-icons s-outline s-outline-success mr-2" style="margin-bottom: 0px !important">
                                                                    <input type="checkbox" <?php echo $status ?> id="redeemOfferStatus<?php echo $redeem_offer_id ?>" onclick="return redeemOfferStatus(<?php echo $redeem_offer_id ?>)">
                                                                    <span class="slider round"></span>
                                                                </label>
                                                            </td>
                                                    <?php
                                                        }
                                                    ?>
                                                    <?php
                                                        if ((in_array("72", $accessUserArray)) || $control_id == 0){
                                                    ?>
                                                            <td>
                                                                <ul class="table-controls">
                                                                    <li>
                                                                        <a data-toggle="modal" data-target="#cityModal<?php echo $redeem_offer_id ?>">
                                                                            <svg style="width: 28px;height: 28px" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-edit-2 p-1 br-6 mb-1">
                                                                                <path d="M17 3a2.828 2.828 0 1 1 4 4L7.5 20.5 2 22l1.5-5.5L17 3z"></path>
                                                                            </svg>
                                                                        </a>
                                                                        <form method="post">
                                                                            <div class="modal fade" id="cityModal<?php echo $redeem_offer_id ?>" tabindex="-1" role="dialog" aria-labelledby="cityLabel<?php echo $redeem_offer_id ?>" aria-hidden="true">
                                                                                <div class="modal-dialog modal-dialog-centered modal-lg" role="document">
                                                                                    <div class="modal-content">
                                                                                        <div class="modal-header">
                                                                                            <h5 class="modal-title" id="cityLabel<?php echo $redeem_offer_id ?>">Edit Redeem Points Offer</h5>
                                                                                            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                                                                                <svg aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-x"><line x1="18" y1="6" x2="6" y2="18"></line><line x1="6" y1="6" x2="18" y2="18"></line></svg>
                                                                                            </button>
                                                                                        </div>
                                                                                        <div class="modal-body">
                                                                                            <div class="row">
                                                                                                <input type="hidden" name="redeem_offer_id" value="<?php echo $redeem_offer_id ?>">
                                                                                                <div class="col-sm-4">
                                                                                                    <label for="name" class="col-form-label">Name</label>
                                                                                                    <input type="text" name="name" id="name<?php echo $redeem_offer_id;?>" value="<?php echo $row['name'] ?>" class="form-control" placeholder="Name" autocomplete="off" required>
                                                                                                </div>
                                                                                                <div class="col-sm-4">
                                                                                                    <label for="image" class="col-form-label">Image</label>
                                                                                                    <input type="text" name="image" id="image<?php echo $redeem_offer_id;?>" value="<?php echo $row['image'] ?>" class="form-control" placeholder="Image" autocomplete="off" required>
                                                                                                </div>
                                                                                                <div class="col-sm-4">
                                                                                                    <label for="minimum_redeem_points" class="col-form-label">Redeem Points</label>
                                                                                                    <input type="number" name="minimum_redeem_points" id="minimum_redeem_points<?php echo $redeem_offer_id;?>" value="<?php echo $row['minimum_redeem_points'] ?>" class="form-control" placeholder="Redeem Points" autocomplete="off" required>
                                                                                                </div>
                                                                                            </div>
                                                                                            <div class="row">
                                                                                                <div class="col-sm-6">
                                                                                                    <label for="start_date" class="col-form-label">Start Date</label>
                                                                                                    <input type="date" name="start_date" id="start_date<?php echo $redeem_offer_id;?>" value="<?php echo $row['start_date'] ?>" class="form-control" placeholder="Start Date" autocomplete="off" required>
                                                                                                </div>
                                                                                                <div class="col-sm-6">
                                                                                                    <label for="end_date" class="col-form-label">End Date</label>
                                                                                                    <input type="date" name="end_date" id="end_date<?php echo $redeem_offer_id;?>" value="<?php echo $row['end_date'] ?>" class="form-control" placeholder="End Date" autocomplete="off" required>
                                                                                                </div>
                                                                                            </div>
                                                                                        </div>
                                                                                        <div class="modal-footer">
                                                                                            <button class="btn" data-dismiss="modal"><i class="flaticon-cancel-12"></i> Discard</button>
                                                                                            <button type="submit" name="edit" class="btn btn-primary">Save</button>
                                                                                        </div>
                                                                                    </div>
                                                                                </div>
                                                                            </div>
                                                                        </form>
                                                                    </li>
                                                                    <!-- <li>
                                                                        <a data-toggle="modal" data-target="#cityDeleteModal<?php echo $redeem_offer_id ?>">
                                                                            <svg style="width: 28px;height: 28px" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-trash p-1 br-6 mb-1">
                                                                                <polyline points="3 6 5 6 21 6"></polyline>
                                                                                <path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"></path>
                                                                            </svg>
                                                                        </a>
                                                                        <form method="post">
                                                                            <div class="modal fade" id="cityDeleteModal<?php echo $redeem_offer_id ?>" tabindex="-1" role="dialog" aria-labelledby="cityDeleteLabel<?php echo $redeem_offer_id ?>" aria-hidden="true">
                                                                                <div class="modal-dialog modal-dialog-centered" role="document">
                                                                                    <div class="modal-content">
                                                                                        <div class="modal-header">
                                                                                            <h5 class="modal-title" id="cityDeleteLabel<?php echo $redeem_offer_id ?>">Delete Redeem Offer</h5>
                                                                                            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                                                                                <svg aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-x"><line x1="18" y1="6" x2="6" y2="18"></line><line x1="6" y1="6" x2="18" y2="18"></line></svg>
                                                                                            </button>
                                                                                        </div>
                                                                                        <div class="modal-body">
                                                                                            <p class="text-center">Are you sure to delete this redeem offer!</p>
                                                                                            <input type="hidden" name="redeem_offer_id" value="<?php echo $redeem_offer_id ?>">
                                                                                        </div>
                                                                                        <div class="modal-footer">
                                                                                            <button class="btn" data-dismiss="modal"><i class="flaticon-cancel-12"></i> Discard</button>
                                                                                            <button type="submit" name="delete" class="btn btn-primary">Delete</button>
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
                                                    <?php
                                                        if ((in_array("73", $accessUserArray)) || $control_id == 0){
                                                    ?>
                                                            <td>
                                                                <ul class="table-controls">
                                                                    <li>
                                                                        <a data-toggle="modal" class="btn btn-danger" data-target="#clearRedeemModal<?php echo $redeem_offer_id ?>">Clear User Redeem Points</a>
                                                                        <form method="post">
                                                                            <div class="modal fade" id="clearRedeemModal<?php echo $redeem_offer_id ?>" tabindex="-1" role="dialog" aria-labelledby="clearRedeemLabel<?php echo $redeem_offer_id ?>" aria-hidden="true">
                                                                                <div class="modal-dialog modal-dialog-centered modal-lg" role="document">
                                                                                    <div class="modal-content">
                                                                                        <div class="modal-header">
                                                                                            <h5 class="modal-title" id="clearRedeemLabel<?php echo $redeem_offer_id ?>">Clear User Redeem Points</h5>
                                                                                            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                                                                                <svg aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-x"><line x1="18" y1="6" x2="6" y2="18"></line><line x1="6" y1="6" x2="18" y2="18"></line></svg>
                                                                                            </button>
                                                                                        </div>
                                                                                        <div class="modal-body">
                                                                                            <p class="text-center">Are you sure to clear the user redeem points!</p>
                                                                                            <input type="hidden" name="redeem_offer_id" value="<?php echo $redeem_offer_id ?>">
                                                                                        </div>
                                                                                        <div class="modal-footer">
                                                                                            <button class="btn" data-dismiss="modal"><i class="flaticon-cancel-12"></i> Discard</button>
                                                                                            <button type="submit" name="clearUserRedeemPoints" class="btn btn-danger">Clear</button>
                                                                                        </div>
                                                                                    </div>
                                                                                </div>
                                                                            </div>
                                                                        </form>
                                                                    </li>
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