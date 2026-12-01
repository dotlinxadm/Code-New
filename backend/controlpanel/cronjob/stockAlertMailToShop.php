<?php
include('../include/connection.php');
include('../../api/sendEmail.php');

require '../../api/phpMailer/vendor/autoload.php';

$sql = "SELECT low_stock_alert_mail, low_stock_alert_mail_password, low_stock_alert_qty FROM app_control";
$result = $conn->query($sql);
$row = $result->fetch_assoc();

$fromMail = $row["low_stock_alert_mail"];
$fromMailPassword = $row["low_stock_alert_mail_password"];
$low_stock_alert_qty = $row["low_stock_alert_qty"];

$sql = "UPDATE product_variation SET low_stock_alert_sent = 0 WHERE availability > $low_stock_alert_qty";
$conn->query($sql);

$sql =
    "SELECT 
            login.login_id,
            login.login_name,
            login.email,
            product.product_id,
            product.product_name,
            product_variation.product_variation_id,
            product_variation.product_variation_name,
            unit.unit_name,
            product_variation.availability
    FROM product 
    JOIN login ON login.login_id = product.login_id
    JOIN product_variation ON product.product_id = product_variation.product_id
    JOIN unit ON unit.unit_id= product_variation.product_variation_unit_id
    WHERE product_variation.availability <= $low_stock_alert_qty
    AND product_variation.low_stock_alert_sent = 0
    AND product.product_status = 1
    AND product.product_disable = 0
    ORDER BY login.login_name ASC
";
$result = $conn->query($sql);
if ($result->num_rows > 0) {
    $shops = [];

    while ($row = $result->fetch_assoc()) {
        $loginId = $row['login_id'];

        if (!isset($shops[$loginId])) {
            $shops[$loginId] = [
                "login_id" => $row["login_id"],
                "login_name" => $row["login_name"],
                "email" => $row["email"],
                "products" => []
            ];
        }

        $shops[$loginId]["products"][] = [
            "product_id" => $row["product_id"],
            "product_variation_id" => $row["product_variation_id"],
            "product_name" => $row["product_name"],
            "product_variation_name" => $row["product_variation_name"] . " " . $row["unit_name"],
            "availability" => $row["availability"]
        ];
    }

    foreach ($shops as $shop) {
        $email = $shop["email"];
        $loginName = $shop["login_name"];
        $products = $shop["products"];

        if ($email && $fromMail && $fromMailPassword) {
            $table = "<h3>Hi, {$loginName},</h3>";
            $table .= "<p>The following products are low in stock:</p>";
            $table .= "<table border='1' cellspacing='0' cellpadding='8' style='border-collapse: collapse; font-family: Arial; font-size: 14px;'>
                <thead style='background:#f2f2f2;'>
                    <tr>
                        <th>Product Name</th>
                        <th>Variation</th>
                        <th>Availability</th>
                    </tr>
                </thead>
                <tbody>";

            $variationIds = [];
            foreach ($products as $p) {
                $table .= "<tr>
                    <td>{$p['product_name']}</td>
                    <td>{$p['product_variation_name']}</td>
                    <td>{$p['availability']}</td>
                </tr>";

                $variationIds[] = (int)$p['product_variation_id'];
            }
            $table .= "</tbody></table>";
            $table .= "<p>Kindly restock them at the earliest.</p>";
            $table .= "<p>Regards,<br>Moving Bazaar</p>";

            if (sendEmail($fromMail, $fromMailPassword, $email, 'Low Stock Alert - Moving Bazaar', $table)) {
                $response["emails_sent"][] = [
                    "shop" => $loginName,
                    "email" => $email,
                    "status" => "sent"
                ];

                $ids = implode(",", $variationIds);
                $conn->query("UPDATE product_variation SET low_stock_alert_sent = 1 WHERE product_variation_id IN ($ids)");
            } else {
                $response["emails_sent"][] = [
                    "shop" => $loginName,
                    "email" => $email,
                    "status" => "failed"
                ];
            }
        }
    }

    if ($fromMail && $fromMailPassword) {
        $response["success"] = true;
        $response["message"] = "Emails processed";
    } else{
        $response["success"] = false;
        $response["message"] = "Email is missing";
    }
}

header('Content-Type: application/json');
echo json_encode($response, JSON_PRETTY_PRINT);
