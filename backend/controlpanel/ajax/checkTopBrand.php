<?php
    include('../include/connection.php');

	$output = array();

    if(isset($_POST['brand_name'])){
		$brand_name = $_POST["brand_name"];
		$brand_id = $_POST["unit_id"];

		if($brand_id == ""){
			$sql = "SELECT * FROM top_brands WHERE brand_name='$brand_name'";
		}else{
			$sql = "SELECT * FROM top_brands WHERE brand_name='$brand_name' AND brand_id!='$brand_id'";
		}
		$result = $conn->query($sql);
		if($result->num_rows > 0){
			$row = $result->fetch_assoc();

			$output['status'] = TRUE;
			$output['sql'] = $sql;
		} else{
			$output['status'] = FALSE;
		}
	}

	echo json_encode($output);
?>