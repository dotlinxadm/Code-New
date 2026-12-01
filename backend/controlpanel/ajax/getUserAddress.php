<?php
    include('../include/connection.php');

	$output = array();

    header("content-type: appication/json");

    if(isset($_POST['phone'])){
		$phone = $_POST["phone"];

        $sql = "SELECT * FROM user WHERE user_phone_number='$phone'";
        $result = $conn->query($sql);
        if($result->num_rows){
            $row = $result->fetch_assoc();

            $user_id = $row['user_id'];

            $sql1 = "SELECT * FROM user_address WHERE user_id='$user_id'";
            $result1 = $conn->query($sql1);
            if($result1->num_rows){
                $i = 0;
                while($row1 = $result1->fetch_assoc()){
                    $output['userAddress'][$i]['user_id'] = $row1['user_id'];
                    $output['userAddress'][$i]['user_address_id'] = $row1['user_address_id'];
                    $output['userAddress'][$i]['user_address_name'] = $row1['user_address_name'];
                    $output['userAddress'][$i]['user_address_details'] = $row1['user_address_details'];
                    $output['userAddress'][$i]['user_address_landmark'] = $row1['user_address_landmark'];
                    $output['userAddress'][$i]['user_address_latitude'] = $row1['user_address_latitude'];
                    $output['userAddress'][$i]['user_address_longitude'] = $row1['user_address_longitude'];

                    $i++;
                }
                $output['status'] = TRUE;
                $output['user_id'] = $user_id;
                $output['user_name'] = $row['user_name'];
                $output['shop_name'] = $row['shop_name'];
                $output['message'] = 'Ok';
            } else{
                $output['status'] = FALSE;
                $output['message'] = 'No user found';
            }
        } else{
            $output['status'] = FALSE;
            $output['message'] = 'No user found';
        }
	}

	echo json_encode($output);
?>