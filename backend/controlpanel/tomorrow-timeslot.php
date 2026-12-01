<?php
    include('include/connection.php');
    include('../api/password.php');

    $pageName = 'Time Slot';
    $timeslotActivation = 'active';
    $timeslotToggle = 'true';

    // $sql4 = "SELECT * FROM admin_access_users WHERE login_id='$login_id' AND admin_access_id=138";
    // $result4 = $conn->query($sql4);
    // $totalCount = $result4->num_rows;
    // $accessUserArray = [];
    // if($totalCount || $control_id == 0){
    //     while($accessUserTable = $result4->fetch_assoc()){
    //         array_push($accessUserArray, $accessUserTable['admin_access_id']);
    //     }
    // }

	if ((!in_array("138", $accessUserArray)) && $control_id != 0){
        header("Location: dashboard.php?err=No access to view that page");
    }

    $c_id = $s_id = '';

    if(!empty($_REQUEST['city_id'])){
        $c_id = $_REQUEST['city_id'];
    }
    if(!empty($_REQUEST['service_id'])){
        $s_id = $_REQUEST['service_id'];
    }

    if($login_city_id !=0){
        $c_id = $login_city_id;
    }
    
    if($c_id !=""){
        $sql = "SELECT * FROM city WHERE city_id='$c_id'";
        $result = $conn->query($sql);
        if($result->num_rows < 1){
            header("Location: shop.php");
        }else{
            $row = $result->fetch_assoc();

            $city_name = $row['city_name'];
        }
    }
    if($s_id !=""){
        $sql = "SELECT * FROM service WHERE service_id='$s_id'";
        $result = $conn->query($sql);
        if($result->num_rows < 1){
            header("Location: shop.php");
        }else{
            $row = $result->fetch_assoc();

            $service_name = $row['service_name'];
        }
    }

    if(isset($_POST['add'])){
        $count = count($_POST['intime']);

        $sql = "DELETE FROM tommorrow_timeslot";
        $conn->query($sql);

        for($i=0;$i<$count;$i++)
        {
            $intime = $_POST['intime'][$i];
            $outtime = $_POST['outtime'][$i];

            $sql = "INSERT INTO tommorrow_timeslot (intime,outtime) VALUES ('$intime','$outtime')";
            if($conn->query($sql)==TRUE)
            {
                header("Location: tomorrow-timeslot.php?msg=updated!");
            }else{
                header("Location: tomorrow-timeslot.php?msg=fail!");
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
    <title>Time Slot | Moving Bazaar</title>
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
                                        <h4>Add Tomorrow Timeslot</h4>
                                    </div>
                                </div>
                            </div>
                            <div class="widget-content widget-content-area">
                                <form method="post" class="p-4">
                                    <div class="form-group" id="duplicate">
                                    <?php
                                        $sql = "SELECT * FROM tommorrow_timeslot";
                                        $result = $conn->query($sql);
                                        $count = 0;
                                        if($result->num_rows > 0)
                                        {
                                            while($row = $result->fetch_assoc())
                                            {
                                                if($count == 0)
                                                {
                                                    ?>
                                                        
                                                        <div class="row mb-3">
                                                            <div class="col-sm-5">
                                                                <input type="time" name="intime[]" class="form-control" placeholder="In Time" value="<?php echo $row['intime'];?>" required>
                                                            </div>
                                                            <div class="col-sm-5">
                                                                <input type="time" name="outtime[]" class="form-control" placeholder="Out Time" value="<?php echo $row['outtime'];?>" required>
                                                            </div>
                                                            <div class="col-sm-1">
                                                                <button type="button" name="add" id="add" class="btn btn-success">+</button>
                                                            </div>
                                                        </div>
                                                    <?php
                                                }else{
                                                    ?>
                                                        <div class="form-group" id="duplicate<?php echo $count;?>">
                                                            <div class="row mb-3">
                                                                <div class="col-sm-5">
                                                                    <input type="time" name="intime[]" class="form-control" placeholder="In Time" value="<?php echo $row['intime'];?>" required>
                                                                </div>
                                                                <div class="col-sm-5">
                                                                    <input type="time" name="outtime[]" class="form-control" placeholder="Out Time" value="<?php echo $row['outtime'];?>" required>
                                                                </div>
                                                                <div class="col-sm-1">
                                                                    <button type="button" name="remove" class="btn btn-danger btn_remove" id="<?php echo $count;?>">X</button>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    <?php
                                                }
                                                $count++;
                                            }

                                        }else{
                                            ?>
                                                <div class="form-group" id="duplicate">
                                                    <div class="row mb-3">
                                                        <div class="col-sm-5">
                                                            <input type="time" name="intime[]" class="form-control" placeholder="In Time" required>
                                                        </div>
                                                        <div class="col-sm-5">
                                                            <input type="time" name="outtime[]" class="form-control" placeholder="Out Time" required>
                                                        </div>
                                                        <div class="col-sm-1">
                                                            <button type="button" name="add" id="add" class="btn btn-success">+</button>
                                                        </div>
                                                    </div>
                                                </div>
                                            <?php
                                        }
                                    ?>
                                    
                                    </div>
                                    
                                    <div class="row">
                                        <div class="col-sm-12 text-center">
                                            <label id="Error" style="color: red"></label>
                                        </div>
                                        <div class="col-sm-12">
                                            <input type="submit" name="add" value="Add" class="btn btn-primary float-right" onclick="return shopCheck()">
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
        var i = <?php echo $count ?>;
        $('#add').click(function(){
            i++;
            $('#duplicate').append(
                '<div class="form-group" id="duplicate'+i+'"><div class="row"><div class="col-sm-5"><input type="time" name="intime[]" class="form-control" placeholder="In Time" required></div><div class="col-sm-5"><input type="time" name="outtime[]" class="form-control" placeholder="Out Time" required></div><div class="col-sm-1"><button type="button" name="remove" class="btn btn-danger btn_remove" id="'+i+'">X</button></div></div></div>'
            );
        });
        $(document).on('click', '.btn_remove', function(){  
            var button_id = $(this).attr("id");   
            $('#duplicate'+button_id+'').remove();  
        });
    </script>
</body>
</html>