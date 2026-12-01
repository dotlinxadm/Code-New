<?php
    include("importer.php");

    if(!empty($data->keyword) && !empty($data->user_id)){
        $login_id = $data->user_id;
        $search_keyword = $data->keyword;

        $sql = "SELECT * FROM product WHERE login_id='$login_id' AND product_name LIKE '%$search_keyword%'";
        $result = $conn->query($sql);
        if($result->num_rows > 0){
            $i = 0;
            while($row = $result->fetch_assoc()){
                $output['responseData'][$i] = getProduct($conn,$row);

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