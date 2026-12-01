<?php
    include("importer.php");

    if(!empty($data->product_id) && !empty($data->product_name) && !empty($data->shop_id)){
        $product_id = $data->product_id;
        $shop_id = $data->shop_id;
        $product_name = $data->product_name;
        $description = $data->description;
        $product_price = $data->product_price;

        $sql = "SELECT * FROM shop WHERE login_id='$shop_id'";
        $result = $conn->query($sql);
        if($result->num_rows > 0){

            $sql = "SELECT * FROM product WHERE product_id='$product_id' AND login_id='$shop_id'";
            $result = $conn->query($sql);
            if($result->num_rows > 0){
                $productTable = $result->fetch_assoc();

                $check = true;
                for($i=0;$i < count($product_price);$i++){
                    if($check){
                        $product_variation_name = $product_price[$i]->variation_name;
                        $product_variation_unit_id = $product_price[$i]->unit_id;
                        $price = $product_price[$i]->price;
                        $variation_id = $product_price[$i]->variation_id;

                        $selling_amt = ($productTable['percentage'] / 100 * $price) + $price;

                        $sql = "UPDATE product_variation SET product_variation_name='$product_variation_name',product_variation_unit_id='$product_variation_unit_id',variation_purchasing_amount='$price',variation_selling_amt='$selling_amt' WHERE product_variation_id='$variation_id'";
                        if($conn->query($sql) === FALSE){
                            $check = false;
                        }
                    }
                }
                if($check){
                    $sql = "UPDATE product SET product_description='$description',product_name='$product_name' WHERE product_id='$product_id'";
                    if($conn->query($sql)==TRUE){    
                        http_response_code(200);
                        $output['status'] = true;
                        $output['message'] = 'success';
                    } else{
                        http_response_code(500);
                        $output['status'] = false;
                        $output['message'] = 'Internal server error';
                        $output['query'] = $sql;
                    }
                } else{
                    http_response_code(500);
                    $output['status'] = false;
                    $output['message'] = 'Internal server error';
                }
            } else{
                http_response_code(404);
                $output['status'] = false;
                $output['message'] = 'No product found';   
            }
        } else{
            http_response_code(404);
            $output['status'] = false;
            $output['message'] = 'No shop found';
        }
    } else{
        http_response_code(400);
        $output['status'] = false;
        $output['message'] = 'Bad Request';
    }

    echo json_encode($output);
?>