<?php
    include('include/connection.php');

    $pageName = 'Partners';
    $partnerActivation = 'active';
    $partnerToggle = 'true';

    if ($control_id != 0){
        header("Location: dashboard.php?err=No access to view that page");
    }

    $uploadDir = __DIR__ . '/../uploads/partners/';
    if (!is_dir($uploadDir)) {
        mkdir($uploadDir, 0755, true);
    }

    if(isset($_POST['add'])){
        $partner_logo = '';

        if(!empty($_FILES['partner_logo']['name'])){
            $ext = pathinfo($_FILES['partner_logo']['name'], PATHINFO_EXTENSION);
            $fileName = 'partner_' . time() . '_' . uniqid() . '.' . $ext;
            if(move_uploaded_file($_FILES['partner_logo']['tmp_name'], $uploadDir . $fileName)){
                $partner_logo = 'https://admin.movingbazaar.com/uploads/partners/' . $fileName;
            }
        }

        if($partner_logo){
            $sql = "INSERT INTO partner (partner_name, partner_logo) VALUES ('','$partner_logo')";
            if($conn->query($sql) === TRUE){
                header("Location: partners.php?msg=Partner added!");
            } else {
                header("Location: partners.php?msg=Failed to add partner");
            }
        } else {
            header("Location: partners.php?msg=Logo upload failed");
        }
        exit;
    }

    if(isset($_POST['edit'])){
        $partner_id = $_POST['partner_id'];

        if(!empty($_FILES['partner_logo']['name'])){
            $ext = pathinfo($_FILES['partner_logo']['name'], PATHINFO_EXTENSION);
            $fileName = 'partner_' . time() . '_' . uniqid() . '.' . $ext;
            if(move_uploaded_file($_FILES['partner_logo']['tmp_name'], $uploadDir . $fileName)){
                $partner_logo = 'https://admin.movingbazaar.com/uploads/partners/' . $fileName;
                $sql = "UPDATE partner SET partner_logo='$partner_logo' WHERE partner_id='$partner_id'";
            }
        }

        if(isset($sql) && $conn->query($sql) === TRUE){
            header("Location: partners.php?msg=Partner updated!");
        } else {
            header("Location: partners.php?msg=Failed to update partner");
        }
        exit;
    }

    if(isset($_POST['delete'])){
        $partner_id = $_POST['partner_id'];

        $sql = "DELETE FROM partner WHERE partner_id='$partner_id'";
        if($conn->query($sql) === TRUE){
            header("Location: partners.php?msg=Partner deleted!");
        } else {
            header("Location: partners.php?msg=Failed to delete partner");
        }
        exit;
    }

    if(isset($_POST['update_title'])){
        $section_title = $_POST['section_title'];

        $sql = "UPDATE partner_settings SET section_title='$section_title' WHERE id=1";
        if($conn->query($sql) === TRUE){
            header("Location: partners.php?msg=Section title updated!");
        } else {
            header("Location: partners.php?msg=Failed to update title");
        }
        exit;
    }

    $sql = "SELECT section_title FROM partner_settings WHERE id=1";
    $result = $conn->query($sql);
    $settingsRow = $result->fetch_assoc();
    $section_title = $settingsRow['section_title'] ?? 'Partners';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1, shrink-to-fit=no">
    <title>Partners | Moving Bazaar</title>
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
                                    <div class="col-sm-12">
                                        <label for="section_title" class="col-form-label">Section Title (shown on website)</label>
                                        <form method="post" class="form-inline">
                                            <input type="text" name="section_title" id="section_title" class="form-control mr-2" style="width: 300px" value="<?php echo htmlspecialchars($section_title) ?>" required>
                                            <button type="submit" name="update_title" class="btn btn-primary">Save Title</button>
                                        </form>
                                    </div>
                                </div>
                            </div>
                            <div class="widget-header">
                                <div class="row">
                                    <div class="col-xl-10 col-md-10 col-sm-10 col-10">
                                        <h4>All Partners</h4>
                                    </div>
                                    <div class="col-xl-2 col-md-2 col-sm-2 col-2">
                                        <a class="btn btn-primary float-right mt-2" data-toggle="modal" data-target="#partnerAddModal">Add New</a>
                                        <form method="post" enctype="multipart/form-data">
                                            <div class="modal fade" id="partnerAddModal" tabindex="-1" role="dialog" aria-labelledby="partnerAddLabel" aria-hidden="true">
                                                <div class="modal-dialog modal-dialog-centered modal-lg" role="document">
                                                    <div class="modal-content">
                                                        <div class="modal-header">
                                                            <h5 class="modal-title" id="partnerAddLabel">Add Partner</h5>
                                                            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                                                <svg aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-x"><line x1="18" y1="6" x2="6" y2="18"></line><line x1="6" y1="6" x2="18" y2="18"></line></svg>
                                                            </button>
                                                        </div>
                                                        <div class="modal-body">
                                                            <div class="row">
                                                                <div class="col-sm-12">
                                                                    <label for="partner_logo" class="col-form-label">Partner Logo</label>
                                                                    <input type="file" name="partner_logo" id="partner_logo" class="form-control" accept="image/*" required>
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
                                </div>
                            </div>
                            <div class="widget-content widget-content-area">
                                <table id="zero-config" class="table dt-table-hover" style="width:100%">
                                    <thead>
                                        <tr>
                                            <th>#</th>
                                            <th>Logo</th>
                                            <th>Status</th>
                                            <th class="no-content">Actions</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php
                                            $sql = "SELECT * FROM partner ORDER BY partner_arrangement ASC, partner_id DESC";
                                            $result = $conn->query($sql);
                                            $count = 1;
                                            while($row = $result->fetch_assoc()){
                                                $partner_id = $row['partner_id'];
                                                $status = $row['status'] ? 'checked' : '';
                                        ?>
                                                <tr>
                                                    <td><?php echo $count++ ?></td>
                                                    <td><img src="<?php echo htmlspecialchars($row['partner_logo']) ?>" style="height: 60px;width: 60px;object-fit:contain"></td>
                                                    <td class="no-content">
                                                        <label class="switch s-icons s-outline s-outline-success mr-2" style="margin-bottom: 0px !important">
                                                            <input type="checkbox" <?php echo $status ?> id="status<?php echo $partner_id ?>" onclick="return partnerStatus(<?php echo $partner_id ?>)">
                                                            <span class="slider round"></span>
                                                        </label>
                                                    </td>
                                                    <td>
                                                        <ul class="table-controls">
                                                            <li>
                                                                <a data-toggle="modal" data-target="#partnerEditModal<?php echo $partner_id ?>">
                                                                    <svg style="width: 28px;height: 28px" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-edit-2 p-1 br-6 mb-1">
                                                                        <path d="M17 3a2.828 2.828 0 1 1 4 4L7.5 20.5 2 22l1.5-5.5L17 3z"></path>
                                                                    </svg>
                                                                </a>
                                                                <form method="post" enctype="multipart/form-data">
                                                                    <div class="modal fade" id="partnerEditModal<?php echo $partner_id ?>" tabindex="-1" role="dialog" aria-labelledby="partnerEditLabel<?php echo $partner_id ?>" aria-hidden="true">
                                                                        <div class="modal-dialog modal-dialog-centered modal-lg" role="document">
                                                                            <div class="modal-content">
                                                                                <div class="modal-header">
                                                                                    <h5 class="modal-title" id="partnerEditLabel<?php echo $partner_id ?>">Edit Partner</h5>
                                                                                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                                                                        <svg aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-x"><line x1="18" y1="6" x2="6" y2="18"></line><line x1="6" y1="6" x2="18" y2="18"></line></svg>
                                                                                    </button>
                                                                                </div>
                                                                                <div class="modal-body">
                                                                                    <div class="row">
                                                                                                        <div class="col-sm-12">
                                                                                            <label class="col-form-label">Current Logo</label><br>
                                                                                            <img src="<?php echo htmlspecialchars($row['partner_logo']) ?>" style="height: 60px;width: 60px;object-fit:contain">
                                                                                        </div>
                                                                                        <div class="col-sm-12 mt-3">
                                                                                            <label for="partner_logo" class="col-form-label">Replace Logo (optional)</label>
                                                                                            <input type="file" name="partner_logo" class="form-control" accept="image/*">
                                                                                        </div>
                                                                                        <input type="hidden" name="partner_id" value="<?php echo $partner_id ?>">
                                                                                    </div>
                                                                                </div>
                                                                                <div class="modal-footer">
                                                                                    <button class="btn" data-dismiss="modal"><i class="flaticon-cancel-12"></i> Discard</button>
                                                                                    <button type="submit" name="edit" class="btn btn-primary">Save</button>
                                                                                </div>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                </form>
                                                            </li>
                                                            <li>
                                                                <a data-toggle="modal" data-target="#partnerDeleteModal<?php echo $partner_id ?>">
                                                                    <svg style="width: 28px;height: 28px" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-trash p-1 br-6 mb-1">
                                                                        <polyline points="3 6 5 6 21 6"></polyline>
                                                                        <path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"></path>
                                                                    </svg>
                                                                </a>
                                                                <form method="post">
                                                                    <div class="modal fade" id="partnerDeleteModal<?php echo $partner_id ?>" tabindex="-1" role="dialog" aria-labelledby="partnerDeleteLabel<?php echo $partner_id ?>" aria-hidden="true">
                                                                        <div class="modal-dialog modal-dialog-centered" role="document">
                                                                            <div class="modal-content">
                                                                                <div class="modal-header">
                                                                                    <h5 class="modal-title" id="partnerDeleteLabel<?php echo $partner_id ?>">Delete Partner</h5>
                                                                                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                                                                        <svg aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-x"><line x1="18" y1="6" x2="6" y2="18"></line><line x1="6" y1="6" x2="18" y2="18"></line></svg>
                                                                                    </button>
                                                                                </div>
                                                                                <div class="modal-body">
                                                                                    <p class="text-center">Are you sure to delete this partner?</p>
                                                                                    <input type="hidden" name="partner_id" value="<?php echo $partner_id ?>">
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
    </script>
    <script>
        function partnerStatus(id) {
            $.ajax({
                type: "POST",
                url: "ajax/partnerStatus.php",
                data: { 'id': id },
                success: function (data) {
                    let response = JSON.parse(data);
                    if (response.status) {
                        Snackbar.show({
                            text: response.message,
                            pos: 'bottom-right',
                            actionText: 'Success',
                            actionTextColor: '#A1D433',
                            duration: 5000
                        });
                        return true;
                    } else {
                        Snackbar.show({
                            text: response.message,
                            pos: 'bottom-right',
                            actionText: 'Error',
                            actionTextColor: '#EA6060',
                            duration: 5000
                        });
                        return false;
                    }
                }
            });
        }
    </script>
</body>
</html>
