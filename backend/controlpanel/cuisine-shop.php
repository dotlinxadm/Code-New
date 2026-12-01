<?php
    include('include/connection.php');

    $pageName = 'Shop';
    $shopActivation = 'active';
    $shopToggle = 'true';

    // $sql4 = "SELECT * FROM admin_access_users WHERE login_id='$login_id'";
    // $result4 = $conn->query($sql4);
    // $totalCount = $result4->num_rows;
    // $accessUserArray = [];
    // if($totalCount || $control_id == 0){
    //     while($accessUserTable = $result4->fetch_assoc()){
    //         array_push($accessUserArray, $accessUserTable['admin_access_id']);
    //     }
    // }

	if ((!in_array("49", $accessUserArray)) && $control_id != 0){
        header("Location: dashboard.php?err=No access to that page");
    }

    if(!$_REQUEST['cuisine_id']){
        header("Location: cuisine.php");
    }
    $cuisine_id = $_REQUEST['cuisine_id'];

    $sql = "SELECT * FROM cuisine WHERE cuisine_id='$cuisine_id'";
    $result = $conn->query($sql);
    $row = $result->fetch_assoc();

    $cuisine_id = ','.$_REQUEST['cuisine_id'].',';

    if(isset($_POST['delete'])){
        $login_id = $_POST['login_id'];

        $sql = "SELECT * FROM login WHERE login_id='$login_id'";
        $result = $conn->query($sql);
        if($result->num_rows > 0)
        {
            $sql = "DELETE FROM login WHERE login_id='$login_id'";
            if($conn->query($sql)==TRUE)
            {
                $sql = "DELETE FROM shop WHERE login_id='$login_id'";
                if($conn->query($sql) === TRUE){
                    header('Location: shop.php?msg=Shop deleted!');
                }
            }
        }else{
            header("location: shop.php?msg=$sql");
        }
    }
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1, shrink-to-fit=no">
    <title><?php echo $row['cuisine_name'] ?>'s Shops | Moving Bazaar</title>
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
    <link href="assets/css/elements/breadcrumb.css" rel="stylesheet" type="text/css" />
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
                                    <div class="col-xl-12 col-md-12 col-sm-12 col-12">
                                        <h4>All Shops Of <?php echo $row['cuisine_name'] ?> Cuisine</h4>
                                    </div>
                                </div>
                            </div>
                            <div class="widget-content widget-content-area">
                                <table id="zero-config" class="table dt-table-hover" style="width:100%">
                                    <thead>
                                        <tr>
                                            <th>#</th>
                                            <th>Shop Name</th>
                                            <th>City</th>
                                            <th>Service</th>
                                            <!-- <th>Owner</th> -->
                                            <th>Image</th>
                                            <th>Phone</th>
                                            <th>Exclusive</th>
                                            <th>Recommended</th>
                                            <th>Self pickup status</th>
                                            <?php
												if ((in_array("24", $accessUserArray)) || $control_id == 0){
											?>
													<th>Login Status</th>
											<?php
												}
											?>
                                            <?php
												if ((in_array("22", $accessUserArray)) || $control_id == 0){
											?>
													<th>Status</th>
											<?php
												}
											?>
                                            <?php
												if((in_array("20", $accessUserArray) || in_array("21", $accessUserArray) || in_array("28", $accessUserArray) || in_array("29", $accessUserArray)) || $control_id == 0){
                                            ?>
                                                    <th class="no-content">Actions</th>
                                            <?php
                                                }
                                            ?>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php
                                            if($control_id == 0){
                                                $sql = "SELECT * FROM shop WHERE cuisine_id LIKE '%$cuisine_id%' ORDER BY shop_id DESC";
                                            } else{
                                                $sql = "SELECT * FROM shop WHERE cuisine_id LIKE '%$cuisine_id%' AND city_id='$login_city_id' ORDER BY shop_id DESC";
                                            }
                                            $resuult = $conn->query($sql);
                                            $count = 1;
                                            while($row = $resuult->fetch_assoc()){
                                                $status = $login_status = $shop_status = $exclusive = $top_brand = "";

                                                $login_id = $row['login_id'];
                                                $service_id = $row['service_id'];
                                                $owner_id = $row['owner_id'];
                                                
                                                $sql1 = "SELECT * FROM login WHERE login_id='$login_id'";
                                                $result1 = $conn->query($sql1);
                                                $row1 = $result1->fetch_assoc();

                                                $city_id = $row1['city_id'];

                                                $sql2 = "SELECT * FROM city WHERE city_id='$city_id'";
                                                $result2 = $conn->query($sql2);
                                                $row2 = $result2->fetch_assoc();

                                                $sql3 = "SELECT * FROM service WHERE service_id='$service_id'";
                                                $result3 = $conn->query($sql3);
                                                $row3 = $result3->fetch_assoc();

                                                $sql4 = "SELECT * FROM login WHERE login_id='$owner_id'";
                                                $result4 = $conn->query($sql4);
                                                $row4 = $result4->fetch_assoc();

                                                if($row['self_pickup_status'] == 1){
                                                    $status = 'checked';
                                                }
                                                if($row1['login_status'] == 1){
                                                    $login_status = 'checked';
                                                }
                                                if($row['shop_status'] == 1){
                                                    $shop_status = 'checked';
                                                }
                                                if($row['top_brand'] == 1){
                                                    $top_brand = 'checked';
                                                }
                                                if($row['exclusive'] == 1){
                                                    $exclusive = 'checked';
                                                }

                                        ?>
                                                <tr>

                                                     <td><?php echo $count++; ?></td>
                                                    <td><a href="view-shop.php?login_id=<?php echo $row1['login_id'];?>"><?php echo $row1['login_name'];?></a></td>
                                                    <td><?php echo $row2['city_name'];?></td>
                                                    <td><?php echo $row3['service_name'];?></td>
                                                    <!-- <td><?php echo $row4['login_name'];?></td> -->
                                                    <td><img src="<?php echo $row['shop_image'];?>" alt="" style="height: 50px;width: 50px"></td>
                                                    <td><?php echo $row1['login_phone_number'];?></td>
                                                    <td class="no-content">
                                                        <label class="switch s-icons s-outline s-outline-success mr-2" style="margin-bottom: 0px !important">
                                                            <input type="checkbox" <?php echo $exclusive ?> id="exclusive<?php echo $row['login_id'] ?>" onclick="return exclusiveStatus(<?php echo $row['login_id'] ?>)">
                                                            <span class="slider round"></span>
                                                        </label>
                                                    </td>
                                                    <td class="no-content">
                                                        <label class="switch s-icons s-outline s-outline-success mr-2" style="margin-bottom: 0px !important">
                                                            <input type="checkbox" <?php echo $top_brand ?> id="topBrand<?php echo $row['login_id'] ?>" onclick="return topBrandStatus(<?php echo $row['login_id'] ?>)">
                                                            <span class="slider round"></span>
                                                        </label>
                                                    </td>
                                                    <td class="no-content">
                                                        <label class="switch s-icons s-outline s-outline-success mr-2" style="margin-bottom: 0px !important">
                                                            <input type="checkbox" <?php echo $status ?> id="status<?php echo $row['login_id'] ?>" onclick="return pickupStatus(<?php echo $row['login_id'] ?>)">
                                                            <span class="slider round"></span>
                                                        </label>
                                                    </td>
                                                    <?php
                                                        if ((in_array("24", $accessUserArray)) || $control_id == 0){
                                                    ?>
                                                            <td class="no-content">
                                                                <label class="switch s-icons s-outline s-outline-success mr-2" style="margin-bottom: 0px !important">
                                                                    <input type="checkbox" <?php echo $login_status ?> id="login_status<?php echo $row['login_id'] ?>" onclick="return shoploginStatus(<?php echo $row['login_id'] ?>)">
                                                                    <span class="slider round"></span>
                                                                </label>
                                                            </td>
                                                    <?php
                                                        }
                                                    ?>
                                                    <?php
                                                        if ((in_array("22", $accessUserArray)) || $control_id == 0){
                                                    ?>
                                                            <td class="no-content">
                                                                <label class="switch s-icons s-outline s-outline-success mr-2" style="margin-bottom: 0px !important">
                                                                    <input type="checkbox" <?php echo $shop_status ?> id="shop_status<?php echo $row['login_id'] ?>" onclick="return shopStatus(<?php echo $row['login_id'] ?>)">
                                                                    <span class="slider round"></span>
                                                                </label>
                                                            </td>
                                                    <?php
                                                        }
                                                    ?>
                                                    <?php
                                                        if((in_array("20", $accessUserArray) || in_array("21", $accessUserArray) || in_array("28", $accessUserArray) || in_array("29", $accessUserArray)) || $control_id == 0){
                                                    ?>
                                                            <td>
                                                                <ul class="table-controls">
                                                                    <?php
																		if ((in_array("20", $accessUserArray)) || $control_id == 0){
																	?>
                                                                            <li>
                                                                                <a href="edit-shop.php?id=<?php echo $row['shop_id'];?>">
                                                                                    <svg style="width: 28px;height: 28px" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-edit-2 p-1 br-6 mb-1">
                                                                                        <path d="M17 3a2.828 2.828 0 1 1 4 4L7.5 20.5 2 22l1.5-5.5L17 3z"></path>
                                                                                    </svg>
                                                                                </a>
                                                                            </li>
                                                                    <?php
                                                                        }
                                                                    ?>
                                                                    <?php
																		if ((in_array("21", $accessUserArray)) || $control_id == 0){
																	?>
                                                                            <li>
                                                                                <a data-toggle="modal" data-target="#cityDeleteModal<?php echo $row['login_id'] ?>">
                                                                                    <svg style="width: 28px;height: 28px" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-trash p-1 br-6 mb-1">
                                                                                        <polyline points="3 6 5 6 21 6"></polyline>
                                                                                        <path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"></path>
                                                                                    </svg>
                                                                                </a>
                                                                                <form method="post">
                                                                                    <div class="modal fade" id="cityDeleteModal<?php echo $row['login_id'] ?>" tabindex="-1" role="dialog" aria-labelledby="cityDeleteLabel<?php echo $row['login_id'] ?>" aria-hidden="true">
                                                                                        <div class="modal-dialog modal-dialog-centered" role="document">
                                                                                            <div class="modal-content">
                                                                                                <div class="modal-header">
                                                                                                    <h5 class="modal-title" id="cityDeleteLabel<?php echo $row['login_id'] ?>">Delete Shop</h5>
                                                                                                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                                                                                        <svg aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-x"><line x1="18" y1="6" x2="6" y2="18"></line><line x1="6" y1="6" x2="18" y2="18"></line></svg>
                                                                                                    </button>
                                                                                                </div>
                                                                                                <div class="modal-body">
                                                                                                    <p class="text-center">Are you sure to delete <?php echo $row1['login_name'] ?>!</p>
                                                                                                    <input type="hidden" name="login_id" value="<?php echo $row['login_id'] ?>">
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
                                                                    <?php
																		if ((in_array("29", $accessUserArray)) || $control_id == 0){
																	?>
                                                                            <li>
                                                                                <a data-toggle="modal" data-target="#changepassword<?php echo $row['login_id'] ?>">
                                                                                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-unlock">
                                                                                        <rect x="3" y="11" width="18" height="11" rx="2" ry="2"></rect>
                                                                                        <path d="M7 11V7a5 5 0 0 1 9.9-1"></path>
                                                                                    </svg>
                                                                                </a>
                                                                                <div class="modal fade" id="changepassword<?php echo $row['login_id'] ?>" tabindex="-1" role="dialog" aria-labelledby="changepasswordLabel<?php echo $row['login_id'] ?>" aria-hidden="true">
                                                                                    <div class="modal-dialog modal-dialog-centered" role="document">
                                                                                        <div class="modal-content">
                                                                                            <div class="modal-header">
                                                                                                <h5 class="modal-title" id="changepasswordLabel<?php echo $row['login_id'] ?>">Change Password</h5>
                                                                                                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                                                                                    <svg aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-x"><line x1="18" y1="6" x2="6" y2="18"></line><line x1="6" y1="6" x2="18" y2="18"></line></svg>
                                                                                                </button>
                                                                                            </div>
                                                                                            <div class="modal-body">
                                                                                                <div class="row">
                                                                                                    <div class="col-sm-6">
                                                                                                        <label for="name" class="col-form-label">Password</label>
                                                                                                        <input type="password" name="password" id="password<?php echo $row['login_id'];?>" class="form-control" placeholder="Password" autocomplete="off">
                                                                                                    </div>
                                                                                                    <div class="col-sm-6">
                                                                                                        <label for="name" class="col-form-label">Re Password</label>
                                                                                                        <input type="password" name="re_password" id="re_password<?php echo $row['login_id'];?>" class="form-control" placeholder="Re Password" autocomplete="off">
                                                                                                        <p id="PasswordError<?php echo $row['login_id'];?>" class="ErrorMes"></p>
                                                                                                    </div>
                                                                                                </div>
                                                                                                <div class="row">
                                                                                                    <div class="col-sm-12">
                                                                                                        <p id="ErroMsg<?php echo $row['login_id'];?>" class="ErrorMes text-center"></p>
                                                                                                    </div>
                                                                                                </div>
                                                                                            </div>
                                                                                            <div class="modal-footer">
                                                                                                <button class="btn" data-dismiss="modal"><i class="flaticon-cancel-12"></i> Discard</button>
                                                                                                <button name="changepassword" class="btn btn-primary" onclick="checkadminpassword(<?php echo $login_id ?>)">Save</button>
                                                                                            </div>
                                                                                        </div>
                                                                                    </div>
                                                                                </div>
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