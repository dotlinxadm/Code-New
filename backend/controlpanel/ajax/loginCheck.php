<?php
    include('../include/connection.php');
	include("../../api/password.php");
	include("../../api/jwt1.php");

	$output = array();

    if(isset($_POST['username'])){
		$username = mysqli_real_escape_string($conn,$_POST["username"]);
		$password = $_POST["password"];

		$sql = "SELECT * FROM login WHERE BINARY username='$username' AND login_status = 1";
		$result = $conn->query($sql);
		if($result->num_rows > 0){
			$row = $result->fetch_assoc();
			$login_id = $row["login_id"];
			$control = $row["control"];
			if(checkPass($conn,$row['password'],$row['cipher'],$password)){
				if($control==2){
					$sql1 = "SELECT * FROM shop WHERE login_id='$login_id' AND deactivate_status=0";
					$result1 = $conn->query($sql1);
					if($result1->num_rows > 0){
						$tokens = create_token($conn,$login_id);
						$output['status'] = TRUE;
						$output['login_id'] = $login_id;
						$output['current_token'] = $tokens['current_token'];
						$output['refresh_token'] = $tokens['refresh_token'];
					}else{
						$output['status'] = FALSE;
						$output['message'] = 'Your Account has been Deactivated!';
					}
				}else{
					$tokens = create_token($conn,$login_id);
					$output['status'] = TRUE;
					$output['login_id'] = $login_id;
					$output['current_token'] = $tokens['current_token'];
					$output['refresh_token'] = $tokens['refresh_token'];
				}
			} else{
				$output['status'] = FALSE;
				$output['message'] = 'Incorrect Password!';
			}
		} else{
			$output['status'] = FALSE;
			$output['message'] = 'Invalid Username!';
		}
	} 

	echo json_encode($output);
?>