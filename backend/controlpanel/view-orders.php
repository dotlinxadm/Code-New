<?php
include('include/connection.php');
date_default_timezone_set("Asia/Dubai");

$date = date("Y-m-d");
$time = date("H:i:s");

$pageName = 'View Order';
$allorderActivation = 'active';
$allorderToggle = 'true';

if ($control_id != 0 && $control_id != 2 && $control_id != 3) {
    header("Location: dashboard.php?err=No access");
}

$order_string = $_REQUEST['id'];

$sql = "SELECT * FROM orders WHERE order_string='$order_string'";
$result = $conn->query($sql);
$row = $result->fetch_assoc();

$payment_method = $row['payment_method'];
$payment_status = $row['payment_status'];
$order_status = $row['order_status'];
$total_amount = $row['total_amount'];
$delivery_partner_id = $row['delivery_partner_id'];

$riderName = '-';
if ($delivery_partner_id) {
    $sql6 = "SELECT * FROM login WHERE login_id='$delivery_partner_id'";
    $result6 = $conn->query($sql6);
    $row6 = $result6->fetch_assoc();

    $riderName = $row6['login_name'];
}

$sql4 = "SELECT * FROM payment_mode WHERE payment_mode_id='$payment_method'";
$result4 = $conn->query($sql4);
$row4 = $result4->fetch_assoc();

$user_id = $row['user_id'];
$order_id = $row['order_id'];

