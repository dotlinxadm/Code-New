<?php
    include('include/connection.php');
    include('../api/onesignalManager.php');

    $pageName = 'Shop Payment';
    $shopActivation = 'active';
	$shopToggle = 'true';

    $id = $_REQUEST['id'];
    $page = $_REQUEST['page'];

    $sql = "SELECT * FROM login WHERE login_id='$id' AND control='2'";
    $result = $conn->query($sql);
    if($result->num_rows < 1)
    {
        header("Location: $page.php?msg=Something Wrong!");
    }

    $sql = "SELECT login_name FROM login WHERE login_id='$id'";
    $result = $conn->query($sql);
    $loginTable = $result->fetch_assoc();

    $msg = "Hi ".$loginTable['login_name'];

    $sql = "SELECT * FROM shop WHERE login_id='$id'";
    $result = $conn->query($sql);
    $row = $result->fetch_assoc();

    $wallet = $row['wallet'];
    $shop_id = $row['shop_id'];

    if(isset($_POST['add'])){
        $date = $_POST['date'];
        $amount = $_POST['amount'];
        $mode = $_POST['mode'];

        switch($mode){
            case 0: 
                $payMode = 'Cash';
                break;
            case 1: 
                $payMode = 'GPay';
                break;
            case 2: 
                $payMode = 'Account';
                break;
        }

        $new_wallet = $wallet-$amount;

        if($amount > 0 && $amount <= $wallet){
            $sql = "INSERT INTO shop_payment (date,amount,shop_id,mode) VALUES ('$date','$amount','$id','$mode')";
            if($conn->query($sql)==TRUE){
                $sql = "UPDATE shop SET wallet='$new_wallet' WHERE shop_id='$shop_id'";
                if($conn->query($sql)==TRUE){
                    $res = sendnotificationToManager($id, $msg, "Payment done by $payMode!", '', 0, 0, '', 2);

                    header("Location: $page.php?msg=Payment added!");
                }else{
                    header("Location: $page.php?msg=Failed!");
                }
            }else{
                header("Location: $page.php?msg=Failed!");
            }
        } else{
            header("Location: $page.php?msg=Amount must be less than $wallet");
        }
    }
    if(isset($_POST['delete']))
    {
        $sql = "DELETE FROM shop_payment WHERE shop_id='$id'";
        if($conn->query($sql)==TRUE)
        {
            header("Location: $page.php?msg=Deleted!");
        }
    }
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1, shrink-to-fit=no">
    <title>Pay to Shop | Moving Bazaar</title>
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
                                    <div class="col-xl-7 col-md-7 col-sm-7 col-7">
                                        <h4>Payment List</h4>
                                    </div>
                                    <div class="col-xl-3 col-md-3 col-sm-3 col-3">
                                        <h4>Cash In Hand:  ₹.<?php echo $wallet; ?></h4>
                                    </div>
                                    <div class="col-xl-2 col-md-2 col-sm-2 col-2">
                                        <a class="btn btn-primary float-right mt-2" data-toggle="modal" data-target="#cityModal">Add New</a>
                                        <!-- <form method="post">
                                            <input type="submit" value="Clear" name="delete" class="btn btn-danger" style="margin-top: 8px">
                                        </form> -->
                                        <form method="post">
                                            <div class="modal fade" id="cityModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
                                                <div class="modal-dialog modal-dialog-centered modal-lg" role="document">
                                                    <div class="modal-content">
                                                        <div class="modal-header">
                                                            <h5 class="modal-title" id="exampleModalLabel">Make Payment</h5>
                                                            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                                                <svg aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-x"><line x1="18" y1="6" x2="6" y2="18"></line><line x1="6" y1="6" x2="18" y2="18"></line></svg>
                                                            </button>
                                                        </div>
                                                        <div class="modal-body">
                                                            <div class="row">
                                                                <div class="col-sm-4">
                                                                    <label for="name" class="col-form-label">Date</label>
                                                                    <input type="date" name="date" id="date" class="form-control" placeholder="Date" value="<?php echo date('Y-m-d') ?>" autocomplete="off">
                                                                </div>
                                                                <div class="col-sm-4">
                                                                    <label for="name" class="col-form-label">Amount</label>
                                                                    <input type="number" name="amount" id="amount" class="form-control" placeholder="Amount" autocomplete="off">
                                                                </div>
                                                                <div class="col-sm-4">
                                                                    <label for="mode" class="col-form-label">Mode</label>
                                                                    <select name="mode" id="mode" class="form-control" required>
                                                                        <option value selected>Select Mode</option>
                                                                        <option value="0">Cash</option>
                                                                        <option value="1">GPay</option>
                                                                        <option value="2">Account</option>
                                                                    </select>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div class="modal-footer">
                                                            <button class="btn" data-dismiss="modal"><i class="flaticon-cancel-12"></i> Discard</button>
                                                            <input type="submit" name="add" class="btn btn-primary" onclick="return checkPay(event)" value="Add" />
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
                                            <th class="text-center">#</th>
                                            <th class="text-center">Date</th>
                                            <th class="text-center">Amount</th>
                                            <th class="text-center">Mode</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php
                                            $sql = "SELECT * FROM shop_payment WHERE shop_id='$id'";
                                            $result = $conn->query($sql);
                                            $count = 1;
                                            while($row = $result->fetch_assoc()){
                                                $mode = '';

                                                switch($row['mode']){
                                                    case 0: 
                                                        $mode = 'Cash';
                                                        break;
                                                    case 1: 
                                                        $mode = 'GPay';
                                                        break;
                                                    case 2: 
                                                        $mode = 'Account';
                                                        break;
                                                }
                                        ?>
                                                <tr>
                                                    <td class="text-center"><?php echo $count++ ?></td>
                                                    <td class="text-center"><?php echo date('d-m-Y', strtotime($row['date'])) ?></td>
                                                    <td class="text-center">₹ <?php echo number_format($row['amount'], 2) ?></td>
                                                    <td class="text-center"><?php echo $mode ?></td>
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