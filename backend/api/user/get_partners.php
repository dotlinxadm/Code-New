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

    $sql = "SELECT * FROM partner WHERE status=1 ORDER BY partner_arrangement ASC, partner_id DESC";
    $result = $conn->query($sql);

    $partner = array();
    if($result->num_rows){
        $i = 0;
        while($row = $result->fetch_assoc()){
            $partner[$i]['partner_id'] = (int)$row['partner_id'];
            $partner[$i]['partner_name'] = $row['partner_name'];
            $partner[$i]['partner_logo'] = $row['partner_logo'];
            $i++;
        }
    }

    $section_title = 'Partners';
    $sql2 = "SELECT section_title FROM partner_settings WHERE id=1";
    $result2 = $conn->query($sql2);
    if($result2 && $result2->num_rows){
        $settingsRow = $result2->fetch_assoc();
        $section_title = $settingsRow['section_title'];
    }

    $output['responseData']['partner'] = $partner;
    $output['responseData']['section_title'] = $section_title;
    $output['status'] = true;

    echo json_encode($output);
?>
