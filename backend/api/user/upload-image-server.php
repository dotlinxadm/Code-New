<?php
    include("../../controlpanel/include/connection.php");
    header('Content-Type: application/json');

    $output = array();

    $data = json_decode(file_get_contents('php://input'));
	
	$output = array();
	if(isset($_POST['order_id'])) {
		$order_id = $_POST['order_id'];
		$image = $_FILES['image'];

		if($image['name'] != '') {
			$type = Pathinfo($image['name'],PATHINFO_EXTENSION);
			$allowTypes = array('jpg','JPG','png','PNG','jpeg','JPEG');
			if(in_array($type, $allowTypes)){
				$upload = "../../controlpanel/Images/pickndeliver/".$order_id.".".$type;
     			$ServerURL = "https://shepto.techboys.tech/controlpanel/Images/pickndeliver/".$order_id.".".$type;
				if(move_uploaded_file($_FILES["image"]["tmp_name"], $upload)) {
					$sql = "UPDATE orders SET image='$ServerURL' WHERE order_id='$order_id'";
					if($conn->query($sql)==TRUE) {
						$output['url'] = $ServerURL;
						$output['status'] = true;
						$output['message'] = 'Ok';
					}
				} else{
					http_response_code(502);
					$output['status'] = false;
					$output['message'] = 'Upload denied by server';
				}
			} else{
				http_response_code(400);
				$output['status'] = false;
				$output['message'] = 'Invalid image format';
			}
		} else{
			http_response_code(400);
			$output['status'] = false;
			$output['message'] = 'No image found';
		}
	} else{
		http_response_code(400);
		$output['status'] = false;
		$output['message'] = 'Bad request';
	}

	echo json_encode($output);
?>