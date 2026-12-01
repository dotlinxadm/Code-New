<?php
	require_once __DIR__ . '/message_logger.php';
	require_once __DIR__ . '/dev_environment.php';

	/*
	function Send_OTP($phone,$msg,$otp){
		$url = "https://control.msg91.com/api/sendotp.php?authkey=<REDACTED>&mobile=$phone&message=$msg&sender=GTSSMS&otp=$otp&DLT_TE_ID=1207161855329572829";
		$ch = curl_init();
		curl_setopt($ch, CURLOPT_URL, $url);
		curl_setopt($ch, CURLOPT_CUSTOMREQUEST,"POST");
		curl_setopt($ch, CURLOPT_RETURNTRANSFER, TRUE);
		$responce = curl_exec($ch);

		return json_decode($responce);
	}
	*/

	// function Send_OTP($phone,$msg,$otp){
	// 	$authkey = 'REDACTED_MSG91_AUTHKEY';
	// 	$template_id = "1207161855329572829";

	// 	// $authkey = 'REDACTED_MSG91_AUTHKEY';
	// 	// $template_id = "1201160463906532038";

	// 	$url = "https://control.msg91.com/api/sendotp.php?authkey=$authkey&mobile=$phone&message=$msg&sender=GTSSMS&otp=$otp&DLT_TE_ID=$template_id";
	// 	$ch = curl_init();
	// 	curl_setopt($ch, CURLOPT_URL, $url);
	// 	curl_setopt($ch, CURLOPT_CUSTOMREQUEST,"POST");
	// 	curl_setopt($ch, CURLOPT_RETURNTRANSFER, TRUE);
	// 	$responce = curl_exec($ch);

	// 	return json_decode($responce);
	// }

	function Send_SMS($phone, $msg, $messageType = 'sms', $otp = null) {
		global $conn;

		$url = "https://sms.nxtaa.com/developer/api/SendSMS/SubmitSMS/";
		$messageText = urldecode($msg);
		// Provider rejects numbers with a leading + ("Login authentication failed"), digits only.
		$smsNumber = preg_replace('/\D/', '', $phone);

		if (movingBazarDisableOtpWhatsappInDev()) {
			$devResponse = [
				"Status" => "OK",
				"Message" => "Dev mode: outbound OTP/WhatsApp/SMS skipped.",
				"DevMode" => true
			];

			movingBazarDevLog('Outbound message skipped', [
				'channel' => $messageType === 'otp' ? 'otp' : 'sms',
				'message_type' => $messageType,
				'recipient' => $phone,
				'message_body' => $messageText,
				'otp' => $otp,
				'source' => $_SERVER['SCRIPT_NAME'] ?? null,
			]);

			logOutboundMessage($conn ?? null, [
				'channel' => $messageType === 'otp' ? 'otp' : 'sms',
				'message_type' => $messageType,
				'recipient_type' => 'phone',
				'recipient' => $phone,
				'message_body' => $messageText,
				'otp' => $otp,
				'status' => 'dev_skipped',
				'provider' => 'dev_environment',
				'provider_response' => json_encode($devResponse),
				'source' => $_SERVER['SCRIPT_NAME'] ?? null,
			]);

			return $devResponse;
		}

		$params = [
			"Username"      => "DOTLINX_GEN",
			"Password"      => "DGT@098",
			"SenderName"    => "DOTLINX",
			"MobileNumbers" => $smsNumber,
			"Message"       => $messageText
		];

		$ch = curl_init();
		curl_setopt($ch, CURLOPT_URL, $url . "?" . http_build_query($params));
		curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
		curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false); // ⛔ ignores SSL verification
		curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, false); // ⛔ ignores SSL verification

		$response = curl_exec($ch);

		$logFile = __DIR__ . '/otp_log.txt';
		$timestamp = date('Y-m-d H:i:s');
		$logData = "[$timestamp] Phone: $phone | Msg: $msg | URL: " . $url . "?" . http_build_query($params) . " | Response: $response" . PHP_EOL;
		file_put_contents($logFile, $logData, FILE_APPEND);

		if (curl_errno($ch)) {
			$error = "cURL Error: " . curl_error($ch);
			curl_close($ch);
			logOutboundMessage($conn ?? null, [
				'channel' => 'sms',
				'message_type' => $messageType,
				'recipient_type' => 'phone',
				'recipient' => $phone,
				'message_body' => $messageText,
				'otp' => $otp,
				'status' => 'failed',
				'provider' => 'sms.nxtaa.com',
				'provider_response' => $error,
				'source' => $_SERVER['SCRIPT_NAME'] ?? null,
			]);
			return $error;
		}

		curl_close($ch);

		$decoded = json_decode($response, true);
		$status = (is_array($decoded) && isset($decoded['Status']) && $decoded['Status'] === 'OK') ? 'sent' : 'failed';
		logOutboundMessage($conn ?? null, [
			'channel' => 'sms',
			'message_type' => $messageType,
			'recipient_type' => 'phone',
			'recipient' => $phone,
			'message_body' => $messageText,
			'otp' => $otp,
			'status' => $status,
			'provider' => 'sms.nxtaa.com',
			'provider_response' => $response,
			'source' => $_SERVER['SCRIPT_NAME'] ?? null,
		]);

		if (is_array($decoded)) {
			return $decoded;
		} else {
			return ["Status" => "ERROR", "Message" => $response];
		}
	}

	function Send_OTP($phone, $msg, $otp) {
		return Send_SMS($phone, $msg, 'otp', $otp);
	}
?>
