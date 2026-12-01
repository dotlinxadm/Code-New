<?php
    include('include/connection.php');
    include('../api/password.php');

    $pageName = 'Control';
    $controlActivation = 'active';
    $controlToggle = 'true';

    $shop_id = $_REQUEST['login_id'];

    if(isset($_POST['upload'])){
        $file = $_FILES['file_upload']['tmp_name'];

        $handle = fopen($file, "r");
        $c = 0;
        while(($filesop = fgetcsv($handle, 1000, ",")) !== false)
        {
            $product_id = $filesop[0];
            $product_name = $filesop[1];
            $product_image = $filesop[2];
            $product_cat_id = $filesop[3];
            $product_type = $filesop[4];// Veg, Non Veg
            $product_percentage = $filesop[5];
            $product_packing_charge = $filesop[6];
            $product_description = $filesop[7];

            if($c != 0){
                if($product_name){
                    $sql = "UPDATE product SET product_name='$product_name' WHERE product_id='$product_id'";
                    $conn->query($sql);
                }
                if($product_image){
                    $sql1 = "UPDATE product SET product_image='$product_image' WHERE product_id='$product_id'";
                    $conn->query($sql1);
                }
                if($product_cat_id){
                    $sql2 = "UPDATE product SET category_id='$product_cat_id' WHERE product_id='$product_id'";
                    $conn->query($sql2);
                }
                if($product_type){
                    $sql3 = "UPDATE product SET product_type='$product_type' WHERE product_id='$product_id'";
                    $conn->query($sql3);
                }
                if($product_percentage){
                    $sql4 = "UPDATE product SET percentage='$product_percentage' WHERE product_id='$product_id'";
                    $conn->query($sql4);
                }
                if($product_packing_charge){
                    $sql5 = "UPDATE product SET packing_charge='$product_packing_charge' WHERE product_id='$product_id'";
                    $conn->query($sql5);
                }
                if($product_description){
                    $sql6 = "UPDATE product SET product_description='$product_description' WHERE product_id='$product_id'";
                    $conn->query($sql6);
                }
            }
            $c++;
        }
        header("location: editProductUpload.php?login=$shop_id&msg=Upload Success!");
    }
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1, shrink-to-fit=no">
    <title>Edit Product Upload | Moving Bazaar</title>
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
                                        <h4>Edit Product File Upload (In CSV File)</h4>
                                    </div>
                                </div>
                            </div>
                            <div class="widget-content widget-content-area">
                                <form method="post" enctype="multipart/form-data">

                                    <div class="row mt-3 mb-3">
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