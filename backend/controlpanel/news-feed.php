<?php
    include('include/connection.php');

    $pageName = 'News Feed';
    $newsActivation = 'active';
    $newsToggle = 'true';

    // $sql4 = "SELECT * FROM admin_access_users WHERE login_id='$login_id' AND (admin_access_id=103 OR admin_access_id=104 OR admin_access_id=105 OR admin_access_id=106)";
    // $result4 = $conn->query($sql4);
    // $totalCount = $result4->num_rows;
    // $accessUserArray = [];
    // if($totalCount || $control_id == 0){
    //     while($accessUserTable = $result4->fetch_assoc()){
    //         array_push($accessUserArray, $accessUserTable['admin_access_id']);
    //     }
    // }

	if ((!in_array("103", $accessUserArray)) && $control_id != 0){
        header("Location: dashboard.php?err=No access to view that page");
    }

    if(isset($_POST['add'])){
        $body = $_POST['body'];
        $image = $_POST['image'];

        $sql = "INSERT INTO news_feeds (news_feeds_body,news_feeds_image) VALUES ('$body','$image')";
        if($conn->query($sql) === TRUE){
            header("Location: news-feed.php?msg=News feed added!");
        }
    }
    if(isset($_POST['edit'])){
        $body = $_POST['body'];
        $image = $_POST['image'];
        $news_feeds_id = $_POST['news_feeds_id'];

        $sql = "UPDATE news_feeds SET news_feeds_body='$body',news_feeds_image='$image' WHERE news_feeds_id='$news_feeds_id'";
        if($conn->query($sql) === TRUE){
            header("Location: news-feed.php?msg=News feed updated!");
        }
    }
    if(isset($_POST['delete'])){
        $news_feeds_id = $_POST['news_feeds_id'];

        $sql = "DELETE FROM news_feeds WHERE news_feeds_id='$news_feeds_id'";
        if($conn->query($sql) === TRUE){
            header("Location: news-feed.php?msg=News feed deleted!");
        }
    }
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1, shrink-to-fit=no">
    <title>News Feed | Moving Bazaar</title>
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
                                        <h4>All News Feeds</h4>
                                    </div>
                                    <?php
                                        if ((in_array("104", $accessUserArray)) || $control_id == 0){
                                    ?>
                                            <div class="col-xl-2 col-md-2 col-sm-2 col-2">
                                                <a class="btn btn-primary float-right mt-2" data-toggle="modal" data-target="#cityModal">Add New</a>
                                                <form method="post">
                                                    <div class="modal fade" id="cityModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
                                                        <div class="modal-dialog modal-dialog-centered modal-lg" role="document">
                                                            <div class="modal-content">
                                                                <div class="modal-header">
                                                                    <h5 class="modal-title" id="exampleModalLabel">Add News Feeds</h5>
                                                                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                                                        <svg aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-x"><line x1="18" y1="6" x2="6" y2="18"></line><line x1="6" y1="6" x2="18" y2="18"></line></svg>
                                                                    </button>
                                                                </div>
                                                                <div class="modal-body">
                                                                    <div class="row">
                                                                        <div class="col-sm-12">
                                                                            <label for="name" class="col-form-label">News Body</label>
                                                                            <input type="text" name="body" id="body" class="form-control" placeholder="News Body" autocomplete="off">
                                                                        </div>
                                                                        <div class="col-sm-12">
                                                                            <label for="name" class="col-form-label">Image</label>
                                                                            <input type="text" name="image" id="image" class="form-control" placeholder="Image" autocomplete="off">
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                                <div class="modal-footer">
                                                                    <button class="btn" data-dismiss="modal"><i class="flaticon-cancel-12"></i> Discard</button>
                                                                    <button type="submit" name="add" class="btn btn-primary" onclick="return newsCheck()">Add</button>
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
                                            <th>Body</th>
                                            <th>Image</th>
                                            <?php
                                                if (in_array("105", $accessUserArray) || in_array("106", $accessUserArray) || $control_id == 0){
                                            ?>
                                                    <th class="no-content">Actions</th>
                                            <?php
                                                }
                                            ?>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php
                                            $sql = "SELECT * FROM news_feeds";
                                            $result = $conn->query($sql);
                                            $count = 1;
                                            while($row = $result->fetch_assoc()){
                                                $news_feeds_id = $row['news_feeds_id'];
                                                $status = '';

                                        ?>
                                                <tr>
                                                    <td><?php echo $count++ ?></td>
                                                    <td><?php echo $row['news_feeds_body'];?></td>
                                                    <td><img src="<?php echo $row['news_feeds_image'];?>" alt="news_feeds_body" style="height: 100px;width: 100px"></td>
                                                    <?php
                                                        if (in_array("105", $accessUserArray) || in_array("106", $accessUserArray) || $control_id == 0){
                                                    ?>
                                                            <td>
                                                                <ul class="table-controls">
                                                                    <?php
                                                                        if (in_array("105", $accessUserArray) || $control_id == 0){
                                                                    ?>
                                                                            <li>
                                                                                <a data-toggle="modal" data-target="#cityModal<?php echo $row['news_feeds_id'] ?>">
                                                                                    <svg style="width: 28px;height: 28px" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-edit-2 p-1 br-6 mb-1">
                                                                                        <path d="M17 3a2.828 2.828 0 1 1 4 4L7.5 20.5 2 22l1.5-5.5L17 3z"></path>
                                                                                    </svg>
                                                                                </a>
                                                                                <form method="post">
                                                                                    <div class="modal fade" id="cityModal<?php echo $row['news_feeds_id'] ?>" tabindex="-1" role="dialog" aria-labelledby="cityLabel<?php echo $row['news_feeds_id'] ?>" aria-hidden="true">
                                                                                        <div class="modal-dialog modal-dialog-centered modal-lg" role="document">
                                                                                            <div class="modal-content">
                                                                                                <div class="modal-header">
                                                                                                    <h5 class="modal-title" id="cityLabel<?php echo $row['news_feeds_id'] ?>">Edit News Feed</h5>
                                                                                                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                                                                                        <svg aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-x"><line x1="18" y1="6" x2="6" y2="18"></line><line x1="6" y1="6" x2="18" y2="18"></line></svg>
                                                                                                    </button>
                                                                                                </div>
                                                                                                <div class="modal-body">
                                                                                                    <div class="row">
                                                                                                        <div class="col-sm-12">
                                                                                                            <label for="name" class="col-form-label">News Body</label>
                                                                                                            <input type="text" name="body" id="body<?php echo $row['news_feeds_id'];?>" value="<?php echo $row['news_feeds_body'] ?>" class="form-control" placeholder="News Body" autocomplete="off">
                                                                                                        </div>
                                                                                                        <div class="col-sm-12">
                                                                                                            <label for="name" class="col-form-label">Image</label>
                                                                                                            <input type="text" name="image" id="image<?php echo $row['news_feeds_id'];?>" value="<?php echo $row['news_feeds_image'] ?>" class="form-control" placeholder="Image" autocomplete="off">
                                                                                                        </div>
                                                                                                        <input type="hidden" name="news_feeds_id" value="<?php echo $row['news_feeds_id'] ?>">
                                                                                                    </div>
                                                                                                </div>
                                                                                                <div class="modal-footer">
                                                                                                    <button class="btn" data-dismiss="modal"><i class="flaticon-cancel-12"></i> Discard</button>
                                                                                                    <button type="submit" name="edit" class="btn btn-primary" onclick="return editnewsCheck(<?php echo $row['news_feeds_id'] ?>)">Save</button>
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
                                                                        if (in_array("106", $accessUserArray) || $control_id == 0){
                                                                    ?>
                                                                            <li>
                                                                                <a data-toggle="modal" data-target="#cityDeleteModal<?php echo $row['news_feeds_id'] ?>">
                                                                                    <svg style="width: 28px;height: 28px" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-trash p-1 br-6 mb-1">
                                                                                        <polyline points="3 6 5 6 21 6"></polyline>
                                                                                        <path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"></path>
                                                                                    </svg>
                                                                                </a>
                                                                                <form method="post">
                                                                                    <div class="modal fade" id="cityDeleteModal<?php echo $row['news_feeds_id'] ?>" tabindex="-1" role="dialog" aria-labelledby="cityDeleteLabel<?php echo $row['news_feeds_id'] ?>" aria-hidden="true">
                                                                                        <div class="modal-dialog modal-dialog-centered" role="document">
                                                                                            <div class="modal-content">
                                                                                                <div class="modal-header">
                                                                                                    <h5 class="modal-title" id="cityDeleteLabel<?php echo $row['news_feeds_id'] ?>">Delete News Feed</h5>
                                                                                                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                                                                                        <svg aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-x"><line x1="18" y1="6" x2="6" y2="18"></line><line x1="6" y1="6" x2="18" y2="18"></line></svg>
                                                                                                    </button>
                                                                                                </div>
                                                                                                <div class="modal-body">
                                                                                                    <p class="text-center">Are you sure to delete <?php echo $row['category_name'] ?>!</p>
                                                                                                    <input type="hidden" name="news_feeds_id" value="<?php echo $row['news_feeds_id'] ?>">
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