<?php
    include('../include/connection.php');

	$output = array();

    if(isset($_POST['login_id'])){
		$login_id = $_POST["login_id"];
        $zone_close = 0;

		$sql = "SELECT * FROM delivery_partner WHERE login_id='$login_id'";
		$result = $conn->query($sql);
        $row = $result->fetch_assoc();

        if($row['zone_close'] == 0){
            $zone_close = 1;
        }

        $sql = "UPDATE delivery_partner SET zone_close='$zone_close' WHERE login_id='$login_id'";
        if($conn->query($sql) === TRUE){
            $output['status'] = 'success';
            $output['message'] = 'Status updated';
        } else{
            $output['status'] = 'failed';
            $output['message'] = 'Status updation failed';
        }
	}

	echo json_encode($output);
?>