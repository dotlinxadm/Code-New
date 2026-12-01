<?php
    include('include/connection.php');

    $pageName = 'Timing Slab';
    $timeActivation = 'active';
    $timingToggle = 'true';

    // $sql4 = "SELECT * FROM admin_access_users WHERE login_id='$login_id' AND (admin_access_id=95 OR admin_access_id=96 OR admin_access_id=97 OR admin_access_id=98 OR admin_access_id=99)";
    // $result4 = $conn->query($sql4);
    // $totalCount = $result4->num_rows;
    // $accessUserArray = [];
    // if($totalCount || $control_id == 0){
    //     while($accessUserTable = $result4->fetch_assoc()){
    //         array_push($accessUserArray, $accessUserTable['admin_access_id']);
    //     }
    // }

	if ((!in_array("95", $accessUserArray)) && $control_id != 0){
        header("Location: dashboard.php?err=No access to view that page");
    }

    if(isset($_POST['add'])){

        $name = $_POST['name'];

        $sql = "INSERT INTO timing_slab (timing_name) VALUES ('$name')";
        if($conn->query($sql)==TRUE){
            header('Location: timing_slab.php?msg=Timing added!');
        }else{
            header('Location: timing_slab.php?msg=Timing added Failed!');
        }
    }

    if(isset($_POST['edit'])){

        $name = $_POST['name'];
        $timing_id = $_POST['timing_id'];

        $sql = "UPDATE timing_slab SET timing_name='$name' WHERE timing_slab_id='$timing_id'";
        if($conn->query($sql)==TRUE){
            header('Location: timing_slab.php?msg=Timing updated!');
        }else{
            header('Location: timing_slab.php?msg=Timing updation failed!');
        }
    }

    if(isset($_POST['delete'])){
        $timing_id = $_POST['timing_id'];

        $sql = "DELETE from timing_slab WHERE timing_slab_id='$timing_id'";
        if($conn->query($sql)==TRUE){
            header('Location: timing_slab.php?msg=Timing deleted!');
        }else{
            header('Location: timing_slab.php?msg=Timing deletion failed!');
        }
    }

    if(isset($_POST['update_map_timing'])){
        $timing_slab_id = $_POST['timing_id'];

        $sql = "DELETE FROM map_timing WHERE timing_slab_id='$timing_slab_id'";
        $conn->query($sql);
        
        for($i=0;$i < count($_POST['timing']);$i++){
            $my_timing = $_POST['timing'][$i];

            $sql = "INSERT INTO map_timing (timing_id,timing_slab_id) VALUES ('$my_timing','$timing_slab_id')";
            $conn->query($sql);
        }

        header('Location: timing_slab.php?msg=Updated!');
    }
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1, shrink-to-fit=no">
    <title>Timing Slab | Moving Bazaar</title>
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
                                    <div class="col-xl-6 col-md-6 col-sm-6 col-6">
                                        <h4>All Timing Slab</h4>
                                    </div>
                                    <?php 
                                        if($control_id != 2){
                                            ?>
                                                <!-- <div class="col-xl-2 col-md-2 col-sm-2 col-2">
                                                    <form method="post">
                                                        <a class="btn btn-outline-dark" href="export_timing.php?login_id=<?php echo $login_id ?>">Timing<img src="assets/img/icon/download.png" alt=""></a>
                                                    </form>
                                                </div> -->
                                            <?php
                                        }
                                    ?>
                                    <?php
                                        if ((in_array("96", $accessUserArray)) || $control_id == 0){
                                    ?>
                                            <div class="col-xl-2 col-md-2 col-sm-2 col-2">
                                                <a class="btn btn-primary float-right mt-2" data-toggle="modal" data-target="#cityModal">Add New Slab</a>
                                                <form method="post">
                                                    <div class="modal fade" id="cityModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
                                                        <div class="modal-dialog modal-dialog-centered modal-lg" role="document">
                                                            <div class="modal-content">
                                                                <div class="modal-header">
                                                                    <h5 class="modal-title" id="exampleModalLabel">Add Timing</h5>
                                                                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                                                        <svg aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-x"><line x1="18" y1="6" x2="6" y2="18"></line><line x1="6" y1="6" x2="18" y2="18"></line></svg>
                                                                    </button>
                                                                </div>
                                                                <div class="modal-body">
                                                                    <div class="row">
                                                                        <div class="col-sm-12">
                                                                            <label for="name" class="col-form-label">Timing Slab Name</label>
                                                                            <input type="text" name="name" id="name" class="form-control" placeholder="Timing Slab Name" autocomplete="off">
                                                                            <p id="errorMsg" class="ErrorMes"></p>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                                <div class="modal-footer">
                                                                    <button class="btn" data-dismiss="modal"><i class="flaticon-cancel-12"></i> Discard</button>
                                                                    <input type="submit" name="add" class="btn btn-primary" onclick="return checkTiming(event)" value="Add" />
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </form>
                                            </div>
                                    <?php
                                        }
                                    ?>
                                    <?php
                                        if ((in_array("99", $accessUserArray)) || $control_id == 0){
                                    ?>
                                            <div class="col-xl-2 col-md-2 col-sm-2 col-2">
                                                <a href="timing.php" class="btn btn-primary float-right mt-2">View All Timing</a>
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
                                            <th>Slab ID</th>
                                            <th>Name</th>
                                            <?php
                                                if (in_array("97", $accessUserArray) || in_array("98", $accessUserArray) || $control_id == 0){
                                            ?>
                                                    <th class="no-content">Actions</th>
                                            <?php
                                                }
                                            ?>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php
                                            $sql = "SELECT * FROM timing_slab";
                                            $result = $conn->query($sql);
                                            $count=1;
                                            while($row = $result->fetch_assoc()){
                                                $timing_slab_id = $row['timing_slab_id'];
                                        ?>
                                                <tr>
                                                    <td><?php echo $count++ ?></td>
                                                    <td><?php echo $row['timing_slab_id'] ?></td>
                                                    <td><?php echo $row['timing_name'] ?></td>
                                                    <?php
                                                        if (in_array("97", $accessUserArray) || in_array("98", $accessUserArray) || $control_id == 0){
                                                    ?>
                                                            <td>
                                                                <ul class="table-controls">
                                                                    <?php
                                                                        if (in_array("97", $accessUserArray) || $control_id == 0){
                                                                    ?>
                                                                            <li>
                                                                                <a data-toggle="modal" data-target="#cityModal<?php echo $row['timing_slab_id'] ?>">
                                                                                    <svg style="width: 28px;height: 28px" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-edit-2 p-1 br-6 mb-1">
                                                                                        <path d="M17 3a2.828 2.828 0 1 1 4 4L7.5 20.5 2 22l1.5-5.5L17 3z"></path>
                                                                                    </svg>
                                                                                </a>
                                                                                <form method="post">
                                                                                    <div class="modal fade" id="cityModal<?php echo $row['timing_slab_id'] ?>" tabindex="-1" role="dialog" aria-labelledby="cityLabel<?php echo $row['timing_slab_id'] ?>" aria-hidden="true">
                                                                                        <div class="modal-dialog modal-dialog-centered modal-lg" role="document">
                                                                                            <div class="modal-content">
                                                                                                <div class="modal-header">
                                                                                                    <h5 class="modal-title" id="cityLabel<?php echo $row['timing_slab_id'] ?>">Edit Timing Slab</h5>
                                                                                                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                                                                                        <svg aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-x"><line x1="18" y1="6" x2="6" y2="18"></line><line x1="6" y1="6" x2="18" y2="18"></line></svg>
                                                                                                    </button>
                                                                                                </div>
                                                                                                <div class="modal-body">
                                                                                                    <div class="row">
                                                                                                        <div class="col-sm-12">
                                                                                                            <label for="name" class="col-form-label">Timing Slab Name</label>
                                                                                                            <input type="text" name="name" id="name<?php echo $row['timing_slab_id'] ?>" class="form-control" placeholder="Timing Slab Name" autocomplete="off" value="<?php echo $row['timing_name'] ?>">
                                                                                                            <input type="hidden" name="timing_id" value="<?php echo $row['timing_slab_id'] ?>">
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
                                                                    <?php
                                                                        }
                                                                    ?>
                                                                     <?php
                                                                        if (in_array("97", $accessUserArray) || $control_id == 0){
                                                                    ?>
                                                                            <li>
                                                                                <a class="btn btn-success" data-toggle="modal" data-target="#mapTimingModal<?php echo $row['timing_slab_id'] ?>">
                                                                                    Timeslot Mapping
                                                                                </a>
                                                                                <form method="post">
                                                                                    <div class="modal fade" id="mapTimingModal<?php echo $row['timing_slab_id'] ?>" tabindex="-1" role="dialog" aria-labelledby="mapTimingLabel<?php echo $row['timing_slab_id'] ?>" aria-hidden="true">
                                                                                        <div class="modal-dialog modal-dialog-centered modal-lg" role="document">
                                                                                            <div class="modal-content">
                                                                                                <div class="modal-header">
                                                                                                    <h5 class="modal-title" id="mapTimingLabel<?php echo $row['timing_slab_id'] ?>"><?php echo $row['timing_name'] ?> Map Timing</h5>
                                                                                                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                                                                                        <svg aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-x"><line x1="18" y1="6" x2="6" y2="18"></line><line x1="6" y1="6" x2="18" y2="18"></line></svg>
                                                                                                    </button>
                                                                                                </div>
                                                                                                <div class="modal-body">
                                                                                                    <div class="row">
                                                                                                        <div class="col-sm-12">
                                                                                                            <select name="timing[]" id="timing" class="form-control selectpicker" multiple data-live-search="true" title="Select Timing" data-selected-text-format="count" displayName="timings" required>
                                                                                                                <?php
                                                                                                                    $sql4 = "SELECT * FROM timing WHERE login_id=1 ORDER BY intime ASC";
                                                                                                                    $result4 = $conn->query($sql4);
                                                                                                                    while($row4 = $result4->fetch_assoc())
                                                                                                                    {
                                                                                                                        $timing_id = $row4['timing_id'];
                                                                                                                        $selected_timing = "";

                                                                                                                        $sql3 = "SELECT * FROM map_timing WHERE timing_id='$timing_id' AND timing_slab_id='$timing_slab_id'";
                                                                                                                        $result3 = $conn->query($sql3);
                                                                                                                        if($result3->num_rows > 0){
                                                                                                                            $selected_timing = "selected";
                                                                                                                        }
                                                                                                                        ?>
                                                                                                                            <option value="<?php echo $row4['timing_id'];?>" <?php echo $selected_timing;?>><?php echo $row4['timing_name'];?> - <?php echo $row4['intime'].' - '. $row4['outtime'];?></option>
                                                                                                                        <?php
                                                                                                                    }
                                                                                                                ?>
                                                                                                            </select>
                                                                                                            <input type="hidden" name="timing_id" value="<?php echo $row['timing_slab_id'] ?>">
                                                                                                        </div>
                                                                                                    </div>
                                                                                                </div>
                                                                                                <div class="modal-footer">
                                                                                                    <button class="btn" data-dismiss="modal"><i class="flaticon-cancel-12"></i> Discard</button>
                                                                                                    <button type="submit" name="update_map_timing" class="btn btn-primary">Save</button>
                                                                                                </div>
                                                                                            </div>
                                                                                        </div>
                                                                                    </div>
                                                                                </form>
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
    <script src="plugins/bootstrap-select/bootstrap-select.min.js"></script>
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
            "lengthMenu": [200, 250, 300, 350],
            "pageLength": 200 
        });
    </script>
</body>
</html>