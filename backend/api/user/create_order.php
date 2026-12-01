<?php
include("import.php");
date_default_timezone_set("Asia/Dubai");
$today = date('Y-m-d');
$nowtime = date("H:i:s");

include('../sendEmail.php');
include('../order_notifications.php');
require '../phpMailer/vendor/autoload.php';

if (!empty($header['authorization'])) {
    $token = $header['authorization'];

    $responceData = checkAndGenerateToken($conn, $token);

    if ($responceData['status']) {
        $user_id = $responceData['user_id'];
        $responceToken = $responceData['token'];

        header('authorization: ' . $responceToken);

        if (isset($data->address_id) && isset($data->payment_method) && isset($data->product_total) && isset($data->delivery_charge) && isset($data->order_total)) {
            $user_address_id = $data->address_id;
            $payment_method = $data->payment_method;
            $os = $data->from;

            if ($payment_method != 1) {
                $order_status = 1;
                $payment_status = 1;
            } else {
                $order_status = 2;
                $payment_status = 2;
            }

            if ($os == 0) {
                $order_from = 'I';
            } else {
                if ($os == 1) {
                    $order_from = 'A';
                } else {
                    $order_from = 'W';
                }
            }

            $sql = "SELECT low_stock_alert_mail, low_stock_alert_mail_password, low_stock_alert_qty FROM app_control";
            $result = $conn->query($sql);
            $row = $result->fetch_assoc();

            $fromMail = $row["low_stock_alert_mail"];
            $fromMailPassword = $row["low_stock_alert_mail_password"];

            $sql = "SELECT * FROM user WHERE user_id='$user_id'";
            $result = $conn->query($sql);
            if ($result->num_rows) {
                $row = $result->fetch_assoc();
                $user_name = $row['user_name'];

                $sql = "SELECT * FROM cart WHERE user_id='$user_id'";
                $result = $conn->query($sql);
                if ($result->num_rows) {
                    $row = $result->fetch_assoc();

                    // Recompute product_total / delivery_charge / order_total server-side from the
                    // actual cart contents, ignoring whatever the client sent, so the AED 80/10
                    // free-delivery rule can't be bypassed by tampering with the request.
                    $product_total = 0;
                    $shopsNoDeliveryForOrder = [];
                    $hasPayingShopForOrder = false;

                    $sqlCartCalc = "SELECT c.shop_id, pv.variation_purchasing_amount, c.qty
                                     FROM cart c
                                     JOIN product_variation pv ON pv.product_variation_id = c.variation_id
                                     WHERE c.user_id='$user_id'";
                    $resultCartCalc = $conn->query($sqlCartCalc);
                    while ($rowCalc = $resultCartCalc->fetch_assoc()) {
                        $product_total += (float)$rowCalc['variation_purchasing_amount'] * (float)$rowCalc['qty'];

                        $calc_shop_id = $rowCalc['shop_id'];
                        if (!array_key_exists($calc_shop_id, $shopsNoDeliveryForOrder)) {
                            $sqlShopCalc = "SELECT shop_no_delivery_charge_status FROM shop WHERE login_id='$calc_shop_id'";
                            $resultShopCalc = $conn->query($sqlShopCalc);
                            $rowShopCalc = $resultShopCalc->fetch_assoc();
                            $shopsNoDeliveryForOrder[$calc_shop_id] = ($rowShopCalc && $rowShopCalc['shop_no_delivery_charge_status'] == 1);
                        }
                        if (!$shopsNoDeliveryForOrder[$calc_shop_id]) {
                            $hasPayingShopForOrder = true;
                        }
                    }

                    $delivery_charge = ($hasPayingShopForOrder && $product_total < FREE_DELIVERY_THRESHOLD)
                        ? FLAT_DELIVERY_CHARGE
                        : 0;
                    $total_amount = $product_total + $delivery_charge;

                    $sql = "SELECT * FROM orders ORDER BY order_id DESC LIMIT 1";
                    $result = $conn->query($sql);
                    $row = $result->fetch_assoc();

                    $existingOrderId = ($row && isset($row['order_id'])) ? $row['order_id'] + 1 : 1;

                    $order_string = 'MB' . $order_from . date('dmy') . $existingOrderId;

                    $user_address_details = '';

                    $sql = "SELECT * FROM user_address WHERE user_address_id='$user_address_id'";
                    $result = $conn->query($sql);
                    $row = $result->fetch_assoc();
                    if ($row) {
                        $user_name = $row['user_address_name'];
                        $user_address_details = $row['user_address_details'];
                        $user_address_latitude = $row['user_address_latitude'];
                        $user_address_longitude = $row['user_address_longitude'];
                        $user_mobile = $row['user_mobile'];
                        $user_alternate_number = $row['user_alternate_number'];
                        $city_id = $row['city_id'];
                    } else {
                        // Fallback or error
                        $user_name = "Unknown";
                        $user_address_details = "";
                        $user_address_latitude = "";
                        $user_address_longitude = "";
                        $user_mobile = "";
                        $user_alternate_number = "";
                        $city_id = 0;
                    }

                    $order_date = date('Y-m-d');
                    $order_time = date('H:i:s');

                    $sql = "INSERT INTO orders (order_string,user_id,city_id,user_address_id,user_name,user_address_details,user_latitude,user_longitude,order_date,order_time,total_amount,product_total,delivery_charge,order_status,payment_status,payment_method,os,user_alternate_number,user_phone_number) VALUES ('$order_string','$user_id','$city_id','$user_address_id','$user_name','$user_address_details','$user_address_latitude','$user_address_longitude','$order_date','$order_time','$total_amount','$product_total','$delivery_charge','$order_status','$payment_status','$payment_method','$os','$user_alternate_number','$user_mobile')";
                    if ($conn->query($sql) === TRUE) {
                        $check = 1;
                        $sql = "SELECT * FROM orders WHERE order_string='$order_string'";
                        $result = $conn->query($sql);
                        $row = $result->fetch_assoc();

                        $order_id = $row['order_id'];

                        $shops = [];
                        $sql5 = "SELECT * FROM cart WHERE user_id='$user_id'";
                        $result5 = $conn->query($sql5);
                        while ($row5 = $result5->fetch_assoc()) {
                            $product_id = $row5['product_id'];
                            $variation_id = $row5['variation_id'];
                            $quantity = $row5['qty'];
                            $shop_id = $row5['shop_id'];
                            $city_id = $row5['city_id'];

                            $sql = "SELECT login_name FROM login WHERE login_id='$shop_id' AND city_id='$city_id'";
                            $result = $conn->query($sql);
                            if (!$result || $result->num_rows == 0) continue;
                            $row = $result->fetch_assoc();

                            $shop_name = $row['login_name'];

                            $sql = "SELECT * FROM city WHERE city_id='$city_id'";
                            $result = $conn->query($sql);
                            if (!$result || $result->num_rows == 0) continue;
                            $row = $result->fetch_assoc();

                            $city_name = $row['city_name'];

                            $sql = "SELECT * FROM product WHERE product_id='$product_id'";
                            $result = $conn->query($sql);
                            if (!$result || $result->num_rows == 0) continue;
                            $row = $result->fetch_assoc();

                            $product_name = mysqli_real_escape_string($conn, $row['product_name']);
                            $product_image = mysqli_real_escape_string($conn, $row['product_image']);

                            $sql = "SELECT * FROM product_variation WHERE product_variation_id='$variation_id'";
                            $result = $conn->query($sql);
                            if (!$result || $result->num_rows == 0) continue;
                            $row = $result->fetch_assoc();

                            $product_variation_unit_id = $row['product_variation_unit_id'];

                            $sql1 = "SELECT * FROM unit WHERE unit_id='$product_variation_unit_id'";
                            $result1 = $conn->query($sql1);
                            if (!$result1 || $result1->num_rows == 0) continue;
                            $row1 = $result1->fetch_assoc();

                            $product_variation_name = mysqli_real_escape_string($conn, $row['product_variation_name'] . ' ' . $row1['unit_name']);
                            $product_price = $row['variation_purchasing_amount'];

                            $sql = "INSERT INTO order_detail (order_id,city_id,city_name,shop_id,shop_name,product_id,variation_id,name,image,product_variation_name,product_price,quantity,order_date) VALUES ('$order_id','$city_id','$city_name','$shop_id','$shop_name','$product_id','$variation_id','$product_name','$product_image','$product_variation_name','$product_price','$quantity','$order_date')";
                            if ($conn->query($sql) !== TRUE) {
                                $check = 0;
                                $output['error_detail'] = $conn->error;
                            }

                            $conn->query("UPDATE product_variation SET availability = availability - $quantity WHERE product_variation_id = '$variation_id'");

                            $shops[$shop_id][] = [
                                'product_name' => $product_name." - ".$product_variation_name,
                                'quantity' => $quantity
                            ];
                        }

                        if ($check) {
                            if ($payment_method == 1) {
                                // Cash on delivery: order is final immediately, notify now.
                                $output["order_notification_logs"] = logOrderPlacedNotifications(
                                    $conn,
                                    $order_string,
                                    $shops,
                                    $user_mobile,
                                    $total_amount,
                                    'Cash on delivery'
                                );

                                $sql = "DELETE FROM cart WHERE user_id='$user_id'";
                                $conn->query($sql);
                            }
                            // Online payments (Telr/Stripe): order is still pending here.
                            // payment_return.php / stripe_payment_return.php send the
                            // notification once payment is actually confirmed, so skip it here
                            // to avoid notifying the customer twice.

                            $output['status'] = true;
                            $output['order_id'] = (int)$order_id;
                            $output['order_string'] = $order_string;
                        } else {
                            $del_sql = "DELETE FROM orders WHERE order_id='$order_id'";
                            $conn->query($del_sql);
                            http_response_code(500);
                            $output['status'] = false;
                            $output['message'] = 'Order details failed to insert.';
                        }
                    } else {
                        http_response_code(500);
                        $output['status'] = false;
                        $output['message'] = 'Main order insert failed: ' . $conn->error;
                        $output['query'] = $sql;
                    }
                } else {
                    http_response_code(404);
                    $output['status'] = false;
                    $output['message'] = 'Cart is empty for this user.';
                    $output['q'] = $sql;
                }
            } else {
                http_response_code(404);
                $output['status'] = false;
                $output['message'] = 'User not found.';
            }
        } else {
            http_response_code(400);
            $output['status'] = false;
            $output['message'] = 'Missing required fields: address_id, payment_method, product_total, delivery_charge, or order_total.';
        }
    } else {
        http_response_code(401);
        $output['status'] = false;
        $output['message'] = 'Invalid or expired token.';
    }
} else {
    http_response_code(401);
    $output['status'] = false;
    $output['message'] = 'Authorization header missing.';
}

header('Content-Type: application/json');
echo json_encode($output);
