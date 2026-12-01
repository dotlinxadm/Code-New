<?php
    include('include/connection.php');

    $pageName = 'Control';
    $controlActivation = 'active';
    $controlToggle = 'true';

    $shop_id = $_REQUEST['login_id'];

    if(isset($_POST['upload'])){
        $file = $_FILES['file_upload']['tmp_name'];
        // $shop_id = $_POST['shop'];

        $handle = fopen($file, "r");
        $c = 0;
        while(($filesop = fgetcsv($handle, 1000, ",")) !== false)
        {
            $product_name = mysqli_real_escape_string($conn, $filesop[0]);
            $product_image = mysqli_real_escape_string($conn, $filesop[1]);
            $cat_id = $filesop[2];
            $service_id = $filesop[3];
            $product_type = mysqli_real_escape_string($conn, $filesop[4]);
            $percentage = $filesop[5];
            $product_description = mysqli_real_escape_string($conn, $filesop[6]);
            $packing_charge = $filesop[7];

            if($c != 0){
                $sql = "INSERT INTO product (category_id,login_id,service_id,product_name,product_image,product_type,percentage,product_description,packing_charge) VALUES ('$cat_id','$shop_id','$service_id','$product_name','$product_image','$product_type','$percentage','$product_description','$packing_charge')";
                if($conn->query($sql) ==TRUE){
                    $product_id = $conn->insert_id;
                    
                    // $sql = "INSERT INTO product_timing (timing_id,login_id,product_id) VALUES ('1','$shop_id','$product_id')";
                    // $conn->query($sql);

                    $sql5 = "SELECT * FROM map_timing WHERE timing_slab_id='1'";
                    $result5 = $conn->query($sql5);
                    while($row5 = $result5->fetch_assoc()){
                        $timingId = $row5['timing_id'];

                        $sql6 = "INSERT INTO product_timing (timing_id,login_id,product_id) VALUES ('$timingId','$shop_id','$product_id')";
                        $conn->query($sql6);
                    }

                    header("location: product_upload.php?msg=Upload Success!");
                }else{
                    header("location: product_upload.php?msg=Upload Failed!");
                }
            }
            $c++;
        }
    }
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1, shrink-to-fit=no">
    <title>Product Upload | Moving Bazaar</title>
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
                                        <h4>Product File Upload (In CSV File)</h4>
                                    </div>
                                </div>
                            </div>
                            <div class="widget-content widget-content-area">
                                <form method="post" enctype="multipart/form-data">

                                    <div class="row mt-3 mb-3">
                                        <!-- <div class="col-sm-4">
                                            <select class="form-control" name="shop" id="shop">
                                                <option selected value disabled>Select Shop</option>
                                                <?php
                                                    $sql = "SELECT * FROM login WHERE control=2";
                                                    $result = $conn->query($sql);
                                                    while($row = $result->fetch_assoc()){
                                                        $login_id = $row['login_id'];
                                                ?>
                                                        <option value="<?php echo $row['login_id'] ?>"><?php echo $row['login_name'] ?></option>
                                                <?php
                                                    }
                                                ?>
                                            </select>
                                        </div> -->
                                        <div class="col-sm-4">
                                            <input class="form-control" type="file" name="file_upload" id="file_upload">
                                        </div>
                                        <div class="col-sm-4 mt-2">
                                            <input type="submit" value="Upload" name="upload">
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