$sql2 = "SELECT * FROM user WHERE user_id='$user_id'";
$result2 = $conn->query($sql2);
$row2 = $result2->fetch_assoc();
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1, shrink-to-fit=no">
    <title>View Order | Moving Bazaar </title>
    <link rel="icon" type="image/x-icon" href="assets/img/favicon.png" />

    <link href="https://fonts.googleapis.com/css?family=Nunito:400,600,700" rel="stylesheet">
    <link href="bootstrap/css/bootstrap.min.css" rel="stylesheet" type="text/css" />
    <link href="assets/css/plugins.css" rel="stylesheet" type="text/css" />
    <link href="assets/css/manual.css" rel="stylesheet" type="text/css" />
    <link href="assets/css/elements/avatar.css" rel="stylesheet" type="text/css" />
    <link href="plugins/notification/snackbar/snackbar.min.css" rel="stylesheet" type="text/css" />

    <link rel="stylesheet" type="text/css" href="assets/css/tables/table-basic.css" />

    <link rel="stylesheet" type="text/css" href="plugins/table/datatable/datatables.css">
    <link rel="stylesheet" type="text/css" href="assets/css/forms/theme-checkbox-radio.css">
    <link rel="stylesheet" type="text/css" href="plugins/table/datatable/dt-global_style.css">
    <link rel="stylesheet" type="text/css" href="assets/css/forms/switches.css">

    <link href="assets/css/components/custom-modal.css" rel="stylesheet" type="text/css" />
    <link rel="stylesheet" href="plugins/font-icons/fontawesome/css/regular.css">
    <link rel="stylesheet" href="plugins/font-icons/fontawesome/css/fontawesome.css">
    <link rel="stylesheet" type="text/css" href="plugins/bootstrap-select/bootstrap-select.min.css">
    <style>
        .table>tbody>tr>td,
        .table>tbody>tr>th,
        .table>tfoot>tr>td,
        .table>tfoot>tr>th,
        .table>thead>tr>td,
        .table>thead>tr>th {
            padding: 10px;
        }
    </style>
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
                                    <div class="col-xl-4 col-md-4 col-sm-4 col-4">
                                        <h4>Order Id: <?php echo $order_string ?></h4>
                                    </div>
                                </div>
                            </div>
                            <div class="widget-content widget-content-area">
                                <form method="post" class="p-4">
                                    <?php
                                        if($control_id != 2){
                                    ?>
                                        <div class="row">
                                            <div class="col-sm-12">
                                                <h3>Customer Details</h3>
                                            </div>
                                        </div>
                                        <div class="row mb-3">
                                            <div class="col-sm-2">
                                                <label class="col-form-label">Name</label>
                                            </div>
                                            <div class="col-sm-4">
                                                <input type="text" name="name" class="form-control" value="<?php echo $row['user_name']; ?>" readonly>
                                            </div>
                                            <div class="col-sm-2">
                                                <label class="col-form-label">Mobile</label>
                                            </div>
                                            <div class="col-sm-4">
                                                <input type="text" name="phone" class="form-control" value="<?php echo $row['user_phone_number']; ?>" readonly>
                                            </div>
                                        </div>
                                        <div class="row mb-3">
                                            <div class="col-sm-2">
                                                <label class="col-form-label">WhatsApp Number</label>
                                            </div>
                                            <div class="col-sm-4">
                                                <input type="email" name="mail" class="form-control" value="<?php echo $row['user_alternate_number']; ?>" readonly>
                                            </div>
                                        </div>
                                        <div class="row mb-3">
                                            <div class="col-sm-2">
                                                <label class="col-form-label">Address</label>
                                            </div>
                                            <div class="col-sm-4">
                                                <textarea name="address" class="custom-textarea" readonly><?php echo $row['user_address_details']; ?></textarea>
                                            </div>
                                        </div>
                                        <div class="row">
                                            <div class="col-sm-12">
                                                <h3>Order Details</h3>
                                            </div>
                                        </div>
                                        <div class="row mb-3">
                                            <div class="col-sm-2">
                                                <label class="col-form-label">Booking Date / Time</label>
                                            </div>
                                            <div class="col-sm-4">
                                                <input type="text" name="order_date" class="form-control" value="<?php echo date('d-m-Y', strtotime($row['order_date'])) . ' / ' . date('h:i A', strtotime($row['order_time'])); ?>" readonly>
                                            </div>
                                            <div class="col-sm-2">
                                                <label class="col-form-label">Payment Method</label>
                                            </div>
                                            <div class="col-sm-4">
                                                <input type="text" name="payment_status" class="form-control" value="<?php echo $row4['payment_mode_name']; ?>" readonly>
                                            </div>
                                        </div>
                                        <div class="row mb-3">
                                            <div class="col-sm-2">
                                                <label class="col-form-label">Delivery Charge</label>
                                            </div>
                                            <div class="col-sm-4">
                                                <input type="text" name="delivery_charge" class="form-control" value="<?php echo $row['delivery_charge']; ?>" readonly>
                                            </div>
                                            <div class="col-sm-2">
                                                <label class="col-form-label">Sub Total</label>
                                            </div>
                                            <div class="col-sm-4">
                                                <input type="text" name="sub_total" class="form-control" value="<?php echo $row['product_total']; ?>" readonly>
                                            </div>
                                        </div>
                                        <div class="row mb-3">
                                            <div class="col-sm-2">
                                                <label class="col-form-label">Total</label>
                                            </div>
                                            <div class="col-sm-4">
                                                <input type="text" name="grand_total" class="form-control" value="<?php echo $row['total_amount']; ?>" readonly>
                                            </div>
                                        </div>
                                    <?php
                                        }
                                    ?>
                                    <div class="row mb-3">
                                        <div class="col-sm-12">
                                            <table class="table table-bordered" style="text-align: center;">
                                                <thead class="thead-dark">
                                                    <tr>
                                                        <th>S.No</th>
                                                        <th>Shop Name</th>
                                                        <th>City Name</th>
                                                        <th>Name</th>
                                                        <th>Qty</th>
                                                        <?php
                                                            if($control_id != 2){
                                                        ?>
                                                            <th>Price</th>
                                                            <th>Total</th>
                                                        <?php
                                                            }
                                                        ?>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    <?php
                                                    if($control_id != 2){
                                                        $sql3 = "SELECT * FROM order_detail WHERE order_id='$order_id'";
                                                    } else{
                                                        $sql3 = "SELECT * FROM order_detail WHERE order_id='$order_id' AND shop_id = '$login_id'";
                                                    }
                                                    $result3 = $conn->query($sql3);
                                                    $count = 1;
                                                    while ($row3 = $result3->fetch_assoc()) {

                                                        $total_amount = $row3['quantity'] * $row3['product_price'];
                                                    ?>
                                                        <tr>
                                                            <td><?php echo $count++; ?></td>
                                                            <td><?php echo $row3['shop_name']; ?></td>
                                                            <td><?php echo $row3['city_name']; ?></td>
                                                            <td><?php echo $row3['name'] . ' (' . $row3['product_variation_name'] . ')'; ?></td>
                                                            <td><?php echo $row3['quantity']; ?></td>
                                                            <?php
                                                                if($control_id != 2){
                                                            ?>
                                                                <td><?php echo $row3['product_price']; ?></td>
                                                                <td><?php echo number_format($total_amount, 2); ?></td>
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
</body>

</html>