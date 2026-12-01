<?php
    include('include/connection.php');
    date_default_timezone_set("Asia/Dubai");

    $pageName = 'Add Address';
    $createConnectOrderActivation = 'active';
    $createConnectOrderToggle = 'true';

    $date = date('Y-m-d');
    $time = date("H:i:s");

    if(isset($_POST['add'])){
        $user_phone_number = '+91'.$_POST['user_phone_number'];
        $user_id = $_POST['user_id'];
        $user_name = $_POST['user_name'];
        $shop_name = $_POST['shop_name'];
        $user_email = $_POST['user_email'];
        $user_address_name = $_POST['user_address_name'];
        $user_address_details = $_POST['user_address_details'];
        $user_address_latitude = $_POST['user_address_latitude'];
        $user_address_longitude = $_POST['user_address_longitude'];

        if($user_id){
            $sql = "UPDATE user SET shop_name='$shop_name',user_name='$user_name',user_email='$user_email' WHERE user_id='$user_id'";
            if($conn->query($sql) === TRUE){
                $sql = "INSERT INTO user_address (user_id,user_address_name,user_address_details,user_address_latitude,user_address_longitude) VALUES ('$user_id','$user_address_name','$user_address_details','$user_address_latitude','$user_address_longitude')";
                if($conn->query($sql) === TRUE){
                    header("Location: create-connect-batch-order.php?msg=Updated");
                }
            }
        } else{
            $sql = "INSERT INTO user (user_phone_number,user_name,shop_name,user_email,user_registration_date) VALUES ('$user_phone_number','$user_name','$shop_name','$user_email','$date')";
            if($conn->query($sql) === TRUE){
                $inserted_id = $conn->insert_id;

                $randomid = mt_rand(1000,9999);
                $my_referal_code = "MOVINGBAZAAR".$randomid.$inserted_id;

                $sql = "UPDATE user SET my_referal='$my_referal_code' WHERE user_id='$inserted_id'";
                if($conn->query($sql) === TRUE){
                    $sql = "INSERT INTO user_address (user_id,user_address_name,user_address_details,user_address_latitude,user_address_longitude) VALUES ('$inserted_id','$user_address_name','$user_address_details','$user_address_latitude','$user_address_longitude')";
                    if($conn->query($sql) === TRUE){
                        header("Location: create-connect-batch-order.php?msg=Updated");
                    }
                }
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
    <title>Add Address | Moving Bazaar</title>
    <link rel="icon" type="image/x-icon" href="assets/img/favicon.png"/>
    <!-- <meta http-equiv="refresh" content="20"> -->
    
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

        input::-webkit-outer-spin-button,
        input::-webkit-inner-spin-button {
            -webkit-appearance: none;
            margin: 0;
        }
  
        /* input[type=number] {
            -moz-appearance: textfield;
        } */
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
                                        <h4>Add Address</h4>
                                    </div>
                                </div>
                            </div>
                            <div class="widget-content widget-content-area">
                                <form class="p-4" method="post" enctype="multipart/form-data">
                                    <div class="row">
                                        <div class="col-sm-6">
                                            <label for="user_phone_number">Enter Mobile Number</label>
                                            <input type="text" class="form-control" name="user_phone_number" id="user_phone_number" placeholder="Enter Mobile Number" onkeyup="checkMobileNumber(this.value)" required>
                                        </div>
                                        <div class="col-sm-6">
                                            <label for="user_name">Shop Name</label>
                                            <input type="text" class="form-control" name="shop_name" id="shop_name" placeholder="Shop Name" required autocomplete="Off">
                                        </div>
                                    </div>
                                    <div class="row mt-2">
                                        <div class="col-sm-6">
                                            <label for="user_name">Username</label>
                                            <input type="text" class="form-control" name="user_name" id="user_name" placeholder="Username" required autocomplete="Off">
                                            <input type="hidden" name="user_id" id="user_id" class="form-control" required>
                                        </div>
                                        <div class="col-sm-6">
                                            <label for="user_email">Email</label>
                                            <input type="email" class="form-control" name="user_email" id="user_email" placeholder="Email" autocomplete="Off">
                                        </div>
                                    </div>
                                    <div class="row mt-2">
                                        <div class="col-sm-6">
                                            <label for="user_address_name">Address Name</label>
                                            <input type="text" class="form-control" name="user_address_name" id="user_address_name" placeholder="Address Name (Ex: Home, Work, ...)" required>
                                        </div>
                                        <div class="col-sm-6">
                                            <label for="user_address_details">Address Details</label>
                                            <input type="text" class="form-control" name="user_address_details" id="user_address_details" placeholder="Address Details" required autocomplete="Off">
                                        </div>
                                    </div>
                                    <div class="row mt-2">
                                        <div class="col-sm-6">
                                            <label for="user_address_latitude">Address Latitude</label>
                                            <input type="text" class="form-control" name="user_address_latitude" id="user_address_latitude" placeholder="Address Latitude" required autocomplete="Off">
                                        </div>
                                        <div class="col-sm-6">
                                            <label for="user_address_longitude">Address Longitude</label>
                                            <input type="text" class="form-control" name="user_address_longitude" id="user_address_longitude" placeholder="Address Longitude" required autocomplete="Off">
                                        </div>
                                    </div>
                                    <div class="row mt-2">
                                        <div class="col-sm-12">
                                            <input type="submit" name="add" value="Add" class="btn btn-primary float-right">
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

        function checkMobileNumber(mobile){
            var mobile = '+91' + mobile

            if(mobile != ''){
                $.ajax({
                    method: 'POST',
                    url: "ajax/checkMobileNumber.php",
                    data: {'phone': mobile},
                    success: function(result){
                        let output = JSON.parse(result)
                        if(output.status){
                            document.getElementById('user_id').value = output.user_id
                            document.getElementById('user_name').value = output.user_name
                            document.getElementById('user_email').value = output.user_email
                        } else{
                            document.getElementById('user_id').value = ''
                            document.getElementById('user_name').value = ''
                            document.getElementById('user_email').value = ''
                        }
                    },
                    error: function(error){
                        console.error(error);
                    }
                })
            } else{
                document.getElementById('user_id').value = ''
                document.getElementById('user_name').value = ''
                document.getElementById('user_email').value = ''
            }
        }
    </script>
</body>
</html>