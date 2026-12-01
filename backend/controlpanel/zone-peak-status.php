<?php
	include('include/connection.php');

	$id = $_REQUEST['id'];

	$sql = "SELECT * FROM peak_charge WHERE id = $id";
	$result = $conn->query($sql);
	$row = $result->fetch_assoc();

	$zone = $row['login_id'];

	if($row['status']){
		$sql = "UPDATE peak_charge SET status = 0 WHERE id = $id";
	} else{
		$sql = "UPDATE peak_charge SET status = 0 WHERE login_id = $zone";
		$conn->query($sql);

		$sql = "UPDATE peak_charge SET status = 1 WHERE id = $id";
	}

	if($conn->query($sql) === TRUE){
		header("Location: zone-peak.php?id=$zone&msg=Status updated!");
	}
?>