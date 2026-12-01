<?php
    include("import.php");

    if(!empty($header['authorization'])){
		$token = $header['authorization'];

		$responceData = checkAndGenerateToken($conn,$token);

		if($responceData['status']){
			$user_id = $responceData['user_id'];
			$responceToken = $responceData['token'];

			header('authorization: ' . $responceToken);

			$image = $_FILES['image'];

			if($image['name'] != ''){
				$type = Pathinfo($image['name'],PATHINFO_EXTENSION);
				$allowTypes = array('jpg','JPG','png','PNG','jpeg','JPEG');
				if(in_array($type, $allowTypes)){
					$upload = "../../controlpanel/Images/user_profiles/".$order_id.".".$type;
					$ServerURL = "https://shepto.techboys.tech/controlpanel/Images/user_profiles/".$order_id.".".$type;
					if(move_uploaded_file($_FILES["image"]["tmp_name"], $upload)){
						$sql = "UPDATE user SET image='$ServerURL' WHERE user_id='$user_id'";
						if($conn->query($sql)==TRUE)
						{
							$output['url'] = $ServerURL;
							$output['status'] = 'success';
							$output['message'] = 'Ok';
						}
					} else{
						$output['status'] = 'fail';
						$output['message'] = 'Image upload failed';
					}
				} else{
					$output['status'] = 'fail';
					$output['message'] = 'Invalid image format';
				}
			} else{
				$output['status'] = 'fail';
				$output['message'] = 'No image found';
			}
        } else{
			http_response_code(401);
			$output['status'] = false;
		}
    } else{
		http_response_code(401);
		$output['status'] = false;
	}

	echo json_encode($output);
?>