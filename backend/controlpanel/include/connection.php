<?php
    error_reporting(E_ALL);
    ini_set('display_errors','off');
    date_default_timezone_set("Asia/Dubai");
    session_start();
   

    $host = getenv('MB_DB_HOST') ?: 'localhost';
    $username = getenv('MB_DB_USER') ?: '';
    $password = getenv('MB_DB_PASSWORD') ?: '';
    $db_name = getenv('MB_DB_NAME') ?: 'moving_bazaar';
    
    $conn = mysqli_connect($host, $username, $password, $db_name)
        or die("DB connection failed: " . mysqli_connect_error());

    // $conn = mysqli_connect('REDACTED', 'REDACTED', 'REDACTED')or die("cannot connect"); 
    // mysqli_select_db($conn,"$db_name")or die("cannot select DB");

    $conn->query("SET SESSION sql_mode = (SELECT REPLACE(@@SESSION.sql_mode,'ONLY_FULL_GROUP_BY',''))");

    if(!empty($_SESSION['login_id'])){
        $login_id = $_SESSION['login_id'];

        $sql4 = "SELECT admin_access_users.* FROM admin_access_users JOIN admin_access ON admin_access_users.admin_access_id = admin_access.id WHERE admin_access_users.login_id='$login_id' AND admin_access.status=1";
        $result4 = $conn->query($sql4);
        $totalCount = $result4->num_rows;
        $accessUserArray = [];
        if($totalCount || $control_id == 0){
            while($accessUserTable = $result4->fetch_assoc()){
                array_push($accessUserArray, $accessUserTable['admin_access_id']);
            }
        }
    
        $sql = "SELECT * FROM login WHERE login_id='$login_id'";
        $result = $conn->query($sql);
        $row = $result->fetch_assoc();
    
        $control_id = $row['control'];
        $username = $row['username'];

        if($control_id == 2){
            $shop_sql = "SELECT shop_status FROM shop WHERE login_id='$login_id'";
            $shop_result = $conn->query($shop_sql);
            $shop_row = $shop_result->fetch_assoc();
            
            $shop_open_status= $shop_row['shop_status'];
        }
    
        $login_city_id = 0;
    
        if(!empty($row['city_id'])){
            $login_city_id = $row['city_id'];
        }
    
        $control_name = $username;
    
        // switch ($control_id) {
        //     case '0':
        //         $control_name = "Admin";
        //         break;
    
        //     case '1':
        //         $control_name = "City Admin";
        //         break;
    
        //     case '2':
        //         $control_name = "Shop Admin";
        //         break;
        // }
    }

    $deliverbatchorderActivation = $cancelledbatchorderActivation = $acceptbatchorderActivation = $newbatchorderActivation = $preorderlistActivation = $timerActivation = $scratchActivation = $tipAmountActivation = $dashboardActivation = $cityActivation = $userActivation = $serviceActivation = $adminActivation = $ownerActivation = $deliveryPartnerActivation = $offerActivation = $createaccountActivation = $controlActivation = $shopActivation = $timeActivation = $newsActivation = $bannerActivation = $splashActivation = $cuisineActivation = $topBrandActivation = $instractionActivation = $deliverychargeActivation = $unitActivation = $partnerActivation = $timeslotActivation = $neworderActivation = $acceptorderActivation = $pickuporderActivation = $deliverorderActivation = $cancelorderActivation = $pendingorderActivation = $preorderActivation = $allorderActivation = $neworderconnectActivation = $acceptorderconnectActivation = $pickuporderconnectActivation = $deliverorderconnectActivation = $cancelorderconnectActivation = $pendingorderconnectActivation = $deliverypartnersActivation = $notificationActivation = $reportActivation = $paymentreportActivation = $shopreportActivation = $pickdeliveryActivation = $deliveryboyActivation = '';
    $deliverbatchorderToggle = $cancelledbatchorderToggle = $acceptbatchorderToggle = $batchorderToggle = $preorderlistToggle = $timerToggle = $scratchToggle = $tipAmountToggle = $dashboardToggle = $cityToggle = $userToggle = $serviceToggle = $adminToggle = $ownerToggle = $deliveryPartnerToggle = $offerToggle = $createaccountToggle = $controlToggle = $shopToggle = $timingToggle = $newsToggle = $bannerToggle = $splashToggle = $cuisineToggle = $topBrandToggle = $instractionToggle = $deliverychargeToggle = $unitToggle = $partnerToggle = $timeslotToggle = $neworderToggle = $acceptorderToggle = $pickuporderToggle = $deliverorderToggle = $cancelorderToggle = $pendingorderToggle = $preorderToggle = $allorderToggle = $neworderconnectToggle = $acceptorderconnectToggle = $pickuporderconnectToggle = $deliverorderconnectToggle = $cancelorderconnectToggle = $pendingorderconnectToggle = $deliverypartnersToggle = $notificationToggle = $dailyreportToggle = $paymentreportToggle = $shopreportToggle = $pickdeliveryreportToggle = $deliveryboyreportToggle = $liveorderActivation = $liveorderToggle = $pickupbatchorderActivation = $pickupbatchorderToggle = $ratingReportActivation = $ratingReportToggle = $liveConnectActivation = $liveConnectToggle = $liveBatchOrderActivation = $liveBatchOrderToggle = $accountPaymentActivation = $accountPaymentToggle = $createConnectOrderActivation = $createConnectOrderToggle = '';
    $shopNotificationActivation = $shopshopNotificationToggle = $shopLoginStatus = $shopLoginStatusToggle = $codToOnlineOrderActivation = $codToOnlineToggle = $neworderpreActivation = $neworderpreToggle = $acceptorderpreActivation = $acceptorderpreToggle = $pickuporderpreActivation = $pickuporderpreToggle = $deliverorderpreActivation = $deliverorderpreToggle = $cancelorderpreActivation = $cancelorderpreToggle = $pendingorderpreActivation = $pendingorderpreToggle = '';
    $createNormalOrderActivation = $createNormalOrderToggle = $deliveryExecutivesActivation = $deliveryExecutivesToggle = $areaActivation = $areaToggle = $liveOtherOrderActivation = $liveOtherOrderToggle = $newOtherOrderActivation = $newOtherOrderToggle = $acceptOtherOrderActivation = $acceptOtherOrderToggle = $pickupOtherOrderActivation = $pickupOtherOrderToggle = $deliverOtherOrderActivation = $deliverOtherOrderToggle = $cancelOtherOrderActivation = $cancelOtherOrderToggle ='';
    $shippedorderActivation = $shippedorderToggle = '';
?>
