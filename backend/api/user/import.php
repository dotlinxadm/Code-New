<?php
	// Defaults
	include("../../controlpanel/include/connection.php");
	date_default_timezone_set("Asia/Dubai");

	// Delivery fee rule: orders under this subtotal (AED) pay the flat charge below; at or above, delivery is free.
	if (!defined('FREE_DELIVERY_THRESHOLD')) define('FREE_DELIVERY_THRESHOLD', 80);
	if (!defined('FLAT_DELIVERY_CHARGE')) define('FLAT_DELIVERY_CHARGE', 10);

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
	include("../worker/home_page_shop.php");

	// One Signal
	include("../onesignalDelivery.php");
	include("../onesignalManager.php");
	include("../onesignalUser.php");

	// header
	header('Access-Control-Allow-Origin: *');
    header('Access-Control-Expose-Headers: *');
    header('Access-Control-Allow-Methods: POST, GET, OPTIONS, PUT, DELETE');
    header('Access-Control-Allow-Headers: Origin, Content-Type, Accept, Authorization, X-Request-With, authentication');
    header('Content-Type: application/json');

	// Receivables
	$data = json_decode(file_get_contents('php://input'));
	$generatedData = json_encode($data);
	$actual_link = (isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? "https" : "http") . "://$_SERVER[HTTP_HOST]";
	$BASE_URL = $actual_link . "/MovingBazar"; // Assumes project folder name for local testing
	
	// If on localhost, use local frontend, else use production
	if (strpos($_SERVER['HTTP_HOST'], 'localhost') !== false) {
		$WEBSITE_BASE_URL = "http://localhost:3000";
	} else {
		$BASE_URL = "https://admin.movingbazaar.com";
		$WEBSITE_BASE_URL = "https://movingbazaar.com";
	}
	if (!function_exists('apache_request_headers')) {
		function apache_request_headers() {
			$headers = array();
			foreach ($_SERVER as $key => $value) {
				if (substr($key, 0, 5) == "HTTP_") {
					$header = str_replace(' ', '-', ucwords(str_replace('_', ' ', strtolower(substr($key, 5)))));
					$headers[$header] = $value;
				}
			}
			return $headers;
		}
	}
	$header = apache_request_headers();
	$output = array();

	if(!empty($header['Authorization'])){
		$header['authorization'] = $header['Authorization'];
	}

	// $header = json_encode($header);
	// Options
	if (($_SERVER['REQUEST_METHOD'] ?? '') == 'OPTIONS') {
		$output['status'] = true;

		echo json_encode($output);
		exit();
	}
?>
