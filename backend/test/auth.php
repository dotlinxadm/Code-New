<?php

$baseUrl = "http://localhost/MovingBazar/api/user";

/**
 * 1. SIGNUP TEST (New User)
 * In this system, signup and login use the same endpoint (login.php).
 * If the mobile number is new, it creates a new record.
 */
echo "--- STEP 1: Testing Signup (New User) ---\n";
$randomMobile = "+919" . rand(100000000, 999999999);
$signupData = [
    "mobile" => $randomMobile,
    "name" => "New User " . rand(100, 999),
    "fcm" => "test_fcm_token",
    "from" => 1 // Android
];

$ch = curl_init($baseUrl . "/login.php");
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($signupData));
$response = curl_exec($ch);
$httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
curl_close($ch);

echo "New Mobile: $randomMobile\n";
echo "Status: $httpCode\n";
echo "Response: $response\n\n";


/**
 * 2. LOGIN & VERIFY TEST (Existing Test User)
 * We use the test number +911234567890 because its OTP is hardcoded as 1234.
 */
echo "--- STEP 2: Testing Login & Verify (Test User) ---\n";
$testMobile = "+911234567890";
$loginData = [
    "mobile" => $testMobile,
    "fcm" => "test_fcm_token",
    "from" => 1
];

// Login Request
$ch = curl_init($baseUrl . "/login.php");
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($loginData));
$response = curl_exec($ch);
$data = json_decode($response, true);
$token = $data['token'] ?? null;
curl_close($ch);

if (!$token) die("Login failed, no token received.\n");
echo "Login Success. Token acquired.\n";

// Verify Request (OTP is 1234 for test number)
$verifyData = [
    "otp" => "1234",
    "device" => "test_device_123",
    "from" => 1
];
$ch = curl_init($baseUrl . "/verify.php");
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($verifyData));
curl_setopt($ch, CURLOPT_HTTPHEADER, ['Authorization: ' . $token]);
$response = curl_exec($ch);
$httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
curl_close($ch);

echo "Verification Status: $httpCode\n";
echo "Verification Response: $response\n\n";


/**
 * 3. UPDATE PROFILE TEST
 * After verification, we can update the user's name.
 */
echo "--- STEP 3: Testing Profile Update ---\n";
$updateData = [
    "name" => "Antigravity Tester",
    "mobile_number" => $testMobile,
    "user_alternate_number" => "+919876543210",
    "referral" => ""
];

$ch = curl_init($baseUrl . "/update_user.php");
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($updateData));
curl_setopt($ch, CURLOPT_HTTPHEADER, ['Authorization: ' . $token]);
$response = curl_exec($ch);
$httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
curl_close($ch);

echo "Update Status: $httpCode\n";
echo "Update Response: $response\n\n";


/**
 * 4. GET USER PROFILE TEST
 * Verify the data was updated.
 */
echo "--- STEP 4: Fetching Updated Profile ---\n";
$ch = curl_init($baseUrl . "/get_user.php");
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_HTTPHEADER, ['Authorization: ' . $token]);
$response = curl_exec($ch);
curl_close($ch);

$finalData = json_decode($response, true);
$name = $finalData['responseData']['user_name'] ?? 'Unknown';

echo "Final User Name in DB: $name\n";
if ($name == "Antigravity Tester") {
    echo "\n🏆 ALL TESTS PASSED SUCCESSFULLY!\n";
} else {
    echo "\n❌ Profile update verification failed.\n";
}
