<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);


require_once "import.php";

header('Content-Type: application/json');

$response = [
    "status" => false,
    "message" => "",
];

try {

    if (empty($data->mobile)) {
        http_response_code(400);
        throw new Exception("Mobile number is required.");
    }

    $phone  = trim($data->mobile);
    $name   = $data->name ?? null;
    $alt    = $data->alt_mobile ?? null;
    $fcm    = $data->fcm ?? null;
    $from   = $data->from ?? 1; // 0 - iOS, 1 - Android, 2 - Web

    // ---------------------------
    // Validate Phone
    // ---------------------------
    if (!preg_match('/^\+\d{10,15}$/', $phone)) {
        http_response_code(422);
        throw new Exception("Invalid phone number format.");
    }

    // ---------------------------
    // Get Notification Setting
    // ---------------------------
    $stmt = $conn->prepare("SELECT notification_type FROM app_control LIMIT 1");
    $stmt->execute();
    $result = $stmt->get_result()->fetch_assoc();
    $notificationType = (int)($result['notification_type'] ?? 0);

    // ---------------------------
    // Generate OTP
    // ---------------------------
    $otp = random_int(1000, 9999);

    $conn->begin_transaction();

    // ---------------------------
    // Check if User Deactivated
    // ---------------------------
    $stmt = $conn->prepare("SELECT * FROM user WHERE user_phone_number = ?");
    $stmt->bind_param("s", $phone);
    $stmt->execute();
    $userResult = $stmt->get_result();

    if ($userResult->num_rows > 0) {
        $user = $userResult->fetch_assoc();

        if ($user['user_login_status'] == '0') {
            http_response_code(403);
            throw new Exception("Account is deactivated.");
        }

        // Update Existing User
        if ($from == 2) {
            $update = $conn->prepare("UPDATE user SET user_otp = ? WHERE user_phone_number = ?");
            $update->bind_param("is", $otp, $phone);
        } else {
            $update = $conn->prepare("UPDATE user SET user_otp = ?, user_fcm_token = ? WHERE user_phone_number = ?");
            $update->bind_param("iss", $otp, $fcm, $phone);
        }

        $update->execute();
        $userId = $user['user_id'];

    } else {

        // Insert New User
        $date = date("Y-m-d");

        if ($from == 2) {
            $insert = $conn->prepare("INSERT INTO user (user_name, user_phone_number, user_registration_date, user_otp, user_alternate_phone_number) VALUES (?, ?, ?, ?, ?)");
            $insert->bind_param("sssds", $name, $phone, $date, $otp, $alt);
        } else {
            $insert = $conn->prepare("INSERT INTO user (user_phone_number, user_registration_date, user_fcm_token, user_otp) VALUES (?, ?, ?, ?)");
            $insert->bind_param("sssd", $phone, $date, $fcm, $otp);
        }

        $insert->execute();
        $userId = $insert->insert_id;
    }

    // ---------------------------
    // Send OTP (If Enabled)
    // ---------------------------
    $smsResponse = null;

    if ($notificationType === 1) {
        $message = urlencode("Your login OTP for Moving Bazaar Account is $otp.");
        $smsResponse = Send_OTP($phone, $message, $otp);

        if (!isset($smsResponse['Status']) || $smsResponse['Status'] !== "OK") {
            http_response_code(500);
            throw new Exception("OTP sending failed.");
        }
    }

    // ---------------------------
    // Generate Token
    // ---------------------------
    $tokenData = createToken($conn, $userId);

    if (empty($tokenData['current_token'])) {
        http_response_code(500);
        throw new Exception("Token generation failed.");
    }

    $token = $tokenData['current_token'];
    $refreshToken = $tokenData['refresh_token'];

    $referralCode = "MOVINGBAZAAR" . $otp . $userId;

    $update = $conn->prepare("UPDATE user SET refresh_token = ?, my_referal = ? WHERE user_id = ?");
    $update->bind_param("ssi", $refreshToken, $referralCode, $userId);
    $update->execute();

    $conn->commit();

    header('Authorization: ' . $token);
    http_response_code(200);

    $response = [
        "status" => true,
        "token" => $token,
        "sms_option" => $notificationType,
        "message" => "OTP generated successfully."
    ];

} catch (Exception $e) {

    $conn->rollback();

    if (http_response_code() === 200) {
        http_response_code(500);
    }

    $response['message'] = $e->getMessage();
}

echo json_encode($response);