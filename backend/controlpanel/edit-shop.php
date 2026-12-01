<?php
    include('include/connection.php');
    include('../api/password.php');
    ini_set('display_errors','off');
    date_default_timezone_set("Asia/Dubai");
    $date = date('Y-m-d');
	$time = date('H:i:s');

    $pageName = 'Shop';
    $shopActivation = 'active';
    $shopToggle = 'true';

    if ($control_id != 0){
        header("Location: dashboard.php?err=No access to that page");
    }

    $shop_id = $_REQUEST['id'];

    $sql = "SELECT * FROM shop WHERE shop_id='$shop_id'";
    $result = $conn->query($sql);
    $num_rows = $result->num_rows;

    if($num_rows > 0){
        $row = $result->fetch_assoc();
        
        $login_id = $row['login_id'];
        $service_id = $row['service_id'];
        $owner_id = $row['owner_id'];
        $image = $row['shop_image'];
        $shop_location = $row['shop_location'];
        $banner_image = $row['banner_image'];
        $open_time = $row['open_time'];
        $close_time = $row['close_time'];
        $packing_charge = $row['packing_charge'];
        $tax = $row['tax'];
        $latitude = $row['latitude'];
        $longitude = $row['longitude'];
        $license = $row['license'];
        // $delivery_charge = $row['delivery_charge'];
        // $minimum_distance = $row['minimum_distance'];
        // $increment = $row['increment'];
        $delivery_type = $row['delivery_type'];
        $free_delivery = $row['free_delivery'];
        $percentage = $row['percentage'];
        $amount = $row['amount'];
        $cuisines = $row['cuisine_id'];
        $brandId = $row['top_brand_id'];
        $preparation_time = $row['preparation_time'];
        $max_preparation_time = $row['max_preparation_time'];
        $shop_address = $row['shop_address'];
        $shop_description = $row['shop_description'];
        $minimum_order = $row['minimum_order'];
        $serviceable_range = $row['serviceable_range'];
        $for_two = $row['for_two'];
        $deal = $row['deal'];
        $title_web = $row['title_web'];
        $keyword_web = $row['keyword_web'];
        $tag_web = $row['tag_web'];
        $schema_web = $row['schema_web'];
        $url_web = $row['url_web'];

        $cuisines = ltrim(rtrim($cuisines, ','), ',');

        $cuisines = explode(',', $cuisines);
        
        $sql1 = "SELECT * FROM login WHERE login_id='$login_id'";
        $result1 = $conn->query($sql1);
        $row1 = $result1->fetch_assoc();

        $city_id1 = $row1['city_id'];
        $area_id = $row1['area_id'];
        $shop_name = $row1['login_name'];
        $username = $row1['username'];
        $shop_phone = $row1['login_phone_number'];
        $shop_email = $row1['email'];
        
        $packingCheck = $product_packing_checkCheck = $taxCheck = '';
        if($row['packing_check'] == "1"){
            $packingCheck = "checked";
        }

        if($row['product_packing_check'] == "1"){
            $product_packing_checkCheck = "checked";
        }

        if($row['tax_check'] == "1"){
            $taxCheck = "checked";
        }

    }else{
        header("Location: shop.php?err=Unable to fetch data!");
    }

    if(isset($_POST['add'])){
        $name = mysqli_real_escape_string($conn, $_POST['name']);
        $service = $_POST['service'];
        $owner = 0;
        $image = $_POST['image'];
        $username = mysqli_real_escape_string($conn, $_POST['username']);
        $phone = $_POST['phone'];
        $email = $_POST['email'];
        $password = $_POST['password'];
        $address = mysqli_real_escape_string($conn,$_POST['address']);

        if($_POST['area'] !=""){
            $area_id = $_POST['area'];
        }

        if($login_city_id ==0){
            $city = $_POST['city'];
        }else{
            $city = $login_city_id;
        }

        $sql = "UPDATE login SET login_name='$name',city_id='$city',area_id='$area_id',username='$username',login_phone_number='$phone',email='$email' WHERE login_id='$login_id'";
        if($conn->query($sql) === TRUE){
            $sql = "SELECT * FROM login WHERE username='$username'";
            $result = $conn->query($sql);
            $row = $result->fetch_assoc();

            $login_id = $row['login_id'];

            $sql = "UPDATE shop SET city_id='$city',area_id='$area_id',service_id='$service',shop_image='$image',shop_address='$address' WHERE shop_id='$shop_id'";
            if($conn->query($sql) === TRUE){
                header('Location: shop.php?msg=Shop updated!');
            }else{
                header("location: shop.php?msg=$sql");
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
                                        <h4>Edit Shop</h4>
                                    </div>
                                </div>
                            </div>
                            <div class="widget-content widget-content-area">
                                <form method="post" class="p-4">
                                    <div class="row mb-3">
                                        <?php
                                            if($login_city_id !=0){
                                                ?>
                                                    <div class="col-sm-6">
                                                <?php
                                            }else{
                                                ?> <div class="col-sm-12"> <?php
                                            }
                                        ?>
                                            <label for="name">Shop Name</label>
                                            <input type="text" name="name" id="name" value="<?php echo $shop_name;?>" class="form-control" placeholder="Shop Name" autocomplete="off" required>
                                        </div>
                                    <?php
                                    if($login_city_id == 0){
                                        ?>
                                            <div class="col-sm-6 mt-3">
                                                <label for="city">City</label>
                                                <select name="city" id="city" class="form-control" onchange="getArea(this.value)" required>
                                                    <option selected disabled>Select City</option>
                                                    <?php
                                                        $sql = "SELECT * FROM city ORDER BY city_name ASC";
                                                        $result = $conn->query($sql);
                                                        while($row = $result->fetch_assoc()){
                                                            $selected_city = "";
                                                            if($row['city_id'] == $city_id1){
                                                                $selected_city = "selected";
                                                            }else{
                                                                if($login_city_id !=0){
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
                                            <div class="col-sm-6 mt-3">
                                                <label for="area">Zone</label>
                                                <select name="area" id="area" class="form-control" required>
                                                    <option selected disabled>Select Zone</option>
                                                    <?php
                                                        $sql3 = "SELECT * FROM area";
                                                        $result3 = $conn->query($sql3);
                                                        while($row3 = $result3->fetch_assoc()){
                                                            $area_login_id = $row3['login_id'];
                                                            $selected_area = "";
                                                            $sql4 = "SELECT * FROM login WHERE login_id='$area_login_id'";
                                                            $result4 = $conn->query($sql4);
                                                            $row4 = $result4->fetch_assoc();
                                                
                                                            if($city_id1 == $row4['city_id']){

                                                                if($area_id == $area_login_id){
                                                                    $selected_area = "selected";
                                                                }

                                                                ?>
                                                                    <option value="<?php echo $area_login_id;?>" <?php echo $selected_area;?>><?php echo $row3['area_name'];?></option>
                                                                <?php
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
                                                    <option selected disabled>Select Zone</option>
                                                    <?php
                                                        $sql3 = "SELECT * FROM area";
                                                        $result3 = $conn->query($sql3);
                                                        while($row3 = $result3->fetch_assoc()){
                                                            $area_login_id = $row3['login_id'];
                                                            $selected_area = "";
                                                            $sql4 = "SELECT * FROM login WHERE login_id='$area_login_id'";
                                                            $result4 = $conn->query($sql4);
                                                            $row4 = $result4->fetch_assoc();
                                                
                                                            if($city_id1 == $row4['city_id']){

                                                                if($area_id == $area_login_id){
                                                                    $selected_area = "selected";
                                                                }

                                                                ?>
                                                                    <option value="<?php echo $area_login_id;?>" <?php echo $selected_area;?>><?php echo $row3['area_name'];?></option>
                                                                <?php
                                                            }
                                                        }
                                                    ?>
                                                </select>
                                            </div>
                                <?php
                                    }
                                    ?>
                                        <div class="col-sm-6 mt-3">
                                            <label for="service">Market</label>
                                            <select name="service" id="service" class="form-control" required>
                                                <option selected disabled>Select Market</option>
                                                <?php
                                                    $sql = "SELECT * FROM service ORDER BY service_name ASC";
                                                    $result = $conn->query($sql);
                                                    while($row = $result->fetch_assoc()){
                                                        $selected_service = "";
                                                        if($row['service_id'] == $service_id){
                                                            $selected_service = "selected";
                                                        }
                                                ?>
                                                        <option value="<?php echo $row['service_id'] ?>" <?php echo $selected_service;?>><?php echo $row['service_name'] ?></option>
                                                <?php
                                                    }
                                                ?>
                                            </select>
                                        </div>
                                        <div class="col-sm-6 mt-3">
                                            <label for="email">Email</label>
                                            <input type="email" name="email" id="email" placeholder="Enter email" value="<?php echo $shop_email;?>" class="form-control" autocomplete="off" required>
                                        </div>
                                    </div>
                                    <div class="row mb-3">
                                        <div class="col-sm-12 mt-3">
                                            <label for="image">Image (512 * 512)</label>
                                            <input type="text" name="image" id="image" placeholder="Image (512 * 512)" value="<?php echo $image;?>" class="form-control" autocomplete="off" required>
                                        </div>
                                    </div>
                                    <div class="row mb-3">
                                        <div class="col-sm-6">
                                            <label for="username" class="col-form-label">User Name</label>
                                            <input type="text" name="username" id="username" class="form-control" value="<?php echo $username;?>" placeholder="User Name" autocomplete="off" onkeyup="checkUsername(this.value)" requrired>
                                            <label id="ErrorMes" style="padding: 10px 0px 0px 10px;"></label>
                                        </div>
                                        <div class="col-sm-6">
                                            <label for="phone" class="col-form-label">Phone Number</label>
                                            <input type="number" name="phone" id="phone" class="form-control" value="<?php echo $shop_phone;?>" placeholder="Phone Number" autocomplete="off" required>
                                        </div>
                                    </div>
                                    <div class="row mb-3 mt-3">
                                        <div class="col-sm-12">
                                            <label for="address">Address</label>
                                            <textarea name="address" id="address" cols="30" rows="10" class="form-control" placeholder="Address" required><?php echo $shop_address;?></textarea>
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="col-sm-12 text-center">
                                            <label id="Error" style="color: red"></label>
                                        </div>
                                        <div class="col-sm-12">
                                            <input type="submit" name="add" value="Update" class="btn btn-primary float-right">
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
        let value = <?php echo $delivery_type;?>;
        window.addEventListener('load', (event) => {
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
        })
    </script>
    <script>
        var i = <?php echo $count?>;
        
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