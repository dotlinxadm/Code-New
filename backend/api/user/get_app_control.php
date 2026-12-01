<?php
    include("import.php");

    if(!empty($header['authorization'])){
		// $token = $header['authorization'];

		// $responceData = checkAndGenerateToken($conn,$token);

		// if($responceData['status']){
		// 	$user_id = $responceData['user_id'];
		// 	$responceToken = $responceData['token'];

		// 	header('authorization: ' . $responceToken);
        // }
    }

    $sql = "SELECT mobile_number,whatsapp,facebook,instagram,about_us,contact_us,privacy_policy,terms_conditions,refund_policy,developer_website,andriod_latest_version,andriod_app_feature_latest,ios_latest_version,ios_app_feature_latest,show_product_search_option FROM app_control";
    $result = $conn->query($sql);
    $row = $result->fetch_assoc();

    $data['mobile_number'] = $row['mobile_number'];
    $data['whatsapp'] = $row['whatsapp'];
    $data['facebook'] = $row['facebook'];
    $data['instagram'] = $row['instagram'];
    $data['about_us'] = $row['about_us'];
    $data['contact_us'] = $row['contact_us'];
    $data['privacy_policy'] = $row['privacy_policy'];
    $data['terms_conditions'] = $row['terms_conditions'];
    $data['refund_policy'] = $row['refund_policy'];
    $data['developer_website'] = $row['developer_website'];
    $data['andriod_latest_version'] = $row['andriod_latest_version'];
    $data['andriod_app_feature_latest'] = $row['andriod_app_feature_latest'];
    $data['ios_latest_version'] = $row['ios_latest_version'];
    $data['ios_app_feature_latest'] = $row['ios_app_feature_latest'];
    $data['show_product_search_option'] = (boolean)$row['show_product_search_option'];
    $output['responseData'] = $data;

    echo json_encode($output);
?>