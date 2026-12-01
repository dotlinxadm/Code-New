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

    if(!empty($data->date)){
        $date = $data->date;

        if($today == $date){
            $sql = "SELECT * FROM timeslot WHERE intime > '$time'";
        } else{
            if($date > $today){
                $sql = "SELECT * FROM timeslot";
            }
        }
        $result = $conn->query($sql);
        $i = 0;
        while ($row = $result->fetch_assoc()) {
            $output['responseData'][$i]['intime'] = $row['intime'];
            $output['responseData'][$i]['outtime'] = $row['outtime'];

            $i++;
        }
    }

    echo json_encode($output);
?>