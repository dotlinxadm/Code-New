<?php
    include('../include/connection.php');
	include("../../api/sendEmail.php");

    require '../../api/phpMailer/vendor/autoload.php';

    $sql = "SELECT low_stock_alert_mail, low_stock_alert_mail_password, low_stock_alert_qty FROM app_control";
    $result = $conn->query($sql);
    $row = $result->fetch_assoc();

    $fromMail = $row["low_stock_alert_mail"];
    $fromMailPassword = $row["low_stock_alert_mail_password"];

    if (!$fromMail || !$fromMailPassword) {
        $output['status'] = 'fail';
        $output['message'] = 'Invalid Sender Email';
        exit();
    }

	$output = array();

    if(isset($_POST['email'])){
		$email = $_POST["email"];

		$sql = "SELECT * FROM login WHERE BINARY email='$email'";
		$result = $conn->query($sql);
		if($result->num_rows > 0){
			$row = $result->fetch_assoc();

			$login_id = $row['login_id'];

			$randomid = mt_rand(1000,9999);
			$msg = "Your verification OTP Moving Bazaar account is ".$randomid.".";

			$sql = "UPDATE login SET login_otp='$randomid' WHERE login_id='$login_id'";
			if($conn->query($sql) === TRUE){
                $html = "
                <!DOCTYPE html>
                    <html lang='en'>
                        <head>
                        <meta charset='UTF-8' />
                        <meta name='viewport' content='width=device-width, initial-scale=1.0'/>
                        <title>OTP Code</title>
                        <style>
                            body {
                                background-color: #f4f6f8;
                                font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
                                margin: 0; padding: 0;
                            }
                            .container {
                                max-width: 600px;
                                margin: 40px auto;
                                background: white;
                                border-radius: 8px;
                                box-shadow: 0 4px 12px rgba(0,0,0,0.1);
                                padding: 30px;
                                color: #333;
                            }
                            h2 {
                                color: #007BFF;
                                margin-bottom: 10px;
                                font-weight: 700;
                            }
                            p {
                                font-size: 16px;
                                line-height: 1.5;
                                margin-top: 0;
                                margin-bottom: 20px;
                            }
                            .otp-code {
                                font-size: 32px;
                                letter-spacing: 6px;
                                font-weight: 700;
                                color: #007BFF;
                                background: #e0f0ff;
                                padding: 15px 25px;
                                text-align: center;
                                border-radius: 8px;
                                user-select: all;
                                margin-bottom: 20px;
                            }
                            .note {
                                font-size: 14px;
                                color: #666;
                                margin-top: 30px;
                                border-top: 1px solid #ddd;
                                padding-top: 15px;
                            }
                            .footer {
                                font-size: 12px;
                                color: #999;
                                text-align: center;
                                margin-top: 30px;
                            }
                            @media screen and (max-width: 620px) {
                                .container {
                                    margin: 20px 15px;
                                    padding: 20px;
                                }
                                .otp-code {
                                    font-size: 26px;
                                    padding: 12px 20px;
                                }
                            }
                        </style>
                        </head>
                        <body>
                            <div class='container'>
                                <h2>Your OTP Code</h2>
                                <p>Dear user,</p>
                                <p>Use the following One-Time Password (OTP) to reset your password.</p>
                                <div class='otp-code'>{$randomid}</div>
                                <p>If you did not request a password reset, please ignore this email.</p>
                                <p class='note'>For security reasons, do not share this OTP with anyone.</p>
                            </div>
                        </body>
                    </html>
                ";
				if (sendEmail($fromMail, $fromMailPassword, $email, 'OTP Verification - Moving Bazaar', $html)) {
					$output['status'] = 'success';
            		$output['login_id'] = $login_id;
				} else{
                    $output['status'] = 'fail';
                    $output['message'] = 'Failed to send OTP mail';
                }
			} else{
                $output['status'] = 'fail';
                $output['message'] = 'OTP update failed';
            }
		} else{
            $output['status'] = 'fail';
            $output['message'] = 'Invalid Email';
		}
	} else{
        $output['status'] = 'fail';
        $output['message'] = 'Email is required';
    }

	echo json_encode($output);
?>