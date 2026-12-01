<?php
    include('include/connection.php');

    $pageName = 'Add Shop Notification';
    $shopNotificationActivation = 'active';
    $shopshopNotificationToggle = 'true';

    if(isset($_POST['addnotify'])){
        $notificationMessage = mysqli_real_escape_string($conn, $_POST['notification_message']);
        $notification_option = $_POST['notification_option'];

        $sql = "INSERT INTO merchant_notification (notification_message,notification_option) VALUES ('$notificationMessage','$notification_option')";
        if($conn->query($sql) === TRUE){
            $insertedId = $conn->insert_id;

            if($notification_option == 1){
                if(count($_POST['city'])){
                    for($i=0;$i<count($_POST['city']);$i++){
            
                        $cityIds = $_POST['city'][$i];
            
                        $sql = "INSERT INTO merchant_notification_details (merchant_notification_id,option,notification_to) VALUES ('$insertedId','$notification_option','$cityIds')";
                        $conn->query($sql);

                        $sql1 = "SELECT login.* FROM login JOIN shop ON login.login_id = shop.login_id WHERE login.city_id='$cityIds' AND login.control=2";
                        $result1 = $conn->query($sql1);
                        if($result1->num_rows){
                            while($loginTable = $result1->fetch_assoc()){
                                $branch_id = $loginTable['login_id'];
                                $msg = 'Hi'.$loginTable['login_name'];

                                function sendnotificationTo($to, $title, $message, $img, $order_id, $order_status, $linkURL, $type){
                                    $to = (string)$to;
                                    
                                    $msg = $message;
                                    $content = array(
                                        "en" => $msg
                                    );
                                    $headings = array(
                                        "en" => $title
                                    );
                                    
                                    $ios_img = array(
                                        "id1" => $img
                                    );
                                    $fields = array(
                                        'app_id' => '',
                                        "headings" => $headings,
                                        'include_external_user_ids' => array($to),
                                        "channel_for_external_user_ids" => "push",
                                        'contents' => $content,
                                        'android_sound' =>'notification',
                                        "big_picture" => $img,
                                        'large_icon' => "https://shepto.techboys.tech/controlpanel/assets/img/notify_img.png",
                                        'content_available' => true,
                                        "ios_attachments" => $ios_img,
                                        "priority" => 10,
                                        "data" => (object)array("order_id"=> $order_id, "order_status"=>$order_status, "linkURL"=> $linkURL, "type"=>$type),
                                        "notification" => (object)array("order_id"=> $order_id, "order_status"=>$order_status, "linkURL"=> $linkURL, "type"=>$type),
                                        "android_channel_id" => ""
                                    );
        
                                    
                                    $headers = array(
                                        'Authorization: Basic ',
                                        'Content-Type: application/json; charset=utf-8'
                                    );
                                    $ch = curl_init();
                                    curl_setopt($ch, CURLOPT_URL, 'https://onesignal.com/api/v1/notifications');
                                    curl_setopt($ch, CURLOPT_POST, true);
                                    curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
                                    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
                                    curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
                                    curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($fields));
                                    $result = curl_exec($ch);
                                    curl_close($ch);
                                    return $result;
                                }
                                $res = sendnotificationTo($branch_id,$msg,"$notificationMessage",'',0, 0,'',2);
                            }
                        }
                    }
                }
            }

            if($notification_option == 2){
                if(count($_POST['area'])){
                    for($i=0;$i<count($_POST['area']);$i++){
            
                        $areaIds = $_POST['area'][$i];
            
                        $sql = "INSERT INTO merchant_notification_details (merchant_notification_id,option,notification_to) VALUES ('$insertedId','$notification_option','$areaIds')";
                        $conn->query($sql);

                        $sql1 = "SELECT login.* FROM login JOIN shop ON login.login_id = shop.login_id WHERE login.area_id='$areaIds' AND login.control=2";
                        $result1 = $conn->query($sql1);
                        if($result1->num_rows){
                            while($loginTable = $result1->fetch_assoc()){
                                $branch_id = $loginTable['login_id'];
                                $msg = 'Hi'.$loginTable['login_name'];

                                function sendnotificationTo($to, $title, $message, $img, $order_id, $order_status, $linkURL, $type){
                                    $to = (string)$to;
                                    
                                    $msg = $message;
                                    $content = array(
                                        "en" => $msg
                                    );
                                    $headings = array(
                                        "en" => $title
                                    );
                                    
                                    $ios_img = array(
                                        "id1" => $img
                                    );
                                    $fields = array(
                                        'app_id' => '',
                                        "headings" => $headings,
                                        'include_external_user_ids' => array($to),
                                        "channel_for_external_user_ids" => "push",
                                        'contents' => $content,
                                        'android_sound' =>'notification',
                                        "big_picture" => $img,
                                        'large_icon' => "https://shepto.techboys.tech/controlpanel/assets/img/notify_img.png",
                                        'content_available' => true,
                                        "ios_attachments" => $ios_img,
                                        "priority" => 10,
                                        "data" => (object)array("order_id"=> $order_id, "order_status"=>$order_status, "linkURL"=> $linkURL, "type"=>$type),
                                        "notification" => (object)array("order_id"=> $order_id, "order_status"=>$order_status, "linkURL"=> $linkURL, "type"=>$type),
                                        "android_channel_id" => ""
                                    );
        
                                    
                                    $headers = array(
                                        'Authorization: Basic ',
                                        'Content-Type: application/json; charset=utf-8'
                                    );
                                    $ch = curl_init();
                                    curl_setopt($ch, CURLOPT_URL, 'https://onesignal.com/api/v1/notifications');
                                    curl_setopt($ch, CURLOPT_POST, true);
                                    curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
                                    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
                                    curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
                                    curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($fields));
                                    $result = curl_exec($ch);
                                    curl_close($ch);
                                    return $result;
                                }
                                $res = sendnotificationTo($branch_id,$msg,"$notificationMessage",'',0, 0,'',2);
                            }
                        }
                    }
                }
            }

            if($notification_option == 3){
                if(count($_POST['shops'])){
                    for($i=0;$i<count($_POST['shops']);$i++){
                        
                        $shopIds = $_POST['shops'][$i];
            
                        $sql = "INSERT INTO merchant_notification_details (merchant_notification_id,option,notification_to) VALUES ('$insertedId','$notification_option','$shopIds')";
                        $conn->query($sql);

                        $sql1 = "SELECT login.* FROM login JOIN shop ON login.login_id = shop.login_id WHERE login.login_id='$shopIds' AND login.control=2";
                        $result1 = $conn->query($sql1);
                        if($result1->num_rows){
                            while($loginTable = $result1->fetch_assoc()){
                                $branch_id = $loginTable['login_id'];
                                $msg = 'Hi'.$loginTable['login_name'];

                                function sendnotificationTo($to, $title, $message, $img, $order_id, $order_status, $linkURL, $type){
                                    $to = (string)$to;
                                    
                                    $msg = $message;
                                    $content = array(
                                        "en" => $msg
                                    );
                                    $headings = array(
                                        "en" => $title
                                    );
                                    
                                    $ios_img = array(
                                        "id1" => $img
                                    );
                                    $fields = array(
                                        'app_id' => '',
                                        "headings" => $headings,
                                        'include_external_user_ids' => array($to),
                                        "channel_for_external_user_ids" => "push",
                                        'contents' => $content,
                                        'android_sound' =>'notification',
                                        "big_picture" => $img,
                                        'large_icon' => "https://shepto.techboys.tech/controlpanel/assets/img/notify_img.png",
                                        'content_available' => true,
                                        "ios_attachments" => $ios_img,
                                        "priority" => 10,
                                        "data" => (object)array("order_id"=> $order_id, "order_status"=>$order_status, "linkURL"=> $linkURL, "type"=>$type),
                                        "notification" => (object)array("order_id"=> $order_id, "order_status"=>$order_status, "linkURL"=> $linkURL, "type"=>$type),
                                        "android_channel_id" => ""
                                    );
        
                                    
                                    $headers = array(
                                        'Authorization: Basic ',
                                        'Content-Type: application/json; charset=utf-8'
                                    );
                                    $ch = curl_init();
                                    curl_setopt($ch, CURLOPT_URL, 'https://onesignal.com/api/v1/notifications');
                                    curl_setopt($ch, CURLOPT_POST, true);
                                    curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
                                    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
                                    curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
                                    curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($fields));
                                    $result = curl_exec($ch);
                                    curl_close($ch);
                                    return $result;
                                }
                                $res = sendnotificationTo($branch_id,$msg,"$notificationMessage",'',0, 0,'',2);
                            }
                        }
                    }
                }
            }

            header("Location: add_merchant_notification1.php?msg=Notification added and sent");
        }
    }
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1, shrink-to-fit=no">
    <title>Add Shop Notification | Moving Bazaar</title>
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
        .cityHide{
			display: none;
		}
		.areaHide{
			display: none;
		}
		.shopHide{
			display: none;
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
                                    <div class="col-xl-10 col-md-10 col-sm-10 col-10">
                                        <h4>Add Shop Notification</h4>
                                    </div>
                                </div>
                            </div>
                            <div class="widget-content widget-content-area">
                                <form method="post" class="p-4">
                                    <div class="row mb-3">
                                        <div class="col-sm-6">
                                            <label for="notification_message">Notification Message</label>
                                            <input type="text" class="form-control" name="notification_message" id="notification_message" placeholder="Notification Message">
                                        </div>
                                        <div class="col-sm-6">
                                            <label for="notification_option">Option</label>
                                            <select class="form-control" name="notification_option" id="notification_option" required onchange="changeshow(this.value)">
                                                <option selected disabled>Select Option</option>
                                                <option value="1">City</option>
                                                <option value="2">Zone</option>
                                                <option value="3">Shop</option>
                                            </select>
                                        </div>
                                        <div class="col-sm-6 cityHide mt-2">
                                            <label for="city">City</label>
                                            <select name="city[]" id="city" class="form-control selectpicker" multiple data-live-search="true" title="Select City" data-selected-text-format="count" displayName="shops" uniqueId='shopload' data-actions-box="true">
                                                <?php
                                                    $sql = "SELECT 
                                                                city.city_id,city.city_name
                                                            FROM 
                                                                login 
                                                            JOIN 
                                                                city
                                                            ON 
                                                                login.city_id = city.city_id 
                                                            WHERE 
                                                                login.control='1' ORDER BY city_name ASC";
                                                    $result = $conn->query($sql);
                                                    while($row = $result->fetch_assoc()){
                                                ?>
                                                        <option value="<?php echo $row['city_id'] ?>"><?php echo $row['city_name'] ?></option>
                                                <?php
                                                    }
                                                ?>
                                            </select>
                                        </div>
                                        <div class="col-sm-6 areaHide mt-2">
                                            <label for="area">Zone</label>
                                            <select name="area[]" id="area" class="form-control selectpicker" multiple data-live-search="true" title="Select Zone" data-selected-text-format="count" displayName="shops" uniqueId='shopload' data-actions-box="true">
                                                <?php
                                                    $sql = "SELECT area.* FROM login JOIN area ON login.login_id = area.login_id WHERE login.control = 5";
                                                    $result = $conn->query($sql);
                                                    while($row = $result->fetch_assoc()){
                                                ?>
                                                        <option value="<?php echo $row['login_id'] ?>"><?php echo $row['area_name'] ?></option>
                                                <?php
                                                    }
                                                ?>
                                            </select>
                                        </div>
                                        <div class="col-sm-6 shopHide mt-2">
                                            <label for="shops">Shop</label>
                                            <select name="shops[]" id="shops" class="form-control selectpicker" multiple data-live-search="true" title="Select Shop" data-selected-text-format="count" displayName="shops" uniqueId='shopload' data-actions-box="true">
                                                <?php
                                                    $sql = "SELECT login.* FROM login JOIN shop ON login.login_id = shop.login_id WHERE login.control = 2";
                                                    $result = $conn->query($sql);
                                                    while($row = $result->fetch_assoc()){
                                                ?>
                                                        <option value="<?php echo $row['login_id'] ?>"><?php echo $row['login_name'] ?></option>
                                                <?php
                                                    }
                                                ?>
                                            </select>
                                        </div>
                                    </div>

                                    <div class="row">
                                        <div class="col-sm-12 text-center">
                                            <label id="Error" style="color: red"></label>
                                        </div>
                                        <div class="col-sm-12">
                                            <input type="submit" name="addnotify" value="Add" class="btn btn-primary float-right">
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
        function changeshow(val){
            if(val == 1){
                $(".cityHide").attr("style", "display:block !important")
                $(".areaHide").attr("style", "display:none !important")
                $(".shopHide").attr("style", "display:none !important")
            }
            if(val == 2){
                $(".cityHide").attr("style", "display:none !important")
                $(".areaHide").attr("style", "display:block !important")
                $(".shopHide").attr("style", "display:none !important")
            }
            if(val == 3){
                $(".cityHide").attr("style", "display:none !important")
                $(".areaHide").attr("style", "display:none !important")
                $(".shopHide").attr("style", "display:block !important")
            }
        }
    </script>
</body>
</html>