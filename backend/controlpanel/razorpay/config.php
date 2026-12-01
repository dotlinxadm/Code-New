<?php
    include('include/connection.php');

    $keyId = getenv('RAZORPAY_KEY_ID') ?: '';
    $keySecret = getenv('RAZORPAY_KEY_SECRET') ?: '';
    
    $displayCurrency = 'INR';

    error_reporting(E_ALL);
    ini_set('display_errors', 1);
?>