<?php
    include('../include/connection.php');

	$output = array();

    if(isset($_POST['phone'])){
		$phone = $_POST["phone"];

        $sql = "SELECT * FROM user WHERE user_phone_number='$phone'";
        $result = $conn->query($sql);
        if($result->num_rows){
            $row = $result->fetch_assoc();

            $output['user_id'] = $row['user_id'];
            $output['user_name'] = $row['user_name'];
            $output['user_email'] = $row['user_email'];

            $output['status'] = TRUE;
            $output['message'] = 'Ok';
        } else{
            $output['status'] = FALSE;
            $output['message'] = 'No user found';
        }
	}

	echo json_encode($output);
?>