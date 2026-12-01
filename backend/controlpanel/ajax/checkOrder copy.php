<?php
 error_reporting (E_ALL ^ E_NOTICE);
	include('../include/connection.php');

	if(!empty($_POST['login'])){
		$login_id = $_POST['login'];

		$order_id = $order_string = '';

		$sql = "SELECT * FROM login WHERE login_id='$login_id'";
		$result = $conn->query($sql);
		if($result->num_rows){
			$row = $result->fetch_assoc();

			$control = $row['control'];
			$city_id = $row['city_id'];
			$area_id = $row['area_id'];

			if(!$control){
				$sql = "SELECT * FROM orders WHERE (order_type = 0 AND order_status = 2 AND super_admin_notification = 0) OR (order_type = 1 AND delivery_type = 0 AND order_status = 1 AND super_admin_notification = 0) ORDER BY order_id DESC";
			} else if($control == 1){
				$sql = "SELECT * FROM orders WHERE ((order_type = 0 AND order_status = 2 AND city_admin_notification = 0) OR (order_type = 1 AND delivery_type = 0 AND order_status = 1 AND city_admin_notification = 0)) AND city_id = $city_id ORDER BY order_id DESC";
			} else if($control == 2){
				$sql = "SELECT * FROM orders WHERE ((order_type = 0 AND order_status = 2 AND shop_notification = 0) OR (order_type = 1 AND delivery_type = 0 AND order_status = 1 AND shop_notification = 0)) AND shop_id = $login_id ORDER BY order_id DESC";
			} else if($control == 5){
				$sql = "SELECT * FROM orders WHERE ((order_type = 0 AND order_status = 2 AND area_admin_notification = 0) OR (order_type = 1 AND delivery_type = 0 AND order_status = 1 AND area_admin_notification = 0)) AND area_id = $area_id ORDER BY order_id DESC";
			} else if($control == 8){
				$sql = "SELECT * FROM orders WHERE ((order_type = 0 AND order_status = 2 AND delivery_admin_notification = 0) OR (order_type = 1 AND delivery_type = 0 AND order_status = 1 AND delivery_admin_notification = 0)) AND city_id = $city_id ORDER BY order_id DESC";
			} else if($control == 7){
				$sql = "SELECT * FROM orders WHERE ((order_type = 0 AND order_status = 2 AND order_admin_notification = 0) OR (order_type = 1 AND delivery_type = 0 AND order_status = 1 AND order_admin_notification = 0)) AND city_id = $city_id ORDER BY order_id DESC";
			}

			$result = $conn->query($sql);
			if($result->num_rows > 0){
				$i = 1;
				$total = $result->num_rows;
				while($row = $result->fetch_assoc()){
					if($i == $total){
						$order_id = $row['order_id'];
						$order_string = $row['order_string'];

						if(!$control){
							$sql = "UPDATE orders SET super_admin_notification = 1 WHERE order_id = $order_id";
						} else if($control == 1){
							$sql = "UPDATE orders SET city_admin_notification = 1 WHERE order_id = $order_id";
						} else if($control == 2){
							$sql = "UPDATE orders SET shop_notification = 1 WHERE order_id = $order_id";
						} else if($control == 5){
							$sql = "UPDATE orders SET area_admin_notification = 1 WHERE order_id = $order_id";
						} else if($control == 8){
							$sql = "UPDATE orders SET delivery_admin_notification = 1 WHERE order_id = $order_id";
						} else if($control == 7){
							$sql = "UPDATE orders SET order_admin_notification = 1 WHERE order_id = $order_id";
						}

						if($conn->query($sql) === TRUE){
		?>
							<div class="modal-header">
								<h5 class="modal-title" id="addAdminTitle">
		<?php
									if($total == 1){
										echo 'New Order';
									} else{
										echo 'New Orders - '.$total;
									}
		?>
								</h5>
								<a href="new-orders.php" class="btn btn-primary">All New Orders</a>
							</div>
							<div class="modal-body">
								<h5>New order <?php echo $row['order_string'] ?> has been arrived.</h5>
								<div class="p-3">
		<?php
									$sql = "SELECT * FROM order_detail WHERE order_id='$order_id'";
									$result = $conn->query($sql);
									while($row = $result->fetch_assoc()){
		?>
										<p><?php echo $row['name'] ?> - <?php echo $row['quantity'] ?></p>
		<?php
									}
		?>
								</div>
							</div>
							<div class="modal-footer" style="display: block">
								<a href="view-orders.php?id=<?php echo $order_string ?>" class="btn btn-secondary">View</a>
								<a href="accept-order.php?id=<?php echo $order_id ?>" class="btn btn-success float-right">Accept</a>
							</div>
		<?php
						}
					}
					$i++;
				}
			} else{
				echo 'false';
			}
		}
	} else{
		echo 'false';
	}
?>
