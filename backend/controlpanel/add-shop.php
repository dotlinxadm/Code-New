<?php
    include('include/connection.php');
    include('../api/password.php');
    date_default_timezone_set("Asia/Dubai");
    $date = date('Y-m-d');
	$time = date('H:i:s');

    $pageName = 'Shop';
    $shopActivation = 'active';
    $shopToggle = 'true';

    $s_id = $_REQUEST['service_id'];
    $area_id = $_REQUEST['area_id'];

    if($control_id == 0){
        $c_id = $_REQUEST['city_id'];
    }else{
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
        $name = mysqli_real_escape_string($conn, $_POST['name']);
        $owner = 0;
        $image = $_POST['image'];
        $username = mysqli_real_escape_string($conn, $_POST['username']);
        $phone = $_POST['phone'];
        $email = $_POST['email'];
        $password = $_POST['password'];
        $area = $_POST['area'];
        $address = mysqli_real_escape_string($conn,$_POST['address']);

        if($c_id ==""){ $city = $_POST['city']; }else{ $city = $c_id; }

        if($s_id ==""){ $service = $_POST['service']; }else{ $service = $s_id; }

        $responce = json_decode(generatePass($conn,$password));

        if($control_id == 5){
            $city = $login_city_id;
            $area = $login_id;
        }

        if($area == ""){
            if($area_id !=""){
                $area = $area_id;
            }else{
                $area = 0;
            }
        }

        if($responce->status){
            $decrypted = $responce->password;
            $cipher = $responce->cipher;

            $sql = "INSERT INTO login (login_name,city_id,area_id,username,login_phone_number,email,password,cipher,control) VALUES ('$name','$city','$area','$username','$phone','$email','$decrypted','$cipher','2')";
            if($conn->query($sql) === TRUE){
                $login_id = $conn->insert_id;
                $vendorId = 'MB_'.$login_id;

                $sql = "INSERT INTO shop (login_id,vendor_id,city_id,area_id,service_id,owner_id,shop_image,shop_address) VALUES ('$login_id','$vendorId','$city','$area','$service','$owner','$image','$address')";
                if($conn->query($sql) === TRUE){
                    header('Location: shop.php?msg=Shop added!');
                }else{
                    $sql11 = "DELETE FROM login WHERE login_id='$login_id'";
                    $conn->query($sql11);
                    header("Location: shop.php?msg=$sql");
                }
            }else{
                header("Location: shop.php?msg=$sql");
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
    <title>Shop | Moving Bazaar</title>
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
                                        <h4>Add Shop <?php echo $city_name;?></h4>
                                    </div>
                                    <div class="col-xl-2 col-md-2 col-sm-2 col-2">
                                        <h4 style="float: right"><?php echo $service_name;?></h4>
                                    </div>
                                </div>
                            </div>
                            <div class="widget-content widget-content-area">
                                <form method="post" class="p-4">
                                    <div class="row mb-3">
                                        <?php
                                            if(($c_id=="" && $s_id =="") || ($c_id!="" && $s_id!="") || $control_id == 5){
                                                ?> <div class="col-sm-12"> <?php
                                            }else{
                                                ?> <div class="col-sm-6"> <?php
                                            }
                                        ?>
                                            <label for="name">Shop Name</label>
                                            <input type="text" name="name" id="name" class="form-control" placeholder="Shop Name" autocomplete="off" required>
                                        </div>
                                        <?php
                                            if(!$c_id || $control_id == 1){
                                                if($control_id == 0 || $control_id == 6){
                                                    ?>
                                                        <div class="col-sm-6">
                                                            <label for="city">City</label>
                                                            <select name="city" id="city" class="form-control" onchange="getArea(this.value)" required>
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
                                                                        }
                                                                ?>
                                                                        <option value="<?php echo $row['city_id'] ?>" <?php echo $selected_city;?>><?php echo $row['city_name'] ?></option>
                                                                <?php
                                                                    }
                                                                ?>
                                                            </select>
                                                        </div>
                                                    <?php
                                                }
                                                ?>
                                                    <div class="col-sm-6">
                                                        <label for="area">Zone</label>
                                                        <select name="area" id="area" class="form-control" required>
                                                            <?php
                                                                if($control_id == 0){
                                                                    ?>
                                                                        <option selected disabled>Select City</option>
                                                                    <?php
                                                                }else{
                                                                    ?>
                                                                        <option selected disabled>Select Zone</option>
                                                                    <?php
                                                                    $sql3 = "SELECT * FROM area";
                                                                    $result3 = $conn->query($sql3);
                                                                    while($row3 = $result3->fetch_assoc()){
                                                                        $area_login_id = $row3['login_id'];

                                                                        $sql4 = "SELECT * FROM login WHERE login_id='$area_login_id'";
                                                                        $result4 = $conn->query($sql4);
                                                                        $row4 = $result4->fetch_assoc();

                                                                        if($c_id == $row4['city_id']){

                                                                            ?>
                                                                                <option value="<?php echo $area_login_id;?>" <?php echo $selected_area;?>><?php echo $row3['area_name'];?></option>
                                                                            <?php
                                                                        }
                                                                    }
                                                                }
                                                            ?>
                                                        </select>
                                                    </div>
                                                <?php
                                            }
                                            if($control_id == 6){
                                        ?>
                                                <div class="col-sm-6">
                                                    <label for="area">Zone</label>
                                                    <select name="area" id="area" class="form-control" required>
                                                        <?php
                                                            if($control_id == 0){
                                                                ?>
                                                                    <option selected disabled>Select City</option>
                                                                <?php
                                                            }else{
                                                                ?>
                                                                    <option selected disabled>Select Zone</option>
                                                                <?php
                                                                $sql3 = "SELECT * FROM area";
                                                                $result3 = $conn->query($sql3);
                                                                while($row3 = $result3->fetch_assoc()){
                                                                    $area_login_id = $row3['login_id'];

                                                                    $sql4 = "SELECT * FROM login WHERE login_id='$area_login_id'";
                                                                    $result4 = $conn->query($sql4);
                                                                    $row4 = $result4->fetch_assoc();

                                                                    if($c_id == $row4['city_id']){

                                                                        ?>
                                                                            <option value="<?php echo $area_login_id;?>" <?php echo $selected_area;?>><?php echo $row3['area_name'];?></option>
                                                                        <?php
                                                                    }
                                                                }
                                                            }
                                                        ?>
                                                    </select>
                                                </div>
                                        <?php
                                            }
                                            if($s_id==""){
                                                ?>
                                                    <div class="col-sm-6">
                                                        <label for="service">Market</label>
                                                        <select name="service" id="service" class="form-control" required>
                                                            <option selected disabled>Select Market</option>
                                                            <?php
                                                                $sql = "SELECT * FROM service ORDER BY service_name ASC";
                                                                $result = $conn->query($sql);
                                                                while($row = $result->fetch_assoc()){
                                                            ?>
                                                                    <option value="<?php echo $row['service_id'] ?>"><?php echo $row['service_name'] ?></option>
                                                            <?php
                                                                }
                                                            ?>
                                                        </select>
                                                    </div>
                                                    
                                                <?php
                                            }
                                        ?>

                                        <div class="col-sm-6">
                                            <label for="email">Email</label>
                                            <input type="email" name="email" id="email" placeholder="Enter Email" class="form-control" autocomplete="off" required>
                                        </div>
                                    </div>
                                    <div class="row mb-3">
                                        <div class="col-sm-6">
                                            <label for="image">Image (512 * 512)</label>
                                            <input type="text" name="image" id="image" placeholder="Image (512 * 512)" class="form-control" autocomplete="off" required>
                                        </div>
                                        <div class="col-sm-6">
                                            <label for="phone" class="col-form-label">Phone Number</label>
                                            <input type="text" name="phone" id="phone" class="form-control" placeholder="Phone Number" autocomplete="off" required>
                                        </div>
                                    </div>
                                    <div class="row mb-3">
                                        <div class="col-sm-6">
                                            <label for="username" class="col-form-label">User Name</label>
                                            <input type="text" name="username" id="username" class="form-control" placeholder="User Name" autocomplete="off" onkeyup="checkUsername(this.value)" requrired>
                                            <label id="ErrorMes" style="padding: 10px 0px 0px 10px;"></label>
                                        </div>
                                        <div class="col-sm-6">
                                            <label for="password" class="col-form-label">Password</label>
                                            <input type="password" name="password" id="password" class="form-control" placeholder="Password" autocomplete="off" required>
                                        </div>
                                    </div>
                                    <div class="row mb-3">
                                        <div class="col-sm-12">
                                            <textarea name="address" cols="30" rows="10" class="form-control" placeholder="Address" required></textarea>
                                        </div>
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
        var i = 0;
        $('#add').click(function(){
            i++;
            $('#duplicate').append(
                '<div id="duplicate'+i+'" class="row mb-2"><div class="col-sm-4"><input type="text" name="dayname[]" class="form-control" placeholder="Day Name"></div><div class="col-sm-3"><input type="time" name="opening_time[]" class="form-control" placeholder="Opening Time"></div><div class="col-sm-3"><input type="time" name="closing_time[]" class="form-control" placeholder="Closing_time"></div><div class="col-sm-1"><button type="button" name="remove" class="btn btn-danger btn_remove" id="'+i+'">X</button></div></div>'
            );
        });
        $(document).on('click', '.btn_remove', function(){
            var button_id = $(this).attr("id");
            $('#duplicate'+button_id+'').remove();
        });
    </script>
</body>
</html>