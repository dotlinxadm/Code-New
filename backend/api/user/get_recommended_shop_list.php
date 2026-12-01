<?php
include("import.php");
date_default_timezone_set("Asia/Dubai");
$currentTime = strtotime(date('h:i A'));

$user_id = 0;
if (!empty($header['authorization'])) {
    $token = $header['authorization'];

    $responceData = checkAndGenerateToken($conn, $token);

    if ($responceData['status']) {
        $user_id = $responceData['user_id'];
        $responceToken = $responceData['token'];

        header('authorization: ' . $responceToken);
    }
}

$nearby_shops = array();
$i = 0;

$sql = 
"SELECT 
    shop.open_time,shop.close_time,shop.login_id,shop.latitude,shop.longitude,shop.city_id,shop.area_id,shop.serviceable_range 
FROM shop 
JOIN service ON shop.service_id = service.service_id
WHERE shop.top_brand=1 AND shop.shop_status = 1 AND shop.deactivate_status=0";
$result = $conn->query($sql);
if ($result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $openTime = strtotime($row['open_time'] ?? '');
        $closeTime = strtotime($row['close_time'] ?? '');

        $login_id = $row['login_id'];
        $shop_latitude = $row['latitude'];
        $shop_longitude = $row['longitude'];

        $city_id = $row['city_id'];
        $area_id = $row['area_id'];

        $sql1 = "SELECT city_status FROM city WHERE city_id='$city_id'";
        $result1 = $conn->query($sql1);
        $row1 = $result1->fetch_assoc();

        $nearby_shops[$login_id] = 0;
    }
}

asort($nearby_shops);

foreach ($nearby_shops as $login_id => $km) {
    $output['responseData'][$i] = getShopHomePage($conn, $login_id, $user_id, $km);

    $i++;
}

if ($i > 0) {
    $output['status'] = true;
} else {
    http_response_code(404);
    $output['status'] = false;
}

echo json_encode($output);
