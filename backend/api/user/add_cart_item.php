<?php
include("import.php");

if (!empty($header['authorization'])) {
    $token = $header['authorization'];

    $responceData = checkAndGenerateToken($conn, $token);

    if ($responceData['status']) {
        $user_id = $responceData['user_id'];
        $responceToken = $responceData['token'];

        header('authorization: ' . $responceToken);

        if (!empty($data->shop_id) && !empty($data->product_id) && !empty($data->variation_id)) {
            $shop_id = $data->shop_id;
            $city_id = $data->city_id;
            $product_id = $data->product_id;
            $variation_id = $data->variation_id;
            $qty = $data->qty;

            $sql = "SELECT * FROM user WHERE user_id='$user_id'";
            $result = $conn->query($sql);
            if ($result->num_rows > 0) {
                $sql = "SELECT * FROM shop WHERE login_id='$shop_id' AND city_id='$city_id'";
                $result = $conn->query($sql);
                if ($result->num_rows > 0) {
                    $sql3 = "SELECT * FROM product_variation WHERE product_id='$product_id' AND product_variation_id='$variation_id'";
                    $result3 = $conn->query($sql3);
                    if ($result3->num_rows > 0) {
                        $row3 = $result3->fetch_assoc();

                        $availability = $row3['availability'];
                        $out_of_stock = ($qty > $availability);

                        if (!$out_of_stock) {
                            $sql = "SELECT * FROM cart WHERE user_id='$user_id' AND shop_id='$shop_id' AND city_id='$city_id' AND product_id='$product_id' AND variation_id='$variation_id'";
                            $result = $conn->query($sql);
                            if ($result->num_rows > 0) {
                                if ($qty) {
                                    $sql = "UPDATE cart SET qty='$qty' WHERE user_id='$user_id' AND shop_id='$shop_id' AND city_id='$city_id' AND product_id='$product_id' AND variation_id='$variation_id'";
                                } else {
                                    $sql = "DELETE FROM cart WHERE user_id='$user_id' AND shop_id='$shop_id' AND city_id='$city_id' AND product_id='$product_id' AND variation_id='$variation_id'";
                                }
                            } else {
                                $sql = "INSERT INTO cart (user_id, shop_id, city_id, product_id, variation_id, qty) VALUES ('$user_id','$shop_id','$city_id','$product_id','$variation_id','$qty')";
                            }
                            if ($conn->query($sql) === TRUE) {
                                http_response_code(200);
                                $output['status'] = true;
                                $output['message'] = 'Success';
                            } else {
                                http_response_code(500);
                                $output['status'] = false;
                                $output['message'] = 'Internal Server Error';
                            }
                        } else {
                            http_response_code(404);
                            $output['status'] = false;
                            $output['message'] = "Qty exceed product availablity: $availability";
                        }
                    } else {
                        http_response_code(404);
                        $output['status'] = false;
                        $output['message'] = 'Product not found';
                    }
                } else {
                    http_response_code(404);
                    $output['status'] = false;
                    $output['message'] = 'Shop not found';
                }
            } else {
                http_response_code(404);
                $output['status'] = false;
                $output['message'] = 'No user found';
            }
        } else {
            $output['status'] = false;
            http_response_code(400);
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
