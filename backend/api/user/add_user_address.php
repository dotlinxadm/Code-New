<?php
    include("import.php");

    if(!empty($header['authorization'])){
		$token = $header['authorization'];

		$responceData = checkAndGenerateToken($conn,$token);

		if($responceData['status']){
			$user_id = $responceData['user_id'];
			$responceToken = $responceData['token'];

			header('authorization: ' . $responceToken);

            if(!empty($data->address_name) && !empty($data->city_id)){
                $address_id = $data->address_id;
                $address_name = mysqli_real_escape_string($conn, $data->address_name);
                $address = mysqli_real_escape_string($conn, $data->address);
                $landmark = mysqli_real_escape_string($conn, $data->landmark);
                $latitude = $data->latitude;
                $longitude = $data->longitude;
                $user_mobile = $data->user_mobile;
                $user_alternate_number = $data->user_alternate_number;
                $city_id = $data->city_id;

                $sql = "SELECT * FROM user WHERE user_id='$user_id'";
                $result = $conn->query($sql);
                if($result->num_rows > 0){
                    $sql9 = "SELECT * FROM city WHERE city_id='$city_id'";
                    $result9 = $conn->query($sql9);
                    if($result9->num_rows){
                        if($address_id){
                            $sql = "SELECT * FROM user_address WHERE user_address_name='$address_name' AND user_id='$user_id' AND user_address_id!='$address_id'";
                        } else{
                            $sql = "SELECT * FROM user_address WHERE user_address_name='$address_name' AND user_id='$user_id'";
                        }
                        $result = $conn->query($sql);
                        if(!$result->num_rows){
                            $sql = "SELECT * FROM user_address WHERE user_address_id='$address_id' AND user_id='$user_id'";
                            $result = $conn->query($sql);
                            if($result->num_rows > 0){
                                $sql = "UPDATE user_address SET user_address_name='$address_name',user_address_details='$address',user_address_landmark='$landmark',user_address_latitude='$latitude',user_address_longitude='$longitude',user_mobile='$user_mobile',user_alternate_number='$user_alternate_number',city_id='$city_id' WHERE user_address_id='$address_id' AND user_id='$user_id'";
                            } else{
                                $sql = "INSERT INTO user_address (user_id,user_address_name,user_address_details,user_address_landmark,user_address_latitude,user_address_longitude,user_mobile,user_alternate_number,city_id) VALUES ('$user_id','$address_name','$address','$landmark','$latitude','$longitude','$user_mobile','$user_alternate_number','$city_id')";
                            }
                            if($conn->query($sql) === TRUE){
                                if(!$address_id){
                                    $sql = "SELECT * FROM user_address WHERE user_id='$user_id' ORDER BY user_address_id DESC LIMIT 1";
                                } else{
                                    $sql = "SELECT * FROM user_address WHERE user_address_id='$address_id'";
                                }
                                $result = $conn->query($sql);
                                $row = $result->fetch_assoc();
    
                                http_response_code(200);
                                $output['status'] = true;
                                $output['message'] = 'Address added';
                                $output['user_address_id'] = $row["user_address_id"];
                            } else{
                                http_response_code(500);
                                $output['status'] = false;
                                $output['message'] = 'Internal Server Error';
                                $output['Query'] = $sql;
                            }
                        } else{
                            http_response_code(405);
                            $output['status'] = false;
                            $output['message'] = 'Address resident type is already exists in your account';
                        }
                    } else{
                        http_response_code(404);
                        $output['status'] = false;
                        $output['message'] = 'City not found';
                    }
                } else{
                    http_response_code(404);
                    $output['status'] = false;
                    $output['message'] = 'No user found';
                }
            } else{
                $output['status'] = false;
                http_response_code(400);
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