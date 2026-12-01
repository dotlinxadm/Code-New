<?php
    include('../include/connection.php');

	$output = array();

    if(isset($_POST['name'])){
		$cuisine_name = $_POST["name"];
		$cuisine_id = $_POST["cuisine_id"];

		if($unit_id == ""){
			$sql = "SELECT * FROM cuisine WHERE cuisine_name='$cuisine_name'";
		}else{
			$sql = "SELECT * FROM cuisine WHERE cuisine_name='$unit_name' AND cuisine_id!='$cuisine_id'";
		}
		$result = $conn->query($sql);
		if($result->num_rows > 0){
			$output['status'] = "success";
		} else{
			$output['status'] = "fail";
		}
	}

	echo json_encode($output);
?>