<?php
    include("importer.php");

    if(!empty($data->category_id)){
        $category_id = $data->category_id;

        $sql = "SELECT * FROM product WHERE category_id='$category_id' ORDER BY product_name ASC";
        $result = $conn->query($sql);
        if($result->num_rows > 0){
            $i = 0;
            while($row = $result->fetch_assoc()){
                $output['responseData'][$i] = getMerchantProduct($conn,$row);

                $i++;
            }

            if($i > 0){
                http_response_code(200);
                $output['status'] = true;
            } else{
                http_response_code(404);
                $output['status'] = false;
            }
        } else{
            http_response_code(404);
            $output['status'] = false;
        }
    } else{
        http_response_code(400);
        $output['status'] = false;
    }

    if(count($output)){
        echo json_encode($output);
    }
?>