<?php
    include('include/connection.php');
    date_default_timezone_set("Asia/Dubai");
    $date = date('Y-m-d');
	$time = date('H:i:s');

    $pageName = 'Pre Order Shop';
    $preorderActivation = 'active';
    $preorderToggle = 'true';

    // $sql4 = "SELECT * FROM admin_access_users WHERE login_id='$login_id' AND (admin_access_id=139 OR admin_access_id=144 OR admin_access_id=145 OR admin_access_id=146)";
    // $result4 = $conn->query($sql4);
    // $totalCount = $result4->num_rows;
    // $accessUserArray = [];
    // if($totalCount || $control_id == 0){
    //     while($accessUserTable = $result4->fetch_assoc()){
    //         array_push($accessUserArray, $accessUserTable['admin_access_id']);
    //     }
    // }

	if ((!in_array("139", $accessUserArray)) && $control_id != 0){
        header("Location: dashboard.php?err=No access to view that page");
    }

    $login_id = $_REQUEST['login_id'];
    $pre_order_id = $_REQUEST['pre_order_id'];
    $service_id = $_REQUEST['service_id'];

    $sql = "SELECT * FROM login WHERE login_id='$login_id'";
    $result = $conn->query($sql);
    $row = $result->fetch_assoc();

    $sql1 = "SELECT * FROM pre_orders WHERE pre_order_id='$pre_order_id'";
    $result1 = $conn->query($sql1);
    $row1 = $result1->fetch_assoc();

    $preorderCityId = $row1['city_id'];

    if(isset($_POST['add'])){
        $shop = $_POST['shop'];

        $sql1 = "SELECT login_name FROM login WHERE login_id='$shop'";
        $result1 = $conn->query($sql1);
        $row1 = $result1->fetch_assoc();

        $shopName = $row1['login_name'];

        $sql = "INSERT INTO preorder_shop (shop_id,pre_order_id) VALUES ('$shop','$pre_order_id')";
        if($conn->query($sql) === TRUE){
            $sql3 = "INSERT INTO updated_by (updated_by,date,time,comment,description,control) VALUES ('$shopName preorder shop added by $control_name', '$date', '$time', 'Preorder Shop', 'Add Preorder Shop', '$control_id')";
            $conn->query($sql3);

            header("Location: preorder-shop.php?pre_order_id=$pre_order_id&service_id=$service_id&msg=Shop added!");
        }
    }
    if(isset($_POST['edit'])){
        $shop = $_POST['shop'];
        $preorder_shop_id = $_POST['preorder_shop_id'];

        $sql1 = "SELECT login_name FROM login WHERE login_id='$shop'";
        $result1 = $conn->query($sql1);
        $row1 = $result1->fetch_assoc();

        $shopName = $row1['login_name'];

        $sql = "UPDATE preorder_shop SET shop_id='$shop',pre_order_id='$pre_order_id' WHERE preorder_shop_id='$preorder_shop_id'";
        if($conn->query($sql) === TRUE){
            $sql3 = "INSERT INTO updated_by (updated_by,date,time,comment,description,control) VALUES ('$shopName preorder shop edited by $control_name', '$date', '$time', 'Preorder Shop', 'Edit Preorder Shop', '$control_id')";
            $conn->query($sql3);

            header("Location: preorder-shop.php?pre_order_id=$pre_order_id&service_id=$service_id&msg=Shop updated!");
        }
    }
    if(isset($_POST['delete'])){
        $preorder_shop_id = $_POST['preorder_shop_id'];
        $shopName = $_POST['shop_name'];

        $sql = "DELETE FROM preorder_shop WHERE preorder_shop_id='$preorder_shop_id'";
        if($conn->query($sql) === TRUE){
            $sql3 = "INSERT INTO updated_by (updated_by,date,time,comment,description,control) VALUES ('$shopName preorder shop deleted by $control_name', '$date', '$time', 'Preorder Shop', 'Delete Preorder Shop', '$control_id')";
            $conn->query($sql3);

            header("Location: preorder-shop.php?pre_order_id=$pre_order_id&service_id=$service_id&msg=Shop deleted!");
        }
    }
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1, shrink-to-fit=no">
    <title>Preorder Shop | Moving Bazaar</title>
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
                                        <h4>All Preorder Shops</h4>
                                    </div>
                                    <?php
                                        if ((in_array("144", $accessUserArray)) || $control_id == 0){
                                    ?>
                                            <div class="col-xl-2 col-md-2 col-sm-2 col-2">
                                                <a class="btn btn-primary float-right mt-2" data-toggle="modal" data-target="#cityModal">Add New</a>
                                                <form method="post">
                                                    <div class="modal fade" id="cityModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
                                                        <div class="modal-dialog modal-dialog-centered modal-lg" role="document">
                                                            <div class="modal-content">
                                                                <div class="modal-header">
                                                                    <h5 class="modal-title" id="exampleModalLabel">Add Preorder Shop</h5>
                                                                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                                                        <svg aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-x"><line x1="18" y1="6" x2="6" y2="18"></line><line x1="6" y1="6" x2="18" y2="18"></line></svg>
                                                                    </button>
                                                                </div>
                                                                <div class="modal-body">
                                                                    <div class="row">
                                                                        <div class="col-sm-12">
                                                                            <label for="name" class="col-form-label">Shop Name</label>
                                                                            <select name="shop" id="shop" class="form-control">
                                                                                <option value="" selected value disabled>Select Shop</option>
                                                                                <?php
                                                                                    $sql = "SELECT * FROM shop WHERE shop_status='1' AND city_id='$preorderCityId' AND service_id='$service_id'";
                                                                                    $result = $conn->query($sql);
                                                                                    while($row = $result->fetch_assoc()){
                                                                                        $selected_shop = "";
                                                                                        $login_id = $row['login_id'];
                                                                                        $shop_id = $row['shop_id'];

                                                                                        $sql1 = "SELECT * FROM login WHERE login_id='$login_id'";
                                                                                        $result1 = $conn->query($sql1);
                                                                                        $row1 = $result1->fetch_assoc();

                                                                                        $sql3 = "SELECT * FROM preorder_shop WHERE shop_id='$login_id' AND pre_order_id='$pre_order_id'";
                                                                                        $result3 = $conn->query($sql3);
                                                                                        if($result3->num_rows > 0){
                                                                                            $selected_shop = "disabled";
                                                                                        }


                                                                                        ?>
                                                                                            <option value="<?php echo $login_id;?>" <?php echo $selected_shop;?>><?php echo $row1['login_name'];?></option>
                                                                                        <?php
                                                                                    }
                                                                                ?>
                                                                            </select>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                                <div class="modal-footer">
                                                                    <button class="btn" data-dismiss="modal"><i class="flaticon-cancel-12"></i> Discard</button>
                                                                    <button type="submit" name="add" class="btn btn-primary" onclick="return preordershopCheck()">Add</button>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </form>
                                            </div>
                                    <?php
                                        }
                                    ?>
                                </div>
                            </div>
                            <div class="widget-content widget-content-area">
                                <table id="zero-config" class="table dt-table-hover" style="width:100%">
                                    <thead>
                                        <tr>
                                            <th>#</th>
                                            <th>Name</th>
                                            <?php
                                                if (in_array("145", $accessUserArray) || in_array("146", $accessUserArray) || $control_id == 0){
                                            ?>
                                                    <th class="no-content">Actions</th>
                                            <?php
                                                }
                                            ?>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php
                                            $sql = "SELECT * FROM preorder_shop WHERE pre_order_id='$pre_order_id' ORDER BY preorder_shop_id ASC";
                                            $result = $conn->query($sql);
                                            $count = 1;
                                            while($row = $result->fetch_assoc()){
                                                $preorder_shop_id = $row['preorder_shop_id'];
                                                $shop_id = $row['shop_id'];

                                                // $sql2 = "SELECT * FROM shop WHERE shop_id='$shop_id'";
                                                // $result2 = $conn->query($sql2);
                                                // $row2 = $result2->fetch_assoc();

                                                // $login_id = $row2['login_id'];

                                                $sql1 = "SELECT * FROM login WHERE login_id='$shop_id'";
                                                $result1 = $conn->query($sql1);
                                                $row1 = $result1->fetch_assoc();                                               
                                        ?>
                                                <tr>
                                                    <td><?php echo $count++ ?></td>
                                                    <td><a href="preorder-product.php?pre_order_id=<?php echo $row['pre_order_id'];?>&preorder_shop_id=<?php echo $row['preorder_shop_id'] ?>"><?php echo $row1['login_name'];?></a></td>
                                                    <?php
                                                        if (in_array("145", $accessUserArray) || in_array("146", $accessUserArray) || $control_id == 0){
                                                    ?>
                                                            <td>
                                                                <ul class="table-controls">
                                                                    <?php
                                                                        if (in_array("145", $accessUserArray) || $control_id == 0){
                                                                    ?>
                                                                            <li>
                                                                                <a data-toggle="modal" data-target="#cityModal<?php echo $row['preorder_shop_id'] ?>">
                                                                                    <svg style="width: 28px;height: 28px" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-edit-2 p-1 br-6 mb-1">
                                                                                        <path d="M17 3a2.828 2.828 0 1 1 4 4L7.5 20.5 2 22l1.5-5.5L17 3z"></path>
                                                                                    </svg>
                                                                                </a>
                                                                                <form method="post">
                                                                                    <div class="modal fade" id="cityModal<?php echo $row['preorder_shop_id'] ?>" tabindex="-1" role="dialog" aria-labelledby="cityLabel<?php echo $row['preorder_shop_id'] ?>" aria-hidden="true">
                                                                                        <div class="modal-dialog modal-dialog-centered modal-lg" role="document">
                                                                                            <div class="modal-content">
                                                                                                <div class="modal-header">
                                                                                                    <h5 class="modal-title" id="cityLabel<?php echo $row['preorder_shop_id'] ?>">Edit Shop</h5>
                                                                                                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                                                                                        <svg aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-x"><line x1="18" y1="6" x2="6" y2="18"></line><line x1="6" y1="6" x2="18" y2="18"></line></svg>
                                                                                                    </button>
                                                                                                </div>
                                                                                                <div class="modal-body">
                                                                                                    <div class="row">
                                                                                                        <div class="col-sm-12">
                                                                                                            <label for="name" class="col-form-label">Shop Name</label>
                                                                                                            <select name="shop" id="shop" class="form-control">
                                                                                                                <option value="" selected value disabled>Select Shop</option>
                                                                                                                <?php
                                                                                                                    $sql2 = "SELECT * FROM shop WHERE shop_status='1' AND city_id='$preorderCityId' AND service_id='$service_id'";
                                                                                                                    $result2 = $conn->query($sql2);
                                                                                                                    while($row2 = $result2->fetch_assoc()){
                                                                                                                        $selected_shop = "";
                                                                                                                        $login_id = $row2['login_id'];

                                                                                                                        $sql11 = "SELECT * FROM login WHERE login_id='$login_id'";
                                                                                                                        $result11 = $conn->query($sql11);
                                                                                                                        $row11 = $result11->fetch_assoc();

                                                                                                                        if($row2['login_id'] == $shop_id){
                                                                                                                            $selected_shop = "selected";
                                                                                                                        }
                                                                                                                        ?>
                                                                                                                            <option value="<?php echo $row2['login_id'];?>" <?php echo $selected_shop;?>><?php echo $row11['login_name'];?></option>
                                                                                                                        <?php
                                                                                                                    }
                                                                                                                ?>
                                                                                                            </select>
                                                                                                        </div>
                                                                                                        <input type="hidden" name="preorder_shop_id" value="<?php echo $row['preorder_shop_id'] ?>">
                                                                                                    </div>
                                                                                                </div>
                                                                                                <div class="modal-footer">
                                                                                                    <button class="btn" data-dismiss="modal"><i class="flaticon-cancel-12"></i> Discard</button>
                                                                                                    <button type="submit" name="edit" class="btn btn-primary" onclick="return editunitCheck(<?php echo $row['preorder_shop_id'] ?>)">Save</button>
                                                                                                </div>
                                                                                            </div>
                                                                                        </div>
                                                                                    </div>
                                                                                </form>
                                                                            </li>
                                                                    <?php
                                                                        }
                                                                    ?>
                                                                    <?php
                                                                        if (in_array("146", $accessUserArray) || $control_id == 0){
                                                                    ?>
                                                                            <li>
                                                                                <a data-toggle="modal" data-target="#cityDeleteModal<?php echo $row['preorder_shop_id'] ?>">
                                                                                    <svg style="width: 28px;height: 28px" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-trash p-1 br-6 mb-1">
                                                                                        <polyline points="3 6 5 6 21 6"></polyline>
                                                                                        <path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"></path>
                                                                                    </svg>
                                                                                </a>
                                                                                <form method="post">
                                                                                    <div class="modal fade" id="cityDeleteModal<?php echo $row['preorder_shop_id'] ?>" tabindex="-1" role="dialog" aria-labelledby="cityDeleteLabel<?php echo $row['preorder_shop_id'] ?>" aria-hidden="true">
                                                                                        <div class="modal-dialog modal-dialog-centered" role="document">
                                                                                            <div class="modal-content">
                                                                                                <div class="modal-header">
                                                                                                    <h5 class="modal-title" id="cityDeleteLabel<?php echo $row['preorder_shop_id'] ?>">Delete Preorder</h5>
                                                                                                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                                                                                        <svg aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-x"><line x1="18" y1="6" x2="6" y2="18"></line><line x1="6" y1="6" x2="18" y2="18"></line></svg>
                                                                                                    </button>
                                                                                                </div>
                                                                                                <div class="modal-body">
                                                                                                    <p class="text-center">Are you sure to delete this Shop <?php echo $row1['login_name'] ?>!</p>
                                                                                                    <input type="hidden" name="preorder_shop_id" value="<?php echo $row['preorder_shop_id'] ?>">
                                                                                                    <input type="hidden" name="shop_name" value="<?php echo $row1['login_name'] ?>">
                                                                                                </div>
                                                                                                <div class="modal-footer">
                                                                                                    <button class="btn" data-dismiss="modal"><i class="flaticon-cancel-12"></i> Discard</button>
                                                                                                    <button type="submit" name="delete" class="btn btn-primary">Delete</button>
                                                                                                </div>
                                                                                            </div>
                                                                                        </div>
                                                                                    </div>
                                                                                </form>
                                                                            </li>
                                                                    <?php
                                                                        }
                                                                    ?>
                                                                </ul>
                                                            </td>
                                                    <?php
                                                        }
                                                    ?>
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
    </script>
</body>
</html>