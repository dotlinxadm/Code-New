<?php
    include('../include/connection.php');

	$output = array();

    if(isset($_POST['user_id'])){
		$user_id = $_POST["user_id"];
        $status = 0;

		$sql = "SELECT * FROM user WHERE user_id='$user_id'";
		$result = $conn->query($sql);
        $row = $result->fetch_assoc();

        if($row['user_login_status'] == 0){
            $status = 1;
        }

        $sql = "UPDATE user SET user_login_status='$status' WHERE user_id='$user_id'";
        if($conn->query($sql) === TRUE){
            $output['status'] = TRUE;
            $output['message'] = 'Status updated';
        } else{
            $output['status'] = FALSE;
            $output['message'] = 'Status updation failed';
        }
	}

	echo json_encode($output);
?>