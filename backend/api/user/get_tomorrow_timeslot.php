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
    $today = date("Y-m-d");
    $time = date("H:i:s");

    $sql = "SELECT * FROM tommorrow_timeslot";
    $result = $conn->query($sql);
    if($result->num_rows > 0){
        $i = 0;
        while ($row = $result->fetch_assoc()) {
            $intime = date("h:i A",strtotime($row['intime']));
            $outtime = date("h:i A",strtotime($row['outtime']));

            $output['responseData'][$i]['timeslot_id'] = $row['timeslot_id'];
            $output['responseData'][$i]['timeslot'] = "{$intime} - {$outtime}";

            $i++;
        }
        http_response_code(200);
        $output['status'] = true;
    } else{
        http_response_code(404);
        $output['status'] = false;
    }

    echo json_encode($output);
?>