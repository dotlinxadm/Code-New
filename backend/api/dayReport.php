<?php
  	include("../controlpanel/include/connection.php");
	date_default_timezone_set("Asia/Dubai");

	$output = array();

	$data = json_decode(file_get_contents('php://input'));

	if(!empty($data->date)){
		$date = mysqli_real_escape_string($conn, $data->date);

		$date = date('Y-m-d', strtotime($date));

		$output['date'] = $date;
	} else{
		http_response_code(400);
		$output['message'] = 'Bad request';
	}

	echo json_encode($output);
?>