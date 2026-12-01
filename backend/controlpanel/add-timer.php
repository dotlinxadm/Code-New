<?php
    include('include/connection.php');
    include('../api/password.php');

    $pageName = 'Timer Control';
    $timerActivation = 'active';
    $timerToggle = 'true';

    $sql1 = "SELECT * FROM timer_control";
    $result1 = $conn->query($sql1);
    $row1 = $result1->fetch_assoc();

    if($row1['status'] == 1){
        $timer_status = "checked";
    }else{
        $timer_status = "";
    }

    if(isset($_POST['add'])){
        $image = $_POST['image'];
        $end_date = $_POST['end_date'];
        $end_time = $_POST['end_time'];
        $description = $_POST['description'];
        
        $sql = "UPDATE timer_control SET image='$image',end_date='$end_date',end_time='$end_time',description='$description'";
        if($conn->query($sql)==TRUE)
        {
            header("Location: add-timer.php?msg=Timer Controls Updated!");
        }else{
            header("Location: add-timer.php?msg=Timer Controls Updation Failed!");
        }
    }
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1, shrink-to-fit=no">
    <title>Timer Control | Moving Bazaar</title>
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
                                        <h4>Timer Control</h4>
                                    </div>
                                    <div class="col-sm-2">
                                        <label class="switch s-icons s-outline s-outline-success mr-2" style="margin-top: 15px !important">
                                            <input type="checkbox" <?php echo $timer_status ?> id="recommendedStatus" onclick="return timerStatus()">
                                            <span class="slider round"></span>
                                        </label>
                                    </div>
                                </div>
                            </div>
                            <div class="widget-content widget-content-area">
                                <form method="post" class="p-4">

                                    <div class="row mb-3">
                                        <div class="col-sm-4">
                                            <label for="owner">Image</label>
                                            <input type="text" name="image" id="image" placeholder="Image URL" class="form-control" value="<?php echo $row1['image'];?>">
                                        </div>
                                        <div class="col-sm-4">
                                            <label for="end_date">End Date</label>
                                            <input type="date" name="end_date" id="end_date" placeholder="" class="form-control" value="<?php echo $row1['end_date'];?>">
                                        </div>
                                        <div class="col-sm-4">
                                            <label for="end_date">End Time</label>
                                            <input type="time" name="end_time" id="end_time" placeholder="" class="form-control" value="<?php echo $row1['end_time'];?>">
                                        </div>
                                        <div class="col-sm-12">
                                            <label for="category">Description</label>
                                            <input type="text" name="description" id="description" placeholder="Description" class="form-control" value="<?php echo $row1['description'];?>">
                                        </div>
                                    </div>

                                    <div class="row">
                                        <div class="col-sm-12 text-center">
                                            <label id="Error" style="color: red"></label>
                                        </div>
                                        <div class="col-sm-12">
                                            <input type="submit" name="add" value="Add" class="btn btn-primary float-right" onclick="return controlsCheck()">
                                        </div>
                                    </div>
                                </form>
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
    <script src="assets/js/custom.js"></script>
    <script src="assets/js/elements/custom-search.js"></script>
    <script src="plugins/notification/snackbar/snackbar.min.js"></script>
    <script src="assets/js/components/notification/custom-snackbar.js"></script>
    <script src="plugins/table/datatable/datatables.js"></script>
    <script src="plugins/bootstrap-select/bootstrap-select.min.js"></script>
    <script>
        $(document).ready(function() {
            App.init();
        });
    </script>
</body>
</html>