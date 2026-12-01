<?php
    include('include/connection.php');
    // ini_set('display_errors', 'on');

    $pageName = 'App Banner';
    $bannerActivation = 'active';
    $bannerToggle = 'true';

    // $sql4 = "SELECT * FROM admin_access_users WHERE login_id='$login_id' AND (admin_access_id=107 OR admin_access_id=108 OR admin_access_id=109 OR admin_access_id=110 OR admin_access_id=111 OR admin_access_id=112 OR admin_access_id=113 OR admin_access_id=114)";
    // $result4 = $conn->query($sql4);
    // $totalCount = $result4->num_rows;
    // $accessUserArray = [];
    // if($totalCount || $control_id == 0){
    //     while($accessUserTable = $result4->fetch_assoc()){
    //         array_push($accessUserArray, $accessUserTable['admin_access_id']);
    //     }
    // }

	if ((!in_array("107", $accessUserArray)) && $control_id != 0){
        header("Location: dashboard.php?err=No access to view that page");
    }

    if(isset($_POST['add'])){
        $banner_image = $_POST['banner_image'];
        $banner_location = $_POST['banner_location'];
        $city_id = $_POST['city_id'];

        if(!$shop_id){
            $shop_id = 0;
        }

        $sql = "INSERT INTO banner (banner_image,banner_location,city_id) VALUES ('$banner_image','$banner_location','$city_id')";
        if($conn->query($sql) === TRUE){
            header("Location: app-banner.php?msg=Banner added!");
        }
    }
    if(isset($_POST['edit'])){
        $banner_id = $_POST['banner_id'];
        $banner_image = $_POST['banner_image'];
        $banner_location = $_POST['banner_location'];
        $city_id = $_POST['city_id'];

        if(!$shop_id){
            $shop_id = 0;
        }

        $sql = "UPDATE banner SET banner_image='$banner_image',banner_location='$banner_location',city_id='$city_id' WHERE banner_id='$banner_id'";
        if($conn->query($sql) === TRUE){
            header("Location: app-banner.php?msg=Banner updated!");
        }
    }
    if(isset($_POST['delete'])){
        $banner_id = $_POST['banner_id'];

        $sql = "DELETE FROM banner WHERE banner_id='$banner_id'";
        if($conn->query($sql) === TRUE){
            header("Location: app-banner.php?msg=Banner deleted!");
        }
    }
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1, shrink-to-fit=no">
    <title>App Banner | Moving Bazaar</title>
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
                                        <h4>All App Banners</h4>
                                    </div>
                                    <?php
                                        if ((in_array("108", $accessUserArray)) || $control_id == 0){
                                    ?>
                                            <div class="col-xl-2 col-md-2 col-sm-2 col-2">
                                                <a class="btn btn-primary float-right mt-2" data-toggle="modal" data-target="#cityModal">Add New</a>
                                                <form method="post">
                                                    <div class="modal fade" id="cityModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
                                                        <div class="modal-dialog modal-dialog-centered modal-lg" role="document">
                                                            <div class="modal-content">
                                                                <div class="modal-header">
                                                                    <h5 class="modal-title" id="exampleModalLabel">Add App Banner</h5>
                                                                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                                                        <svg aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-x"><line x1="18" y1="6" x2="6" y2="18"></line><line x1="6" y1="6" x2="18" y2="18"></line></svg>
                                                                    </button>
                                                                </div>
                                                                <div class="modal-body">
                                                                    <div class="row">
                                                                        <div class="col-sm-12">
                                                                            <label for="banner_image" class="col-form-label">Banner URL (735 * 340)</label>
                                                                            <input type="text" name="banner_image" id="banner_image" class="form-control" placeholder="Banner URL (735 * 340)" autocomplete="off" required>
                                                                        </div>
                                                                        <div class="col-sm-6">
                                                                            <label for="banner_location" class="col-form-label">Banner Location</label>
                                                                            <select name="banner_location" id="banner_location" class="form-control">
                                                                                <option value="0">Top</option>
                                                                                <option value="1">Bottom</option>
                                                                            </select>
                                                                        </div>
                                                                        <!-- <div class="col-sm-6">
                                                                            <label for="shop_id" class="col-form-label">Shop</label>
                                                                            <select name="shop_id" id="shop_id" class="form-control">
                                                                                <option selected disabled value="0">Select Shop</option>
                                                                                <?php
                                                                                    $sql = "SELECT * FROM login WHERE control='2'";
                                                                                    $result = $conn->query($sql);
                                                                                    while($row = $result->fetch_assoc()){
                                                                                ?>
                                                                                        <option value="<?php echo $row['login_id'] ?>"><?php echo $row['login_name'] ?></option>
                                                                                <?php
                                                                                    }
                                                                                ?>
                                                                            </select>
                                                                        </div> -->
                                                                        <div class="col-sm-6">
                                                                            <label for="city_id" class="col-form-label">City</label>
                                                                            <select name="city_id" id="city_id" class="form-control" required>
                                                                                <option selected disabled value >Select City</option>
                                                                                <?php
                                                                                    $sql = "SELECT * FROM city ORDER BY city_name ASC";
                                                                                    $result = $conn->query($sql);
                                                                                    while($row = $result->fetch_assoc()){
                                                                                ?>
                                                                                        <option value="<?php echo $row['city_id'] ?>"><?php echo $row['city_name'] ?></option>
                                                                                <?php
                                                                                    }
                                                                                ?>
                                                                            </select>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                                <div class="modal-footer">
                                                                    <button class="btn" data-dismiss="modal"><i class="flaticon-cancel-12"></i> Discard</button>
                                                                    <button type="submit" name="add" class="btn btn-primary">Add</button>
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
                                            <th>Banner Image</th>
                                            <th>Location</th>
                                            <?php
                                                if ((in_array("112", $accessUserArray)) || $control_id == 0){
                                            ?>
                                                    <th>Shop</th>
                                            <?php
                                                }
                                            ?>
                                            <?php
                                                if ((in_array("111", $accessUserArray)) || $control_id == 0){
                                            ?>
                                                    <th>Status</th>
                                            <?php
                                                }
                                            ?>
                                            <?php
                                                if (in_array("109", $accessUserArray) || in_array("110", $accessUserArray) || $control_id == 0){
                                            ?>
                                                    <th class="no-content">Actions</th>
                                            <?php
                                                }
                                            ?>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php
                                            $sql = "SELECT * FROM banner";
                                            $result = $conn->query($sql);
                                            $count = 1;
                                            while($row = $result->fetch_assoc()){
                                                $banner_id = $row['banner_id'];
                                                $shop_id = $row['shop_id'];
                                                $city_id = $row['city_id'];

                                                $sql1 = "SELECT * FROM login WHERE login_id=$shop_id";
                                                $result1 = $conn->query($sql1);
                                                $row1 = $result1->fetch_assoc();

                                                $status = '';

                                                if($row['status']){
                                                    $status = 'checked';
                                                }

                                                $l0 = $l1 = '';

                                                if($row['banner_location']){
                                                    $l1 = 'selected';
                                                } else{
                                                    $l0 = 'selected';
                                                }
                                        ?>
                                                <tr>
                                                    <td><?php echo $count++ ?></td>
                                                    <td><img src="<?php echo $row['banner_image'];?>" style="height: 100px;width: 100px"></td>
                                                    <td>
                                                        <?php 
                                                            if($row['banner_location']){
                                                                echo 'Bottom';
                                                            } else{
                                                                echo 'Top';
                                                            }
                                                        ?>
                                                    </td>
                                                    <?php
                                                        if ((in_array("112", $accessUserArray)) || $control_id == 0){
                                                    ?>
                                                            <td>
                                                                <a href="banner-shop.php?id=<?php echo $row['banner_id'] ?>" class="btn btn-primary">Assign Shop</a>
                                                            </td>
                                                    <?php
                                                        }
                                                    ?>
                                                    <?php
                                                        if ((in_array("111", $accessUserArray)) || $control_id == 0){
                                                    ?>
                                                            <td class="no-content">
                                                                <label class="switch s-icons s-outline s-outline-success mr-2" style="margin-bottom: 0px !important">
                                                                    <input type="checkbox" <?php echo $status ?> id="status<?php echo $banner_id ?>" onclick="return bannerStatus(<?php echo $banner_id ?>)">
                                                                    <span class="slider round"></span>
                                                                </label>
                                                            </td>
                                                    <?php
                                                        }
                                                    ?>
                                                    <?php
                                                        if (in_array("109", $accessUserArray) || in_array("110", $accessUserArray) || $control_id == 0){
                                                    ?>
                                                            <td>
                                                                <ul class="table-controls">
                                                                    <?php
                                                                        if ((in_array("109", $accessUserArray)) || $control_id == 0){
                                                                    ?>
                                                                            <li>
                                                                                <a data-toggle="modal" data-target="#cityModal<?php echo $row['banner_id'] ?>">
                                                                                    <svg style="width: 28px;height: 28px" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-edit-2 p-1 br-6 mb-1">
                                                                                        <path d="M17 3a2.828 2.828 0 1 1 4 4L7.5 20.5 2 22l1.5-5.5L17 3z"></path>
                                                                                    </svg>
                                                                                </a>
                                                                                <form method="post">
                                                                                    <div class="modal fade" id="cityModal<?php echo $row['banner_id'] ?>" tabindex="-1" role="dialog" aria-labelledby="cityLabel<?php echo $row['banner_id'] ?>" aria-hidden="true">
                                                                                        <div class="modal-dialog modal-dialog-centered modal-lg" role="document">
                                                                                            <div class="modal-content">
                                                                                                <div class="modal-header">
                                                                                                    <h5 class="modal-title" id="cityLabel<?php echo $row['banner_id'] ?>">Edit App Banner</h5>
                                                                                                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                                                                                        <svg aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-x"><line x1="18" y1="6" x2="6" y2="18"></line><line x1="6" y1="6" x2="18" y2="18"></line></svg>
                                                                                                    </button>
                                                                                                </div>
                                                                                                <div class="modal-body">
                                                                                                    <div class="row">
                                                                                                        <div class="col-sm-12">
                                                                                                            <label for="banner_image" class="col-form-label">Banner URL (735 * 340)</label>
                                                                                                            <input type="text" name="banner_image" value="<?php echo $row['banner_image'] ?>" class="form-control" placeholder="Banner URL (735 * 340)" autocomplete="off" required>
                                                                                                        </div>
                                                                                                        <div class="col-sm-6">
                                                                                                            <label for="banner_location" class="col-form-label">Banner Location</label>
                                                                                                            <select name="banner_location" id="banner_location" class="form-control">
                                                                                                                <option <?php echo $l0 ?> value="0">Top</option>
                                                                                                                <option <?php echo $l1 ?> value="1">Bottom</option>
                                                                                                            </select>
                                                                                                        </div>
                                                                                                        <!-- <div class="col-sm-6">
                                                                                                            <label for="shop_id" class="col-form-label">Shop</label>
                                                                                                            <select name="shop_id" id="shop_id" class="form-control">
                                                                                                                <option selected disabled value="0">Select Shop</option>
                                                                                                                <?php
                                                                                                                    $sql1 = "SELECT * FROM login WHERE control='2'";
                                                                                                                    $result1 = $conn->query($sql1);
                                                                                                                    while($row1 = $result1->fetch_assoc()){
                                                                                                                        $s = '';
                                                                                                                        if($shop_id == $row1['login_id']){
                                                                                                                            $s = 'selected';
                                                                                                                        }
                                                                                                                ?>
                                                                                                                        <option <?php echo $s ?> value="<?php echo $row1['login_id'] ?>"><?php echo $row1['login_name'] ?></option>
                                                                                                                <?php
                                                                                                                    }
                                                                                                                ?>
                                                                                                            </select>
                                                                                                        </div> -->
                                                                                                        <div class="col-sm-6">
                                                                                                            <label for="city_id" class="col-form-label">City</label>
                                                                                                            <select name="city_id" id="city_id" class="form-control" required>
                                                                                                                <option selected disabled value >Select City</option>
                                                                                                                <?php
                                                                                                                    $sql1 = "SELECT * FROM city ORDER BY city_name ASC";
                                                                                                                    $result1 = $conn->query($sql1);
                                                                                                                    while($row1 = $result1->fetch_assoc()){
                                                                                                                        $s = '';
                                                                                                                        if($city_id == $row1['city_id']){
                                                                                                                            $s = 'selected';
                                                                                                                        }
                                                                                                                ?>
                                                                                                                        <option <?php echo $s ?> value="<?php echo $row1['city_id'] ?>"><?php echo $row1['city_name'] ?></option>
                                                                                                                <?php
                                                                                                                    }
                                                                                                                ?>
                                                                                                            </select>
                                                                                                        </div>
                                                                                                        <input type="hidden" name="banner_id" value="<?php echo $row['banner_id'] ?>">
                                                                                                    </div>
                                                                                                </div>
                                                                                                <div class="modal-footer">
                                                                                                    <button class="btn" data-dismiss="modal"><i class="flaticon-cancel-12"></i> Discard</button>
                                                                                                    <button type="submit" name="edit" class="btn btn-primary" onclick="return editsplashCheck(<?php echo $row['banner_id'] ?>)">Save</button>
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
                                                                        if ((in_array("110", $accessUserArray)) || $control_id == 0){
                                                                    ?>
                                                                            <li>
                                                                                <a data-toggle="modal" data-target="#cityDeleteModal<?php echo $row['banner_id'] ?>">
                                                                                    <svg style="width: 28px;height: 28px" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-trash p-1 br-6 mb-1">
                                                                                        <polyline points="3 6 5 6 21 6"></polyline>
                                                                                        <path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"></path>
                                                                                    </svg>
                                                                                </a>
                                                                                <form method="post">
                                                                                    <div class="modal fade" id="cityDeleteModal<?php echo $row['banner_id'] ?>" tabindex="-1" role="dialog" aria-labelledby="cityDeleteLabel<?php echo $row['banner_id'] ?>" aria-hidden="true">
                                                                                        <div class="modal-dialog modal-dialog-centered" role="document">
                                                                                            <div class="modal-content">
                                                                                                <div class="modal-header">
                                                                                                    <h5 class="modal-title" id="cityDeleteLabel<?php echo $row['banner_id'] ?>">Delete Banner</h5>
                                                                                                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                                                                                        <svg aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-x"><line x1="18" y1="6" x2="6" y2="18"></line><line x1="6" y1="6" x2="18" y2="18"></line></svg>
                                                                                                    </button>
                                                                                                </div>
                                                                                                <div class="modal-body">
                                                                                                    <p class="text-center">Are you sure to delete this banner!</p>
                                                                                                    <input type="hidden" name="banner_id" value="<?php echo $row['banner_id'] ?>">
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