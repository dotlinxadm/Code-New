<?php
include("import.php");

if (!empty($header['authorization'])) {
    $token = $header['authorization'];

    $responceData = checkAndGenerateToken($conn, $token);

    if ($responceData['status']) {
        $user_id = $responceData['user_id'];
        $responceToken = $responceData['token'];

        header('authorization: ' . $responceToken);

        $sql = "SELECT * FROM user WHERE user_id='$user_id'";
        $result = $conn->query($sql);

        if ($result->num_rows > 0) {
            $sql = "SELECT * FROM cart WHERE user_id='$user_id'";
            $result = $conn->query($sql);

            if ($result->num_rows > 0) {
                $i = 0;
                $removedItems = [];
                $cityShops = [];
                $shopsNoDelivery = [];
                $cartSubtotal = 0;

                while ($row = $result->fetch_assoc()) {
                    $shop_id = $row['shop_id'];
                    $city_id = $row['city_id'];
                    $product_id = $row['product_id'];
                    $variation_id = $row['variation_id'];
                    $qty = $row['qty'];
                    $cart_id = (int)$row['id'];

                    $sql1 = "SELECT login_name FROM login WHERE login_id='$shop_id' AND city_id='$city_id'";
                    $result1 = $conn->query($sql1);
                    if (!$result1 || $result1->num_rows == 0) continue;
                    $row1 = $result1->fetch_assoc();
                    $shop_name = $row1['login_name'];

                    $sqlShop = "SELECT shop_no_delivery_charge_status, service_id FROM shop WHERE login_id='$shop_id'";
                    $resultShop = $conn->query($sqlShop);
                    $rowShop = $resultShop->fetch_assoc();
                    $service_id = $rowShop['service_id'];
                    $shop_no_delivery = ($rowShop['shop_no_delivery_charge_status'] == 1);

                    $sqlService = "SELECT service_name FROM service WHERE service_id='$service_id'";
                    $resultService = $conn->query($sqlService);
                    $rowService = $resultService->fetch_assoc();
                    $service_name = $rowService ? $rowService['service_name'] : '';

                    $sqlCity = "SELECT city_name, delivery_charge, single_shop_delivery_charge FROM city WHERE city_id='$city_id'";
                    $resultCity = $conn->query($sqlCity);
                    if (!$resultCity || $resultCity->num_rows == 0) continue;
                    $rowCity = $resultCity->fetch_assoc();

                    $sqlProduct = "SELECT product_name, product_image FROM product WHERE product_id='$product_id'";
                    $resultProduct = $conn->query($sqlProduct);
                    if (!$resultProduct || $resultProduct->num_rows == 0) continue;
                    $rowProduct = $resultProduct->fetch_assoc();
                    $product_name = $rowProduct['product_name'];

                    $sqlVariation = "SELECT product_variation_name, product_variation_unit_id, variation_purchasing_amount, availability 
                                     FROM product_variation WHERE product_variation_id='$variation_id'";
                    $resultVariation = $conn->query($sqlVariation);
                    if (!$resultVariation || $resultVariation->num_rows == 0) continue;
                    $rowVariation = $resultVariation->fetch_assoc();

                    $sqlUnit = "SELECT unit_name FROM unit WHERE unit_id='" . $rowVariation['product_variation_unit_id'] . "'";
                    $resultUnit = $conn->query($sqlUnit);
                    if (!$resultUnit || $resultUnit->num_rows == 0) continue;
                    $rowUnit = $resultUnit->fetch_assoc();

                    if ($shop_no_delivery) {
                        $shopsNoDelivery[$shop_id] = true;
                    }

                    $availability = $rowVariation['availability'];
                    $out_of_stock = ($qty > $availability);

                    $cartSubtotal += (float)$rowVariation['variation_purchasing_amount'] * (float)$qty;

                    // if ($out_of_stock) {
                    //     $conn->query("DELETE FROM cart WHERE id='$cart_id'");
                    //     $removedItems[] = "$product_name removed from $shop_name";
                    //     continue;
                    // }

                    if (!isset($cityShops[$city_id])) $cityShops[$city_id] = [];
                    if (!in_array($shop_id, $cityShops[$city_id])) {
                        $cityShops[$city_id][] = $shop_id;
                    }

                    $output['responseData'][$i] = [
                        'cart_id' => $cart_id,
                        'shop_id' => (int)$shop_id,
                        'shop_name' => $shop_name,
                        'city_id' => (int)$city_id,
                        'city_name' => $rowCity['city_name'],
                        'service_id' => (int)$service_id,
                        'service_name' => $service_name,
                        'product_id' => $product_id,
                        'product_name' => $product_name,
                        'product_image' => $rowProduct['product_image'],
                        'product_variation_id' => $variation_id,
                        'product_variation_name' => $rowVariation['product_variation_name'] . ' ' . $rowUnit['unit_name'],
                        'variation_purchasing_amount' => $rowVariation['variation_purchasing_amount'],
                        'availability' => $availability,
                        'qty' => $qty,
                        'out_of_stock' => $out_of_stock
                    ];
                    $i++;
                }

                if (!empty($output['responseData'])) {
                    http_response_code(200);
                    $output['status'] = true;
                } else {
                    http_response_code(404);
                    $output['status'] = false;
                }

                // $output['removed'] = $removedItems;

                // Free-delivery rule: orders under AED 80 (subtotal) get a flat AED 10
                // delivery charge; AED 80 and above ship free. Shops flagged
                // shop_no_delivery_charge_status still ship free regardless of subtotal.
                $hasPayingShop = false;
                foreach ($cityShops as $city_id => $shopIds) {
                    $payingShops = array_filter($shopIds, fn($sid) => empty($shopsNoDelivery[$sid]));
                    if (count($payingShops) > 0) {
                        $hasPayingShop = true;
                        break;
                    }
                }

                $totalDeliveryCharge = 0;
                if ($hasPayingShop && $cartSubtotal < FREE_DELIVERY_THRESHOLD) {
                    $totalDeliveryCharge = FLAT_DELIVERY_CHARGE;
                }

                $output['delivery_charge'] = $totalDeliveryCharge;

            } else {
                http_response_code(200);
                $output['status'] = true;
                $output['responseData'] = [];
                $output['delivery_charge'] = 0;
            }
        } else {
            http_response_code(404);
            $output['status'] = false;
        }
    } else {
        http_response_code(401);
        $output['status'] = false;
    }
} else {
    http_response_code(401);
    $output['status'] = false;
}

echo json_encode($output);
