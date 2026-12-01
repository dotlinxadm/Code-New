<?php
    include('../../include/connection.php');

	$output = array();

    header("content-type: appication/json");

    if(isset($_POST['addressId'])){
		$addressId = $_POST["addressId"];

        $sql1 = "SELECT * FROM user_address WHERE user_address_id='$addressId'";
        $result1 = $conn->query($sql1);
        if($result1->num_rows){
            $row1 = $result1->fetch_assoc();

            $output['userAddress']['user_id'] = $row1['user_id'];
            $output['userAddress']['user_address_id'] = $row1['user_address_id'];
            $output['userAddress']['user_address_name'] = $row1['user_address_name'];
            $output['userAddress']['user_address_details'] = $row1['user_address_details'];
            $output['userAddress']['user_address_landmark'] = $row1['user_address_landmark'];
            $output['userAddress']['user_address_latitude'] = $row1['user_address_latitude'];
            $output['userAddress']['user_address_longitude'] = $row1['user_address_longitude'];
            $output['status'] = TRUE;
            $output['message'] = 'Ok';
        } else{
            $output['status'] = FALSE;
            $output['message'] = 'No address found';
        }
	}

	echo json_encode($output);
?>