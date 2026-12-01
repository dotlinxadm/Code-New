<?php
    include('include/connection.php');

    $pageName = 'Combo';
    $shopActivation = 'active';
    $shopToggle = 'true';

    if ((!in_array("44", $accessUserArray)) && $control_id != 0){
        header("Location: dashboard.php?err=No access to that page");
    }

    $id = $_REQUEST['id'];
    $login_id = $_REQUEST['login_id'];

    $sql = "SELECT * FROM combos WHERE combo_id='$id'";
    $result = $conn->query($sql);
    $row = $result->fetch_assoc();

    if(isset($_POST['update'])){
        $name = $_POST['name'];
        $image = $_POST['image'];
        $price = $_POST['price'];
        $packing_charge = $_POST['packing_charge'];

        $sql = "UPDATE combos SET combo_name='$name',combo_image='$image',combo_price='$price',packing_charge='$packing_charge' WHERE combo_id='$id'";
        if($conn->query($sql)==TRUE){

            $sql1 = "DELETE FROM combo_products WHERE combo_id='$id'";
            if($conn->query($sql1)==TRUE){
                for($i=0;$i < count($_POST['products']);$i++)
                {
                    $product_id = $_POST['products'][$i];
                    $variation = $_POST['variation'][$i];

                    $sql = "INSERT INTO combo_products (combo_id,combo_product_id,variation_id) VALUES ('$id','$product_id','$variation')";
                    $conn->query($sql);
                }
            }
            header("Location: combos.php?login_id=$login_id&msg=Combo updated!");
        }
    }
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1, shrink-to-fit=no">
    <title>Combos | Moving Bazaar</title>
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
                                        <h4>Edit Combo</h4>
                                    </div>
                                    <div class="col-xl-2 col-md-2 col-sm-2 col-2">
                                        <h4 style="float: right"><?php echo $service_name;?></h4>
                                    </div>
                                </div>
                            </div>
                            <div class="widget-content widget-content-area">
                                <form method="post" class="p-4">
                                    <div class="row">
                                        <div class="col-sm-6">
                                            <label for="name" class="col-form-label">Combo Name</label>
                                            <input type="text" name="name" id="combo_name<?php echo $row['combo_id'] ?>" class="form-control" placeholder="Combo Name" autocomplete="off" value="<?php echo $row['combo_name'] ?>" onkeyup="editcheckCombo(this.value, <?php echo $row['combo_id'] ?>)">
                                            <p id="editErrorMsg<?php echo $row['combo_id'] ?>" class="ErrorMes"></p>
                                            <input type="hidden" name="combo_id" value="<?php echo $row['combo_id'] ?>">
                                        </div>
                                        <div class="col-sm-6">
                                            <label for="name" class="col-form-label">Image (596 * 701)</label>
                                            <input type="text" name="image" id="combo_image<?php echo $row['combo_id'] ?>" class="form-control" placeholder="Combo Image (596 * 701)" value="<?php echo $row['combo_image'] ?>" autocomplete="off">
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="col-sm-6">
                                            <label for="packing_charge" class="col-form-label">Packing Charge</label>
                                            <input type="number" name="packing_charge" id="packing_charge" class="form-control" placeholder="Packing Charge" autocomplete="off" value="<?php echo $row['packing_charge'] ?>">
                                        </div> 
                                        <div class="col-sm-6">
                                            <label for="name" class="col-form-label">Price</label>
                                            <input type="number" name="price" id="combo_price<?php echo $row['combo_id'];?>" value="<?php echo $row['combo_price'];?>" class="form-control" placeholder="Price" autocomplete="off">
                                        </div>
                                    </div>
                                    <div class="form-group" id="duplicate">
                                        <?php
                                            $sql2 = "SELECT * FROM combo_products WHERE combo_id='$id'";
                                            $result2 = $conn->query($sql2);
                                            $count = 0;
                                            while($row2 = $result2->fetch_assoc())
                                            {
                                                $combo_product_id = $row2['combo_product_id'];
                                                if($count == 0)
                                                {
                                                    ?>
                                                        <div class="row mb-3">
                                                            <div class="col-sm-6">
                                                                <label for="name" class="col-form-label">Products</label>
                                                                <select name="products[]" id="combo_product" class="form-control" onchange="getVariation(this.value, 0)">
                                                                    <option value="" selected value disabled>Select Product</option>
                                                                    <?php
                                                                        $sql3 = "SELECT * FROM product WHERE login_id='$login_id' AND product_status='1'";
                                                                        $result3 = $conn->query($sql3);
                                                                        while($row3 = $result3->fetch_assoc())
                                                                        {
                                                                            $selected_combos = '';
                                                                            if($row3['product_id'] == $row2['combo_product_id'])
                                                                            {
                                                                                $selected_combos = "selected";
                                                                            }
                                                                            ?>
                                                                                <option value="<?php echo $row3['product_id'];?>" <?php echo $selected_combos;?>><?php echo $row3['product_name'];?></option>
                                                                            <?php
                                                                        }
                                                                    ?>
                                                                </select>
                                                            </div>
                                                            <div class="col-sm-5">
                                                                <label for="name" class="col-form-label">Variation</label>
                                                                <select name="variation[]" id="variation0" class="form-control" autocomplete="off" required>
                                                                    <option value="" selected value disabled>Select Product</option>
                                                                    <?php
                                                                        $sql3 = "SELECT * FROM product_variation WHERE product_id='$combo_product_id'";
                                                                        $result3 = $conn->query($sql3);
                                                                        while($row3 = $result3->fetch_assoc())
                                                                        {
                                                                            $vari = $row3['product_variation_unit_id'];

                                                                            $sql4 = "SELECT * FROM unit WHERE unit_id='$vari'";
                                                                            $result4 = $conn->query($sql4);
                                                                            $row4 = $result4->fetch_assoc();

                                                                            $product_variation_unit_id = $row3['product_variation_unit_id'];

                                                                            $selected_variation = '';
                                                                            if($row3['product_variation_id'] == $row2['variation_id'])
                                                                            {
                                                                                $selected_variation = "selected";
                                                                            }
                                                                            ?>
                                                                                <option value="<?php echo $row3['product_variation_id'];?>" <?php echo $selected_variation;?>><?php echo $row3['product_variation_name'].'-'.$row4['unit_name'];?></option>
                                                                            <?php
                                                                        }
                                                                    ?>
                                                                </select>
                                                            </div>
                                                            <div class="col-sm-1">
                                                                <button type="button" style="margin-top: 35px;" name="add" id="add" class="btn btn-success">+</button>
                                                            </div>
                                                        </div>
                                                    <?php
                                                }else{
                                                    ?>
                                                        <div id="duplicate<?php echo $count ?>">
                                                            <div class="row mb-3">
                                                                <div class="col-sm-6">
                                                                    <select name="products[]" id="combo_product" class="form-control" onchange="getVariation(this.value, <?php echo $count ?>)">
                                                                        <option value="" selected value disabled>Select Product</option>
                                                                        <?php
                                                                            $sql3 = "SELECT * FROM product WHERE login_id='$login_id' AND product_status='1'";
                                                                            $result3 = $conn->query($sql3);
                                                                            while($row3 = $result3->fetch_assoc())
                                                                            {
                                                                                $selected_combos = '';
                                                                                if($row3['product_id'] == $row2['combo_product_id'])
                                                                                {
                                                                                    $selected_combos = "selected";
                                                                                }
                                                                                ?>
                                                                                    <option value="<?php echo $row3['product_id'];?>" <?php echo $selected_combos;?>><?php echo $row3['product_name'];?></option>
                                                                                <?php
                                                                            }
                                                                        ?>
                                                                    </select>
                                                                </div>
                                                                <div class="col-sm-5">
                                                                    <select name="variation[]" id="variation<?php echo $count ?>" class="form-control" autocomplete="off" required>
                                                                        <option value="" selected value disabled>Select Product</option>
                                                                        <?php
                                                                            $sql3 = "SELECT * FROM product_variation WHERE product_id='$combo_product_id'";
                                                                            $result3 = $conn->query($sql3);
                                                                            while($row3 = $result3->fetch_assoc())
                                                                            {
                                                                                $vari = $row3['product_variation_unit_id'];

                                                                                $sql4 = "SELECT * FROM unit WHERE unit_id='$vari'";
                                                                                $result4 = $conn->query($sql4);
                                                                                $row4 = $result4->fetch_assoc();

                                                                                $product_variation_unit_id = $row3['product_variation_unit_id'];

                                                                                $selected_combos = '';
                                                                                if($row3['product_variation_id'] == $row2['variation_id'])
                                                                                {
                                                                                    $selected_combos = "selected";
                                                                                }
                                                                                ?>
                                                                                    <option value="<?php echo $row3['product_variation_id'];?>" <?php echo $selected_combos;?>><?php echo $row3['product_variation_name'].'-'.$row4['unit_name'];?></option>
                                                                                <?php
                                                                            }
                                                                        ?>
                                                                    </select>
                                                                </div>
                                                                <div class="col-sm-1">
                                                                    <button type="button" name="remove" class="btn btn-danger btn_remove" id="<?php echo $count ?>">X</button>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    <?php
                                                }
                                                $count++;
                                            }
                                        ?>
                                    </div>
                                    <div class="row">
                                        <div class="col-sm-10"></div>
                                        <div class="col-sm-2">
                                            <input type="submit" value="update" name="update" class="btn btn-success" style="width: 100%">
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
        var i = 0;
        $('#add').click(function(){
            i++;
            $('#duplicate').append(
                '<div class="form-group" id="duplicate'+i+'"><div class="row"><div class="col-sm-6"><select name="products[]" id="combo_product'+i+'" class="form-control" title="Select Product" displayName="products" onchange="getVariation(this.value, '+i+')"><option value="" selected value disabled>Select Product</option><?php $sql = "SELECT * FROM product WHERE login_id='$login_id' AND product_status='1'"; $result = $conn->query($sql);while($row = $result->fetch_assoc()) { ?><option value="<?php echo $row['product_id'];?>"><?php echo $row['product_name'];?></option><?php } ?></select></div><div class="col-sm-5"><select name="variation[]" id="variation'+i+'" class="form-control"><option value="" selected value disabled>Select Variation</option></select></div><div class="col-sm-1"><button type="button" name="remove" class="btn btn-danger btn_remove" id="'+i+'">X</button></div></div></div>'
            );
        });
        $(document).on('click', '.btn_remove', function(){  
            var button_id = $(this).attr("id");   
            $('#duplicate'+button_id+'').remove();  
        });
    </script>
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
</body>
</html>