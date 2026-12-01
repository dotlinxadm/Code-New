<?php
    include("import.php");

    if(!empty($header['authorization'])){
		$token = $header['authorization'];

		$responceData = checkAndGenerateToken($conn,$token);

		if($responceData['status']){
			$user_id = $responceData['user_id'];
			$responceToken = $responceData['token'];

			header('authorization: ' . $responceToken);
        }
    }

    $sql = "SELECT * FROM product WHERE product_status='1' ORDER BY product_name ASC";
    $result = $conn->query($sql);
    if($result->num_rows > 0){
        $i = 0;
        while($row = $result->fetch_assoc()){
            $product_id = $row['product_id'];
            $product_percentage = $row['percentage'];
            $category_id = $row['category_id'];
            $fav = 0;
            $price_Array = $product_addon = $product_timing = array();

            $sql1 = "SELECT * FROM product_variation WHERE product_id='$product_id'";
            $result1 = $conn->query($sql1);
            $j = 0;
            while($row1 = $result1->fetch_assoc()){
                $unit_id = $row1['product_variation_unit_id'];
                $unit = '';

                $sql2 = "SELECT * FROM unit WHERE unit_id='$unit_id'";
                $result2 = $conn->query($sql2);
                if($result2->num_rows > 0){
                    $row2 = $result2->fetch_assoc();   

                    $unit = $row2['unit_name'];
                }

                $price_Array[$j]['product_variation_id'] = $row1['product_variation_id'];
                $price_Array[$j]['product_variation_name'] = $row1['product_variation_name'];
                $price_Array[$j]['product_unit'] = $unit;
                // $price_Array[$j]['product_price'] = round($row1['variation_selling_amt']);
                $price_Array[$j]['product_price'] = (int)$row1['variation_selling_amt'];
                $j++;
            }

            $sql1 = "SELECT * FROM product_addon WHERE product_id='$product_id'";
            $result1 = $conn->query($sql1);
            $j = 0;
            while($row1 = $result1->fetch_assoc()){
                $product_addon_id = $row1['addon_id'];
                $addon = '';

                $sql2 = "SELECT * FROM addon WHERE addon_id='$product_addon_id'";
                $result2 = $conn->query($sql2);
                if($result2->num_rows > 0){
                    $row2 = $result2->fetch_assoc();   

                    $addon = $row2['addon_name'];
                }

                $product_addon[$j]['product_addon_id'] = $row1['product_addon_id'];
                $product_addon[$j]['addon_id'] = $row2['addon_id'];
                $product_addon[$j]['addon_name'] = $addon;
                $product_addon[$j]['addon_price'] = $row2['addon_price'];
                $j++;
            }

            $sql1 = "SELECT * FROM product_timing WHERE product_id='$product_id'";
            $result1 = $conn->query($sql1);
            $j = 0;
            while($row1 = $result1->fetch_assoc()){
                $timing_id = $row1['timing_id'];

                $sql2 = "SELECT * FROM timing WHERE timing_id='$timing_id'";
                $result2 = $conn->query($sql2);
                if($result2->num_rows > 0){
                    $row2 = $result2->fetch_assoc();   

                    $timing_name = $row2['timing_name'];
                }

                $product_timing[$j]['product_timing_id'] = $row1['product_timing_id'];
                $product_timing[$j]['timing_id'] = $row2['timing_id'];
                $product_timing[$j]['timing_name'] = $timing_name;
                $product_timing[$j]['intime'] = $row2['intime'];
                $product_timing[$j]['outtime'] = $row2['outtime'];
                $j++;
            }

            // if($user_id != ''){
            //     $sql2 = "SELECT * FROM favorite WHERE user_id='$user_id' AND product_id='$product_id'";
            //     $result2 = $conn->query($sql2);
            //     if($result2->num_rows > 0){
            //         $fav = 1;
            //     }
            // }

            $sql1 = "SELECT * FROM category WHERE category_id='$category_id'";
            $result1 = $conn->query($sql1);
            $row1 = $result1->fetch_assoc();

            $output['responseData'][$i]['product_id'] = $row['product_id'];
            $output['responseData'][$i]['product_name'] = $row['product_name'];
            $output['responseData'][$i]['product_image'] = $row['product_image'];
            $output['responseData'][$i]['category_name'] = $row1['category_name'];
            $output['responseData'][$i]['product_price'] = $price_Array;
            $output['responseData'][$i]['product_addon'] = $product_addon;
            $output['responseData'][$i]['product_timing'] = $product_timing;
            // $output['responseData'][$i]['product_recommended'] = $row['product_recommended'];
            $output['responseData'][$i]['product_percentage'] = $row['percentage'];
            // $output['responseData'][$i]['is_favourite'] = $fav;
            $output['responseData'][$i]['product_type'] = $row['product_type'];
            // $output['responseData'][$i]['eggless'] = $row['eggless'];
            // $output['responseData'][$i]['product_offer'] = $row['product_offer'];
            $i++;
        }
        http_response_code(200);
        $output['status'] = 'success';
        $output['message'] = 'Ok';
    } else{
        http_response_code(404);
        $output['status'] = 'fail';
        $output['message'] = 'No products found';
    }

    echo json_encode($output);
?>