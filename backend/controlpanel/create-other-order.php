<?php
    include('include/connection.php');
    include("../api/fcm.php");
    include('../api/distance_calculator.php');
    include('../api/nearby_contents.php');
    date_default_timezone_set("Asia/Dubai");

    $pageName = 'Create Other Orders';
    $createOtherOrderActivation = 'active';
    $createOtherOrderToggle = 'true';

	if ((!in_array("198", $accessUserArray)) && $control_id != 0){
        header("Location: dashboard.php?err=No access to view that page");
    }

    $date = date('Y-m-d');
    $time = date('H:i:s');
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1, shrink-to-fit=no">
    <title>Create Other Orders | Moving Bazaar</title>
    <link rel="icon" type="image/x-icon" href="assets/img/favicon.png"/>
    <!-- <meta http-equiv="refresh" content="20"> -->
    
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
    <link rel="stylesheet" type="text/css" href="assets/css/forms/switches.css">

    <style>
        ul{
            list-style-type: none;
        }

        input::-webkit-outer-spin-button,
        input::-webkit-inner-spin-button {
            -webkit-appearance: none;
            margin: 0;
        }

        .btn-primary.disabled, .btn-primary.btn[disabled], .btn-primary:disabled{
            background-color: #0090D4 !important;
            border-color: #0090D4 !important;
        }
  
        /* input[type=number] {
            -moz-appearance: textfield;
        } */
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
                                    <div class="col-xl-9 col-md-9 col-sm-9 col-9">
                                        <h4><?php echo $pageName ?></h4>
                                    </div>
                                    <div class="col-xl-3 col-md-3 col-sm-3 col-3 d-flex align-items-center justify-content-end">
                                        <a class="btn btn-primary" href="add_user_and_address.php">Add Address</a>
                                    </div>
                                </div>
                            </div>
                            <div class="widget-content widget-content-area">

                                <div class="p-4">
                                    <div class="row mb-2">
                                        <div class="col-sm-6">
                                            <label for="user_mobile_number">Enter mobile number</label>
                                            <input type="text" class="form-control" name="user_mobile_number" id="user_mobile_number" placeholder="Enter mobile number" onchange="checkMobileNumber(this.value)" required>
                                            <input type="hidden" name="userId" id="userId">
                                        </div>
                                        <div class="col-sm-6">
                                            <label for="pickup_address">Choose pickup address</label>
                                            <select class="form-control" name="pickup_address" id="pickup_address" required onchange="setPickupAddress(this.value)"></select>
                                        </div>
                                    </div>
                                    <div class="row mb-2">
                                        <div class="col-sm-6">
                                            <label for="delivery_address">Choose delivery address</label>
                                            <select class="form-control" name="delivery_address" id="delivery_address" required onchange="setDeliveryAddress(this.value)"></select>
                                        </div>
                                        <div class="col-sm-3">
                                            <label for="city">City</label>
                                            <select class="form-control" name="city" id="city" required>
                                                <option selected value disabled>Select City</option>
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
                                        <div class="col-sm-3 col-md-3">
                                            <p>Product</p>
                                            <a class="btn btn-primary" data-toggle="modal" data-target="#productModal">Add Product</a>
                                            <div class="modal fade" id="productModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
                                                <div class="modal-dialog modal-dialog-centered modal-lg" role="document">
                                                    <div class="modal-content">
                                                        <div class="modal-header">
                                                            <h5 class="modal-title" id="exampleModalLabel">Add Product</h5>
                                                            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                                                <svg aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-x"><line x1="18" y1="6" x2="6" y2="18"></line><line x1="6" y1="6" x2="18" y2="18"></line></svg>
                                                            </button>
                                                        </div>
                                                        <div class="modal-body">
                                                            <div class="row">
                                                                <div class="col-sm-4">
                                                                    <label for="product" class="col-form-label">Product Name</label>
                                                                    <input type="text" name="product" id="product" class="form-control" placeholder="Product" autocomplete="off" required>
                                                                </div>
                                                                <div class="col-sm-4">
                                                                    <label for="quantity" class="col-form-label">Quantity</label>
                                                                    <input type="number" name="quantity" id="quantity" class="form-control" placeholder="Quantity" autocomplete="off" required>
                                                                </div>
                                                                <div class="col-sm-4">
                                                                    <label for="price" class="col-form-label">Price (Per qty)</label>
                                                                    <input type="number" name="price" id="price" class="form-control" placeholder="Price (Per qty)" autocomplete="off" required>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div class="modal-footer">
                                                            <button class="btn" data-dismiss="modal"><i class="flaticon-cancel-12"></i> Discard</button>
                                                            <button class="btn btn-primary" type="button" onclick="addCart()">Add</button>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="row table-responsive mb-4 mt-4" id="cartProdTable">
                                        <table class="table table-hover non-hover" style="width:100%">
                                            <thead>
                                                <tr>
                                                    <th class="text-center">Name</th>
                                                    <th class="text-center">Qty</th>
                                                    <th class="text-center">Price</th>
                                                </tr>
                                            </thead>
                                            <tbody id="renderCartProducts">
                                                <tr>
                                                    <td class="text-center" colspan="3">Cart is empty</td>
                                                </tr>
                                            </tbody>
                                        </table>
                                    </div>
                                    <div class="row mt-2 mt-4">
                                        <div class="col-sm-3" id="DeliCharge">
                                            <input type="hidden" name="product_total" id="product_total">
                                            <label for="delivery_charge">Delivery Charge</label>
                                            <input type="number" class="form-control" name="delivery_charge" id="delivery_charge" placeholder="Delivery charge" value="0" required onchange="calculateTotalAmount()">
                                        </div>
                                        <div class="col-sm-3" id="PackCharge">
                                            <label for="packing_charge">Packing Charge</label>
                                            <input type="number" class="form-control" name="packing_charge" id="packing_charge" placeholder="Packing charge" value="0" required onchange="calculateTotalAmount()">
                                        </div>
                                        <div class="col-sm-3" id="PeakCharge">
                                            <label for="peak_charge">Peak Charge</label>
                                            <input type="number" class="form-control" name="peak_charge" id="peak_charge" placeholder="Peak charge" value="0" required onchange="calculateTotalAmount()">
                                        </div>
                                        <div class="col-sm-3" id="SurgeCharge">
                                            <label for="surge_charge">Surge Charge</label>
                                            <input type="number" class="form-control" name="surge_charge" id="surge_charge" placeholder="Surge charge" value="0" required onchange="calculateTotalAmount()">
                                        </div>
                                        <div class="col-sm-3" id="paymentMode">
                                            <label for="payment_mode">Payment mode</label>
                                            <select class="form-control" name="payment_mode" id="payment_mode" required>
                                                <option selected value disabled>Select payment mode</option>
                                                <option value="1">Unpaid</option>
                                                <option value="2">Paid</option>
                                            </select>
                                        </div>
                                        <div class="col-sm-3">
                                            <label for="total_amount">Total Amount</label>
                                            <input type="number" class="form-control" name="total_amount" id="total_amount" placeholder="Total Amount" value="0" disabled>
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="col-sm-12">
                                            <input type="submit" name="createBtn" id="createBtn" value="Create" class="btn btn-primary mt-4" style="float:right" onclick="createOrder()">
                                        </div>
                                    </div>
                                </div>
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
    <script src="assets/js/otherOrder.js"></script>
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
    <script src="plugins/bootstrap-select/bootstrap-select.min.js"></script>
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
            "lengthMenu": [20, 30, 50, 100],
            "pageLength": 20
        });
    </script>
</body>
</html>