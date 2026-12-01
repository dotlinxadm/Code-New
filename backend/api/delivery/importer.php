<?php
	// Defaults
	include("../../controlpanel/include/connection.php");
	date_default_timezone_set("Asia/Dubai");

	// Requirements
	include("../distance_calculator.php");
	include("../fcm.php");
	include("../jwt.php");
	include("../nearby_contents.php");
	include("../order_hash.php");
	include("../otp_sender.php");
	include("../password.php");
	
	// Workers
	include("../worker/area.php");
	include("../worker/category.php");
	include("../worker/city.php");
	include("../worker/combo.php");
	include("../worker/coupon.php");
	include("../worker/product.php");
	include("../worker/service.php");
	include("../worker/shop.php");

	// One Signal
	include("../onesignalUser.php");

    header('Content-Type: application/json');
	
	// Receivables
	$generatedData = file_get_contents('php://input');
	$data = json_decode(file_get_contents('php://input'));

	// constants
	$today = date('Y-m-d');
	$nowTime = date('H:i:s');

	$output = array();
?>