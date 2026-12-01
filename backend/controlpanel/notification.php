<?php
    include('include/connection.php');

    $pageName = 'Notification';
    $notificationActivation = 'active';
    $notificationToggle = 'true';

    $login_id = $pre_order_id = $service_id = '';

    if(!empty($_REQUEST['login_id'])){
        $login_id = $_REQUEST['login_id'];
    }
    if(!empty($_REQUEST['pre_order_id'])){
        $pre_order_id = $_REQUEST['pre_order_id'];
    }
    if(!empty($_REQUEST['service_id'])){
        $service_id = $_REQUEST['service_id'];
    }

    $sql = "SELECT * FROM login WHERE login_id='$login_id'";
    $result = $conn->query($sql);
    $row = $result->fetch_assoc();

    if(isset($_POST['add'])){
        $city_id = $_POST['city_id'];
        $notification_title = $_POST['notification_title'];
        $notification_image = $_POST['notification_image'];
        $message = $_POST['message'];
        $type = $_POST['type'];
        $image_url = $_POST['image_url'];
        $promotion_type = $_POST['promotion_type'];
        $shop_id = $_POST['shop_id'];
        $coupon_id = $_POST['coupon_id'];
        $category = $_POST['category'];
        $combo = $_POST['combo'];
    }

    if(isset($_POST['delete'])){
        $notification_id = $_POST['notification_id'];

        $sql = "DELETE FROM notification WHERE notification_id='$notification_id'";
        if($conn->query($sql) === TRUE){
            header('Location: notification.php?msg=Notification deleted!');
        }
    }
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1, shrink-to-fit=no">
    <title>Notification | Moving Bazaar</title>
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
                                        <h4>All Notification</h4>
                                    </div>
                                    <div class="col-xl-2 col-md-2 col-sm-2 col-2">
                                        <a class="btn btn-primary float-right mt-2" data-toggle="modal" data-target="#cityModal">Add New</a>
                                        <form method="post">
                                            <div class="modal fade" id="cityModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
                                                <div class="modal-dialog modal-dialog-centered modal-lg" role="document">
                                                    <div class="modal-content">
                                                        <div class="modal-header">
                                                            <h5 class="modal-title" id="exampleModalLabel">Add Notification</h5>
                                                            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                                                <svg aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-x"><line x1="18" y1="6" x2="6" y2="18"></line><line x1="6" y1="6" x2="18" y2="18"></line></svg>
                                                            </button>
                                                        </div>
                                                        <div class="modal-body">
                                                            <div class="row mb-3">
                                                                <div class="col-sm-12">
                                                                    <select name="city_id" id="city_id" class="form-control">
                                                                        <option value="" selected value disabled>Select City</option>
                                                                        <?php
                                                                            $sql = "SELECT * FROM city WHERE city_status='1'";
                                                                            $result = $conn->query($sql);
                                                                            while ($row = $result->fetch_assoc()) {
                                                                                $disabled_city = "";
                                                                                if($control_id == 1){
                                                                                    if($row['city_id'] != $login_city_id){
                                                                                        $disabled_city = "disabled";
                                                                                    }
                                                                                }
                                                                                ?>
                                                                                    <option value="<?php echo $row['city_id'];?>" <?php echo $disabled_city;?>><?php echo $row['city_name'];?></option>
                                                                                <?php
                                                                            }
                                                                        ?>
                                                                    </select>
                                                                </div>
                                                            </div>
                                                            <div class="row mb-3">
                                                                <div class="col-sm-6">
                                                                    <input type="text" name="notification_title" id="notification_title" class="form-control" placeholder="Title">
                                                                </div>
                                                                <div class="col-sm-6">
                                                                    <input type="text" name="notification_image" id="notification_image" class="form-control" placeholder="Image">
                                                                </div>
                                                            </div>
                                                            <div class="row mb-3">
                                                                <div class="col-sm-12">
                                                                    <textarea name="message" id="message" cols="30" rows="10" class="form-control" placeholder="Message"></textarea>
                                                                </div>
                                                            </div>
                                                            <div class="row mb-3">
                                                                <div class="col-sm-6">
                                                                    <select name="type" id="type" class="form-control" onchange="getDiv(this.value)">
                                                                        <option value="" selected value disabled>Select Notification Type</option>
                                                                        <option value="App">App</option>
                                                                        <option value="URL">URL</option>
                                                                        <option value="Promotion">Promotion</option>
                                                                    </select>
                                                                </div>
                                                                <div class="col-sm-6" id="extra_div"></div>
                                                            </div>
                                                            <div class="row mb-3">
                                                                <div class="col-sm-6" id="shop"></div>
                                                                <div class="col-sm-6" id="categoryDiv"></div>
                                                            </div>
                                                        </div>
                                                        <div class="modal-footer">
                                                            <button class="btn" data-dismiss="modal"><i class="flaticon-cancel-12"></i> Discard</button>
                                                            <button type="submit" id="addButton" name="add" class="btn btn-primary" onclick="return notificationCheck(event)">Add</button>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            </div>
                            <div class="widget-content widget-content-area">
                                <table id="zero-config" class="table dt-table-hover" style="width:100%">
                                    <thead>
                                        <tr>
                                            <th>#</th>
                                            <th>Title</th>
                                            <th>Image</th>
                                            <th>Message</th>
                                            <th>Type</th>
                                            <th>Shop</th>
                                            <th>Category</th>
                                            <th>Combo</th>
                                            <th>Coupon</th>
                                            <th>Link</th>
                                            <th class="no-content">Actions</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php
                                            $sql = "SELECT * FROM notification";
                                            $result = $conn->query($sql);
                                            $count = 1;
                                            while($row = $result->fetch_assoc()){
                                                $shop_id = $row['shop_id'];
                                                $category_id = $row['category_id'];
                                                $combo_id = $row['combo_id'];
                                                $coupon_id = $row['coupon_id'];

                                                $login_name = $category_name = $combo_name = $offer_coupon_code = '';

                                                if($shop_id){
                                                    $sql1 = "SELECT * FROM login WHERE login_id='$shop_id'";
                                                    $result1 = $conn->query($sql1);
                                                    if($result1->num_rows){
                                                        $row1 = $result1->fetch_assoc();

                                                        $login_name = $row1['login_name'];
                                                    }
                                                }

                                                if($category_id){
                                                    $sql2 = "SELECT * FROM category WHERE category_id='$category_id'";
                                                    $result2 = $conn->query($sql2);
                                                    if($result2->num_rows){
                                                        $row2 = $result2->fetch_assoc();

                                                        $category_name = $row2['category_name'];
                                                    }
                                                }

                                                if($combo_id){
                                                    $sql3 = "SELECT * FROM combos WHERE combo_id='$combo_id'";
                                                    $result3 = $conn->query($sql3);
                                                    if($result3->num_rows){
                                                        $row3 = $result3->fetch_assoc();

                                                        $combo_name = $row3['combo_name'];
                                                    }
                                                }

                                                if($coupon_id){
                                                    $sql4 = "SELECT * FROM offer WHERE offer_id='$coupon_id'";
                                                    $result4 = $conn->query($sql4);
                                                    if($result4->num_rows){
                                                        $row4 = $result4->fetch_assoc();

                                                        $offer_coupon_code = $row4['offer_coupon_code'];
                                                    }
                                                }
                                        ?>
                                                <tr>
                                                    <td><?php echo $count++ ?></td>
                                                    <td><?php echo $row['title'] ?></td>
                                                    <td><?php echo $row['image'] ?></td>
                                                    <td><?php echo $row['message'] ?></td>
                                                    <td><?php echo $row['notification_type'] ?></td>
                                                    <td><?php echo $login_name ?></td>
                                                    <td><?php echo $category_name ?></td>
                                                    <td><?php echo $combo_name ?></td>
                                                    <td><?php echo $offer_coupon_code ?></td>
                                                    <td><?php echo $row['linkUrl'] ?></td>
                                                    <td>
                                                        <ul class="table-controls">
                                                            <li>
                                                                <a title="Resend" href="javascript:void(0)" onclick="sendPushUser(<?php echo $row['notification_id'] ?>,<?php echo $row['city_id'] ?>)">
                                                                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-refresh-ccw">
                                                                        <polyline points="1 4 1 10 7 10"></polyline>
                                                                        <polyline points="23 20 23 14 17 14"></polyline>
                                                                        <path d="M20.49 9A9 9 0 0 0 5.64 5.64L1 10m22 4l-4.64 4.36A9 9 0 0 1 3.51 15"></path>
                                                                    </svg>
                                                                </a>
                                                            </li>
                                                            <li>
                                                                <a title="Delete" data-toggle="modal" data-target="#cityDeleteModal<?php echo $row['notification_id'] ?>">
                                                                    <svg style="width: 28px;height: 28px" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-trash p-1 br-6 mb-1">
                                                                        <polyline points="3 6 5 6 21 6"></polyline>
                                                                        <path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"></path>
                                                                    </svg>
                                                                </a>
                                                                <form method="post">
                                                                    <div class="modal fade" id="cityDeleteModal<?php echo $row['notification_id'] ?>" tabindex="-1" role="dialog" aria-labelledby="cityDeleteLabel<?php echo $row['notification_id'] ?>" aria-hidden="true">
                                                                        <div class="modal-dialog modal-dialog-centered" role="document">
                                                                            <div class="modal-content">
                                                                                <div class="modal-header">
                                                                                    <h5 class="modal-title" id="cityDeleteLabel<?php echo $row['notification_id'] ?>">Delete Notification</h5>
                                                                                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                                                                        <svg aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-x"><line x1="18" y1="6" x2="6" y2="18"></line><line x1="6" y1="6" x2="18" y2="18"></line></svg>
                                                                                    </button>
                                                                                </div>
                                                                                <div class="modal-body">
                                                                                    <p class="text-center">Are you sure to delete <?php echo $row['title'] ?>!</p>
                                                                                    <input type="hidden" name="notification_id" value="<?php echo $row['notification_id'] ?>">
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
                                                        </ul>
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

        getallUser()
    </script>
</body>
</html>