<?php
    include('include/connection.php');
    include('../api/password.php');

    $pageName = 'Add pre orders';
    $preorderActivation = 'active';
    $preorderToggle = 'true';

    $c_id = $_REQUEST['city_id'];
    $s_id = $_REQUEST['service_id'];
    $pre_order_id = $_REQUEST['pre_order_id'];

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

    if($pre_order_id == ""){
        header("Location: all-preorder.php");
    }else{
        $sql1 = "SELECT * FROM pre_orders WHERE pre_order_id='$pre_order_id'";
        $result1 = $conn->query($sql1);
        $row1 = $result1->fetch_assoc();
    }

    if(isset($_POST['add'])){
        $name = $_POST['name'];
        $city = $_POST['city'];
        $booking_start_date = $_POST['booking_start_date'];
        $booking_end_date = $_POST['booking_end_date'];
        $banner = $_POST['banner'];
        $service = $_POST['service'];
        $delivery_start_time = $_POST['delivery_start_time'];
        $delivery_end_time = $_POST['delivery_end_time'];

        $sql = "UPDATE pre_orders SET pre_order_name='$name',city_id='$city',booking_start_date='$booking_start_date',booking_end_date='$booking_end_date',banner_image='$banner',service_id='$service',delivery_start_time='$delivery_start_time',delivery_end_time='$delivery_end_time' WHERE pre_order_id='$pre_order_id'";
        if($conn->query($sql)==TRUE)
        {
            $sql = "DELETE FROM pre_order_delivery_date WHERE pre_order_id='$pre_order_id'";
            $conn->query($sql);

            $delivery_date_count = count($_POST['delivery_date']);
            for($i=0;$i<$delivery_date_count;$i++)
            {
                $delivery_date = $_POST['delivery_date'][$i];

                $sql = "INSERT INTO pre_order_delivery_date (date,pre_order_id) VALUES ('$delivery_date','$pre_order_id')";
                $conn->query($sql);
            }

            header("Location: all-preorder.php?msg=Updated!");
        }
    }
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1, shrink-to-fit=no">
    <title>pre orders | Moving Bazaar</title>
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
                                    <div class="col-xl-10 col-md-10 col-sm-10 col-10">
                                        <h4>Add pre orders <?php echo $city_name;?></h4>
                                    </div>
                                    <div class="col-xl-2 col-md-2 col-sm-2 col-2">
                                        <h4 style="float: right"><?php echo $service_name;?></h4>
                                    </div>
                                </div>
                            </div>
                            <div class="widget-content widget-content-area">
                                <form method="post" class="p-4">
                                    <div class="row mb-3">
                                        <div class="col-sm-6">
                                            <label for="name" class="col-form-lable">Pre Order Name</label>
                                            <input type="text" name="name" id="name" placeholder="Pre Order Name" class="form-control" value="<?php echo $row1['pre_order_name'];?>">
                                        </div>
                                        <div class="col-sm-6">
                                            <label for="city" class="col-form-lable">City</label>
                                            <select name="city" id="city" class="form-control" required>
                                                <option selected disabled>Select City</option>
                                                <?php
                                                    $sql = "SELECT * FROM city ORDER BY city_name ASC";
                                                    $result = $conn->query($sql);
                                                    while($row = $result->fetch_assoc()){
                                                        if($login_city_id != 0){
                                                            if($login_city_id == $row['city_id']){
                                                                $selected_city = "selected";
                                                            }else{
                                                                $selected_city = "disabled";
                                                            }
                                                        }else{
                                                            if($row['city_id'] == $row1['city_id']){
                                                                $selected_city = "selected";
                                                            }else{
                                                                $selected_city = "disabled";
                                                            }
                                                        }
                                                ?>
                                                        <option value="<?php echo $row['city_id'] ?>" <?php echo $selected_city;?>><?php echo $row['city_name'] ?></option>
                                                <?php
                                                    }
                                                ?>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="row mb-3">
                                        <div class="col-sm-6">
                                            <label for="name" class="col-form-lable">Booking Start Date</label>
                                            <input type="date" name="booking_start_date" id="booking_start_date" class="form-control" value="<?php echo $row1['booking_start_date'];?>">
                                        </div>
                                        <div class="col-sm-6">
                                            <label for="name" class="col-form-lable">Booking End Date</label>
                                            <input type="date" name="booking_end_date" id="booking_end_date" class="form-control" value="<?php echo $row1['booking_end_date'];?>">
                                        </div>
                                    </div>
                                    <div class="row mb-3">
                                        <div class="col-sm-6">
                                            <label for="name" class="col-form-lable">Banner Image</label>
                                            <input type="text" name="banner" id="banner" class="form-control" placeholder="Banner" value="<?php echo $row1['banner_image'];?>">
                                        </div>
                                        <div class="col-sm-6">
                                            <label for="name" class="col-form-lable">Service</label>
                                            <select name="service" id="service" class="form-control" required>
                                                <option selected disabled>Select Service</option>
                                                <?php
                                                    $sql = "SELECT * FROM service ORDER BY service_name ASC";
                                                    $result = $conn->query($sql);
                                                    while($row = $result->fetch_assoc()){
                                                        if($row1['service_id'] == $row['service_id']){
                                                            $selected_service = "selected";
                                                        }else{
                                                            $selected_service = "disabled";
                                                        }
                                                ?>
                                                        <option value="<?php echo $row['service_id'] ?>" <?php echo $selected_service;?>><?php echo $row['service_name'] ?></option>
                                                <?php
                                                    }
                                                ?>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="row mb-3">
                                        <div class="col-sm-6">
                                            <label for="delivery_start_time" class="col-form-lable">Delivery Start Time</label>
                                            <input type="time" name="delivery_start_time" id="delivery_start_time" class="form-control" value="<?php echo $row1['delivery_start_time'];?>">
                                        </div>
                                        <div class="col-sm-6">
                                            <label for="delivery_end_time" class="col-form-lable">Delivery End Time</label>
                                            <input type="time" name="delivery_end_time" id="delivery_end_time" class="form-control" value="<?php echo $row1['delivery_end_time'];?>">
                                        </div>
                                    </div>
                                    <div class="form-group" id="duplicate">
                                        <label for="delivery_start_time" class="col-form-lable">Delivery Date</label>
                                        <?php
                                            $sql5 = "SELECT * FROM pre_order_delivery_date WHERE pre_order_id='$pre_order_id'";
                                            $result5 = $conn->query($sql5);
                                            $count = 0;
                                            while($row5 = $result5->fetch_assoc())
                                            {
                                                if($count == 0)
                                                {
                                                    ?>
                                                        <div class="row mb-3">
                                                            <div class="col-sm-11">
                                                                <input type="date" name="delivery_date[]" class="form-control" value="<?php echo $row5['date'];?>" required>
                                                            </div>
                                                            <div class="col-sm-1">
                                                                <button type="button" name="add" id="add" class="btn btn-success">+</button>
                                                            </div>
                                                        </div>   
                                                    <?php
                                                }else{
                                                    ?>
                                                        <div class="row mb-3">
                                                            <div class="col-sm-11">
                                                                <input type="date" name="delivery_date[]" class="form-control" value="<?php echo $row5['date'];?>" required>
                                                            </div>
                                                            <div class="col-sm-1">
                                                                <button type="button" name="remove" class="btn btn-danger btn_remove" id="<?php echo $count;?>">X</button>
                                                            </div>
                                                        </div>   
                                                    <?php
                                                }
                                                $count++;
                                            }
                                        ?>
                                    </div>
                                    <div class="row">
                                        <div class="col-sm-12 text-center">
                                            <label id="Error" style="color: red"></label>
                                        </div>
                                        <div class="col-sm-12">
                                            <input type="submit" name="add" value="Add" class="btn btn-primary float-right" onclick="return preorderCheck()">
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
    <script src="plugins/bootstrap-select/bootstrap-select.min.js"></script>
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
        function showDeliveryType(value){
            if(value == 0){
                document.getElementById('displayClass').classList.remove('col-sm-4')
                document.getElementById('displayClass').classList.add('col-sm-12')
                document.getElementById('free').style.display = 'none'
                document.getElementById('amo').style.display = 'none'
                document.getElementById('per').style.display = 'none'
            } else{
                document.getElementById('displayClass').classList.add('col-sm-4')
                document.getElementById('displayClass').classList.remove('col-sm-12')
                document.getElementById('free').style.display = 'block'
                if(value == 1){
                    document.getElementById('per').style.display = 'block'
                    document.getElementById('amo').style.display = 'none'
                } else{
                    document.getElementById('amo').style.display = 'block'
                    document.getElementById('per').style.display = 'none'
                }
            }
        }
    </script>
    <script>
        var i = <?php echo $count;?>
        $('#add').click(function(){
            i++;
            $('#duplicate').append(
                '<div class="form-group" id="duplicate'+i+'"><div class="row"><div class="col-sm-11"><input type="date" name="delivery_date[]" class="form-control" required></div><div class="col-sm-1"><button type="button" name="remove" class="btn btn-danger btn_remove" id="'+i+'">X</button></div></div></div>'
            );
        });
        $(document).on('click', '.btn_remove', function(){  
            var button_id = $(this).attr("id");   
            $('#duplicate'+button_id+'').remove();  
        });
    </script>
</body>
</html>