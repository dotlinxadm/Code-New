<?php
    include('include/connection.php');

	$sql = "SELECT * FROM user WHERE user_phone_number != '' ORDER BY user_id ASC";
	$result = $conn->query($sql);
	$count = 1;

	$setData = '';
	$columnHeader = "S.No" . "\t" . "Name" . "\t" . "Phone Number" . "\t" . "Registered Date" . "\t" . "Order Count" . "\t";

	while($row = $result->fetch_assoc()){
		$user_id = $row['user_id'];

		$sql1 = "SELECT
					*
				FROM
					orders
				WHERE
					user_id = $user_id
						AND
					(
						(order_type = 0 AND delivery_type = 1 AND order_status = 5)
							OR
						(order_type = 0 AND (delivery_type = 0 OR delivery_type = 2) AND order_status = 9)
							OR
						(order_type = 1 AND delivery_type = 0 AND order_status = 9)
							OR
						(order_type = 1 AND delivery_type = 1 AND order_status = 6)
					)
				ORDER BY
					order_id
				DESC
		";
		$result1 = $conn->query($sql1);
		$orderCount = $result1->num_rows;

		$rowData = '';

		$rowData .= '"' . $count++ . '"' . "\t";
		$rowData .= '"' . $row['user_name'] . '"' . "\t";
		$rowData .= '"' . $row['user_phone_number'] . '"' . "\t";
		$rowData .= '"' . date('d-m-Y', strtotime($row['user_registration_date'])) . '"' . "\t";
		$rowData .= '"' . $orderCount . '"' . "\t";

		$setData .= trim($rowData) . "\n";
	}
	header("Content-type: application/octet-stream");
	header("Content-Disposition: attachment; filename=user_database.xls");
	header("Pragma: no-cache");
	header("Expires: 0");

	echo ucwords($columnHeader) . "\n" . $setData . "\n";
?>