<?php
include("controlpanel/include/connection.php");
$sql = "SELECT telr_auth_key, telr_store_id, telr_test_mode FROM app_control";
$result = $conn->query($sql);
$row = $result->fetch_assoc();
print_r($row);
?>
