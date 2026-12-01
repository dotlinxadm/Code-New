<?php
    include('include/connection.php');
    include('../api/password.php');
    date_default_timezone_set("Asia/Dubai");
    $date = date('Y-m-d');
	$time = date('H:i:s');

    $pageName = 'Add pre orders';
    $preorderActivation = 'active';
    $preorderToggle = 'true';

    $c_id = $_REQUEST['city_id'];
    $s_id = $_REQUEST['service_id'];
    $preorder_shop_id = $_REQUEST['preorder_shop_id'];
    $pre_order_id = $_REQUEST['pre_order_id'];

    $sql = "SELECT  * FROM preorder_shop WHERE preorder_shop_id='$preorder_shop_id'";
    $result = $conn->query($sql);
    $row = $result->fetch_assoc();

    $shop_login_id = $row['shop_id'];

    $sql6 = "SELECT * FROM login WHERE login_id='$shop_login_id'";
    $result6 = $conn->query($sql6);
    $row6 = $result6->fetch_assoc();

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

        $product = $_POST['product'];
        $discription = $_POST['discription'];

        $sql1 = "SELECT product_name,login_id FROM product WHERE product_id='$product'";
        $result1 = $conn->query($sql1);
        $row1 = $result1->fetch_assoc();

        $productName = $row1['product_name'];
        $proLoginId = $row1['login_id'];

        $sql1 = "SELECT login_name FROM login WHERE login_id='$proLoginId'";
        $result1 = $conn->query($sql1);
        $row1 = $result1->fetch_assoc();

        $shopName = $row1['login_name'];

        $fullName = $shopName.'('.$productName.')';
        
        $sql = "INSERT INTO pre_orders_product (pre_order_id,preorder_shop_id,product_id,description) VALUES ('$pre_order_id','$preorder_shop_id','$product','$discription')";
        if($conn->query($sql)==TRUE)
        {
            $sql = "SELECT * FROM pre_orders_product ORDER BY pre_orders_product_id DESC LIMIT 1";
            $result = $conn->query($sql);
            $row = $result->fetch_assoc();

            $pre_orders_product_id = $row['pre_orders_product_id'];

            $variation_count = count($_POST['variation']);

            for($i=0;$i<$variation_count;$i++)
            {
                $variation = $_POST['variation'][$i];
                $amount = $_POST['amount'][$i];

                $sql = "INSERT INTO preorder_product_variation (pre_orders_product_id,variation,amount) VALUES ('$pre_orders_product_id','$variation','$amount')";
                $conn->query($sql);
            }

            $sql3 = "INSERT INTO updated_by (updated_by,date,time,comment,description,control) VALUES ('$fullName preorder product added by $control_name', '$date', '$time', 'Preorder Product', 'Add Preorder Product', '$control_id')";
            $conn->query($sql3);
            header("Location: preorder-shop.php?msg=Updated!");
        }
    }

    if(isset($_POST['delete'])){
        $pre_orders_product_id = $_POST['pre_orders_product_id'];
        $product = $_POST['product_id'];

        $sql1 = "SELECT product_name,login_id FROM product WHERE product_id='$product'";
        $result1 = $conn->query($sql1);
        $row1 = $result1->fetch_assoc();

        $productName = $row1['product_name'];
        $proLoginId = $row1['login_id'];

        $sql1 = "SELECT login_name FROM login WHERE login_id='$proLoginId'";
        $result1 = $conn->query($sql1);
        $row1 = $result1->fetch_assoc();

        $shopName = $row1['login_name'];

        $fullName = $shopName.'('.$productName.')';

        $sql4 = "DELETE FROM pre_orders_product WHERE pre_orders_product_id='$pre_order_id'";    
        if($conn->query($sql4)==TRUE){
            $sql = "DELETE FROM preorder_product_variation WHERE pre_orders_product_id='$pre_order_id'";
            if($conn->query($sql)==TRUE){
                $sql3 = "INSERT INTO updated_by (updated_by,date,time,comment,description,control) VALUES ('$fullName preorder product deleted by $control_name', '$date', '$time', 'Preorder Product', 'Delete Preorder Product', '$control_id')";
                $conn->query($sql3);

                header("Location: preorder-product.php?login_id=$login_id&msg=Preorder Deleted!");
            }else{
                header("Location: preorder-product.php?login_id=$login_id&msg=Preorder Deleted!");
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
                                        <h4>Add Preorders Product <?php echo $city_name;?></h4>
                                    </div>
                                    <div class="col-xl-2 col-md-2 col-sm-2 col-2">
                                        <h4 style="float: right"><?php echo $service_name;?></h4>
                                    </div>
                                </div>
                            </div>
                            <div class="widget-content widget-content-area">
                                <form method="post" class="p-4">
                                    <div class="row mb-3">
                                        <div class="col-sm-12">
                                            <select name="product" id="product" class="form-control">
                                                <option value="" selected value disabled>Select Product</option>
                                                <?php
                                                    $sql = "SELECT * FROM product WHERE login_id='$shop_login_id'";
                                                    $result = $conn->query($sql);
                                                    while($row = $result->fetch_assoc())
                                                    {
                                                        $selected_product = "";
                                                        $product_id = $row['product_id'];

                                                        $sql2 = "SELECT * FROM pre_orders_product WHERE product_id='$product_id' AND preorder_shop_id='$preorder_shop_id' AND pre_order_id='$pre_order_id'";
                                                        $result2 = $conn->query($sql2);
                                                        if($result2->num_rows > 0){
                                                            $selected_product = "disabled";
                                                        }
                                                        ?>
                                                            <option value="<?php echo $row['product_id'];?>" <?php echo $selected_product;?>><?php echo $row['product_name'];?></option>
                                                        <?php
                                                    }
                                                ?>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="row mb-3">
                                        <div class="col-sm-12">
                                            <textarea name="discription" id="discription" class="form-control" cols="30" rows="5" placeholder="Description"></textarea>
                                        </div>
                                    </div>
                                    <div class="form-group" id="duplicate">
                                        <div class="row mb-3">
                                            <div class="col-sm-5">
                                                <input type="text" name="variation[]" class="form-control" placeholder="Variation" required>
                                            </div>
                                            <div class="col-sm-5">
                                                <input type="text" name="amount[]" class="form-control" placeholder="Amount" required>
                                            </div>
                                            <div class="col-sm-2">
                                                <button type="button" name="add" id="add" class="btn btn-success">+</button>
                                            </div>
                                        </div>           
                                    </div>
                                    <div class="row">
                                        <div class="col-sm-12 text-center">
                                            <label id="Error" style="color: red"></label>
                                        </div>
                                        <div class="col-sm-12">
                                            <input type="submit" name="add" value="Add" class="btn btn-primary float-right" onclick="return preorderproductCheck()">
                                        </div>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="row mt-5">
                    <div class="col-sm-12">
                        <div class="statbox widget box box-shadow">
                            <div class="widget-header">
                                <div class="row">
                                    <div class="col-xl-10 col-md-10 col-sm-10 col-10">
                                        <h4>All Product <?php echo ' - '.$row6['login_name']; ?></h4>
                                    </div>
                                </div>
                            </div>
                            <div class="widget-content widget-content-area">
                                <table id="zero-config" class="table dt-table-hover" style="width:100%">
                                    <thead>
                                        <tr>
                                            <th>#</th>
                                            <th>Pre Order Name</th>
                                            <th>Product Name</th>
                                            <th>Banner</th>
                                            <th>Description</th>
                                            <th>Variation</th>
                                            <th class="no-content">Actions</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php
                                            $sql = "SELECT * FROM pre_orders_product WHERE preorder_shop_id='$preorder_shop_id' AND pre_order_id='$pre_order_id'";
                                            $result = $conn->query($sql);
                                            $count = 1;
                                            while($row = $result->fetch_assoc()){

                                                $pre_order_id = $row['pre_order_id'];
                                                $product_id = $row['product_id'];
                                                $pre_orders_product_id = $row['pre_orders_product_id'];
                                                $preorder_shop_id = $row['preorder_shop_id'];

                                                $sql1 = "SELECT * FROM pre_orders WHERE pre_order_id='$pre_order_id'";
                                                $result1 = $conn->query($sql1);
                                                $row1 = $result1->fetch_assoc();

                                                $sql2 = "SELECT * FROM product WHERE product_id='$product_id'";
                                                $result2 = $conn->query($sql2);
                                                $row2 = $result2->fetch_assoc();

                                                $sql3 = "SELECT * FROM preorder_shop WHERE preorder_shop_id='$preorder_shop_id'";
                                                $result3 = $conn->query($sql3);
                                                $row3 = $result3->fetch_assoc();
                                        ?>
                                                <tr>
                                                    <td><?php echo $count++ ?></td>
                                                    <td><?php echo $row1['pre_order_name'];?></td>
                                                    <td><?php echo $row2['product_name'];?></td>
                                                    <td><img src="<?php echo $row2['product_image'] ?>" style="width: 150px"></td>
                                                    <td><?php echo $row['description'];?></td>
                                                    <td>
                                                        <?php
                                                            $sql7 = "SELECT * FROM preorder_product_variation WHERE pre_orders_product_id='$pre_orders_product_id'";
                                                            $result7 = $conn->query($sql7);
                                                            while($row7 = $result7->fetch_assoc()){
                                                                echo $row7['variation'].' - '.$row7['amount'].'<br>';
                                                            }
                                                        ?>
                                                    </td>
                                                    <td>
                                                        <a href="edit-preorder-product.php?preorder_product_id=<?php echo $pre_orders_product_id;?>&login_id=<?php echo $row3['shop_id'];?>">
                                                            <svg style="width: 28px;height: 28px" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-edit-2 p-1 br-6 mb-1">
                                                                <path d="M17 3a2.828 2.828 0 1 1 4 4L7.5 20.5 2 22l1.5-5.5L17 3z"></path>
                                                            </svg>
                                                        </a>
                                                        <a data-toggle="modal" data-target="#cityDeleteModal<?php echo $row['pre_orders_product_id'] ?>">
                                                            <svg style="width: 28px;height: 28px" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-trash p-1 br-6 mb-1">
                                                                <polyline points="3 6 5 6 21 6"></polyline>
                                                                <path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"></path>
                                                            </svg>
                                                        </a>
                                                        <form method="post">
                                                            <div class="modal fade" id="cityDeleteModal<?php echo $row['pre_orders_product_id'] ?>" tabindex="-1" role="dialog" aria-labelledby="cityDeleteLabel<?php echo $row['pre_order_id'] ?>" aria-hidden="true">
                                                                <div class="modal-dialog modal-dialog-centered" role="document">
                                                                    <div class="modal-content">
                                                                        <div class="modal-header">
                                                                            <h5 class="modal-title" id="cityDeleteLabel<?php echo $row['pre_orders_product_id'] ?>">Delete Product</h5>
                                                                            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                                                                <svg aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-x"><line x1="18" y1="6" x2="6" y2="18"></line><line x1="6" y1="6" x2="18" y2="18"></line></svg>
                                                                            </button>
                                                                        </div>
                                                                        <div class="modal-body">
                                                                            <p class="text-center">Are you sure to delete <?php echo $row2['product_name'] ?>!</p>
                                                                            <input type="hidden" name="pre_orders_product_id" value="<?php echo $row['pre_orders_product_id'] ?>">
                                                                            <input type="hidden" name="product_id" value="<?php echo $product_id ?>">
                                                                        </div>
                                                                        <div class="modal-footer">
                                                                            <button class="btn" data-dismiss="modal"><i class="flaticon-cancel-12"></i> Discard</button>
                                                                            <button type="submit" name="delete" class="btn btn-primary">Delete</button>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </form>
                                                    </td>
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
                '<div class="form-group" id="duplicate'+i+'"><div class="row"><div class="col-sm-5"><input type="text" name="variation[]" class="form-control" placeholder="Variation" required></div><div class="col-sm-5"><input type="text" name="amount[]" class="form-control" placeholder="Amount" required></div><div class="col-sm-1"><button type="button" name="remove" class="btn btn-danger btn_remove" id="'+i+'">X</button></div></div></div>'
            );
        });
        $(document).on('click', '.btn_remove', function(){  
            var button_id = $(this).attr("id");   
            $('#duplicate'+button_id+'').remove();  
        });
    </script>
</body>
</html>