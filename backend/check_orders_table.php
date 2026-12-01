<?php
include("controlpanel/include/connection.php");
$result = $conn->query("DESCRIBE orders");
while($row = $result->fetch_assoc()) {
    print_r($row);
}
?>
