<?php
include("import.php");

if (!empty($header['authorization'])) {
    $token = $header['authorization'];

    $responceData = checkAndGenerateToken($conn, $token);

    if ($responceData['status']) {
        $user_id = $responceData['user_id'];
        $responceToken = $responceData['token'];

        header('authorization: ' . $responceToken);
    }
}

$output = [];

if (!empty($data->search_keyword)) {
    $search_keyword = $conn->real_escape_string($data->search_keyword);
    $shop_id_input = !empty($data->login_id) ? intval($data->login_id) : null;

    if ($shop_id_input) {
        $sqlShop = "
            SELECT s.shop_id, l.login_name AS shop_name, s.login_id
            FROM shop s
            JOIN login l ON s.login_id = l.login_id
            WHERE s.login_id = '$shop_id_input'
            AND s.deactivate_status = 0
            AND s.shop_status = 1
            AND l.login_status = 1
            LIMIT 1
        ";

        $shopResult = $conn->query($sqlShop);

        if ($shopResult->num_rows > 0) {

            $shopRow = $shopResult->fetch_assoc();

            $shop['shop_id'] = (int)$shopRow['login_id'];
            $shop['shop_name'] = $shopRow['shop_name'];

            $sqlProducts = "
                SELECT p.*, s.shop_id, l.login_name
                FROM product p
                JOIN shop s ON p.login_id = s.login_id
                JOIN login l ON p.login_id = l.login_id
                WHERE p.product_status = 1
                AND s.login_id = '$shop_id_input'
                AND p.product_name LIKE '%$search_keyword%'
                ORDER BY p.product_name ASC
            ";

            $productResult = $conn->query($sqlProducts);

            $products = [];
            while ($product = $productResult->fetch_assoc()) {
                $products[] = getProduct($conn, $product, $user_id);
            }

            $shop['products'] = $products;

            http_response_code(200);
            $output['status'] = true;
            $output['shops'] = [$shop];

        } else {
            http_response_code(404);
            $output['status'] = false;
            $output['message'] = "Shop not found";
        }

    }else{
        $sqlShops = "
            SELECT DISTINCT 
                s.shop_id, 
                l.login_name AS shop_name,
                s.login_id
            FROM product p
            JOIN shop s ON p.login_id = s.login_id 
            JOIN login l ON p.login_id = l.login_id
            WHERE p.product_status = '1'
            AND s.deactivate_status = 0
            AND s.shop_status = 1
            AND l.login_status = 1
            AND p.product_name LIKE '%$search_keyword%'
            ORDER BY l.login_name ASC
        ";
    
        $shopResult = $conn->query($sqlShops);
    
        if ($shopResult->num_rows > 0) {
            $shops = [];
    
            while ($shop = $shopResult->fetch_assoc()) {
                $shop_id = $shop['shop_id'];
    
                $sqlProducts = "
                    SELECT p.*, s.shop_id, l.login_name
                    FROM product p
                    JOIN shop s ON p.login_id = s.login_id 
                    JOIN login l ON p.login_id = l.login_id
                    WHERE p.product_status = '1'
                    AND s.deactivate_status = 0
                    AND s.shop_status = 1
                    AND l.login_status = 1
                    AND p.product_name LIKE '%$search_keyword%'
                    AND s.shop_id = '$shop_id'
                    ORDER BY p.product_name ASC
                    LIMIT 10
                ";
    
                $productResult = $conn->query($sqlProducts);
    
                $products = [];
                while ($product = $productResult->fetch_assoc()) {
                    $products[] = getProduct($conn, $product);
                }
    
                $shop['products'] = $products;
    
                $shops[] = $shop;
            }
    
            http_response_code(200);
            $output['status'] = true;
            $output['shops'] = $shops;
        } else {
            http_response_code(404);
            $output['status'] = false;
            $output['message'] = "No matching shops found";
        }
    }
} else {
    http_response_code(400);
    $output['status'] = false;
    $output['message'] = "Search keyword missing";
}

echo json_encode($output);
