<?php
include("import.php");
$orderRef = $_GET['OrderRef'] ?? '';
$statusCode = $_GET['STATUS'] ?? '';  // A - Payment success, 2 - Payment declined, 3 - Payment cancelled

if (!empty($orderRef) && !empty($statusCode)) {
    $responseStatus = false;
    $statusText = "";
    if ($statusCode === 'A') {
        $sql = "UPDATE orders SET order_status = 2 WHERE telr_order_ref='$orderRef'";
        $conn->query($sql);
        
        $responseStatus = true;
        $statusText = "Success";
    } elseif ($telrStatus === '2') {
        $statusText = "Declined";
    } elseif ($telrStatus === '3') {
        $statusText = "Cancelled";
    }
    $sql = "UPDATE orders SET telr_status = '$statusText' WHERE telr_order_ref='$orderRef'";
    $conn->query($sql);

    $output['status'] = $responseStatus;
    $output['message'] = $statusText;
} else {
    http_response_code(400);
    $output['status'] = false;
    $output['message'] = "Bad Request";
}
echo json_encode($output);