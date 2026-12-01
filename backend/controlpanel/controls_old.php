<?php
    include('include/connection.php');
    include('../api/password.php');
    date_default_timezone_set("Asia/Dubai");
    $date = date('Y-m-d');
	$time = date('H:i:s');

    $pageName = 'Control';
    $controlActivation = 'active';
    $controlToggle = 'true';

	if ((!in_array("85", $accessUserArray)) && $control_id != 0){
        header("Location: dashboard.php?err=No access to view that page");
    }

    $sql1 = "SELECT * FROM app_control";
    $result1 = $conn->query($sql1);
    $row1 = $result1->fetch_assoc();

    if(isset($_POST['add'])){
        $maximum_distance = $_POST['maximum_distance'];
        $pick_delivery_charge = $_POST['pick_delivery_charge'];
        $whatsapp = $_POST['whatsapp'];
        $mobile_number = $_POST['mobile_number'];
        $facebook = $_POST['facebook'];
        $instagram = $_POST['instagram'];
        $km = $_POST['km'];
        $extra_charge = $_POST['extra_charge'];
        $notification_type = $_POST['notification_type'];
        $qr_link = $_POST['qr_link'];
        $deal_of_the_day_banner = $_POST['deal_of_the_day_banner'];
        $otp_message = $_POST['otp_message'];
        $referal_wallet_amount = $_POST['referal_wallet_amount'];
        $refered_wallet_amount = $_POST['refered_wallet_amount'];
        $deliver_referral_amount = $_POST['deliver_referral_amount'];
        $deliver_referred_amount = $_POST['deliver_referred_amount'];
        $minimum_wallet_order = $_POST['minimum_wallet_order'];
        $referral_content = $_POST['referral_content'];
        // $task_amount = $_POST['task_amount'];
        $mql = $_POST['mql'];
        $mbv = $_POST['mbv'];
        $header_image = $_POST['header_image'];
        $pickndelivery_banner = $_POST['pickndelivery_banner'];
        $medical_whatsapp_number = $_POST['medical_whatsapp_number'];

        $sql = "UPDATE app_control SET medical_whatsapp_number='$medical_whatsapp_number',header_image='$header_image',mql=$mql,mbv=$mbv,mobile_number='$mobile_number',referal_wallet_amount='$referal_wallet_amount',refered_wallet_amount='$refered_wallet_amount',deliver_referral_amount='$deliver_referral_amount',deliver_referred_amount='$deliver_referred_amount',deal_of_the_day_banner='$deal_of_the_day_banner',qr_link='$qr_link',maximum_distance='$maximum_distance',pick_delivery_charge='$pick_delivery_charge',upto_km='$km',extra_charge='$extra_charge',whatsapp='$whatsapp',facebook='$facebook',instagram='$instagram',notification_type='$notification_type',otp_message='$otp_message',referral_content='$referral_content',minimum_wallet_order='$minimum_wallet_order',pickndelivery_banner='$pickndelivery_banner'";
        if($conn->query($sql) === TRUE){
            $sql3 = "INSERT INTO updated_by (updated_by,date,time,comment,description,control) VALUES ('Control updated by $control_name', '$date', '$time', 'Control', 'Update Control', '$control_id')";
            $conn->query($sql3);

            header("Location: controls.php?msg=Controls Updated!");
        }else{
            header("Location: controls.php?msg=Controls Updation Failed!");
        }
    }
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1, shrink-to-fit=no">
    <title>Controls | Moving Bazaar</title>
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
    <style>
        /* .referralCard{
            border-style: solid;
            border-color: #00000033;
            padding: 20px;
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
                                    <div class="col-xl-10 col-md-10 col-sm-10 col-10">
                                        <h4>App Controls</h4>
                                    </div>
                                </div>
                            </div>
                            <div class="widget-content widget-content-area">
                                <form method="post" class="p-4">

                                    <div class="row mb-3">
                                        <div class="col-sm-4">
                                            <label for="mql">Max Quantity Limit</label>
                                            <input type="number" name="mql" id="mql" placeholder="MQL" class="form-control" value="<?php echo $row1['mql'] ?>">
                                        </div>
                                        <div class="col-sm-4">
                                            <label for="mbv">Max Bucket Value</label>
                                            <input type="number" name="mbv" id="mbv" placeholder="MBV" class="form-control" value="<?php echo $row1['mbv'] ?>">
                                        </div>
                                        <div class="col-sm-4">
                                            <label for="owner">Maximum Distance</label>
                                            <input type="number" name="maximum_distance" id="maximum_distance" placeholder="Maximum Distance" class="form-control" value="<?php echo $row1['maximum_distance'];?>">
                                        </div>
                                    </div>
                                    <div class="row mb-3">
                                        <div class="col-sm-4">
                                            <label for="category">Pick & Deliver Charge</label>
                                            <input type="number" name="pick_delivery_charge" id="pick_delivery_charge" placeholder="Pick & Deliver Delivery Charge" class="form-control" value="<?php echo $row1['pick_delivery_charge'];?>">
                                        </div>
                                        <div class="col-sm-4">
                                            <label for="category">Upto KM</label>
                                            <input type="number" name="km" id="upto_km" placeholder="Upto kM" class="form-control" value="<?php echo $row1['upto_km'];?>">
                                        </div>
                                        <div class="col-sm-4">
                                            <label for="category">Extra Charge</label>
                                            <input type="number" name="extra_charge" id="extra_charge" placeholder="Extra Charge" class="form-control" value="<?php echo $row1['extra_charge'];?>">
                                        </div>
                                    </div>
                                    <div class="row mb-3">
                                        <div class="col-sm-4">
                                            <label for="mobile_number">Mobile Number</label>
                                            <input type="text" name="mobile_number" id="mobile_number" placeholder="Mobile Number" class="form-control" value="<?php echo $row1['mobile_number'];?>">
                                        </div>
                                        <div class="col-sm-4">
                                            <label for="whatsapp">Whatsapp</label>
                                            <input type="text" name="whatsapp" id="whatsapp" placeholder="Whatsapp" class="form-control" value="<?php echo $row1['whatsapp'];?>">
                                        </div>
                                        <div class="col-sm-4">
                                            <label for="category">Facebook</label>
                                            <input type="text" name="facebook" id="facebook" placeholder="Facebook" class="form-control" value="<?php echo $row1['facebook'];?>">
                                        </div>
                                    </div>

                                    <div class="row mb-3">
                                        <div class="col-sm-4">
                                            <label for="category">Instagram</label>
                                            <input type="text" name="instagram" id="instagram" placeholder="Instagram" class="form-control" value="<?php echo $row1['instagram'];?>">
                                        </div>
                                        <div class="col-sm-4">
                                            <label for="owner">OTP Type</label>
                                            <select name="notification_type" id="notification_type" class="form-control">
                                                <option selected value disabled>Select OTP Type</option>
                                                <?php
                                                    $private = $firebase = '';

                                                    if(!$row1['notification_type']){
                                                        $private = "selected";
                                                    } else{
                                                        $firebase = "selected";
                                                    }
                                                ?>
                                                <option value="0" <?php echo $private ?>>Private</option>
                                                <!-- <option value="1" <?php echo $firebase ?>>Firebase</option> -->
                                            </select>
                                        </div>
                                        <div class="col-sm-4">
                                            <label for="owner">OTP Message</label>
                                            <input type="text" name="otp_message" id="otp_message" placeholder="OTP Message" class="form-control" value="<?php echo $row1['otp_message'];?>">
                                        </div>
                                    </div>
                                    <div class="referralCard">
                                        <!-- <h5>Login Referral</h5> -->
                                        <div class="row mb-3">
                                            <div class="col-sm-4" class="mt-3">
                                                <label for="referral_content">Referral Content</label>
                                                <input type="text" name="referral_content" id="referral_content" placeholder="Referral Content" class="form-control" value="<?php echo $row1['referral_content'];?>">
                                            </div>
                                            <div class="col-sm-4">
                                                <label for="referal_wallet_amount">Referral Wallet Amount</label>
                                                <input type="number" name="referal_wallet_amount" id="referal_wallet_amount" placeholder="Referal Wallet Amount" class="form-control" value="<?php echo $row1['referal_wallet_amount'];?>">
                                            </div>
                                            <div class="col-sm-4">
                                                <label for="refered_wallet_amount">Referred Wallet Amount</label>
                                                <input type="number" name="refered_wallet_amount" id="refered_wallet_amount" placeholder="Referred Wallet Amount" class="form-control" value="<?php echo $row1['refered_wallet_amount'];?>">
                                            </div>
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="col-sm-4" class="mt-3">
                                            <label for="deliver_referral_amount">Deliver Referral Amount</label>
                                            <input type="text" name="deliver_referral_amount" id="deliver_referral_amount" placeholder="Deliver Referral Amount" class="form-control" value="<?php echo $row1['deliver_referral_amount'];?>">
                                        </div>
                                        <div class="col-sm-4" class="mt-3">
                                            <label for="deliver_referred_amount">Deliver Referred Amount</label>
                                            <input type="text" name="deliver_referred_amount" id="deliver_referred_amount" placeholder="Deliver Referral Amount" class="form-control" value="<?php echo $row1['deliver_referred_amount'];?>">
                                        </div>
                                        <div class="col-sm-4" class="mt-3">
                                            <label for="minimum_wallet_order">Minimum Wallet Order Amount</label>
                                            <input type="text" name="minimum_wallet_order" id="minimum_wallet_order" placeholder="Minimum Wallet Order Amount" class="form-control" value="<?php echo $row1['minimum_wallet_order'];?>">
                                        </div>
                                    </div>
                                    <div class="row mt-3">
                                        <div class="col-sm-4">
                                            <label for="qr_link">Delivery Partner QR Code</label>
                                            <input type="text" name="qr_link" id="qr_link" placeholder="Delivery Partner QR Code" class="form-control" value="<?php echo $row1['qr_link'];?>">
                                        </div>
                                        <div class="col-sm-4">
                                            <label for="deal_of_the_day_banner">Deal Of The Day Banner</label>
                                            <input type="text" name="deal_of_the_day_banner" id="deal_of_the_day_banner" placeholder="Deal Of The Day Banner" class="form-control" value="<?php echo $row1['deal_of_the_day_banner'];?>">
                                        </div>
                                        <!-- <div class="col-sm-4">
                                            <label for="task_amount">Task Amount</label>
                                            <input type="number" name="task_amount" id="task_amount" placeholder="Batch Order Task Amount" class="form-control" value="<?php echo $row1['task_amount'];?>">
                                        </div> -->
                                        <div class="col-sm-4 mt-3">
                                            <label for="header_image">Header Image</label>
                                            <input type="text" name="header_image" id="header_image" placeholder="Header Image" class="form-control" value="<?php echo $row1['header_image'] ?>">
                                        </div>
                                    </div>
                                    <div class="row mt-3">
                                        <div class="col-sm-4">
                                            <label for="pickndelivery_banner">Pick and Delivery Banner</label>
                                            <input type="text" name="pickndelivery_banner" id="pickndelivery_banner" placeholder="Pick and Delivery Banner" class="form-control" value="<?php echo $row1['pickndelivery_banner'] ?>">
                                        </div>
                                        <div class="col-sm-4">
                                            <label for="medical_whatsapp_number">Whatsapp Number (Medical)</label>
                                            <input type="text" name="medical_whatsapp_number" id="medical_whatsapp_number" placeholder="Medical Whatsapp Number" class="form-control" value="<?php echo $row1['medical_whatsapp_number'] ?>">
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="col-sm-12 text-center">
                                            <label id="Error" style="color: red"></label>
                                        </div>
                                        <div class="col-sm-12">
                                            <input type="submit" name="add" value="Add" class="btn btn-primary float-right" onclick="return controlsCheck()">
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
    <script src="assets/js/custom.js"></script>
    <script src="assets/js/elements/custom-search.js"></script>
    <script src="plugins/notification/snackbar/snackbar.min.js"></script>
    <script src="assets/js/components/notification/custom-snackbar.js"></script>
    <script src="plugins/table/datatable/datatables.js"></script>
    <script src="plugins/bootstrap-select/bootstrap-select.min.js"></script>
    <script>
        $(document).ready(function() {
            App.init();
        });
    </script>
</body>
</html>