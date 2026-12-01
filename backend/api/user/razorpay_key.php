<?php
    include("import.php");

    if(!empty($header['authorization'])){
		$token = $header['authorization'];

		$responceData = checkAndGenerateToken($conn,$token);

		if($responceData['status']){
			$user_id = $responceData['user_id'];
			$responceToken = $responceData['token'];

			header('authorization: ' . $responceToken);
        }
    }

    if(!empty($data->order_id))
    {
        $r = $data->order_id;
        $amo = ($data->amount) * 100;

        $sql = "SELECT * FROM app_control WHERE app_control_id='1'";
        $result = $conn->query($sql);
        $row = $result->fetch_assoc();

        $url = "https://api.razorpay.com/v1/orders";

        $arrayToSend = array("amount"=> $amo,"currency"=> "INR","receipt"=> $r);
        $json = json_encode($arrayToSend);
        
        $headers = array();
        $headers[] = 'Content-Type: application/json';
        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, $url);
        curl_setopt($ch, CURLOPT_CUSTOMREQUEST,"POST");
        curl_setopt($ch, CURLOPT_POSTFIELDS, $json);
        curl_setopt($ch, CURLOPT_HTTPHEADER,$headers);
        curl_setopt($ch, CURLOPT_USERPWD, $row['razorpay_merchant_key'].":".$row['razorpay_merchant_id']);
        $response = curl_exec($ch);
    }
    else
    {
        $myObj = new \stdClass();
        $myObj->status = "fail";
        $myObj->message = "Key cannot be generated. Data is incomplete.";
        $json = json_encode($myObj);
        echo $json;
    }

?>